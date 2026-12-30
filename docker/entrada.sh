#!/bin/sh
# Prepara la aplicación cada vez que arranca el contenedor
set -e

php artisan package:discover
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec "$@"
