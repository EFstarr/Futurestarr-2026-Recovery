<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's global HTTP middleware stack.
     *
     * These middleware are run during every request to your application.
     */
    protected $middleware = [
        // --- Proxy / Headers -------------------------------------------------
        \App\Http\Middleware\TrustProxies::class,
        \App\Http\Middleware\TrustHosts::class, // Whitelists allowed host names

        // --- CORS -----------------------------------------------------------
        \Fruitcake\Cors\HandleCors::class,

        // --- Maintenance / Size / Input Hygiene ----------------------------
        \App\Http\Middleware\PreventRequestsDuringMaintenance::class,
        \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
        \App\Http\Middleware\TrimStrings::class,
        \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,

        // --- Security Headers (CSP) ----------------------------------------
        // Kept disabled in dev; can be enabled in production via an environment flag.
        // \App\Http\Middleware\AddCspHeader::class,

        // --- Page-Speed Optimizations (disabled by default) ----------------
        // Enable in production with env variable LARAVEL_PAGESPEED=true
        // \RenatoMarinho\LaravelPageSpeed\Middleware\InlineCss::class,
        // \RenatoMarinho\LaravelPageSpeed\Middleware\ElideAttributes::class,
        // \RenatoMarinho\LaravelPageSpeed\Middleware\InsertDNSPrefetch::class,
        // \RenatoMarinho\LaravelPageSpeed\Middleware\RemoveComments::class,
        // \RenatoMarinho\LaravelPageSpeed\Middleware\CollapseWhitespace::class,
    ];

    /**
     * The application's route middleware groups.
     */
    protected $middlewareGroups = [
        'web' => [
            // --- Session / Cookies ---------------------------------------------
            \App\Http\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            // \Illuminate\Session\Middleware\AuthenticateSession::class, // Optional session authentication

            // --- Errors & CSRF --------------------------------------------------
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\VerifyCsrfToken::class,

            // --- Route-Model Binding -------------------------------------------
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],

        'api' => [
            \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
            // Automatically adjust based on config/api.php rate-limit
            'throttle:api',
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],
    ];

    /**
     * The application's route middleware.
     *
     * These middleware may be assigned to groups or used individually.
     */
    protected $routeMiddleware = [
        // --- Core Authentication & Authorization ---------------------------
        'auth'             => \App\Http\Middleware\Authenticate::class,
        'auth.basic'       => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'cache.headers'    => \Illuminate\Http\Middleware\SetCacheHeaders::class,
        'can'              => \Illuminate\Auth\Middleware\Authorize::class,
        'guest'            => \App\Http\Middleware\RedirectIfAuthenticated::class,
        'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
        'signed'           => \Illuminate\Routing\Middleware\ValidateSignature::class,
        'throttle'         => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'verified'         => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,

        // --- Custom Application Roles --------------------------------------
        'admin'  => \App\Http\Middleware\AdminMiddleware::class,
        'buyer'  => \App\Http\Middleware\BuyerMiddleware::class,
        'seller' => \App\Http\Middleware\SellerMiddleware::class,

        // --- Mobile / API Tokens -------------------------------------------
        'api-access' => \App\Http\Middleware\Mobile\JwtAuthToken::class,
        'jwt'        => \App\Http\Middleware\Mobile\JwtMiddleware::class,
        'xss'        => \App\Http\Middleware\Mobile\XSS::class,

        // --- Miscellaneous Custom Middleware -------------------------------
        'activity'  => \App\Http\Middleware\LastUserActivity::class,
        'signature' => \App\Http\Middleware\VerifyRightBlogger::class,
    ];

    /**
     * The priority-sorted list of middleware.
     *
     * This forces non-global middleware to always be in the given order.
     * This is useful for ensuring session is started before authentication.
     */
    protected $middlewarePriority = [
        \Illuminate\Session\Middleware\StartSession::class,
        \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        \App\Http\Middleware\Authenticate::class,
        \Illuminate\Session\Middleware\AuthenticateSession::class,
        \Illuminate\Routing\Middleware\SubstituteBindings::class,
        \Illuminate\Auth\Middleware\Authorize::class,
    ];
}
