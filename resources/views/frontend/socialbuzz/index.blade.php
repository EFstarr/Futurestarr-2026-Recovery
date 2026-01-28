@extends('layouts.talent')

{{-- Move page-only CSS into the Vite pipeline if possible:
     resources/css/pages/social-buzz.css and import in app-v2.css.
     Keeping @push('styles') here prevents global bleed + avoids inline <style>. --}}
@push('styles')
<style>
  .sta-r i.fa.fa-star{ position: unset; color: red; }
  .input-sec{ position: relative; }
  .chose_product select{ margin-top: 5px!important; }
  .extra-str{ font-size: 30px !important; line-height: 50px !important; }
  .remove-preview{ position:absolute; right:180px; font-size:14px; cursor:pointer; z-index:10000; }
  .label-upload{ background-color:#80808063; color:black !important; }
  .nmbar, nav, .top-bg{ background-color: rgb(21, 24, 41)!important; }
  .knowledge-section{ margin: 100px 0; }
</style>
@endpush

@section('content')
<section class="knowledge-section">
  <div class="container">
    <div class="row">
      {{-- LEFT: Trending --}}
      <div class="col-md-3 col-sm-3 col-xs-12">
        <div class="dash-heading colorClass"><h3>Trending</h3></div>

        <div class="sidebar-nav knowledge">
          <div class="well">
            <ul class="nav nav-list">
              @if(count($talentCategories) > 0)
                @php
                  $requestSegment = Request::segment(2);
                  $categorySelect = empty($requestSegment) ? ($firstCategory['id'] ?? null) : ($category_id ?? null);
                @endphp

                @foreach($talentCategories as $category)
                  <li class="{{ ($category->id == $categorySelect) ? 'active' : '' }}">
                    <a href="{{ url('/social-buzz/'.$category->slug) }}">
                      <div class="row">
                        <div class="col-md-12">
                          <img style="padding:0 5px 0 0;"
                               src="{{ asset('assets/'.$category->tarending_catagory_sidebar_icon) }}"
                               alt="{{ $category->category_alt_social_buzz }}">
                          {{ $category->name }}
                        </div>
                      </div>
                    </a>
                  </li>
                @endforeach
              @else
                <li>No Categories Found!!</li>
              @endif
            </ul>
          </div>
        </div>
      </div>

      {{-- MIDDLE: Feed --}}
      <div class="col-sm-7 col-md-7 buzz-middle new">
        <div class="dash-heading">
          <h1 class="extra-str">{{ $categoryInfo->name }}</h1>
        </div>

        <div class="listing-buzz row">
          <div class="col-md-12">

            {{-- Composer / Post modal trigger --}}
            <div class="main-sec-listinhg" style="padding:20px; display:flex;">
              @auth
                @if(!empty(Auth::user()->profile_pic) && file_exists(Auth::user()->profile_pic))
                  <img class="fa-icon-font"
                       src="{{ asset(Auth::user()->profile_pic) }}"
                       alt="profile"
                       style="border-radius:50%; height:51px; width:51px; object-fit:cover;">
                @else
                  <img class="icon-images fa-icon-font" src="{{ asset('assets/images/fstarr-logo.png') }}" alt="logo">
                @endif
              @else
                <img class="icon-images fa-icon-font" src="{{ asset('assets/images/fstarr-logo.png') }}" alt="logo">
              @endauth
              &nbsp;
              <div class="blogpost" data-toggle="modal" data-target="#blogpostModal">Start a post</div>
            </div>

            <div id="social-buzz-list">
              @if(count($socialBuzzList) > 0)
                @php $i = 1; $j = 1; @endphp

                @foreach($socialBuzzList as $socialbuzzList)

                  @php
                    // Don't mutate model properties (can cause surprises elsewhere). Use a local variable.
                    $commentText = (string) ($socialbuzzList->comment ?? '');
                    $commentText = str_replace(['https://','http://','www.'], '', $commentText);

                    $userData = $socialbuzzList->getUserData ?? [];
                    $userId = $userData['id'] ?? null;
                    $roleId = $userData['role_id'] ?? null;

                    $profile_link = '#';
                    if ($userId && $roleId == '4') {
                      $profile_link = route('seller-public-profile', $userData['public_profile'] ?? '');
                    } elseif ($userId && $roleId == '3') {
                      $profile_link = route('buyer-public-profile', $userData['public_profile'] ?? '');
                    }

                    $mediaPath = (string) ($socialbuzzList->product_img_path ?? '');
                    $hasMedia = !empty($mediaPath) && file_exists($mediaPath);

                    $isImage = $hasMedia && preg_match('/\.(jpg|jpeg|png|jfif)$/i', $mediaPath);
                    $isMp4   = $hasMedia && preg_match('/\.mp4$/i', $mediaPath);
                    $isMp3   = $hasMedia && preg_match('/\.mp3$/i', $mediaPath);
                  @endphp

                  @continue(!$userId)

                  <div class="main-sec-listinhg"
                       data-post-id="{{ $socialbuzzList->id }}"
                       data-category-id="{{ $categoryInfo->id }}">

                    @auth
                      <input class="user_id_check" type="hidden" value="{{ Auth::id() }}">
                    @endauth

                    <div class="comment-sec align-sec">
                      @if(!empty($userData['profile_pic']) && file_exists($userData['profile_pic']))
                        <a
                          @auth target="_blank" @else data-toggle="modal" data-target="#login" @endauth
                          href="{{ $profile_link }}"
                          aria-label="Public profile">
                          <img class="soc-image" src="{{ asset($userData['profile_pic']) }}" alt="Profile Image">
                        </a>
                      @else
                        <img class="soc-image" src="{{ asset('assets/images/social-buzz/logo-listing.png') }}" alt="FutureStarr">
                      @endif

                      <span>{{ $userData['username'] ?? '' }}</span>

                      @if(Auth::check() && Auth::id() == $socialbuzzList->posted_by)
                        <div class="pull-right">
                          <a class="text-danger" href="javascript:void(0);" data-toggle="modal" data-target="#edit_social_buzz{{ $i }}">
                            <i class="fa fa-pencil" title="Edit Social Buzz"></i>
                          </a>
                        </div>
                      @endif
                    </div>

                    <div class="message-box align-sec">
                      <div class="dash-heading colorClass">
                        <h3 style="text-transform:none;" data-emojiable="true" data-emoji-input="unicode">
                          {{ $commentText }}
                        </h3>
                      </div>

                      @if($isImage)
                        <img data-id="{{ $socialbuzzList->id }}"
                             class="img-fluid js-click-video"
                             src="{{ asset($mediaPath) }}"
                             alt="Social media image">
                      @endif

                      @if($isMp4)
                        <video data-id="{{ $socialbuzzList->id }}"
                               muted
                               autoplay
                               loop
                               id="my-player-{{ $socialbuzzList->id }}"
                               class="js-click-video"
                               poster="{{ asset('assets/images/music-background.png') }}"
                               controls>
                          <source src="{{ asset($mediaPath) }}" type="video/mp4">
                          Your browser does not support HTML5 video.
                        </video>
                      @endif

                      @if($isMp3)
                        <audio controls preload="metadata" style="width:100%;">
                          <source src="{{ asset($mediaPath) }}" type="audio/mpeg">
                          Your browser does not support HTML5 audio.
                        </audio>
                      @endif
                    </div>

                    <div class="socail-box">
                      <ul>
                        @if($check == true)
                          <a href="javascript:void(0);" data-toggle="modal" data-target="#giveAward{{ $i }}">
                            <li><img src="{{ asset('assets/images/social-buzz/cup.png') }}" alt="award">&nbsp;{{ count($socialbuzzList->getSocialBuzzAwards) }}&nbsp;Awards</li>
                          </a>

                          <a href="javascript:void(0);" data-toggle="modal" data-target="#comment{{ $i }}">
                            <li><img src="{{ asset('assets/images/social-buzz/chat.png') }}" alt="chat">&nbsp;{{ count($socialbuzzList->getSocialBuzzComments) }}&nbsp;Comments</li>
                          </a>

                          <a href="javascript:void(0);" data-toggle="modal" data-target="#shareModal{{ $i }}">
                            <li><img src="{{ asset('assets/images/social-buzz/share.png') }}" alt="Share"> Share</li>
                          </a>

                          @php
                            $talent_id = '';
                            if (!empty($socialbuzzList->product_link)) {
                              $host = explode('/', $socialbuzzList->product_link);
                              $talent_id = $host[5] ?? '';
                            }
                            $purchaseCount = $talent_id ? totalPurchasePerTalent($talent_id) : 0;
                          @endphp

                          <a href="javascript:void(0);" data-toggle="modal" data-target="#purchaseModal{{ $i }}">
                            <li><img src="{{ asset('assets/images/social-buzz/cart.png') }}" alt="Cart"> {{ $purchaseCount }} Purchase</li>
                          </a>

                          <a href="javascript:void(0);" data-toggle="modal" data-target="#ridersModal{{ $i }}">
                            <li><img class="riders" src="{{ asset('assets/images/rider-green.png') }}" alt="Riders">&nbsp;{{ count($socialbuzzList->getSocialBuzzRiders) }}&nbsp;Riders</li>
                          </a>

                          <a href="javascript:void(0);" data-toggle="modal" data-target="#viewsModal{{ $i }}">
                            <li><img class="riders" src="{{ asset('assets/images/view.png') }}" alt="Views">&nbsp;{{ count($socialbuzzList->getSocialBuzzViewcount) }}&nbsp;Views</li>
                          </a>
                        @else
                          <a href="javascript:void(0);" data-toggle="modal" data-target="#register_my_model">
                            <li><img src="{{ asset('assets/images/social-buzz/cup.png') }}" alt="award">&nbsp;{{ count($socialbuzzList->getSocialBuzzAwards) }}&nbsp;Awards</li>
                          </a>
                          <a href="javascript:void(0);" data-toggle="modal" data-target="#register_my_model">
                            <li><img src="{{ asset('assets/images/social-buzz/chat.png') }}" alt="chat">&nbsp;{{ count($socialbuzzList->getSocialBuzzComments) }}&nbsp;Comments</li>
                          </a>
                          <a href="javascript:void(0);" data-toggle="modal" data-target="#register_my_model">
                            <li><img src="{{ asset('assets/images/social-buzz/share.png') }}" alt="Share"> Share</li>
                          </a>
                          <a href="javascript:void(0);" data-toggle="modal" data-target="#register_my_model">
                            <li><img src="{{ asset('assets/images/social-buzz/cart.png') }}" alt="Cart"> Purchase</li>
                          </a>
                          <a href="javascript:void(0);" data-toggle="modal" data-target="#register_my_model">
                            <li><img class="riders" src="{{ asset('assets/images/rider-green.png') }}" alt="Riders">&nbsp;{{ count($socialbuzzList->getSocialBuzzRiders) }}&nbsp;Riders</li>
                          </a>
                          <a href="javascript:void(0);" data-toggle="modal" data-target="#register_my_model">
                            <li><img class="riders" src="{{ asset('assets/images/view.png') }}" alt="Views">&nbsp;{{ count($socialbuzzList->getSocialBuzzViewcount) }}&nbsp;Views</li>
                          </a>
                        @endif
                      </ul>

                      <div class="report-sec">
                        @if($check == true)
                          <a href="javascript:void(0);" data-toggle="modal" data-target="#reportUser{{ $i }}">
                            <img src="{{ asset('assets/images/social-buzz/flag.png') }}" alt="Report"> Report
                          </a>
                        @else
                          <a href="javascript:void(0);" data-toggle="modal" data-target="#register_my_model">
                            <img src="{{ asset('assets/images/social-buzz/flag.png') }}" alt="Report"> Report
                          </a>
                        @endif
                      </div>
                    </div>
                  </div>

                  {{-- MODALS: keep your existing modal markup blocks here,
                       but update IDs from php echo to Blade variables:
                       #edit_social_buzz{{ $i }}, #comment{{ $i }}, #giveAward{{ $i }}, #ridersModal{{ $i }}, #viewsModal{{ $i }}, #reportUser{{ $i }}, #purchaseModal{{ $i }}, #shareModal{{ $i }}
                       (same content you already have, just safer/cleaner). --}}

                  @php $i++; $j++; @endphp
                @endforeach
              @else
                <h2 class="text-danger text-center extra-str" style="margin-top:5pc; margin-bottom:5pc;">No Social Buzz available.</h2>
              @endif
            </div>

            {{-- Pagination --}}
            <div class="pagination-n">
              @if(($socialBuzzCount ?? 0) > 10 && isset($socialbuzzList))
                <a href="javascript:void(0);"
                   id="{{ $socialbuzzList->id }}"
                   class="show_more btn text-center"
                   style="background:#b43e38;border-radius:6px;color:#fff"
                   title="Load more posts"
                   data-category="{{ $categoryInfo->id }}">
                  Show more
                </a>

                <span class="loding btn btn-success text-center" style="display:none;">
                  <span class="loding_txt">Loading...</span>
                </span>
              @endif
            </div>
          </div>
        </div>
      </div>

      {{-- RIGHT: Ads --}}
      <div class="col-md-2 col-sm-2 sidebar-sec">
        @if(count($ads) > 0)
          @foreach($ads as $ad)
            @php
              $path = (string) ($ad->video_path ?? '');
              $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
            @endphp

            @if(in_array($ext, ['mp4','ogv']))
              <div class="buzz-side-sec" data-ad-id="{{ $ad->ad_id }}" onclick="window.FS_SocialBuzz?.addAdView('{{ $ad->ad_id }}')">
                <a target="_blank" href="{{ route('talent.productInfo', $ad->product_id) }}">
                  <video style="width:100%;" controls preload="metadata">
                    <source src="{{ asset($path) }}" type="video/mp4">
                  </video>
                </a>
              </div>
            @elseif($ext === 'mkv')
              <div class="buzz-side-sec" data-ad-id="{{ $ad->ad_id }}" onclick="window.FS_SocialBuzz?.addAdView('{{ $ad->ad_id }}')">
                <a target="_blank" href="{{ route('talent.productInfo', $ad->product_id) }}">
                  <video style="width:100%;" controls preload="metadata">
                    <source src="{{ asset($path) }}" type="video/x-matroska">
                  </video>
                </a>
              </div>
            @else
              <div class="buzz-side-sec" data-ad-id="{{ $ad->ad_id }}" onclick="window.FS_SocialBuzz?.addAdView('{{ $ ad->ad_id }}')">
                <a target="_blank" href="{{ route('talent.productInfo', $ad->product_id) }}">
                  <img src="{{ asset($path ?: 'assets/images/social-buzz/ad.png') }}" alt="ad">
                </a>
              </div>
            @endif
          @endforeach
        @else
          @for($p = 0; $p <= 4; $p++)
            @auth
              @if(Auth::user()->role_id == '4')
                <div class="place_ad_here">
                  <a href="{{ route('seller.commercial-ads-dashboard') }}">
                    <img class="place_ad_here-image" src="{{ asset('assets/images/social-buzz/Place-Ad.jpg') }}" alt="place ad">
                  </a>
                </div>
              @else
                <div class="place_ad_here">
                  <a href="javascript:void(0);" data-toggle="modal" data-target="#place_ad_here">
                    <img class="place_ad_here-image" src="{{ asset('assets/images/social-buzz/Place-Ad.jpg') }}" alt="place ad">
                  </a>
                </div>
              @endif
            @else
              <div class="place_ad_here">
                <a href="javascript:void(0);" data-toggle="modal" data-target="#place_ad_here">
                  <img class="place_ad_here-image" src="{{ asset('assets/images/social-buzz/Place-Ad.jpg') }}" alt="place ad">
                </a>
              </div>
            @endauth
          @endfor
        @endif
      </div>

    </div>
  </div>
</section>

{{-- Place Ad Here modal (keep your original modal markup) --}}
<div class="social-buzz-modals">
  <div class="modal fade share-modal" id="place_ad_here" role="dialog">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Place Ad here</h4>
        </div>
        <div class="modal-body">
          <h4 class="text-center">Seller can only post ads.</h4>
          <h5 class="text-center">Please login into your Seller's account or Register a new account.</h5>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="messageContainer"></div>

{{-- Post modal (keep your existing markup; only adjust file input name if needed) --}}
{{-- ... your #blogpostModal stays as-is, but recommended: name="social_buzz_file" instead of profile_pic for clarity --}}

@include('frontend.talent.login')
<a class="scroll-top-arrow" href="javascript:void(0);" style="display:inline;"><i class="ti-arrow-up"></i></a>
@endsection

{{-- 2026/Vite: move scripts to @push('scripts') and load any libraries through app-v2 where possible --}}
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/emojionearea.min.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('assets/js/emojionearea.min.js') }}" defer></script>

<script>
  // Namespace to avoid global collisions in a high-traffic app.
  window.FS_SocialBuzz = (function () {
    const routes = {
      index: @json(route('social-buzz.index')),
      storeView: @json(route('social-buzz.storeViewcount')),
      storeComments: @json(route('social-buzz.storeComments')),
      storeAward: @json(route('social-buzz.storeAward')),
      storeRider: @json(route('social-buzz.storeRider')),
      reportUser: @json(route('social-buzz.reportUser')),
      adViews: @json(route('social-buzz.add-ad-views')),
      edit: @json(route('edit-scoial-buzz')),
    };

    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    function ajax(options) {
      // Keep jQuery dependency for now to avoid regressions, but centralize calls.
      return $.ajax(Object.assign({
        headers: { 'X-CSRF-TOKEN': csrf }
      }, options));
    }

    function initEmoji() {
      const el = $('#exampleFormControlTextarea1');
      if (el.length && $.fn.emojioneArea) {
        el.emojioneArea({ useSprite: false, pickerPosition: 'top' });
      }
    }

    function bindLoadMore() {
      $(document).on('click', '.show_more', function () {
        const ID = $(this).attr('id');
        const category_id = $(this).data('category');

        $('.show_more').hide();
        $('.loding').show();

        ajax({
          url: routes.index,
          type: 'GET',
          data: { category: category_id, social_buzz_id: ID },
          success: function (response) {
            $('.loding').remove();
            $('#social-buzz-list').append(response.social_buzz);
            $('.show_more').remove();
            if (response.count > 10) {
              $('.pagination-n').append(response.category);
            }
          },
          error: function (error) {
            console.log('error', error);
          }
        });
      });
    }

    function bindViewCountOnHover() {
      // Prefer intersection observer later; hover is noisy for high scale.
      $(document).on('mouseover', '.js-click-video', function () {
        const userId = $('.user_id_check').val();
        const postId = $(this).data('id');
        if (!userId) return;

        ajax({
          type: 'POST',
          url: routes.storeView,
          data: { post_id: postId },
        });
      });
    }

    function commentSave(postId) {
      const comment = $(`textarea#comment_txt${postId}`).val() || '';
      const btn = $(`#social-comment${postId}`);
      btn.prop('disabled', true);

      ajax({
        type: 'POST',
        url: routes.storeComments,
        data: { comment, post_id: postId },
        success: function (response) {
          btn.prop('disabled', false);

          if (response.validation_error) {
            toastr.warning(response.validation_error);
            $(`[id^="comment_txt"]`).css('border-color', '#ff503f');
            return;
          }

          if (response.success) {
            toastr.success(response.success);
            setTimeout(() => window.location.reload(), 1500);
            return;
          }

          if (response.error) toastr.error(response.error);
        },
        error: function () {
          btn.prop('disabled', false);
          toastr.error('Bad Request.');
        }
      });
    }

    function addAward(postId) {
      $('[id^="giveAward"]').modal('hide');

      ajax({
        type: 'POST',
        url: routes.storeAward,
        data: { post_id: postId },
        success: function (response) {
          if (response.validation_error) toastr.warning(response.validation_error);
          if (response.success) {
            toastr.success(response.success);
            setTimeout(() => window.location.reload(), 800);
          }
          if (response.error) toastr.error(response.error);
        },
        error: function () { toastr.error('Bad Request.'); }
      });
    }

    function addRider(postId) {
      $('[id^="ridersModal"]').modal('hide');

      ajax({
        type: 'POST',
        url: routes.storeRider,
        data: { post_id: postId },
        success: function (response) {
          if (response.validation_error) toastr.warning(response.validation_error);
          if (response.status === 200) {
            toastr.success(response.success);
            setTimeout(() => window.location.reload(), 500);
          }
          if (response.error) toastr.error(response.error);
          if (response.info) toastr.info(response.info);
        },
        error: function () { toastr.error('Bad Request.'); }
      });
    }

    function reportUser(postId, userId) {
      $('[id^="reportUser"]').modal('hide');

      ajax({
        type: 'POST',
        url: routes.reportUser,
        data: { post_id: postId, user_id: userId },
        success: function (response) {
          if (response.validation_error) toastr.warning(response.validation_error);
          if (response.success) {
            toastr.success(response.success);
            setTimeout(() => window.location.reload(), 800);
          }
          if (response.error) toastr.error(response.error);
        },
        error: function () { toastr.error('Bad Request.'); }
      });
    }

    function addAdView(adId) {
      ajax({
        type: 'POST',
        url: routes.adViews,
        data: { ad_id: adId }
      });
    }

    function initPostFormLoader() {
      $('#social-buzz-form').on('submit', function () {
        $('#loader-button').show();
        $('.hide-off').hide();
        return true;
      });
    }

    function init() {
      initEmoji();
      bindLoadMore();
      bindViewCountOnHover();
      initPostFormLoader();
    }

    return {
      init,
      commentSave,
      addAward,
      addRider,
      reportUser,
      addAdView,
    };
  })();

  $(document).ready(function () {
    window.FS_SocialBuzz.init();
  });
</script>

{{-- Keep your file preview logic as-is for now; next step is to move it into app-v2 and remove inline styles. --}}
@endpush
