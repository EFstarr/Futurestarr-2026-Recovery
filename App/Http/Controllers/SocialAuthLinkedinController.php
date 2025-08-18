<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class SocialAuthLinkedinController extends Controller
{
    public function redirectToLinkedin(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\SocialAuthLinkedinController@redirectToLinkedin'], 501);
    }
}
