<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RSSFeedController extends Controller
{
    public function index(Request $request)
    {
        return response('RSS placeholder', 200);
    }
}
