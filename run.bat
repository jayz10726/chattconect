@echo off
REM One-click install (first time) and start for Windows.
REM Needs PHP 8.2+ (enable extensions: sqlite3/pdo_sqlite, mbstring, openssl, curl, fileinfo) and Composer.
cd /d "%~dp0"

if not exist vendor (
  echo Installing PHP packages, first run only...
  call composer install --no-interaction || goto :fail
)
if not exist .env copy .env.example .env >nul

call php artisan env --no-ansi | findstr /l /c:"application environment is [local]" >nul
if errorlevel 1 (
  echo This script is for local development only. Use a production web server for hosting.
  exit /b 1
)

findstr /b "APP_KEY=base64" .env >nul || call php artisan key:generate --force
if not exist database\database.sqlite type nul > database\database.sqlite

call php artisan migrate --force || goto :fail
if not exist storage\.chatearn_installed (
  echo Adding local demo accounts...
  call php artisan db:seed --force || goto :fail
  echo Demo logins (password: password): user@example.com, host0@example.com, admin@example.com
  type nul > storage\.chatearn_installed
)

echo.
echo ChatEarn is running at http://127.0.0.1:8000   (press Ctrl+C to stop)
php artisan serve
goto :eof

:fail
echo.
echo Something went wrong. Read the message above, fix it, then run this file again.
pause
