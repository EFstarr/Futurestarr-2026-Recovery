<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class RSSFeedController extends Controller
{
    public function comments(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\RSSFeedController@comments'], 501);
    }
}
