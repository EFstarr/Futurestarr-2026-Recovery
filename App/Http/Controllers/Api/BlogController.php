<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class BlogController extends Controller
{
    public function blogCategory(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\Api\BlogController@blogCategory'], 501);
    }
}
