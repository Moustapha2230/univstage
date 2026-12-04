# UnivStage

**Plateforme web de gestion des stages universitaires** : les entreprises publient leurs offres, les étudiants postulent et déposent leurs rapports, les enseignants encadrants les évaluent, et l'administrateur pilote l'ensemble.

![Laravel](https://img.shields.io/badge/Laravel-10-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)
![AdminLTE](https://img.shields.io/badge/AdminLTE-3-343A40)

## Fonctionnalités

| Rôle | Ce qu'il peut faire |
|---|---|
| **Étudiant** | Créer son compte, consulter les offres, postuler avec son CV, suivre ses candidatures, déposer son rapport de stage |
| **Entreprise** | Publier et gérer ses offres, traiter les candidatures reçues |
| **Enseignant** | Télécharger les rapports de ses étudiants, les noter et les commenter |
| **Administrateur** | Gérer les utilisateurs et les offres, consulter les statistiques (taux de candidature par offre, indicateurs globaux) |

Tous les rôles disposent d'une **messagerie interne** et d'un espace profil.

## Stack technique

- **Back-end :** Laravel 10, PHP 8.1+, architecture MVC, Eloquent ORM
- **Authentification :** Laravel UI, middleware de rôles (`isAdmin`…)
- **Front-end :** Blade, Bootstrap, tableau de bord AdminLTE 3
- **Base de données :** MySQL, migrations Laravel
- **Conception :** diagrammes UML (cas d'utilisation, classes, séquence) dans [`les diagrammes UML/`](les%20diagrammes%20UML)

## Modèle de données

`Utilisateur` (étudiant, entreprise, enseignant, admin) · `Offre` · `Candidature` · `Rapport` · `Message`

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

## Auteur

**Mohamed El Moustapha Mohamed El Maouloud** — Full Stack Developer
[Portfolio](https://moustapha2230.github.io) · [LinkedIn](https://www.linkedin.com/in/mohamed-el-moustapha-mohamed-el-maouloud)
