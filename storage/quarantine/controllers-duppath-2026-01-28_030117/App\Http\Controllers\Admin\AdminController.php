<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller

    public function index(Request $request)
    {
        return response('Placeholder route: AdminController@index', 200);
    }

{
    public function __call($name, $arguments)
    {
        return response("Placeholder controller: AdminController@{$name}", 200);
    }
}
