<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @php
        // Canonical share URL (always absolute)
        $shareUrl = url("/social-buzz/post/{$socialBuzz->id}");

        // Make sure OG image is absolute. If product_img_path already starts with http(s), keep it.
        $rawImg = $socialBuzz->product_img_path ?? '';
        $ogImage = preg_match('~^https?://~i', $rawImg)
            ? $rawImg
            : url('/' . ltrim($rawImg, '/'));

        // Safe/short text for social previews
        $rawText = (string) ($socialBuzz->comment ?? 'FutureStarr Social Buzz');
        $plainText = trim(preg_replace('/\s+/', ' ', strip_tags($rawText)));
        $title = mb_strimwidth($plainText, 0, 70, '…', 'UTF-8');
        $description = mb_strimwidth($plainText, 0, 200, '…', 'UTF-8');
    @endphp

    <title>{{ $title }}</title>
    <link rel="canonical" href="{{ $shareUrl }}">

    <meta name="description" content="{{ $description }}">
    <meta name="robots" content="noindex,follow">

    {{-- Open Graph --}}
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:type" content="article">
    <meta property="og:url" content="{{ $shareUrl }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:secure_url" content="{{ $ogImage }}">
    <meta property="og:site_name" content="FutureStarr">
    <meta property="og:locale" content="en_US">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    {{-- Optional: if you have a twitter handle --}}
    {{-- <meta name="twitter:site" content="@FutureStarr"> --}}
</head>
<body>
    {{-- Minimal body; crawlers mainly use meta tags --}}
    <img
        src="{{ $ogImage }}"
        alt="{{ $title }}"
        style="max-width: 100%; height: auto;"
        loading="eager"
        decoding="async"
    >
</body>
</html>