#!/usr/bin/env bash
set -euo pipefail

OUT="storage/logs/js-migration-map.txt"
mkdir -p storage/logs

echo "== JS Migration Map (Discovery Only) ==" > "$OUT"
date -Is >> "$OUT"
echo >> "$OUT"

# Extract src/href JS references and asset() calls that end with .js
# Keep this as a planning artifact; does not modify any code.
grep -RIn --binary-files=without-match --include="*.blade.php" -E \
  "(<script[^>]+src=|asset\(['\"][^'\"]+\.js|url\(['\"][^'\"]+\.js|/assets/[^\"']+\.js|/js/[^\"']+\.js)" \
  resources/views 2>/dev/null \
  | sed -E 's/^[^:]+:[0-9]+://g' \
  | sed -E 's/.*src=//g' \
  | tr -d '"' \
  | tr -d "'" \
  | sed -E 's/[> ].*$//g' \
  | grep -E "\.js" \
  | sort -u >> "$OUT"

echo >> "$OUT"
echo "DONE: $OUT"
