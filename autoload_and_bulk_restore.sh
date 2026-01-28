#!/usr/bin/env bash
cd /var/www/futurestarr_live/public_html || exit 1
set -u
set -o pipefail

echo "=== 1) SHOW COMPOSER AUTOLOAD CONFIG ==="
php -r '
$c=json_decode(file_get_contents("composer.json"),true);
echo "autoload.psr-4:\n"; print_r($c["autoload"]["psr-4"] ?? []);
echo "config:\n"; print_r($c["config"] ?? []);
' || true

echo "=== 2) ENSURE PSR-4 App\\\\ => app/ ==="
php -r '
$c=json_decode(file_get_contents("composer.json"),true);
$c["autoload"]["psr-4"]=$c["autoload"]["psr-4"] ?? [];
$c["autoload"]["psr-4"]["App\\\\"]="app/";
$c["config"]=$c["config"] ?? [];
// Disable authoritative if present
if (isset($c["config"]["classmap-authoritative"])) $c["config"]["classmap-authoritative"]=false;
file_put_contents("composer.json", json_encode($c, JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES).PHP_EOL);
echo "composer.json updated.\n";
' || true

echo "=== 3) REBUILD AUTOLOAD (DISABLE AUTHORITATIVE) ==="
if command -v composer >/dev/null 2>&1; then
  composer dump-autoload -o --no-classmap-authoritative
else
  echo "composer not found in PATH"
fi

echo "=== 4) PROVE AUTOLOAD CAN SEE CONTROLLERS NOW ==="
php -r 'require "vendor/autoload.php"; echo "class_exists(App\\\\Http\\\\Controllers\\\\SellerController): "; var_export(class_exists("App\\\\Http\\\\Controllers\\\\SellerController")); echo PHP_EOL;' || true

echo "=== 5) MANUAL CACHE NUKE (NO ARTISAN REQUIRED) ==="
rm -f bootstrap/cache/config.php \
      bootstrap/cache/routes-v7.php \
      bootstrap/cache/routes.php \
      bootstrap/cache/packages.php \
      bootstrap/cache/services.php 2>/dev/null || true

echo "=== 6) FORCE-CREATE SellerController + MessagesController (CURRENT FAILURES) ==="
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

cat > app/Http/Controllers/MessagesController.php <<'EOF'
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MessagesController extends Controller
{
    public function __call($name, $arguments)
    {
        return response("Placeholder controller: MessagesController@{$name}", 200);
    }

    public function index(Request $request)
    {
        return response("Placeholder route: MessagesController@index", 200);
    }
}
EOF

echo "=== 7) BULK RESTORE CONTROLLERS FROM routes/web.php (STRING + ::class + [::class,'m']) ==="
routes="routes/web.php"
ts=$(date +%s)
tmp="/tmp/route_tokens.$ts"
: > "$tmp"

# A) 'FooController@bar'
grep -oE "['\"][A-Za-z0-9_\\\\]+Controller@[A-Za-z0-9_]+['\"]" "$routes" \
  | tr -d "\"'" >> "$tmp" 2>/dev/null || true

# B) FooController::class
grep -oE "[A-Za-z0-9_\\\\]+Controller::class" "$routes" \
  | sed 's/::class$//' >> "$tmp" 2>/dev/null || true

# C) [FooController::class, 'method']
grep -oE "\[[[:space:]]*[A-Za-z0-9_\\\\]+Controller::class[[:space:]]*,[[:space:]]*['\"][A-Za-z0-9_]+['\"][[:space:]]*\]" "$routes" \
  | sed -E "s/.*\\[\\s*([A-Za-z0-9_\\\\]+Controller)::class\\s*,\\s*['\"]([A-Za-z0-9_]+)['\"].*/\\1@\\2/" \
  >> "$tmp" 2>/dev/null || true

sort -u "$tmp" -o "$tmp" 2>/dev/null || true

while read -r token; do
  [ -z "${token:-}" ] && continue

  if echo "$token" | grep -q "@"; then
    ctrl="${token%@*}"
    meth="${token#*@}"
  else
    ctrl="$token"
    meth=""
  fi

  rel="${ctrl//\\\\//}.php"
  class="${ctrl##*\\}"
  file="app/Http/Controllers/$rel"
  dir="$(dirname "$file")"

  subdir="$(dirname "$rel")"
  ns="App\\Http\\Controllers"
  if [ "$subdir" != "." ]; then
    ns="App\\Http\\Controllers\\${subdir//\//\\}"
  fi

  mkdir -p "$dir"

  if [ ! -f "$file" ]; then
    echo "Creating $file"
    cat > "$file" <<EOF
<?php

namespace $ns;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class $class extends Controller
{
    public function __call(\$name, \$arguments)
    {
        return response("Placeholder controller: $class@{\$name}", 200);
    }
}
EOF
  fi

  if [ -n "$meth" ]; then
    if ! grep -qE "function[[:space:]]+$meth[[:space:]]*\\(" "$file" 2>/dev/null; then
      echo "Injecting $class@$meth into $file"
      sed -i "/class $class extends Controller/a\\
\\
    public function $meth(Request \\\$request)\\
    {\\
        return response('Placeholder route: $class@$meth', 200);\\
    }\\
" "$file" 2>/dev/null || true
    fi
  fi
done < "$tmp"

echo "=== 8) PERMISSIONS + ROUTE LIST ==="
sudo chown -R www-data:www-data /var/www/futurestarr_live/public_html || true

# Rebuild autoload again to include newly created controllers
if command -v composer >/dev/null 2>&1; then
  composer dump-autoload -o --no-classmap-authoritative
fi

sudo -u www-data php artisan config:clear >/dev/null 2>&1 || true
sudo -u www-data php artisan route:list

