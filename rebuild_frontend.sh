#!/usr/bin/env bash
# Safe update of Frontend Assets: Clean, Build, Cache Clear, Restart, Verify
set -euo pipefail

APP_DIR="/var/www/futurestarr_live/public_html"
BUILD_USER="www-data"
MANIFEST="$APP_DIR/public/build/manifest.json"

cd "$APP_DIR"

echo "=== 0. Check disk/uid ==="
df -h . | sed -n '1p;2p'
id $BUILD_USER || true

echo "=== 1. Remove previous build (ensures fresh build) ==="
sudo -u $BUILD_USER rm -rf public/build || true

echo "=== 2. (Optional) Install dependencies if node_modules missing ==="
if [ ! -d "node_modules" ]; then
  echo "node_modules not found — running npm ci as $BUILD_USER (this may take time)..."
  sudo -u $BUILD_USER npm ci
fi

echo "=== 3. Building frontend assets (npm run build) ==="
sudo -u $BUILD_USER npm run build 2>&1 | tee /tmp/npm_build_$(date +%s).log

echo "=== 4. Ensure ownership and perms for new files ==="
sudo chown -R $BUILD_USER:$BUILD_USER public/build
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R ug+rwX storage bootstrap/cache public/build

echo "=== 5. Quick manifest + asset checks ==="
if [ -f "$MANIFEST" ]; then
  echo "Manifest timestamp and head:"
  ls -l "$MANIFEST"
  sed -n '1,120p' "$MANIFEST"
else
  echo "ERROR: manifest.json not found at $MANIFEST" >&2
  exit 2
fi

echo "Listing public/build/assets (first 50):"
ls -la public/build/assets | sed -n '1,200p' || true

echo "=== 6. Clear Laravel caches so it will use the new manifest/assets ==="
sudo -u $BUILD_USER php artisan view:clear || true
sudo -u $BUILD_USER php artisan cache:clear || true
sudo -u $BUILD_USER php artisan config:clear || true

echo "=== 7. Restart PHP-FPM & Nginx ==="
sudo service php8.2-fpm restart
sudo service nginx restart

echo "=== 8. Quick runtime verification (local) ==="
echo "HTTP status (127.0.0.1):"
curl -s -o /dev/null -w "127.0.0.1 -> HTTP %{http_code}\n" http://127.0.0.1/

echo "Check that homepage references build assets:"
# We grab the HTML and look for the build/assets string
OUTPUT=$(curl -sS http://127.0.0.1/)
if echo "$OUTPUT" | grep -q 'build/assets/[^"]*'; then
    echo "$OUTPUT" | grep -o 'build/assets/[^"]*' | sort -u
else
    echo "WARNING: No build asset references found in HTML. Check if page loaded correctly."
fi

echo "Look for your updated CSS class and app-store image inside built assets:"
grep -R --line-number --color -E "bg-white/20|Fitness Trainer|app-store.png|Atlanta, GA" public/build || echo "WARNING: New strings not found in compiled assets."

echo "=== DONE. ==="
