{{-- resources/views/layouts/talent/app.blade.php --}}
{{-- 2026 hardened: Vite(app-v2) + Ziggy safe + module boot hooks + SEO cleanup + no 500s --}}

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">

  {{-- Core --}}
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="site-url" content="{{ url('/') }}">

  @php
    $routeName = Route::currentRouteName();

    $isSocialBuzzDetail = Request::is('social-buzz/*');
    $isTalentMallDetail = Request::is('talent-mall/*');
    $isContactUs = Request::is('contact-us');

    $canonical = url()->current();

    // Social Buzz category meta maps (kept; unchanged content)
    $social_title = [
      1 => 'How to Promote book | Future Starr- Social Buzz',
      2 => 'Future Starr - Social Buzz | Entertainment Promotion',
      4 => 'Global Music Promotion | Future Starr',
      5 => 'Global Photography Promotion | Future Starr',
      6 => 'Comedy for sale - Online | Future Starr',
      7 => 'Premier Models- Available | Future Starr',
      8 => 'Fitness Your Way | Future Starr - Social Buzz',
      9 => 'National Geographic Hot Zone - Promotion | Future Starr',
      10 => 'Science Revolution- Social Update | Future Starr',
      11 => 'Future Starr- Social Buzz | Food open',
      12 => 'Promote and Sell - Nutrition | Future Starr',
      13 => 'Future Starr | Self-employed - Mathematics jobs',
      14 => 'Future Starr- Global cosmetics brands | Social Buzz',
      15 => 'American Fashion Designer - Social News | Future Starr',
      16 => 'Promote Your Tattoos ideas - Future Starr | Social Buzz',
    ];

    $social_desc = [
      1 => "Book Authors: Unleash the full potential of drawing an audience of buyers who is ready to purchase on Future Starr's social buzz page.",
      2 => "Are you in search of new entertainers asking them to entertain me? Future Starr's unique social buzz outlet help to connect with passionate entertainers.",
      4 => "Global Music Promotion: To underground artist trying to get their music out. Future Starr social buzz page has a community of music riders ready.",
      5 => "Future Starr has a place for photographers from across the globe who has a database full of professional photography for sale globally.",
      6 => "Comedy for sale: Locate the best undiscovered comedy videos here on Future Starr. Use our social buzz to begin promoting and selling your comedy talent.",
      7 => "Casting call for premier model entrepreneurs: Chocolate models, Asian models, hot bikini models, Japanese models, etc. Utilize Social Buzz to network.",
      8 => "Fitness Gurus: Do Fitness your way. Establish a new realm of riders ready to ride with you and support your fitness achievements by joining Future Starr.",
      9 => "Future Starr social buzz is the new hot zone for the national geographic society to promote and sell their knowledge and expertise. Start up a discussion about your national geographic photo of the day.",
      10 => "Science includes fair ideas for local schools and colleges. Future Starr social buzz page provides an outlet for science geniuses.",
      11 => "Future Starr has an online community of buyers that's ready to support and purchase your food expertise. Start socializing on Future Starr today!",
      12 => "Future Starr Social buzz page gives nutritionists a way to discuss and sell on topics on nutrition. Nutrition should be a habit in our daily lives.",
      13 => "Mathematic jobs are the past, present, and future.The Social Buzz platform allows math teachers to become entrepreneurs by selling their math online.",
      14 => "Global cosmetic interns and professionals: Create a new fan base stream through Future Starr social buzz page to promote or sell to cosmetics consumers.",
      15 => "The next American fashion designer star may not get discovered on Facebook, Instagram, or YouTube. The next star will appear right on Future Starr.",
      16 => "Tattoos and Tattoo's ideas are a true representation of a person's artistic side. Why not see if you can sell your tattoo ideas to our community?",
    ];

    $social_keyword = [
      1 => "how to promote book, promote myself published book, how to promote book on social media, promote book, sell books comparison site, site book, sell books online, advertise a book poster,",
      2 => "entertainment promotion, entertainment marketing, are you not entertained, entertain me, entertain persuade inform, entertain an idea,",
      4 => "now that's what I call music, rate your music, new music releases, music promotion, music riders,",
      5 => "photography for sale, photography promotion, photography promotion ideas, props for photography for sale, photography ideas, best camera for professional photography,",
      6 => "salesman comedy, comedy for sale, comedy zone, comedy videos, comedy catch, comedy open mic, comedy jokes, comedy unleashed,",
      7 => "price is right models, chocolate models, asian models, Japanese models, blackmale models, micro bikini models, underwear models, hot bikini models, plus size lingerie models,",
      8 => "fitness trainers near me, types of fitness trainers, fitness singles, fitness pal, fitness motivation, fitness your way, fitness evolution, fitness goals,",
      9 => "national geographic photographer,national geographic society, national geographic your shot, national geographic hot zone, national geographic photo of the day,",
      10 => "science revolution, science fair ideas, science experiments for kids, science jokes, science words, science variables, science fiction books,",
      11 => "food high in protein, food high in potassium, food in spanish, food open, food high in magnesium, food network shows, food recipes, food and wine,",
      12 => "mushroom nutrition, black beans nutrition, brussel sprouts nutrition, salmon nutrition, green bean nutrition, shrimp nutrition, pinto beans nutrition, oat milk nutrition,",
      13 => "mathematics vision project, mathematic range, mathematics clipart, mathematic quizzes, mathematics properties, mathematics jobs,",
      14 => "cosmetic brands, cosmetics market, it cosmetics, mented cosmetics, mac cosmetics, profussion cosmetics, fashion fair cosmetics, jaclyn hill cosmetics, give me glow cosmetics,",
      15 => "college fashion designer, fashion designer course, fashion designer software, italian fashion designer, new york fashion designer, american fashion designer, fashion designer portfolios,",
      16 => "Tattoos, Tattoos ideas, Tattoos roses, Tattoos for women, Tattoos for men, Tattoos sleeves, Tattoos on high,",
    ];

    // Defaults
    $pageTitle = trim(($metaTags['title'] ?? '') ? ($metaTags['title'] . ' | Future Starr') : (trim($__env->yieldContent('title')) ?: 'Future Starr'));
    $metaTitle = $metaTags['title'] ?? '';
    $metaDesc  = $metaTags['description'] ?? '';
    $metaKeys  = $metaTags['keywords'] ?? '';

    // Route-based overrides (kept)
    if ($routeName === 'register') {
      $metaTitle = "Sign Up: Earn Income | Buy or Sell Talent From Home";
      $metaDesc  = "Sign up today! Earn income from your home. Receive high commission pay deposited into your Stripe's merchant account from selling your Talent.";
      $metaKeys  = "Register, sign up, earn income, how to make money on the side, make money collecting, hobbies that make money, commission pay,";
      $pageTitle = $metaTitle . " | Future Starr";
    } elseif ($routeName === 'about-us') {
      $metaTitle = "The Road to Success | Future Starr";
      $metaDesc  = "To be successful: The road to success does not happen overnight! You must be passionate and ready to make sacrifices to achieve what you want.";
      $metaKeys  = "road to success, secret of my success, standard for success, about us, about Future Starr, critical factor success, key success factors, connections to success,";
      $pageTitle = $metaTitle . " | Future Starr";
    } elseif ($routeName === 'term-conditions') {
      $metaTitle = "Terms and Conditions | Future Starr";
      $metaDesc  = "At Future Starr, we collect and manage user data according to the following policy, with the goal of incorporating our company values: transparency, accessibility, sanity, usability.";
      $metaKeys  = "Terms and conditions, terms and conditions at Future Starr, terms and conditions on website, terms and conditions definition, terms and conditions may apply,";
      $pageTitle = $metaTitle . " | Future Starr";
    } elseif ($routeName === 'refund-policy') {
      $metaTitle = "Refund Policy | Future Starr";
      $metaDesc  = "Welcome to Future Starr's refund policy section. Our mission at FutureStarr is to ensure you are completely satisfied. Read more about our refund policy.";
      $metaKeys  = "refund policy of Future Starr, refund policy at Future Starr, refund policy, customer service, satisfaction, quality service,";
      $pageTitle = $metaTitle . " | Future Starr";
    } elseif ($routeName === 'privacy-policy') {
      $metaTitle = "Privacy Policy | Future Starr";
      $metaDesc  = "Here at Future Starr, your privacy is among our top priorities. This policy explains how Future Starr collects, uses, stores, and discloses your information when you use our Website and services.";
      $metaKeys  = "privacy policy, privacy policy at Future Starr, Future Starr privacy policy, privacy policy update,";
      $pageTitle = $metaTitle . " | Future Starr";
    } elseif ($routeName === 'talent.index') {
      $metaTitle = "Future Starr | Talent Mall | Star Shopping";
      $metaDesc  = "Future Starr online Talent Mall was discovered! Browse and purchase some of the hottest undiscovered talents across the globe.";
      $metaKeys  = "largest malls in us, star shopping, purchase, underground rapper, undiscovered talent,";
      $pageTitle = $metaTitle . " | Future Starr";
    }

    // Social Buzz detail category override
    if ($isSocialBuzzDetail && isset($categorySelect) && isset($social_title[$categorySelect])) {
      $pageTitle = $social_title[$categorySelect];
      $metaTitle = $social_title[$categorySelect];
      $metaDesc  = $social_desc[$categorySelect] ?? $metaDesc;
      $metaKeys  = $social_keyword[$categorySelect] ?? $metaKeys;
    }

    // Blog detail override (fixed mapping)
    if ($routeName === 'blog.detailed' && isset($tag_array)) {
      $metaTitle = $tag_array['meta_tags'] ?? $metaTitle;
      $metaDesc  = $tag_array['meta_description'] ?? $metaDesc;
      $metaKeys  = $tag_array['meta_keywords'] ?? $metaKeys;
      $pageTitle = trim($metaTitle) ? ($metaTitle . ' | Future Starr') : $pageTitle;
    }

    // OG/Twitter fallbacks
    $ogImage = $metaTags['og_image'] ?? url(asset('assets/images/futurestarrlogo.jpg'));
    $ogVideo = $metaTags['og_video'] ?? null;

    // Robots: avoid contradictory tags
    $robots = 'index, follow';
    // If needed:
    // if ($isSocialBuzzDetail || $isTalentMallDetail || $isContactUs) $robots = 'noindex, follow';

    // Body classes (kept)
    $segment  = Request::segment(1);
    $segment2 = Request::segment(2);

    if ($segment === 'talent-mall' && !empty($segment2)) $secondclass = ' product_data_page';
    elseif ($segment === 'blog' && !empty($segment2)) $secondclass = ' blog-detail-page';
    elseif ($segment === 'star-search' && !empty($segment2)) $secondclass = ' star-search-detail-page';
    else $secondclass = '';

    $bodyClass = !empty($segment) ? $segment : 'home';

    // Flash meta for Vite module flash-toastr (no inline PHP script needed)
    $flashType = null; $flashMsg = null;
    if (session()->has('success')) { $flashType='success'; $flashMsg=session('success'); }
    elseif (session()->has('error')) { $flashType='error'; $flashMsg=session('error'); }
    elseif (session()->has('warning')) { $flashType='warning'; $flashMsg=session('warning'); }
    elseif (session()->has('info')) { $flashType='info'; $flashMsg=session('info'); }

    $flashPayload = ($flashType && $flashMsg)
      ? json_encode(['type'=>$flashType,'msg'=>$flashMsg], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE)
      : null;
  @endphp

  <meta name="robots" content="{{ $robots }}">
  <title>{{ $pageTitle }}</title>
  <link rel="canonical" href="{{ $canonical }}">

  {{-- Meta --}}
  @if(!empty($metaTitle)) <meta name="title" content="{{ $metaTitle }}"> @endif
  @if(!empty($metaDesc))  <meta name="description" content="{{ $metaDesc }}"> @endif
  @if(!empty($metaKeys))  <meta name="keywords" content="{{ $metaKeys }}"> @endif

  {{-- Verification --}}
  <meta name="google-site-verification" content="oyw7CbWFqAYVXogBH2hIOFvTZD58CIU3xqatT70VVe0">
  <meta name="seobility" content="525cf60fddc61098d6209176d70a48ce">

  {{-- Open Graph --}}
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="FutureStarr">
  <meta property="og:locale" content="en_US">
  <meta property="og:url" content="{{ $canonical }}">
  <meta property="og:title" content="{{ $metaTitle ?: 'Future Starr | Self Promotion | Entertainment Careers' }}">
  <meta property="og:description" content="{{ $metaDesc ?: 'Future Starr promotes promising talent from around the world.' }}">
  <meta property="og:image" content="{{ $ogImage }}">
  @if($ogVideo)
    <meta property="og:video" content="{{ $ogVideo }}">
    <meta property="og:video:url" content="{{ $ogVideo }}">
  @endif
  <meta property="al:ios:url" content="{{ $canonical }}">

  {{-- Twitter --}}
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:url" content="{{ $canonical }}">
  <meta name="twitter:site" content="@FutureStarrcom">
  <meta name="twitter:creator" content="@FutureStarrcom">
  <meta name="twitter:title" content="{{ $metaTitle ?: 'Future Starr | Self Promotion | Entertainment Careers' }}">
  <meta name="twitter:description" content="{{ $metaDesc ?: 'Future Starr promotes promising talent from around the world.' }}">
  <meta name="twitter:image" content="{{ $ogImage }}">
  @if($ogVideo)
    <meta name="twitter:player" content="{{ $ogVideo }}">
  @endif

  {{-- App / Icons --}}
  <meta name="apple-mobile-web-app-title" content="Future Starr">
  <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
  <link rel="apple-touch-icon" sizes="120x120" href="{{ asset('favicon.ico') }}">
  <link rel="apple-touch-startup-image" media="(device-width: 320px)" href="{{ asset('favicon.ico') }}">

  {{-- Basic Schema --}}
  <script type="application/ld+json">
    {!! json_encode([
      "@context" => "https://schema.org",
      "@type" => "WebSite",
      "url" => url('/'),
      "name" => "Future Starr"
    ], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}
  </script>

  {{-- Fonts / legacy vendor styles (keep while migrating) --}}
  <link rel="stylesheet" href="{{ url('assets/css/et-line-icons.css') }}">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Overpass:100,100i,200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i&display=swap" rel="stylesheet">

  {{-- Legacy compiled CSS still used by many pages (keep) --}}
  <link rel="stylesheet" href="{{ url('assets/prod/css/main.min.css') }}">

  {{-- VITE CSS/JS (app-v2) --}}
  @vite(['resources/js/app-v2.js'])

  {{-- Flash meta for app-v2/modules/flash-toastr --}}
  @if($flashPayload)
    <meta name="flash" content='{{ $flashPayload }}'>
    <div data-module="flash-toastr" style="display:none"></div>
  @endif

  {{-- Analytics (deduped) --}}
  <script defer src="https://www.googletagmanager.com/gtag/js?id=UA-39143753-1"></script>
  <script defer>
    window.dataLayer = window.dataLayer || [];
    function gtag(){ dataLayer.push(arguments); }
    gtag('js', new Date());
    gtag('config', 'UA-39143753-1');

    (function(w,d,s,l,i){
      w[l]=w[l]||[]; w[l].push({'gtm.start': new Date().getTime(), event:'gtm.js'});
      var f=d.getElementsByTagName(s)[0], j=d.createElement(s), dl=l!='dataLayer'?'&l='+l:'';
      j.async=true; j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;
      f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-KM8SJS');
  </script>

  {{-- Page-level head injection --}}
  @yield('front_page_head')

  {{-- Hidden globals (avoid null access for guests) --}}
  <input type="hidden" id="current_user" value="{{ Auth::check() ? Auth::id() : '' }}">
  <input type="hidden" id="pusher_app_key" value="{{ config('constants.pusher.app_key') }}">
  <input type="hidden" id="pusher_cluster" value="{{ config('constants.pusher.cluster') }}">

  {{-- Inline CSS that should be migrated into app-v2.css (left intact to avoid regressions) --}}
  <style>
    .unread-msg{background:#69d569db;padding:3px;border-radius:50%;color:#000}
    .if324s4{display:none;visibility:hidden}
    .detail-blog-secss p{text-align:justify}
    @media(max-width:768px){
      a.navbar-brand{right:0}
      .main-slider .owl-dots{bottom:2px}
      .main-slider .owl-dots .owl-dot{width:15px;height:15px}
      .aside-title:after{top:99%}
      .hpfs01{margin-top:1px!important}
    }
    .start_receiver_div #sender-video-call-div #sender-video-call-subdiv{
      font-size:80px!important;text-align:center!important;background-color:#fff!important;height:250px!important;
    }
  </style>
</head>

<body class="{{ $bodyClass }}{{ $secondclass }} {{ Auth::check() ? 'is_logged_in' : '' }}">
  <noscript>
    <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KM8SJS" height="0" width="0" class="if324s4"></iframe>
  </noscript>

  @include('layouts.talent.header')

  @yield('content')

  @include('layouts.talent.footer')

  {{-- Module hooks for pages that need them (examples; add only where used) --}}
  {{-- <div data-module="chat"></div> --}}
  {{-- <div data-module="buyer-login-check"></div> --}}
  {{-- <div data-module="social-buzz-profile"></div> --}}

  {{-- Legacy preloader: convert to module later; keep safe + minimal --}}
  <script>
    if (window.jQuery) {
      jQuery(function(){
        setTimeout(function(){ jQuery('.preloader').remove(); }, 1000);
      });
    }
  </script>

  {{-- Allow legacy pages to push scripts without breaking the layout --}}
  @stack('scripts')
  @yield('script')
</body>
</html>
