#!/bin/sh
set -e

# Initialize storage directory if empty
if [ ! "$(ls -A /var/www/html/storage)" ]; then
  echo "Initializing storage directory..."
  cp -R /var/www/html/storage-init/. /var/www/html/storage
  chown -R www-data:www-data /var/www/html/storage
else
  echo "Storage directory already initialized."
fi

# Remove storage-init directory
rm -rf /var/www/html/storage-init

# Run tasks only for the main app container
if [ "$1" = "php-fpm" ]; then
  # Sinkronkan folder public dari image ke volume app-public (dipakai bersama nginx).
  # Tanpa ini, volume tetap berisi asset dari deploy pertama dan file baru di public/ menjadi 404.
  if [ -d /var/www/html/public-dist ]; then
    echo "Syncing public assets..."
    cp -a /var/www/html/public-dist/. /var/www/html/public/
  fi

  # Run Laravel migrations
  echo "Running migrations..."
  php artisan migrate --force

  # Seed the database
  echo "Seeding database..."
  php artisan db:seed --force

  # Clear and cache configurations
  echo "Cache configurations..."
  php artisan config:cache

  echo "Cache routes..."
  php artisan route:cache

  # Create symbolic link for storage
  php artisan storage:link
fi

# Run the default command
exec "$@"