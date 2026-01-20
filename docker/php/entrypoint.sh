#!/bin/bash
set -e

# Install composer dependencies if needed
if [ ! -d "vendor" ]; then
  echo "Installing composer dependencies..."
  composer install --no-dev --optimize-autoloader
fi

# Create Laravel storage directories with proper permissions if they don't exist
echo "Setting up Laravel directories..."
mkdir -p storage/framework/cache storage/framework/sessions storage/framework/testing storage/framework/views
mkdir -p bootstrap/cache

# Set proper Laravel permissions for directories that need to be writable
chmod -R 775 storage bootstrap/cache 2>/dev/null || true

echo "Starting PHP-FPM..."
exec php-fpm
