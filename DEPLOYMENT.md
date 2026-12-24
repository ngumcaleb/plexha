# Production deployment

This guide prepares a release of the current Laravel application on a conventional PHP host. It does not depend on a specific cloud provider. Keep the deployment target's PHP, database, HTTPS, and worker details alongside the actual release checklist.

## Requirements

- PHP 8.2 or newer, Composer 2, and the PHP extensions required by Laravel and the locked Composer dependencies. Check the host with `composer check-platform-reqs` after installing dependencies.
- MySQL/MariaDB is the recommended production database. SQLite can work for small single-instance deployments, but database-backed sessions, cache, and queue storage must be on persistent storage.
- A web server configured with the project `public/` directory as its document root. Never expose the project root, `.env`, `storage/`, or `vendor/` as the public document root.
- Writable `storage/` and `bootstrap/cache/` directories for the PHP-FPM/web-server user.
- HTTPS and a real mail transport if account or application email is expected to reach users.

## Production environment

Create a private environment file on the host or set the equivalent environment variables in the hosting provider. Do not commit production credentials. At minimum, configure:

```dotenv
APP_NAME=Plexha
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.example
APP_KEY=<stable-generated-secret>

DB_CONNECTION=mysql
DB_HOST=<database-host>
DB_PORT=3306
DB_DATABASE=<database-name>
DB_USERNAME=<least-privilege-user>
DB_PASSWORD=<database-password>

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=database
FILESYSTEM_DISK=public

MAIL_MAILER=<configured-mail-transport>
MAIL_FROM_ADDRESS=<verified-sender-address>
MAIL_FROM_NAME="${APP_NAME}"
```

Use the same `APP_KEY` across releases and all web/worker instances. Generate it once with `php artisan key:generate --show` and store it in the secret manager; do not rotate it casually because encrypted application data and user sessions depend on it. Set `APP_URL` to the canonical HTTPS URL. Keep `APP_DEBUG=false` in production. Configure a real mail transport before relying on email delivery. Firebase Cloud Messaging is optional and remains disabled unless `FCM_ENABLED=true` and a valid `FCM_SERVER_KEY` is configured.

Set `PLEXA_ADMIN_EMAIL` and `PLEXA_ADMIN_PASSWORD` only during the initial core seeding if the first administrator should be created by `RolesAndPermissionsSeeder`. The seeder also accepts `PLEXA_ADMIN_NAME`. Provide these values to the initial seed command, then remove the password from the runtime environment. Alternatively create the first administrator through a controlled operator workflow. Do not use the demo credentials on a live service.

## First release

Run commands from the application root. Back up any existing database before an upgrade.

1. Deploy a release with `composer.lock` and install production dependencies:

   ```sh
   composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader
   ```

2. Configure production environment variables and create an empty database and least-privilege database user. Ensure Laravel's database session/cache/queue tables are included in the migrations.

3. Run migrations and, on first install only, seed the baseline roles, permissions, notification templates, and categories:

   ```sh
   php artisan migrate --force
   php artisan db:seed --force
   ```

   The regular `DatabaseSeeder` does not seed sample users or listings. `DemoSeeder` is explicitly local-only and must not be run in production. New business listings remain pending admin review until an administrator approves them; deployment does not publish them automatically.

4. Create the public upload link and cache production framework metadata:

   ```sh
   php artisan storage:link
   php artisan optimize
   ```

5. Point the web server at `public/`, enable HTTPS, and verify `https://your-domain.example/up` returns a healthy response.

The current Blade layouts load `public/css/plexa.css` directly. The checked-in Vite configuration is not currently used by those layouts, so `npm run build` is not needed for the present UI. If templates start using `@vite`, install the locked Node dependencies and run `npm ci && npm run build` during the release, then deploy `public/build` with the release.

## Every subsequent release

Use immutable release directories or an equivalent atomic release process where possible. Keep `.env`, uploaded files, and other persistent data outside the replaceable release directory (or preserve them carefully). Back up the database before schema changes.

```sh
composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader
php artisan down
php artisan migrate --force
php artisan optimize
php artisan up
```

For a zero-downtime or multi-instance deploy, use the hosting platform's coordinated maintenance/rolling-release procedure rather than toggling maintenance mode independently on each host. If a release fails, roll back application code and follow the migration's rollback plan; restoring a database backup may be required for destructive schema changes.

## Persistent processes and scheduled work

Laravel's scheduler runs `plexa:expire-listings` every day at 00:05. Configure one scheduler trigger per environment (not one per web instance):

```cron
* * * * * cd /path/to/current && php artisan schedule:run >> /dev/null 2>&1
```

The default queue driver is `database`. If the application uses queued jobs in production, run a supervised worker and restart it on releases:

```sh
php artisan queue:work --sleep=3 --tries=3 --timeout=90
php artisan queue:restart
```

Keep the worker under the host's process supervisor; do not start it as a one-off deploy shell process. Monitor failed jobs with `php artisan queue:failed` and retry only after investigating the cause. If no asynchronous jobs are active, a worker is not required yet.

## Files, backups, and operations

- Persist `storage/app/public` (or move public uploads to object storage) across releases and instances. The `public/storage` symlink exposes these uploaded files. Back up uploads and the database on a schedule and verify restoration periodically.
- Grant write access only where needed: `storage/` and `bootstrap/cache/`. Keep source and configuration read-only to the runtime user where practical.
- Monitor application and web-server errors, database availability, disk space, scheduled task execution, queue health, and mail delivery.
- Keep secrets out of source control and logs. The checked-in `.env.example` is a local-development template, not a production configuration.
- Do not run `php artisan migrate:fresh`, `db:wipe`, or demo seeders against production data.

## Release smoke checklist

- `/up` responds successfully over HTTPS and redirects/canonical URL behavior is correct.
- Public discovery shows only approved, active listings; pending listings remain private until admin approval.
- Student and business sign-in, sign-out, and role-specific portal access work.
- A business can create a listing and review its applicants; an eligible student can submit an application.
- Uploads can be viewed after a new release, mail is delivered through the configured transport, and scheduled expiration executes.
- `APP_DEBUG` is off and no environment/configuration files are web-accessible.
