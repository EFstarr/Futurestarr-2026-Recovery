<head>
<!-- ✅ Google AdSense -->
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-5874817565023470" crossorigin="anonymous"></script>
<!-- ✅ Google Analytics 4 -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-NSS26JXZ6P"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-NSS26JXZ6P');
</script>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Google verification -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Google verification -->
    <meta name="google-site-verification" content="oyw7CbWFqAYVXogBH2hIOFvTZD58CIU3xqatT70VVe0" />
    <meta name="seobility" content="525cf60fddc61098d6209176d70a48ce">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Open Graph -->
    <meta property="og:title" content="FutureStarr">
    <meta property="og:image" content="{{ asset('images/futurelogo.png') }}">
    <meta property="og:description" content="Discover, promote, and monetize your talent.">
    <meta property="og:url" content="{{ Request::url() }}">
    <meta property="og:site_name" content="FutureStarr">
    <meta property="og:locale" content="en_US">
    <meta property="og:type" content="website">

    <!-- Title -->
    <title>{{ config('app.name', 'FutureStarr') }}</title>

    <!-- Styles -->
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css?family=Nunito&display=swap" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    <!-- Canonical -->
    <?php
        $m_url = url()->current();
        $m_url2 = str_replace("https://futurestarr.com","https://www.futurestarr.com",$m_url);
    ?>
    <link rel="canonical" href="{{ $m_url2 }}" />

    <!-- ✅ Google Consent Mode + GA4 -->
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('consent', 'default', {
            'ad_storage': 'denied',
            'analytics_storage': 'granted'
        });
    </script>
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-NSS26JXZ6P"></script>
    <script>
        gtag('js', new Date());
        gtag('config', 'G-NSS26JXZ6P');
    </script>

    <!-- ✅ Internet Explorer Blocker -->
    <script>
        (function () {
            var ua = window.navigator.userAgent;
            if (ua.indexOf('MSIE ') > -1 || ua.indexOf('Trident/') > -1) {
                document.write(`
                    <div style="background:#f87171;color:white;padding:12px;font-family:sans-serif;font-size:16px;text-align:center;">
                        🚫 FutureStarr does not support Internet Explorer.<br>
                        Please use Chrome, Firefox, Safari, or Edge.
                    </div>
                `);
            }
        })();
    </script>
</head>
