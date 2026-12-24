# Plexha

Plexha is a mobile-first local discovery and opportunities platform for Buea. Students discover local businesses, offers, jobs, internships, events and other opportunities. Businesses manage listings and review applications in their portal; administrators moderate businesses and listings.

## Stack

- Laravel 11 / PHP 8.2+
- MySQL or MariaDB (SQLite is available for local development)
- Blade views and a shared stylesheet at `public/css/plexa.css`
- Laravel Sanctum API under `/api/v1`
- Database-backed sessions, cache and queues by default

## Local setup

1. Install PHP 8.2+, Composer, and a supported database.
2. Install dependencies and make a local environment file:

   ```sh
   composer install
   cp .env.example .env
   php artisan key:generate
   ```

3. Set the database connection in `.env`, create the database, then run:

   ```sh
   php artisan migrate --seed
   php artisan storage:link
   php artisan serve
   ```

4. Open the URL printed by Artisan. The public site, student portal, business portal and admin portal use the same app and database.

Demo data is deliberately separate from the normal seeders. For a local environment only, use `php artisan db:seed --class=DemoSeeder`; its sample accounts use the password `password`. The Old Town Prints sample listings start pending admin review. Never use demo seeders on a live database.

## Deployment

Read [DEPLOYMENT.md](DEPLOYMENT.md) for the production environment, release steps, queue/scheduler setup, storage, and operational notes. The web server document root must be the project's `public/` directory.

## Project map

- `routes/web.php`, `routes/api.php`: web and versioned API routes
- `app/Http/Controllers`: public, student, business, admin and API endpoints
- `app/Services`: moderation, applications, notifications and other business rules
- `app/Models`, `app/Enums`: persisted domain objects and state/type values
- `database/migrations`, `database/seeders`: schema and baseline/demo data
- `resources/views`: Blade interfaces; layouts are in `resources/views/components/layout`
- `public/css/plexa.css`: current app styling
- `AI_HANDOFF.md`: deeper codebase map and current product behavior

## Frontend assets

The active Blade layouts link to the checked-in stylesheet at `public/css/plexa.css`. The Vite setup is present for `resources/css/app.css` and `resources/js/app.js`, but these layouts do not currently load the Vite bundle. A Vite build is therefore not part of the current production release steps unless the layouts are changed to use it.
