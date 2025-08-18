<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class BillingAccountController extends Controller
{
    public function update(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\BillingAccountController@update'], 501);
    }
}
