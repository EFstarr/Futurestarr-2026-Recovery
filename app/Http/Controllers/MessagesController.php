<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MessagesController extends Controller
{
    public function __call($name, $arguments)
    {
        return response("Placeholder controller: MessagesController@{$name}", 200);
    }

    public function index(Request $request)
    {
        return response("Placeholder route: MessagesController@index", 200);
    }
}
