# Dashboard Stats

Mini application Laravel qui affiche un tableau de bord de statistiques, avec un graphique mis à jour en direct, une authentification administrateur et la gestion complète des données (ajout, modification, suppression).

Projet d'apprentissage réalisé pour découvrir Laravel : routes, contrôleurs, authentification, modèle Eloquent, migrations, seeders, factories, vues Blade, validation de formulaires, tests automatisés, Chart.js et requêtes `fetch` en JSON.

## Fonctionnalités

- Affichage des statistiques sous forme de cartes
- Graphique en barres généré avec Chart.js
- Authentification administrateur (connexion / déconnexion) pour protéger l'ajout, la modification et la suppression
- Ajout et suppression de statistiques sans rechargement de page (fetch + JSON)
- Graphique et cartes mis à jour en temps réel après chaque action
- Modification d'une statistique via un formulaire dédié
- Validation des formulaires avec messages d'erreur en français
- Messages de confirmation après chaque action
- Tests automatisés (Feature tests avec PHPUnit)

## Technologies

- PHP 8.5
- Laravel 13
- Blade
- JavaScript (fetch, JSON)
- MariaDB
- Chart.js
- PHPUnit (tests automatisés)
- Laravel Herd (environnement local)

## Installation

Cloner le projet et installer les dépendances :

    git clone https://github.com/tr1p1taka/dashboard-stats.git
    cd dashboard-stats
    composer install
    cp .env.example .env
    php artisan key:generate
    npm install

### Configuration de la base de données

Dans le fichier `.env`, configurez la connexion MariaDB (remplacez `votre_mot_de_passe` par votre mot de passe local, ne publiez jamais votre vrai mot de passe sur GitHub) :

    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=dashboard
    DB_USERNAME=root
    DB_PASSWORD=votre_mot_de_passe

Créez la base de données une seule fois dans MariaDB :

    CREATE DATABASE dashboard CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

### Migrations et données de départ

    php artisan config:clear
    php artisan migrate
    php artisan db:seed
    php artisan db:seed --class=StatSeeder

Dans le fichier `.env`, vérifiez la langue :

    APP_LOCALE=fr
    APP_FALLBACK_LOCALE=fr

### Lancer le projet

Avec Laravel Herd, placez le dossier dans `~/Herd` : le site est alors disponible sur `http://dashboard-stats.test/dashboard`.

Sans Herd, lancez :

    php artisan serve

puis ouvrez `http://127.0.0.1:8000/dashboard`.

## Compte Administrateur (démo)

Après avoir exécuté `php artisan db:seed`, un compte administrateur est disponible pour pouvoir ajouter, modifier ou supprimer des statistiques :

- **Email** : `admin@example.com`
- **Mot de passe** : `password123`

## Tests automatisés

Le projet contient des tests fonctionnels (`tests/Feature/StatsTest.php`) qui vérifient l'affichage du dashboard, la création, la validation, la modification et la suppression de statistiques.

Pour lancer les tests :

    php artisan test

## Routes

| Méthode | Adresse | Action | Accès |
|---|---|---|---|
| GET | `/dashboard` | Affiche le dashboard | Public |
| GET | `/stats/data` | Renvoie les statistiques en JSON | Public |
| GET | `/login` | Formulaire de connexion admin | Public |
| POST | `/login` | Authentifie l'administrateur | Public |
| POST | `/logout` | Déconnecte l'administrateur | Authentifié |
| GET | `/stats/create` | Formulaire d'ajout | Authentifié |
| POST | `/stats` | Enregistre une statistique (HTML ou JSON) | Authentifié |
| GET | `/stats/{stat}/edit` | Formulaire de modification | Authentifié |
| PUT | `/stats/{stat}` | Enregistre la modification | Authentifié |
| DELETE | `/stats/{stat}` | Supprime la statistique (HTML ou JSON) | Authentifié |

## Structure

- `routes/web.php` : définition des routes publiques et protégées (`middleware('auth')`)
- `app/Http/Controllers/StatController.php` : gère l'affichage, l'ajout, la modification et la suppression (réponses HTML ou JSON), avec validation
- `app/Http/Controllers/AuthController.php` : gère la connexion et la déconnexion de l'administrateur
- `app/Models/Stat.php` : modèle Eloquent (avec `HasFactory`)
- `database/migrations/` : structure des tables (`users`, `stats`, etc.)
- `database/factories/StatFactory.php` : génération de statistiques pour les tests
- `database/seeders/DatabaseSeeder.php` : création du compte administrateur par défaut
- `database/seeders/StatSeeder.php` : données de statistiques de départ
- `resources/views/dashboard.blade.php` : dashboard dynamique et graphique
- `resources/views/auth/login.blade.php` : formulaire de connexion administrateur
- `resources/views/stats/create.blade.php` : formulaire d'ajout
- `resources/views/stats/edit.blade.php` : formulaire de modification
- `tests/Feature/StatsTest.php` : tests automatisés du CRUD et de la validation

## Prochaines étapes

- Modifier une statistique directement depuis le dashboard sans quitter la page
- Rafraîchir automatiquement le dashboard à intervalle régulier
- Ajouter d'autres types de graphiques
