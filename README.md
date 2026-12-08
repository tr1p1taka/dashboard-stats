# Dashboard Stats

Mini application Laravel qui affiche un tableau de bord avec des statistiques (visiteurs, inscriptions, commandes).

Projet d'apprentissage réalisé pour découvrir Laravel : routes, vues Blade, migrations, modèles et base de données.

## Aperçu

La page `/dashboard` affiche trois cartes de statistiques lues dans la base de données et générées avec une boucle Blade.

## Technologies

- PHP 8.5
- Laravel 13
- Blade
- SQLite
- Laravel Herd (environnement local)

## Installation

```bash
git clone https://github.com/tr1p1taka/dashboard-stats.git
cd dashboard-stats
composer install
cp .env.example .env
php artisan key:generate
npm install
php artisan migrate
php artisan db:seed --class=StatSeeder
```

Avec Laravel Herd, placez le dossier dans `~/Herd` : le site est alors disponible sur `http://dashboard-stats.test/dashboard`.

Sans Herd, lancez :

```bash
php artisan serve
```

puis ouvrez `http://127.0.0.1:8000/dashboard`.

## Structure

- `routes/web.php` : définition de la route `/dashboard`
- `app/Models/Stat.php` : modèle qui représente une statistique
- `database/migrations/` : création de la table `stats`
- `database/seeders/StatSeeder.php` : données de départ
- `resources/views/dashboard.blade.php` : vue qui affiche les statistiques

## Prochaines étapes

- Ajouter un formulaire pour créer de nouvelles statistiques
- Ajouter un graphique avec Chart.js

## Auteur

Minh SOUPPAYA