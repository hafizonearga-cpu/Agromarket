#!/bin/sh

set -eu

mkdir -p public/uploads/categories public/uploads/products storage/app/private/payments

if [ "${RAILPACK_SKIP_MIGRATIONS:-false}" != "true" ]; then
    php artisan migrate --force
fi

php artisan storage:link --force
php artisan optimize

exec php artisan serve --host=0.0.0.0 --port="${PORT:-8080}"
