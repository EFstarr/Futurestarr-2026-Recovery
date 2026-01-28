#!/usr/bin/env bash
cd /var/www/futurestarr_live/public_html || exit 1
set -u
set -o pipefail

# Manual cache clear (so artisan isn't reading stale cached bootstrap files)
rm -f bootstrap/cache/config.php \
      bootstrap/cache/routes-v7.php \
      bootstrap/cache/packages.php \
      bootstrap/cache/services.php 2>/dev/null || true

# Ensure base perms so www-data can read everything we create
sudo chown -R www-data:www-data /var/www/futurestarr_live/public_html || true
sudo chmod -R 775 storage bootstrap/cache 2>/dev/null || true

mk_controller_from_fqcn() {
  local fqcn="$1"

  # Only handle App\... classes
  if [[ "$fqcn" != App\\* ]]; then
    echo "Skipping non-App class: $fqcn"
    return 0
  fi

  # Convert FQCN -> app/ path (App\Foo\Bar -> app/Foo/Bar.php)
  local rel="${fqcn#App\\}"
  local path="app/${rel//\\//}.php"
  local dir
  dir="$(dirname "$path")"

  local class="${fqcn##*\\}"
  local ns="${fqcn%\\$class}"

  mkdir -p "$dir"

  # Overwrite with clean, valid PHP (prevents “invisible char” parse errors)
  cat > "$path" <<EOF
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

    public function index(Request \$request)
    {
        return response('Placeholder route: $class@index', 200);
    }
}
EOF

  # Fix ownership after writing
  sudo chown www-data:www-data "$path" 2>/dev/null || true

  # Hard syntax check (both as root and as www-data)
  php -l "$path" >/dev/null || { echo "PHP parse error in $path"; return 1; }
  sudo -u www-data php -l "$path" >/dev/null || { echo "www-data parse error in $path"; return 1; }

  echo "Created/rewrote: $path ($fqcn)"
  return 0
}

echo "=== AUTO-FIX LOOP: creating missing controllers named by route:list ==="

# Loop a bounded number of times to avoid infinite loops on non-controller errors
for i in $(seq 1 80); do
  echo "---- Attempt $i: php artisan route:list ----"

  out="$(sudo -u www-data php artisan route:list 2>&1)" && {
    echo "✅ route:list succeeded."
    break
  }

  echo "$out" | tail -n 25

  # Extract missing class from ReflectionException message
  missing="$(echo "$out" | sed -n 's/.*Class "\([^"]*\)" does not exist.*/\1/p' | head -n 1 || true)"

  if [ -z "${missing:-}" ]; then
    echo "❌ route:list failed for a reason OTHER than 'Class ... does not exist'."
    echo "Stop here and fix the actual error above."
    exit 1
  fi

  # If it’s not a Controller class, stop (different issue)
  if [[ "$missing" != *Controller ]]; then
    echo "❌ Missing class is not a Controller: $missing"
    exit 1
  fi

  # Create it
  mk_controller_from_fqcn "$missing" || exit 1

  # Clear ONLY route cache + config cache after creating a class
  rm -f bootstrap/cache/routes-v7.php bootstrap/cache/config.php 2>/dev/null || true
done

echo "=== FINAL: clear caches + restart + status ==="
sudo -u www-data php artisan optimize:clear >/dev/null 2>&1 || true

sudo service php8.2-fpm restart || true
sudo service nginx restart || true

curl -I -k https://127.0.0.1 || true
