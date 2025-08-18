<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class SocialAuthTwitterController extends Controller
{
    public function callback(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\SocialAuthTwitterController@callback'], 501);
    }
}
