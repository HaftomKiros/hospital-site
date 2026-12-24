#!/bin/bash
# ══════════════════════════════════════════════════════════════
# Semere Primary Hospital — Deploy Script
# Run on the server after every git push:  bash deploy.sh
# ══════════════════════════════════════════════════════════════
set -e  # stop immediately on any error

APP=/home/semereob/hospital-site
DOCROOT=/home/semereob/public_html
REPO=/home/semereob/repositories/hospital-site

# ── Decide where the code lives ───────────────────────────────
# Support both layouts:
#   a) git repo at $REPO  (pull then sync to $APP)
#   b) git repo IS $APP   (pull directly)
if [ -d "$REPO/.git" ]; then
    echo "=== [1/6] Pulling latest code ==="
    cd "$REPO"
    git pull origin main

    echo "=== [2/6] Syncing code to app directory ==="
    rsync -a --exclude='.git' --exclude='storage/app/public' \
          --exclude='.env' --exclude='vendor' \
          "$REPO/" "$APP/"
elif [ -d "$APP/.git" ]; then
    echo "=== [1/6] Pulling latest code ==="
    cd "$APP"
    git pull origin main
else
    echo "ERROR: Cannot find git repository at $REPO or $APP"
    exit 1
fi

cd "$APP"

echo "=== [3/6] Installing PHP dependencies ==="
composer install --optimize-autoloader --no-dev --quiet

echo "=== [4/6] Running migrations and caching ==="
php artisan migrate --force
php artisan config:cache
php artisan view:cache
php artisan route:cache
php artisan storage:link 2>/dev/null || true
chmod -R 775 storage bootstrap/cache

echo "=== [5/6] Syncing uploaded files to public_html ==="
if [ -d "$APP/storage/app/public" ]; then
    mkdir -p "$DOCROOT/storage"
    rsync -a "$APP/storage/app/public/" "$DOCROOT/storage/"
    chmod -R 755 "$DOCROOT/storage"
fi

echo "=== [6/6] Deploying docroot bridge ==="
cp "$APP/public_html/index.php"  "$DOCROOT/index.php"
cp "$APP/public_html/.htaccess"  "$DOCROOT/.htaccess"

echo ""
echo "✅ Deploy complete!"
