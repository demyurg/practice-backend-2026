#!/bin/bash
set -e

# Create required directories if they don't exist
mkdir -p bootstrap/cache storage/logs storage/framework/sessions storage/framework/views storage/framework/cache storage/app/public

echo "Waiting for database to be ready..."
until php /var/www/html/artisan pgsql:isready 2>/dev/null || pg_isready -h db -U booking_user -d booking; do
    echo "Database is unavailable - sleeping"
    sleep 2
done

echo "Database is ready! Running migrations..."
php /var/www/html/artisan migrate --force

echo "Seeding database..."
php /var/www/html/artisan db:seed --force

echo "Starting application..."
exec "$@"