<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class LoginController extends Controller
{
    public function showLoginForm(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\Auth\LoginController@showLoginForm'], 501);
    }
}
