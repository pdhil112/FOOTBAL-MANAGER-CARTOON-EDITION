#!/bin/sh
set -eu

cd /var/www/html
mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
touch database/database.sqlite

if [ ! -f storage/app/.demo-seeded ]; then
    php artisan migrate:fresh --seed --force
    touch storage/app/.demo-seeded
else
    php artisan migrate --force
fi

exec apache2-foreground
