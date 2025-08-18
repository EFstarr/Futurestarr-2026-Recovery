#!/usr/bin/env bash
set -Eeuo pipefail

ts="$(date +%Y%m%d_%H%M%S)"
backup_dir="routes/_autofix_backup_${ts}"
mkdir -p "$backup_dir"

backup() {
  local f="$1"
  [[ -f "$f" ]] || return 0
  cp -a "$f" "$backup_dir/$(basename "$f").bak"
}

echo "== Backing up candidate route files =="
for f in \
  routes/web.php \
  routes/routes.php \
  routes/blogs/routes.php \
  routes/buyer-dashboard/routes.php \
  routes/buyer-dashboard/old_routes.php
do
  backup "$f"
done

echo "== Fix 1: comment Route::view('/blog' ...)->name('blog.index') in routes/web.php (keeps controller route canonical) =="
if [[ -f routes/web.php ]]; then
  # comment only the specific 'blog.index' Route::view line(s)
  sed -i -E \
    "/Route::view\(['\"]\/blog['\"].*name\(['\"]blog\.index['\"]\)/ s/^/\/\/ DUPFIX: disabled duplicate name -> /" \
    routes/web.php
fi

echo "== Fix 2: rename legacy 'blog.index' in routes/routes.php to 'blog.index.legacy' (avoid name collision) =="
if [[ -f routes/routes.php ]]; then
  sed -i -E "s/->name\(['\"]blog\.index['\"]\)/->name('blog.index.legacy')/g" routes/routes.php
fi

echo "== Fix 3: ensure blogs module keeps canonical 'blog.index' (left untouched); only rename if there are multiple in same file =="
if [[ -f routes/blogs/routes.php ]]; then
  # If this file contains more than one blog.index, make only the first canonical
  cnt=$(grep -oE "->name\(['\"]blog\.index['\"]\)" routes/blogs/routes.php | wc -l || true)
  if [[ "\$cnt" -gt 1 ]]; then
    # rename subsequent occurrences
    awk '
      BEGIN{seen=0}
      {
        if ($0 ~ /->name\([\"\x27]blog\.index[\"\x27]\)/) {
          if (seen==0) { seen=1; print; }
          else { sub(/->name\([\"\x27]blog\.index[\"\x27]\)/,"->name('\''blog.index.alt'\'')"); print; }
        } else print;
      }' routes/blogs/routes.php > routes/blogs/routes.php.__new && mv routes/blogs/routes.php.__new routes/blogs/routes.php
  fi
fi

echo "== Fix 4: rename duplicate buyer chat route names to be unique =="
for f in routes/buyer-dashboard/routes.php routes/buyer-dashboard/old_routes.php; do
  [[ -f "\$f" ]] || continue
  sed -i -E "s/->name\(['\"]buyer\.chatMessagees['\"]\)/->name('buyer.chatMessagees.index')/g" "\$f"
done

echo "== Rebuild route cache =="
php artisan route:clear || true
php artisan route:cache || true

echo "== Show blog + buyer chat routes (post-fix) =="
php artisan route:list --columns=Method,URI,Name | grep -E "blog\.index|blog\.index\.legacy|buyer\.chatMessagees" || true

echo "== Scan for any remaining duplicated route names =="
php artisan route:list --columns=Name > /tmp/route_names.txt || { echo "Unable to list routes"; exit 0; }
awk '
  NR>1 && \$0!~/^\s*$/ { n[\$1]++ }
  END { for (k in n) if (n[k]>1 && k!="-") print n[k] "x\t" k }
' /tmp/route_names.txt | sort -nr || true

echo "Done. Backups in: $backup_dir"
