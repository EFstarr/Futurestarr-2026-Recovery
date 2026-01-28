<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SellerController extends Controller
{
    public function __call($name, $arguments)
    {
        return response("Placeholder controller: SellerController@{$name}", 200);
    }

    public function index(Request $request)
    {
        return response('Placeholder route: SellerController@index', 200);
    }

    public function imageUpload(Request $request)
    {
        return response()->json(['status' => 'ok']);
    }
}
