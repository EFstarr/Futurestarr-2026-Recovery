#!/usr/bin/env bash
set -Eeuo pipefail

ts="$(date +%s)"
proj="$(pwd)"

need() { command -v "$1" >/dev/null 2>&1 || { echo "Missing $1"; exit 1; }; }
need php
need sed

bak() { [ -f "$1" ] && cp -a "$1" "$1.bak.$ts"; }

echo "== FutureStarr route master-fix @ $ts =="

test -f artisan || { echo "Run from Laravel project root"; exit 1; }

# -------------------------------------------------------------
# 0) Ensure BlogController(s) are syntactically valid (2 spots)
# -------------------------------------------------------------
stub_blog_if_bad () {
  local path="$1"
  local ns="$2"

  if [ -f "$path" ]; then
    if ! php -l "$path" >/dev/null 2>&1; then
      echo "[fix] Invalid PHP: $path  -> backing up & stubbing"
      bak "$path"
      mv -f "$path" "$path.broken.$ts" || true
      cat > "$path" <<PHP
<?php
namespace $ns;
class BlogController extends \App\Http\Controllers\Controller
{
    public function index(\$blogId = null) { return response('blog index'); }
    public function blogPostpage() { return response('blog post'); }
}
PHP
    fi
  fi
}

# Common location
stub_blog_if_bad "app/Http/Controllers/BlogController.php" "App\Http\Controllers"
# FrontEnd sub-namespace (seen in some repos)
stub_blog_if_bad "app/Http/Controllers/FrontEnd/BlogController.php" "App\Http\Controllers\FrontEnd"

# If neither exists at all, create a minimal one in common path so Artisan can run
if [ ! -f app/Http/Controllers/BlogController.php ] && [ ! -f app/Http/Controllers/FrontEnd/BlogController.php ]; then
  echo "[info] No BlogController found → creating minimal stub"
  mkdir -p app/Http/Controllers
  cat > app/Http/Controllers/BlogController.php <<'PHP'
<?php
namespace App\Http\Controllers;
class BlogController extends Controller
{
    public function index($blogId = null) { return response('blog index'); }
    public function blogPostpage() { return response('blog post'); }
}
PHP
fi

# -------------------------------------------------------------
# 1) Helpers to comment DUPLICATE routes safely (no fancy regex)
# -------------------------------------------------------------
# comment every line that matches REGEX unless it already starts with the DISABLED marker
comment_line () {
  local file="$1" regex="$2"
  [ -f "$file" ] || return 0
  sed -i -E "/$regex/ { /^[[:space:]]*\/\/ DISABLED DUPLICATE /! s#^#// DISABLED DUPLICATE # }" "$file"
}

# comment a block (start..end), line-by-line, unless already commented
comment_block () {
  local file="$1" start="$2" end="$3"
  [ -f "$file" ] || return 0
  sed -i -E "/$start/,/$end/ { /^[[:space:]]*\/\/ DISABLED DUPLICATE /! s#^#// DISABLED DUPLICATE # }" "$file"
}

# -------------------------------------------------------------
# 2) Back up web.php and disable known duplicate definitions
# -------------------------------------------------------------
bak routes/web.php

# (a) VIDEO duplicate names (prefer canonical non-/video/ ones)
comment_line routes/web.php "Route::[A-Za-z]+\([[:space:]]*'\/video\/video-calling-cancle'.*name\([[:space:]]*'video\.callingCancle'[[:space:]]*\)"
comment_line routes/web.php "Route::[A-Za-z]+\([[:space:]]*'\/video\/video-calling-getreceiverdata'.*name\([[:space:]]*'video\.videogetreceiverdata'[[:space:]]*\)"

# (b) BLOG Route::view '/blog' -> controller route should own 'blog.index'
comment_line routes/web.php "Route::view\([[:space:]]*'\/blog'[[:space:]]*,[[:space:]]*'blog\.index'[[:space:]]*\)[[:space:]]*->name\([[:space:]]*'blog\.index'[[:space:]]*\)"

# (c) TALENT closure fallback → let routes/talents/routes.php own 'talent.index'
comment_block routes/web.php \
  "Route::get\([[:space:]]*'\/talent-mall'[[:space:]]*,[[:space:]]*function\(\)[[:space:]]*\{" \
  "\}\)[[:space:]]*->name\([[:space:]]*'talent\.index'[[:space:]]*\);"

# (d) SOCIAL-BUZZ Route::view → prefer controller/module
comment_line routes/web.php "Route::view\([[:space:]]*'\/social-buzz'[[:space:]]*,[[:space:]]*'social-buzz\.index'[[:space:]]*\)[[:space:]]*->name\([[:space:]]*'social-buzz\.index'[[:space:]]*\)"

# (e) BUYER chat duplicate view route → prefer dashboard route
comment_line routes/web.php "Route::view\([[:space:]]*'\/chat-messages'[[:space:]]*,[[:space:]]*'buyer\.chatMessagees'[[:space:]]*\)[[:space:]]*->name\([[:space:]]*'buyer\.chatMessagees'[[:space:]]*\)"

# (f) Optional SEARCH (if any ad-hoc Route::view named 'search.index')
comment_line routes/web.php "Route::view\([[:space:]]*'\/star-search'.*\)[[:space:]]*->name\([[:space:]]*'search\.index'[[:space:]]*\)"

# Also patch any other route files for the /video/* duplicates with the same names
while IFS= read -r f; do
  [ "$f" = "routes/web.php" ] && continue
  bak "$f"
  comment_line "$f" "Route::[A-Za-z]+\([[:space:]]*'\/video\/video-calling-cancle'.*name\([[:space:]]*'video\.callingCancle'[[:space:]]*\)"
  comment_line "$f" "Route::[A-Za-z]+\([[:space:]]*'\/video\/video-calling-getreceiverdata'.*name\([[:space:]]*'video\.videogetreceiverdata'[[:space:]]*\)"
done < <(find routes -type f -name "*.php")

# -------------------------------------------------------------
# 3) Clear & cache routes
# -------------------------------------------------------------
php artisan optimize:clear || true

if php artisan route:cache; then
  echo "[ok] route:cache succeeded."
else
  echo "[ERR] route:cache failed; showing any remaining known duplicates:"
  command -v rg >/dev/null 2>&1 && rg -n -S -- "->name\('video\.callingCancle'|'video\.videogetreceiverdata'|'blog\.index'|'talent\.index'|'social-buzz\.index'|'buyer\.chatMessagees'|'search\.index'\)" routes || true
  exit 1
fi

# Basic sanity peek
php artisan route:list | head -n 40 || true
echo "[done] Master fix completed at $ts"
