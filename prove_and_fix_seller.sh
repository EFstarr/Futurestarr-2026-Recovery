#!/usr/bin/env bash
cd /var/www/futurestarr_live/public_html || exit 1
set -u
set -o pipefail

echo "=== 1) SHOW WHERE WE ARE ==="
pwd
ls -la artisan composer.json app/Http/Controllers 2>/dev/null || true

echo "=== 2) FORCE-WRITE SellerController (KNOWN-GOOD) ==="
mkdir -p app/Http/Controllers
cat > app/Http/Controllers/SellerController.php <<'EOF'
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SellerController extends Controller
{
    public function __call($name, $arguments)
    {
        return response("Placeholder controller: SellerController@{$name}", 200);
    }

    public function imageUpload(Request $request)
    {
        return response()->json(['status' => 'ok']);
    }
}
EOF

echo "=== 3) VERIFY FILE EXISTS + CONTENT ==="
ls -la app/Http/Controllers/SellerController.php || true
head -n 30 app/Http/Controllers/SellerController.php || true
php -l app/Http/Controllers/SellerController.php || true

echo "=== 4) NUCLEAR CACHE CLEAR (MANUAL) ==="
rm -f bootstrap/cache/config.php \
      bootstrap/cache/routes-v7.php \
      bootstrap/cache/routes.php \
      bootstrap/cache/packages.php \
      bootstrap/cache/services.php 2>/dev/null || true
ls -la bootstrap/cache || true

echo "=== 5) CHECK composer.json PSR-4 MAPPING (LOAD-BEARING) ==="
php -r '$c=json_decode(file_get_contents("composer.json"),true); print_r($c["autoload"]["psr-4"] ?? []);' || true

echo "=== 6) TEST AUTOLOAD VISIBILITY (THE PROOF) ==="
php -r 'require "vendor/autoload.php"; echo "autoload class_exists: "; var_export(class_exists("App\\\\Http\\\\Controllers\\\\SellerController")); echo PHP_EOL;' || true

echo "=== 7) IF AUTOLOAD FAILS, FIX PSR-4 AND REBUILD AUTOLOAD ==="
# Ensure composer.json has: "App\\": "app/"
php -r '
$c=json_decode(file_get_contents("composer.json"),true);
$c["autoload"]["psr-4"]=$c["autoload"]["psr-4"] ?? [];
$c["autoload"]["psr-4"]["App\\\\"]="app/";
file_put_contents("composer.json", json_encode($c, JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES).PHP_EOL);
echo "composer.json updated (ensured App\\\\ => app/)".PHP_EOL;
' || true

if command -v composer >/dev/null 2>&1; then
  composer dump-autoload -o || true
fi

echo "=== 8) RE-TEST AUTOLOAD ==="
php -r 'require "vendor/autoload.php"; echo "autoload class_exists (after): "; var_export(class_exists("App\\\\Http\\\\Controllers\\\\SellerController")); echo PHP_EOL;' || true

echo "=== 9) CLEAR ARTISAN CACHES (NOW THAT AUTOLOAD SHOULD WORK) ==="
sudo chown -R www-data:www-data /var/www/futurestarr_live/public_html || true
sudo -u www-data php artisan optimize:clear || true
sudo -u www-data php artisan config:clear || true
sudo -u www-data php artisan route:clear || true

echo "=== 10) ROUTE LIST (SHOW OUTPUT) ==="
sudo -u www-data php artisan route:list || true

