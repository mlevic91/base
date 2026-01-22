#!/bin/sh
set -e

# -----------------------------
# Ensure Laravel runtime dirs exist
# -----------------------------
mkdir -p /var/www/backend/storage/framework/{cache,views,sessions} /var/www/backend/bootstrap/cache
chown -R www-data:www-data /var/www/backend/storage /var/www/backend/bootstrap
chmod -R 775 /var/www/backend/storage /var/www/backend/bootstrap

# -----------------------------
# Clear caches to avoid stale configs
# -----------------------------
cd /var/www/backend
php artisan config:clear
php artisan cache:clear
php artisan view:clear || echo "No views to clear"

# -----------------------------
# Execute CMD
# -----------------------------
exec "$@"
