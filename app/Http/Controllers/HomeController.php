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
        // Cache data for 10 minutes to reduce DB load
        return Cache::remember('homepage_data', now()->addMinutes(10), function () {
            
            // 1. Fetch Latest Blogs
            // Ensure 'blog_status' is the correct column name in your DB (sometimes it is just 'status')
            $blogs = BlogContent::where('blog_status', 1)
                ->orderBy('date', 'desc')
                ->limit(3)
                ->get();
            
            // 2. Fetch Categories (excluding specific IDs if needed)
            $categories = TalentCatagory::whereNotIn('id', [17, 18])
                ->inRandomOrder()
                ->limit(8)
                ->get();

            return [
                'blogs' => $blogs,
                'catagories' => $categories, // Kept 'catagories' spelling for compatibility with Vue
            ];
        });
    }
}
