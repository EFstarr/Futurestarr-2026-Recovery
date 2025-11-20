<?php

namespace App\Http\Controllers;

use App\Models\BlogContent;
use App\Models\TalentCatagory;
use App\Models\Metatags;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia; // Import Inertia
use Inertia\Response;

class HomeController extends Controller
{
    /**
     * Show the application homepage (New Design).
     */
    public function index(Request $request): Response
    {
        // We use the same data fetching logic, but return an Inertia response
        $homepageData = $this->getHomepageData();

        $metaTags = Metatags::where('page_title', 'Home')->first();
        $display_pop = $request->session()->pull('welcome_user');
        
        // Get the authenticated user for the Vue frontend
        $user = $request->user(); 

        // Inertia::render looks for the file in resources/js/Pages/Home.vue
        return Inertia::render('Home', array_merge($homepageData, [
            'metaTags' => $metaTags,
            'display_pop' => $display_pop,
            'users' => $user, // Pass user data to Vue
        ]));
    }

    /**
     * Helper for "Load More" (API)
     */
    public function homeMore()
    {
        $homepageData = $this->getHomepageData();
        return response()->json([
            'html' => view('home_more', $homepageData)->render()
        ]);
    }

    /**
     * Data fetching helper with Cache
     */
    private function getHomepageData(): array
    {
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

            return [
                'blogs' => $blogs,
                'catagories' => $categories,
            ];
        });
    }
}