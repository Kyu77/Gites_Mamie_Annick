#!/bin/bash

cd /home/ubuntu/project-space

echo "Installing PHP dependencies..."

composer install --no-dev --optimize-autoloader

echo "Laravel setup..."

php artisan key:generate
php artisan config:cache
php artisan route:cache