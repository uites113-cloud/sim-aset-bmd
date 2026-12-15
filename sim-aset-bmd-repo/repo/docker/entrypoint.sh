#!/bin/sh
set -e
cd /var/www/html

# Tunggu database siap, lalu migrasi + impor data awal (seeder idempotent)
i=0
until php artisan migrate --force --seed; do
  i=$((i+1))
  if [ "$i" -ge 30 ]; then echo "Database tidak siap, berhenti."; exit 1; fi
  echo "Menunggu database... ($i/30)"; sleep 3
done

php artisan config:cache
php artisan route:cache
php artisan view:cache

exec apache2-foreground
