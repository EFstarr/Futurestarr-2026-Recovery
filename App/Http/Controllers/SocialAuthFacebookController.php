<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class SocialAuthFacebookController extends Controller
{
    public function redirectToFacebook(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\SocialAuthFacebookController@redirectToFacebook'], 501);
    }
}
