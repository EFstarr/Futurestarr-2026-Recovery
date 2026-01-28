@extends('layouts.talent')

@section('title', 'Seller Dashboard | FutureStarr')

@section('content')
@vite([
  'resources/css/pages/seller-dashboard.css',
  'resources/js/pages/seller-dashboard.js'
])

<div id="seller-header">
  <div id="sub-header" class="container-fluid">
    <div class="row">
      <div class="col-sm-12 top-cls top-cls-l"></div>
    </div>
  </div>
</div>

<section class="buyer-con-section fs-seller-dashboard">
  <div class="container">
    <div class="row">
      @include('frontend.sidebar.seller')

      <div class="col-md-8 col-sm-8 col-xs-12 seller-graph-sec">
        <div class="fs-page-head">
          <h1 class="fs-page-title">Dashboard</h1>
          <p class="fs-page-subtitle">Manage products, messages, promotions, and commercial ads.</p>
        </div>

        @php
          // Single source of truth for dashboard tiles (pre-Inertia friendly)
          $tiles = [
            [
              'title' => 'Sales',
              'route' => 'seller.seller-sale',
              'img'   => 'assets/images/seller/sales.jpg',
              'alt'   => 'Sales',
            ],
            [
              'title' => 'Upload Product',
              'route' => 'seller.add-product',
              'img'   => 'assets/images/seller/upload.jpg',
              'alt'   => 'Upload Product',
            ],
            [
              'title' => 'Purchase Commercial Ads',
              'route' => 'seller.commercialAds',
              'img'   => 'assets/images/seller/comercial-add.jpg',
              'alt'   => 'Purchase Commercial Ads',
            ],
            [
              'title' => 'Messages',
              'route' => 'seller.chatMessagees',
              'img'   => 'assets/images/seller/message.jpg',
              'alt'   => 'Messages',
            ],
            [
              'title' => 'My Products',
              'route' => 'seller.my-product',
              'img'   => 'assets/images/seller/myproduct.jpg',
              'alt'   => 'My Products',
            ],
            [
              'title' => 'Promote Products',
              'route' => 'seller.promote-product',
              'img'   => 'assets/images/seller/promoteproduct.jpg',
              'alt'   => 'Promote Products',
            ],
            [
              'title' => 'Commercial Ads Dashboard',
              'route' => 'seller.commercial-ads-dashboard',
              'img'   => 'assets/images/seller/commercial-dashboard.png',
              'alt'   => 'Commercial Ads Dashboard',
            ],
            [
              'title' => 'Deleted Products',
              'route' => 'seller.my-deleted-product',
              'img'   => 'assets/images/seller/commercial-dashboard.png',
              'alt'   => 'Deleted Products',
            ],
            [
              'title' => 'Service',
              'route' => 'seller.service-seller-create',
              'img'   => 'assets/images/seller/Services.png',
              'alt'   => 'Service',
            ],
            [
              'title' => 'Press Release',
              'route' => 'seller.press-realease-create',
              'img'   => 'assets/images/seller/Press_Release_tab.png',
              'alt'   => 'Press Release',
            ],
          ];
        @endphp

        <div class="row fs-tiles">
          @foreach($tiles as $tile)
            <div class="col-sm-4">
              <a
                class="fs-tile"
                href="{{ route($tile['route']) }}"
                aria-label="{{ $tile['title'] }}"
                data-analytics="seller-dashboard-tile"
                data-tile="{{ Str::slug($tile['title']) }}"
              >
                <div class="fs-tile-media">
                  <img
                    class="fs-tile-img"
                    src="{{ asset($tile['img']) }}"
                    alt="{{ $tile['alt'] }}"
                    loading="lazy"
                    decoding="async"
                  >
                </div>
                <div class="fs-tile-body">
                  <h2 class="fs-tile-title">{{ $tile['title'] }}</h2>
                </div>
              </a>
            </div>
          @endforeach
        </div>

      </div>
    </div>
  </div>
</section>

@include('frontend.talent.login')

<a class="scroll-top-arrow" href="javascript:void(0);" aria-label="Scroll to top">
  <i class="ti-arrow-up" aria-hidden="true"></i>
</a>
@endsection
