{{-- resources/views/frontend/social-buzz/public-profile.blade.php (example name) --}}
@extends('layouts.talent')
@section('title', $user['username'].' | FutureStarr')

@section('content')
{{-- Page module hook (app-v2 boots this; no inline JS needed) --}}
<div
  data-module="social-buzz-profile"
  data-user-id="{{ (int)($user['id'] ?? 0) }}"
  data-is-auth="{{ Auth::check() ? '1' : '0' }}"
  data-visitor-url="{{ route('profile-visitor') }}"
  data-message-url="{{ route('public.profile.message.send') }}"
  data-rider-add-url="{{ route('public.profile.rider.add') }}"
  data-buzz-comment-url="{{ route('social-buzz.storeComments') }}"
  data-buzz-award-url="{{ route('social-buzz.storeAward') }}"
  data-buzz-rider-url="{{ route('social-buzz.storeRider') }}"
  data-buzz-report-url="{{ route('social-buzz.reportUser') }}"
  data-csrf="{{ csrf_token() }}"
></div>

{{-- Move page CSS to app-v2.css if possible; keeping minimal here to avoid breaking layout --}}
<style>
  ul.seller_data_left_ul { flex-direction: column!important; }
  ul.seller_data_left_ul li { margin-bottom:10px; }
  .p-1 div { flex-direction: column; display:flex; justify-content:center; align-items:center; }
  .buyer .rd { margin:10px 0 0 0; width:100%; }
  .buyer ul.seller_data_left_ul.seller_data_left_ul { width:100%; padding:0; }
  .buyer ul.seller_data_left_ul li.seller_data_left_li { width:auto!important; margin:0 0 10px 0!important; }
  .pd0 { padding:0!important; }
  section.seller-profile.pd0 { padding:30px 0 0 0!important; }
  .sta-r i.fa.fa-star { color:red; position:unset; }
  label.label_pro { padding-top:20px; }
  .chose_product select { margin-top:5px!important; }
  .input-sec { position:relative; }
  p.loc-dd { color:#fff!important; font-size:18px!important; }
  @media only screen and (min-width: 1200px) {
    .buyer-container { margin-top:-20px; }
  }
</style>

{{-- Banner --}}
<section
  class="wow fadeIn cover-background buyer-banner-sec socail-buzz background-position-top top-space"
  style="background-image:url({{ !empty($user['banner_image']) ? asset($user['banner_image']) : asset('assets/images/maxresdefault.jpg') }}); height: 350px !important;"
></section>

<section class="seller-profile pd0 ht-300 margin-top-negative">
  <div class="container buyer-container" style="margin-top: 5px;">
    <div class="row">
      <div class="col-xs-12 col-sm-12 col-md-6 col-lg-4 star-background-image">
        <div class="seller_data">
          <div class="public-profile-main">
            <div class="seller_data_left no-left">
              {{-- IMPORTANT: do not use file_exists() with relative paths; use a safe helper/Storage check.
                   For now: display if value exists else fallback. --}}
              <img
                src="{{ !empty($user['profile_pic']) ? asset($user['profile_pic']) : asset('assets/images/star-logo.png') }}"
                width="250"
                alt="profileImage"
                class="buyer-dd1 buyer-dd78 buyer-dd782"
                loading="lazy"
                decoding="async"
              >
              <img src="/assets/images/star.png" width="250" alt="star" class="buyer-dd" loading="lazy" decoding="async">
            </div>
          </div>
        </div>
      </div>

      <div class="col-xs-12 col-sm-12 col-md-6 col-lg-8">
        <div class="seller_data_left pt-4 pb-4 right-sec-buyer">
          <div class="star-right-dd">
            <h1 class="username-dd" style="position:relative; top:20px;">
              {{ $user['first_name'] ?: '' }}&nbsp;{{ $user['last_name'] ?: '' }}
            </h1>
            <p class="loc-dd" style="position:relative; top:20px;">
              {{ $user['city'] ?: '' }}
              @if(!empty($user['city']) && !empty($user['state'])) / @endif
              {{ $user['state'] ?: '' }}
            </p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

{{-- Video Bio --}}
<section class="seller-profile pd00">
  <div class="container">
    <div class="row">
      <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="seller_data_right pt-4">
          <div class="seller_data_right-inner">
            <h3>Video Bio</h3>

            @if(!empty($user['bio_video']))
              <video
                muted
                autoplay
                loop
                style="width: 94%; margin: auto;"
                poster="{{ asset('assets/images/futurestarrlogo.jpg') }}"
                controls
                controlsList="nodownload"
                playsinline
                preload="metadata"
              >
                <source src="{{ asset($user['bio_video']) }}" type="video/mp4">
                Your browser does not support HTML5 video.
              </video>
            @else
              <img src="{{ asset('assets/images/futurestarrlogo.jpg') }}" class="round-rect" alt="profileImage" loading="lazy" decoding="async">
              <h5 class="buyer-h5-vid"><i class="fa fa-video-camera" aria-hidden="true"></i><br><br>No video available</h5>
            @endif

          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- Stats + Bio --}}
<section class="knowledge-section mg-top-dd">
  <div class="container">
    <div class="row">
      <div class="col-xs-12 col-sm-12 col-md-3">
        <div class="seller_data_left_ul_main">
          <ul class="seller_data_left_ul">
            <li class="seller_data_left_li">
              <img src="{{ asset('assets/images/view.png') }}" alt="views">
              <a>Views ({{ (int)$profile_views }})</a>
            </li>
            <li class="seller_data_left_li">
              <img src="{{ asset('assets/images/star_red_purchase.png') }}" alt="purchases">
              <a>PURCHASES ({{ buyerPurchased($user['id']) }})</a>
            </li>
            <li class="seller_data_left_li">
              <a><img src="{{ asset('assets/images/star_green.png') }}" alt="riders"> RIDERS ({{ count($riders) }})</a>
            </li>
            <li class="seller_data_left_li">
              <a><img src="{{ asset('assets/images/star_blue.png') }}" alt="following"> FOLLOWING ({{ (int)$following }})</a>
            </li>
          </ul>
        </div>

        <div class="bio_info">
          <div class="text-left">
            <h3 style="color:#000!important;">Bio Info</h3>
            <p class="bio-details-content">{{ $user['description'] ?: 'User has not uploaded their "Bio"' }}</p>
          </div>

          <div class="p-1">
            <div class="text-center">
              @auth
                <button type="button" class="btn btn-primary msgme" data-toggle="modal" data-target="#sendMessage">Message me</button>
                <a type="button" class="btn btn-primary rd" data-toggle="modal" data-target="#riderModal">
                  <img alt="rider" class="hover-images" src="{{ asset('assets/images/rider-green.png') }}"> Riders
                </a>
              @else
                <button type="button" class="btn btn-primary msgme" data-toggle="modal" data-target="#register_my_model">Message me</button>
                <a type="button" class="btn btn-primary rd" data-toggle="modal" data-target="#register_my_model">
                  <img alt="rider" class="hover-images" src="{{ asset('assets/images/rider-green.png') }}"> Riders
                </a>
              @endauth
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-1 col-lg-1 hide-space"><p>Space</p></div>

      {{-- Trending --}}
      <div class="col-xs-12 col-sm-12 col-md-8 col-lg-8 buzz-middle new">
        <div class="dash-heading">
          <h2>{{ $user['first_name'] }} {{ $user['last_name'] }} - Trending</h2>
        </div>

        <div class="listing-buzz row">
          <div class="col-md-12">
            @if(count($socialBuzzList) > 0)
              @php $i = 1; $j = 1; @endphp

              @foreach($socialBuzzList as $post)
                @php
                  $profile_link = 'javascript:void(0);';
                  if (Auth::check() && ($post->getUserData['role_id'] ?? null) == '4') {
                    $profile_link = route('seller-public-profile', $post->getUserData['public_profile']);
                  } elseif (Auth::check() && ($post->getUserData['role_id'] ?? null) == '3') {
                    $profile_link = route('buyer-public-profile', $post->getUserData['public_profile']);
                  }

                  // SAFETY: product_link parsing should not assume index 5
                  $talent_id = '';
                  if (!empty($post->product_link)) {
                    $parts = explode('/', trim($post->product_link));
                    $talent_id = $parts[5] ?? '';
                  }

                  $commentstring = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', (string)$post->comment);
                @endphp

                <div class="main-sec-listinhg" data-post-id="{{ $post->id }}">
                  <div class="message-box align-sec">
                    <div class="dash-heading colorClass">
                      <h3>{{ $commentstring }}</h3>
                    </div>

                    {{-- Media render (no file_exists; trust stored URLs) --}}
                    @php
                      $path = (string)($post->product_img_path ?? '');
                      $lower = strtolower($path);
                      $isImg = str_ends_with($lower, '.jpg') || str_ends_with($lower, '.jpeg') || str_ends_with($lower, '.png');
                      $isVid = str_ends_with($lower, '.mp4');
                      $isAud = str_ends_with($lower, '.mp3') || str_ends_with($lower, '.mpeg');
                    @endphp

                    @if($isImg && !empty($path))
                      <img class="img-fluid" src="{{ asset($path) }}" alt="Social Media Image" loading="lazy" decoding="async">
                    @elseif($isVid && !empty($path))
                      <video muted autoplay loop playsinline style="width:100%" controls preload="metadata">
                        <source src="{{ asset($path) }}" type="video/mp4">
                        Your browser does not support HTML5 video.
                      </video>
                    @elseif($isAud && !empty($path))
                      <audio controls preload="none" style="width:100%">
                        <source src="{{ asset($path) }}" type="audio/mpeg">
                        Your browser does not support HTML5 audio.
                      </audio>
                    @endif
                  </div>

                  <div class="socail-box">
                    <ul>
                      @php
                        $awardsCount = count($post->getSocialBuzzAwards ?? []);
                        $commentsCount = count($post->getSocialBuzzComments ?? []);
                        $ridersCount = count($post->getSocialBuzzRiders ?? []);
                        $viewsCount = count($post->getSocialBuzzViewcount ?? []);
                        $purchaseCount = $talent_id ? totalPurchasePerTalent($talent_id) : 0;
                        $isAuthed = (bool)($check ?? Auth::check());
                      @endphp

                      @if($isAuthed)
                        <a href="javascript:void(0);" data-toggle="modal" data-target="#giveAward{{ $j }}">
                          <li><img src="{{ asset('assets/images/social-buzz/cup.png') }}" alt="award">&nbsp;{{ $awardsCount }}&nbsp;Awards</li>
                        </a>
                        <a href="javascript:void(0);" data-toggle="modal" data-target="#comment{{ $j }}">
                          <li><img src="{{ asset('assets/images/social-buzz/chat.png') }}" alt="chat">&nbsp;{{ $commentsCount }}&nbsp;Comments</li>
                        </a>
                        <a href="javascript:void(0);" data-toggle="modal" data-target="#shareModal{{ $j }}">
                          <li><img src="{{ asset('assets/images/social-buzz/share.png') }}" alt="share"> Share</li>
                        </a>
                        <a href="javascript:void(0);" data-toggle="modal" data-target="#purchaseModal{{ $j }}">
                          <li><img src="{{ asset('assets/images/social-buzz/cart.png') }}" alt="cart"> {{ $purchaseCount }} Purchase</li>
                        </a>
                        <a href="javascript:void(0);" data-toggle="modal" data-target="#ridersModal{{ $j }}">
                          <li><img alt="riders" src="{{ asset('assets/images/rider-green.png') }}">&nbsp;{{ $ridersCount }}&nbsp;Riders</li>
                        </a>
                        <a href="javascript:void(0);" data-toggle="modal" data-target="#viewsModal{{ $j }}">
                          <li><img alt="views" style="width:28px;" src="{{ asset('assets/images/view.png') }}">&nbsp;{{ $viewsCount }}&nbsp;Views</li>
                        </a>
                      @else
                        <a href="javascript:void(0);" data-toggle="modal" data-target="#register_my_model">
                          <li><img src="{{ asset('assets/images/social-buzz/cup.png') }}" alt="award">&nbsp;{{ $awardsCount }}&nbsp;Awards</li>
                        </a>
                        <a href="javascript:void(0);" data-toggle="modal" data-target="#register_my_model">
                          <li><img src="{{ asset('assets/images/social-buzz/chat.png') }}" alt="chat">&nbsp;{{ $commentsCount }}&nbsp;Comments</li>
                        </a>
                        <a href="javascript:void(0);" data-toggle="modal" data-target="#register_my_model">
                          <li><img src="{{ asset('assets/images/social-buzz/share.png') }}" alt="share"> Share</li>
                        </a>
                        <a href="javascript:void(0);" data-toggle="modal" data-target="#register_my_model">
                          <li><img src="{{ asset('assets/images/social-buzz/cart.png') }}" alt="cart"> Purchase</li>
                        </a>
                        <a href="javascript:void(0);" data-toggle="modal" data-target="#register_my_model">
                          <li><img alt="riders" src="{{ asset('assets/images/rider-green.png') }}">&nbsp;{{ $ridersCount }}&nbsp;Riders</li>
                        </a>
                        <a href="javascript:void(0);" data-toggle="modal" data-target="#register_my_model">
                          <li><img alt="views" style="width:28px;" src="{{ asset('assets/images/view.png') }}">&nbsp;{{ $viewsCount }}&nbsp;Views</li>
                        </a>
                      @endif
                    </ul>

                    <div class="report-sec">
                      @if($isAuthed)
                        <a href="javascript:void(0);" data-toggle="modal" data-target="#reportUser{{ $j }}">
                          <img src="{{ asset('assets/images/social-buzz/flag.png') }}" alt="report"> Report
                        </a>
                      @else
                        <a href="javascript:void(0);" data-toggle="modal" data-target="#register_my_model">
                          <img src="{{ asset('assets/images/social-buzz/flag.png') }}" alt="report"> Report
                        </a>
                      @endif
                    </div>
                  </div>
                </div>

                {{-- Modals: keep your existing markup below, BUT FIX THESE TWO 500-CAUSE BUGS:
                     1) "role_id = '3'" is assignment; must be "== '3'" or "=== '3'"
                     2) href="{{ !empty($c_p_link) }}" is wrong; must output $c_p_link
                --}}

                {{-- ... keep your modal HTML, apply the two fixes everywhere: --}}
                {{-- @if(Auth::check() && $comment->commentBy['role_id'] == '3') --}}
                {{-- <a target="_blank" href="{{ $c_p_link }}"> --}}

                @php $i++; $j++; @endphp
              @endforeach
            @else
              <h1 class="text-danger text-center" style="margin-top: 5pc; margin-bottom: 5pc;">No Trending available.</h1>
            @endif
          </div>
        </div>

      </div>
    </div>
  </div>
</section>

<a class="scroll-top-arrow" href="javascript:void(0);"><i class="ti-arrow-up"></i></a>

{{-- Rider modal + SendMessage modal:
     Keep markup, but remove inline JS. Handled by app-v2 module (below). --}}
@includeIf('frontend.auth.register-modal') {{-- if you have a shared register modal --}}
@endsection

@section('javascript')
{{-- IMPORTANT: do not include jQuery plugins via CDN here; bundle via Vite when possible.
     If you must keep legacy assets temporarily, keep them in layout only. --}}
@stop
