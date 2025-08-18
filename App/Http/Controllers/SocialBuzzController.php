<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class SocialBuzzController extends Controller
{
    public function addCommercialAdviews(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\SocialBuzzController@addCommercialAdviews'], 501);
    }
}
