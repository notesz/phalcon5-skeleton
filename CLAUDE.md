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

- **Web**: `public/index.php` → `app/bootstrap_web.php` → FactoryDefault DI → module registration → service providers → router dispatch
- **CLI**: `cli` → `app/bootstrap_cli.php` → CliDI → CLI module → task dispatch via `$argv` (task, action, params)

### Multi-Module System

Active modules are configured via the `MODULES` env var (comma-separated, default: `frontend,test`). Each module lives in `app/modules/<name>/` with its own `Module.php`, controllers, views, and route definitions. Modules are registered dynamically during bootstrap using `\Skeleton\Modules\<Ucfirst(name)>\Module` class naming.

Three modules exist:
- **frontend**: Main web module — IndexController, ErrorController, KeycloakController. Keycloak routes conditionally loaded.
- **test**: Development/testing module — LogController, PhpinfoController, ImageController, FilestorageController, CacheController, XlsController. Has its own route files for image, filestorage, and xls.
- **cli**: CLI tasks — HelpTask, MainTask, VersionTask, TestTask, QueueTask. Registered separately in `bootstrap_cli.php`.

### Service Providers

All services are registered through provider classes in `app/providers/` implementing `Phalcon\Di\ServiceProviderInterface`. The registry in `app/config/providers.php` maintains separate lists for `cli` and `web` contexts. Providers are instantiated and registered against the DI container during bootstrap.

17 providers exist: ConfigProvider, DatabaseProvider, DatabaseSlaveProvider, RedisProvider, CookiesProvider, RouterProvider, HelperProvider, LogProvider, QueueProvider, ImageProvider, PaginationProvider, FileStorageProvider, XlsProvider, UrlProvider, SessionProvider, FlashProvider, KeycloakProvider. CLI context uses 11 of these (no Cookies, Router, Pagination, Url, Session, Flash).

### Routing

Routes are defined per-module in `app/modules/<name>/config/routes.php`. The main `app/config/routes.php` iterates over active modules and includes their route files. Keycloak routes are conditionally loaded based on config.

### Configuration

Environment-driven via `.env` (copy from `.env.example`). Loaded with `vlucas/phpdotenv` and assembled into Phalcon Config in `app/config/config.php`. Key settings: database master/slave, Redis, SMTP, Keycloak, environment mode.

### Key Patterns

- **Controller inheritance**: Module controllers extend module's `ControllerBase` which extends `app/common/controllers/ControllerBase.php`. The common base handles Keycloak user initialization and provides `forward404()`.
- **Model base**: Models extend `app/common/models/ModelBase.php` for shared behavior.
- **Loggable behavior** (`app/common/behaviors/Loggable.php`): Attach to models for automatic audit logging of INSERT/UPDATE/DELETE with diff tracking.
- **HttpBehavior trait** (`app/common/traits/HttpBehavior.php`): Provides `jsonResponse()` for API endpoints.
- **Library classes** (`app/libraries/`, namespace `Skeleton\Library`): Utility wrappers for Queue, Log, Image, Filestorage, Pagination, Xls, Keycloak, Helper — instantiated via their respective providers.
- **Queue system**: Database-backed (`app/common/models/Queue.php`), processed by `./cli queue` via cron scheduler, with retry logic (max 5 attempts). Statuses: NEW → PENDING → SUCCESS/ERROR/DIE. Job handlers live in `app/queue/` (currently: `Mail.php` for email sending via PHPMailer).

### Frontend Assets

Webpack 5 compiles JS and SCSS from `src/phalcon-skeleton/` to `public/assets/phalcon-skeleton/` with hash-based versioning. Uses Bootstrap 5, jQuery, and Popper.js.

### Database Migrations

Located in `db/migrations/<version>/`. Run with `php ./vendor/bin/phalcon-migrations run`.

### Namespace Root

`Skeleton\` — modules use `Skeleton\Modules\<Name>\`, providers use `Skeleton\Providers\`, libraries use `Skeleton\Library\`, queue handlers use `Skeleton\Queue\`, common code uses `Skeleton\Common\{Models,Controllers,Behaviors,Traits}`.