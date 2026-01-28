#!/usr/bin/env bash
set -e

cd /var/www/futurestarr_live/public_html

echo "=== Fix: contact-us.index missing (Bash) ==="

cp routes/web.php routes/web.php.bak.contactfix.$(date +%Y%m%d_%H%M%S)

sed -i "s/name('contact.')/name('contact-us.')/g" routes/web.php

echo "=== Searching for route('contact.index') references ==="
grep -RIn "route('contact.index')" resources/views routes app | head -n 50 || echo "No route('contact.index') references found."

echo "=== Clearing Laravel caches ==="
sudo -u www-data php artisan route:clear || php artisan route:clear
sudo -u www-data php artisan view:clear || php artisan view:clear

echo "=== Testing /register ==="
curl -I -k https://127.0.0.1/register || echo "curl request failed"

echo "=== Done ==="
