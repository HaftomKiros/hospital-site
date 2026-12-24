#!/bin/bash
# ══════════════════════════════════════════════════════════════
# Semere Primary Hospital — Deploy Script
# Run on the server:  bash /home/semereob/repositories/hospital-site/deploy.sh
# ══════════════════════════════════════════════════════════════
set -e

APP=/home/semereob/repositories/hospital-site
DOCROOT=/home/semereob/public_html

# ── Find PHP and Composer ─────────────────────────────────────
# Try common cPanel PHP paths
PHP=$(command -v php 2>/dev/null \
    || command -v php84 2>/dev/null \
    || command -v php83 2>/dev/null \
    || command -v php82 2>/dev/null \
    || ls /opt/cpanel/ea-php*/root/usr/bin/php 2>/dev/null | tail -1 \
    || echo "php")

COMPOSER=$(command -v composer 2>/dev/null \
    || ls /home/semereob/.composer/vendor/bin/composer 2>/dev/null \
    || ls /usr/local/bin/composer 2>/dev/null \
    || echo "")

cd "$APP"

echo "=== [1/5] Pulling latest code ==="
git pull origin main

echo "=== [2/5] Installing PHP dependencies ==="
if [ -n "$COMPOSER" ]; then
    $PHP $COMPOSER install --optimize-autoloader --no-dev --quiet
elif [ -f "$APP/composer.phar" ]; then
    $PHP "$APP/composer.phar" install --optimize-autoloader --no-dev --quiet
else
    echo "⚠️  Composer not found — downloading composer.phar..."
    $PHP -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
    $PHP composer-setup.php --quiet
    rm composer-setup.php
    $PHP composer.phar install --optimize-autoloader --no-dev --quiet
fi

echo "=== [3/5] Running migrations and caching ==="
$PHP artisan migrate --force
$PHP artisan config:cache
$PHP artisan view:cache
$PHP artisan route:cache

echo "=== [4/5] Syncing uploaded storage to public_html ==="
mkdir -p "$DOCROOT/storage"
rsync -a "$APP/storage/app/public/" "$DOCROOT/storage/"
chmod -R 755 "$DOCROOT/storage"
chmod -R 775 "$APP/storage" "$APP/bootstrap/cache"

echo "=== [5/5] Deploying docroot bridge ==="
cp "$APP/public_html/index.php"  "$DOCROOT/index.php"
cp "$APP/public_html/.htaccess"  "$DOCROOT/.htaccess"

echo ""
echo "✅ Deploy complete!"
