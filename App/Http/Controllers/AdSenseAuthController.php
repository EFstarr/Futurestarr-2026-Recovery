<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class AdSenseAuthController extends Controller
{
    public function redirect(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\AdSenseAuthController@redirect'], 501);
    }
}
