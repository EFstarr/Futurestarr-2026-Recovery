<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class StripeController extends Controller
{
    public function payithStripe(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\StripeController@payithStripe'], 501);
    }
}
