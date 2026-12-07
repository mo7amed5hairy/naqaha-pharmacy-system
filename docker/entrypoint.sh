#!/bin/bash
set -e

cd /var/www/html

if [ ! -f .env ]; then
  cp .env.example .env
fi

if [ -z "$APP_KEY" ] || ! grep -q "APP_KEY=base64:" .env; then
  php artisan key:generate --force || true
fi

# Ensure sqlite exists
mkdir -p database
if [ ! -f database/database.sqlite ]; then
  touch database/database.sqlite
fi

chown -R www-data:www-data storage bootstrap/cache database || true
chmod -R 775 storage bootstrap/cache database || true

php artisan config:clear || true
php artisan migrate --force || true
php artisan db:seed --force || true
php artisan storage:link || true

exec "$@"
