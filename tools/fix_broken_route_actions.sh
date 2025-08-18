#!/usr/bin/env bash
set -euo pipefail

echo "== Fix invalid route actions & quarantine legacy controllers =="

# Backup routes for safety
ts="$(date +%Y%m%d_%H%M%S)"
mkdir -p "routes/_backup_${ts}"
cp -a routes/*.php "routes/_backup_${ts}/"

# 1) Rewrite routes that point to a controller *without* a method.
#    We do this in PHP so we can safely build ::class etc.

php -r '
$files = glob("routes/*.php");
foreach ($files as $f) {
  $src = file_get_contents($f);
  $orig = $src;

  // Case 1: array with only ::class -> add , "index"
  $src = preg_replace(
    "/(Route::\\s*(?:get|post|put|patch|delete|options|match|any|view)\\s*\\([^,]+,\\s*)\\[\\s*(\\\\\\\\?App\\\\\\\\Http\\\\\\\\Controllers\\\\\\\\[A-Za-z0-9_\\\\\\\\]+)::class\\s*\\](\\s*\\))/m",
    "$1[$2::class, \"index\"]$3",
    $src
  );

  // Case 2: FQN string controller -> convert to [::class, "index"]
  $src = preg_replace(
    "/(Route::\\s*(?:get|post|put|patch|delete|options|match|any|view)\\s*\\([^,]+,\\s*)([\\\"\\\'])(\\\\\\\\?App\\\\\\\\Http\\\\\\\\Controllers\\\\\\\\[A-Za-z0-9_\\\\\\\\]+)\\2(\\s*\\))/m",
    "$1[$3::class, \"index\"]$4",
    $src
  );

  // Case 3: short bare controller string (e.g. \"BuyerController\")
  $src = preg_replace_callback(
    "/(Route::\\s*(?:get|post|put|patch|delete|options|match|any|view)\\s*\\([^,]+,\\s*)([\\\"\\\'])([A-Za-z0-9_]+Controller)\\2(\\s*\\))/m",
    function($m){
      $whole = $m[0];
      $short = $m[3];

      // Special-case the video/calling-cancel route
      if (stripos($whole, \"video/calling-cancel\") !== false && $short === \"BuyerController\") {
        return $m[1].\"[\\\\App\\\\Http\\\\Controllers\\\\$short::class, \\\"videoCallingCancel\\\"]\".$m[4];
      }
      return $m[1].\"[\\\\App\\\\Http\\\\Controllers\\\\$short::class, \\\"index\\\"]\".$m[4];
    },
    $src
  );

  if ($src !== $orig) {
    file_put_contents($f, $src);
    echo \"[rewrite] $f\\n\";
  }
}
'

# 2) Quarantine legacy/badly-named controllers so autoloading stops choking on them
mkdir -p app/_legacy_controllers
# Move files like *--*.php or *OLD*.php
while IFS= read -r -d '' f; do
  echo "[quarantine] $f -> app/_legacy_controllers/"
  git mv "$f" app/_legacy_controllers/ 2>/dev/null || mv "$f" app/_legacy_controllers/
done < <(find app/Http/Controllers -type f \( -name "*--*.php" -o -iname "*old*.php" \) -print0)

# 3) Fix storage/cache perms once so optimize:clear stops warning
chown -R www-data:www-data storage bootstrap/cache || true
chmod -R u+rwX,g+rwX storage bootstrap/cache || true

# 4) Rebuild things
php artisan optimize:clear || true
composer dump-autoload -o
php artisan route:cache

echo "[done] fix_broken_route_actions complete."
