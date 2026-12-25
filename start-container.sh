#!/bin/sh

set -eu

mkdir -p \
    storage/app/public/uploads/categories \
    storage/app/public/uploads/products \
    storage/app/private/payments \
    storage/framework/cache/data \
    storage/framework/cache/locks \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs

if [ ! -L public/uploads ]; then
    for marker in \
        public/uploads/categories/.gitkeep \
        public/uploads/products/.gitkeep \
        public/uploads/payments/.gitkeep; do
        if [ -f "$marker" ]; then
            rm "$marker"
        fi
    done

    for directory in \
        public/uploads/categories \
        public/uploads/products \
        public/uploads/payments \
        public/uploads; do
        if [ -d "$directory" ]; then
            rmdir "$directory"
        fi
    done

    ln -s ../storage/app/public/uploads public/uploads
fi

if [ "${RAILPACK_SKIP_MIGRATIONS:-false}" != "true" ]; then
    php artisan migrate --force
fi

php artisan storage:link --force
php artisan optimize

exec php artisan serve --host=0.0.0.0 --port="${PORT:-8080}"
