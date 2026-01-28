#!/usr/bin/env bash
set -u

APP_DIR="/var/www/futurestarr_live/public_html"
cd "$APP_DIR" || exit 1

LOG_FILE="storage/logs/laravel.log"
TS="$(date +%Y%m%d_%H%M%S)"
BK_DIR="_pagefix_backups_${TS}"
mkdir -p "$BK_DIR"

echo "=== Tier 1 (/register): Guard missing nav route() calls (Route::has) ==="

if [ ! -f "$LOG_FILE" ]; then
  echo "❌ Log file not found: $LOG_FILE"
  exit 1
fi

# 1) Extract missing route names from recent log entries (last 300 lines)
MISSING_ROUTES=$(
  tail -n 300 "$LOG_FILE" \
  | grep -oE "Route \[[^]]+\] not defined" \
  | sed -E 's/^Route \[([^]]+)\] not defined$/\1/' \
  | sort -u
)

if [ -z "${MISSING_ROUTES:-}" ]; then
  echo "ℹ️ No RouteNotFoundException patterns found in last 300 log lines."
  echo "   If /register is still 500, run: tail -n 80 storage/logs/laravel.log"
  exit 0
fi

echo "--- Missing routes seen in logs ---"
echo "$MISSING_ROUTES"

# 2) Restrict patch scope to shared layout partials (header/nav/footer), not the whole site
# Adjust these globs if your nav lives elsewhere.
TARGET_FILES=$(ls -1 \
  resources/views/layouts/**/*.blade.php \
  resources/views/**/header*.blade.php \
  resources/views/**/nav*.blade.php \
  resources/views/**/menu*.blade.php \
  resources/views/**/footer*.blade.php 2>/dev/null | sort -u)

if [ -z "${TARGET_FILES:-}" ]; then
  echo "❌ No target blade files found under resources/views/layouts/** etc."
  exit 1
fi

# Helper: escape for sed search/replace
escape_sed() { printf '%s' "$1" | sed -e 's/[\/&]/\\&/g'; }

echo "--- Patching only shared layout partials ---"

PATCHED_ANY="no"

while IFS= read -r ROUTE_NAME; do
  [ -z "$ROUTE_NAME" ] && continue

  # Only patch files that actually contain this route call
  MATCHES=$(grep -Rnl --exclude-dir=node_modules --exclude-dir=vendor "route('$ROUTE_NAME')\|route(\"$ROUTE_NAME\")" $TARGET_FILES 2>/dev/null || true)
  [ -z "${MATCHES:-}" ] && continue

  echo "Route missing: $ROUTE_NAME"
  echo "$MATCHES"

  while IFS= read -r f; do
    [ -z "$f" ] && continue

    # backup once per file
    mkdir -p "$BK_DIR/$(dirname "$f")"
    if [ ! -f "$BK_DIR/$f" ]; then
      cp -a "$f" "$BK_DIR/$f"
    fi

    R_ESCAPED="$(escape_sed "$ROUTE_NAME")"

    # Guard single quote version
    sed -i "s/route('$R_ESCAPED')/(Route::has('$ROUTE_NAME') ? route('$ROUTE_NAME') : '#')/g" "$f"
    # Guard double quote version
    sed -i "s/route(\"$R_ESCAPED\")/(Route::has('$ROUTE_NAME') ? route('$ROUTE_NAME') : '#')/g" "$f"

    PATCHED_ANY="yes"
  done <<< "$MATCHES"

done <<< "$MISSING_ROUTES"

if [ "$PATCHED_ANY" != "yes" ]; then
  echo "ℹ️ No matching route() calls found in shared partials."
  echo "   That means the missing route may be in a different view path."
  echo "   Run: grep -Rni \"route('blog.index')\" resources/views | head"
  exit 0
fi

echo "--- Clear view cache only ---"
sudo -u www-data php artisan view:clear >/dev/null || true

echo "--- Verify /register (local) ---"
curl -I -k https://127.0.0.1/register | head -n 25

echo "=== Done. Backup folder: $APP_DIR/$BK_DIR ==="

