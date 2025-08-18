<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class BlogController extends Controller
{
    public function blogPostpage(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\BlogController@blogPostpage'], 501);
    }
}
