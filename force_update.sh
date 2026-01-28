#!/usr/bin/env bash
cd /var/www/futurestarr_live/public_html || exit 1
set -u

echo "=== 1. VERIFYING & FIXING BLADE FILE ==="
# We verify if the broken 'canonical()' code still exists.
if grep -q "url()->canonical()" resources/views/layouts/talent.blade.php; then
    echo "⚠️ Old broken code found. Patching now..."
    sed -i 's/url()->canonical()/url()->current()/g' resources/views/layouts/talent.blade.php
    echo "✅ File patched: canonical() -> current()"
else
    echo "✅ File is already correct."
fi

echo "=== 2. CLEARING LARAVEL VIEW CACHE (CRITICAL) ==="
# This deletes the compiled PHP files that Laravel generates from Blade
sudo -u www-data php artisan view:clear
sudo -u www-data php artisan cache:clear
sudo -u www-data php artisan config:clear
sudo -u www-data php artisan route:clear

echo "=== 3. RESTARTING PHP-FPM (OPCACHE) ==="
# This forces PHP to stop holding old code in memory
sudo service php8.2-fpm restart
sudo service nginx restart

echo "=== 4. DEPLOYMENT STATUS ==="
echo "-----------------------------------------------"
echo " The server is now serving the latest code."
echo " If you still see the old site or 500 error:"
echo " 1. OPEN INCIGNITO WINDOW (Ctrl+Shift+N)"
echo " 2. PURGE CLOUDFLARE CACHE (Instructions below)"
echo "-----------------------------------------------"
