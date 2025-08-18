#!/usr/bin/env bash
set -euo pipefail

file="routes/web.php"
bak="routes/web.php.bak.$(date +%s)"
cp -a "$file" "$bak"
echo "[backup] -> $bak"

# Rewrite the two problematic routes to FQCN + method
awk '
  {
    if ($0 ~ /Route::get\([\"\x27]video\/calling-cancel[\"\x27]/) {
      print "Route::get(\'video/calling-cancel\', [\\App\\Http\\Controllers\\BuyerController::class, \'videoCallingCancel\'])->name(\'video.callingCancle\');";
      next
    }
    if ($0 ~ /Route::post\([\"\x27]video\/video-get-receiver-data[\"\x27]/) {
      print "Route::post(\'video/video-get-receiver-data\', [\\App\\Http\\Controllers\\AudioVideoController::class, \'videoGetReceiverData\'])->name(\'video.videogetreceiverdata\');";
      next
    }
    print
  }
' "$file" > "$file.tmp" && mv "$file.tmp" "$file"

echo "[lint] php -l $file"
php -l "$file"

echo "[cache] optimize:clear + route:cache"
php artisan optimize:clear || true
php artisan route:cache

echo "[peek] video routes"
php artisan route:list --path=video
