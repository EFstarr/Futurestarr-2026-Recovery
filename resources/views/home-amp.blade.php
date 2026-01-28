@extends('layouts.talent')

{{-- 2026 RULES:
  - NO @vite in this page (layout loads app-v2 only).
  - Move inline <style> blocks into resources/css/app-v2.css.
  - Remove onclick handlers -> semantic links/buttons.
  - Avoid inline display toggles; use classes + minimal data attributes.
--}}

@push('meta_tags')
    <meta name="description" content="{{ __('home.BANNERSUBTITLE') }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="{{ config('app.name','FutureStarr') }}">
    <meta property="og:description" content="{{ __('home.BANNERSUBTITLE') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
@endpush

@php
    $display_pop = $display_pop ?? null;

    $isSeller = auth()->check() && (string) auth()->user()->role_id === '4';
    $isBuyer  = auth()->check() && (string) auth()->user()->role_id === '3';

    $showSellerPop = $display_pop === 'seller';
    $showBuyerPop  = $display_pop === 'buyer';
@endphp

@section('content')
<div class="home" data-fs-page="home">

    {{-- HERO --}}
    <section class="s1 p-0 parallax mobile-height wow fadeIn hpfs01" data-stellar-background-ratio="0.5">
        <video id="video1" class="fs-hero-video" muted loop autoplay playsinline preload="metadata">
            <source src="{{ asset('assets/images/homepage-5-slider-img-1.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>

        <div id="videoMessage" class="container position-relative">
            <div class="slider-typography text-center">
                <div class="slider-text-middle-main">
                    <div class="slider-text-middle">
                        <h1 class="alt-font text-uppercase text-white font-weight-700 mb-2">FUTURE STARR</h1>
                        <h4 class="alt-font text-uppercase text-white font-weight-700 mb-2">
                            THE OFFICIAL <b>TALENT</b> MARKET PLACE
                        </h4>

                        <span class="text-large text-very-light-gray font-weight-400 d-block mb-4">
                            @lang('home.BANNERSUBTITLE')
                        </span>

                        <div class="row justify-content-center">
                            <div class="col-12 col-md-8 col-lg-6">
                                <div class="bg-search-theme p-1">
                                    <div class="row justify-content-center">
                                        <div class="col">
                                            <label for="search" class="fs-search-label">
                                                <i class="fa fa-search" aria-hidden="true"></i>
                                                <span class="sr-only">Search</span>
                                            </label>

                                            <input
                                                class="mb-0 bg-search-theme-light"
                                                name="name"
                                                id="search"
                                                placeholder="Search Talent"
                                                type="text"
                                                autocomplete="off"
                                                inputmode="search"
                                                aria-label="Search Talent"
                                            >

                                            <ul class="search-results" aria-label="Search results"></ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- FEATURES (kept structurally similar; videos hardened) --}}
    <section class="wow fadeIn bg-light-gray bg-light-cream">
        <div class="container">
            <div class="text-center mb-3 mb-sm-5">
                <p class="alt-font text-medium-gray mb-1 text-uppercase text-small">FEATURES</p>
                <h2 class="text-uppercase alt-font text-extra-dark-gray mb-3 font-weight-700 sm-width-100 xs-width-100 extras">
                    @lang('home.WHOCHOOSE')
                </h2>
                <span class="d-block separator-line-horrizontal-medium-light2 bg-deep-pink mx-auto width-100px"></span>
            </div>

            <div class="row">
                @php
                    $featureVideos = [
                        ['src' => 'assets/home_gifs/post296_1.mp4', 'title' => __('home.TAKECONTROLTITLE'), 'desc' => __('home.TAKECONTROLDESCRIPTION'), 'color' => 'text-blue'],
                        ['src' => 'assets/home_gifs/post289_1.mp4', 'title' => __('home.EXPLORETALENT'), 'desc' => __('home.EXPLORETALENTDESCRIPTION'), 'color' => 'text-red'],
                        ['src' => 'assets/home_gifs/post318_1.mp4', 'title' => __('home.EARNWAYTOSTARDOM'), 'desc' => __('home.EARNWAYTOSTARDOMDESCRIPTION'), 'color' => 'text-yellow'],
                        ['src' => 'assets/home_gifs/post338_1.mp4', 'title' => __('home.GETREWARD'), 'desc' => __('home.GETREWARDDESCRIPTION'), 'color' => 'text-green'],
                    ];
                @endphp

                @foreach($featureVideos as $card)
                    <div class="col-sm-6 col-lg-3 mb-4 mb-lg-0">
                        <div class="p-4 h-100 bg-white box-shadow-m text-center">
                            <div class="mb-2">
                                <video class="fs-feature-video" muted loop autoplay playsinline preload="metadata">
                                    <source src="{{ asset($card['src']) }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            </div>
                            <span class="alt-font text-extra-dark-gray font-weight-600 d-block mb-2 text-medium">
                                {{ $card['title'] }}
                            </span>
                            <p class="mb-0 {{ $card['color'] }}">{{ $card['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- DISCOVER (replace onclick with link wrapper) --}}
    <section class="no-padding wow fadeIn bg-extra-dark-gray hpfs02" id="services">
        <div class="container-fluid no-padding">
            <div class="row equalize sm-equalize-auto no-margin n-dark-sec">

                <a
                    class="col-md-6 position-relative sm-height-auto xs-height-350px wow slideInLeft hpfs03 image-blur d-block"
                    href="https://play.google.com/store/apps/details?id=com.futurestar&hl=en&gl=US"
                    target="_blank"
                    rel="noopener"
                    aria-label="Open FutureStarr on Google Play"
                    data--duration="900ms"
                >
                    <video class="fs-discover-video" muted loop autoplay playsinline preload="metadata">
                        <source src="{{ asset('assets/images/post342.mp4') }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </a>

                <div class="col-md-6 wow slideInRight hpfs04" data--duration="900ms">
                    <div class="text-center text-md-left py-4 py-sm-5 px-md-4 p-lg-5 m-lg-5">
                        <div class="mb-3 mb-sm-5">
                            <p class="alt-font text-medium-gray mb-1 text-uppercase text-small">@lang('home.DISCOVER')</p>
                            <h2 class="text-uppercase alt-font text-light-gray mb-3 font-weight-700 sm-width-100 xs-width-100">
                                {{ config('app.name','FutureStarr') }}
                            </h2>
                            <span class="d-block separator-line-horrizontal-medium-light2 bg-deep-pink mx-auto width-100px mr-md-auto ml-md-0"></span>
                        </div>
                        <div class="text-light-gray">
                            @lang('home.DISCOVERDESCRIPTION')
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- LET'S START --}}
    <section class="wow fadeIn hpfs02">
        <div class="container">
            <div class="row">
                <div class="d-md-none d-lg-block col-md-5 pr-sm-5 pr-lg-0 text-center wow fadeIn hpfs02">
                    <div class="display-table-cell vertical-align-middle">
                        <img
                            alt="Let's get started"
                            class="img-fluid"
                            src="{{ asset('assets/images/image-3.png') }}"
                            loading="lazy"
                            decoding="async"
                            width="640"
                            height="640"
                        >
                    </div>
                </div>

                <div class="pl-lg-5 col-md-12 col-lg-7 wow fadeIn hpfs06" data--delay="0.4s">
                    <div class="mb-3 mt-5 mt-md-0 mb-sm-5 text-center">
                        <h2 class="text-uppercase alt-font text-extra-dark-gray mb-3 font-weight-700 sm-width-100 xs-width-100">
                            @lang('home.LETSTART')
                        </h2>
                        <span class="separator-line-horrizontal-medium-light2 bg-deep-pink d-block mx-auto width-100px"></span>
                    </div>

                    <div class="row">
                        <div class="col-12 margin-six-bottom md-margin-six-bottom xs-margin-ten-bottom wow fadeInUp last-paragraph-no-margin hpfs02">
                            <div class="feature-box-5 position-relative">
                                <i class="icon-global text-medium-gray icon-medium" aria-hidden="true"></i>
                                <div class="feature-content">
                                    <div class="text-extra-dark-gray mb-2 alt-font font-weight-600">@lang('home.HOWTOUSE')</div>
                                    <p class="color-black mb-0">@lang('home.HOWTOUSEDESCRIPTION')</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 margin-six-bottom md-margin-six-bottom xs-margin-ten-bottom wow fadeInUp last-paragraph-no-margin hpfs06" data--delay="0.2s">
                            <div class="feature-box-5 position-relative">
                                <i class="icon-video text-medium-gray icon-medium" aria-hidden="true"></i>
                                <div class="feature-content">
                                    <div class="text-extra-dark-gray mb-2 alt-font font-weight-600">@lang('home.VISITEUPCOMINGTALENT')</div>
                                    <p class="color-black mb-0">@lang('home.VISITEUPCOMINGTALENTDESCRIPTION')</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 margin-six-bottom md-margin-six-bottom xs-margin-ten-bottom wow fadeInUp last-paragraph-no-margin hpfs06" data--delay="0.4s">
                            <div class="feature-box-5 position-relative">
                                <i class="icon-tools text-medium-gray icon-medium" aria-hidden="true"></i>
                                <div class="feature-content">
                                    <div class="text-extra-dark-gray mb-2 alt-font font-weight-600">@lang('home.CREATEARTIST')</div>
                                    <p class="color-black mb-0">@lang('home.CREATEATRISATDESCRIPTION')</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-center">
                        @if($isSeller)
                            <a class="btn btn-small btn-dark-gray" href="{{ route('seller.index') }}">Click here to create page</a>
                        @elseif($isBuyer)
                            <button class="btn btn-small btn-dark-gray" type="button" data-toggle="modal" data-target="#information_modal">
                                Click here to create page
                            </button>
                        @else
                            <button class="btn btn-small btn-dark-gray" type="button" data-toggle="modal" data-target="#register_my_model">
                                Click here to create page
                            </button>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ABOUT / MARKETPLACE / BLOGS --}}
    {{-- (Keep your existing blocks; main fixes are: asset() paths, remove duplicate href, remove inline styles, and safer date parse) --}}

    {{-- ... (you can paste your already-optimized sections here) ... --}}

</div>

<a class="scroll-top-arrow" href="javascript:void(0);" aria-label="Scroll to top">
    <i class="ti-arrow-up" aria-hidden="true"></i>
</a>

{{-- MODALS (cleaned: remove angular-style (click)=, remove inline display styles) --}}
<div class="modal-ask-to-login modal fade" id="askToJoinAsSeller" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content ask-to-login">
            <div class="modal-body text-center">
                <h3 class="ask-register">
                    To use this feature please register as Seller.
                    <br>
                    <small>By clicking Register, you will be logged out from your current account.</small>
                </h3>
            </div>
            <div class="modal-footer">
                <a href="{{ url('/register') }}" class="btn btn-danger">REGISTER</a>
                <button type="button" class="btn btn-default btn-d" data-dismiss="modal">CANCEL</button>
            </div>
        </div>
    </div>
</div>

<div class="modal-ask-to-login modal fade" id="askToJoinAsBuyer" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content ask-to-login">
            <div class="modal-body text-center">
                <h3 class="ask-register">
                    To use this feature please register as Buyer.
                    <br>
                    <small>By clicking Register, you will be logged out from your current account.</small>
                </h3>
            </div>
            <div class="modal-footer">
                <a href="{{ url('/register') }}" class="btn btn-danger">REGISTER</a>
                <button type="button" class="btn btn-default btn-d" data-dismiss="modal">CANCEL</button>
            </div>
        </div>
    </div>
</div>

<div class="modal-ask-to-login modal fade" id="askToLogin" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content ask-to-login">
            <div class="modal-body">
                <div class="form-group text-spinner text-center">
                    <h3 class="deleteConfirmation">Please login to use this feature!</h3>
                    <i class="fa fa-circle-o-notch fa-spin" aria-hidden="true"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Register modal --}}
<div id="register_my_model" class="modal modal-m pop fade" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header mob-cls">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
            </div>

            <div class="modal-body">
                <div class="row">
                    <div class="col-sm-5 text-center login-back">
                        <h4 class="mo-sign-awe">Awe, looks like you have not</h4>
                        <h4 class="mo-sign-fr">signed up for Future Starr.</h4>
                        <p class="mo-now"><b>No worries, click the Register</b></p>
                        <p class="mo-now-fr"><b>button and sign up now for FREE!</b></p>
                        <a href="{{ url('/register') }}" class="btn btn-danger reg-mod">Register</a>
                    </div>

                    <div class="col-sm-7 text-center login-back-img">
                        <button type="button" class="close desk-cls" data-dismiss="modal" aria-label="Close">&times;</button>
                        <p class="closer-data"></p>
                        <h3 class="closer-data"></h3>
                        <p class="closer-data"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- After-register overlays: remove inline style toggles; use conditional rendering --}}
@if($showSellerPop)
    <div class="pop-up-after-register" role="dialog" aria-modal="true">
        <div class="after-register seller">
            <div class="pop-img-div">
                <img class="demo-user" src="{{ asset('assets/images/demo-user-360.png') }}" alt="Demo user" loading="lazy" decoding="async">
            </div>
            <div class="div-text">
                <p class="head">Congrats Seller! Let's Get Started</p>
                <p class="text">Click the Dashboard and Setup your Personal &amp; Public Profile</p>
                <a href="{{ url('/seller/dashboard') }}" class="btn btn-primary">Continue</a>
            </div>
        </div>
    </div>
@endif

@if($showBuyerPop)
    <div class="pop-up-after-register" role="dialog" aria-modal="true">
        <div class="after-register buyer">
            <div class="pop-img-div">
                <img class="mobile-cover" src="{{ asset('assets/images/yellow-mobile-cover.png') }}" alt="Mobile cover" loading="lazy" decoding="async">
                <div class="demo-user-div">
                    <img class="demo-user" src="{{ asset('assets/images/demo-user-360.png') }}" alt="Demo user" loading="lazy" decoding="async">
                </div>
                <p class="demo-buy">Buy</p>
            </div>
            <div class="div-text">
                <p class="head">Congrats Buyer! Let's Get Started</p>
                <p class="text">Click the Dashboard and Setup your Personal &amp; Public Profile</p>
                <a href="{{ url('/buyer/dashboard') }}" class="btn btn-primary">Continue</a>
            </div>
        </div>
    </div>
@endif

@endsection
