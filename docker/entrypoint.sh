#!/bin/sh
set -e

PORT_TO_USE="${PORT:-10000}"
sed "s/__PORT__/${PORT_TO_USE}/g" /etc/nginx/http.d/default.conf.template > /etc/nginx/http.d/default.conf

mkdir -p \
    storage/app/public/products \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

chown -R www-data:www-data storage bootstrap/cache
chmod -R u+rwX,go+rX storage/app/public

rm -rf public/storage
php artisan storage:link

php artisan package:discover --ansi
php artisan config:cache
php artisan route:cache
php artisan view:cache

php artisan migrate --force

if [ "${SEED_ON_BOOT:-false}" = "true" ]; then
    php artisan db:seed --force
fi

php-fpm -D
exec nginx -g "daemon off;"
