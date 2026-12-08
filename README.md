# Dashboard Stats

Mini application Laravel qui affiche un tableau de bord de statistiques, avec un graphique et la gestion complète des données (ajout, modification, suppression).

Projet d'apprentissage réalisé pour découvrir Laravel : routes, contrôleur, modèle Eloquent, migrations, vues Blade, validation de formulaires et Chart.js.

## Fonctionnalités

- Affichage des statistiques sous forme de cartes
- Graphique en barres généré avec Chart.js
- Ajout d'une statistique via un formulaire
- Modification et suppression d'une statistique
- Validation des formulaires avec messages d'erreur en français
- Messages de confirmation après chaque action

## Technologies

- PHP 8.5
- Laravel 13
- Blade
- SQLite / base de données Laravel
- Chart.js
- Laravel Herd (environnement local)

## Installation

```bash
git clone https://github.com/tr1p1taka/dashboard-stats.git
cd dashboard-stats
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed --class=StatSeeder
npm install
```

Dans le fichier `.env`, vérifiez la langue :

```
APP_LOCALE=fr
APP_FALLBACK_LOCALE=fr
```

Avec Laravel Herd, placez le dossier dans `~/Herd` : le site est alors disponible sur `http://dashboard-stats.test/dashboard`.

Sans Herd, lancez :

```bash
php artisan serve
```

puis ouvrez `http://127.0.0.1:8000/dashboard`.

## Routes

| Méthode | Adresse | Action |
|---|---|---|
| GET | `/dashboard` | Affiche le dashboard |
| GET | `/stats/create` | Formulaire d'ajout |
| POST | `/stats` | Enregistre une statistique |
| GET | `/stats/{stat}/edit` | Formulaire de modification |
| PUT | `/stats/{stat}` | Enregistre la modification |
| DELETE | `/stats/{stat}` | Supprime la statistique |

## Structure

- `routes/web.php` : définition des routes
- `app/Http/Controllers/StatController.php` : logique des statistiques et validation
- `app/Models/Stat.php` : modèle Eloquent
- `database/migrations/` : structure de la table des statistiques
- `database/seeders/StatSeeder.php` : données de départ
- `resources/views/dashboard.blade.php` : dashboard et graphique
- `resources/views/stats/create.blade.php` : formulaire d'ajout
- `resources/views/stats/edit.blade.php` : formulaire de modification

## Prochaines étapes

- Ajouter l'authentification des utilisateurs
- Mettre en place des tests automatisés
- Améliorer le design (CSS)
- Ajouter d'autres types de graphiques

## Auteur

Minh SOUPPAYA