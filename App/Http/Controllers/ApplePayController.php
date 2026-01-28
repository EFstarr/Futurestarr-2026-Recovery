<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class ApplePayController extends Controller
{
    public function verify(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\ApplePayController@verify'], 501);
    }
}
