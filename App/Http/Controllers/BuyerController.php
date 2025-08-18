<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class BuyerController extends Controller
{
    public function videoCallingCancle(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\BuyerController@videoCallingCancle'], 501);
    }
}
