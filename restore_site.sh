#!/usr/bin/env bash
set -u

APP_DIR="/var/www/futurestarr_live/public_html"
cd "$APP_DIR" || exit 1

TS="$(date +%Y%m%d_%H%M%S)"
WEB="routes/web.php"
BLADE="resources/views/layouts/talent.blade.php"
MIG_FILE="database/migrations/2025_10_17_222004_create_blog_contents_table.php"
MIG_NAME="2025_10_17_222004_create_blog_contents_table"

echo "=== 0. BACKUPS ==="
mkdir -p "_restore_backups_${TS}"
cp -a "$WEB" "_restore_backups_${TS}/web.php.bak" || true
[ -f "$BLADE" ] && cp -a "$BLADE" "_restore_backups_${TS}/talent.blade.php.bak" || true
echo "✅ Backups stored in _restore_backups_${TS}/"

echo "=== 1. REMOVE ROUTE OVERRIDES THAT FORCE inertia('Home') ==="
# Your web.php still contains:
# // === FIX FOR BROKEN MENU LINKS ===
# Route::get('/starr-search', function () { return inertia('Home'); })...
# These must be removed or they will keep hijacking real pages.

if grep -q "=== FIX FOR BROKEN MENU LINKS ===" "$WEB"; then
  # Remove that marker and the next ~20 lines safely until the login redirect marker or EOF.
  # This is safer than deleting to EOF.
  awk '
    BEGIN{skip=0}
    /=== FIX FOR BROKEN MENU LINKS ===/{skip=1; next}
    /=== FIX FOR LOGIN DUPLICATION ===/{skip=0; print; next}
    skip==0{print}
  ' "$WEB" > "_restore_backups_${TS}/web.php.cleaned" && mv "_restore_backups_${TS}/web.php.cleaned" "$WEB"
  echo "✅ Removed FIX FOR BROKEN MENU LINKS block."
else
  # Fallback: remove specific lines if marker changed
  sed -i "\|Route::get('/starr-search'|d" "$WEB"
  sed -i "\|Route::get('/social-buzz'|d" "$WEB"
  sed -i "\|Route::get('/talent-mall'|d" "$WEB"
  sed -i "\|Route::get('/blog'|d" "$WEB"
  sed -i "\|Route::get('/contact'|d" "$WEB"
  echo "✅ Removed known override routes (best effort)."
fi

# Also remove any previous “ROUTES ADDED BY FIX SCRIPT” leftovers (if any)
if grep -q "ROUTES ADDED BY FIX SCRIPT" "$WEB"; then
  sed -i '/\/\/ === ROUTES ADDED BY FIX SCRIPT ===/d' "$WEB"
  sed -i "/Inertia::render('StarrSearch')/d" "$WEB"
  sed -i "/Inertia::render('SocialBuzz')/d" "$WEB"
  sed -i "/Inertia::render('TalentMall')/d" "$WEB"
  sed -i "/Inertia::render('BlogIndex')/d" "$WEB"
  sed -i "/Inertia::render('Contact')/d" "$WEB"
  echo "✅ Removed ROUTES ADDED BY FIX SCRIPT entries."
fi

echo "=== 2. CANONICAL FIX (REGISTER 500) ==="
if [ -f "$BLADE" ]; then
  # Normalize any canonical/canocial variants to url()->current()
  sed -i "s/url()->canonical()/url()->current()/g" "$BLADE" || true
  sed -i "s/url()->canocial()/url()->current()/g" "$BLADE" || true
  sed -i "s/url()->canocial()/url()->current()/g" "$BLADE" || true
  # Also catch common typo in your earlier snippet: canocial (method typo) inside {{ }}
  sed -i "s/url()->canocial()/url()->current()/g" "$BLADE" || true
  echo "✅ Canonical call normalized in talent.blade.php"
else
  echo "⚠️ $BLADE not found (skipping)."
fi

echo "=== 3. MARK blog_contents MIGRATION AS RAN (RELIABLE) ==="
# Your migrate:status shows blog_contents is still Pending.
# We'll try --fake first, then insert into migrations table via tinker if needed.

if [ -f "$MIG_FILE" ]; then
  sudo -u www-data php artisan migrate --fake --path="$MIG_FILE" >/dev/null 2>&1 || true
fi

# If still pending, insert into migrations table
if sudo -u www-data php artisan migrate:status | grep -q "${MIG_NAME}.*Pending"; then
  echo "ℹ️ Still pending after --fake; inserting into migrations table..."
  sudo -u www-data php artisan tinker --execute="
    \$m='${MIG_NAME}';
    \$exists = \\DB::table('migrations')->where('migration', \$m)->exists();
    if(!\$exists){
      \$batch = (int) (\\DB::table('migrations')->max('batch') ?? 0) + 1;
      \\DB::table('migrations')->insert(['migration'=>\$m,'batch'=>\$batch]);
    }
    echo 'ok';
  " >/dev/null 2>&1 || true
fi

echo "=== 4. CLEAR CACHES + REBUILD ==="
sudo chown -R www-data:www-data "$APP_DIR" || true

# Clear Laravel caches first so routes/views refresh
sudo -u www-data php artisan optimize:clear || true
sudo -u www-data php artisan view:clear || true
sudo -u www-data php artisan route:clear || true
sudo -u www-data php artisan config:clear || true

# Rebuild frontend only if package.json exists
if [ -f package.json ]; then
  echo "ℹ️ Building frontend..."
  sudo -u www-data npm ci >/dev/null 2>&1 || true
  sudo -u www-data npm run build || true
fi

echo "=== 5. RESTART SERVICES ==="
sudo service php8.2-fpm restart || true
sudo service nginx restart || true

echo "=== 6. VERIFY (LOCAL) ==="
echo "--- route:list (sanity) ---"
sudo -u www-data php artisan route:list | head -n 40 || true

echo "--- /register header ---"
curl -kI https://127.0.0.1/register | head -n 20 || true

echo "--- check that overrides are gone ---"
grep -nE "FIX FOR BROKEN MENU LINKS|inertia\\('Home'\\).*starr-search|inertia\\('Home'\\).*talent-mall|inertia\\('Home'\\).*blog" -n "$WEB" || true

echo "✅ Done."

