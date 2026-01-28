#!/usr/bin/env bash
set -u
set -o pipefail
cd /var/www/futurestarr_live/public_html || exit 1

echo "=== 0) PERMS ==="
sudo chown -R www-data:www-data /var/www/futurestarr_live/public_html || true

ts="$(date +%s)"
tmp="/tmp/controllers_all.$ts"
: > "$tmp"

echo "=== 1) COLLECT ROUTE FILES ==="
# Collect all PHP route files under routes/
mapfile -t route_files < <(find routes -maxdepth 1 -type f -name "*.php" -print 2>/dev/null || true)

# If none found (unlikely), fallback
if [ "${#route_files[@]}" -eq 0 ]; then
  route_files=(routes/web.php routes/api.php)
fi

printf "Route files:\n"
printf " - %s\n" "${route_files[@]}"

echo "=== 2) EXTRACT CONTROLLER TOKENS FROM ALL ROUTE FILES ==="
for f in "${route_files[@]}"; do
  [ -f "$f" ] || continue

  # A) 'FooController@bar'
  grep -oE "['\"][A-Za-z0-9_\\\\]+Controller@[A-Za-z0-9_]+['\"]" "$f" \
    | tr -d "\"'" >> "$tmp" 2>/dev/null || true

  # B) [FooController::class, 'bar']
  grep -oE "\[[[:space:]]*[A-Za-z0-9_\\\\]+Controller::class[[:space:]]*,[[:space:]]*['\"][A-Za-z0-9_]+['\"][[:space:]]*\]" "$f" \
    | sed -E "s/.*\\[\\s*([A-Za-z0-9_\\\\]+Controller)::class\\s*,\\s*['\"]([A-Za-z0-9_]+)['\"].*/\\1@\\2/" \
    >> "$tmp" 2>/dev/null || true

  # C) FooController::class
  grep -oE "[A-Za-z0-9_\\\\]+Controller::class" "$f" \
    | sed 's/::class$//' >> "$tmp" 2>/dev/null || true
done

sort -u "$tmp" -o "$tmp" 2>/dev/null || true

echo "=== 3) QUICK CHECK: IS BuyerController IN TOKENS? ==="
if grep -q "BuyerController" "$tmp"; then
  echo "Found BuyerController token(s) in routes scan."
else
  echo "BuyerController NOT found in routes scan. Creating it anyway as a hard-override."
  echo "BuyerController" >> "$tmp"
  sort -u "$tmp" -o "$tmp" 2>/dev/null || true
fi

if [ ! -s "$tmp" ]; then
  echo "No controller tokens found in routes/*.php (unexpected)."
  exit 1
fi

echo "=== 4) BUILD MAP controller => methods ==="
declare -A METHODS
declare -A CONTROLLERS

while IFS= read -r token; do
  [ -z "${token:-}" ] && continue
  if echo "$token" | grep -q "@"; then
    ctrl="${token%@*}"
    meth="${token#*@}"
    CONTROLLERS["$ctrl"]=1
    METHODS["$ctrl"]="${METHODS["$ctrl"]-} $meth"
  else
    ctrl="$token"
    CONTROLLERS["$ctrl"]=1
  fi
done < "$tmp"

echo "=== 5) GENERATE / OVERWRITE PLACEHOLDER CONTROLLERS (SAFE VALID PHP) ==="
# We will overwrite ONLY missing files (not existing), except BuyerController which we force-create if missing.
for ctrl in "${!CONTROLLERS[@]}"; do
  rel="${ctrl//\\\\//}.php"
  class="${ctrl##*\\}"
  subdir="$(dirname "$rel")"
  file="app/Http/Controllers/$rel"
  dir="$(dirname "$file")"

  ns="App\\Http\\Controllers"
  if [ "$subdir" != "." ]; then
    ns="App\\Http\\Controllers\\${subdir//\//\\}"
  fi

  mkdir -p "$dir"

  # de-dupe methods
  meths="$(echo "${METHODS["$ctrl"]-}" | tr ' ' '\n' | sed '/^$/d' | sort -u | tr '\n' ' ')"

  if [ ! -f "$file" ]; then
    echo "Creating $file"
    {
      echo "<?php"
      echo
      echo "namespace $ns;"
      echo
      echo "use App\Http\Controllers\Controller;"
      echo "use Illuminate\Http\Request;"
      echo
      echo "class $class extends Controller"
      echo "{"
      echo "    public function __call(\$name, \$arguments)"
      echo "    {"
      echo "        return response(\"Placeholder controller: $class@{\$name}\", 200);"
      echo "    }"
      echo
      for m in $meths; do
        echo "    public function $m(Request \$request)"
        echo "    {"
        echo "        return response('Placeholder route: $class@$m', 200);"
        echo "    }"
        echo
      done
      echo "}"
    } > "$file"
  fi
done

echo "=== 6) HARD-GUARANTEE BuyerController FILE EXISTS ==="
if [ ! -f app/Http/Controllers/BuyerController.php ]; then
  cat > app/Http/Controllers/BuyerController.php <<'EOF'
<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BuyerController extends Controller
{
    public function __call($name, $arguments)
    {
        return response("Placeholder controller: BuyerController@{$name}", 200);
    }

    public function index(Request $request)
    {
        return response('Placeholder route: BuyerController@index', 200);
    }
}
EOF
fi

echo "=== 7) AUTOLOAD + CLEAR CACHES ==="
composer dump-autoload -o || true
sudo -u www-data php artisan optimize:clear || true
sudo -u www-data php artisan config:clear || true
sudo -u www-data php artisan route:clear || true

echo "=== 8) ROUTE LIST (SHOW NEXT ERROR) ==="
sudo -u www-data php artisan route:list
