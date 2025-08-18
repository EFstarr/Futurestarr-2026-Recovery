<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class SocialBuzzController extends Controller
{
    public function postSocialBuzz(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\Api\SocialBuzzController@postSocialBuzz'], 501);
    }
}
