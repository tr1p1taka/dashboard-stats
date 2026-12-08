# Dashboard Stats

Mini application Laravel qui affiche un tableau de bord avec des statistiques (visiteurs, inscriptions, commandes).

Projet d'apprentissage réalisé pour découvrir Laravel : routes, vues Blade et passage de données à une vue.

## Aperçu

La page `/dashboard` affiche trois cartes de statistiques générées avec une boucle Blade.

## Technologies

- PHP 8.5
- Laravel 13
- Blade
- Laravel Herd (environnement local)

## Installation

```bash
git clone https://github.com/tr1p1taka/dashboard-stats.git
cd dashboard-stats
composer install
cp .env.example .env
php artisan key:generate
npm install
```

Avec Laravel Herd, placez le dossier dans `~/Herd` : le site est alors disponible sur `http://dashboard-stats.test/dashboard`.

Sans Herd, lancez :

```bash
php artisan serve
```

puis ouvrez `http://127.0.0.1:8000/dashboard`.

## Structure

- `routes/web.php` : définition de la route `/dashboard` et des données
- `resources/views/dashboard.blade.php` : vue qui affiche les statistiques

## Prochaines étapes

- Stocker les statistiques en base de données (migrations et modèles)
- Ajouter un graphique avec Chart.js

## Auteur

Minh SOUPPAYA
