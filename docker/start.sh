#!/usr/bin/env bash
set -e

PORT="${PORT:-8080}"
sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/:80/:${PORT}/" /etc/apache2/sites-available/000-default.conf

# Ensure SQLite file exists if DB_CONNECTION=sqlite
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    mkdir -p /var/www/html/database
    touch /var/www/html/database/database.sqlite
    chown -R www-data:www-data /var/www/html/database
fi

# Run migrations cleanly
php artisan migrate --force

# Optional first-boot demo seeding when events table is empty
if [ "${SEED_ON_BOOT:-true}" = "true" ]; then
    EVENT_COUNT=$(php artisan tinker --execute="echo \App\Models\Event::count();" 2>/dev/null | tr -dc '0-9' || echo "0")
    if [ "${EVENT_COUNT:-0}" = "0" ]; then
        php artisan db:seed --force
    fi
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

chown -R www-data:www-data storage bootstrap/cache

exec apache2-foreground
