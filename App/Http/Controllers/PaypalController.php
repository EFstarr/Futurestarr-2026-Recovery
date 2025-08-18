<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class PaypalController extends Controller
{
    public function postPaymentWithpaypal(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\PaypalController@postPaymentWithpaypal'], 501);
    }
}
