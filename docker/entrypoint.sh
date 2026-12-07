#!/bin/sh
set -e

PORT="${PORT:-8080}"

# Render/PaaS memberikan PORT dinamis. Samakan Apache dengan port tersebut.
sed -ri "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Cache konfigurasi saat container start agar env runtime ikut terbaca.
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true
php artisan storage:link || true

exec "$@"
