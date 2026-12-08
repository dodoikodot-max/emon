# Deployment guide

## Requirements
- PHP 8.2+ with extensions required by Laravel (BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, PDO MySQL, Tokenizer, XML, cURL).
- MySQL 8+, Composer 2, Nginx or Apache.

## Production setup
1. Deploy source and run `composer install --no-dev --optimize-autoloader`.
2. Copy `.env.example` to `.env`; set production APP_KEY, APP_URL, database credentials, mail transport, and `APP_DEBUG=false`.
3. Run `php artisan key:generate` once, then `php artisan migrate --force --seed`.
4. Ensure `storage` and `bootstrap/cache` are writable by the PHP-FPM user. Evidence remains on the private local disk; do not expose `storage/app/private` through web server aliases.
5. Run `php artisan config:cache && php artisan route:cache && php artisan view:cache`.
6. Configure a daily scheduler: `* * * * * cd /path/to/app && php artisan schedule:run >> /dev/null 2>&1`.
7. Back up MySQL and private evidence storage under the bank's retention and recovery policy. Use TLS, restricted network access, and centralized log monitoring.

## Demo accounts
All three demo accounts use `ChangeMe123!` and require replacement with a strong unique password before production. Disable or remove demo accounts before production deployment.
