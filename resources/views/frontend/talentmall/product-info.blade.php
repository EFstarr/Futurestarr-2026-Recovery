@extends('layouts.talent')
@section('content')
<section class="pt-5 product-info talent-mall-ban-pro">
   <div class="container">
      <div class="row talent-mall-ban-pro-raw">

         <div class="col-md-3 tm-pi-section-1 text-center talent-mall-ban-pro-raws">
            <div class="col-sm-12 talent-mall-ban-pro-raws-da">

               <div class="profile-pic pro-cat-pro-pic">
                  @if(file_exists($talentInformation['getUserData']['profile_pic']) && !empty($talentInformation['getUserData']['profile_pic']))
                     <img src="{{ asset('assets/'. $talentInformation['getUserData']['profile_pic']) }}" alt="profile pic" width="100px" height="100px">
                     <a target="_blank" style="margin-top: 10px;" href="/seller/{{$talentInformation['getUserData']['public_profile']}}" class="btn btn-outline-grey btn-block text-white">Bio</a>
                  @else
                     <i class="fa fa-user" aria-hidden="true"></i>
                  @endif
               </div>

               <div class="user-caption">
                  <h4 class="us-name">{{ $talentInformation['getUserData']['username'] }}</h4>
               </div>

               <div class="contact-btn">
                  @if(Auth::check())
                     <a data-toggle="modal" data-target="#sendMessage" href="javascript:void(0);" class="btn btn-outline-grey btn-block text-white">Contact Me</a>
                  @else
                     <a data-toggle="modal" data-target="#register_my_model" href="javascript:void(0);" class="btn btn-outline-grey btn-block text-white">Contact Me</a>
                  @endif
               </div>
            </div>

            <hr class="spacer hrsli" />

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

            <div class="user-desc">
               <p>{{ $talentInformation['description'] }}</p>
            </div>
         </div>

         <div class="col-md-8 product-infos product-infos-main">
            <div class="col-sm-12 product-infos-main-sub">
               <div class="row product-info-deti">
                  <div class="col-md-7 product-info-deti1">
                     <h4>{{ $talentInformation['title'] }}</h4>
                     <p class="product-info-deti1-pr">
                        <strong>PRICE</strong>
                        <strong class="product-info-deti1-pr-price"> : ${{ $talentInformation['price'] }}</strong>
                     </p>
                  </div>

                  <div class="col-md-5 product-info-deti2">
                     <p class="flex-wrap d-flex">
                        @if(Auth::check() && Auth::user()->role_id == '3')
                           @if(empty($checkItemInCart))
                              <a id="add_to_cart" href="javascript:void(0);" class="px-3 mr-2 mb-2 btn btn-large btn-dark text-very-small border-radius-4 text-uppercase text-white" onclick="addToCart('{{$talentInformation['id']}}')">
                                 <i class="fa fa-shopping-cart ml-0" aria-hidden="true"></i>&nbsp; Add to cart
                              </a>
                           @else
                              <a id="go_to_cart" class="go-to-cart-button px-3 mr-2 mb-2 btn btn-large btn-dark text-very-small border-radius-4 text-uppercase" href="{{ route('cart.index') }}">
                                 <i class="fa fa-shopping-cart" aria-hidden="true"></i>&nbsp; Go to cart
                              </a>
                           @endif
                        @elseif(Auth::check() && Auth::user()->role_id == '4')
                           <a id="add_to_cart" href="javascript:void(0);" class="px-3 mr-2 mb-2 btn btn-large btn-dark text-very-small border-radius-4 text-uppercase" data-toggle="modal" data-target="#askToJoinAsBuyer">
                              <i class="fa fa-shopping-cart ml-0" aria-hidden="true"></i> Add to cart
                           </a>
                        @else
                           <a id="add_to_cart" href="javascript:void(0);" class="px-3 mr-2 mb-2 btn btn-large btn-dark text-very-small border-radius-4 text-uppercase" data-toggle="modal" data-target="#register_my_model">
                              <i class="fa fa-shopping-cart ml-0" aria-hidden="true"></i> Add to cart
                           </a>
                        @endif
                     </p>
                  </div>
               </div>

               <!-- Additional content can be added here -->
            </div>
         </div>
      </div>
   </div>
</section>
@endsection
