<?php

namespace App\Http\Controllers;

use App\Models\BlogContent;
use App\Models\Metatags;
use App\Models\TalentCatagory;
use App\Models\User; // Assuming a User model exists for auth
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Show the application homepage.
     *
     * This method fetches all necessary data for the initial page load,
     * including cached content and user-specific data.
     */
    public function index(Request $request): View
    {
        // Get the core data (blogs and categories) from our cached helper method.
        $homepageData = $this->getHomepageData();

        // Get data specific to this page load.
        $metaTags = Cache::remember('meta_tags_home', now()->addHour(), function () {
            return Metatags::where('page_title', 'Home')->first();
        });

        // Use session()->pull() to get the value and immediately remove it.
        $display_pop = $request->session()->pull('welcome_user');

        // Merge all data and pass it to the view.
        return view('home', array_merge($homepageData, [
            'metaTags' => $metaTags,
            'display_pop' => $display_pop,
        ]));
    }

    /**
     * Handle AJAX request to load additional homepage content dynamically.
     */
    public function homeMore()
    {
        // Reuse the same cached helper method to avoid duplicating code and database queries.
        $homepageData = $this->getHomepageData();

        // Render the 'home_more' partial view and return it as JSON.
        return response()->json([
            'html' => view('home_more', $homepageData)->render()
        ]);
    }

    /**
     * A private helper method to get common homepage data, with caching.
     * This avoids code duplication and dramatically improves performance.
     */
    private function getHomepageData(): array
    {
        // Cache the results for 15 minutes. On subsequent visits, the data
        // will be loaded from the cache instead of querying the database.
        return Cache::remember('homepage_data', now()->addMinutes(15), function () {
            $blogs = BlogContent::with('category') // Corrected relationship name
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

    /**
     * Fetches and searches chat users that the authenticated user is following.
     * This method is designed to be called via AJAX for a chat user list.
     */
    public function getChatUsers(Request $request)
    {
        // Ensure a user is authenticated before proceeding.
        if (!Auth::check()) {
            return response()->json(['state' => 0, 'messages' => 'Unauthenticated.'], 401);
        }

        $authUser = Auth::user();
        $searchTerm = $request->input('search', '');

        // --- OPTIMIZATION: Using Eloquent Relationships ---
        // This is much cleaner and more maintainable than the previous DB::table query.
        // It assumes a 'following' relationship is defined on your User model.
        $baseQuery = $authUser->following()
            ->with('role') // Eager load roles to prevent N+1 query issues.
            ->where('users.id', '!=', $authUser->id);

        if (!empty($searchTerm)) {
            $baseQuery->where('users.username', 'LIKE', "%{$searchTerm}%");
        }

        // Clone the query to get both favorite and regular users in one pass.
        $users = (clone $baseQuery)->wherePivot('is_fav', '!=', 1)->get();
        $fav_users = (clone $baseQuery)->wherePivot('is_fav', 1)->get();

        $viewName = $request->ajax() ? 'ajax-chat-users-list' : 'chat-users-list';

        $renderedView = view($viewName, compact('users', 'fav_users', 'searchTerm'))->render();

        return response()->json(['state' => 1, 'messages' => [$renderedView]]);
    }
}

