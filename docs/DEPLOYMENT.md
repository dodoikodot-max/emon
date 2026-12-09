# Deployment guide

## Requirements

- PHP 8.3+ and Laravel 13-compatible PHP extensions (BCMath, Ctype, cURL, Fileinfo, JSON, Mbstring, OpenSSL, PDO MySQL, Tokenizer, XML).
- MySQL 8+, Composer 2, Nginx or Apache.

## Local setup

Use `.env.example` as the starting point. The local defaults use file-backed cache/session and a synchronous queue so a fresh database does not need cache, session, or queue tables. Create the database first, then run `composer update` to resolve compatible packages and generate `composer.lock`, followed by `php artisan key:generate` and `php artisan migrate --seed`.

## Production setup

1. Resolve and test dependencies on PHP 8.3, commit `composer.lock`, then deploy source and run `composer install --no-dev --optimize-autoloader`.
2. Set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, a secure `APP_KEY`, database credentials, mail transport, and an appropriate cache/session/queue backend in `.env`.
3. Run `php artisan migrate --force`. Do not seed demo accounts in production.
4. Ensure `storage` and `bootstrap/cache` are writable by the PHP-FPM user. Evidence remains on the private local disk; do not expose `storage/app/private` through web server aliases.
5. Run `php artisan config:cache && php artisan route:cache && php artisan view:cache` after verifying routes are cacheable.
6. Configure a daily scheduler: `* * * * * cd /path/to/app && php artisan schedule:run >> /dev/null 2>&1`.
7. Back up MySQL and private evidence storage under the organization's retention and recovery policy. Use TLS, restricted network access, and centralized log monitoring.

## Demo data

The seeder's users and any sample records are for local demonstration only. Replace demo credentials and use only approved, authorized data in production. Never put real confidential audit or customer data in a public Git repository.
