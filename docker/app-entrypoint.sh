#!/bin/sh
set -e

cd /var/www/html

if [ ! -f .env ]; then
  cp .env.example .env
fi

echo "Waiting for PostgreSQL..."
until pg_isready -h "${DB_HOST:-db}" -p "${DB_PORT:-5432}" -U "${DB_USERNAME:-survey_user}" -d "${DB_DATABASE:-survey_api}"; do
  sleep 2
done

composer install --no-interaction --prefer-dist
php artisan key:generate --force
php artisan config:clear
php artisan migrate --force

if [ "${RUN_SEEDERS:-false}" = "true" ]; then
  php artisan db:seed --force
fi

php artisan serve --host=0.0.0.0 --port=8000
