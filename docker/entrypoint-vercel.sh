#!/bin/sh
set -eu

cd /var/www/html

# Vercel Container Runtime merutekan HTTP ke port 80 atau nilai PORT.
LISTEN_PORT="${PORT:-80}"
sed -ri "s/^Listen [0-9]+/Listen ${LISTEN_PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${LISTEN_PORT}>/" /etc/apache2/sites-available/000-default.conf

# Vercel Hobby tidak menyediakan disk persisten. Satu-satunya direktori tulis
# adalah /tmp; compiled view Blade disimpan di sana dan dibuat ulang bila perlu.
export VIEW_COMPILED_PATH=/tmp/laravel/views
mkdir -p "${VIEW_COMPILED_PATH}"

export APP_URL="${APP_URL:-https://${VERCEL_PROJECT_PRODUCTION_URL:-localhost}}"
export ASSET_URL="${ASSET_URL:-${APP_URL}}"
export CACHE_STORE="${CACHE_STORE:-array}"
export SESSION_DRIVER="${SESSION_DRIVER:-cookie}"

if [ -z "${APP_KEY:-}" ]; then
    echo "APP_KEY wajib diisi di environment Vercel." >&2
    exit 1
fi

case "${APP_KEY}" in
    base64:*) ;;
    *) export APP_KEY="base64:${APP_KEY}" ;;
esac

# Neon dapat telat siap beberapa detik saat pertama kali dibuat.
attempts=0
until php artisan migrate --force --no-interaction; do
    attempts=$((attempts + 1))
    if [ "$attempts" -ge 12 ]; then
        echo "Migrasi PostgreSQL gagal setelah $attempts percobaan." >&2
        exit 1
    fi
    echo "Database belum siap (percobaan $attempts), mencoba lagi..."
    sleep 2
done

if [ "${SEED_DEMO_DATA:-false}" = "true" ]; then
    users=$(php artisan tinker --execute='echo \App\Models\User::count();' 2>/dev/null | tr -cd '0-9')
    if [ "${users:-0}" = "0" ]; then
        echo "Mengisi data demo awal..."
        php artisan db:seed --force --no-interaction
    fi
fi

exec "$@"
