<?php

namespace App\Http\Controllers;

use App\Models\BlogContent;
use App\Models\TalentCatagory;
use App\Models\Metatags;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Show the application homepage.
     * This method fetches all necessary data and passes it to the view.
     */
    public function index(Request $request): View
    {
        // Get the core data (blogs and categories) from our new private helper method.
        $homepageData = $this->getHomepageData();

        // Get data specific to this page load.
        $metaTags = Metatags::where('page_title', 'Home')->first();
        $display_pop = $request->session()->pull('welcome_user');

        // Merge all data and pass it to the view.
        return view('home', array_merge($homepageData, [
            'metaTags' => $metaTags,
            'display_pop' => $display_pop,
        ]));
    }

    /**
     * Handle AJAX request to load more homepage content.
     */
    public function homeMore()
    {
        // Get the core data from the same helper method to avoid duplicating code.
        $homepageData = $this->getHomepageData();

        // Render the 'home_more' partial view with the data and return as JSON.
        return response()->json([
            'html' => view('home_more', $homepageData)->render()
        ]);
    }

    /**
     * A private helper method to get homepage data, with caching.
     * This avoids code duplication and dramatically improves performance.
     */
    private function getHomepageData(): array
    {
        // Cache the results for 10 minutes. On subsequent visits, the data
        // will be loaded from the cache instead of querying the database.
        return Cache::remember('homepage_data', now()->addMinutes(10), function () {
            
            $blogs = BlogContent::with('category')
                ->where('blog_status', 1)
                ->latest('date')
                ->limit(3)
                ->get();
            
            $categories = TalentCatagory::whereNotIn('id', [17, 18])
                ->inRandomOrder()
                ->limit(8)
                ->get();

            // The view expects 'catagories', so we match that variable name.
            return [
                'blogs' => $blogs,
                'catagories' => $categories,
            ];
        });
    }
}