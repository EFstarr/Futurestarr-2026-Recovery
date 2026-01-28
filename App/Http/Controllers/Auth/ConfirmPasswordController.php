<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class ConfirmPasswordController extends Controller
{
    public function showConfirmForm(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\Auth\ConfirmPasswordController@showConfirmForm'], 501);
    }
}
