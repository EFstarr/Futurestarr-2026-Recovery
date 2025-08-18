#!/usr/bin/env bash
set -euo pipefail
echo "== route audit =="
# duplicate route names
php artisan route:list --columns=Name | awk 'NR>1&&$1!="-" && $1!~/^$/ {c[$1]++} END{for(n in c) if(c[n]>1) print n, c[n]}' | sort
# invalid controller actions (string targets without @method)
rg -n -S "Route::.*'App\\\\Http\\\\Controllers\\\\[A-Za-z0-9\\\\]+'\s*[,\)]" routes || true
# class-array targets missing method
rg -n -S "\\[\\s*([A-Za-z_\\\\]+::class)\\s*\\]" routes || true

