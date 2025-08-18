<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class CartController extends Controller
{
    public function deleteCartItem(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\CartController@deleteCartItem'], 501);
    }
}
