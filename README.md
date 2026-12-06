# UnivStage

**Plateforme web de gestion des stages universitaires** : les entreprises publient leurs offres, les étudiants postulent et déposent leurs rapports, les enseignants encadrants les évaluent, et l'administrateur pilote l'ensemble.

![Laravel](https://img.shields.io/badge/Laravel-10-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)
![AdminLTE](https://img.shields.io/badge/AdminLTE-3-343A40)

## Fonctionnalités

| Rôle | Ce qu'il peut faire |
|---|---|
| **Étudiant** | Créer son compte, rechercher et filtrer les offres (mot-clé, spécialité, ville, durée), mettre des offres en favoris, enregistrer son CV dans son profil et postuler en un clic, suivre ou retirer ses candidatures, déposer son rapport de stage |
| **Entreprise** | Publier et gérer ses offres, traiter les candidatures reçues (accepter, refuser, entretien), disposer d'une page publique |
| **Enseignant** | Télécharger les rapports de ses étudiants, les noter et les commenter |
| **Administrateur** | Gérer les utilisateurs (filtres par rôle, recherche, fiche détaillée) et les offres (modification, suppression), exporter en CSV, consulter les statistiques |

Tous les rôles disposent d'une photo de profil (logo pour les entreprises), d'une **messagerie interne** avec messages non lus, de **notifications** (nouvelle candidature, réponse d'une entreprise, nouveau message, rapport noté) et d'un espace profil. L'interface est responsive et propose un mode sombre.

## Sécurité

- Chaque espace est réservé à son rôle (middleware `role`), un enseignant ne voit et ne note que les rapports qui lui sont adressés, une entreprise ne traite que les candidatures de ses offres.
- Les CV et rapports sont stockés **hors du dossier public** (`storage/app/prive`) et servis par `FichierController` uniquement à l'étudiant concerné, à l'entreprise destinataire, à l'enseignant encadrant ou à l'administrateur.

## Stack technique

- **Back-end :** Laravel 10, PHP 8.1+, architecture MVC, Eloquent ORM
- **Authentification :** Laravel UI, middleware de rôles (`isAdmin`…)
- **Front-end :** Blade et composants Blade, Bootstrap 5.3, Bootstrap Icons, design system maison (`public/css/univstage.css`), mode clair / sombre
- **Base de données :** MySQL, migrations Laravel
- **Conception :** diagrammes UML (cas d'utilisation, classes, séquence) dans [`les diagrammes UML/`](les%20diagrammes%20UML)

## Modèle de données

`Utilisateur` (étudiant, entreprise, enseignant, admin) · `Offre` · `Candidature` · `Rapport` · `Message` · favoris · notifications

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
php artisan serve
```

L'application est ensuite disponible sur http://localhost:8000.

### Données de démonstration (facultatif)

```bash
php artisan db:seed --class=DemoSeeder
```

Ajoute 8 entreprises fictives, une vingtaine d'offres, des étudiants, des candidatures et des messages. Mot de passe de tous les comptes : `password` (par exemple `etudiant@demo.test`, `rh1@demo-entreprise.test`, `enseignant@demo.test`).

## Auteur

**Mohamed El Moustapha Mohamed El Maouloud** — Full Stack Developer
[Portfolio](https://moustapha2230.github.io) · [LinkedIn](https://www.linkedin.com/in/mohamed-el-moustapha-mohamed-el-maouloud)
