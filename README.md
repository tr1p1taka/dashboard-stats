# Dashboard Stats

Mini application Laravel qui affiche un tableau de bord avec des statistiques (clients, visiteurs, commandes) et un graphique.

Projet d'apprentissage réalisé pour découvrir Laravel : routes, vues Blade, base de données, formulaires, CRUD complet et intégration d'une librairie JavaScript.

## Aperçu

- La page `/dashboard` affiche des cartes de statistiques lues depuis la base de données.
- Un graphique Chart.js représente les mêmes statistiques.
- La page `/stats/create` permet d'ajouter une nouvelle statistique.
- Chaque carte a un lien **Modifier** et un bouton **Supprimer** (avec confirmation).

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

Avec Laravel Herd, place le dossier dans `~/Herd` : le site est alors disponible sur `http://dashboard-stats.test/dashboard`.

Sans Herd, lance :

```bash
php artisan serve
```

puis ouvre `http://127.0.0.1:8000/dashboard`.

## Routes

| Méthode | URL | Action |
|---------|-----|--------|
| GET | `/dashboard` | Affiche les statistiques et le graphique |
| GET | `/stats/create` | Formulaire d'ajout |
| POST | `/stats` | Enregistre une nouvelle statistique |
| GET | `/stats/{id}/edit` | Formulaire de modification |
| PUT | `/stats/{id}` | Enregistre les modifications |
| DELETE | `/stats/{id}` | Supprime une statistique |

## Structure

- `routes/web.php` : définition de toutes les routes
- `resources/views/dashboard.blade.php` : cartes, boutons Modifier/Supprimer et graphique
- `resources/views/stats/create.blade.php` : formulaire d'ajout
- `resources/views/stats/edit.blade.php` : formulaire de modification

## Graphique

Le graphique est généré avec Chart.js dans `resources/views/dashboard.blade.php`. Les libellés et les valeurs viennent de la base de données et sont transmis à la vue. Il se met à jour après chaque ajout, modification ou suppression.

## Prochaines étapes

- Déplacer la logique des routes dans un contrôleur (`StatController`)
- Charger Chart.js via Vite au lieu du CDN
- Ajouter d'autres types de graphiques (courbes, camemberts)

## Auteur

Minh SOUPPAYA