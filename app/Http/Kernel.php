<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's global HTTP middleware stack.
     * These middleware run during every request.
     *
     * @var array
     */
    protected $middleware = [
        \App\Http\Middleware\TrustProxies::class,
        \Fruitcake\Cors\HandleCors::class,
        \App\Http\Middleware\PreventRequestsDuringMaintenance::class,
        \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
        \App\Http\Middleware\TrimStrings::class,
        \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
        // \App\Http\Middleware\AddCspHeader::class, // Disabled due to conflicts
        // LaravelPageSpeed Middleware (currently disabled)
        // \RenatoMarinho\LaravelPageSpeed\Middleware\InlineCss::class,
        // \RenatoMarinho\LaravelPageSpeed\Middleware\ElideAttributes::class,
        // \RenatoMarinho\LaravelPageSpeed\Middleware\InsertDNSPrefetch::class,
        // \RenatoMarinho\LaravelPageSpeed\Middleware\RemoveComments::class,
        // \RenatoMarinho\LaravelPageSpeed\Middleware\CollapseWhitespace::class,
    ];

    /**
     * The application's route middleware groups.
     *
     * @var array
     */
    protected $middlewareGroups = [
        'web' => [
            \App\Http\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            // \Illuminate\Session\Middleware\AuthenticateSession::class, // Optional session authentication
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            \App\Http\Middleware\LastUserActivity::class,
            \App\Http\Middleware\HandleInertiaRequests::class,
        ],

        'api' => [
            // 'throttle:api', // Uncomment to enable API rate limiting
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],
    ];

    /**
     * The application's route middleware.
     * These middleware can be assigned individually or to groups.
     *
     * @var array
     */
    protected $routeMiddleware = [
        'auth' => \App\Http\Middleware\Authenticate::class,
        'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
        'can' => \Illuminate\Auth\Middleware\Authorize::class,
        'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
        'signed' => \Illuminate\Routing\Middleware\ValidateSignature::class,
        'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,

        // Custom middleware
        'buyer' => \App\Http\Middleware\BuyerMiddleware::class,
        'seller' => \App\Http\Middleware\SellerMiddleware::class,
        'admin' => \App\Http\Middleware\AdminMiddleware::class,
        'jwt' => \App\Http\Middleware\Mobile\JwtMiddleware::class,
        'XSS' => \App\Http\Middleware\Mobile\XSS::class,
        'api-access' => \App\Http\Middleware\Mobile\JwtAuthToken::class,
        'activity' => \App\Http\Middleware\LastUserActivity::class,
        'signature' => \App\Http\Middleware\VerifyRightBlogger::class,

    ];
}