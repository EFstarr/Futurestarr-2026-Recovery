@php
    /**
     * layouts/talent.blade.php (re-optimized)
     * Goals:
     * - Eliminate 500 risk from url()->canonical()
     * - Safer body class generation
     * - Cleaner OG/twitter defaults
     * - Avoid indexing duplicate/placeholder pages (optional hook)
     * - Reduce fragile config lookups
     */

    // Safe route/segment-derived body classes (sanitized)
    $seg1 = (string) (Request::segment(1) ?? 'home');
    $seg2 = (string) (Request::segment(2) ?? '');
    $bodyClass = preg_replace('/[^a-z0-9\-]/i', '', $seg1) ?: 'home';

    $secondClass = '';
    if ($bodyClass === 'talent-mall' && $seg2 !== '') $secondClass = ' product-data-page';
    if ($bodyClass === 'blog' && $seg2 !== '')       $secondClass = ' blog-detail-page';
    if ($bodyClass === 'star-search' && $seg2 !== '') $secondClass = ' star-search-detail-page';

    // Canonical URL (safe replacement for url()->canonical())
    // Use current URL without query params to avoid duplicate indexing via ?q=...
    $canonical = url()->current();

    // Meta defaults (do not assume $metaTags exists)
    $metaTitle = $metaTags['title'] ?? trim($__env->yieldContent('title', 'Future Starr'));
    $metaDesc  = $metaTags['description'] ?? 'Sell your Talent Free - Make Sales and Be your Own Boss!';
    $metaImage = $metaTags['og_image'] ?? asset('assets/images/futurestarrlogo.jpg');
    $metaUrl   = url()->current();

    // Optional: allow child pages to override robots via @section('robots', 'noindex, nofollow')
    $robots = trim($__env->yieldContent('robots', 'index, follow'));

    // Pusher config: avoid hard failure if constants config is missing
    $pusherKey     = config('constants.pusher.app_key') ?? config('broadcasting.connections.pusher.key');
    $pusherCluster = config('constants.pusher.cluster') ?? config('broadcasting.connections.pusher.options.cluster');
@endphp
<!DOCTYPE html>
<html itemscope lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="robots" content="{{ $robots }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="site-url" content="{{ url('/') }}">

    {{-- SEO and Schema are yielded to child pages for better control --}}
    <title>{{ $metaTitle }}</title>
    @stack('meta_tags')
    @stack('schema_org')

    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="canonical" href="{{ $canonical }}">

    {{-- Site Verification Meta Tags --}}
    <meta name="google-site-verification" content="oyw7CbWFqAYVXogBH2hIOFvTZD58CIU3xqatT70VVe0">
    <meta name="seobility" content="525cf60fddc61098d6209176d70a48ce">

    {{-- Social Media Meta Tags (Open Graph & Twitter) --}}
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:image" content="{{ $metaImage }}">
    <meta property="og:description" content="{{ $metaDesc }}">
    <meta property="og:url" content="{{ $metaUrl }}">
    <meta property="og:site_name" content="FutureStarr">
    <meta property="og:locale" content="en_US">
    <meta property="og:type" content="website">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ $metaUrl }}">
    <meta name="twitter:site" content="@FutureStarrcom">
    <meta name="twitter:creator" content="@FutureStarrcom">

    {{-- Font Pre-loading for Performance --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;700&family=Overpass:wght@100..900&display=swap" rel="stylesheet">

    {{-- Core CSS --}}
    <link href="{{ url('assets/css/et-line-icons.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/video_call.css') }}" rel="stylesheet">
    <link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <link href="{{ asset('assets/prod/css/main.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/custom-styles.css') }}" rel="stylesheet">

    {{-- Page-specific styles --}}
    @stack('styles')

    {{-- RSS Feeds --}}
    <link rel="alternate" type="application/rss+xml" title="Future Starr Feed" href="{{ url('/feed') }}">
    <link rel="alternate" type="application/rss+xml" title="Future Starr Comments Feed" href="{{ url('/comments-feed') }}">

    {{-- Head Scripts --}}
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-5874817565023470" crossorigin="anonymous"></script>
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-39143753-1"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){ dataLayer.push(arguments); }
      gtag('js', new Date());
      gtag('config', 'UA-39143753-1');

      (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
      new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
      j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
      'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
      })(window,document,'script','dataLayer','GTM-KM8SJS');
    </script>

    @yield('head_script')
</head>

<body class="{{ trim($bodyClass . $secondClass) }} @auth is_logged_in @endauth">

    <noscript>
        <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KM8SJS" height="0" width="0" style="display:none;visibility:hidden"></iframe>
    </noscript>

    {{-- App Data for JavaScript --}}
    <div>
        @auth
            <input type="hidden" id="current_user" value="{{ (int) Auth::id() }}">
        @endauth
        @if(!empty($pusherKey))
            <input type="hidden" id="pusher_app_key" value="{{ $pusherKey }}">
        @endif
        @if(!empty($pusherCluster))
            <input type="hidden" id="pusher_cluster" value="{{ $pusherCluster }}">
        @endif
    </div>

    @include('layouts.talent.header')

    <main>
        @yield('content')
    </main>

    @include('layouts.talent.footer')

    {{-- Core JS --}}
    <script src="https://code.jquery.com/jquery-3.4.1.min.js" integrity="sha256-CSXorXvZcTkaix6Yvo6HppcZGetbYMGWSFlBw8HfCJo=" crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>

    <script src="{{ asset('assets/js/toastr.min.js') }}"></script>
    <script src="{{ asset('js/lightslider.js') }}"></script>
    <script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}"></script>
    <script src="https://js.stripe.com/v2/"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
    <script src="{{ asset('assets/js/wow.min.js') }}"></script>
    <script src="{{ asset('assets/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('assets/lightbox.js') }}"></script>
    <script src="{{ asset('assets/prod/js/main.min.js') }}"></script>
    <script src="{{ asset('assets/js/more_scripts.js') }}"></script>

    {{-- Page-specific footer scripts --}}
    @yield('javascript')
    @yield('front_page_script')
    @stack('scripts')
</body>
</html>

