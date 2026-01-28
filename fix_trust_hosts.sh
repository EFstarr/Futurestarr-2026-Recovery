#!/usr/bin/env bash
# Safe update of TrustHosts + APP_URL, cache clear, restart, and verification.
set -euo pipefail

APP_DIR="/var/www/futurestarr_live/public_html"
TRUST_HOSTS_FILE="$APP_DIR/app/Http/Middleware/TrustHosts.php"
ENV_FILE="$APP_DIR/.env"
APP_URL="https://futurestarr.com"

echo "=== 1. Writing TrustHosts middleware (idempotent, safe heredoc) ==="
tee "$TRUST_HOSTS_FILE" > /dev/null <<'PHP'
<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustHosts as Middleware;

class TrustHosts extends Middleware
{
    /**
     * Get the host patterns that should be trusted.
     *
     * @return array|null
     */
    public function hosts()
    {
        return [
            $this->allSubdomainsOfApplicationUrl(),
            '^localhost$',
            '^127\.0\.0\.1$',
            '^66\.42\.108\.217$',
            '^futurestarr\.com$',
            '^www\.futurestarr\.com$',
        ];
    }
}
PHP

echo "=== 2. Ensure APP_URL is set in .env ==="
if grep -q '^APP_URL=' "$ENV_FILE"; then
  sed -i "s|^APP_URL=.*|APP_URL=${APP_URL}|" "$ENV_FILE"
else
  echo "APP_URL=${APP_URL}" | tee -a "$ENV_FILE" > /dev/null
fi

echo "=== 3. Validate PHP syntax of middleware ==="
php -l "$TRUST_HOSTS_FILE" || { echo "Syntax error in TrustHosts.php"; exit 1; }

echo "=== 4. Set ownership/permissions for changed file and caches ==="
chown www-data:www-data "$TRUST_HOSTS_FILE"
chmod 644 "$TRUST_HOSTS_FILE"

chown -R www-data:www-data "$APP_DIR/storage" "$APP_DIR/bootstrap/cache" || true
chmod -R ug+rwX "$APP_DIR/storage" "$APP_DIR/bootstrap/cache" || true

echo "=== 5. Clear Laravel caches ==="
cd "$APP_DIR"
sudo -u www-data php artisan config:clear || true
sudo -u www-data php artisan cache:clear || true
sudo -u www-data php artisan route:clear || true
sudo -u www-data php artisan view:clear || true

echo "=== 6. Restart PHP-FPM and Nginx to flush opcache ==="
service php8.2-fpm restart
service nginx restart

echo "=== 7. Verification (local) ==="
echo "HTTP status for 127.0.0.1:"
curl -s -o /dev/null -w "127.0.0.1 -> HTTP %{http_code}\n" http://127.0.0.1/

echo "HTTP status for server IP:"
curl -s -o /dev/null -w "66.42.108.217 -> HTTP %{http_code}\n" http://66.42.108.217/

echo "HTTP status for domain (Host header test via local IP):"
curl -s -k -H "Host: futurestarr.com" -o /dev/null -w "127.0.0.1 (Host:futurestarr.com) -> HTTP %{http_code}\n" https://127.0.0.1/

echo "=== Done ==="
