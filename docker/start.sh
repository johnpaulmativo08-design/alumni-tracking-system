#!/bin/sh
# Container start (Render): listen on $PORT, prepare the database, then run Apache.
set -e
PORT="${PORT:-10000}"
sed -ri "s/Listen [0-9]+/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

mkdir -p writable/cache writable/logs writable/session writable/uploads public/uploads/stories
chown -R www-data:www-data writable public/uploads

# Migrations (and the one-time demo seed) — a failure here should not stop the site from answering.
php spark app:setup || echo "app:setup failed — check the database environment variables"
chown -R www-data:www-data writable

exec apache2-foreground
