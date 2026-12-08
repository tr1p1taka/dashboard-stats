# Dashboard Stats

Mini application Laravel qui affiche un tableau de bord de statistiques, avec un graphique mis à jour en direct et la gestion complète des données (ajout, modification, suppression).

Projet d'apprentissage réalisé pour découvrir Laravel : routes, contrôleur, modèle Eloquent, migrations, vues Blade, validation de formulaires, Chart.js et requêtes `fetch` en JSON.

## Fonctionnalités

- Affichage des statistiques sous forme de cartes
- Graphique en barres généré avec Chart.js
- Ajout et suppression de statistiques sans rechargement de page (fetch + JSON)
- Graphique et cartes mis à jour en temps réel après chaque action
- Modification d'une statistique via un formulaire dédié
- Validation des formulaires avec messages d'erreur en français
- Messages de confirmation après chaque action

## Technologies

- PHP 8.5
- Laravel 13
- Blade
- JavaScript (fetch, JSON)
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
| GET | `/stats/data` | Renvoie les statistiques en JSON |
| GET | `/stats/create` | Formulaire d'ajout |
| POST | `/stats` | Enregistre une statistique (HTML ou JSON) |
| GET | `/stats/{stat}/edit` | Formulaire de modification |
| PUT | `/stats/{stat}` | Enregistre la modification |
| DELETE | `/stats/{stat}` | Supprime la statistique (HTML ou JSON) |

## Structure

- `routes/web.php` : définition des routes
- `app/Http/Controllers/StatController.php` : gère l'affichage, l'ajout, la modification et la suppression (réponses HTML ou JSON), avec validation
- `app/Models/Stat.php` : modèle Eloquent
- `database/migrations/` : structure de la table des statistiques
- `database/seeders/StatSeeder.php` : données de départ
- `resources/views/dashboard.blade.php` : dashboard dynamique et graphique
- `resources/views/stats/create.blade.php` : formulaire d'ajout
- `resources/views/stats/edit.blade.php` : formulaire de modification

## Prochaines étapes

- Modifier une statistique sans quitter la page
- Ajouter l'authentification des utilisateurs
- Mettre en place des tests automatisés
- Rafraîchir automatiquement le dashboard à intervalle régulier
- Ajouter d'autres types de graphiques

## Auteur

Minh SOUPPAYA