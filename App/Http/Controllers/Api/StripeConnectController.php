<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class StripeConnectController extends Controller
{
    public function ConnectStripeAccount(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\Api\StripeConnectController@ConnectStripeAccount'], 501);
    }
}
