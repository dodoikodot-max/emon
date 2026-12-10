@echo off
setlocal
cd /d "%~dp0"

echo === E-MON local setup (Laragon / Windows) ===
where php >nul 2>nul || (echo ERROR: PHP not found. Open Laragon Terminal with PHP 8.3 selected.& exit /b 1)
where composer >nul 2>nul || (echo ERROR: Composer not found in PATH.& exit /b 1)

php -r "exit(PHP_VERSION_ID >= 80300 ? 0 : 1);" || (echo ERROR: PHP 8.3 or newer is required. Check `php -v`.& exit /b 1)
php -r "exit(extension_loaded('zip') ? 0 : 1);" || (echo ERROR: Enable extension=zip in the active php.ini. Check `php --ini`, then restart Laragon Terminal.& exit /b 1)

if not exist .env (
  copy .env.example .env >nul || (echo ERROR: Could not copy .env.example to .env.& exit /b 1)
  echo Created .env from .env.example. Check DB_DATABASE, DB_USERNAME, and DB_PASSWORD before continuing.
)

if not exist storage\framework\cache mkdir storage\framework\cache
if not exist storage\framework\sessions mkdir storage\framework\sessions
if not exist storage\framework\views mkdir storage\framework\views
if not exist storage\logs mkdir storage\logs
if not exist bootstrap\cache mkdir bootstrap\cache

if exist composer.lock (
  echo Installing pinned Composer dependencies...
  composer install || exit /b 1
) else (
  echo No composer.lock is committed yet; resolving compatible dependencies with Composer...
  composer update || exit /b 1
  echo NOTE: Review and commit the generated composer.lock for repeatable installs.
)

php artisan key:generate || exit /b 1
php artisan config:clear || exit /b 1
php artisan migrate --seed || (echo ERROR: Migration failed. Verify MySQL is running, the database exists, and .env credentials are correct.& exit /b 1)

 echo.
echo Setup finished. Start the app with: php artisan serve
echo Then open http://127.0.0.1:8000
echo Demo password: ChangeMe123! Change demo passwords immediately.
endlocal
