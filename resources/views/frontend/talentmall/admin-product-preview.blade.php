@extends('layouts.talent')
@section('content')
<!-- banner start -->
<section class="wow fadeIn cover-background background-position-top top-space" style="background-image:url({{ asset('assets/images/talent-mall.jpg')}});">
   <div class="opacity-medium bg-extra-dark-gray"></div>
   <div class="container">
      <div class="row">
         <div class="col-md-12 col-sm-12 col-xs-12 display-table page-title-large">
            <div class="display-table-cell vertical-align-middle text-center padding-30px-tb">
               <h1 class="alt-font text-white font-weight-600 mb-2">Talent Mall</h1>
               <span class="display-block text-white opacity6 alt-font">
               Browse and Purchase Talents</span>
            </div>
         </div>
      </div>
   </div>
</section>

<section class="pt-5 product-info talent-mall-ban-pro">
   <div class="container">
      <div class="row talent-mall-ban-pro-raw">
         <div class="col-md-3 tm-pi-section-1 text-center talent-mall-ban-pro-raws">
            <div class="col-sm-12 talent-mall-ban-pro-raws-da">
               @include('frontend.talentmall.partials.media-display', ['talentInformation' => $talentInformation])
               <hr class="hrli">
               @include('frontend.talentmall.partials.talent-stats', ['talentInformation' => $talentInformation])
               <p class="sam-pro sam-pro-seller">SELLER</p>
               <div class="user-card">
                  <div class="user-info">
                     <div class="profile-pic pro-cat-pro-pic">
                        @if(file_exists($talentInformation['getUserData']['profile_pic']) && !empty($talentInformation['getUserData']['profile_pic']))
                        <img src="{{asset('assets/'.$talentInformation['getUserData']['profile_pic'])}}" alt="profile pic" width="100px" height="100px">
                        @else 
                        <i class="fa fa-user" aria-hidden="true"></i>
                        @endif
                     </div>
                     <div class="user-caption">
                        <h4 class="us-name">{{ $talentInformation['getUserData']['first_name'] }} {{ $talentInformation['getUserData']['last_name'] }}</h4>
                     </div>
                     <div class="contact-btn">
                        @if(Auth::check())
                        <a data-toggle="modal" data-target="#sendMessage" class="btn btn-outline-grey btn-block">Contact Me</a>  
                        @else
                        <a data-toggle="modal" data-target="#register_my_model" class="btn btn-outline-grey btn-block">Contact Me</a> 
                        @endif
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
               <div class="user-desc">
                  <p [innerHTML]="talent.talent[0].description"></p>
               </div>
            </div>
         </div>

         <div class="col-md-8 product-infos product-infos-main">
            <div class="col-sm-12 product-infos-main-sub">
               <div class="row product-info-deti">
                  <div class="col-md-7 product-info-deti1">
                     <h4>{{ $talentInformation['title'] }}</h4>
                     <p class="product-info-deti1-pr"><strong>PRICE</strong><strong class="product-info-deti1-pr-price"> : ${{ $talentInformation['price'] }}</strong></p>
                  </div>
               </div>
               @include('frontend.talentmall.partials.product-description', ['talentInformation' => $talentInformation])
            </div>
         </div>
      </div>
   </div>
</section>

@include('frontend.talentmall.modals.description-modal', ['talentInformation' => $talentInformation])
@include('frontend.talentmall.modals.rider-modal', ['talentInformation' => $talentInformation])
@include('frontend.talentmall.modals.message-modal', ['talentInformation' => $talentInformation])
@include('frontend.talentmall.modals.comment-modal', ['talentInformation' => $talentInformation])
@include('frontend.talentmall.modals.award-modal', ['talentInformation' => $talentInformation])

@endsection
@section('javascript')
<script>
   $('#seller-video').on('click', function(){
      let src = $(this).attr('data-src');
      $('#seller-video-modal video').attr('src', src);
      $('#seller-video-modal').modal();
   });
</script>
@stop
