#!/usr/bin/env bash
set -euo pipefail
ROOT="/var/www/futurestarr_live/public_html"
MF="$ROOT/public/build/manifest.json"

CSS_FILE=$(php -r '
$mf = $argv[1];
$m = json_decode(file_get_contents($mf), true);
$e = $m["resources/css/app-v2.css"] ?? null;
if (!$e || empty($e["file"])) { exit(2); }
echo $e["file"];
' "$MF")

mkdir -p "$ROOT/public/assets"
cp -f "$ROOT/public/build/$CSS_FILE" "$ROOT/public/assets/app-v2.css"
echo "OK: published /assets/app-v2.css from $CSS_FILE"
