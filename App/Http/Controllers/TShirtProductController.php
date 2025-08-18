<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class TShirtProductController extends Controller
{
    public function changeShipping(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\TShirtProductController@changeShipping'], 501);
    }
}
