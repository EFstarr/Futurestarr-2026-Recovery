<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class ForgotPasswordController extends Controller
{
    public function sendResetLinkEmail(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\Auth\ForgotPasswordController@sendResetLinkEmail'], 501);
    }
}
