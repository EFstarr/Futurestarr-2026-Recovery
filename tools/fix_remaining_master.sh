#!/usr/bin/env bash
set -Eeuo pipefail

ts="$(date +%s)"
here="$(pwd)"

need() { command -v "$1" >/dev/null 2>&1 || { echo "Missing $1"; exit 1; }; }
need php
need sed
need awk

bak() { [ -f "$1" ] && cp -a "$1" "$1.bak.$ts"; }

echo "== FutureStarr master remaining-fix @ $ts =="

test -f artisan || { echo "Run from Laravel project root"; exit 1; }

# 0) Make sure route dupes are still handled
if [ -x tools/fix_routes_master.sh ]; then
  echo "[step] Running route-dup master fix..."
  bash tools/fix_routes_master.sh || true
fi

# 1) Find controllers with PHP parse errors
echo "[step] Scanning controllers for PHP syntax errors..."
mapfile -t BAD < <(find app/Http/Controllers -type f -name '*.php' -print0 \
  | xargs -0 -I{} sh -c 'php -l "{}" >/dev/null 2>&1 || echo "{}"')

if [ "${#BAD[@]}" -eq 0 ]; then
  echo "[info] No broken controllers found."
else
  echo "[info] Broken controllers:"
  printf ' - %s\n' "${BAD[@]}"
fi

# Helper to derive namespace/class from file path (PSR-4 App\)
php_stub_controller () {
  local f="$1"
  local rel="${f#app/}"                       # Http/Controllers/Api/BlogController.php
  local dir="$(dirname "$rel")"               # Http/Controllers/Api
  local cls="$(basename "$f" .php)"           # BlogController
  local ns="App\\$(echo "$dir" | sed 's#/#\\#g')"  # App\Http\Controllers\Api
  cat <<PHP
<?php
namespace $ns;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class $cls extends Controller
{
    protected function respondStub(string \$method, array \$params = [])
    {
        return response()->json([
            'ok'      => false,
            'stub'    => true,
            'class'   => __CLASS__,
            'method'  => \$method,
            'message' => 'Temporarily stubbed controller; real implementation pending.',
        ], 501);
    }

    public function __call(\$method, \$params)
    {
        return \$this->respondStub(\$method, \$params);
    }

    public function index(Request \$request)
    {
        return \$this->respondStub(__FUNCTION__, func_get_args());
    }
}
PHP
}

# 2) Special handling for Api\BlogController: create targeted stub methods actually used in routes
stub_api_blog_controller () {
  local target="app/Http/Controllers/Api/BlogController.php"
  [ -f "$target" ] || return 0
  if php -l "$target" >/dev/null 2>&1; then
    # Already valid; nothing to do
    return 0
  fi

  echo "[fix] Stubbing Api\\BlogController with concrete methods referenced in routes…"

  # Collect method names referenced like 'Api\BlogController@method' across routes
  mapfile -t METHODS < <(grep -RhoE "Api\\\\BlogController@[A-Za-z0-9_]+" routes \
    | awk -F'@' '{print $2}' | sort -u)

  # Fallbacks if route scan finds nothing
  if [ "${#METHODS[@]}" -eq 0 ]; then
    METHODS=(blogCategory blogs blogById getComment blogPostpage index)
  fi

  bak "$target"
  cat > "$target" <<PHP
<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    protected function respondStub(string \$method, array \$params = [])
    {
        return response()->json([
            'ok'      => false,
            'stub'    => true,
            'class'   => __CLASS__,
            'method'  => \$method,
            'message' => 'Temporarily stubbed Blog API; real implementation pending.',
        ], 501);
    }

    public function __call(\$method, \$params)
    {
        return \$this->respondStub(\$method, \$params);
    }
PHP

  for m in "${METHODS[@]}"; do
    cat >> "$target" <<PHP

    public function $m(Request \$request, ...\$rest)
    {
        return \$this->respondStub(__FUNCTION__, func_get_args());
    }
PHP
  done

  cat >> "$target" <<'PHP'
}
PHP
}

# 3) Apply stubs
if [ "${#BAD[@]}" -gt 0 ]; then
  for f in "${BAD[@]}"; do
    # Api\BlogController gets a custom stub with real method names
    if [[ "$f" == "app/Http/Controllers/Api/BlogController.php" ]]; then
      stub_api_blog_controller
    else
      echo "[fix] Stubbing: $f"
      bak "$f"
      php_stub_controller "$f" > "$f"
    fi
  done
fi

# 4) Clear caches & rebuild
echo "[step] Clearing caches…"
php artisan optimize:clear || true

echo "[step] Rebuilding route cache…"
php artisan route:cache

echo "[step] Quick route peek:"
php artisan route:list | head -n 40 || true

echo "[done] Remaining-fix completed @ $ts"
