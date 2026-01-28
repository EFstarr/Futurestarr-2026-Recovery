<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class TShirtProductController extends Controller
{
    public function tShirtAddToCart(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\Api\TShirtProductController@tShirtAddToCart'], 501);
    }
}
