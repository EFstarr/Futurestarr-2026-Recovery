<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PaymentController extends Controller

    public function stripeCallbackStatus(Request $request)
    {
        return response('Placeholder route: PaymentController@stripeCallbackStatus', 200);
    }

{
    public function __call($name, $arguments)
    {
        return response("Placeholder controller: PaymentController@{$name}", 200);
    }
}
