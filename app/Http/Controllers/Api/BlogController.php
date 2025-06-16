<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BlogController extends Controller
{
    public function index()
    {
        return view('blog.index');  // Ensure the view exists
    }

    public function store(Request $request)
    {
        return response()->json(['subscribed' => true]);
    }

    public function singleDetailedRq($category, $blogId)
    {
        return view('blog.single', compact('category', 'blogId')); // placeholder
    }

    public function addBlogLinks(Request $request)
    {
        return response()->json(['link' => $request->input('link')]);
    }

    public function blogPostpage()
    {
        return view('blog.post'); // placeholder
    }

    public function blogPostpageCreate(Request $request)
    {
        return response()->json(['created' => true]);
    }
}
