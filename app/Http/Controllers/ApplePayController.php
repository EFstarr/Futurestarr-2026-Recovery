<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ApplePayController extends Controller
{
    public function verify()
    {
        return response(config('services.apple_pay.domain_verification_key', 'verification-key'))
                ->header('Content-Type', 'text/plain');
    }
}
