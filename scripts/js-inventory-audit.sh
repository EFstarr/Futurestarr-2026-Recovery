#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
mkdir -p storage/logs

# Inline scripts + inline handlers + key legacy patterns
grep -RIn --exclude-dir=node_modules --exclude-dir=vendor --exclude-dir=storage \
  -E "<script|onclick=|onload=|new WebSocket\(|getUserMedia\(|RTCPeerConnection\(|\$\.ajax\(|toastr\.|Swal\.|lightSlider|owlCarousel" \
  resources/views | tee storage/logs/js-blade-inline.txt >/dev/null

# Script src includes (legacy bundles)
grep -RIn --exclude-dir=node_modules --exclude-dir=vendor --exclude-dir=storage \
  -E "<script[^>]+src=" resources/views | tee storage/logs/js-blade-script-tags.txt >/dev/null

# Vite usage coverage
grep -RIn --exclude-dir=node_modules --exclude-dir=vendor --exclude-dir=storage \
  -E "@vite\(" resources/views | tee storage/logs/js-vite-usage.txt >/dev/null

# mix()/asset app.css/app.js usage (legacy)
grep -RIn --exclude-dir=node_modules --exclude-dir=vendor --exclude-dir=storage \
  -E "mix\(|asset\('js/|asset\('css/|asset\(\"js/|asset\(\"css/|/build/" \
  resources/views | tee storage/logs/asset-usage.txt >/dev/null

# Runtime error frequency (top offenders)
grep -RIn "production\.ERROR" storage/logs/laravel.log \
  | sed -E 's/.*production\.ERROR: //' \
  | cut -d'{' -f1 \
  | sort | uniq -c | sort -nr | head -n 120 \
  | tee storage/logs/runtime-errors.txt >/dev/null

echo "DONE:
 - storage/logs/js-blade-inline.txt
 - storage/logs/js-blade-script-tags.txt
 - storage/logs/js-vite-usage.txt
 - storage/logs/asset-usage.txt
 - storage/logs/runtime-errors.txt"

