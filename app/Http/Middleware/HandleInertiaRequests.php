<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;
use Tightenco\Ziggy\Ziggy;
use Illuminate\Support\Facades\Cache;
use App\Models\Settings;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     * We created 'resources/views/app.blade.php' for this purpose.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return array_merge(parent::share($request), [
            // 1. Ziggy Routes (Essential for route() in Vue)
            'ziggy' => function () use ($request) {
                return array_merge((new Ziggy)->toArray(), [
                    'location' => $request->url(),
                ]);
            },

            // 2. Site Configuration (Cached for Performance)
            // This feeds data to your SiteFooter.vue and SiteHeader.vue
            'site_config' => Cache::remember('site_config', now()->addMinutes(60), function () {
                return Settings::first();
            }),

            // 3. Authenticated User Data
            // We send specific fields to avoid exposing sensitive data like password
            'auth' => [
                'user' => $request->user() ? $request->user()->only(
                    'id', 
                    'username', 
                    'first_name', 
                    'last_name', 
                    'email', 
                    'role_id', 
                    'profile_pic', 
                    'public_profile'
                ) : null,
            ],

            // 4. Flash Messages (For Notifications/Toastr)
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
                'warning' => fn () => $request->session()->get('warning'),
                'info' => fn () => $request->session()->get('info'),
            ],

            // 5. CSRF Token (Needed for manual submissions like Logout)
            'csrf_token' => csrf_token(),
        ]);
    }
}
