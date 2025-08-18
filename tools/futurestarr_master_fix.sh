#!/usr/bin/env bash
set -Eeuo pipefail

ts=$(date +%s)
echo "== FutureStarr unified master-fix @ $ts =="

backup() { [[ -f "$1" ]] && cp -a "$1" "$1.bak.$ts"; }

backup routes/web.php
backup routes/api.php

# ---------- helpers ----------
# Comment any matching one-line Route definition inside $1.
comment_route_line() {
  local file="$1" ; shift
  local pat="$*"
  # Wrap the match; keep the original line after our marker.
  perl -0777 -i -pe "s{^($pat\s*;[^\n]*?)$}{// [autofix:$ts] DUP DISABLED \$1}mg" "$file"
}

# Guard a landing route name (only if module routes exist), and comment the Route in web.php.
guard_dupe() {
  local name="$1" uri="$2" module="$3"
  [[ -f "$module" ]] || return 0
  # Escape / and .
  local uri_re=$(printf '%s' "$uri" | sed 's,/,\\/,g')
  local name_re=$(printf '%s' "$name" | sed 's,\\.,\\\\.,g')
  comment_route_line routes/web.php "\s*Route::(?:get|post|view|match)\(\s*'${uri_re}'[^;]*->name\(\s*'${name_re}'\s*\)"
}

# ---------- 1) Normalize / de-duplicate video routes ----------
# Disable any legacy dupes that used /video-calling-* paths but the same names
comment_route_line routes/web.php "\s*Route::get\(\s*'/video-calling-cancle'[^;]*->name\(\s*'video\.callingCancle'\s*\)"
comment_route_line routes/web.php "\s*Route::get\(\s*'/video-calling-getreceiverdata'[^;]*->name\(\s*'video\.videogetreceiverdata'\s*\)"

# Ensure canonical versions exist exactly once
perl -0777 -i -pe '
  my $canon = qq{
/* [autofix] canonical video routes */
Route::middleware("auth")->group(function () {
    Route::get("video/calling-cancel", "BuyerController@videoCallingCancel")->name("video.callingCancle");
    Route::post("video/video-get-receiver-data", "AudioVideoController@videoGetReceiverData")->name("video.videogetreceiverdata");
});
/* [autofix] end canonical video routes */
};
  if (index($_, "video/video-get-receiver-data") == -1) {
      $_ .= $canon;
  }
' routes/web.php

# ---------- 2) Guard common landing-page duplicates ----------
guard_dupe "blog.index"        "/blog"         "routes/blogs/routes.php"
guard_dupe "talent.index"      "/talent-mall"  "routes/talents/routes.php"
guard_dupe "search.index"      "/star-search"  "routes/routes.php"
guard_dupe "social-buzz.index" "/social-buzz"  "routes/social-buzz/routes.php"

# ---------- 3) Remove unsafe parent::__construct() calls ----------
# (When the base Controller has no ctor, these trigger "Cannot call constructor")
grep -RIl --include='*.php' 'parent::__construct(' app/Http/Controllers \
  | xargs -r perl -0777 -i -pe 's/\bparent::__construct\s*\([^)]*\)\s*;\s*/\/\/ [autofix] removed parent::__construct();\n/mg'

# ---------- 4) Make cache dirs writable (fixes "Failed to clear cache") ----------
chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true
chmod -R u+rwX,g+rwX storage bootstrap/cache          2>/dev/null || true

# ---------- 5) Rebuild caches ----------
php artisan optimize:clear || true
php artisan route:cache

# ---------- 6) Optional: print duplicate route names if any ----------
php artisan route:list 2>/dev/null \
 | awk 'NR>1{print $4}' \
 | sed "s/|.*//;s/^[ \t]*//;s/[ \t]*$//" \
 | sort | uniq -d | sed 's/^/[dupe] /' || true

echo "[done] unified master-fix @ $ts"

