<?php

namespace App\Providers;

use App\Models\Settings; // Make sure your Settings model exists at this path
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(): void
    {
        // Use a View Composer to share the $site_config variable with both the
        // header and footer layouts every time they are rendered.
        View::composer(
            ['layouts.talent.header', 'layouts.talent.footer'], 
            function ($view) {
                
                // Cache the site settings for 60 minutes. This is a major performance
                // optimization that prevents a database query on every single page load.
                $site_config = Cache::remember('site_config', now()->addMinutes(60), function () {
                    // Fetches the first row from the 'settings' table.
                    return Settings::first(); 
                });
                
                // Share the variable with the view.
                $view->with('site_config', $site_config);
            }
        );
    }
}