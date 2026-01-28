<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class BillingAccountController extends Controller
{
    public function addCard(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\Api\BillingAccountController@addCard'], 501);
    }
}
