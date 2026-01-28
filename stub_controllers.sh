#!/usr/bin/env bash
set -u
set -o pipefail

cd /var/www/futurestarr_live/public_html || exit 1

echo "=== 0) PERMS ==="
sudo chown -R www-data:www-data /var/www/futurestarr_live/public_html || true

routes="routes/web.php"
ts="$(date +%s)"
tmp="/tmp/controllers.$ts"
: > "$tmp"

echo "=== 1) EXTRACT CONTROLLER TOKENS (string + array + ::class) ==="
# A) 'FooController@bar'
grep -oE "['\"][A-Za-z0-9_\\\\]+Controller@[A-Za-z0-9_]+['\"]" "$routes" \
  | tr -d "\"'" >> "$tmp" 2>/dev/null || true

# B) [FooController::class, 'bar']
grep -oE "\[[[:space:]]*[A-Za-z0-9_\\\\]+Controller::class[[:space:]]*,[[:space:]]*['\"][A-Za-z0-9_]+['\"][[:space:]]*\]" "$routes" \
  | sed -E "s/.*\\[\\s*([A-Za-z0-9_\\\\]+Controller)::class\\s*,\\s*['\"]([A-Za-z0-9_]+)['\"].*/\\1@\\2/" \
  >> "$tmp" 2>/dev/null || true

# C) FooController::class (method unknown)
grep -oE "[A-Za-z0-9_\\\\]+Controller::class" "$routes" \
  | sed 's/::class$//' >> "$tmp" 2>/dev/null || true

sort -u "$tmp" -o "$tmp" 2>/dev/null || true

if [ ! -s "$tmp" ]; then
  echo "No controller tokens found in $routes (unexpected)."
  exit 0
fi

echo "=== 2) BUILD MAP controller => methods ==="
declare -A METHODS
declare -A CONTROLLERS

while IFS= read -r token; do
  [ -z "${token:-}" ] && continue

  if echo "$token" | grep -q "@"; then
    ctrl="${token%@*}"
    meth="${token#*@}"
    CONTROLLERS["$ctrl"]=1
    # append method (space separated)
    METHODS["$ctrl"]="${METHODS["$ctrl"]-} $meth"
  else
    ctrl="$token"
    CONTROLLERS["$ctrl"]=1
  fi
done < "$tmp"

echo "=== 3) GENERATE VALID PHP CONTROLLERS (no sed injection) ==="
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
      echo "    /**"
      echo "     * Auto-generated placeholder to satisfy route reflection."
      echo "     * Replace with real implementation."
      echo "     */"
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
  else
    # If file exists but is broken, don't try to patch it here.
    # Just report it so you can decide whether to overwrite.
    if ! php -l "$file" >/dev/null 2>&1; then
      echo "⚠️ Existing controller has syntax error (not modifying): $file"
    fi
  fi

  # Ensure file at least parses
  php -l "$file" >/dev/null 2>&1 || true
done

echo "=== 4) AUTOLOAD + CLEAR CACHES ==="
composer dump-autoload -o || true
sudo -u www-data php artisan optimize:clear || true
sudo -u www-data php artisan config:clear || true
sudo -u www-data php artisan route:clear || true

echo "=== 5) ROUTE LIST (SHOWS NEXT REAL ERROR IF ANY) ==="
sudo -u www-data php artisan route:list
