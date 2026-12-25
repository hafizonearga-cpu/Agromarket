#!/bin/bash

set -e

mkdir -p public/uploads/categories public/uploads/products storage/app/private/payments

if [ "$RAILPACK_SKIP_MIGRATIONS" != "true" ]; then
    echo "Running migrations..."
    php artisan migrate --force
fi

php artisan storage:link
php artisan optimize:clear
php artisan optimize

echo "Starting Laravel server..."
exec docker-php-entrypoint --config /Caddyfile --adapter caddyfile
