{{-- resources/views/frontend/talentmall/product-info.blade.php (or your actual view path)
     2026 re-optimization: Vite(app-v2) via layout only, safer media rendering,
     fixes Blade bugs that cause 500s, isolates LiveStream/WebRTC JS into app-v2,
     and removes Angular-style attributes that can break markup. --}}

@extends('layouts.talent')

@push('styles')
  {{-- Move into resources/css/app-v2.css when stable. Keeping as push to avoid inline <style> in content. --}}
  <style>
    .extra-str{font-size:46px!important;line-height:49px!important;font-family:Overpass,sans-serif;font-weight:600!important}
    .navbar,.navbar>.container,.navbar>.container-fluid,nav{background-color:rgb(21,24,41)!important}
    .talent-mall-ban-pro{margin-top:72px}
    .talent-mall-ban-pro-raw{margin-top:30px}
    .similiar-product-section section{padding:0!important;overflow:hidden}
  </style>
@endpush

@section('content')
<section class="pt-5 product-info talent-mall-ban-pro">
  <div class="container">
    <div class="row talent-mall-ban-pro-raw">

      {{-- LEFT: Media + seller card --}}
      <div class="col-md-3 tm-pi-section-1 text-center talent-mall-ban-pro-raws">
        <div class="col-sm-12 talent-mall-ban-pro-raws-da">
          @php
            // =========================
            // SAFE MEDIA RESOLUTION
            // =========================
            $mediaRel = data_get($talentInformation, 'commercialMedia.0.image_path');
            $defaultImage = asset('assets/images/star-logo.png');

            $allowedImages = ['image/jpeg','image/png','image/gif','image/webp','image/svg+xml','image/bmp'];
            $allowedAudios = ['audio/mpeg','audio/mp3','audio/ogg','audio/wav'];
            $allowedVideos = ['video/mp4','video/ogg','video/webm','video/x-matroska'];

            $contentType = null;
            $mediaUrl = null;

            if (is_string($mediaRel) && $mediaRel !== '' && !str_starts_with($mediaRel, 'http')) {
              $publicPath = public_path(ltrim($mediaRel, '/'));
              if (is_file($publicPath)) {
                $contentType = @mime_content_type($publicPath) ?: null;
                $mediaUrl = asset(ltrim($mediaRel, '/'));
              }
            }

            $isLive = !empty($livestream_data_get) && (int)($livestream_data_get->status ?? 0) === 1;
            $sellerId = data_get($talentInformation, 'getUserData.id');
          @endphp

          {{-- LIVE STREAM VIEW (render-only; JS wiring comes from app-v2) --}}
          @if($isLive)
            <div class="position-relative">
              <video
                id="remote-video-stream-view"
                autoplay
                playsinline
                muted
                style="min-height:180px!important;width:100%;background:#000;"
              ></video>
              <div class="user_live"
                   data-live-badge
                   style="width:40px;display:none;position:absolute;background-color:#ef174f;border-radius:5px;text-transform:uppercase;left:15px;top:15px;color:#fff;font-weight:600;height:20px;text-align:center;">
                Live
              </div>
            </div>
            <input type="hidden" value="{{ (int) $sellerId }}" id="live_page_userid">
          @else
            {{-- MEDIA FALLBACKS --}}
            @if($contentType && in_array($contentType, $allowedImages, true) && $mediaUrl)
              <img id="optional_video_live"
                   src="{{ $mediaUrl }}"
                   class="product-img img-fluid"
                   alt="{{ e(data_get($talentInformation, 'title', 'product-img')) }}"
                   loading="lazy"
                   decoding="async"
                   onerror="this.onerror=null;this.src='{{ $defaultImage }}';">
            @elseif($contentType && in_array($contentType, $allowedAudios, true) && $mediaUrl)
              <audio controls preload="metadata" style="width:100%">
                <source src="{{ $mediaUrl }}" type="{{ $contentType }}">
                Your browser does not support HTML5 audio.
              </audio>
            @elseif($contentType && in_array($contentType, $allowedVideos, true) && $mediaUrl)
              <video controls preload="metadata" playsinline style="width:100%">
                <source src="{{ $mediaUrl }}" type="{{ $contentType }}">
                Your browser does not support HTML5 video.
              </video>
            @else
              <img id="optional_video_live"
                   src="{{ $defaultImage }}"
                   class="product-img img-fluid"
                   alt="default-img"
                   loading="lazy"
                   decoding="async">
            @endif
          @endif

          <hr class="hrli">

          <ul class="list-unstyled font-weight-600 text-dark mt-3 talent-mall-category-awards">
            <li><i class="fa fa-trophy aw-tr" style="color:#FFD700;" aria-hidden="true"></i>&nbsp;&nbsp;AWARDS ({{ (int) data_get($talentInformation,'get_talent_awards_count',0) }}) <hr class="hrli"></li>
            <li><i class="fa fa-download dow-li" aria-hidden="true"></i>&nbsp;&nbsp;DOWNLOADS ({{ (int) data_get($talentInformation,'get_downloads_count',0) }}) <hr class="hrli"></li>
            <li><img style="max-width:25px;border-radius:0;object-fit:contain;" alt="views" src="{{ asset('assets/images/view.png') }}">&nbsp;&nbsp;VIEWS ({{ (int) data_get($talentInformation,'view',0) }}) <hr class="hrli"></li>

            {{-- Riders count helper should be safe; guard user_id --}}
            <li class="rider" data-toggle="modal" data-target="#exampleModalLong">
              <img alt="riders" src="{{ asset('assets/images/rider-green.png') }}">
              &nbsp;&nbsp;RIDERS ({{ isset($talentInformation['user_id']) ? count(riders($talentInformation['user_id'])) : 0 }}) <hr class="hrli">
            </li>
          </ul>

          <p class="sam-pro sam-pro-seller">SELLER</p>

          <div class="user-card">
            <div class="user-info">
              <div class="profile-pic pro-cat-pro-pic">
                @php
                  $sellerPic = data_get($talentInformation,'getUserData.profile_pic');
                  $sellerPicPath = is_string($sellerPic) ? public_path(ltrim($sellerPic,'/')) : null;
                  $sellerPublicProfile = data_get($talentInformation,'getUserData.public_profile');
                @endphp

                @if($sellerPic && $sellerPicPath && is_file($sellerPicPath))
                  <img
                    src="{{ asset(ltrim($sellerPic,'/')) }}"
                    alt="profile pic"
                    width="100" height="100"
                    loading="lazy" decoding="async"
                  >
                  <a target="_blank"
                     rel="noopener"
                     style="margin-top:10px;"
                     href="{{ url('/seller/'.$sellerPublicProfile) }}"
                     class="btn btn-outline-grey btn-block text-white">Bio</a>
                @else
                  <i class="fa fa-user" aria-hidden="true"></i>
                @endif
              </div>

              <div class="user-caption">
                <h4 class="us-name">{{ data_get($talentInformation,'getUserData.username','') }}</h4>
              </div>

              <div class="contact-btn">
                @if(Auth::check())
                  <a data-toggle="modal" data-target="#sendMessage" href="javascript:void(0);" class="btn btn-outline-grey btn-block text-white">Contact Me</a>
                @else
                  <a data-toggle="modal" data-target="#register_my_model" href="javascript:void(0);" class="btn btn-outline-grey btn-block text-white">Contact Me</a>
                @endif
              </div>
            </div>

            <hr class="spacer hrsli"/>

            <div class="user-ex-info">
              <div class="item">
                <div class="us-label"><i class="fa fa-map"></i><strong>From: </strong></div>
                <div class="us-data">{{ data_get($talentInformation,'getUserData.address','') }}</div>
              </div>

              <div class="item">
                <div class="us-label"><i class="fa fa-user"></i><strong>Member Since: </strong></div>
                <div class="us-data">
                  @php
                    $created = data_get($talentInformation,'getUserData.created_at');
                  @endphp
                  {{ $created ? \Carbon\Carbon::parse($created)->format('F, Y') : '' }}
                </div>
              </div>
            </div>
          </div>

          {{-- Remove Angular attribute that does nothing in Blade and can create invalid HTML --}}
          <div class="user-desc">
            {{-- Keep empty or render a safe summary if you have one --}}
          </div>

        </div>
      </div>

      {{-- RIGHT: Product info --}}
      <div class="col-md-8 product-infos product-infos-main">
        <div class="col-sm-12 product-infos-main-sub">

          <div class="row product-info-deti">
            <div class="col-md-7 product-info-deti1">
              <h4>{{ data_get($talentInformation,'title','') }}</h4>
              <p class="product-info-deti1-pr">
                <strong>PRICE</strong>
                <strong class="product-info-deti1-pr-price"> :&nbsp;${{ data_get($talentInformation,'price','') }}</strong>
              </p>
            </div>

            <div class="col-md-5 product-info-deti2">
              <p class="flex-wrap d-flex">
                @if(Auth::check() && Auth::user()->role_id == 3)
                  @if(empty($checkItemInCart))
                    <a id="add_to_cart"
                       href="javascript:void(0);"
                       class="px-3 mr-2 mb-2 btn btn-large btn-dark text-very-small border-radius-4 text-uppercase text-white"
                       onclick="addToCart('{{ data_get($talentInformation,'id') }}')">
                      <i class="fa fa-shopping-cart ml-0" aria-hidden="true"></i>&nbsp;&nbsp;add to cart
                    </a>
                  @else
                    <a id="go_to_cart"
                       class="go-to-cart-button px-3 mr-2 mb-2 btn btn-large btn-dark text-very-small border-radius-4 text-uppercase"
                       href="{{ route('cart.index') }}">
                      <i class="fa fa-shopping-cart" aria-hidden="true"></i>&nbsp;GO TO CART
                    </a>
                  @endif
                @elseif(Auth::check() && Auth::user()->role_id == 4)
                  <a id="add_to_cart" href="javascript:void(0);" class="px-3 mr-2 mb-2 btn btn-large btn-dark text-very-small border-radius-4 text-uppercase text-white" data-toggle="modal" data-target="#askToJoinAsBuyer">
                    <i class="fa fa-shopping-cart ml-0" aria-hidden="true"></i> add to cart
                  </a>
                @else
                  <a id="add_to_cart" href="javascript:void(0);" class="px-3 mr-2 mb-2 btn btn-large btn-dark text-very-small border-radius-4 text-uppercase text-white" data-toggle="modal" data-target="#register_my_model">
                    <i class="fa fa-shopping-cart ml-0" aria-hidden="true"></i> add to cart
                  </a>
                @endif
              </p>
            </div>
          </div>

          <div class="row product-info-deti-subinfo">
            <div class="col-md-7 product-info-deti-subinfo1">
              @php $desc = (string) data_get($talentInformation,'description',''); @endphp
              @if($desc !== '')
                @php $small = mb_substr($desc, 0, 100); @endphp
                <p>
                  <span>
                    {{ $small }}
                    @if(mb_strlen($desc) > 100)
                      <a href="javascript:void(0);" data-toggle="modal" data-target="#myModal-desc">Read more</a>
                    @endif
                  </span>
                </p>
              @else
                <b>NO TALENT INFORMATION AVAILABLE!</b>
              @endif

              <p class="product-info-deti-subinfo1-by">
                <strong>BY</strong> : {{ data_get($talentInformation,'getUserData.username','') }}
              </p>
            </div>

            <div class="col-md-5 product-info-deti-subinfo2">
              <p class="flex-wrap d-flex">
                @if(Auth::check())
                  <a href="javascript:void(0);" class="px-3 mr-2 mb-2 mx-sm-2 btn btn-large btn-primary text-very-small border-radius-4 text-uppercase" title="Promote this talent" data-toggle="modal" data-target="#shareModal">
                    <i class="ml-0 fa fa-podcast" aria-hidden="true"></i>
                  </a>
                  <a href="javascript:void(0);" class="px-3 mb-2 btn btn-large btn-primary text-very-small border-radius-4 text-uppercase" title="Award talent" data-toggle="modal" data-target="#giveAward">
                    <i class="ml-0 fa fa-trophy" aria-hidden="true"></i>
                  </a>
                @else
                  <a href="javascript:void(0);" class="px-3 mr-2 mb-2 mx-sm-2 btn btn-large btn-primary text-very-small border-radius-4 text-uppercase" title="Promote this talent" data-toggle="modal" data-target="#register_my_model">
                    <i class="ml-0 fa fa-podcast" aria-hidden="true"></i>
                  </a>
                  <a href="javascript:void(0);" class="px-3 mb-2 btn btn-large btn-primary text-very-small border-radius-4 text-uppercase" title="Award talent" data-toggle="modal" data-target="#register_my_model">
                    <i class="ml-0 fa fa-trophy" aria-hidden="true"></i>
                  </a>
                @endif
              </p>
            </div>
          </div>

          <div class="row product-info-deti-social">
            <div class="col-md-7 product-info-deti-social1">
              @if(Auth::check())
                <a href="javascript:void(0);" class="btn btn-small btn-dark text-very-small border-radius-4 text-uppercase mb-2" data-toggle="modal" data-target="#sendMessage" id="contactMeBtn">
                  <i class="fa fa-envelope" aria-hidden="true"></i> Contact Me
                </a>
              @else
                <a href="javascript:void(0);" class="btn btn-small btn-dark text-very-small border-radius-4 text-uppercase mb-2" data-toggle="modal" data-target="#register_my_model" id="contactMeBtn">
                  <i class="fa fa-envelope" aria-hidden="true"></i> Contact Me
                </a>
              @endif

              <ul class="list-unstyled d-flex">
                <li>
                  @if(Auth::check())
                    <a class="motor-css" href="javascript:void(0);" data-toggle="modal" data-target="#riderModal">
                      <img alt="riders" class="hover-images" src="{{ asset('assets/images/rider-green.png') }}">
                    </a>
                  @else
                    <a class="motor-css ot" href="javascript:void(0);" data-toggle="modal" data-target="#register_my_model">
                      <img alt="riders" class="hover-images" src="{{ asset('assets/images/rider-green.png') }}">
                    </a>
                  @endif
                  <span class="badge badge-primary">{{ (int) data_get($talentInformation,'get_talent_riders_count',0) }}</span>
                </li>

                <li class="ml-3">
                  <a class="comment-css" href="javascript:void(0);" data-toggle="modal" data-target="#openComment">
                    <i class="fa fa-comment" aria-hidden="true"></i>
                  </a>
                  <span class="badge badge-primary">{{ (int) data_get($talentInformation,'talent_comments_count',0) }}</span>
                </li>
              </ul>
            </div>

            <div class="col-md-5 product-info-deti-social2">
              <ul class="extra-small-icon social-icon-style-1 text-small mb-0">
                <li><a class="facebook customer share" href="{{ $talentInformation->facebookLink ?? '#' }}" target="_blank" rel="noopener"><i class="fa fa-facebook"></i></a></li>
                <li><a class="twitter customer share" href="{{ $talentInformation->twitterLink ?? '#' }}" target="_blank" rel="noopener"><i class="fa fa-twitter"></i></a></li>
                <li><a class="instagram customer share" href="{{ $talentInformation->instagramLink ?? '#' }}" target="_blank" rel="noopener"><i class="fa fa-instagram"></i></a></li>
              </ul>
            </div>
          </div>

          <p class="text-extra-large text-center font-weight-600 text-dark pb-3 sam-pro">SAMPLE PRODUCT</p>

          @if(count($talentInformation['sampleMedia'] ?? []) > 0)
            <a href="javascript:void(0)" id="seller-video" data-toggle="modal" data-target="#seller-video-modal">
              <img src="{{ asset('assets/images/music-background.png') }}" alt="music background"/>
            </a>
          @else
            <img src="{{ asset('assets/images/talent-mall/sam.png') }}" alt="sample background" width="100%" height="auto" />
            <p class="sam-pro-smile">No sample product found for this Talent</p>
          @endif

        </div>
      </div>

    </div>
  </div>
</section>

{{-- Similar Items (harden media + avoid mime errors) --}}
<section class="similiar-product-section">
  <div class="container">
    <div class="text-center mb-3 mb-sm-5">
      <h1 class="text-uppercase alt-font text-extra-dark-gray margin-20px-bottom font-weight-700 sm-width-100 xs-width-100 similiar-product-section-pu-items">
        Purchase Similar Items
      </h1>
      <span class="d-block separator-line-horrizontal-medium-light2 bg-deep-pink mx-auto width-100px"></span>
    </div>

    @if(count($similarTalent ?? []) > 0)
      <div class="filter-content overflow-hidden">
        <ul class="portfolio-grid work-3col gutter-medium hover-option6 lightbox-portfolio">
          @foreach($similarTalent as $value)
            @php
              $simRel = data_get($value, 'commercialMedia.0.image_path');
              $simType = null; $simUrl = null;
              if (is_string($simRel) && $simRel !== '' && !str_starts_with($simRel,'http')) {
                $p = public_path(ltrim($simRel,'/'));
                if (is_file($p)) { $simType = @mime_content_type($p) ?: null; $simUrl = asset(ltrim($simRel,'/')); }
              }
            @endphp

            <li class="grid-sizer"></li>
            <li class="design web photography grid-item wow fadeInUp last-paragraph-no-margin">
              <figure>
                <div class="portfolio-img bg-extra-dark-gray position-relative text-center overflow-hidden">
                  <a class="cursor" href="{{ url('talent-mall/product-info/'.$value->slug) }}">
                    @if($simType && in_array($simType, $allowedImages ?? ['image/jpeg','image/png','image/gif','image/webp','image/svg+xml','image/bmp'], true) && $simUrl)
                      <img src="{{ $simUrl }}" class="product-img" alt="product-img" loading="lazy" decoding="async">
                    @elseif($simType && in_array($simType, $allowedVideos ?? ['video/mp4','video/ogg','video/webm','video/x-matroska'], true) && $simUrl)
                      <video muted autoplay loop playsinline style="width:100%" controls>
                        <source src="{{ $simUrl }}" type="{{ $simType }}">
                      </video>
                    @elseif($simType && in_array($simType, $allowedAudios ?? ['audio/mpeg','audio/mp3','audio/ogg','audio/wav'], true) && $simUrl)
                      <audio controls preload="metadata" style="width:100%">
                        <source src="{{ $simUrl }}" type="{{ $simType }}">
                      </audio>
                    @else
                      <img src="{{ asset('assets/images/star-logo.png') }}" class="product-img" alt="default-img" loading="lazy" decoding="async">
                    @endif
                  </a>
                </div>

                <figcaption class="bg-white p-3 border border-top-0">
                  <div class="portfolio-hover-main">
                    <div class="portfolio-hover-box">
                      <div class="portfolio-hover-content position-relative text-left">
                        <a href="{{ route('talent.productInfo', $value->slug) }}">
                          <span class="line-height-normal font-weight-600 text-small margin-5px-bottom text-extra-dark-gray display-block">
                            {{ $value->title }}
                          </span>
                        </a>
                        <p class="d-flex justify-content-between text-primary border-top pt-1 mt-2">
                          <strong>${{ $value->price }}</strong>
                          <a href="{{ route('talent.productInfo', $value->slug) }}" class="text-uppercase text-small">View more</a>
                        </p>
                        <p class="trophy-cust">
                          @for($t=1;$t<=5;$t++)
                            <i class="fa fa-trophy {{ ($value->get_talent_awards_count ?? 0) >= $t ? 'gold' : 'grey' }}" aria-hidden="true"></i>
                          @endfor
                          <span class="cmt-count">({{ (int) ($value->get_talent_awards_count ?? 0) }})</span>
                        </p>
                      </div>
                    </div>
                  </div>
                </figcaption>
              </figure>
            </li>
          @endforeach
        </ul>
      </div>
    @endif
  </div>
</section>

{{-- Description modal --}}
<div id="myModal-desc" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">{{ data_get($talentInformation,'title','') }} - Description</h4>
      </div>
      <div class="modal-body">
        <p>{{ data_get($talentInformation,'description','') }}</p>
      </div>
      <div class="modal-footer"></div>
    </div>
  </div>
</div>

{{-- Rider Modal (CRITICAL FIXES: use == not =, valid javascript:void(0)) --}}
<div class="social-buzz-modals">
  <div class="modal fade" id="riderModal" role="dialog">
    <div class="modal-dialog">
      <form>
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <span style="margin-top:10px;" class="pull-right">
              <img alt="riders" src="{{ asset('assets/images/rider-green.png') }}">
              <span style="color:black;font-weight:bold;">( {{ count($talentInformation['getTalentRiders'] ?? []) }} )</span> <b>Riders</b> &nbsp;
            </span>
            <span style="color:white;font-weight:bold;" class="modal-title pro-pop-sp"><b>Riders</b></span>
          </div>

          <div class="modal-body">
            <div class="centered-modal-body">
              @if(count($talentInformation['selfRider'] ?? []) > 0)
                <div><span class=emoji>&#x1F44D;</span><h4>You are already a rider to this talent.</h4></div>
              @else
                <div>
                  <h4>Are you ready to ride?</h4>
                  <button type="button" class="btn btn-danger" onclick="addRiderToTalent('{{ Crypt::encryptString($talentInformation['id']) }}')">SAVE</button>
                  <button type="button" class="btn btn-default btn-d" data-dismiss="modal">CANCEL</button>
                </div>
              @endif
            </div>
          </div>

          <div class="modal-footer-awards">
            <div class="fanbase-background"><h5 style="font-size:16px;">Fan Base</h5></div>

            @if(count($talentInformation['getTalentRiders'] ?? []) > 0)
              @foreach($talentInformation['getTalentRiders'] as $fanbase)
                @if(empty($fanbase->rideBy)) @continue @endif

                @php
                  $role = data_get($fanbase,'rideBy.role_id');
                  if (Auth::check() && (string)$role === '3') {
                    $r_p_link = route('buyer-public-profile', $fanbase->rideBy['public_profile']);
                  } elseif (Auth::check() && (string)$role === '4') {
                    $r_p_link = route('seller-public-profile', $fanbase->rideBy['public_profile']);
                  } else {
                    $r_p_link = 'javascript:void(0)';
                  }

                  $pic = data_get($fanbase,'rideBy.profile_pic');
                  $picOk = $pic && is_file(public_path(ltrim($pic,'/')));
                @endphp

                <div style="padding:10px 0 10px 15px;">
                  <a target="_blank" rel="noopener" href="{{ $r_p_link }}">
                    <img class="circular img-40"
                         src="{{ $picOk ? asset(ltrim($pic,'/')) : asset('assets/images/profile.png') }}">
                  </a>
                  <div class="content-sec-pop">
                    <h6 style="font-size:14px;">{{ data_get($fanbase,'rideBy.username','') }}</h6>
                  </div>
                </div>
              @endforeach
            @else
              <div class="no-fanbase-data-found"><h5>No Riders yet!</h5></div>
            @endif
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- Send Message Modal (unchanged markup; JS should be in app-v2) --}}
<div class="modal fade" id="sendMessage" role="dialog">
  <div class="modal-dialog">
    <form>
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Send Message</h4>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label for="title">Message Title</label>
            <input type="text" class="form-control" name="title" id="title" required placeholder="Message Title">
            <span class="invalid-feedback" id="title_error"></span>
          </div>
          <div class="form-group">
            <label>Your Message</label>
            <textarea class="form-control" name="message" id="message" rows="6" required placeholder="Write here"></textarea>
            <span class="invalid-feedback" id="message_error"></span>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-danger" onclick="addBuyerContactMessage('{{ $talentInformation['id'] }}')">SAVE</button>
          <button type="button" class="btn btn-default btn-d" data-dismiss="modal">CANCEL</button>
        </div>
      </div>
    </form>
  </div>
</div>

{{-- Share modal: keep, but move popup JS to app-v2 --}}
<div class="social-buzz-modals">
  <div class="modal fade share-modal" id="shareModal" role="dialog">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Share</h4>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <div class="btn-group btn-icons" role="group">
              <br />
              <ul class="nav">
                <li class="list-item-facebook">
                  <a href="http://www.facebook.com/sharer.php?u={{ Request::fullUrl() }}&t=product"
                     target="_blank" rel="noopener"
                     class="social-btn-facebook btn modal-btn btn-bg customer share">
                    <i class="fa fa-facebook"></i><span class="separator"></span> FACEBOOK
                  </a>
                </li>
                <li class="list-item-twitter">
                  <a href="http://twitter.com/share?text=share&url={{ Request::fullUrl() }}"
                     target="_blank" rel="noopener"
                     class="social-btn-twitter btn modal-btn btn-bg customer share">
                    <i class="fa fa-twitter"></i><span class="separator"></span> TWITTER
                  </a>
                </li>
                <li class="list-item-linkedin">
                  <a href="http://www.linkedin.com/shareArticle?mini=true&amp;url={{ Request::fullUrl() }}&amp;title={{ urlencode(data_get($talentInformation,'title','')) }}"
                     target="_blank" rel="noopener"
                     class="social-btn-linkedin btn modal-btn btn-bg customer share">
                    <i class="fa fa-linkedin" aria-hidden="true"></i><span class="separator"></span> LINKEDIN
                  </a>
                </li>
              </ul>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default btn-d" data-dismiss="modal">CANCEL</button>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Sample media modal (keep; JS wiring moved to app-v2) --}}
<div id="seller-video-modal" class="modal fade" role="dialog">
  <div class="modal-dialog login-model-sec">
    <div class="modal-content">
      <div class="modal-body seller-video-modal-x">
        <div><button class="close desk-cls" id="vidstop" data-dismiss="modal" type="button">×</button></div>
        <div class="col-sm-12 text-center">
          @if(count($talentInformation['sampleMedia'] ?? []) > 0)
            @php
              $sample = data_get($talentInformation,'sampleMedia.0.path_name');
              $sampleUrl = $sample ? asset(ltrim($sample,'/')) : null;
              $sampleType = null;
              if ($sample && is_file(public_path(ltrim($sample,'/')))) {
                $sampleType = @mime_content_type(public_path(ltrim($sample,'/'))) ?: null;
              }
            @endphp

            @if($sampleType && str_starts_with($sampleType,'video/') && $sampleUrl)
              <video id="my-player" muted autoplay loop playsinline style="width:100%" controls preload="metadata">
                <source src="{{ $sampleUrl }}" type="{{ $sampleType }}">
              </video>
            @elseif($sampleType && str_starts_with($sampleType,'audio/') && $sampleUrl)
              <audio controls preload="metadata" style="width:100%">
                <source src="{{ $sampleUrl }}" type="{{ $sampleType }}">
              </audio>
            @elseif($sampleType && str_starts_with($sampleType,'image/') && $sampleUrl)
              <img src="{{ $sampleUrl }}" alt="sample media" class="img-fluid" loading="lazy" decoding="async">
            @endif
          @endif
        </div>
      </div>
    </div>
  </div>
</div>

<a class="scroll-top-arrow" href="javascript:void(0);"><i class="ti-arrow-up"></i></a>
@endsection

{{-- 2026 RULE: do NOT load big inline JS here.
    Put it in resources/js/app-v2.js (or a module imported by it) and guard by page data attributes.
    Keep section empty or only minimal page config. --}}
@push('scripts')
  <script>
    // Minimal page config for app-v2 bootstrapping.
    window.FS = window.FS || {};
    window.FS.page = window.FS.page || {};
    window.FS.page.talentProduct = {
      liveEnabled: {{ (!empty($livestream_data_get) && (int)($livestream_data_get->status ?? 0) === 1) ? 'true' : 'false' }},
      liveUserId: {{ (int) data_get($talentInformation,'getUserData.id',0) }},
    };
  </script>
@endpush
