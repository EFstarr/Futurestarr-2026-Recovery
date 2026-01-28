{{-- resources/views/app.blade.php --}}
{{-- 2026 hardened: Vite(app-v2) + Ziggy + Inertia + zero-500 guards --}}

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title inertia>{{ config('app.name', 'FutureStarr') }}</title>

  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="site-url" content="{{ url('/') }}">

  {{-- Fonts (keep; safe) --}}
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">

  {{-- Ziggy: keep @routes for legacy Blade pages + route() calls.
       app-v2.js also sets safe window.route/window.Ziggy. --}}
  @routes

  {{-- Vite: stop including partials.vite; use app-v2 --}}
  @vite(['resources/js/app-v2.js'])

  {{-- Inertia head (page titles/meta) --}}
  @inertiaHead
</head>

<body class="font-sans antialiased">
  @inertia
</body>
</html>
