#!/bin/sh
set -eu

cd /var/www/html

# Render menyuntikkan PORT dan URL publik saat runtime.
LISTEN_PORT="${PORT:-8080}"
sed -ri "s/^Listen [0-9]+/Listen ${LISTEN_PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${LISTEN_PORT}>/" /etc/apache2/sites-available/000-default.conf
if [ -n "${RENDER_EXTERNAL_URL:-}" ]; then
    export APP_URL="${APP_URL:-${RENDER_EXTERNAL_URL}}"
    export ASSET_URL="${ASSET_URL:-${APP_URL}}"
fi

mkdir -p \
    storage/app/public/bukti \
    storage/app/public/lapangan \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwX storage bootstrap/cache

if [ -z "${APP_KEY:-}" ]; then
    echo "APP_KEY wajib diisi di environment." >&2
    exit 1
fi

# Render membuat APP_KEY acak dalam format base64 standar. Laravel meminta awalan base64:.
case "${APP_KEY}" in
    base64:*) ;;
    *) export APP_KEY="base64:${APP_KEY}" ;;
esac

php artisan storage:link --force >/dev/null 2>&1 || php artisan storage:link >/dev/null 2>&1 || true

# Container gratis Back4App tidak menyediakan database eksternal. Untuk mode SQLite,
# salin database hasil seed yang ditanam di image bila file kerja belum ada.
if [ "${DB_CONNECTION:-}" = "sqlite" ]; then
    DB_FILE="${DB_DATABASE:-/var/www/html/storage/app/database.sqlite}"
    if [ ! -s "${DB_FILE}" ]; then
        mkdir -p "$(dirname "${DB_FILE}")"
        cp /var/www/html/docker/production.seed.sqlite "${DB_FILE}"
    fi
    touch "${DB_FILE}"
    chown www-data:www-data "${DB_FILE}"
    chmod ug+rw "${DB_FILE}"
fi

# Database dikelola penyedia hosting bisa telat siap beberapa detik saat pertama kali boot.
attempts=0
until php artisan migrate --force --no-interaction; do
    attempts=$((attempts + 1))
    if [ "$attempts" -ge 15 ]; then
        echo "Migrasi database gagal setelah $attempts percobaan." >&2
        exit 1
    fi
    echo "Database belum siap (percobaan $attempts), mencoba lagi..."
    sleep 3
done

# Seed hanya sekali saat database masih kosong, supaya restart tidak membuat data ganda.
if [ "${SEED_DEMO_DATA:-false}" = "true" ]; then
    users=$(php artisan tinker --execute='echo \App\Models\User::count();' 2>/dev/null | tr -cd '0-9')
    if [ "${users:-0}" = "0" ]; then
        echo "Mengisi data demo awal..."
        php artisan db:seed --force --no-interaction
    else
        echo "Data pengguna sudah ada ($users), seed demo dilewati."
    fi
fi

php artisan optimize:clear >/dev/null 2>&1 || true
php artisan config:cache --no-interaction
php artisan route:cache --no-interaction
php artisan view:cache --no-interaction

# Artisan di atas berjalan sebagai root; kembalikan kepemilikan untuk Apache.
chown -R www-data:www-data storage bootstrap/cache

exec "$@"
