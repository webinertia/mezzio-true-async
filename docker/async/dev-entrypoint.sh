#!/bin/sh
set -eu

if [ ! -f vendor/autoload.php ]; then
    composer install --no-interaction --prefer-dist
fi

if [ "${WEBWARE_DEV_MODE:-0}" = "1" ] && [ -f vendor/bin/webware ]; then
    php vendor/bin/webware dev:mode --enable
fi

exec "$@"
