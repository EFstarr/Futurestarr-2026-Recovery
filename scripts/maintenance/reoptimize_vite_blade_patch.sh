#!/usr/bin/env bash
# File: reoptimize_vite_blade_patch.sh
# Usage:
#   cd /var/www/futurestarr_live/public_html
#   bash reoptimize_vite_blade_patch.sh
#
# Purpose:
# - Detect canonical Vite entrypoints in public/build/manifest.json
# - Patch Blade layout files to reference the correct @vite entries
# - Replace legacy @vite([...app.css..., ...app.js...]) with canonical keys
# - Replace any raw occurrences of resources/js/app.js or resources/css/app.css across resources/views
# - Create backups before editing
# - Clear Laravel caches and show a short verification
#
# Safety:
# - Idempotent: backups are created with timestamps; the script avoids double-applying.
# - Non-destructive: when manifest can't be read or canonical keys aren't found, it aborts safely.
set -euo pipefail

ROOT="$(pwd)"
MANIFEST_PATHS=(
  "$ROOT/public/build/manifest.json"
  "$ROOT/public/manifest.json"
  "$ROOT/build/manifest.json"
)
TS="$(date +%Y%m%d_%H%M%S)"

die() { echo "ERROR: $*" >&2; exit 1; }
log() { echo "==> $*"; }

# Find manifest
MANIFEST=""
for p in "${MANIFEST_PATHS[@]}"; do
  if [ -f "$p" ]; then
    MANIFEST="$p"
    break
  fi
done

[ -n "$MANIFEST" ] || die "Missing manifest.json in expected locations. Run 'npm run build' first or set the correct manifest path."

log "Using manifest: $MANIFEST"

# Helper to check manifest for a key (exact string)
manifest_has_key() {
  local key="$1"
  # Using grep to be robust to different manifest formats; quoted key search
  grep -Fq "\"$key\"" "$MANIFEST"
}

# Prefer app-v2 entries if both CSS+JS present; otherwise fall back to app.*
CSS_ENTRY=""
JS_ENTRY=""

if manifest_has_key "resources/css/app-v2.css" && manifest_has_key "resources/js/app-v2.js"; then
  CSS_ENTRY="resources/css/app-v2.css"
  JS_ENTRY="resources/js/app-v2.js"
elif manifest_has_key "resources/css/app.css" && manifest_has_key "resources/js/app.js"; then
  CSS_ENTRY="resources/css/app.css"
  JS_ENTRY="resources/js/app.js"
elif manifest_has_key "resources/js/app-v2.js" && manifest_has_key "resources/css/app.css"; then
  # Mixed case - prefer JS v2 if present, keep CSS v1
  CSS_ENTRY="resources/css/app.css"
  JS_ENTRY="resources/js/app-v2.js"
elif manifest_has_key "resources/css/app-v2.css" && manifest_has_key "resources/js/app.js"; then
  CSS_ENTRY="resources/css/app-v2.css"
  JS_ENTRY="resources/js/app.js"
else
  log "Manifest keys found (sample):"
  grep -Eo '"resources/(css|js)/[^"]+"' "$MANIFEST" | sed -n '1,40p' || true
  die "Could not determine canonical entries from manifest. Ensure it contains either app-v2.* or app.* keys."
fi

log "Canonical Vite entries determined:"
log "  CSS: $CSS_ENTRY"
log "  JS : $JS_ENTRY"

backup_file() {
  local f="$1"
  [ -f "$f" ] || return 0
  cp -a "$f" "$f.bak.$TS"
  log "Backup: $f -> $f.bak.$TS"
}

# Patch @vite lines in a specific file, replacing legacy pairs with the canonical pair
patch_vite_line_in_file() {
  local f="$1"
  [ -f "$f" ] || return 0

  # Read file and only process if legacy patterns present or different entries exist
  if ! grep -qE "@vite\s*\(" "$f"; then
    return 0
  fi

  backup_file "$f"

  # Use perl to robustly replace common patterns:
  # - @vite(['resources/css/app.css', 'resources/js/app.js'])
  # - @vite([ "resources/js/app.js", "resources/css/app.css" ])
  # - @vite(['resources/js/app-v2.js'])
  # - Also avoid double-applying if file already contains the desired entries
  perl -0777 -pe '
    BEGIN {
      $css = $ENV{"CSS_ENTRY"};
      $js  = $ENV{"JS_ENTRY"};
      $escaped_pair = quotemeta qq(@vite(["$css", "$js"]));
    }
    # If already contains the canonical pair, do nothing
    if (index($_, "@vite([\"$css\", \"$js\"]") == -1) {
      s/\@vite\s*\(\s*\[\s*([\"\x27]resources\/css\/app(?:-v2)?\.css[\"\x27]\s*,\s*[\"\x27]resources\/js\/app(?:-v2)?\.js[\"\x27]|[\"\x27]resources\/js\/app(?:-v2)?\.js[\"\x27]\s*,\s*[\"\x27]resources\/css\/app(?:-v2)?\.css[\"\x27]|[\"\x27]resources\/css\/app(?:-v2)?\.css[\"\x27]|[\"\x27]resources\/js\/app(?:-v2)?\.js[\"\x27])\s*\]\s*\)/
        "\@vite([\"$css\", \"$js\"])"/gsex;
    }
  ' "$f" > "$f.tmp" && mv "$f.tmp" "$f"

  log "Patched @vite in $f"
}

export CSS_ENTRY JS_ENTRY

# Files to patch specifically (common layout shells)
FILES_TO_PATCH=(
  "$ROOT/resources/views/layouts/app.blade.php"
  "$ROOT/resources/views/app.blade.php"
)

log "Patching layout shells..."
for f in "${FILES_TO_PATCH[@]}"; do
  patch_vite_line_in_file "$f"
done

log "Patching all Blade files under resources/views for raw legacy paths..."
# Replace raw string occurrences too (for unusual templates)
# Only replace exact legacy resource paths to the canonical ones
find "$ROOT/resources/views" -type f -name "*.blade.php" -print0 | while IFS= read -r -d '' f; do
  if grep -qE "resources/(css|js)/app(\.css|\.js)" "$f"; then
    backup_file "$f"
    sed -i \
      -e "s#resources/css/app.css#${CSS_ENTRY}#g" \
      -e "s#resources/js/app.js#${JS_ENTRY}#g" \
      -e "s#resources/css/app-v2.css#${CSS_ENTRY}#g" \
      -e "s#resources/js/app-v2.js#${JS_ENTRY}#g" \
      "$f"
    log "Replaced legacy resource paths in: $f"
  fi
done

log "Verification: searching for remaining legacy references (expected none)..."
remaining=$(grep -RIn --exclude-dir=node_modules --exclude-dir=public/build -E "resources/css/app\.css|resources/js/app\.js" "$ROOT/resources/views" || true)
if [ -n "$remaining" ]; then
  echo "WARNING: found remaining legacy references:"
  echo "$remaining"
else
  echo "No legacy @vite app.css/app.js references found in resources/views."
fi

# Clear caches if php is available
if command -v php >/dev/null 2>&1; then
  log "Clearing Laravel caches..."
  php artisan view:clear || true
  php artisan route:clear || true
  php artisan config:clear || true
  php artisan cache:clear || true
else
  log "PHP CLI not found; skipping artisan cache clears. Run them manually if needed."
fi

log "Show current @vite lines in key layouts..."
for f in "${FILES_TO_PATCH[@]}"; do
  [ -f "$f" ] || continue
  echo "---- $f"
  grep -n "@vite" "$f" || true
done

log "Done. If you still see runtime manifest mismatches, run: npm ci && npm run build"
