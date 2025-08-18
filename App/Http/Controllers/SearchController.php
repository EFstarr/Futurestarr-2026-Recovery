<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class SearchController extends Controller
{
    public function indexnew(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\SearchController@indexnew'], 501);
    }
}
