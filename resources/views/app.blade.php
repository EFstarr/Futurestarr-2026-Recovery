{{-- resources/views/app.blade.php (Inertia root) --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Basic SEO (layout-level) --}}
    <title inertia>{{ config('app.name', 'FutureStarr') }}</title>
    <meta name="application-name" content="{{ config('app.name', 'FutureStarr') }}">
    <meta name="theme-color" content="#151829">

    {{-- Preconnect fonts (keep; safe) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;700&family=Overpass:wght@100..900&display=swap"
        rel="stylesheet"
    >

    {{-- Global config (keep tiny; no inline logic) --}}
    <script nonce="{{ csp_nonce() ?? '' }}">
        window.SiteConfig = {
            url: @json(url('/')),
            csrf: @json(csrf_token()),
        };
    </script>

    {{-- Ziggy routes must be present for app-v2 --}}
    @routes

    {{-- 2026 rule: Vite loads app-v2 ONLY. Do NOT include per-page component entry here. --}}
    @vite([
        'resources/css/app-v2.css',
        'resources/js/app-v2.js'
    ])

    {{-- Inertia-managed head tags (per-page SEO via Inertia) --}}
    @inertiaHead
</head>

<body class="font-sans antialiased">
    @inertia
</body>
</html>
