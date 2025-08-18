<?php

namespace App\Providers;

use App\User;
use App\Http\Controllers\Admin\SupportChatGuestController;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $helper = app_path('Helpers/Customhelper.php');
        if (is_file($helper)) {
            require_once $helper;
        }
    }

    public function boot(): void
    {
        // Use Bootstrap pagination views
        Paginator::useBootstrap();

        // Share a small set of global view data
        View::composer('*', function ($view) {
            $global = [];

            if ($support = User::find(config('app.support_user_id', env('SUPPORT_USER_ID')))) {
                $global['support_profile_image'] = $support->profile_pic;
            } else {
                $global['support_profile_image'] = null;
            }

            if (session()->has('chat_session_id') && session()->has('guest_user_id')) {
                $guest_totalSorted = SupportChatGuestController::frontIndexGuest();
                $global['chat_session_id'] = session('chat_session_id');
                $global['guest_user_id'] = session('guest_user_id');
                $global['guest_user_name'] = session('guest_user_name');
            } else {
                $guest_totalSorted = [];
            }

            $global['totalSorted'] = $guest_totalSorted;
            $view->with('global_data', $global);
        });

        // Canonical URL helper
        URL::macro('canonical', fn () => url()->current());

        // Register the AdSense component (class first, then view fallback)
        if (class_exists(\App\View\Components\AdSenseAd::class)) {
            Blade::component(\App\View\Components\AdSenseAd::class, 'ad-sense-ad');
        } elseif (view()->exists('components.ad-sense-ad')) {
            Blade::component('components.ad-sense-ad', 'ad-sense-ad');
        }
    }
}
