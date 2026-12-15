#!/bin/sh
set -e

if [ "$DB_CONNECTION" = "mysql" ] || [ "$DB_CONNECTION" = "mariadb" ]; then
    if [ -z "$MYSQL_ATTR_SSL_CA" ]; then
        echo "TLS configuration error: MYSQL_ATTR_SSL_CA is required" >&2
        exit 1
    fi
    if [ ! -r "$MYSQL_ATTR_SSL_CA" ]; then
        echo "TLS configuration error: CA file is missing or unreadable" >&2
        exit 1
    fi
fi

php artisan config:clear
php artisan config:cache

exec php artisan serve --host=0.0.0.0 --port="${PORT:-10000}"
