<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class ResetPasswordController extends Controller
{
    public function reset(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\Auth\ResetPasswordController@reset'], 501);
    }
}
