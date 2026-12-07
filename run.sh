#!/usr/bin/env bash
# One command to install (first time) and start ChatEarn.
# Needs PHP 8.2+ (with sqlite, mbstring, xml, curl extensions) and Composer.
set -e
cd "$(dirname "$0")"

if [ ! -d vendor ]; then
  echo "Installing PHP packages (first run only)..."
  composer install --no-interaction
fi

if [ ! -f .env ]; then cp .env.example .env; fi

if ! php artisan env --no-ansi | grep -Fq 'application environment is [local]'; then
  echo "run.sh is for local development only. Use a production web server for hosting." >&2
  exit 1
fi

if ! grep -q '^APP_KEY=base64' .env; then php artisan key:generate --force; fi

mkdir -p database storage
touch database/database.sqlite

php artisan migrate --force

if [ ! -f storage/.chatearn_installed ]; then
  echo "Adding local demo accounts..."
  php artisan db:seed --force
  echo "Demo logins (password: password): user@example.com, host0@example.com, admin@example.com"
  touch storage/.chatearn_installed
fi

echo ""
echo "ChatEarn is running at http://127.0.0.1:8000   (press Ctrl+C to stop)"
php artisan serve
