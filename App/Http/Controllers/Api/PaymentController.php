<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class PaymentController extends Controller
{
    public function storePaypal(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\Api\PaymentController@storePaypal'], 501);
    }
}
