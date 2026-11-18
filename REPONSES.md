# Exercice 01 — Enquête dans l’architecture (WishFlix)

Réponses basées sur l’installation Laravel Sail dans `wishflix/` (WSL2, Docker, MariaDB, Redis).

## Palier 1 — Observer

1. `routes/web.php` définit `Route::get('/', ...)`, qui retourne `view('welcome')` : la vue est `resources/views/welcome.blade.php`.
2. Dans `.env` : `APP_ENV=local`, `DB_CONNECTION=mariadb`, `SESSION_DRIVER=database`.
3. `compose.yaml` définit les services `laravel.test`, `mariadb` et `redis` (plus le réseau `sail` et les volumes). C’est `laravel.test` qui sert `http://localhost` (ports 80 et 5173) ; MariaDB expose le port hôte `3306` par défaut.
4. Il y a 3 migrations : `create_users_table` (`users`, `password_reset_tokens`, `sessions`), `create_cache_table` (`cache`, `cache_locks`) et `create_jobs_table` (`jobs`, `job_batches`, `failed_jobs`). Elles sont toutes exécutées (`Ran`, batch 1).

## Palier 2 — Relier

5. `public/index.php` charge d’abord `vendor/autoload.php` avec `require`. Ce fichier appartient au dossier `vendor/`, géré par Composer.
6. `bootstrap/app.php` déclare dans `withRouting` les routes web (`routes/web.php`), les commandes console (`routes/console.php`) et l’endpoint de santé `/up`. `/up` répond bien HTTP 200.
7. `route:list` affiche 4 routes : `GET /`, `GET storage/{path}`, `PUT storage/{path}` et `GET /up`. On y retrouve bien la route de santé `/up`.
8. `config/app.php` contient `'name' => env('APP_NAME', 'Laravel')`. `env()` lit la variable d’environnement ; `'Laravel'` est la valeur par défaut si `APP_NAME` est absent.

## Palier 3 — Raisonner

9. Le seul modèle présent est `App\Models\User` (`app/Models/User.php`), lié à la table `users`. Eloquent applique la convention : nom de classe en snake_case pluriel (`User` → `users`).
10. `Controller.php` n’est pas utilisé par `/` : la route passe par une closure (`function () { return view('welcome'); }`) qui retourne directement la vue.
11. `.env` est ignoré car il contient la configuration locale et des secrets ; `.env.example` sert de modèle sans secrets et doit être versionné. `vendor/` est ignoré car les dépendances sont régénérables avec `composer install`.
12. La racine web est `public/`, donc `.env`, `config/`, `app/` ou `vendor/` ne sont pas accessibles par URL. Si le projet était à la racine web, `http://localhost/.env` pourrait exposer les identifiants et clés.

## Bonus — Artisan

1. `cache:clear` vide le cache ; `migrate:status` affiche l’état des migrations.
2. `make:controller --help` propose notamment `-m/--model`, `-r/--resource`, `--api`, `-R/--requests`, `-t/--test` (ou `--pest`) et `-p/--pivot`.
3. Dans Tinker, `config('app.name')` affiche le nom de l’application sans ouvrir `.env`.
