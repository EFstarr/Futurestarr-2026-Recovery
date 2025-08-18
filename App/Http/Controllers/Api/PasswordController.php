<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class PasswordController extends Controller
{
    public function validateURL(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\Api\PasswordController@validateURL'], 501);
    }
}
