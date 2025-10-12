<?php

namespace App\Http\Controllers;

use App\Models\BlogContent;
use App\Models\TalentCatagory;
use App\Models\Metatags;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Show the application homepage.
     * This single method now handles displaying the main page for all users.
     *
     * @return View
     */
    public function index(Request $request): View
    {
        // Eager load relationships for performance. Renamed to match conventions.
        $blogs = BlogContent::with('category')
            ->where('blog_status', 1)
            ->latest('date')
            ->limit(3)
            ->get();

        $metaTags = Metatags::where('page_title', 'Home')->first();
        
        $categories = TalentCatagory::whereNotIn('id', [17, 18])
            ->inRandomOrder()
            ->limit(8)
            ->get();

        // Use session()->pull() to get and delete the session variable in one step.
        $display_pop = $request->session()->pull('welcome_user');

        return view('home', compact('blogs', 'metaTags', 'categories', 'display_pop'));
    }

    /**
     * Handle AJAX request to load more homepage content.
     * (This method is kept as it serves a distinct purpose for "load more" functionality)
     */
    public function homeMore()
    {
        $blogs = BlogContent::with('category')
            ->where('blog_status', 1)
            ->latest('date')
            ->limit(3)
            ->get();
            
        $categories = TalentCatagory::whereNotIn('id', [17, 18])
            ->inRandomOrder()
            ->limit(8)
            ->get();

        // Directly return a JSON response with the rendered HTML.
        return response()->json([
            'html' => view('home_more', compact('blogs', 'categories'))->render()
        ]);
    }
}