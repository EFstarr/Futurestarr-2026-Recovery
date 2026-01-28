<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FloatChatController extends Controller
{
    public function __call($name, $arguments)
    {
        return response("Placeholder controller: FloatChatController@{$name}", 200);
    }

    public function addSuperStar(Request $request)
    {
        return response('Placeholder route: FloatChatController@addSuperStar', 200);
    }

    public function deleteMessage(Request $request)
    {
        return response('Placeholder route: FloatChatController@deleteMessage', 200);
    }

    public function getLoadLatestMessages(Request $request)
    {
        return response('Placeholder route: FloatChatController@getLoadLatestMessages', 200);
    }

    public function getOldMessages(Request $request)
    {
        return response('Placeholder route: FloatChatController@getOldMessages', 200);
    }

    public function postSendMessage(Request $request)
    {
        return response('Placeholder route: FloatChatController@postSendMessage', 200);
    }

    public function users(Request $request)
    {
        return response('Placeholder route: FloatChatController@users', 200);
    }

}
