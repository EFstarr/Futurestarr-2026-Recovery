@extends('layouts.talent')
@section('content')

<section class="wow fadeIn cover-background background-position-top top-space" style="background-image:url({{ asset('assets/images/talent-mall.jpg') }});">
    <div class="opacity-medium bg-extra-dark-gray"></div>
    <div class="container text-center">
        <div class="display-table page-title-large">
            <div class="display-table-cell vertical-align-middle padding-30px-tb">
                <h1 class="alt-font text-white font-weight-600 mb-2">Talent Mall</h1>
                <span class="display-block text-white opacity6 alt-font">Browse and Purchase Talents</span>
            </div>
        </div>
    </div>
</section>

<section class="pt-5 product-info talent-mall-ban-pro">
    <div class="container">
        <div class="row talent-mall-ban-pro-raw">

            <div class="col-md-3 tm-pi-section-1 text-center talent-mall-ban-pro-raws">
                <div class="talent-mall-ban-pro-raws-da">
                    @php
                        $mediaPath = $talentInformation['commercialMedia'][0]->image_path ?? '';
                        $allowedImages = ['image/jpeg','image/gif','image/png','image/bmp','image/svg+xml'];
                        $allowedAudio = ['audio/mpeg', 'audio/mp3'];
                        $allowedVideos = ['video/mp4', 'video/x-matroska', 'video/ogg'];

                        $contentType = null;
                        if ($mediaPath && file_exists(public_path($mediaPath))) {
                            $contentType = mime_content_type(public_path($mediaPath));
                        }
                    @endphp

                    @if(in_array($contentType, $allowedImages))
                        <img src="{{ asset($mediaPath) }}" class="product-img" alt="product-img">
                    @elseif(in_array($contentType, $allowedAudio))
                        <audio controls style="width:100%">
                            <source src="{{ asset($mediaPath) }}" type="{{ $contentType }}">
                            Your browser does not support HTML5 audio.
                        </audio>
                    @elseif(in_array($contentType, $allowedVideos))
                        <video controls style="width:100%">
                            <source src="{{ asset($mediaPath) }}" type="{{ $contentType }}">
                            Your browser does not support HTML5 video.
                        </video>
                    @else
                        <img src="{{ asset('assets/images/star-logo.png') }}" class="product-img" alt="default-img">
                    @endif

                    <hr class="hrli">

                    <ul class="list-unstyled font-weight-600 text-dark mt-3 talent-mall-category-awards">
                        <li><i class="fa fa-trophy aw-tr"></i> AWARDS ({{ $talentInformation['get_talent_awards_count'] }})<hr class="hrli"></li>
                        <li><i class="fa fa-download dow-li"></i> DOWNLOADS ({{ $talentInformation['get_downloads_count'] }})<hr class="hrli"></li>
                        <li><img src="{{ asset('assets/images/view.png') }}" style="max-width:27px;"> VIEWS ({{ $talentInformation['view'] }})<hr class="hrli"></li>
                        <li data-toggle="modal" data-target="#exampleModalLong"><img src="{{ asset('assets/images/rider-green.png') }}"> RIDERS ({{ $talentInformation['get_talent_riders_count'] }})<hr class="hrli"></li>
                    </ul>
                </div>
            </div>

            <div class="col-md-8 product-infos product-infos-main">
                <div class="product-info-deti">
                    <h4>{{ $talentInformation['title'] }}</h4>
                    <p><strong>PRICE: ${{ $talentInformation['price'] }}</strong></p>

                    @if(Auth::check() && Auth::user()->role_id == '3')
                        @if(empty($checkItemInCart))
                            <button class="btn btn-dark" onclick="addToCart('{{ $talentInformation['id'] }}')">Add to Cart</button>
                        @else
                            <a class="btn btn-dark" href="{{ route('cart.index') }}">Go to Cart</a>
                        @endif
                    @else
                        <button class="btn btn-dark" data-toggle="modal" data-target="#register_my_model">Add to Cart</button>
                    @endif

                    <p>
                        {{ Str::limit($talentInformation['description'], 100) }}
                        @if(strlen($talentInformation['description']) > 100)
                            <a href="#" data-toggle="modal" data-target="#myModal-desc">Read more</a>
                        @endif
                    </p>
                </div>

                <div class="product-info-deti-social">
                    @if(Auth::check())
                        <button class="btn btn-primary" data-toggle="modal" data-target="#sendMessage">Contact Me</button>
                    @else
                        <button class="btn btn-primary" data-toggle="modal" data-target="#register_my_model">Contact Me</button>
                    @endif

                    <ul class="social-icons">
                        <li><a href="http://facebook.com/sharer.php?u={{ Request::fullUrl() }}" class="fa fa-facebook"></a></li>
                        <li><a href="http://twitter.com/share?url={{ Request::fullUrl() }}" class="fa fa-twitter"></a></li>
                        <li><a href="http://linkedin.com/shareArticle?mini=true&url={{ Request::fullUrl() }}" class="fa fa-linkedin"></a></li>
                    </ul>
                </div>

                <div class="sample-product">
                    @if(count($talentInformation['sampleMedia']) > 0)
                        <a href="#" id="seller-video"><img src="{{ asset('assets/images/music-background.png') }}"></a>
                    @else
                        <p>No sample product found for this Talent</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<a class="scroll-top-arrow" href="#"><i class="ti-arrow-up"></i></a>

@endsection
