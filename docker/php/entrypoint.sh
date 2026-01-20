#!/bin/sh

# Install composer dependencies if needed
if [ ! -d "vendor" ]; then
  composer install
fi

# Create Laravel storage directories with proper permissions if they don't exist
mkdir -p storage/framework/cache storage/framework/sessions storage/framework/testing storage/framework/views
mkdir -p bootstrap/cache

# Set proper Laravel permissions for directories that need to be writable
chmod -R 775 storage bootstrap/cache

exec php-fpm
