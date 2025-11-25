<?php

namespace App\Http\Controllers;

use App\Models\BlogContent;
use App\Models\TalentCatagory;
use App\Models\Metatags;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\JsonResponse;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    /**
     * Show the application homepage (New Design).
     */
    public function index(Request $request): Response
    {
        // Fetch data (cached for performance)
        $homepageData = $this->getHomepageData();

        // Fetch page-specific meta tags
        $metaTags = Metatags::where('page_title', 'Home')->first();
        
        // Handle the "Welcome" popup session logic
        $display_pop = $request->session()->pull('welcome_user');

        // Render the Vue component
        return Inertia::render('Home', array_merge($homepageData, [
            'metaTags' => $metaTags,
            'display_pop' => $display_pop,
        ]));
    }

    /**
     * Helper for "Load More" (API)
     */
    public function homeMore(): JsonResponse
    {
        $homepageData = $this->getHomepageData();
        
        return response()->json([
            'html' => view('home_more', $homepageData)->render()
        ]);
    }

    /**
     * Data fetching helper with Cache.
     */
    private function getHomepageData(): array
    {
        return Cache::remember('homepage_data', now()->addMinutes(10), function () {
            // FIX: Removed 'with("category")' to bypass the relationship error on the live server.
            $blogs = BlogContent::where('blog_status', 1)
                ->latest('date')
                ->limit(3)
                ->get();
            
            $categories = TalentCatagory::whereNotIn('id', [17, 18])
                ->inRandomOrder()
                ->limit(8)
                ->get();

            return [
                'blogs' => $blogs,
                'catagories' => $categories, // Kept 'catagories' spelling for compatibility
            ];
        });
    }
}