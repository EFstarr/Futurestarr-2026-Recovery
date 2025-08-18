#!/usr/bin/env bash
set -Eeuo pipefail

ts=$(date +%s)
echo "== Fix invalid controller actions @ $ts =="

ROUTES_DIR="routes"
BACKUP_SUFFIX=".bak.$ts"
CTRL="BuyerController"
DEFAULT_METHOD="index"

backup_file() { [[ -f "$1" ]] && cp -a "$1" "$1${BACKUP_SUFFIX}"; }

# 1) Back up edited files
while IFS= read -r -d '' f; do backup_file "$f"; done < <(find "$ROUTES_DIR" -maxdepth 1 -type f -name "*.php" -print0)

# 2) Report current offenders (for visibility)
echo "[scan] Offending lines (before fixes):"
rg -n --no-heading -S "(Route::|->name\()|$CTRL" "$ROUTES_DIR" | cut -c1-400 || true
echo

# 3) Fix patterns
# 3a) Array notation with ONLY the class, no method: [BuyerController::class]
perl -0777 -i -pe "s{
(\[\s*)(?:App\\\\Http\\\\Controllers\\\\)?${CTRL}::class(\s*\])
}{
\${1}App\\\\Http\\\\Controllers\\\\${CTRL}::class, '${DEFAULT_METHOD}'\${2}
}mgx" "$ROUTES_DIR"/*.php

# 3b) String notation with FQCN but no @method: 'App\Http\Controllers\BuyerController'
perl -0777 -i -pe "s{
'App\\\\Http\\\\Controllers\\\\${CTRL}'(?!\s*@)
}{
'App\\\\Http\\\\Controllers\\\\${CTRL}@${DEFAULT_METHOD}'
}mgx" "$ROUTES_DIR"/*.php

# 3c) String notation with imported short name but no @method: 'BuyerController'
perl -0777 -i -pe "s{
'${CTRL}'(?!\s*@)
}{
'${CTRL}@${DEFAULT_METHOD}'
}mgx" "$ROUTES_DIR"/*.php

# 4) Make cache dirs writable (quiet common warning)
chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true
chmod -R u+rwX,g+rwX storage bootstrap/cache       2>/dev/null || true

# 5) Rebuild caches
echo "[cache] clearing…"
php artisan optimize:clear || true
echo "[cache] route:cache…"
if php artisan route:cache; then
  echo "[ok] route:cache succeeded."
else
  echo "[ERR] route:cache failed. Showing BuyerController references to inspect:"
  rg -n --no-heading -S "(Route::|${CTRL})" "$ROUTES_DIR" | cut -c1-400 || true
  exit 1
fi

# 6) Show what we changed for review
echo
echo "[diff] Lines involving ${CTRL} (after fixes):"
rg -n --no-heading -S "(Route::|${CTRL})" "$ROUTES_DIR" | cut -c1-400 || true

echo
echo "[done] Fix complete @ $ts"

