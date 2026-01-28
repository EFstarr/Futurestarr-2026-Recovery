{{-- resources/views/layouts/talent/app.blade.php (or your current layout file) --}}
{{-- 2026 hardened: Vite(app-v2) + Ziggy + legacy-safe globals + SEO + no duplicate GA --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">

  {{-- Responsive --}}
  <meta name="viewport" content="width=device-width, initial-scale=1">

  {{-- CSRF + base URL --}}
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="site-url" content="{{ url('/') }}">

  {{-- Title (safe) --}}
  <title>
    @if(!empty($custom['title'] ?? null))
      {{ $custom['title'] }}
    @else
      @yield('title', config('app.name', 'FutureStarr'))
    @endif
  </title>

  {{-- Meta (safe fallbacks; prevents undefined index notices) --}}
  @php
    $metaTitle = $metaTags['title'] ?? '';
    $metaDesc  = $metaTags['description'] ?? '';
    $metaKeys  = $metaTags['keywords'] ?? '';
  @endphp
  @if($metaTitle) <meta name="title" content="{{ $metaTitle }}"> @endif
  @if($metaDesc)  <meta name="description" content="{{ $metaDesc }}"> @endif
  @if($metaKeys)  <meta name="keywords" content="{{ $metaKeys }}"> @endif

  {{-- Canonical (prevents hardcoded domain issues) --}}
  <link rel="canonical" href="{{ url()->current() }}">

  {{-- Schema (deduped; correct @type) --}}
  <script type="application/ld+json">
    {!! json_encode([
      '@context' => 'https://schema.org',
      '@type' => 'WebSite',
      'url' => url('/'),
      'name' => 'Future Starr',
      'contactPoint' => [[
        '@type' => 'ContactPoint',
        'telephone' => '(800) 667-4919',
        'contactType' => 'customer service',
      ]],
    ], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}
  </script>

  {{-- Ziggy routes for Blade pages + app-v2 safe globals --}}
  @routes

  {{-- Icons --}}
  <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

  {{-- Legacy CSS: keep if still used by non-Vite pages --}}
  {{-- (Do NOT use <link defer ...>; defer is not valid for link tags) --}}
  <link rel="stylesheet" href="{{ url('assets/css/et-line-icons.css') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&display=swap">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;700&display=swap">

  {{-- If main.min.css still powers the public UI, keep it.
       Otherwise migrate styles into resources/css/app-v2.css and remove this later. --}}
  <link rel="stylesheet" href="{{ url('assets/prod/css/main.min.css') }}">

  {{-- Vite entry (REQUIRED) --}}
  @vite(['resources/js/app-v2.js'])

  {{-- Optional page-level head injection --}}
  @yield('front_page_head')

  {{-- Small inline CSS: keep minimal; move to app-v2.css when convenient --}}
  <style>
    .detail-blog-secss p{ text-align:justify; }
    @media(max-width:768px){
      a.navbar-brand{ right:0; }
      .main-slider .owl-dots{ bottom:2px; }
      .main-slider .owl-dots .owl-dot{ width:15px; height:15px; }
      .aside-title:after{ top:99%; }
      .hpfs01{ margin-top:1px!important; }
    }
    .start_receiver_div #sender-video-call-div #sender-video-call-subdiv{
      font-size:80px!important;
      text-align:center!important;
      background-color:#fff!important;
      height:250px!important;
    }
  </style>

  {{-- Google Analytics: keep ONE implementation (deduped) --}}
  <script async src="https://www.googletagmanager.com/gtag/js?id=UA-39143753-1"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){ dataLayer.push(arguments); }
    gtag('js', new Date());
    gtag('config', 'UA-39143753-1');
  </script>

  {{-- Legacy globals used by old JS (safe for guests) --}}
  <script>
    window.base_url = @json(url('/'));
  </script>

  <input type="hidden" id="current_user" value="{{ auth()->check() ? auth()->id() : '' }}">
  <input type="hidden" id="pusher_app_key" value="{{ config('constants.pusher.app_key') }}">
  <input type="hidden" id="pusher_cluster" value="{{ config('constants.pusher.cluster') }}">
</head>

@php
  $segment = Request::segment(1);
  $bodyClass = $segment ?: 'home';
@endphp

<body class="{{ $bodyClass }} {{ auth()->check() ? 'is_logged_in' : '' }}">
  {{-- Preloader (kept; safer + avoids protocol-relative //) --}}
  <script>
    (function () {
      const preload = document.createElement('div');
      preload.className = 'preloader';
      preload.innerHTML =
        '<p class="hello">' +
          '<img src="{{ asset('assets/images/gif-img/img-5.gif') }}" alt="Preloader Image" class="img-fluid">' +
        '</p>' +
        '<div id="preloader"><div id="loader"></div></div>';
      document.body.appendChild(preload);

      window.addEventListener('load', function () {
        preload.className += ' fade';
        setTimeout(function () { preload.style.display = 'none'; }, 1500);
      });
    })();
  </script>

  @include('layouts.talent.header')

  @yield('content')

  @include('layouts.talent.footer')

  {{-- Remove broken "interactive/load" IDs unless they exist on the page --}}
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

  {{-- Scroll-to-top (keep if used; ideally move into a module later) --}}
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      if (!window.jQuery) return;

      jQuery('.scroll-top-arrow').fadeOut();
      jQuery(window).on('scroll', function () {
        if (jQuery(this).scrollTop() > 100) jQuery('.scroll-top-arrow').fadeIn();
        else jQuery('.scroll-top-arrow').fadeOut();
      });
      jQuery(document).on('click', '.scroll-top-arrow', function () {
        jQuery('html, body').animate({ scrollTop: 0 }, 'slow');
        return false;
      });
    });
  </script>

  {{-- Prefer @stack for module-driven JS, keep yield for legacy pages --}}
  @stack('scripts')
  @yield('javascript')
</body>
</html>
