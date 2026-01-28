<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AudioVideoController extends Controller
{
    public function __call($name, $arguments)
    {
        return response("Placeholder controller: AudioVideoController@{$name}", 200);
    }

    public function index(Request $request)
    {
        return response('Placeholder route: AudioVideoController@index', 200);
    }
}
