<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class VerificationController extends Controller
{
    public function resend(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\Auth\VerificationController@resend'], 501);
    }
}
