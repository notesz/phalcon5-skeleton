# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

Phalcon 5 skeleton application for PHP 8.4+ with multi-module architecture, service provider pattern, master/slave database support, Redis caching, Keycloak SSO, task queuing, and Webpack-based frontend asset pipeline.

Requires the Phalcon 5 PHP extension (`ext-phalcon`).

### Global Helper Functions

`app/helpers.php` (autoloaded via Composer) provides `dumpp(...$vars)` for debug dumping and `ddd(...$vars)` for dump-and-die.

## Common Commands

```bash
# Install PHP dependencies
composer install

# Run database migrations
php ./vendor/bin/phalcon-migrations run

# Build frontend assets (JS/SCSS → public/assets/)
npm run build

# Watch frontend assets for changes
npm run watch

# Run CLI tasks
./cli <task> <action> [params...]
./cli queue          # Process task queue
./cli version        # Show version
./cli help           # Show help
```

## Architecture

### Bootstrap Flow

- **Common**: `app/bootstrap_common.php` — shared logic: path constants, Composer autoload, dotenv loading with required var validation (`ENVIRONMENT`, `MODULES`), configurable timezone (`TIMEZONE` env var, default `Europe/Budapest`), environment-dependent error reporting.
- **Web**: `public/index.php` → `app/bootstrap_web.php` → requires `bootstrap_common.php` → FactoryDefault DI → module registration → service providers → router dispatch. Production exceptions return generic "Internal Server Error" and log to error_log.
- **CLI**: `cli` → `app/bootstrap_cli.php` → requires `bootstrap_common.php` → CliDI → CLI module → task dispatch via `$argv` (task, action, params).

### Multi-Module System

Active modules are configured via the `MODULES` env var (comma-separated, default: `frontend,test`). Each module lives in `app/modules/<name>/` with its own `Module.php`, controllers, views, and route definitions. Modules are registered dynamically during bootstrap using `\Skeleton\Modules\<Ucfirst(name)>\Module` class naming.

Three modules exist:
- **frontend**: Main web module — IndexController, ErrorController, KeycloakController. Keycloak routes conditionally loaded.
- **test**: Development/testing module — LogController, PhpinfoController (dev-only, returns 404 in non-dev), XdebugController, ImageController, FilestorageController, CacheController, XlsController. Has its own route files for image, filestorage, xls, and xdebug.
- **cli**: CLI tasks — HelpTask, MainTask (delegates to HelpTask), VersionTask, TestTask, QueueTask. Registered separately in `bootstrap_cli.php`.

### Service Providers

All services are registered through provider classes in `app/providers/` implementing `Phalcon\Di\ServiceProviderInterface`. The registry in `app/config/providers.php` maintains separate lists for `cli` and `web` contexts. Providers are instantiated and registered against the DI container during bootstrap.

17 providers exist: ConfigProvider, DatabaseProvider, DatabaseSlaveProvider, RedisProvider, CookiesProvider (encryption enabled), RouterProvider, HelperProvider, LogProvider, QueueProvider, ImageProvider, PaginationProvider, FileStorageProvider, XlsProvider, UrlProvider, SessionProvider, FlashProvider, KeycloakProvider. CLI context uses 11 of these (no Cookies, Router, Pagination, Url, Session, Flash).

### Routing

Routes are defined per-module in `app/modules/<name>/config/routes.php`. The main `app/config/routes.php` iterates over active modules and includes their route files. Keycloak routes are conditionally loaded based on config.

### Configuration

Environment-driven via `.env` (copy from `.env.example`). Loaded with `vlucas/phpdotenv` in `bootstrap_common.php` and assembled into Phalcon Config in `app/config/config.php`. Key settings: database master/slave (utf8mb4), Redis, SMTP (with `MAIL_SMTP_ALLOW_SELF_SIGNED` option), Keycloak, environment mode. Git revision read from `.git/HEAD` file (no exec).

### Key Patterns

- **Controller inheritance**: Module controllers extend module's `ControllerBase` (empty, for future module-specific logic) which extends `app/common/controllers/ControllerBase.php`. The common base handles Keycloak user initialization and provides `forward404()`.
- **Model base**: Models extend `app/common/models/ModelBase.php` for master/slave connection setup. All models use typed properties with return types on getters/setters.
- **Loggable behavior** (`app/common/behaviors/Loggable.php`): Attach to models for automatic audit logging of INSERT/UPDATE/DELETE with diff tracking. Uses `match` expression and `JSON_UNESCAPED_UNICODE`.
- **HttpBehavior trait** (`app/common/traits/HttpBehavior.php`): Provides `jsonResponse()` with typed parameters for API endpoints.
- **Library classes** (`app/libraries/`, namespace `Skeleton\Library`): Utility wrappers for Queue, Log, Image, Filestorage, Pagination, Xls, Keycloak, Helper — instantiated via their respective providers.
- **Queue system**: Database-backed (`app/common/models/Queue.php`), processed by `./cli queue` via cron scheduler, with retry logic (max 5 attempts). Statuses: NEW → PENDING → SUCCESS/ERROR/DIE. Job handlers live in `app/queue/` (currently: `Mail.php` for email sending via PHPMailer). Queue handler class is validated with `class_exists()` before instantiation.

### Frontend Assets

Webpack 5 compiles JS and SCSS from `src/phalcon-skeleton/` to `public/assets/phalcon-skeleton/` with hash-based versioning. Uses Bootstrap 5, jQuery, and Popper.js.

### Database Migrations

Located in `db/migrations/<version>/`. Run with `php ./vendor/bin/phalcon-migrations run`.

### Testing

PHPUnit 11.5 unit tests in `tests/` (54 tests, 72 assertions). Requires Phalcon extension — run in Docker container.

```bash
# Run all tests
docker exec -it <php-container> vendor/bin/phpunit

# Composer scripts
composer test              # All tests
composer test:unit         # Unit tests only
composer test:coverage     # HTML coverage report
```

Test base classes in `tests/_support/`:
- `TestCase` — no DI, for pure function tests (Helper static methods)
- `PhalconTestCase` — sets up/tears down Phalcon DI container per test

Test coverage:
- `tests/Unit/Library/HelperTest.php` — getFriendlyName, getFileSizeFormat, getRandomString, getUuid, getClientIp
- `tests/Unit/Library/XlsTest.php` — addRow, getAlphas, setTitle, DEFAULT_TITLE
- `tests/Unit/Library/QueueTest.php` — MAX_ERROR_COUNT, model status constants, model getters/setters
- `tests/Unit/Common/Traits/HttpBehaviorTest.php` — jsonResponse (status codes, content types, JSON encoding)
- `tests/Unit/Common/Behaviors/LoggableTest.php` — notify (INSERT/DELETE/UPDATE), logging disabled, unknown events

Environment variables for tests come from `phpunit.xml.dist` `<php>` block (no `.env` needed). When mocking Phalcon models, use `Phalcon\Mvc\Model` (not `ModelInterface`) because `toArray()`, `getOldSnapshotData()`, `getUpdatedFields()` are on the concrete class. Note that Phalcon Model mock-on magic property access (`$model->id`) does not work — verify data via `toArray()` return values instead.

Documentation: `docs/unit-testing.md`.

### Namespace Root

`Skeleton\` — modules use `Skeleton\Modules\<Name>\`, providers use `Skeleton\Providers\`, libraries use `Skeleton\Library\`, queue handlers use `Skeleton\Queue\`, common code uses `Skeleton\Common\{Models,Controllers,Behaviors,Traits}`.
