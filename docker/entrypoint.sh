#!/bin/sh
set -e

PORT="${PORT:-8080}"

echo "==> Menyiapkan direktori runtime"
mkdir -p \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

# Koyeb bisa menjalankan container dengan user non-root; pastikan tetap writable.
chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true

echo "==> Membersihkan cache lama"
php artisan optimize:clear --no-interaction || true

if [ -n "${APP_KEY:-}" ]; then
    echo "==> Menjalankan migrasi database"
    php artisan migrate --force --no-interaction
else
    echo "!! APP_KEY belum diisi, migrasi dilewati"
fi

echo "==> Menyimpan cache konfigurasi, route, dan view"
php artisan config:cache --no-interaction
php artisan route:cache --no-interaction
php artisan view:cache --no-interaction

echo "==> Menjalankan server di port ${PORT}"
exec php artisan serve --host=0.0.0.0 --port="${PORT}"
