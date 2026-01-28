<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class RegisterController extends Controller
{
    public function showRegistrationForm(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\Auth\RegisterController@showRegistrationForm'], 501);
    }
}
