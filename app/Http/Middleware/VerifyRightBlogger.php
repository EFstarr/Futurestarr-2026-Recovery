public function handle($request, Closure $next)
{
    $secret = config('services.rightblogger.secret');
    $signature = $request->header('X-RB-Signature');
    if (! hash_equals($signature, hash_hmac('sha256', $request->getContent(), $secret))) {
        return response('Invalid signature', 401);
    }
    return $next($request);
}
