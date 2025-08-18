<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class FloatChatController extends Controller
{
    public function addSuperStar(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\Api\FloatChatController@addSuperStar'], 501);
    }
}
