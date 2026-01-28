@extends('layouts.talent')

@section('content')
{{-- Talent Mall (Vite app-v2 / page-scoped modules) --}}

{{-- Module hooks (no inline JS) --}}
<div data-module="talent-mall"></div>
<div
  data-module="talent-grid"
  data-filter-endpoint="{{ route('talent.show') }}"
  data-loadmore-endpoint="{{ route('show.more.talent') }}"
  data-ws-url="wss://futurestarr.com:3002"
></div>

{{-- NOTE (2026 cleanup):
 - Move the old <style> block + Google Font import into resources/css/app-v2.css
 - Do NOT leave inline <script> in Blade.
--}}

<section class="talent-mall-ban">
  <h1 class="text-uppercase alt-font text-extra-dark-gray margin-20px-bottom font-weight-700 sm-width-100 xs-width-100 fnd-tlt-hr">
    <img src="/assets/images/f-star.png" class="star" alt="star">
    Find The Best Talent Here
    <img src="/assets/images/f-star.png" class="star" alt="star">
  </h1>

  <div class="container-fluid talent-mall-con-adjust">
    <div class="row">
      {{-- Left Filters --}}
      <aside class="col-lg-3 col-md-4 col-sm-4 col-xs-12 fnd-tlt-hr-aside">
        <div class="col-sm-12 fnd-tlt-hr-asides">

          {{-- Filter Price --}}
          <div class="text-extra-dark-gray text-uppercase font-weight-600 text-small aside-title mb-2">
            <span>Filter Price</span>
          </div>

          <input
            type="range"
            class="slider_r"
            id="customRange1"
            name="price"
            min="0"
            max="1000"
            value="0"
            data-price-range
          >

          <p>Price: <span id="demo" class="text-danger" data-price-output>0</span></p>

          {{-- Categories --}}
          <div class="text-extra-dark-gray text-uppercase font-weight-600 text-small aside-title mb-4">
            <span>Categories</span>
          </div>

          <ul class="list-style-6 text-small text-left mb-4">
            @foreach($catagories as $catagory)
              @php $checked = $id == $catagory->id ? 'checked' : ''; @endphp

              <li
                id="list-checkbox{{ $catagory->id }}"
                class="talent-mall-category d-flex justify-content-between align-items-center pr-0 @if($id == $catagory->id)custom-active-talent-li @endif"
              >
                {{ $catagory->name }}

                <input
                  class="w-auto mb-0 catagoryInputs"
                  {{ $checked }}
                  type="checkbox"
                  name="catagories[]"
                  data-cat-id="{{ $catagory->id }}"
                  id="checkbox{{ $catagory->id }}"
                  value="{{ $catagory->id }}"
                  data-filter-cat
                >
              </li>
            @endforeach
          </ul>

          {{-- Award Rating --}}
          <div class="text-extra-dark-gray text-uppercase font-weight-600 text-small aside-title mb-4">
            <span>Award Rating</span>
          </div>

          <ul class="list-style-6 text-small">
            @for($s = 5; $s >= 1; $s--)
              <li class="d-flex justify-content-between align-items-center pr-0 @if($s === 5) awdli @endif">
                <span class="trophy-cust">
                  @for($i=1; $i<=5; $i++)
                    <i class="fa fa-trophy {{ $i <= $s ? 'gold' : 'grey' }}" aria-hidden="true"></i>
                  @endfor
                </span>

                <input
                  type="checkbox"
                  value="{{ $s }}"
                  id="star-check{{ $s }}"
                  data-star="{{ $s }}"
                  class="w-auto mb-0"
                  data-filter-star
                >
              </li>
            @endfor
          </ul>

        </div>
      </aside>

      {{-- Main --}}
      @php $class = count($talents) === 0 ? 'talent_list' : ''; @endphp

      <main class="col">
        <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 xs-padding-15px-lr fl-data">
            <div class="col-sm-12">
              <div id="talent-mal-list" class="filter-content overflow-hidden">

                <ul class="portfolio-grid work-3col gutter-medium hover-option6 lightbox-portfolio {{ $class }}" id="talent_list">
                  @foreach($talents as $talent)

                    @php
                      $userId = data_get($talent, 'getUserData.id');
                      $mediaPath = data_get($talent, 'commercialMedia.0.image_path');
                      $ext = $mediaPath ? strtolower(pathinfo($mediaPath, PATHINFO_EXTENSION)) : null;

                      // Live detection
                      $isLive = false;
                      foreach($livestream_data_get as $ls) {
                        if ((int)$ls->user_id === (int)$userId && (int)$ls->status === 1) { $isLive = true; break; }
                      }

                      // Safe image fallback
                      $image = 'assets/images/star-logo.png';
                      if ($mediaPath && in_array($ext, ['png','jpg','jpeg'])) {
                        $publicCandidate = public_path($mediaPath);
                        $image = file_exists($publicCandidate) ? $mediaPath : $image;
                      }
                    @endphp

                    <li
                      class="design web photography grid-item wow fadeInUp last-paragraph-no-margin"
                      @if($isLive)
                        data-live="1"
                        data-user-id="{{ $userId }}"
                      @endif
                    >
                      <figure>

                        {{-- Commercial media --}}
                        @if($mediaPath)

                          @if(in_array($ext, ['mp4','ogv','mkv']))
                            <video muted autoplay loop playsinline controls>
                              <source src="{{ asset($mediaPath) }}" type="{{ $ext === 'mkv' ? 'video/x-matroska' : 'video/'.$ext }}">
                              Your browser does not support HTML5 video.
                            </video>

                          @elseif(in_array($ext, ['mp3','mpeg']))
                            <video muted autoplay loop playsinline controls poster="{{ asset('assets/images/talent-mall/audio-bg.png') }}">
                              <source src="{{ asset($mediaPath) }}" type="audio/mpeg">
                              Your browser does not support HTML5 audio.
                            </video>

                          @elseif(in_array($ext, ['png','jpg','jpeg']))
                            <a href="javascript:void(0);" class="cursor">
                              <img
                                class="optional_video_live{{ $userId }}"
                                alt="productInfo"
                                src="{{ asset($image) }}"
                                loading="lazy"
                                decoding="async"
                              />

                              @if($isLive)
                                <div class="user_live{{ $userId }}" style="display:none; position:absolute; padding:0 6px; background:#ef174f; border-radius:2px; text-transform:uppercase; left:5px; top:5px; color:#fff; font-weight:600;">
                                  Live
                                </div>

                                <video class="fs-remote-video remote-video-stream-view{{ $userId }}" autoplay playsinline></video>

                                {{-- Keep hidden inputs only if backend still depends on them.
                                   The JS module can also use data-live/data-user-id instead. --}}
                                <input type="hidden" value="{{ $userId }}" class="live_page_userid">
                              @endif
                            </a>
                          @endif

                        {{-- Sample media fallback --}}
                        @elseif(!empty($talent->sampleMedia[0]->image_path))
                          @php
                            $samplePath = $talent->sampleMedia[0]->image_path;
                            $samplePublic = public_path($samplePath);
                            $imagePath = file_exists($samplePublic) ? $samplePath : 'assets/images/star-logo.png';
                          @endphp

                          <div class="portfolio-img bg-extra-dark-gray position-relative text-center overflow-hidden border border-bottom-0">
                            <a href="javascript:void(0);" class="cursor">
                              <img src="{{ asset($imagePath) }}" alt="productInfo" loading="lazy" decoding="async">
                            </a>
                          </div>

                        @else
                          <div class="portfolio-img bg-extra-dark-gray position-relative text-center overflow-hidden border border-bottom-0">
                            <a href="javascript:void(0);" class="cursor">
                              <img src="{{ asset('assets/images/star-logo.png') }}" alt="logo" loading="lazy" decoding="async">
                            </a>
                          </div>
                        @endif

                        <figcaption class="bg-white p-3 border border-top-0">
                          <div class="portfolio-hover-main">
                            <div class="portfolio-hover-box">
                              <div class="portfolio-hover-content position-relative text-left">
                                <a href="{{ route('talent.productInfo', $talent->slug) }}">
                                  <span class="line-height-normal font-weight-600 text-small margin-5px-bottom text-extra-dark-gray display-block pro-tit">
                                    {{ \Illuminate\Support\Str::limit($talent->title, 32) }}
                                  </span>
                                </a>

                                <p class="text-medium-gray text-extra-small mb-0 pro-info">
                                  {{ \Illuminate\Support\Str::limit($talent->product_info, 35) }}
                                </p>

                                <p class="d-flex justify-content-between text-primary pt-1 mt-2 pro-pri">
                                  <strong>${{ $talent->price }}</strong>
                                  <a class="pro-more" href="{{ route('talent.productInfo', $talent->slug) }}">
                                    View more <i class="fa fa-arrow-right" aria-hidden="true"></i>
                                  </a>
                                </p>

                                <p class="trophy-cust">
                                  @for($i=1; $i<=5; $i++)
                                    <i class="fa fa-trophy {{ $talent->get_talent_awards_count >= $i ? 'gold' : 'grey' }}" aria-hidden="true"></i>
                                  @endfor
                                  <span class="cmt-count">({{ $talent->get_talent_awards_count }})</span>

                                  {{-- Read more (no inline JS) --}}
                                  <a
                                    class="moreless-button"
                                    href="javascript:void(0)"
                                    data-moreless
                                    data-kind="readmore"
                                    data-target="moretext{{ $talent->id }}"
                                    data-label-collapsed="Read more"
                                    data-label-expanded="Read less"
                                  >
                                    Read more
                                  </a>

                                  <p
                                    id="moretext{{ $talent->id }}"
                                    class="moretext moretext{{ $talent->id }}"
                                    data-expanded="0"
                                    hidden
                                    style="margin-top:30px; text-align:justify;"
                                  >
                                    {{ $talent->product_info }}
                                  </p>
                                </p>

                              </div>
                            </div>
                          </div>
                        </figcaption>

                      </figure>
                    </li>
                  @endforeach
                </ul>

                <div class="wow fadeInUp mt-5 pagination-row">
                  <div class="pagination text-big text-uppercase d-flex w-100">
                    <div class="pagination">
                      @if(count($totalCount) > 9)
                        @php $index = count($talents) - 1; @endphp
                        <a
                          href="javascript:void(0);"
                          id="{{ $talents[$index]->id }}"
                          class="show_more btn btn-success text-center"
                          title="Load more posts"
                          data-action="load-more"
                        >
                          Show more
                        </a>

                        <span class="loding btn btn-success text-center" style="display:none;" data-loading>
                          <span class="loding_txt">Loading...</span>
                        </span>
                      @endif
                    </div>
                  </div>
                </div>

              </div>
            </div>
          </div>
        </div>
      </main>

    </div>
  </div>
</section>

<a class="scroll-top-arrow" href="javascript:void(0);"><i class="ti-arrow-up"></i></a>
@endsection

{{-- IMPORTANT: remove @section('javascript') entirely for this page. All behavior is now Vite modules. --}}
