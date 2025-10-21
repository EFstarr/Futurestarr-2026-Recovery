@php
    // Determine the base body class from the first URL segment, defaulting to 'home'.
    $bodyClass = Request::segment(1) ?? 'home';
    $segment2 = Request::segment(2);
    $secondclass = '';

    // Add more specific body classes for detailed sub-pages.
    if ($bodyClass == 'talent-mall' && $segment2) {
        $secondclass = ' product-data-page';
    } elseif ($bodyClass == 'blog' && $segment2) {
        $secondclass = ' blog-detail-page';
    } elseif ($bodyClass == 'star-search' && $segment2) {
        $secondclass = ' star-search-detail-page';
    }
@endphp
<!DOCTYPE html>
<html itemscope lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <base href="{{ url('/') }}" />
    <meta name="robots" content="index, follow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="site-url" content="{{ url('/') }}">

    {{-- SEO and Schema are yielded to child pages for better control --}}
    <title>@yield('title', 'Future Starr')</title>
    @stack('meta_tags')
    @stack('schema_org')

    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="canonical" href="{{ url()->canonical() }}">

    {{-- Site Verification Meta Tags --}}
    <meta name="google-site-verification" content="oyw7CbWFqAYVXogBH2hIOFvTZD58CIU3xqatT70VVe0">
    <meta name="seobility" content="525cf60fddc61098d6209176d70a48ce">

    {{-- Social Media Meta Tags (Open Graph & Twitter) --}}
    <meta property="og:title" content="{{ $metaTags['title'] ?? 'Future Starr' }}">
    <meta property="og:image" content="{{ $metaTags['og_image'] ?? asset('assets/images/futurestarrlogo.jpg') }}">
    <meta property="og:description" content="{{ $metaTags['description'] ?? 'Sell your Talent Free - Make Sales and Be your Own Boss!' }}">
    <meta property="og:url" content="{{ Request::url() }}">
    <meta property="og:site_name" content="FutureStarr">
    <meta property="og:locale" content="en_US">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ Request::url() }}">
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
    <link href="{{ asset('css/custom-styles.css') }}" rel="stylesheet"> {{-- Consolidated custom styles --}}

    {{-- Page-specific styles can be pushed from child views --}}
    @stack('styles')

    {{-- RSS Feeds --}}
    <link rel="alternate" type="application/rss+xml" title="Future Starr Feed" href="{{ url('/feed') }}">
    <link rel="alternate" type="application/rss+xml" title="Future Starr Comments Feed" href="{{ url('/comments-feed') }}">

    {{-- Head Scripts (Analytics are loaded asynchronously) --}}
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

<body class="{{ $bodyClass }}{{ $secondclass }} @auth is_logged_in @endauth">

    <noscript>
        <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KM8SJS" height="0" width="0" style="display:none;visibility:hidden"></iframe>
    </noscript>

    {{-- App Data for JavaScript --}}
    <div>
        @auth
            <input type="hidden" id="current_user" value="{{ Auth::id() }}">
        @endauth
        <input type="hidden" id="pusher_app_key" value="{{ config('constants.pusher.app_key') }}">
        <input type="hidden" id="pusher_cluster" value="{{ config('constants.pusher.cluster') }}">
    </div>

    @include('layouts.talent.header')

    <main>
        @yield('content')
    </main>

    @include('layouts.talent.footer')

    {{-- Core JS (Loaded deferred for faster page load) --}}
    <script src="https://code.jquery.com/jquery-3.4.1.min.js" integrity="sha256-CSXorXvZcTkaix6Yvo6HppcZGetbYMGWSFlBw8HfCJo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" xintegrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" xintegrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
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
