{{-- 2026 Vite/Ziggy/Inertia-safe Blade (app-v2-ready)
     - No @vite in this view. Layout must load app-v2 assets once.
     - Hardened file checks (public_path + is_file) to prevent 500s.
     - Safer media rendering (mime + extension guards).
     - Removes reliance on inline jQuery where possible; leaves minimal hook for app-v2.
     - Uses data_get + null-safe values to avoid undefined index errors.
--}}

@extends('layouts.talent')

@push('styles')
  {{-- Move these into resources/css/app-v2.css after validation --}}
  <style>
    #sub-header{background-color:rgb(21,24,41);min-height:75px}
    .talent-mall-ban-pro{margin-top:72px}
    .talent-mall-ban-pro-raw{margin-top:30px}
    section{padding:0!important;overflow:hidden}
  </style>
@endpush

@section('content')
<div id="seller-header">
  <div id="sub-header" class="container-fluid">
    <div class="row">
      <div class="col-sm-12 top-cls top-cls-l"></div>
    </div>
  </div>
</div>

@php
  // ---------------------------
  // DATA SAFETY
  // ---------------------------
  $commercialPathRel = data_get($talentInformation, 'commercialMedia.0.image_path');
  $samplePathRel     = data_get($talentInformation, 'sampleMedia.0.path_name');

  $fallbackPreview   = asset('assets/images/no-image.png');
  $fallbackAvatar    = asset('assets/images/star-logo.png');

  $commercialType = null;
  $commercialUrl  = null;
  $commercialExt  = null;

  if (is_string($commercialPathRel) && $commercialPathRel !== '' && !str_starts_with($commercialPathRel, 'http')) {
    $commercialAbs = public_path(ltrim($commercialPathRel, '/'));
    if (is_file($commercialAbs)) {
      $commercialType = @mime_content_type($commercialAbs) ?: null;
      $commercialExt  = strtolower(pathinfo($commercialAbs, PATHINFO_EXTENSION));
      $commercialUrl  = asset(ltrim($commercialPathRel, '/'));
    }
  }

  $sampleUrl = null;
  if (is_string($samplePathRel) && $samplePathRel !== '' && !str_starts_with($samplePathRel, 'http')) {
    $sampleAbs = public_path(ltrim($samplePathRel, '/'));
    if (is_file($sampleAbs)) {
      $sampleUrl = asset(ltrim($samplePathRel, '/'));
    }
  }

  // Counts should not explode if relationships missing
  $awardsCount    = count(data_get($talentInformation, 'getTalentAwards', []));
  $downloadsCount = count(data_get($talentInformation, 'getDownloads', []));
  $ridersCount    = count(data_get($talentInformation, 'getTalentRiders', []));
  $viewsCount     = (int) data_get($talentInformation, 'view', 0);

  $sellerFirst = (string) data_get($talentInformation, 'getUserData.first_name', '');
  $sellerLast  = (string) data_get($talentInformation, 'getUserData.last_name', '');
  $sellerName  = trim($sellerFirst.' '.$sellerLast);

  $sellerAddress = (string) data_get($talentInformation, 'getUserData.address', '');

  $sellerCreated = data_get($talentInformation, 'getUserData.created_at');
  $sellerSince   = $sellerCreated ? \Carbon\Carbon::parse($sellerCreated)->format('F, Y') : '';

  $sellerPicRel  = data_get($talentInformation, 'getUserData.profile_pic');
  $sellerPicUrl  = $fallbackAvatar;
  if (is_string($sellerPicRel) && $sellerPicRel !== '' && !str_starts_with($sellerPicRel, 'http')) {
    $sellerPicAbs = public_path(ltrim($sellerPicRel,'/'));
    if (is_file($sellerPicAbs)) $sellerPicUrl = asset(ltrim($sellerPicRel,'/'));
  }

  $title = (string) data_get($talentInformation, 'title', '');
  $price = data_get($talentInformation, 'price', '');
  $id    = data_get($talentInformation, 'id');

  $desc  = (string) data_get($talentInformation, 'description', '');
  $descPreview = \Illuminate\Support\Str::limit($desc, 300);

  // LiveStream hook (view-only). Actual WebRTC/WebSocket should be in app-v2.
  $isLive = !empty($livestream_data_get) && (int)($livestream_data_get->status ?? 0) === 1;
  $liveUserId = (int) data_get($talentInformation, 'getUserData.id', 0);
@endphp

<section class="pt-5 product-info talent-mall-ban-pro" data-page="talent-product">
  <div class="container">
    <div class="row talent-mall-ban-pro-raw">

      {{-- LEFT: Media + Seller --}}
      <div class="col-md-3 tm-pi-section-1 text-center talent-mall-ban-pro-raws">
        <div class="col-sm-12 talent-mall-ban-pro-raws-da">

          {{-- LiveStream (optional) --}}
          @if($isLive)
            <div class="position-relative">
              <video
                id="remote-video-stream-view"
                autoplay
                playsinline
                muted
                style="min-height:180px;width:100%;background:#000;"
              ></video>

              <div class="user_live" data-live-badge
                   style="width:40px;display:none;position:absolute;background-color:#ef174f;border-radius:5px;text-transform:uppercase;left:15px;top:15px;color:#fff;font-weight:600;height:20px;text-align:center;">
                Live
              </div>

              <input type="hidden" value="{{ $liveUserId }}" id="live_page_userid">
            </div>
          @else
            {{-- Product Media Display --}}
            @if($commercialUrl && $commercialType)
              @if(str_starts_with($commercialType, 'image/'))
                <img src="{{ $commercialUrl }}"
                     class="product-img img-fluid"
                     alt="{{ e($title ?: 'product-img') }}"
                     loading="lazy" decoding="async"
                     onerror="this.onerror=null;this.src='{{ $fallbackPreview }}';">

              @elseif(($commercialExt ?? '') === 'mp3')
                {{-- Use <audio> for audio (not <video>) --}}
                <audio controls preload="metadata" style="width:100%">
                  <source src="{{ $commercialUrl }}" type="{{ $commercialType }}">
                  Your browser does not support HTML5 audio.
                </audio>

              @elseif(in_array(($commercialExt ?? ''), ['mp4','ogv','webm','mkv'], true))
                <video controls preload="metadata" playsinline style="width:100%">
                  <source src="{{ $commercialUrl }}" type="{{ $commercialType }}">
                  Your browser does not support HTML5 video.
                </video>
              @else
                <img src="{{ $fallbackPreview }}" class="product-img img-fluid" alt="No Preview" loading="lazy" decoding="async">
              @endif
            @else
              <img src="{{ $fallbackPreview }}" class="product-img img-fluid" alt="No Preview" loading="lazy" decoding="async">
            @endif
          @endif

          <hr class="hrli">

          {{-- Stats --}}
          <ul class="list-unstyled font-weight-600 text-dark mt-3 talent-mall-category-awards">
            <li><i class="fa fa-trophy aw-tr" aria-hidden="true"></i> AWARDS ({{ $awardsCount }}) <hr class="hrli"></li>
            <li><i class="fa fa-download dow-li" aria-hidden="true"></i> DOWNLOADS ({{ $downloadsCount }}) <hr class="hrli"></li>
            <li><i class="fa fa-eye" aria-hidden="true"></i> VIEWS ({{ $viewsCount }}) <hr class="hrli"></li>

            <li class="rider" data-toggle="modal" data-target="#riderModal">
              <img alt="Rider" class="hover-images" src="{{ asset('assets/images/rider-green.png') }}" style="width:20px;">
              RIDERS ({{ $ridersCount }})
              <hr class="hrli">
            </li>
          </ul>

          <p class="sam-pro sam-pro-seller">SELLER</p>

          {{-- Seller Info Card --}}
          <div class="user-card">
            <div class="user-info">
              <div class="profile-pic pro-cat-pro-pic">
                <img src="{{ $sellerPicUrl }}"
                     alt="profile pic"
                     class="rounded-circle"
                     width="100" height="100"
                     loading="lazy" decoding="async">
              </div>

              <div class="user-caption">
                <h4 class="us-name">{{ $sellerName ?: data_get($talentInformation,'getUserData.username','') }}</h4>
              </div>

              <div class="contact-btn">
                @auth
                  <a href="javascript:void(0);"
                     data-toggle="modal"
                     data-target="#sendMessage"
                     class="btn btn-outline-grey btn-block">
                    Contact Me
                  </a>
                @else
                  <a href="javascript:void(0);"
                     data-toggle="modal"
                     data-target="#register_my_model"
                     class="btn btn-outline-grey btn-block">
                    Contact Me
                  </a>
                @endauth
              </div>
            </div>

            <hr class="spacer hrsli"/>

            <div class="user-ex-info">
              <div class="item">
                <div class="us-label"><i class="fa fa-map" aria-hidden="true"></i><strong>From: </strong></div>
                <div class="us-data">{{ $sellerAddress }}</div>
              </div>
              <div class="item">
                <div class="us-label"><i class="fa fa-user" aria-hidden="true"></i><strong>Member Since: </strong></div>
                <div class="us-data">{{ $sellerSince }}</div>
              </div>
            </div>
          </div>

        </div>
      </div>

      {{-- RIGHT: Product Details --}}
      <div class="col-md-8 product-infos product-infos-main">
        <div class="col-sm-12 product-infos-main-sub">

          <div class="row product-info-deti">
            <div class="col-md-7 product-info-deti1">
              <h4>{{ $title }}</h4>
              <p class="product-info-deti1-pr">
                <strong>PRICE</strong>
                <strong class="product-info-deti1-pr-price"> : ${{ $price }}</strong>
              </p>
            </div>

            <div class="col-md-5 text-right">
              {{-- Add to Cart Logic --}}
              @auth
                @if((string)Auth::user()->role_id === '3')
                  @if(empty($checkItemInCart))
                    <a href="javascript:void(0);"
                       class="btn btn-dark"
                       onclick="addToCart('{{ $id }}')">
                      <i class="fa fa-shopping-cart" aria-hidden="true"></i> Add to Cart
                    </a>
                  @else
                    <a href="{{ route('cart.index') }}" class="btn btn-success">
                      <i class="fa fa-check" aria-hidden="true"></i> Go to Cart
                    </a>
                  @endif
                @elseif((string)Auth::user()->role_id === '4')
                  <a href="javascript:void(0);" data-toggle="modal" data-target="#askToJoinAsBuyer" class="btn btn-dark">
                    <i class="fa fa-shopping-cart" aria-hidden="true"></i> Add to Cart
                  </a>
                @endif
              @else
                <a href="javascript:void(0);" data-toggle="modal" data-target="#register_my_model" class="btn btn-dark">
                  <i class="fa fa-shopping-cart" aria-hidden="true"></i> Add to Cart
                </a>
              @endauth
            </div>
          </div>

          {{-- Description --}}
          <div class="product-description mt-4">
            <h5>Description</h5>
            <p>{{ $descPreview }}</p>

            @if(mb_strlen($desc) > 300)
              <a href="javascript:void(0);" data-toggle="modal" data-target="#myModal-desc">Read more</a>
            @endif

            <p class="mt-2">
              <strong>By:</strong> {{ $sellerName ?: data_get($talentInformation,'getUserData.username','') }}
            </p>
          </div>

          {{-- Social Share Buttons (keep simple; popups handled in app-v2 if desired) --}}
          <div class="row mt-3">
            <div class="col-12">
              <ul class="list-inline">
                <li class="list-inline-item">
                  <a href="http://www.facebook.com/sharer.php?u={{ Request::fullUrl() }}"
                     target="_blank" rel="noopener"
                     class="btn btn-primary btn-sm">
                    <i class="fa fa-facebook" aria-hidden="true"></i> Share
                  </a>
                </li>
                <li class="list-inline-item">
                  <a href="http://twitter.com/share?url={{ Request::fullUrl() }}"
                     target="_blank" rel="noopener"
                     class="btn btn-info btn-sm text-white">
                    <i class="fa fa-twitter" aria-hidden="true"></i> Tweet
                  </a>
                </li>
                <li class="list-inline-item">
                  <a href="http://www.linkedin.com/shareArticle?url={{ Request::fullUrl() }}"
                     target="_blank" rel="noopener"
                     class="btn btn-primary btn-sm"
                     style="background:#0077b5;">
                    <i class="fa fa-linkedin" aria-hidden="true"></i> Share
                  </a>
                </li>
              </ul>
            </div>
          </div>

          {{-- Sample Product Section --}}
          <div class="sample-product mt-5 text-center">
            <p class="h5 font-weight-bold">SAMPLE PRODUCT</p>

            @if($sampleUrl)
              <a href="javascript:void(0);"
                 id="seller-video"
                 data-src="{{ $sampleUrl }}"
                 data-toggle="modal"
                 data-target="#seller-video-modal">
                <img src="{{ asset('assets/images/music-background.png') }}"
                     alt="Play Sample"
                     class="img-fluid"
                     style="max-width:100%;"
                     loading="lazy" decoding="async">
              </a>
            @else
              <img src="{{ asset('assets/images/talent-mall/sam.png') }}" alt="No Sample" class="img-fluid" loading="lazy" decoding="async">
              <p class="text-muted">No sample product found.</p>
            @endif
          </div>

        </div>
      </div>

    </div>
  </div>
</section>

{{-- Modals (keep as includes; ensure those partials also follow is_file/public_path and avoid "=" in conditionals) --}}
@include('frontend.talentmall.modals.description-modal', ['talentInformation' => $talentInformation])
@include('frontend.talentmall.modals.rider-modal', ['talentInformation' => $talentInformation])
@include('frontend.talentmall.modals.message-modal', ['talentInformation' => $talentInformation])
@include('frontend.talentmall.modals.comment-modal', ['talentInformation' => $talentInformation])
@include('frontend.talentmall.modals.award-modal', ['talentInformation' => $talentInformation])
@include('frontend.talent.login')

{{-- Seller Video Modal --}}
<div id="seller-video-modal" class="modal fade" role="dialog" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-body">
        <button class="close" data-dismiss="modal" type="button">×</button>
        <video id="seller-video-player" style="width:100%;" controls playsinline preload="metadata"></video>
      </div>
    </div>
  </div>
</div>

<a class="scroll-top-arrow" href="javascript:void(0);"><i class="ti-arrow-up"></i></a>
@endsection

@push('scripts')
  {{-- Minimal config for app-v2 modules (Ziggy/Inertia safe). --}}
  <script>
    window.FS = window.FS || {};
    window.FS.page = window.FS.page || {};
    window.FS.page.talentProduct = {
      liveEnabled: {{ $isLive ? 'true' : 'false' }},
      liveUserId: {{ $liveUserId }},
      sampleSrc: {!! $sampleUrl ? json_encode($sampleUrl) : 'null' !!}
    };
  </script>

  {{-- If you still have legacy jQuery/bootstrap modal behavior, keep this tiny bridge.
       Prefer moving into resources/js/app-v2.js and removing this entirely. --}}
  <script>
    (function () {
      var trigger = document.getElementById('seller-video');
      var player  = document.getElementById('seller-video-player');
      if (!trigger || !player) return;

      trigger.addEventListener('click', function () {
        var src = trigger.getAttribute('data-src');
        if (src) player.src = src;
      });

      // Stop video on modal close (Bootstrap 3/4 events)
      var modal = document.getElementById('seller-video-modal');
      if (modal) {
        modal.addEventListener('hidden.bs.modal', function () {
          try { player.pause(); } catch(e) {}
          player.removeAttribute('src');
          player.load();
        });
      }
    })();
  </script>
@endpush
