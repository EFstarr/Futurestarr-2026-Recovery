{{-- resources/views/frontend/talentmall/index.blade.php (example) --}}
@extends('layouts.talent')

@section('content')
  {{-- 2026 NOTE:
     - No inline JS (moved to Vite module)
     - Read-more toggles use data-attributes (no jQuery)
     - @vite uses app-v2 entry
     - Images use public_path() for file_exists safety
  --}}

  {{-- If this page needs your app-v2 bundle, include it once (prefer in layout). --}}
  {{-- If layout already includes it, remove this line. --}}
  @vite(['resources/js/app-v2.js'])

  <!-- Banner -->
  <section class="wow fadeIn cover-background background-position-top top-space talent-mall"
           style="background-image:url('{{ asset('assets/images/talent-mall.png') }}');">
    <div class="opacity-medium bg-extra-dark-gray"></div>
    <div class="container">
      <div class="row">
        <div class="col-md-12 display-table page-title-large">
          <div class="display-table-cell vertical-align-middle text-center padding-30px-tb">
            <h1 class="alt-font text-white font-weight-600 mb-2">Talent Mall</h1>
            <span class="display-block text-white opacity6 alt-font">Browse and Purchase Talents</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Content -->
  <section class="wow fadeIn pt-5">
    <div class="container">
      <div class="row">

        {{-- Intro copy (Read more / less) --}}
        <div class="col-md-12 xs-padding-15px-lr">
          <div id="section">
            <div class="article text-center">
              <h2>
                Welcome To FutureStarr Browse And Buy
                <span class="line-break">Talents Across The Globe</span>
              </h2>

              <span class="line-design"></span>

              <p>
                Are you looking to purchase and support undiscovered entrepreneurs with amazing talent? Wouldn't it be awesome to see a display of talented people you can browse, shop online, and store it in your personal account to have immediate access to?
                Future Starr - Talent Mall is one of its kind and unique online marketplaces that give buyers a gateway to identify their favorite <strong>model photos</strong>, <strong>music songs</strong>, <strong>educational courses</strong>, <strong>fitness tips</strong>, and more.
                All you need to do is simply select which category best fits your interests and browse through a list of authentic talent that's seeking support to help grow their career.
              </p>

              {{-- hidden content --}}
              <p id="tm-moretext" class="moretext text-center" style="display:none;">
                Through our platform, you can shop for the best talent on the internet or make money through promotion.
                <a href="{{ route('register') }}" title="register">Sign up</a> with
                <a href="{{ route('home') }}" title="futurestarr">Future Starr</a>
                and start your online shopping today or boost up your reputation among your followers.
                Future Starr's goal is to make sure we provide the best local talent across the globe.
              </p>
            </div>

            <div class="text-center">
              <a href="javascript:void(0)"
                 class="moreless-button"
                 data-moreless
                 data-target="tm-moretext">Read more</a>
            </div>
          </div>
        </div>

        {{-- Category grid --}}
        <div class="col-md-12 no-padding xs-padding-15px-lr mt-5">
          <div class="filter-content overflow-hidden talent-mall">
            <ul class="portfolio-grid portfolio-metro-grid work-2col hover-option5 gutter-large talent-mall-grid">
              <li class="grid-sizer"></li>

              @foreach($catagories as $catagory)
                @php
                  $catImg = $catagory->catagory_image_path ?? null;
                  $catImgExists = $catImg ? file_exists(public_path($catImg)) : false;
                  $catImgSrc = $catImgExists ? asset($catImg) : asset('assets/images/talent-mall/no_image-200x200.jpg');

                  // Unique ids for toggle blocks (avoid name-based ids)
                  $descId = 'cat-desc-' . $catagory->id;
                @endphp

                <li class="grid-item web advertising wow zoomIn tallent-mall">
                  <a href="{{ route('talent.show', $catagory->slug) }}">
                    <figure>
                      <div class="portfolio-img talent-mall-port">
                        <img
                          title="category of futurestarr"
                          src="{{ $catImgSrc }}"
                          alt="{{ $catagory->category_alt ?? e($catagory->name) }}"
                          loading="lazy"
                          decoding="async"
                        />
                      </div>

                      <figcaption>
                        <div class="portfolio-hover-main text-center">
                          <div class="portfolio-hover-box vertical-align-middle">
                            <div class="portfolio-hover-content position-relative last-paragraph-no-margin">
                              <div class="bg-deep-pink center-col separator-line-horrizontal-medium-light2 position-relative"></div>
                              <span class="font-weight-600 letter-spacing-1 alt-font text-white text-uppercase margin-5px-bottom display-block">
                                {{ $catagory->name }}
                              </span>
                            </div>
                          </div>
                        </div>
                      </figcaption>
                    </figure>
                  </a>

                  {{-- More info block --}}
                  <div class="mt-2">
                    <div class="author-article">
                      <p id="{{ $descId }}" class="author-moretext" style="display:none;">
                        {!! $catagory->category_read !!}
                      </p>
                    </div>

                    <a href="javascript:void(0)"
                       class="authors-moreless-button"
                       data-moreless
                       data-target="{{ $descId }}">More Info</a>
                  </div>
                </li>
              @endforeach

            </ul>
          </div>
        </div>

      </div>
    </div>
  </section>

  <a class="scroll-top-arrow" href="javascript:void(0);" style="display:inline;">
    <i class="ti-arrow-up"></i>
  </a>
@endsection
