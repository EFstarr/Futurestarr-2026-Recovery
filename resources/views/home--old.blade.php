@extends('layouts.talent')
@section('content')

<style>
    .hpfs01 {
        width: 100%;
        height: 360px;
        position: relative;
    }
    #home-slider {
        margin: auto;
        display: block;
        position: absolute;
    }
    #videoMessage {
        position: absolute !important;
        top: 30%;
        left: 0%;
        right: 0%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        width: 100%;
        height: 100%;
    }
    .hpfs02 {
        visibility: visible;
    }
    .hpfs04 {
        visibility: visible;
        animation-duration: 900ms;
    }
    .hpfs05 {
        background-image: url('{{ asset("assets/images/designer-working-online-K5B663T.jpg")}}');
    }
    .hpfs06 {
        visibility: visible;
        animation-delay: 0.4s;
    }
    .hpfs07 {
        background-image: url('{{ asset("assets/images/parallax-bg2.jpg") }}');
    }

    /* Responsive media queries omitted for brevity */
</style>

<div class="home">
    <section class="s1 p-0 parallax mobile-height wow fadeIn hpfs01" data-stellar-background-ratio="0.5">
        <video preload="" id="home-slider" muted loop autoplay playsinline>
            <source src="{{ asset('assets/images/homepage-5-slider-img-1.mp4') }}" type="video/mp4">
            <source src="{{ asset('assets/images/homepage-5-slider-img-1.mp4') }}" type="video/ogg">
            Your browser does not support the video.
        </video>
        <div id="videoMessage" class="container position-relative">
            <div class="slider-typography text-center">
                <h1 class="alt-font text-uppercase text-white font-weight-700 mb-2">FUTURE STARR</h1>
                <h4 class="alt-font text-uppercase text-white font-weight-700 mb-2">THE OFFICIAL <b>TALENT</b> MARKET PLACE</h4>
                <span class="text-large text-very-light-gray font-weight-400 d-block mb-4">@lang('home.BANNERSUBTITLE')</span>
                <!-- Search input omitted for brevity -->
            </div>
        </div>
    </section>

    <!-- Other sections omitted for brevity -->

    <script>
        var vid = document.getElementById("home-slider");
        function setPlaySpeed() { 
            vid.playbackRate = 0.5;
        } 
        setPlaySpeed();
    </script>
</div>

@endsection
