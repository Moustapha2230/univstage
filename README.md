# UnivStage

**Plateforme web de recherche de stages** : les entreprises publient leurs offres de stage, les étudiants les trouvent et y postulent.

![Laravel](https://img.shields.io/badge/Laravel-10-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3)

## Fonctionnalités

| Rôle | Ce qu'il peut faire |
|---|---|
| **Étudiant** | Créer son compte, rechercher et filtrer les offres (mot-clé, spécialité, ville, durée), mettre des offres en favoris, enregistrer son CV dans son profil et postuler en un clic, suivre ou retirer ses candidatures |
| **Entreprise** | Publier et gérer ses offres, traiter les candidatures reçues (accepter, refuser, entretien), disposer d'une page publique |
| **Administrateur** | Gérer les utilisateurs (filtres par rôle, recherche, fiche détaillée) et les offres (modification, suppression), exporter en CSV, consulter les statistiques |

Étudiants et entreprises disposent d'une photo de profil (logo pour les entreprises), d'une **messagerie interne** avec messages non lus, de **notifications** (nouvelle candidature, réponse d'une entreprise, nouveau message) et d'un espace profil. L'interface est responsive et propose un mode sombre.

## Adaptée à la Mauritanie

- Contact direct par **WhatsApp** : bouton sur les offres, les pages entreprises et les candidatures reçues, avec un message pré-rempli.
- Numéros au format mauritanien (8 chiffres, avec ou sans +222), vérifiés et enregistrés de façon uniforme.
- Villes de Mauritanie proposées dans les formulaires (Nouakchott, Nouadhibou, Rosso, Kiffa, Zouérate…).
- Données de démonstration situées en Mauritanie (entreprises, personnes et numéros fictifs).

## Candidature sans compte et entreprises vérifiées

- **Les visiteurs peuvent postuler sans créer de compte** : prénom, nom, numéro WhatsApp, email facultatif, CV et lettre. L'entreprise reçoit la candidature avec un badge « Sans compte » et répond par WhatsApp ou par email.
- Après l'envoi, le visiteur peut créer un compte : le formulaire est pré-rempli et ses candidatures envoyées depuis ce navigateur sont rattachées automatiquement (cookie chiffré), pour suivre leur statut.
- Anti-spam : une seule candidature par numéro et par offre, champ piège pour les robots, 20 envois maximum par adresse IP et par tranche de 10 minutes.
- **Chaque compte entreprise doit être validé par l'administrateur** avant de pouvoir publier. Tant qu'elle n'est pas validée (ou si elle est suspendue), une entreprise et ses offres n'apparaissent pas sur le site. L'administrateur valide, refuse ou suspend les entreprises depuis son tableau de bord.

## Français et arabe

- Interface disponible en **français** et en **arabe**, avec un bouton FR / ع dans la barre du haut (choix mémorisé dans un cookie).
- En arabe, la mise en page passe **de droite à gauche** (Bootstrap RTL, police Tajawal), avec les pluriels arabes (عرض واحد، عرضان، 3 عروض…).
- Traductions dans `lang/ar.json` (textes de l'interface) et `lang/ar/*.php` (erreurs de formulaire, connexion, pagination). L'espace d'administration reste en français.

## Sécurité

- Chaque espace est réservé à son rôle (middleware `role`) et une entreprise ne traite que les candidatures de ses propres offres.
- Les CV sont stockés **hors du dossier public** (`storage/app/prive`) et servis par `FichierController` uniquement à l'étudiant concerné et aux entreprises auxquelles il a postulé.

## Stack technique

- **Back-end :** Laravel 10, PHP 8.1 à 8.5 (version fixée dans `mise.toml`), architecture MVC, Eloquent ORM
- **Authentification :** Laravel UI, middleware de rôles (`role:etudiant`, `role:entreprise`, `isAdmin`)
- **Front-end :** Blade et composants Blade, Bootstrap 5.3, Bootstrap Icons, design system maison (`public/css/univstage.css`), mode clair / sombre
- **Base de données :** MySQL, migrations Laravel
- **Conception :** diagrammes UML (cas d'utilisation, classes, séquence) dans [`les diagrammes UML/`](les%20diagrammes%20UML)

## Modèle de données

`Utilisateur` (étudiant, entreprise ou admin) · `Offre` · `Candidature` · `Message` · favoris · notifications

## Installation

```bash
git clone https://github.com/Moustapha2230/univstage.git
cd univstage
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
# Renseigner DB_DATABASE, DB_USERNAME et DB_PASSWORD dans .env
php artisan migrate
php artisan storage:link
php artisan univstage:admin   # crée le compte administrateur (mot de passe saisi de façon masquée)
php artisan serve
```

L'application est ensuite disponible sur http://localhost:8000.

### Données de démonstration (facultatif)

```bash
php artisan db:seed --class=DemoSeeder
```

Ajoute 8 entreprises fictives, une vingtaine d'offres, des étudiants, des candidatures et des messages. Mot de passe de tous les comptes : `password` (par exemple `etudiant@demo.test`, `rh1@demo-entreprise.test`, `admin@demo.test` sur `/admin/login`).

## Auteur

**Mohamed El Moustapha Mohamed El Maouloud** — Full Stack Developer
[Portfolio](https://moustapha2230.github.io) · [LinkedIn](https://www.linkedin.com/in/mohamed-el-moustapha-mohamed-el-maouloud)
