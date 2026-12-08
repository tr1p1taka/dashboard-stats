# Dashboard Stats

Mini application Laravel qui affiche un tableau de bord avec des statistiques (clients, visiteurs, commandes) et un graphique.

Projet d'apprentissage réalisé pour découvrir Laravel : routes, vues Blade, base de données, formulaires et intégration d'une librairie JavaScript.

## Aperçu

- La page `/dashboard` affiche des cartes de statistiques lues depuis la base de données.
- Un graphique Chart.js représente les mêmes statistiques.
- La page `/stats/create` permet d'ajouter une nouvelle statistique.

## Technologies

- PHP 8.5
- Laravel 13
- Blade
- SQLite
- Chart.js
- Laravel Herd (environnement local)

## Installation

```bash
git clone https://github.com/tr1p1taka/dashboard-stats.git
cd dashboard-stats
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed --class=StatSeeder
```

Puis ouvre `http://dashboard-stats.test/dashboard` dans ton navigateur (avec Laravel Herd).

## Structure

- `routes/web.php` : définition des routes `/dashboard` et `/stats/create`
- `resources/views/dashboard.blade.php` : vue qui affiche les cartes et le graphique
- `resources/views/stats/create.blade.php` : formulaire d'ajout d'une statistique

## Graphique

Le graphique est généré avec Chart.js dans `resources/views/dashboard.blade.php`. Les libellés et valeurs sont transmis à la vue depuis la base de données.

## Prochaines étapes

- Ajouter la modification et la suppression de statistiques
- Charger Chart.js via Vite au lieu du CDN
- Ajouter des graphiques supplémentaires (courbes, camemberts)

## Auteur

Minh SOUPPAYA