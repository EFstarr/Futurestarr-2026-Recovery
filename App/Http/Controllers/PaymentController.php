<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class PaymentController extends Controller
{
    public function stripeCallbackStatus(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\PaymentController@stripeCallbackStatus'], 501);
    }
}
