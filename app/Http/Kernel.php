<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's global HTTP middleware stack.
     * These middleware run during **every** request to your application.
     */
    protected $middleware = [
        // --- Proxy / headers -------------------------------------------------
        \App\Http\Middleware\TrustProxies::class,
        \App\Http\Middleware\TrustHosts::class, // <— NEW : whitelist host names

        // --- CORS -----------------------------------------------------------
        \Fruitcake\Cors\HandleCors::class,

        // --- Maintenance / size / input hygiene ----------------------------
        \App\Http\Middleware\PreventRequestsDuringMaintenance::class,
        \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
        \App\Http\Middleware\TrimStrings::class,
        \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,

        // --- Security headers (CSP / HSTS)  --------------------------------
        // Keep disabled in dev; enable in production via env flag
        // \App\Http\Middleware\AddCspHeader::class,

        // --- Page‑Speed (disabled by default) ------------------------------
        // Enable in prod with env LARAVEL_PAGESPEED=true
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
            // Session / cookies ---------------------------------------------
            \App\Http\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            // \Illuminate\Session\Middleware\AuthenticateSession::class,

            // Errors & CSRF --------------------------------------------------
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\VerifyCsrfToken::class,

            // Route‑model binding & inertia ---------------------------------
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            \App\Http\Middleware\LastUserActivity::class,
            \App\Http\Middleware\HandleInertiaRequests::class,
        ],

        'api' => [
            // Automatically adjust based on config/api.php rate‑limit
            'throttle:api',
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        ],
    ];

    /**
     * The application's individually addressable route middleware.
     */
    protected $routeMiddleware = [
        // Core --------------------------------------------------------------
        'auth'             => \App\Http\Middleware\Authenticate::class,
        'auth.basic'       => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'cache.headers'    => \Illuminate\Http\Middleware\SetCacheHeaders::class,
        'can'              => \Illuminate\Auth\Middleware\Authorize::class,
        'guest'            => \App\Http\Middleware\RedirectIfAuthenticated::class,
        'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
        'signed'           => \Illuminate\Routing\Middleware\ValidateSignature::class,
        'throttle'         => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'verified'         => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,

        // —— Custom roles ---------------------------------------------------
        'buyer'     => \App\Http\Middleware\BuyerMiddleware::class,
        'seller'    => \App\Http\Middleware\SellerMiddleware::class,
        'admin'     => \App\Http\Middleware\AdminMiddleware::class,

        // —— Mobile / API tokens -------------------------------------------
        'jwt'        => \App\Http\Middleware\Mobile\JwtMiddleware::class,
        'XSS'        => \App\Http\Middleware\Mobile\XSS::class,
        'api-access' => \App\Http\Middleware\Mobile\JwtAuthToken::class,

        // —— Misc -----------------------------------------------------------
        'activity'  => \App\Http\Middleware\LastUserActivity::class,
        'signature' => \App\Http\Middleware\VerifyRightBlogger::class,
    ];

    /**
     * The priority-sorted list of middleware. Requests hit global ➜ groups ➜ here
     * to guarantee correct order for non‑priority ones.
     */
    protected $middlewarePriority = [
        // StartSession *must* run before ShareErrors / auth etc.
        \Illuminate\Session\Middleware\StartSession::class,
        \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        \App\Http\Middleware\Authenticate::class,
        \App\Http\Middleware\LastUserActivity::class,
    ];
}
