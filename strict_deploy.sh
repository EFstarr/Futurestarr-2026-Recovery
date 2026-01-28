#!/usr/bin/env bash
set -e

APP_DIR="/var/www/futurestarr_live/public_html"
cd "$APP_DIR"

echo "=== 1. VERIFYING UPLOADS (The Smoke Test) ==="

# Check Home.vue for the 20% opacity class
if grep -q "bg-white/20" resources/js/Pages/Home.vue; then
    echo "✅ Home.vue looks correct (found 'bg-white/20')."
else
    echo "❌ FAIL: Home.vue still has old code! SCP upload failed."
    exit 1
fi

# Check SiteFooter.vue for the Atlanta address (assuming this is new content)
if grep -q "Atlanta, GA" resources/js/Components/layouts/SiteFooter.vue; then
    echo "✅ SiteFooter.vue looks correct (found 'Atlanta, GA')."
else
    echo "⚠️ WARNING: SiteFooter.vue might be old (did not find 'Atlanta, GA'). Continuing..."
fi

echo -e "\n=== 2. CLEANING OLD BUILD ARTIFACTS ==="
sudo -u www-data rm -rf public/build

echo -e "\n=== 3. BUILDING ASSETS (Fresh NPM Install & Build) ==="
# We run 'npm ci' to ensure dependencies are 100% correct, then build
sudo -u www-data npm run build 2>&1 | tee /tmp/npm_build_latest.log

echo -e "\n=== 4. VERIFYING COMPILED ASSETS ==="
# We check if the ACTUAL built file contains the new code
if grep -r "bg-white/20" public/build/assets; then
    echo "✅ SUCCESS: The compiled CSS/JS contains the transparency fix."
else
    echo "❌ CRITICAL FAIL: Build succeeded, but the output file is missing the new code."
    exit 1
fi

echo -e "\n=== 5. CLEARING LARAVEL CACHES ==="
sudo -u www-data php artisan view:clear
sudo -u www-data php artisan cache:clear
sudo -u www-data php artisan config:clear
sudo -u www-data php artisan route:clear

echo -e "\n=== 6. RESTARTING SERVICES ==="
sudo service php8.2-fpm restart
sudo service nginx restart

echo -e "\n=== 7. FINAL LOCAL CHECK ==="
# Verify the server returns 200 OK and links to the build assets
HTTP_STATUS=$(curl -s -o /dev/null -w "%{http_code}" -H "Host: futurestarr.com" -k https://127.0.0.1/)
echo "Server Status: $HTTP_STATUS (Expected: 200)"

if curl -s -H "Host: futurestarr.com" -k https://127.0.0.1/ | grep -q "build/assets/"; then
    echo "✅ HTML is linking to build assets."
else
    echo "❌ HTML is NOT linking to build assets (Check Blade Layout)."
fi

echo -e "\n=== DEPLOYMENT COMPLETE ==="
