<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class UserController extends Controller
{
    public function handleAppleCallback(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\Api\UserController@handleAppleCallback'], 501);
    }
}
