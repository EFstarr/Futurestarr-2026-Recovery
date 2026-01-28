#!/usr/bin/env bash
set -u

APP_DIR="/var/www/futurestarr_live/public_html"
cd "$APP_DIR" || exit 1

TS="$(date +%Y%m%d_%H%M%S)"
BK_DIR="_pagefix_backups_${TS}"
mkdir -p "$BK_DIR"

echo "=== Tier1 /register: fix RouteNotFoundException(search.index) ==="

# 1) Find the exact Blade file(s) calling route('search.index')
echo "--- locating route('search.index') usage ---"
MATCHES=$(grep -Rnl --exclude-dir=node_modules --exclude-dir=vendor "route('search.index')" resources/views || true)

if [ -z "$MATCHES" ]; then
  echo "ℹ️ No exact \"route('search.index')\" found in resources/views."
  echo "   Try: grep -Rni \"search.index\" resources/views | head"
  exit 0
fi

echo "$MATCHES"

# 2) Decide safest replacement:
# Prefer existing route name starr-search.index if present; otherwise fall back to URL path.
HAS_STARR_SEARCH=$(
  sudo -u www-data php artisan route:list --name=starr-search.index 2>/dev/null | grep -q "starr-search.index" && echo "yes" || echo "no"
)

if [ "$HAS_STARR_SEARCH" = "yes" ]; then
  REPL="route('starr-search.index')"
  echo "✅ Using replacement: $REPL"
else
  # Render-first fallback (won’t crash even if routes are messy)
  REPL="url('/star-search')"
  echo "⚠️ starr-search.index not found. Using render-safe replacement: $REPL"
fi

# 3) Backup + patch ONLY the files that contain the broken call
echo "--- backing up & patching ---"
while IFS= read -r f; do
  [ -z "$f" ] && continue
  cp -a "$f" "$BK_DIR/$(basename "$f").bak"
  sed -i "s/route('search.index')/${REPL//\//\\/}/g" "$f"
done <<< "$MATCHES"

# 4) Clear only Blade view cache (no optimize:clear)
echo "--- clearing view cache ---"
sudo -u www-data php artisan view:clear

# 5) Verify
echo "--- verify /register (local) ---"
curl -I -k https://127.0.0.1/register | head -n 20

echo "=== Done. Backup folder: $APP_DIR/$BK_DIR ==="

