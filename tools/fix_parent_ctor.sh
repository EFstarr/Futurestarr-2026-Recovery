#!/usr/bin/env bash
set -Eeuo pipefail
ts="$(date +%s)"

echo "== Fix parent::__construct() in controllers that extend Controller @ $ts =="

# Find controllers that extend Controller and still call parent::__construct()
mapfile -t FILES < <(grep -RIl --include='*.php' -nP 'class\s+\w+\s+extends\s+Controller\b' app/Http/Controllers 2>/dev/null)

changed=0
for f in "${FILES[@]}"; do
  if grep -qE 'parent::__construct\s*\(' "$f"; then
    cp -a "$f" "$f.bak.$ts"
    # Comment only the parent::__construct() call
    sed -i -E 's/([[:space:]]*)parent::__construct\(/\/\/ FIX($ts): \1parent::__construct(/' "$f"
    if ! php -l "$f" >/dev/null 2>&1; then
      echo "[warn] Syntax issue after edit in $f — restoring backup"
      mv -f "$f.bak.$ts" "$f"
    else
      echo "[fix] Patched parent::__construct() in: $f"
      changed=$((changed+1))
    fi
  fi
done

echo "[info] Files changed: $changed"

echo "[step] Clearing caches…"
php artisan optimize:clear || true

echo "[step] Rebuilding route cache…"
php artisan route:cache

echo "[step] Quick route peek:"
php artisan route:list | head -n 40 || true

echo "[done] Parent-ctor fix complete @ $ts"
