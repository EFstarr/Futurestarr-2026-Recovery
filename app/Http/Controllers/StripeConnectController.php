<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StripeConnectController extends Controller
{
    public function __call($name, $arguments)
    {
        return response("Placeholder controller: StripeConnectController@{$name}", 200);
    }

    public function ConnectStripeAccount(Request $request)
    {
        return response('Placeholder route: StripeConnectController@ConnectStripeAccount', 200);
    }

    public function LinkStripeAccount(Request $request)
    {
        return response('Placeholder route: StripeConnectController@LinkStripeAccount', 200);
    }

    public function stripeAccountAuth(Request $request)
    {
        return response('Placeholder route: StripeConnectController@stripeAccountAuth', 200);
    }

    public function stripeAccountDetail(Request $request)
    {
        return response('Placeholder route: StripeConnectController@stripeAccountDetail', 200);
    }

    public function stripeAccountReturn(Request $request)
    {
        return response('Placeholder route: StripeConnectController@stripeAccountReturn', 200);
    }

}
