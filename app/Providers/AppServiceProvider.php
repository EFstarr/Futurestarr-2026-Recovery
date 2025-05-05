<?php

namespace App\Providers;
use App\Models\SupportChatGuest;
use App\User;
use Illuminate\Support\Facades\View;
use App\Http\Controllers\Admin\SupportChatGuestController;
use Session;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use PlatformCommunity\Flysystem\BunnyCDN\BunnyCDNAdapter;
use PlatformCommunity\Flysystem\BunnyCDN\BunnyCDNClient;
use PlatformCommunity\Flysystem\BunnyCDN\BunnyCDNRegion;
use Inertia\Inertia;
use Illuminate\Support\Facades\Blade;
use Innologica\LaravelVite\Vite;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        require_once(app_path('Helpers/Customhelper.php'));
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Set the root view for Inertia
        Inertia::setRootView('app'); // This binds Inertia to resources/views/app.blade.php

        // Add version tracking for cache busting
        Inertia::version(fn () => md5_file(public_path('mix-manifest.json')));

        // Share common data with all Inertia components
        Inertia::share([
            'auth.user' => fn () => auth()->user(),
        ]);
        
        Blade::directive('vite', function ($expression) {
            return "<?php echo app(Vite::class)->useBuildDirectory('build')->withEntryPoints({$expression})->toHtml(); ?>";
        });

        Paginator::useBootstrap();
      
        view()->composer('*', function ($view)
        {
            $global_data = array();
            $support_user = User::find(env('SUPPORT_USER_ID'));
            if($support_user)
            {
                $global_data['support_profile_image'] = $support_user->profile_pic;
            }
            else 
            {
                $global_data['support_profile_image'] = NULL;
            }

            if(Session::has('chat_session_id') && Session::has('guest_user_id'))
            {
                $guest_totalSorted = SupportChatGuestController::frontIndexGuest();

                $global_data['chat_session_id'] = Session::get('chat_session_id');
                $global_data['guest_user_id'] = Session::get('guest_user_id');
                $global_data['guest_user_name'] = Session::get('guest_user_name');
            }
            else 
            {
                $guest_totalSorted = array();
            }
            $global_data['totalSorted'] = $guest_totalSorted;

            $view->with('global_data', $global_data);
        });

        URL::macro('canonical', function () 
        {
            return url()->current();
        });

    }
}
