<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function stripeCallbackStatus(Request $request): JsonResponse
    {
        return response()->json(['ok' => true]);
    }
}

