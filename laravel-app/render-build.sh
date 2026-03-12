#!/usr/bin/env bash
# exit on error
set -o errexit

echo "Installing PHP dependencies..."
composer install --no-dev --optimize-autoloader

echo "Installing Node dependencies..."
npm install

echo "Building frontend assets..."
npm run build

echo "Caching Laravel configuration..."
php artisan config:cache
php artisan route:cache
php artisan event:cache
php artisan view:cache

# Note: If you want to run migrations automatically during deployment, uncomment the line below.
# Make sure your database environment variables are set correctly in Render!
# php artisan migrate --force
