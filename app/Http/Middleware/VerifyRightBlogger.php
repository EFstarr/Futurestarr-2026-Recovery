<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VerifyRightBloggerSignature
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $secret = config('services.rightblogger.secret');
        $signature = $request->header('X-RB-Signature');

        // Defensive: ensure signature and secret exist
        if (empty($signature) || empty($secret) || ! hash_equals($signature, hash_hmac('sha256', $request->getContent(), $secret))) {
            return response('Invalid signature', 401);
        }

        return $next($request);
    }
}
