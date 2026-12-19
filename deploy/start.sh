#!/bin/sh
set -eu
cd /var/www/html
export PORT="${PORT:-8080}"
export APP_URL="${RENDER_EXTERNAL_URL:-${APP_URL:-http://localhost:$PORT}}"
case "$APP_URL" in https://*) export SESSION_SECURE_COOKIE=true ;; esac
if [ -z "${APP_KEY:-}" ]; then
    export APP_KEY="$(php -r 'echo "base64:".base64_encode(getenv("APP_SECRET") ? hash("sha256",getenv("APP_SECRET"),true) : random_bytes(32));')"
fi
if [ "$DB_CONNECTION" = sqlite ]; then
    export DB_DATABASE="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
    if [ ! -f "$DB_DATABASE" ]; then
        touch "$DB_DATABASE"
    fi
    chown www-data:www-data "$DB_DATABASE"
fi
php artisan migrate --force
seed=$(php deploy/empty.php)
if [ "$seed" = yes ]; then
    php artisan db:seed --force
fi
unset DEMO_ADMIN_PASSWORD APP_SECRET
php artisan config:cache
chown -R www-data:www-data storage bootstrap/cache
sed -i "s/^Listen 80$/Listen $PORT/" /etc/apache2/ports.conf
sed -i "s/\*:8080/*:$PORT/" /etc/apache2/sites-available/000-default.conf
exec apache2-foreground
