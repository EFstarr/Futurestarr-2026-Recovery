#!/usr/bin/env bash
set -Eeuo pipefail

ts="$(date +%Y%m%d_%H%M%S)"
backup_dir="routes/_autofix_talent_${ts}"
mkdir -p "$backup_dir"

backup() { [[ -f "$1" ]] && cp -a "$1" "$backup_dir/$(basename "$1").bak" || true; }

echo "== Backing up =="
for f in \
  routes/web.php \
  routes/routes.php \
  routes/talent-mall/routes.php \
  routes/talentmall/routes.php
do
  backup "$f"
done

# 1) Comment any duplicate Route::view('/talent-mall', ...)->name('talent.index') in web.php
if [[ -f routes/web.php ]]; then
  sed -i -E \
    "/Route::view\(['\"]\/talent-mall['\"].*name\(['\"]talent\.index['\"]\)/ s/^/\/\/ DUPFIX: disabled duplicate name -> /" \
    routes/web.php
fi

# 2) If an older aggregate routes file names talent.index, rename it to talent.index.legacy
for f in routes/routes.php; do
  [[ -f "$f" ]] || continue
  sed -i -E "s/->name\(['\"]talent\.index['\"]\)/->name('talent.index.legacy')/g" "$f"
done

# 3) In the module file, keep only ONE 'talent.index'. Rename any additional ones.
for f in routes/talent-mall/routes.php routes/talentmall/routes.php; do
  [[ -f "$f" ]] || continue
  cnt=$(grep -oE "->name\(['\"]talent\.index['\"]\)" "$f" | wc -l || true)
  if [[ "$cnt" -gt 1 ]]; then
    awk '
      BEGIN{seen=0}
      {
        if ($0 ~ /->name\([\"\x27]talent\.index[\"\x27]\)/) {
          if (seen==0) { seen=1; print; }
          else { sub(/->name\([\"\x27]talent\.index[\"\x27]\)/,"->name('\''talent.index.alt'\'')"); print; }
        } else print;
      }' "$f" > "$f.__new" && mv "$f.__new" "$f"
  fi
done

echo "== Rebuild route cache =="
php artisan route:clear || true
php artisan route:cache || true

echo "== Show talent routes afterwards =="
php artisan route:list --columns=Method,URI,Name | grep -E "talent" || true

echo "== Scan for ANY remaining duplicate route names =="
php artisan route:list --columns=Name > /tmp/route_names.txt || { echo "Unable to list routes"; exit 0; }
awk 'NR>1 && $0!~/^\s*$/ { n[$1]++ } END { for (k in n) if (n[k]>1 && k!="-") print n[k] "x\t" k }' /tmp/route_names.txt | sort -nr || true

echo "Done. Backups in: $backup_dir"
