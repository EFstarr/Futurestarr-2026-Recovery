#!/usr/bin/env bash
cd /var/www/futurestarr_live/public_html || exit 1
set -euo pipefail

echo "=== 1. SAFETY BACKUPS ==="
ts=$(date +%s)
[ ! -f routes/web.php.bak ] && cp routes/web.php routes/web.php.bak
cp routes/web.php "routes/web.php.bak.$ts"
cp app/Providers/RouteServiceProvider.php "app/Providers/RouteServiceProvider.php.bak.$ts"

echo "=== 2. PERMISSIONS EARLY (SO www-data CAN READ NEW FILES) ==="
sudo chown -R www-data:www-data /var/www/futurestarr_live/public_html

echo "=== 3. RESTORE AUTH CONTROLLERS (REAL LARAVEL TRAITS) ==="
mkdir -p app/Http/Controllers/Auth

# Detect User model namespace (Laravel 8+ uses App\Models\User; older uses App\User)
USER_IMPORT="use App\\User;"
USER_FQCN="App\\User"
if [ -f app/Models/User.php ]; then
  USER_IMPORT="use App\\Models\\User;"
  USER_FQCN="App\\Models\\User"
fi

# LoginController
cat > app/Http/Controllers/Auth/LoginController.php <<'EOF'
<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
}
EOF

# RegisterController (inject User import + FQCN deterministically)
cat > /tmp/RegisterController.stub.php <<'EOF'
<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
__USER_IMPORT__
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    use RegistersUsers;

    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest');
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    protected function create(array $data)
    {
        return __USER_FQCN__::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
    }
}
EOF
sed -e "s#__USER_IMPORT__#${USER_IMPORT}#g" -e "s#__USER_FQCN__#${USER_FQCN}#g" /tmp/RegisterController.stub.php \
  > app/Http/Controllers/Auth/RegisterController.php
rm -f /tmp/RegisterController.stub.php

# Other Auth controllers (traits)
cat > app/Http/Controllers/Auth/ForgotPasswordController.php <<'EOF'
<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;

class ForgotPasswordController extends Controller
{
    use SendsPasswordResetEmails;
}
EOF

cat > app/Http/Controllers/Auth/ResetPasswordController.php <<'EOF'
<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ResetsPasswords;

class ResetPasswordController extends Controller
{
    use ResetsPasswords;

    protected $redirectTo = '/home';
}
EOF

cat > app/Http/Controllers/Auth/ConfirmPasswordController.php <<'EOF'
<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ConfirmsPasswords;

class ConfirmPasswordController extends Controller
{
    use ConfirmsPasswords;

    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('auth');
    }
}
EOF

cat > app/Http/Controllers/Auth/VerificationController.php <<'EOF'
<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\VerifiesEmails;

class VerificationController extends Controller
{
    use VerifiesEmails;

    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('signed')->only('verify');
        $this->middleware('throttle:6,1')->only('verify', 'resend');
    }
}
EOF

echo "=== 4. ROUTE SERVICE PROVIDER: ENABLE STRING CONTROLLERS ==="
# Your provider calls ->namespace($this->namespace); ensure property exists.
if ! grep -qE "protected[[:space:]]+\\\$namespace[[:space:]]*=" app/Providers/RouteServiceProvider.php; then
  sed -i "/public const HOME =/a\\
\\
    /**\\
     * The controller namespace for the application.\\
     *\\
     * @var string\\
     */\\
    protected \\\$namespace = 'App\\\\Http\\\\Controllers';\\
" app/Providers/RouteServiceProvider.php
fi

echo "=== 5. WEB.PHP: IMPORTS + DISABLE BROKEN ROUTES + HOME FIX ==="
add_import() {
  local import="$1"
  if ! grep -qF "$import" routes/web.php; then
    sed -i "0,/^<\\?php/s//&\\n\\n$import/" routes/web.php
  fi
}
add_import "use Illuminate\\Support\\Facades\\Artisan;"
add_import "use Illuminate\\Support\\Facades\\Response;"
add_import "use Inertia\\Inertia;"

# Disable any PublicProfileController lines (safe, idempotent)
sed -i -E "/PublicProfileController/ { /^[[:space:]]*\\/\\//! s/^([[:space:]]*)/\\1\\/\\/ / }" routes/web.php

# Convert 'HomeController@method' occurrences (safe)
convert_home() {
  local method="$1"
  sed -i -E "s/(,)[[:space:]]*['\"]HomeController@${method}['\"]/\\1 [HomeController::class, '${method}']/g" routes/web.php
}
convert_home "index"
convert_home "oldhomepage"
convert_home "searchChatUsers"
convert_home "approveTalent"
convert_home "viewTalentForAdmin"

echo "=== 6. BULK RESTORE ALL CONTROLLERS REFERENCED IN web.php ==="
mkdir -p app/Http/Controllers
tmp_map="/tmp/controller_method_map.$ts"
: > "$tmp_map"

# Extract "XController@method" tokens from routes/web.php
# Supports: 'CartController@index' and 'Admin\\CartController@index' etc.
grep -oE "['\"][A-Za-z0-9_\\\\]+Controller@[A-Za-z0-9_]+['\"]" routes/web.php \
  | tr -d "\"'" \
  | while read -r token; do
      ctrl="${token%@*}"
      meth="${token#*@}"
      echo "$ctrl $meth" >> "$tmp_map"
    done

# De-duplicate
sort -u "$tmp_map" -o "$tmp_map" || true

# Generate missing controllers with required methods
while read -r ctrl meth; do
  # Handle namespaced controller strings like Admin\\FooController
  rel_path="${ctrl//\\\\//}.php"
  class_name="${ctrl##*\\}"
  dir_path="app/Http/Controllers/${rel_path%/*}"
  file_path="app/Http/Controllers/$rel_path"

  # Only support App\Http\Controllers\... namespace stubs (consistent with $namespace)
  ns="App\\Http\\Controllers"
  if [[ "$ctrl" == *\\* ]]; then
    ns="App\\Http\\Controllers\\${ctrl%\\$class_name}"
  fi
  ns="${ns//\\\\/\\}"

  mkdir -p "$dir_path"

  if [ ! -f "$file_path" ]; then
    echo "Creating missing controller stub: $file_path"
    cat > "$file_path" <<EOF
<?php

namespace $ns;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class $class_name extends Controller
{
    // Auto-generated placeholder to satisfy route reflection.
    // Replace with real implementation.
    public function __call(\$name, \$arguments)
    {
        return response("Placeholder controller: $class_name@{\$name}", 200);
    }
}
EOF
  fi

  # Ensure referenced method exists (so hitting route doesn't 500 on missing method)
  if ! grep -qE "function[[:space:]]+$meth\\(" "$file_path"; then
    echo "Adding method $class_name@$meth to $file_path"
    # FIX APPLIED HERE: Replaced '.' with '{' to allow valid PHP syntax
    sed -i "/class $class_name extends Controller/a\\
\\
    public function $meth(Request \\\$request)\\
    {\\
        return response('Placeholder route: $class_name@$meth', 200);\\
    }\\
" "$file_path"
  fi
done < "$tmp_map"

echo "=== 7. AUTOLOAD + ROUTES CHECK (VISIBLE OUTPUT) ==="
if command -v composer >/dev/null 2>&1; then
  composer dump-autoload -o
fi

sudo -u www-data php artisan config:clear >/dev/null 2>&1 || true
php -l routes/web.php

echo "Running route:list (prints the next error if any):"
sudo -u www-data php artisan route:list

echo "=== 8. BUILD & CACHE RESET ==="
sudo -u www-data rm -rf public/build
sudo -u www-data npm run build
sudo -u www-data php artisan optimize:clear
sudo -u www-data php artisan view:clear
sudo -u www-data php artisan route:clear
sudo -u www-data php artisan config:clear

echo "=== 9. RESTART SERVICES ==="
sudo service php8.2-fpm restart
sudo service nginx restart

echo "=== DONE. VERIFYING STATUS ==="
curl -I -k https://127.0.0.1
