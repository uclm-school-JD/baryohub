# BaryoHub database setup and deployment

Working branch: `main`. Laravel 12, PHP 8.2+.

## Local XAMPP MySQL

1. Start MySQL and Apache in XAMPP.
2. In phpMyAdmin (http://localhost/phpmyadmin/), import `database/create-local-mysql.sql` or paste its contents into the server-level SQL tab. It creates the database if absent; it does not erase data.
3. Run `composer install` and `npm ci`. Copy `.env.example` to `.env` only if absent. Set DB_CONNECTION=mysql, DB_HOST=127.0.0.1, DB_PORT=3306, DB_DATABASE=baryohub_laravel, DB_USERNAME=root and your local password (empty only for default local XAMPP). Remove any obsolete DB_URL override. Generate APP_KEY only if empty.
4. Back up any existing database before migrating. Run:

```powershell
php artisan config:clear
php artisan migrate
php artisan baryohub:db-check
npm.cmd run build
php artisan serve
```

The verification command requires the mysql connection and PDO driver, runs SELECT 1 and checks required tables. A nonzero exit means the check failed; it does not print credentials. It does not test every application feature. Existing SQLite data is not copied automatically.

## Persistent administrator

After local migrations and a successful database check, open a second terminal and run `php artisan baryohub:create-admin`. Enter private credentials and confirm. If an account already exists, use `php artisan baryohub:grant-admin your-email@example.test --verify` only for an account you control; confirm the prompt. Normal migrations and restarts preserve the account. Do not run destructive migrations or reset commands on active databases.

## Railway MySQL deployment

Use the existing Railway project if available. Deploy the GitHub repository and select the main branch. Add a MySQL database in the same project (or reuse an existing one). The following variables belong in the **BaryoHub web service**, not in the database service. These examples assume the database service is named MySQL; adjust reference names if different.

```dotenv
APP_NAME=BaryoHub
APP_ENV=production
APP_DEBUG=false
APP_KEY=<unique stable base64 key>
APP_URL=<actual HTTPS Railway domain>
DB_CONNECTION=mysql
DB_HOST=${{MySQL.MYSQLHOST}}
DB_PORT=${{MySQL.MYSQLPORT}}
DB_DATABASE=${{MySQL.MYSQLDATABASE}}
DB_USERNAME=${{MySQL.MYSQLUSER}}
DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}
RAILPACK_PHP_EXTENSIONS=pdo_mysql
RAILPACK_SKIP_MIGRATIONS=true
SESSION_SECURE_COOKIE=true
LOG_CHANNEL=stderr
```

Generate the key privately with `php artisan key:generate --show` locally (never share it or regenerate an existing deployment key). Remove any stale DB_URL override. Set a real SMTP mailer for actual password setup and reset email delivery; never commit secrets. Set APP_URL to the generated domain in the web service's Networking settings.

Railpack detects Laravel, installs dependencies and builds Vite assets. The repository's railway.toml runs migrations and the MySQL verification command before starting the app, with /up as the health check. Skip Railpack's additional startup migrations using the variable above. Back up an existing cloud database before deploying schema changes. The cloud MySQL database is separate from XAMPP; data is not automatically copied.

After deploying, provision the administrator separately in the Railway web service's authorized interactive terminal (for example Railway SSH if available). Run `php artisan baryohub:create-admin` after migrations. Verify you are targeting the correct cloud database. Do not pass passwords as arguments, put them into source files, or create a default shared administrator. This operator action is not part of automatic deployment.

After deploying, confirm the pre-deploy logs show both MySQL checks OK, check the /up endpoint and test registration, login and document requests with fictional records. Configure backups, authorization and email before handling actual resident data.

## Verification status

- Local database creation SQL: available.
- MySQL verification command: available; runtime execution not yet confirmed.
- Railway configuration: available; account provisioning, build and live deployment not yet verified.

Official references: https://docs.railway.com/databases/mysql and https://railpack.com/languages/php/

## Release verification
December 16, 2026: 56 Laravel tests passed (237 assertions) and the frontend build passed on the merged release candidate. Live Railway, production MySQL and SMTP have not been independently verified. Use the current main branch and test all three roles with fictional data.
