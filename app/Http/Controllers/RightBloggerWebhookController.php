<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
// Assuming you have this Job created, if not, you'll need to create it
// use App\Jobs\ProcessRightBloggerPost; 

class RightBloggerWebhookController extends Controller
{
    /**
     * Store the incoming webhook data from RightBlogger.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        // Json comes as { "title": "...", "content": "..." }
        
        // If you have a Job to process this, uncomment the line below:
        // dispatch(new \App\Jobs\ProcessRightBloggerPost($request->all()));

        // For now, we'll just log the request to confirm it works
        \Illuminate\Support\Facades\Log::info('RightBlogger Webhook Received:', $request->all());

        return response()->json(['status' => 'received']);
    }
}
