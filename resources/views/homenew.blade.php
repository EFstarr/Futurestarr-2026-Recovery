@extends('layouts.talent')

@section('title', 'Future Starr | The Ultimate Talent Marketplace')

@push('styles')
    {{-- Bootstrap + Font Awesome --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <style>
        /* --- CORE HEADER FIXES --- */
        .transparent-navbar {
            background-color: rgba(0, 0, 0, 0.5) !important;
            border-color: transparent !important;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 9999 !important;
            transition: background-color 0.3s, border-color 0.3s;
        }

        .navbar-scroll {
            background-color: #151829 !important;
            border-color: #151829 !important;
        }

        /* --- HERO & LAYOUT --- */
        .hpfs01 {
            width: 100%;
            height: 100vh;
            background: url('{{ asset('assets/images/new-home/home_bg.jpg') }}') no-repeat center center;
            background-size: cover;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* --- CARDS & BUTTONS --- */
        .custom-card {
            background-color: rgba(0, 0, 0, 0.5) !important;
            color: white !important;
            height: auto !important;
            min-height: 250px;
            padding: 18px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: center;
            border-radius: 0px !important;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.7);
            max-width: 100% !important;
        }

        @media(min-width: 768px) {
            .custom-card {
                max-width: 50% !important;
            }
        }

        .btn-link {
            padding: 10px 20px;
            margin: 10px;
            display: inline-block;
            text-decoration: none;
            color: white;
            background-color: black;
            border-radius: 20px;
            border: 2px solid white;
            text-transform: uppercase;
            font-weight: bold;
        }

        .btn-link:hover {
            background-color: white;
            color: black;
            text-decoration: none;
        }

        /* --- SEARCH BAR --- */
        .search-container {
            display: flex;
            align-items: center;
            background-color: #f1c40f;
            border-radius: 20px;
            padding: 3px;
            margin-bottom: 15px;
        }

        .search-container input {
            border: none;
            outline: none;
            border-radius: 20px;
            background-color: white;
            padding: 8px 15px;
            flex-grow: 1;
            color: black;
        }

        .search-container button {
            background: none;
            border: none;
            padding: 0 8px;
        }

        .search-container .fa-search {
            color: black;
            cursor: pointer;
        }

        /* --- TYPOGRAPHY & UTILS --- */
        .header-icon {
            text-align: center;
        }

        .header-icon img {
            width: 30px;
            height: 30px;
            margin-bottom: 5px;
        }

        .nav-link {
            color: #f7f7f7 !important;
            text-align: center;
            font-size: 13px;
        }

        .nav-link:hover {
            color: #ffffff !important;
        }

        .navbar-brand img {
            max-height: 50px;
        }

        /* --- FOOTER --- */
        footer {
            background-color: #151829;
            padding-top: 50px;
            color: #ddd;
        }

        .footer-s h4 {
            color: white;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .footer-s a {
            color: #ccc;
            text-decoration: none;
        }

        .footer-s a:hover {
            color: white;
        }

        .social-icon i {
            font-size: 20px;
            width: 30px;
        }

        /* --- MOBILE FIXES --- */
        @media (max-width: 768px) {
            .navbar {
                background-color: #151829 !important;
            }

            .custom-card {
                max-width: 90% !important;
                margin: 0 auto;
            }

            .card-title {
                width: 80% !important;
            }

            .hidemb {
                display: none !important;
            }
        }
    </style>
@endpush

@section('content')
    <div class="home">
        {{-- NAVBAR --}}
        <nav class="navbar navbar-expand-lg navbar-light transparent-navbar navbar-inverse" role="navigation"
            aria-label="Primary">
            <div class="container-fluid">
                <a class="navbar-brand" href="{{ url('/') }}" aria-label="FutureStarr Home">
                    <img loading="lazy" decoding="async" class="img-responsive sm-logo" alt="FutureStarr logo"
                        src="{{ asset('assets/images/futurelogo.png') }}">
                </a>

                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item mx-2">
                            <a class="nav-link" href="{{ url('/') }}" title="Home">
                                <div class="header-icon">
                                    <img loading="lazy" decoding="async" src="{{ asset('assets/images/home/home.png') }}"
                                        alt="Home Icon">
                                </div>
                                <b>HOME</b>
                            </a>
                        </li>

                        {{-- Starr Search --}}
                        <li class="nav-item mx-2">
                            <a class="nav-link" href="{{ route('star-search.index') }}" title="Starr Search">
                                <div class="header-icon">
                                    <img loading="lazy" decoding="async"
                                        src="{{ asset('assets/images/home/starr_s.png') }}" alt="Starr Search Icon">
                                </div>
                                <b>STARR SEARCH</b>
                            </a>
                        </li>

                        {{-- Talent Mall (FIXED: use named route talent.index) --}}
                        <li class="nav-item mx-2">
                            <a class="nav-link" href="{{ route('talent.index') }}" title="Talent Mall">
                                <div class="header-icon">
                                    <img loading="lazy" decoding="async"
                                        src="{{ asset('assets/images/home/tallent_m.png') }}" alt="Talent Mall Icon">
                                </div>
                                <b>TALENT MALL</b>
                            </a>
                        </li>

                        {{-- Social Buzz --}}
                        <li class="nav-item mx-2">
                            <a class="nav-link" href="{{ route('social-buzz.index') }}" title="Social Buzz">
                                <div class="header-icon">
                                    <img loading="lazy" decoding="async"
                                        src="{{ asset('assets/images/home/social_b.png') }}" alt="Social Buzz Icon">
                                </div>
                                <b>SOCIAL BUZZ</b>
                            </a>
                        </li>

                        {{-- Blog --}}
                        <li class="nav-item mx-2">
                            <a class="nav-link" href="{{ route('blog.index') }}" title="Blog">
                                <div class="header-icon">
                                    <img loading="lazy" decoding="async" src="{{ asset('assets/images/home/blog.png') }}"
                                        alt="Blog Icon">
                                </div>
                                <b>BLOG</b>
                            </a>
                        </li>

                        {{-- Contact Us --}}
                        <li class="nav-item mx-2">
                            <a class="nav-link" href="{{ route('contact-us.index') }}" title="Contact Us">
                                <div class="header-icon">
                                    <img loading="lazy" decoding="async"
                                        src="{{ asset('assets/images/home/contact.png') }}" alt="Contact Us Icon">
                                </div>
                                <b>CONTACT US</b>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        {{-- HERO --}}
        <section class="p-0 parallax mobile-height wow fadeIn hpfs01">
            <div class="container">
                <div class="row justify-content-center" style="margin-top: 100px;">
                    <div class="col-lg-8 col-md-10 text-center">
                        <div class="card custom-card mx-auto">
                            <div class="card-body">
                                <img loading="lazy" decoding="async"
                                    src="{{ asset('assets/images/new-home/futurestarr_text.svg') }}" alt="FutureStarr"
                                    class="card-title mb-3" style="height: auto; max-width: 100%;">

                                <h4 class="card-text mb-4" style="color: white; font-size: 20px; line-height: 1.4;">
                                    The ultimate Talent Marketplace for hip-hop Artists
                                </h4>

                                {{-- FIXED: use named route search.index --}}
                                <form action="{{ route('search.index') }}" method="GET" role="search"
                                    aria-label="Search talent">
                                    <div class="search-container">
                                        {{-- NOTE: keep name="q" only if your backend expects q --}}
                                        <input class="mb-0 bg-search-theme-light text-dark" name="q" id="search"
                                            placeholder="Search Talent" type="text" autocomplete="off">
                                        <button type="submit" aria-label="Search">
                                            <i class="fa fa-search" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </form>

                                <div class="mt-3">
                                    {{-- FIXED: auth routes --}}
                                    <a href="{{ route('login') }}" class="btn-link" rel="nofollow">SIGN IN</a>
                                    <a href="{{ route('register') }}" class="btn-link" rel="nofollow">EARN NOW / SIGN UP</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- FEATURES --}}
        <section class="py-5" style="background-color: #fffcf3;">
            <div class="container">
                <div class="text-center mb-5">
                    <p class="text-muted text-uppercase small">Features</p>
                    <h2 class="text-uppercase font-weight-bold">Why Choose Future Starr</h2>
                    <div class="separator-line"></div>
                </div>

                <div class="row">
                    <div class="col-sm-6 col-lg-3 mb-4">
                        <div class="p-4 bg-white text-center feature-box h-100 shadow-sm">
                            <div class="video-wrapper mb-3 hidemb">
                                <video muted loop autoplay playsinline class="w-100" preload="metadata">
                                    {{-- FIXED: no hardcoded domain --}}
                                    <source src="{{ asset('assets/home_gifs/post296_1.mp4') }}" type="video/mp4">
                                </video>
                            </div>
                            <span class="font-weight-bold d-block mb-2">Take Control</span>
                            <p class="mb-0 small">
                                Turn your Entertainment Career Into a profitable business. Whether you're a novice or an established star, our platform helps you grow.
                            </p>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-3 mb-4">
                        <div class="p-4 bg-white text-center feature-box h-100 shadow-sm">
                            <div class="video-wrapper mb-3 hidemb">
                                <video muted loop autoplay playsinline class="w-100" preload="metadata">
                                    <source src="{{ asset('assets/home_gifs/post289_1.mp4') }}" type="video/mp4">
                                </video>
                            </div>
                            <span class="font-weight-bold d-block mb-2">Explore Talent</span>
                            <p class="mb-0 small">
                                Explore and Support undiscovered talents. Help them realize their dreams and be the stars of tomorrow.
                            </p>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-3 mb-4">
                        <div class="p-4 bg-white text-center feature-box h-100 shadow-sm">
                            <div class="video-wrapper mb-3 hidemb">
                                <video muted loop autoplay playsinline class="w-100" preload="metadata">
                                    <source src="{{ asset('assets/home_gifs/post318_1.mp4') }}" type="video/mp4">
                                </video>
                            </div>
                            <span class="font-weight-bold d-block mb-2">Earn Stardom</span>
                            <p class="mb-0 small">
                                Redefine your Stardom. Build up your fan community, celebrate and engage with them directly.
                            </p>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-3 mb-4">
                        <div class="p-4 bg-white text-center feature-box h-100 shadow-sm">
                            <div class="video-wrapper mb-3 hidemb">
                                <video muted loop autoplay playsinline class="w-100" preload="metadata">
                                    <source src="{{ asset('assets/home_gifs/post338_1.mp4') }}" type="video/mp4">
                                </video>
                            </div>
                            <span class="font-weight-bold d-block mb-2">Get Rewarded</span>
                            <p class="mb-0 small">
                                Build up your market, manage your clients or audiences and show the world what makes you unique.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- FOOTER --}}
        <footer>
            <div class="container footer-s">
                <div class="row">
                    <div class="col-12 col-sm-6 col-md-3 mb-4">
                        <h4>Quick Links</h4>
                        <ul class="list-unstyled">
                            <li><a href="{{ url('/') }}">Home</a></li>
                            <li><a href="{{ route('about-us') }}">About Us</a></li>
                            <li><a href="{{ route('star-search.index') }}">Starr Search</a></li>
                            <li><a href="{{ route('talent.index') }}">Talent Mall</a></li>
                            <li><a href="{{ route('social-buzz.index') }}">Social Buzz</a></li>
                            <li><a href="{{ route('blog.index') }}">Blog</a></li>
                            <li><a href="{{ route('contact-us.index') }}">Contact</a></li>
                        </ul>
                    </div>

                    <div class="col-12 col-sm-6 col-md-3 mb-4">
                        <h4>Terms & Privacy</h4>
                        <ul class="list-unstyled">
                            <li><a href="{{ route('privacy-policy') }}">Privacy Policy</a></li>
                            <li><a href="{{ url('/terms-conditions') }}">Terms and Conditions</a></li>
                            <li><a href="{{ route('refund-policy') }}">Refund Policy</a></li>
                        </ul>
                    </div>

                    <div class="col-12 col-sm-6 col-md-3 mb-4">
                        <h4>Contact Us</h4>
                        <p class="mb-0">
                            FUTURESTARR MEDIA LLC.<br>
                            285 West Wieuca Road NE,<br>
                            PMB # 5191,<br>
                            Atlanta, GA
                        </p>
                    </div>

                    <div class="col-12 col-sm-6 col-md-3 mb-4">
                        <h4>Connect</h4>
                        <ul class="list-inline social-icon mb-2">
                            <li class="list-inline-item">
                                <a href="#" target="_blank" rel="noopener">
                                    <i class="fa-brands fa-facebook"></i>
                                </a>
                            </li>
                            <li class="list-inline-item">
                                <a href="#" target="_blank" rel="noopener">
                                    <i class="fa-brands fa-twitter"></i>
                                </a>
                            </li>
                            <li class="list-inline-item">
                                <a href="#" target="_blank" rel="noopener">
                                    <i class="fa-brands fa-linkedin"></i>
                                </a>
                            </li>
                            <li class="list-inline-item">
                                <a href="#" target="_blank" rel="noopener">
                                    <i class="fa-brands fa-instagram"></i>
                                </a>
                            </li>
                        </ul>

                        <div class="mt-3">
                            {{-- FIXED: no hardcoded domain --}}
                            <img loading="lazy" decoding="async"
                                src="{{ asset('assets/footer/google-play.png') }}" alt="Get App"
                                style="width: 120px;">
                        </div>
                    </div>
                </div>

                <div class="row mt-4 pb-4">
                    <div class="col-12 text-center">
                        <p class="mb-0 small">© 2025, Future Starr Media LLC, All Rights Reserved</p>
                    </div>
                </div>
            </div>
        </footer>
    </div>
@endsection

@push('scripts')
    {{-- Use non-slim jQuery if you have AJAX/autocomplete on this page --}}
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"
        integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>

    <script>
        // Navbar Scroll Effect
        window.addEventListener('scroll', function () {
            var navbar = document.querySelector('.transparent-navbar');
            if (!navbar) return;

            if (window.scrollY > 50) {
                navbar.classList.add('navbar-scroll');
            } else {
                navbar.classList.remove('navbar-scroll');
            }
        });
    </script>
@endpush
