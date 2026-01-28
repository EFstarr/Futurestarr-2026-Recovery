<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title inertia>{{ config('app.name', 'FutureStarr') }}</title>

        <!-- FAVICON UPDATES -->
        <link rel="icon" type="image/png" sizes="32x32" href="/assets/images/futurestarr-logo.png">
        <link rel="icon" type="image/png" sizes="16x16" href="/assets/images/futurestarr-logo.png">
        <link rel="apple-touch-icon" sizes="180x180" href="/assets/images/futurestarr-logo.png">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @routes
        {{-- 
            CRITICAL FIX: 
            1. Added 'resources/css/app-v2.css' because your manifest lists it as a separate entry point.
            2. Kept 'resources/js/app-v2.js' to match your build output.
        --}}
        @vite(['resources/css/app-v2.css', 'resources/js/app-v2.js', "resources/js/Pages/{$page['component']}.vue"])
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>
</html>
