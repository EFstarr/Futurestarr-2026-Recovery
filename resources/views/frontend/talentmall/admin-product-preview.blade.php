@extends('layouts.talent')

@section('content')
<div id="seller-header">
    <div id="sub-header" class="container-fluid">
        <div class="row">
            <div class="col-sm-12 top-cls top-cls-l"></div>
        </div>
    </div>
</div>

<section class="pt-5 product-info talent-mall-ban-pro">
    <div class="container">
        <div class="row talent-mall-ban-pro-raw">
            {{-- Left Column: Product Media & Seller Info --}}
            <div class="col-md-3 tm-pi-section-1 text-center talent-mall-ban-pro-raws">
                <div class="col-sm-12 talent-mall-ban-pro-raws-da">
                    
                    {{-- Product Media Display --}}
                    @if(!empty($talentInformation['commercialMedia'][0]->image_path) && file_exists($talentInformation['commercialMedia'][0]->image_path))
                        @php 
                            $imagePath = $talentInformation['commercialMedia'][0]->image_path;
                            $contentType = mime_content_type($imagePath);
                            $videoExt = strtolower(pathinfo($imagePath, PATHINFO_EXTENSION));
                        @endphp

                        {{-- Image Handling --}}
                        @if(str_starts_with($contentType, 'image/'))
                            <img src="{{ asset($imagePath) }}" class="product-img img-fluid" alt="product-img">
                        
                        {{-- Audio Handling --}}
                        @elseif($videoExt == 'mp3')
                            <video id="my-player" poster="{{ asset('assets/images/talent-mall/audio-bg.png') }}" style="width: 100%" controls>
                                <source src="{{ asset($imagePath) }}" type="audio/mp3">
                                Your browser does not support HTML5 audio.
                            </video>
                        
                        {{-- Video Handling --}}
                        @elseif(in_array($videoExt, ['mp4', 'ogv', 'mkv']))
                            <video id="my-player" style="width: 100%" controls>
                                <source src="{{ asset($imagePath) }}" type="video/{{ $videoExt == 'mkv' ? 'x-matroska' : 'mp4' }}">
                                Your browser does not support HTML5 video.
                            </video>
                        @endif
                    @else
                         {{-- Fallback if no media --}}
                         <img src="{{ asset('assets/images/no-image.png') }}" class="product-img img-fluid" alt="No Preview">
                    @endif
                    
                    <hr class="hrli">

                    {{-- Stats --}}
                    <ul class="list-unstyled font-weight-600 text-dark mt-3 talent-mall-category-awards">
                        <li><i class="fa fa-trophy aw-tr"></i> AWARDS ({{ count($talentInformation['getTalentAwards']) }}) <hr class="hrli"></li>
                        <li><i class="fa fa-download dow-li"></i> DOWNLOADS ({{ count($talentInformation['getDownloads']) }}) <hr class="hrli"></li>
                        <li><i class="fa fa-eye"></i> VIEWS ({{ $talentInformation['view'] }}) <hr class="hrli"></li>
                        <li class="rider" data-toggle="modal" data-target="#riderModal">
                            <img alt="Rider" class="hover-images" src="{{ asset('assets/images/rider-green.png') }}" style="width:20px;"> 
                            RIDERS ({{ count($talentInformation['getTalentRiders']) }}) 
                            <hr class="hrli">
                        </li>
                    </ul>

                    <p class="sam-pro sam-pro-seller">SELLER</p>

                    {{-- Seller Info Card --}}
                    <div class="user-card">
                        <div class="user-info">
                            <div class="profile-pic pro-cat-pro-pic">
                                <img src="{{ !empty($talentInformation['getUserData']['profile_pic']) ? asset($talentInformation['getUserData']['profile_pic']) : asset('assets/images/star-logo.png') }}" 
                                     alt="profile pic" class="rounded-circle" width="100" height="100">
                            </div>
                            <div class="user-caption">
                                <h4 class="us-name">{{ $talentInformation['getUserData']['first_name'] }} {{ $talentInformation['getUserData']['last_name'] }}</h4>
                            </div>
                            <div class="contact-btn">
                                @auth
                                    <a data-toggle="modal" data-target="#sendMessage" class="btn btn-outline-grey btn-block">Contact Me</a>
                                @else
                                    <a data-toggle="modal" data-target="#register_my_model" class="btn btn-outline-grey btn-block">Contact Me</a>
                                @endauth
                            </div>
                        </div>
                        <hr class="spacer hrsli"/>
                        <div class="user-ex-info">
                            <div class="item">
                                <div class="us-label"><i class="fa fa-map"></i><strong>From: </strong></div>
                                <div class="us-data">{{ $talentInformation['getUserData']['address'] }}</div>
                            </div>
                            <div class="item">
                                <div class="us-label"><i class="fa fa-user"></i><strong>Member Since: </strong></div>
                                <div class="us-data">{{ date('F, Y', strtotime($talentInformation['getUserData']['created_at'])) }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column: Product Details --}}
            <div class="col-md-8 product-infos product-infos-main">
                <div class="col-sm-12 product-infos-main-sub">
                    <div class="row product-info-deti">
                        <div class="col-md-7 product-info-deti1">
                            <h4>{{ $talentInformation['title'] }}</h4>
                            <p class="product-info-deti1-pr"><strong>PRICE</strong><strong class="product-info-deti1-pr-price"> : ${{ $talentInformation['price'] }}</strong></p>
                        </div>
                        <div class="col-md-5 text-right">
                             {{-- Add to Cart Logic --}}
                             @auth
                                @if(Auth::user()->role_id == '3')
                                     @if(empty($checkItemInCart))
                                        <a href="javascript:void(0);" onclick="addToCart('{{$talentInformation['id']}}')" class="btn btn-dark"><i class="fa fa-shopping-cart"></i> Add to Cart</a>
                                     @else
                                        <a href="{{ route('cart.index') }}" class="btn btn-success"><i class="fa fa-check"></i> Go to Cart</a>
                                     @endif
                                @elseif(Auth::user()->role_id == '4')
                                     <a href="#" data-toggle="modal" data-target="#askToJoinAsBuyer" class="btn btn-dark"><i class="fa fa-shopping-cart"></i> Add to Cart</a>
                                @endif
                             @else
                                <a href="#" data-toggle="modal" data-target="#register_my_model" class="btn btn-dark"><i class="fa fa-shopping-cart"></i> Add to Cart</a>
                             @endauth
                        </div>
                    </div>

                    {{-- Description --}}
                    <div class="product-description mt-4">
                        <h5>Description</h5>
                        <p>{{ Str::limit($talentInformation['description'], 300) }}</p>
                        @if(strlen($talentInformation['description']) > 300)
                            <a href="#" data-toggle="modal" data-target="#myModal-desc">Read more</a>
                        @endif
                        <p class="mt-2"><strong>By:</strong> {{ $talentInformation['getUserData']['first_name'] }} {{ $talentInformation['getUserData']['last_name'] }}</p>
                    </div>

                    {{-- Social Share Buttons --}}
                    <div class="row mt-3">
                        <div class="col-12">
                            <ul class="list-inline">
                                <li class="list-inline-item"><a href="http://www.facebook.com/sharer.php?u={{Request::fullUrl()}}" target="_blank" class="btn btn-primary btn-sm"><i class="fa fa-facebook"></i> Share</a></li>
                                <li class="list-inline-item"><a href="http://twitter.com/share?url={{Request::fullUrl()}}" target="_blank" class="btn btn-info btn-sm text-white"><i class="fa fa-twitter"></i> Tweet</a></li>
                                <li class="list-inline-item"><a href="http://www.linkedin.com/shareArticle?url={{Request::fullUrl()}}" target="_blank" class="btn btn-primary btn-sm" style="background:#0077b5;"><i class="fa fa-linkedin"></i> Share</a></li>
                            </ul>
                        </div>
                    </div>
                    
                    {{-- Sample Product Section --}}
                    <div class="sample-product mt-5 text-center">
                        <p class="h5 font-weight-bold">SAMPLE PRODUCT</p>
                        @if(count($talentInformation['sampleMedia']) > 0)
                            <a href="javascript:void(0)" id="seller-video" data-src="{{ asset($talentInformation['sampleMedia'][0]->path_name) }}">
                                <img src="{{ asset('assets/images/music-background.png') }}" alt="Play Sample" class="img-fluid" style="max-width: 100%;">
                            </a>
                        @else
                             <img src="{{ asset('assets/images/talent-mall/sam.png') }}" alt="No Sample" class="img-fluid">
                             <p class="text-muted">No sample product found.</p>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

{{-- Include Modals --}}
@include('frontend.talentmall.modals.description-modal', ['talentInformation' => $talentInformation])
@include('frontend.talentmall.modals.rider-modal', ['talentInformation' => $talentInformation])
@include('frontend.talentmall.modals.message-modal', ['talentInformation' => $talentInformation])
@include('frontend.talentmall.modals.comment-modal', ['talentInformation' => $talentInformation])
@include('frontend.talentmall.modals.award-modal', ['talentInformation' => $talentInformation])
@include('frontend.talent.login')

{{-- Seller Video Modal --}}
<div id="seller-video-modal" class="modal fade" role="dialog">
    <div class="modal-dialog">
       <div class="modal-content">
          <div class="modal-body">
             <button class="close" data-dismiss="modal" type="button">×</button>
             <video style="width: 100%;" controls></video>
          </div>
       </div>
    </div>
 </div>

<a class="scroll-top-arrow" href="#"><i class="ti-arrow-up"></i></a>
@endsection

@section('javascript')
<script>
   $('#seller-video').on('click', function(){
      let src = $(this).attr('data-src');
      $('#seller-video-modal video').attr('src', src);
      $('#seller-video-modal').modal('show');
   });
</script>
@stop
