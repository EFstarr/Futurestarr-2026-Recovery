@extends('layouts.talent')

@section('content')
<div class="home">
    <section class="p-0 parallax mobile-height wow fadeIn hpfs01" data-stellar-background-ratio="0.5">
        <div class="container d-flex justify-content-center">
            <div>
                <div class="polygon-box">
                    <div class="text-container">
                        <h1>Future <span style="color:#ffc023">Starr</span></h1>
                        <p>The Ultimate Talent Marketplace</p>
                    </div>
                </div>

                @guest
                    <div class="button-container margin-button">
                        <a href="{{ route('register') }}">
                            <button class="btn signup-btn" type="button">Sign Up</button>
                        </a>
                        <a href="javascript:void(0)" data-toggle="modal" data-target="#login">
                            <button class="btn signin-btn" type="button">Sign In</button>
                        </a>
                    </div>
                @endguest
            </div>
        </div>
    </section>

    <section class="unic bg-light-gray bg-light-cream">
        <div class="container unic1">
            <div class="text-center mb-3 mb-sm-5 text34">
                <p class="alt-font text-medium-gray margin-5px-bottom text-uppercase text-small">FEATURES</p>
                <h2 class="text-uppercase alt-font text-extra-dark-gray margin-20px-bottom font-weight-700 sm-width-100 xs-width-100 extras">
                    @lang('home.WHOCHOOSE')
                </h2>
                <span class="d-block separator-line-horrizontal-medium-light2 bg-deep-pink mx-auto width-100px"></span>
            </div>

            <div class="row feature-box-content">
                <div class="col-sm-6 col-lg-3 mb-4 mb-lg-0 nw">
                    <div class="p-4 h-100 bg-white box-shadow-m text-center">
                        <div>
                            <video muted loop autoplay playsinline preload="metadata">
                                <source src="{{ asset('assets/home_gifs/post296_1.mp4') }}" type="video/mp4">
                            </video>
                        </div>
                        <span class="alt-font text-extra-dark-gray font-weight-600 display-block mb-2 text-medium">
                            @lang('home.TAKECONTROLTITLE')
                        </span>
                        <p class="mb-0 text-blue">@lang('home.TAKECONTROLDESCRIPTION')</p>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-3 mb-4 mb-lg-0 nw">
                    <div class="p-4 h-100 bg-white box-shadow-m text-center">
                        <div>
                            <video muted loop autoplay playsinline preload="metadata">
                                <source src="{{ asset('assets/home_gifs/post289_1.mp4') }}" type="video/mp4">
                            </video>
                        </div>
                        <span class="alt-font text-extra-dark-gray font-weight-600 display-block mb-2 text-medium">
                            @lang('home.EXPLORETALENT')
                        </span>
                        <p class="mb-0 text-red">@lang('home.EXPLORETALENTDESCRIPTION')</p>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-3 mb-4 mb-lg-0 nw">
                    <div class="p-4 h-100 bg-white box-shadow-m text-center">
                        <div>
                            <video muted loop autoplay playsinline preload="metadata">
                                <source src="{{ asset('assets/home_gifs/post318_1.mp4') }}" type="video/mp4">
                            </video>
                        </div>
                        <span class="alt-font text-extra-dark-gray font-weight-600 display-block mb-2 text-medium">
                            @lang('home.EARNWAYTOSTARDOM')
                        </span>
                        <p class="mb-0 text-yellow">@lang('home.EARNWAYTOSTARDOMDESCRIPTION')</p>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-3 mb-sm-4 mb-lg-0 nw">
                    <div class="p-4 h-100 bg-white box-shadow-m text-center">
                        <div>
                            <video muted loop autoplay playsinline preload="metadata">
                                <source src="{{ asset('assets/home_gifs/post338_1.mp4') }}" type="video/mp4">
                            </video>
                        </div>
                        <span class="alt-font text-extra-dark-gray font-weight-600 display-block mb-2 text-medium">
                            @lang('home.GETREWARD')
                        </span>
                        <p class="mb-0 text-green">@lang('home.GETREWARDDESCRIPTION')</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="half-background blog-post-style31" style="padding: 8px 0 !important;">
        <div class="container">
            <div class="text-center mb-5 text11">
                <h2 class="text-uppercase text-extra-dark-gray">Featured Artists</h2>
                <span class="separator-line bg-deep-pink d-block mx-auto mb-3" style="width: 100px; height: 2px;"></span>
            </div>

            <div class="row hh1">
                <div class="col-md-4 mb-4 text-center grid-item">
                    <div class="flip-card">
                        <div class="flip-card-inner">
                            <div class="flip-card-front">
                                <img src="{{ asset('assets/images/new-home/new3.jpg') }}" class="card-img-top" alt="JAZZY B" loading="lazy">
                            </div>
                            <div class="flip-card-back">
                                <h4 class="card-title">- JAZZY B -</h4>
                                <p class="card-text">An upcoming hip-hop artist who has used FutureStarr to grow her audience and sell her latest album.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4 text-center grid-item">
                    <div class="flip-card">
                        <div class="flip-card-inner">
                            <div class="flip-card-front">
                                <img src="{{ asset('assets/images/new-home/new2.jpg') }}" class="card-img-top" alt="DJ BEATMASTER B" loading="lazy">
                            </div>
                            <div class="flip-card-back">
                                <h4 class="card-title">- DJ BEATMASTER B -</h4>
                                <p class="card-text">A well-known DJ who leverages FutureStarr to share exclusive mixes and connect with fans.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4 text-center grid-item">
                    <div class="flip-card">
                        <div class="flip-card-inner">
                            <div class="flip-card-front">
                                <img src="{{ asset('assets/images/new-home/new1.jpg') }}" class="card-img-top" alt="Rhythm and Flow" loading="lazy">
                            </div>
                            <div class="flip-card-back">
                                <h4 class="card-title">- RHYTHM AND FLOW -</h4>
                                <p class="card-text">A hip-hop duo that has seen significant revenue growth and fan engagement through their profile on FutureStarr.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="no-padding wow fadeIn bg-extra-dark-gray hpfs02" id="services">
        <div class="container-fluid no-padding">
            <div class="row equalize sm-equalize-auto no-margin n-dark-sec">
                <div class="col-md-6 position-relative sm-height-auto xs-height-350px wow slideInLeft hpfs03 image-blur hide1" data--duration="900ms">
                    <img
                        src="{{ asset('assets/images/poster_ad.jpg') }}"
                        alt="FutureStarr Poster"
                        style="width: 100%; height: 100%; object-fit: cover; border: none !important;"
                        loading="lazy"
                    />
                </div>

                <div class="col-md-6 wow slideInRight hpfs04" data--duration="900ms">
                    <div class="text-center text-md-left py-4 py-sm-5 px-md-4 p-lg-5 m-lg-5 text33">
                        <div class="mb-3 mb-sm-5">
                            <p class="alt-font text-medium-gray margin-5px-bottom text-uppercase text-small">DISCOVER</p>
                            <h2 class="text-uppercase alt-font text-light-gray margin-20px-bottom font-weight-700 sm-width-100 xs-width-100">Future Starr</h2>
                            <span class="d-block separator-line-horrizontal-medium-light2 bg-deep-pink mx-auto width-100px mr-md-auto ml-md-0"></span>
                        </div>
                        @lang('home.DISCOVERDESCRIPTION')
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="wow fadeIn hpfs02 bg-gray gray12">
        <div class="container">
            <div class="row">
                <div class="d-md-none d-lg-block col-md-5 pr-sm-5 pr-lg-0 text-center wow fadeIn hpfs02">
                    <div class="display-table-cell vertical-align-middle hide2">
                        <img alt="LET'S GET STARTED!" title="LET'S GET STARTED!" class="img-fluid" src="{{ asset('assets/images/image-3.png') }}" loading="lazy">
                    </div>
                </div>

                <div class="pl-lg-5 col-md-12 col-lg-7 wow fadeIn hpfs06" data--delay="0.4s">
                    <div class="mb-3 mt-5 mt-md-0 mb-sm-5 text-center">
                        <h2 class="text-uppercase1 alt-font text-extra-dark-gray margin-20px-bottom font-weight-700 sm-width-100 xs-width-100">
                            @lang('home.LETSTART')
                            <span class="separator-line-horrizontal-medium-light2 bg-deep-pink d-block mx-auto width-100px"></span>
                        </h2>
                    </div>

                    <div class="row">
                        <div class="col-12 margin-six-bottom md-margin-six-bottom xs-margin-ten-bottom wow fadeInUp last-paragraph-no-margin hpfs02">
                            <div class="feature-box-5 position-relative">
                                <i class="icon-global text-medium-gray icon-medium"></i>
                                <div class="feature-content">
                                    <div class="text-extra-dark-gray margin-10px-bottom alt-font font-weight-600">@lang('home.HOWTOUSE')</div>
                                    <p class="color-black">@lang('home.HOWTOUSEDESCRIPTION')</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 margin-six-bottom md-margin-six-bottom xs-margin-ten-bottom wow fadeInUp last-paragraph-no-margin hpfs06" data--delay="0.2s">
                            <div class="feature-box-5 position-relative">
                                <i class="icon-video text-medium-gray icon-medium"></i>
                                <div class="feature-content">
                                    <div class="text-extra-dark-gray margin-10px-bottom alt-font font-weight-600">@lang('home.VISITEUPCOMINGTALENT')</div>
                                    <p class="color-black">@lang('home.VISITEUPCOMINGTALENTDESCRIPTION')</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 margin-six-bottom md-margin-six-bottom xs-margin-ten-bottom wow fadeInUp last-paragraph-no-margin hpfs06" data--delay="0.4s">
                            <div class="feature-box-5 position-relative">
                                <i class="icon-tools text-medium-gray icon-medium"></i>
                                <div class="feature-content">
                                    <div class="text-extra-dark-gray margin-10px-bottom alt-font font-weight-600">@lang('home.CREATEARTIST')</div>
                                    <p class="color-black">@lang('home.CREATEATRISATDESCRIPTION')</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    @auth
                        @if(Auth::user()->role_id == '4')
                            <div class="text-center text22">
                                <a class="btn btn-small btn-dark-gray" href="{{ route('seller.index') }}">Click here to create page</a>
                            </div>
                        @elseif(Auth::user()->role_id == '3')
                            <div class="text-center text22">
                                <a class="btn btn-small btn-dark-gray" href="javascript:void(0);" data-toggle="modal" data-target="#information_modal">Click here to create page</a>
                            </div>
                        @else
                            <div class="text-center text22">
                                <a class="btn btn-small btn-dark-gray" href="javascript:void(0);" data-toggle="modal" data-target="#register_my_model">Click here to create page</a>
                            </div>
                        @endif
                    @else
                        <div class="text-center text22">
                            <a class="btn btn-small btn-dark-gray" href="javascript:void(0);" data-toggle="modal" data-target="#register_my_model">Click here to create page</a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <section class="no-padding wow fadeIn xs-text-center hpfs02">
        <div class="container-fluid no-padding">
            <div class="row no-gutters">
                <div class="d-none d-lg-block col-sm-4 col-xl-3 p-0 cover-background hpfs05">
                    <div class="sm-height-500px xs-height-350px"></div>
                </div>

                <div class="col-md-6 col-lg-4 col-xl-3 bg-white text-center text-md-left px-md-4 px-lg-5 text12">
                    <div class="py-4">
                        <h2 class="alt-font font-weight-700 text-extra-dark-gray text-uppercase">@lang('home.ABOUT')</h2>
                        <span class="d-block separator-line-horrizontal-medium-light2 bg-deep-pink mx-auto width-100px mb-3 mb-md-4 mr-md-auto ml-md-0"></span>
                        <p class="color-black">@lang('home.ABOUTDESCRIPTION')</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 col-xl-6 cover-background p-0 hpfs07">
                    <div class="sm-height-auto xs-height-350px"></div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-extra-dark-gray wow fadeIn hpfs02 new1">
        <div class="container">
            <div class="row text-center new2">
                <div class="col-md-12 n-dark-sec">
                    <p class="alt-font margin-5px-bottom text-uppercase text-small text-medium-gray">EXPLORE</p>
                    <h2 class="text-uppercase alt-font text-white margin-10px-top margin-20px-bottom font-weight-700 sm-width-100 xs-width-100">@lang('home.MARKETPLACE')</h2>
                    <span class="separator-line-horrizontal-medium-light2 bg-deep-pink d-block mx-auto width-100px mb-sm-5"></span>
                    <p class="mt-3 mb-sm-5 hidep">@lang('home.MARKETPLACEDESCRIPTION')</p>
                </div>
            </div>

            <div class="scroll-horizontal">
                <div class="row">
                    @foreach(($catagories ?? []) as $category)
                        @php
                            $catagory_image_path = str_replace('.gif', '.mp4', $category->catagory_image_path);
                        @endphp
                        <div class="col-sm-6 col-md-4 col-xl-3 mb-4 wow fadeInUp last-paragraph-no-margin">
                            <div class="h-100 blog-post blog-post-style1 xs-text-center bg-white">
                                <div class="blog-post-images overflow-hidden">
                                    <a href="{{ route('search.index', $category->slug) }}">
                                        <video muted loop autoplay playsinline preload="metadata">
                                            <source src="{{ asset('assets/'.$catagory_image_path) }}" type="video/mp4">
                                        </video>
                                    </a>
                                </div>
                                <div class="post-details p-3">
                                    <p class="text-medium mb-0 text-black ovpasstitle">{{ $category->name }}</p>
                                    <div class="separator-line-horrizontal-full bg-medium-light-gray my-2"></div>
                                    <p class="width-90 xs-width-100 color-black">
                                        {!! \Illuminate\Support\Str::limit(strip_tags($category->catagory_desc), 200) !!}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="wow fadeIn hover-option4 blog-post-style33">
        <div class="container">
            <div class="text-center mb-5 new2">
                <p class="alt-font margin-5px-bottom text-uppercase text-small text-medium-gray">NEWS</p>
                <h2 class="text-uppercase alt-font text-extra-dark-gray margin-10px-top margin-20px-bottom font-weight-700 sm-width-100 xs-width-100">Latest Blogs</h2>
                <span class="separator-line-horrizontal-medium-light2 bg-deep-pink display-table margin-auto width-100px"></span>
            </div>

            <div class="scroll-horizontal">
                <div class="row">
                    @foreach(($blogs ?? []) as $blog)
                        <div class="grid-item col-md-4 margin-30px-bottom xs-text-center wow fadeInUp">
                            <div class="blog-post bg-light-gray inner-match-height">
                                <div class="blog-post-images1 overflow-hidden position-relative">
                                    <a href="{{ route('blog.detailed', [$blog->getBlogCatagories['slug'], $blog->slug]) }}">
                                        <img
                                            src="{{ asset(!empty($blog->blog_img) ? $blog->blog_img : 'assets/images/default-ad-banner.png') }}"
                                            alt="Blog Media"
                                            title="{{ $blog->title }}"
                                            loading="lazy"
                                        >
                                        <div class="blog-hover-icon"><span class="text-extra-large font-weight-300">+</span></div>
                                    </a>
                                </div>

                                <div class="post-details padding-40px-all sm-padding-20px-all" style="padding: 25px;">
                                    <a class="ovpasstitle alt-font post-title text-medium text-extra-dark-gray width-100 display-block md-width-100 margin-15px-bottom"
                                       href="{{ route('blog.detailed', [$blog->getBlogCatagories['slug'], $blog->slug]) }}">
                                        {{ $blog->title }}...
                                    </a>

                                    <div class="blog-content" style="margin-top: 30px;">
                                        <p class="width-90 xs-width-100 color-black">
                                            {!! \Illuminate\Support\Str::limit(strip_tags($blog->content), 100) !!}
                                        </p>
                                    </div>

                                    <div class="separator-line-horrizontal-full bg-medium-gray margin-20px-tb"></div>
                                    <div class="author mt-auto">
                                        <span class="width-90 xs-width-100 color-black">
                                            By {{ $blog->author_first_name }} {{ $blog->author_last_name }}
                                            &nbsp;&nbsp;|&nbsp;&nbsp; {{ date('M d, Y', strtotime($blog->date)) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </section>
</div>

<a class="scroll-top-arrow" href="javascript:void(0);"><i class="ti-arrow-up"></i></a>

{{-- (Modals unchanged below — keep your existing modal markup as-is) --}}
{{-- ... your modals + pop-up-after-register blocks remain ... --}}

@endsection

@push('styles')
<style>
/* NOTE: only “safety” fixes + critical syntax fixes kept here.
   Move the rest into resources/css/app-v2.css (recommended). */

/* Fix: missing semicolons & invalid !important typos were removed/normalized */
.search-results {
    position: absolute;
    top: 100%;
    width: 100%;
    background-color: #fff;
    z-index: 1000;
    border: 1px solid #ccc;
    max-height: 300px;
    overflow-y: auto;
    overflow-x: hidden;
    list-style-type: none;
    padding: 0;
    margin: 0;
}

/* Null-safe: if you rely on nmbar */
.nmbar { z-index: 999; }

/* Prefer asset() paths in CSS when possible; if you keep background images here,
   move to app-v2.css and ensure URLs are correct. */
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Safe: navbar might not exist
    const nmbar = document.querySelector('.nmbar');
    if (nmbar) {
        nmbar.addEventListener('click', function () {
            nmbar.classList.toggle('active');
        });
    }

    // Safe: buttons might not exist
    const links = document.querySelectorAll('.btn-link');
    if (links.length) {
        links.forEach(link => {
            link.addEventListener('click', function () {
                links.forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            });
        });
    }

    // Safe: video might not exist
    const vid = document.getElementById('home-slider');
    if (vid) {
        try { vid.playbackRate = 0.5; } catch (e) {}
    }

    // Domain-agnostic check (no hardcoded www)
    const navbar = document.getElementById('navbar');
    if (navbar && (location.pathname === '/' || location.pathname === '/newhome')) {
        navbar.style.display = 'none';
    }
});
</script>
@endpush
