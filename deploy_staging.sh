#!/bin/bash

echo "🚀 Pulling latest changes from GitHub..."
cd /home/edward/webapps/futurestarr-staging
git reset --hard
git clean -fd
git pull origin staging

echo "🧼 Clearing caches..."
php artisan config:clear
php artisan route:clear
php artisan view:clear

echo "✅ Rebuilding cache..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "✅ Deployment complete!"

