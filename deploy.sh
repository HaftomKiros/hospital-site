#!/bin/bash
# Semere Primary Hospital - Deploy Script
# Run this after every git pull on the server

cd /home/semereob/repositories/hospital-site

echo "=== Pulling latest code ==="
git pull origin main

echo "=== Syncing storage to public_html ==="
rm -rf /home/semereob/public_html/storage
cp -r /home/semereob/repositories/hospital-site/storage/app/public /home/semereob/public_html/storage
chmod -R 755 /home/semereob/public_html/storage

echo "=== Clearing caches ==="
php artisan view:clear
php artisan config:clear

echo "=== Done! Site updated successfully ==="
