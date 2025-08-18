<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class ChatMessageController extends Controller
{
    public function sendAutoMessage(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\Api\ChatMessageController@sendAutoMessage'], 501);
    }
}
