<?php

namespace App\Http\Controllers;

use App\Models\BlogContent;
use App\Models\Metatags;
use App\Models\TalentCatagory;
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
     * leveraging caching for improved performance.
     */
    public function index(Request $request): View
    {
        // --- OPTIMIZATION: Caching homepage data for 15 minutes ---
        $blogs = Cache::remember('home_blogs', now()->addMinutes(15), function () {
            return BlogContent::with('getBlogCatagories')
                ->where('blog_status', 1)
                ->latest()
                ->limit(3)
                ->get();
        });

        $metaTags = Cache::remember('home_meta_tags', now()->addHour(), function () {
            return Metatags::where('page_title', 'Home')->first();
        });

        $catagories = Cache::remember('home_categories', now()->addHour(), function () {
            return TalentCatagory::whereNotIn('id', [17, 18])->inRandomOrder()->limit(8)->get();
        });

        // Use session()->pull() to get the value and immediately remove it.
        $display_pop = $request->session()->pull('welcome_user');

        return view('home', compact('blogs', 'metaTags', 'catagories', 'display_pop'));
    }

    /**
     * Fetches and searches chat users that the authenticated user is following.
     * This method is designed to be called via AJAX and replaces the old `users()`
     * and `searchChatUsers()` methods with a single, efficient implementation.
     */
    public function getChatUsers(Request $request)
    {
        // Ensure a user is authenticated before proceeding.
        if (!Auth::check()) {
            return response()->json(['state' => 0, 'messages' => 'Unauthenticated.'], 401);
        }

        $authUser = Auth::user();
        $searchTerm = $request->input('search', '');

        // --- OPTIMIZATION: Using Eloquent Relationships for a cleaner query ---
        // This assumes a 'following' relationship is defined on your User model.
        $baseQuery = $authUser->following()
            ->with('roles') // Eager load roles to prevent N+1 query issues.
            ->where('users.id', '!=', $authUser->id);

        if (!empty($searchTerm)) {
            $baseQuery->where('users.username', 'LIKE', "%{$searchTerm}%");
        }

        // Clone the query to get both favorite and regular users efficiently.
        $users = (clone $baseQuery)->wherePivot('is_fav', '!=', 1)->get();
        $fav_users = (clone $baseQuery)->wherePivot('is_fav', 1)->get();

        $viewName = $request->ajax() ? 'ajax-chat-users-list' : 'chat-users-list';

        $renderedView = view($viewName, compact('users', 'fav_users', 'searchTerm'))->render();

        return response()->json(['state' => 1, 'messages' => [$renderedView]]);
    }
}

