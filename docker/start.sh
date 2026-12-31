#!/bin/sh
# Prepares the application each time the container starts, then runs the web server.
set -e

# Render provides the public address.
export APP_URL="${APP_URL:-$RENDER_EXTERNAL_URL}"

# Render generates a 256-bit base64 value; Laravel expects the "base64:" prefix.
case "$APP_KEY" in
    '') echo 'APP_KEY is missing.' >&2; exit 1 ;;
    base64:*) ;;
    *) export APP_KEY="base64:$APP_KEY" ;;
esac

php artisan config:cache
php artisan view:cache
php artisan migrate --force
php artisan sanad:setup
if [ "$(id -u)" = 0 ]; then chown -R www-data:www-data storage bootstrap/cache; fi

exec "$@"
