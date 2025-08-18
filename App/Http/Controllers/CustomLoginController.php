<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class CustomLoginController extends Controller
{
    public function loginUser(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\CustomLoginController@loginUser'], 501);
    }
}
