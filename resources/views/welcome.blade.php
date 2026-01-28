{{-- resources/views/welcome.blade.php (or your current file path) --}}
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'FutureStarr') }}</title>

    <meta name="description" content="FutureStarr — Talent marketplace for digital products, live commerce, and creator growth.">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Fonts (keep, but avoid inline CSS dependencies) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@200;600&display=swap" rel="stylesheet">

    {{-- Ziggy --}}
    @routes

    {{-- Vite (APP-V2) --}}
    @vite(['resources/css/app-v2.css','resources/js/app-v2.js'])

    {{-- Optional: allow per-page head stacks if your layout/components use them --}}
    @stack('head')
</head>
<body class="antialiased">
    <main class="min-vh-100 d-flex align-items-center justify-content-center">
        <section class="text-center px-3 py-5" style="max-width: 920px;">
            <header class="mb-4">
                <h1 class="display-4 mb-2" style="font-family: Nunito, sans-serif;">
                    {{ config('app.name', 'FutureStarr') }}
                </h1>
                <p class="text-muted mb-0">
                    Marketplace for creators: digital products, content, and community.
                </p>
            </header>

            @if (Route::has('login'))
                <nav class="d-flex flex-wrap justify-content-center gap-3 mb-4">
                    @auth
                        <a class="btn btn-outline-primary" href="{{ url('/home') }}">Home</a>
                        <a class="btn btn-primary" href="{{ url('/') }}">Go to Site</a>
                    @else
                        <a class="btn btn-primary" href="{{ route('login') }}">Login</a>

                        @if (Route::has('register'))
                            <a class="btn btn-outline-primary" href="{{ route('register') }}">Register</a>
                        @endif
                    @endauth
                </nav>
            @endif

            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a class="link-secondary text-decoration-none" href="https://laravel.com/docs" target="_blank" rel="noopener">Docs</a>
                <a class="link-secondary text-decoration-none" href="https://laracasts.com" target="_blank" rel="noopener">Laracasts</a>
                <a class="link-secondary text-decoration-none" href="https://laravel-news.com" target="_blank" rel="noopener">News</a>
                <a class="link-secondary text-decoration-none" href="https://blog.laravel.com" target="_blank" rel="noopener">Blog</a>
                <a class="link-secondary text-decoration-none" href="https://github.com/laravel/laravel" target="_blank" rel="noopener">GitHub</a>
            </div>

            {{-- If you later migrate Welcome → Inertia, keep this placeholder clean. --}}
        </section>
    </main>

    @stack('scripts')
</body>
</html>
