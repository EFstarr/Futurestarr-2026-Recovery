<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    ($page = $page ?? null)

    <title inertia>{{ config('app.name', 'FutureStarr') }}</title>

    {{-- Phase-1 stabilization: classic Blade routes (e.g. /blog) do NOT provide $page (Inertia does). --}}
    @php($page = $page ?? null)

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;700&family=Overpass:wght@100..900&display=swap" rel="stylesheet">

    {{-- Ziggy routes --}}
    @routes

    {{-- Core compiled assets (keep aligned with public/build/manifest.json) --}}
    @vite(['resources/css/app-v2.css', 'resources/js/app-v2.js'])

    {{-- Inertia <head> (only when Inertia is rendering) --}}
    @isset($page)
        @inertiaHead
    @endisset

    {{-- Optional extra head tags for classic Blade pages --}}
    @stack('head')
</head>

<body class="font-sans antialiased">
    {{-- Inertia root (SPA routes render here) --}}
    @isset($page)
        @inertia
    @endisset

    {{-- Classic Blade pages render here --}}
    @yield('content')

    {{-- Optional extra scripts for classic Blade pages --}}
    @stack('scripts')
</body>
</html>
