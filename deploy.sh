#!/bin/bash
# ══════════════════════════════════════════════════════════════
# Semere Primary Hospital — Deploy Script
# Run on the server:  bash /home/semereob/repositories/hospital-site/deploy.sh
# ══════════════════════════════════════════════════════════════
set -e  # stop immediately on any error

APP=/home/semereob/repositories/hospital-site
DOCROOT=/home/semereob/public_html

cd "$APP"

echo "=== [1/6] Pulling latest code ==="
git pull origin main

echo "=== [2/6] Installing PHP dependencies ==="
composer install --optimize-autoloader --no-dev --quiet

echo "=== [3/6] Running migrations ==="
php artisan migrate --force

echo "=== [4/6] Caching config, views and routes ==="
php artisan config:cache
php artisan view:cache
php artisan route:cache

echo "=== [5/6] Syncing uploaded files to public_html/storage ==="
php artisan storage:link 2>/dev/null || true
chmod -R 775 storage bootstrap/cache
mkdir -p "$DOCROOT/storage"
rsync -a "$APP/storage/app/public/" "$DOCROOT/storage/"
chmod -R 755 "$DOCROOT/storage"

echo "=== [6/6] Deploying docroot bridge ==="
cp "$APP/public_html/index.php"  "$DOCROOT/index.php"
cp "$APP/public_html/.htaccess"  "$DOCROOT/.htaccess"

echo ""
echo "✅ Deploy complete!"
