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
            {{-- Left Sidebar --}}
            <div class="col-md-3 tm-pi-section-1 text-center talent-mall-ban-pro-raws">
                <div class="col-sm-12 talent-mall-ban-pro-raws-da">
                    
                    {{-- Live Stream / Product Media --}}
                    @if(!empty($talentInformation['commercialMedia'][0]->image_path))
                        @php 
                            $mediaPath = asset($talentInformation['commercialMedia'][0]->image_path);
                            $isLive = !empty($livestream_data_get) && $livestream_data_get->status == 1;
                        @endphp

                        @if($isLive)
                            <div class="container-fluid p-0 relative">
                                <video id="remote-video-stream-view" autoplay class="img-fluid" style="min-height: 180px;"></video>
                                <div class="user_live_badge">LIVE</div>
                                <input type="hidden" value="{{ $talentInformation['getUserData']['id'] }}" id="live_page_userid">
                            </div>
                        @else
                            <img id="optional_video_live" src="{{ $mediaPath }}" class="product-img img-fluid" alt="Product Media">
                        @endif
                    @else
                        <img src="{{ asset('assets/images/star-logo.png') }}" class="product-img img-fluid" alt="Default">
                    @endif

                    <hr class="hrli">

                    {{-- Stats --}}
                    <ul class="list-unstyled font-weight-600 text-dark mt-3">
                        <li><i class="fa fa-trophy aw-tr" style="color:#FFD700;"></i> AWARDS ({{ $talentInformation['get_talent_awards_count'] }}) <hr class="hrli"></li>
                        <li><i class="fa fa-download dow-li"></i> DOWNLOADS ({{ $talentInformation['get_downloads_count'] }}) <hr class="hrli"></li>
                        <li><i class="fa fa-eye"></i> VIEWS ({{ $talentInformation['view'] }}) <hr class="hrli"></li>
                        <li class="rider" data-toggle="modal" data-target="#riderModal">
                            <img alt="Rider" class="hover-images" src="{{ asset('assets/images/rider-green.png') }}" width="20"> 
                            RIDERS ({{ count(riders($talentInformation['user_id'])) }}) 
                            <hr class="hrli">
                        </li>
                    </ul>
                    
                    <p class="sam-pro sam-pro-seller">SELLER</p>
                    
                    {{-- Seller Card --}}
                    <div class="user-card">
                        <div class="user-info">
                            <div class="profile-pic">
                                <img src="{{ !empty($talentInformation['getUserData']['profile_pic']) ? asset($talentInformation['getUserData']['profile_pic']) : asset('assets/images/star-logo.png') }}" 
                                     alt="Profile" class="rounded-circle" width="100" height="100">
                            </div>
                            <div class="user-caption">
                                <h4 class="us-name">{{ $talentInformation['getUserData']['username'] }}</h4>
                            </div>
                            <div class="contact-btn">
                                @auth
                                    <a data-toggle="modal" data-target="#sendMessage" class="btn btn-outline-grey btn-block">Contact Me</a>
                                @else
                                    <a data-toggle="modal" data-target="#register_my_model" class="btn btn-outline-grey btn-block">Contact Me</a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Content --}}
            <div class="col-md-8 product-infos product-infos-main">
                <div class="col-sm-12 product-infos-main-sub">
                    <div class="row product-info-deti">
                        <div class="col-md-7">
                            <h4>{{ $talentInformation['title'] }}</h4>
                            <p class="product-info-deti1-pr"><strong>PRICE: ${{ $talentInformation['price'] }}</strong></p>
                        </div>
                        <div class="col-md-5 text-right">
                             {{-- Add to Cart Button Logic --}}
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

                    <div class="product-description mt-4">
                         <p>{{ Str::limit($talentInformation['description'], 300) }}</p>
                         <p class="mt-2"><strong>By:</strong> {{ $talentInformation['getUserData']['username'] }}</p>
                    </div>
                    
                    {{-- Social Share --}}
                    <div class="row mt-3">
                        <div class="col-12">
                            <ul class="list-inline social-icon-style-1">
                                <li class="list-inline-item"><a href="#" class="facebook customer share"><i class="fa fa-facebook"></i> Share</a></li>
                                <li class="list-inline-item"><a href="#" class="twitter customer share"><i class="fa fa-twitter"></i> Tweet</a></li>
                                <li class="list-inline-item"><a href="#" class="linkedin customer share"><i class="fa fa-linkedin"></i> Share</a></li>
                            </ul>
                        </div>
                    </div>

                    {{-- Sample Media --}}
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

{{-- Modals --}}
@include('frontend.talentmall.modals.description-modal', ['talentInformation' => $talentInformation])
@include('frontend.talentmall.modals.rider-modal', ['talentInformation' => $talentInformation])
@include('frontend.talentmall.modals.message-modal', ['talentInformation' => $talentInformation])
@include('frontend.talentmall.modals.comment-modal', ['talentInformation' => $talentInformation])
@include('frontend.talentmall.modals.award-modal', ['talentInformation' => $talentInformation])
@include('frontend.talent.login')

{{-- Video Modal --}}
<div id="seller-video-modal" class="modal fade" role="dialog">
    <div class="modal-dialog">
       <div class="modal-content">
          <div class="modal-body">
             <button class="close" id="vidstop" data-dismiss="modal" type="button">×</button>
             <video id="my-player" style="width: 100%;" controls></video>
          </div>
       </div>
    </div>
 </div>

<a class="scroll-top-arrow" href="#"><i class="ti-arrow-up"></i></a>
@endsection

@section('javascript')
{{-- Load the new optimized script file --}}
<script src="{{ asset('js/product-page.js') }}"></script>
<script>
    // Pass any server-side data to JS here
    const openStripeModal = "{{ Session::get('isOpen') ? 'true' : 'false' }}";
</script>
@stop
