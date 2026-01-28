#!/usr/bin/env bash
set -u

APP_DIR="/var/www/futurestarr_live/public_html"
cd "$APP_DIR" || exit 1

TS="$(date +%Y%m%d_%H%M%S)"
BK_DIR="_pagefix_backups_${TS}"
mkdir -p "$BK_DIR"

echo "=== Tier 1 /register: guard missing header routes (render-first) ==="

# Only target blade view files that contain the failing route names.
TARGET_FILES=$(grep -Rnl --exclude-dir=node_modules --exclude-dir=vendor "search.index\|social-buzz.index" resources/views || true)

if [ -z "${TARGET_FILES:-}" ]; then
  echo "ℹ️ No blade files found containing search.index or social-buzz.index. Exiting."
  exit 0
fi

echo "--- files to patch ---"
echo "$TARGET_FILES"

echo "--- backing up + patching ---"
while IFS= read -r f; do
  [ -z "$f" ] && continue

  # Preserve directory structure inside backup folder
  mkdir -p "$BK_DIR/$(dirname "$f")"
  cp -a "$f" "$BK_DIR/$f"

  # Guard route('search.index')
  # Convert: route('search.index')
  # Into:   (Route::has('search.index') ? route('search.index') : '#')
  sed -i "s/route('search\.index')/(Route::has('search.index') ? route('search.index') : '#')/g" "$f"
  sed -i "s/route(\"search\.index\")/(Route::has('search.index') ? route('search.index') : '#')/g" "$f"

  # Guard route('social-buzz.index')
  sed -i "s/route('social-buzz\.index')/(Route::has('social-buzz.index') ? route('social-buzz.index') : '#')/g" "$f"
  sed -i "s/route(\"social-buzz\.index\")/(Route::has('social-buzz.index') ? route('social-buzz.index') : '#')/g" "$f"

done <<< "$TARGET_FILES"

echo "--- clear view cache only (no optimize:clear) ---"
sudo -u www-data php artisan view:clear >/dev/null

echo "--- verify /register (local) ---"
curl -I -k https://127.0.0.1/register | head -n 25

echo "=== Done. Backup folder: $APP_DIR/$BK_DIR ==="
echo "Next: if still 500, run: tail -n 80 storage/logs/laravel.log"

