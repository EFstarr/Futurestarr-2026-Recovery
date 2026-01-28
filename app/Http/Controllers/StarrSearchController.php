<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class StarrSearchController extends Controller
{
    /**
     * Show the Starr Search Inertia page (controller-based, no closure).
     *
     * This replaces the closure route so the route list can be cached
     * and Ziggy/route serialization will not fail.
     */
    public function index()
    {
        return Inertia::render('StarrSearch');
    }
}
