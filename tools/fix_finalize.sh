#!/usr/bin/env bash
set -Eeuo pipefail
ts="$(date +%s)"
echo "== FutureStarr finalizer @ $ts =="

# --- 1) Disable duplicate 'video.videogetreceiverdata' route in web.php (keep the module/grouped one) ---
if [ -f routes/web.php ]; then
  cp -a routes/web.php "routes/web.php.bak.$ts"
  # Comment the short path duplicate: /video-calling-getreceiverdata
  sed -i -E "s#^(\s*Route::get\('/video-calling-getreceiverdata'.*->name\('video\.videogetreceiverdata'\);)#// DUPLICATE DISABLED \1#" routes/web.php
  echo "[fix] Deduped: video.videogetreceiverdata in routes/web.php"
fi

# --- 2) Remove unsafe parent::__construct() in PaymentControllers ---
for f in \
  app/Http/Controllers/PaymentController.php \
  app/Http/Controllers/backendcontroller/PaymentController.php
do
  if [ -f "$f" ] && grep -qE 'parent::__construct\s*\(\);' "$f"; then
    cp -a "$f" "$f.bak.$ts"
    sed -i -E 's#^(\s*)parent::__construct\(\);#\1// FIX('"$ts"'): parent::__construct() removed; parent has no constructor#' "$f"
    php -l "$f" >/dev/null && echo "[fix] Patched parent::__construct() in: $f" || { echo "[warn] Lint failed, restoring $f"; mv -f "$f.bak.$ts" "$f"; }
  fi
done

# --- 3) Ensure stubbed HomeController has a no-op constructor (defensive) ---
HC="app/Http/Controllers/HomeController.php"
if [ -f "$HC" ] && ! grep -qE 'function\s+__construct\s*\(' "$HC"; then
  cp -a "$HC" "$HC.bak.$ts"
  # Insert before the final closing brace
  perl -0777 -pe 's/\n\}\s*$/\n    public function __construct() {}\n}\n/s' -i "$HC"
  php -l "$HC" >/dev/null && echo "[fix] Added empty __construct() to HomeController" || { echo "[warn] Lint failed, restoring HomeController"; mv -f "$HC.bak.$ts" "$HC"; }
fi

# --- 4) Clear & rebuild caches ---
echo "[step] Clearing caches…"
php artisan optimize:clear || true

echo "[step] route:cache…"
php artisan route:cache

echo "[verify] Grep quick checks:"
rg -n --color=never -S "videogetreceiverdata|/video-calling-getreceiverdata" routes || true
grep -RIn --include='*.php' 'parent::__construct(' app/Http/Controllers || true

echo "[done] Finalizer completed @ $ts"
