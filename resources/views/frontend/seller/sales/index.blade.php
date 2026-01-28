{{-- resources/views/seller/sales/index.blade.php (2026 Vite+Ziggy+Inertia hybrid safe) --}}
@extends('layouts.talent')

@push('head')
<style>
  /* NOTE: move into app-v2.css when convenient */
  .seller-graph-sec h1 { margin: 0 0 15px 0; }
  .seller-dpt {
    background: #fff;
    border: 1px solid rgba(0,0,0,.06);
    border-radius: 10px;
    padding: 16px;
    margin-bottom: 18px;
  }
  .seller-dpt h4 {
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin: 0 0 10px 0;
    font-weight: 600;
  }
  .seller-dpt h4 span { font-weight: 700; }
  .img-graph { display:flex; justify-content:center; }
  .img-graph img { max-width: 140px; height: auto; }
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

<section class="buyer-con-section">
  <div class="container">
    <div class="row">
      @include('frontend.sidebar.seller')

      <div class="col-md-8 col-sm-8 col-xs-12 seller-graph-sec">
        <div class="row">
          <div class="col-md-6">
            <h1 class="text-left">Sales</h1>
          </div>
          <div class="col-md-6">
            <a href="{{ route('seller.index') }}" class="pull-right back-btn seller-graph-back-btn" title="Go Back">
              <i class="ti-arrow-left" aria-hidden="true"></i>
            </a>
          </div>
        </div>

        @php
          // Hardening: avoid undefined index notices and keep view safe
          $dailySales = $saleInformation['dailySales'] ?? [];
          $downloads = $saleInformation['downloads'] ?? [];

          $dailyRevenue = $saleInformation['dailyRevenue'] ?? 0;
          $totalRevenue = $saleInformation['totalRevenue'] ?? 0;

          // Optional: ensure numeric formatting
          $dailyRevenueFmt = is_numeric($dailyRevenue) ? number_format((float)$dailyRevenue, 2) : $dailyRevenue;
          $totalRevenueFmt = is_numeric($totalRevenue) ? number_format((float)$totalRevenue, 2) : $totalRevenue;
        @endphp

        <div class="row">
          <div class="col-md-6 col-sm-6">
            <div class="seller-dpt">
              <h4>Daily Sales <span>{{ is_countable($dailySales) ? count($dailySales) : 0 }}</span></h4>
              <div class="img-graph">
                <img alt="daily sales" src="{{ asset('assets/images/seller/circle-graph.png') }}" loading="lazy" decoding="async">
              </div>
            </div>
          </div>

          <div class="col-md-6 col-sm-6">
            <div class="seller-dpt">
              <h4>Today’s Revenue <span>${{ $dailyRevenueFmt }}</span></h4>
              <div class="img-graph">
                <img alt="success graph" src="{{ asset('assets/images/seller/succes-graph.png') }}" loading="lazy" decoding="async">
              </div>
            </div>
          </div>

          <div class="col-md-6 col-sm-6">
            <div class="seller-dpt">
              <h4>Download <span>{{ is_countable($downloads) ? count($downloads) : 0 }}</span></h4>
              <div class="img-graph">
                <img alt="cloud graph" src="{{ asset('assets/images/seller/cloud-graph.png') }}" loading="lazy" decoding="async">
              </div>
            </div>
          </div>

          <div class="col-md-6 col-sm-6">
            <div class="seller-dpt">
              <h4>Total Revenue <span>${{ $totalRevenueFmt }}</span></h4>
              <div class="img-graph">
                <img alt="currency graph" src="{{ asset('assets/images/seller/cuurrency-graph.png') }}" loading="lazy" decoding="async">
              </div>
            </div>
          </div>
        </div>

        {{-- Future-ready (optional, not required now):
             Replace static graph images with a real chart (Chart.js/ECharts) loaded via app-v2.js.
             Keep it conditional and light to preserve scale. --}}
      </div>
    </div>
  </div>
</section>

@include('frontend.talent.login')
<a class="scroll-top-arrow" href="javascript:void(0);"><i class="ti-arrow-up"></i></a>
@endsection

{{-- REQUIRED in layouts.talent.blade.php (ONLY place @vite should exist):
@routes
@vite(['resources/css/app-v2.css','resources/js/app-v2.js'])
@stack('head')
...
@stack('scripts')
--}}
