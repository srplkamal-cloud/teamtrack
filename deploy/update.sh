#!/bin/bash
# Jalankan di server: bash ~/teamtrack/deploy/update.sh
set -e
cd "$HOME/teamtrack"
git pull
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
echo "Selesai. Jika composer.json berubah, unggah ulang vendor.zip."
