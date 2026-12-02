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

## Séance 2 — Sous le capot

### C1 — Ce que devient `{{ ... }}`

1. Blade compile les vues dans `storage/framework/views/` (fichiers PHP au nom haché). `{{ $game->title }}` devient par exemple `<?php echo e($game->title); ?>` (`CompilesEchos::compileRegularEchos`).
2. Le fichier compilé est du PHP pur : un `@forelse` devient des structures `if`/`foreach`.
3. `{{ }}` passe par `e()`, qui utilise `htmlspecialchars(...)` pour échapper le HTML (protection XSS).
4. `{{ }}` échappe le contenu ; `{!! !!}` l’affiche brut sans échappement (`compileRawEchos`).
5. `php artisan view:clear` vide le cache des vues compilées ; Laravel recompile les vues à la demande au rendu suivant.

### C2 — Qui répond à `->whereNumber('id')`

6. `whereNumber` est défini dans le trait `CreatesRegularExpressionRouteConstraints` ; la contrainte est la regex `[0-9]+`.
7. Elle délègue à `assignExpressionToParameters(...)`, qui appelle `Route::where(...)` pour associer le paramètre `id` à la regex.
8. Le trait est utilisé dans la classe `Illuminate\Routing\Route` (`use CreatesRegularExpressionRouteConstraints`).
9. `Route::where(...)` range les contraintes dans la propriété `$wheres`.
10. `whereAlpha` → `[a-zA-Z]+`, `whereAlphaNumeric` → `[a-zA-Z0-9]+`. `abc` passe `whereAlpha`, `abc123` passe `whereAlphaNumeric`, mais pas `whereNumber`. Même principe pour `whereUuid`, `whereUlid`, `whereIn`, etc.
11. `->where('id', '[0-9]+')` est équivalent à `->whereNumber('id')` ; c’est un raccourci.

### C3 — De `abort(404)` à la page 404

12. Le helper global `abort(...)` appelle `app()->abort(...)`.
13. Pour un 404, `Application::abort` lève `NotFoundHttpException` ; pour les autres codes, `HttpException`.
14. Le handler passe par `renderHttpException` puis `getHttpExceptionView`, qui cherche `errors::404` pour afficher la vue.
15. Si `errors::404` n’existe pas, il tente la vue de famille `errors::4xx`, puis le rendu par défaut du framework.
16. `RegisterErrorViewPaths` enregistre le namespace `errors` d’abord sur `resources/views/errors` de l’application, puis sur les vues du framework : la 404 du projet prime.
17. Une URL inconnue lève aussi `NotFoundHttpException` pendant le routage, puis suit le même traitement.
18. `abort(403)` suit la même logique : `errors::403`, sinon `errors::4xx`, sinon fallback.
19. En résumé : `abort(404)` ou URL inconnue → `NotFoundHttpException` → `Handler::renderHttpException` → `errors::404`. Comme `resources/views/errors/404.blade.php` existe, c’est la 404 personnalisée qui s’affiche.

## Séance 3 — Sous le capot

### C1 — Comment `Game` devine sa table

1. `Model::getTable()` retourne `$this->table ?? Str::snake(Str::pluralStudly(class_basename($this)))`.
2. `App\Models\Game` → `Game` → `Games` → `games`.
3. `GameReview` → `GameReviews` → `game_reviews`.
4. Pour imposer un nom, définir `protected $table = 'nom_de_table';` dans le modèle.

### C2 — Comment `belongsToMany` devine la table pivot

5. Sans nom fourni, `belongsToMany` appelle `joiningTable(...)`.
6. `joiningTable` construit les segments snake_case des deux modèles (`game`, `platform`).
7. Il trie les segments avec `sort($segments)` puis fait `strtolower(implode('_', $segments))` → `game_platform`.
8. Depuis `Platform::games()`, l’ordre initial change mais le tri donne aussi `game_platform` : les deux côtés visent la même table.
9. `(new App\Models\Game)->joiningTable(App\Models\Platform::class)` retourne `game_platform`.
10. Pour `User` et `Game`, la table pivot est `game_user`.

### C3 — `$game->title` et `$game->category`

11. `__get` intercepte l’accès aux propriétés non déclarées et appelle `getAttribute($key)`.
12. `getAttribute` vérifie d’abord les attributs/colonnes (`$attributes`, casts), puis les relations (`relationLoaded`, `getRelationValue`).
13. `title` suit le chemin attribut (colonne) ; `category` suit le chemin relation.
14. Pour `category`, `getRelationshipFromMethod` appelle la méthode `Game::category()` (`app/Models/Game.php`).
15. Si cette méthode ne retourne pas un objet `Relation`, Eloquent lève une `LogicException`.
16. `relationLoaded('category')` passe à `true` après le premier accès ; le résultat est mémorisé dans `$this->relations` via `setRelation`.
17. 1ère lecture → requête SQL si la relation n’est pas chargée ; 2e lecture → valeur en mémoire, 0 requête supplémentaire.
18. Avec 20 jeux sans eager loading : 1 requête pour la liste + 20 pour les catégories = 21 requêtes. `with('category')` évite ce N+1.
19. `$game->category` passe par `__get` → `getAttribute` ; si la relation n’est pas chargée, Eloquent appelle `category()`, exécute la requête, stocke le modèle dans `relations['category']` et le retourne. Les accès suivants lisent directement ce cache mémoire.

## Séance 4 — Sous le capot

### C1 — D’où vient `when()`

1. `when()` n’est pas définie directement dans `Eloquent\Builder` ; elle vient du trait `Conditionable` (`Illuminate\Conditionable\Traits\Conditionable`).
2. Si la valeur est falsy (`null`, chaîne vide…), `when` ne modifie pas la requête et retourne `$this`.
3. Le callback reçoit `($this, $value)` ; s’il retourne `null`, `?? $this` renvoie le builder.
4. `Game::where('featured', true)->when(null, fn ($q) => $q->where('rating', '>', 9))->toSql()` ignore le `when` : le SQL ne garde que la condition sur `featured`.

### C2 — Comment `paginate()` fabrique les pages

5. `paginate` résout la page courante (`resolveCurrentPage`), compte le total (`getCountForPagination`), récupère les éléments avec `forPage(...)->get(...)`, puis construit le paginateur.
6. En général 2 requêtes SQL : un `count(*)` pour le total, puis le `select ... limit ... offset ...` de la page.
7. Pour `page=3` et 5 éléments par page : `offset 10` et `limit 5` (`Query\Builder::forPage`).
8. Le résultat est un `Illuminate\Pagination\LengthAwarePaginator` avec `total()`, `currentPage()`, `lastPage()`, `perPage()`.
9. Laravel lit `?page=...`, compte le total, récupère la tranche demandée et l’encapsule dans le paginateur. La vue affiche les items et les liens (`links()`), et `withQueryString()` conserve les filtres dans la pagination.
