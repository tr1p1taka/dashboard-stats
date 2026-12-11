# Dashboard Stats

Mini application Laravel qui affiche un tableau de bord de statistiques, avec un graphique mis à jour en direct, une authentification administrateur et la gestion complète des données (ajout, modification, suppression), le tout sans rechargement de page.

Projet d'apprentissage réalisé pour découvrir Laravel : routes, contrôleurs, authentification, modèle Eloquent, migrations, seeders, factories, vues Blade, validation de formulaires, tests automatisés, Chart.js et requêtes `fetch` en JSON.

## Fonctionnalités

- Affichage des statistiques sous forme de cartes
- Graphique en barres généré avec Chart.js
- Authentification administrateur (connexion / déconnexion) pour protéger l'ajout, la modification et la suppression
- Ajout, modification et suppression de statistiques sans rechargement de page (fetch + JSON)
- Modification en ligne : le bouton « Modifier » transforme la carte en formulaire directement sur le dashboard, sans quitter la page
- Graphique et cartes mis à jour en temps réel après chaque action
- Validation des formulaires avec messages d'erreur en français (côté serveur et côté client)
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

## Utilisation

1. Ouvrir le dashboard : les statistiques et le graphique sont visibles par tout le monde.
2. Cliquer sur « Connexion Admin » et se connecter avec le compte de démo.
3. **Ajouter** : remplir le libellé et la valeur, puis cliquer sur « Ajouter ».
4. **Modifier** : cliquer sur « Modifier » sur une carte, changer les valeurs, puis valider. La carte et le graphique se mettent à jour instantanément, sans rechargement de la page.
5. **Supprimer** : cliquer sur « Supprimer » sur une carte.

## Tests automatisés

Le projet contient 6 tests fonctionnels (`tests/Feature/StatsTest.php`) qui vérifient :

- l'affichage du dashboard
- la création d'une statistique (utilisateur connecté)
- la modification d'une statistique (réponse classique et réponse JSON utilisée par la modification en ligne)
- la suppression d'une statistique
- l'interdiction de modifier les données pour un visiteur non connecté

Pour lancer les tests :

    php artisan test

Les tests utilisent `RefreshDatabase` : pensez à utiliser une base de données de test distincte de la base de développement.

## Routes

| Méthode | Adresse | Action | Accès |
|---|---|---|---|
| GET | `/dashboard` | Affiche le dashboard | Public |
| GET | `/stats/data` | Renvoie les statistiques en JSON | Public |
| GET | `/login` | Formulaire de connexion admin | Public |
| POST | `/login` | Authentifie l'administrateur | Public |
| POST | `/logout` | Déconnecte l'administrateur | Authentifié |
| POST | `/stats` | Enregistre une statistique (HTML ou JSON) | Authentifié |
| PUT | `/stats/{stat}` | Modifie une statistique (HTML ou JSON, utilisé par la modification en ligne) | Authentifié |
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
- `resources/views/dashboard.blade.php` : dashboard dynamique, graphique et modification en ligne
- `resources/views/auth/login.blade.php` : formulaire de connexion administrateur
- `tests/Feature/StatsTest.php` : tests automatisés du CRUD et de la protection par authentification

## Prochaines étapes

- Rafraîchir automatiquement le dashboard à intervalle régulier
- Ajouter d'autres types de graphiques

## Auteur

Minh SOUPPAYA