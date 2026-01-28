{{-- resources/views/layouts/legacy/public-min.blade.php (example name) --}}
{{-- 2026 hardened: Vite(app-v2) + Ziggy-safe + deduped schema/GA + no duplicate <body> + null-safe --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  {{-- Core --}}
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="site-url" content="{{ url('/') }}">

  <title>@yield('title', config('app.name', 'FutureStarr'))</title>
  <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

  {{-- Schema (DEDUPED + fixed @type; removed hardcoded domain) --}}
  <script type="application/ld+json">
    {!! json_encode([
      '@context' => 'https://schema.org',
      '@type' => 'WebSite',
      'url' => url('/'),
      'name' => 'Future Starr',
      'contactPoint' => [[
        '@type' => 'ContactPoint',
        'telephone' => '(888) 704-0504',
        'contactType' => 'customer service',
      ]],
    ], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}
  </script>

  {{-- Ziggy for Blade routes (keeps legacy pages working) --}}
  @routes

  {{-- Vite entry (REQUIRED; replaces <script src="js/app.js"> + css/app.css for this layout) --}}
  @vite(['resources/js/app-v2.js'])

  {{-- If these legacy styles are still needed on this specific layout, keep them.
       Otherwise migrate into app-v2.css and delete them gradually. --}}
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.4.2/css/all.css">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">

  <link rel="stylesheet" href="{{ asset('style.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/register.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">

  {{-- Google Analytics (keep ONE) --}}
  <script async src="https://www.googletagmanager.com/gtag/js?id=UA-39143753-1"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'UA-39143753-1');
  </script>

  {{-- Page head injection --}}
  @stack('head')
</head>

@php
  $segment = request()->segment(1);
  $bodyClass = $segment ?: 'home';
@endphp

<body class="{{ $bodyClass }}">
  @yield('content')

  {{-- Legacy scripts: best practice is move these into app-v2 modules and load via data-module.
       If you must keep them here, load in correct order and avoid duplicate bootstrap versions. --}}
  <script src="{{ asset('assets/js/jquery.min.js') }}"></script>

  {{-- IMPORTANT: you were mixing Bootstrap 3 CSS with Bootstrap 4 JS.
     Choose ONE. If the site is Bootstrap 3, use Bootstrap 3 JS:
     (If you truly need BS4, then upgrade CSS too.) --}}
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script>

  <script src="{{ asset('assets/js/wow.min.js') }}"></script>
  <script src="{{ asset('assets/js/bs.modal.pop.js') }}"></script>

  {{-- Popper is only required for Bootstrap 4 tooltips/popovers; safe to omit under Bootstrap 3.
     Keeping it doesn’t help under BS3 and can cause confusion. --}}
  {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js"></script> --}}

  {{-- Fix: guard missing elements; do not reference #interactive unless it exists --}}
  <script>
    document.onreadystatechange = function () {
      if (document.readyState === 'complete') {
        setTimeout(function () {
          const load = document.getElementById('load');
          if (load) load.style.visibility = 'hidden';
        }, 1000);
      }
    };
  </script>

  <script src="{{ asset('assets/js/custom.js') }}"></script>

  {{-- Page scripts injection --}}
  @stack('scripts')
</body>
</html>
