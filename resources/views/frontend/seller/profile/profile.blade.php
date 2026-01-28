{{-- resources/views/seller/profile/show.blade.php (2026 Vite+Ziggy+Inertia hybrid safe) --}}
@extends('layouts.talent')

@push('head')
<style>
  /* NOTE: move into app-v2.css when convenient */
  .bg-border{
    border:2px dashed dimgrey;
    width:96%;
    margin-top:45px;
    border-radius:10px;
  }
  .seller-profile{ padding:25px 0!important; }
  .seller-profile p{ color:#333!important; font-weight:400!important; font-size:14px!important; }
  .seller-profile h2{ text-align:center; padding:15px!important; margin:0!important; text-transform:uppercase!important; }
  .seller-profile h3{ color:#000!important; }

  .up-img{ text-align:center; padding:15px; }
  i.fa.fa-camera{ font-size:35px; padding-top:25px; color:#DBCFE3!important; }
  .buyer-banner-sec .banner-heading span{ font-style:normal!important; font-weight:300!important; color:#DBCFE3!important; }

  .seller_data_left, .seller_data_right{ padding-top:1rem; padding-bottom:1rem; }
  .seller_data_right h3{ text-align:left; }
  .seller_data_left{ text-align:left; }
  .seller_data_left img{
    border-radius:50%;
    object-fit:cover;
    object-position:center;
    max-width:200px!important;
    height:200px;
    margin:5px 0 0 60px;
  }
  .seller_data_left h4{ text-align:left; padding:5px 0 0 0!important; margin:0!important; }
  .seller_data_right h4{ text-align:right; padding:5px 0 0 0!important; margin:0!important; }

  .seller_data_right h5{
    text-align:center;
    margin:0!important;
    position:relative;
    color:#DBCFE3;
    font-weight:normal!important;
    border:2px dashed dimgrey;
    border-radius:10px;
    width:95%;
    margin-top:19px!important;
    margin-left:15px!important;
    padding:92px 0 100px 0!important;
  }
  .seller_data_right .round-rect{
    position:absolute;
    width:95%;
    height:290px;
  }
  .seller_data_right i.fa.fa-video-camera{ color:#DBCFE3; font-size:35px; }

  ul.seller_data_left_ul, ul.second_seller_data_left_ul{ width:100%; margin-left:35px!important; padding-left:0; margin-bottom:0; }
  li.seller_data_left_li, li.second_seller_data_left_li{ width:20%; display:inline-block; text-align:center; }

  .join_date{ margin-left:90px; }

  .bio_info{ padding-top:50px; margin-bottom:50px; }
  .bio_info h3{ padding-bottom:20px; }
  .bio_info p{ padding-bottom:50px; text-align:left; }

  .msgme{
    color:#fff!important;
    font-size:17px!important;
    text-transform:capitalize!important;
    padding:10px 30px!important;
    border-radius:5px!important;
  }
  .rd{
    border:1px solid #ff503f!important;
    background:#fff!important;
    color:#ff503f!important;
    font-size:17px!important;
    text-transform:capitalize!important;
    padding:10px 30px!important;
    border-radius:5px!important;
    margin-left:25px;
  }

  /* Slider styles (legacy) */
  .demo{ width:100%; height:auto; object-fit:cover; }
  #lightSlider3{ height:auto!important; }
  #lightSlider3 li{ width:23.2%; display:inline-block; margin-left:10px; }
  #lightSlider3 img{ display:block; height:auto; max-width:100%; }

  /* Pager */
  .lSSlideOuter .lSPager.lSpg > li.active a{ background:#FE0034; }
  .lSSlideOuter .lSPager.lSpg > li a{ background:#cc8c99; }
  .lSSlideOuter .lSPager.lSpg > li{ margin-right:0; }
  ul.lSPager.lSpg > li{ margin-top:15px; text-align:center; cursor:pointer; display:inline-block; padding:0 5px; float:none; }
  ul.lSPager.lSpg{ margin-top:5px; display:block; float:left; width:100%; text-align:center; }

  ul{ list-style:none outside none; padding-left:0; margin-bottom:0; }
  li{ display:block; margin-right:6px; cursor:pointer; }

  @media (max-width: 767px){
    .seller_data_left{ text-align:center; }
    .seller_data_left img{ margin:0; }
    .seller_data_left h3{ text-align:center; margin-left:0; }
    .join_date{ margin-left:0; text-align:center; }
    li.seller_data_left_li, li.second_seller_data_left_li{ width:100%; }
    ul.seller_data_left_ul, ul.second_seller_data_left_ul{ margin-left:5px!important; }
    button.btn.btn-primary.msgme{ width:100%; margin-bottom:20px; }
    a.btn.btn-primary.rd{ width:100%; margin:0; }
    #lightSlider3 li{ width:100%; margin-left:5px; }
    #lightSlider3 img{ width:100%!important; }
  }

  @media (min-width:768px) and (max-width:1200px){
    .seller_data_left{ text-align:center; }
    .seller_data_left img{ margin:0; }
    .seller_data_left h3{ text-align:center; margin-left:0; }
    .join_date{ margin-left:0; text-align:center; }
    li.seller_data_left_li{ width:100%; }
    ul.second_seller_data_left_ul{ margin-left:-35px!important; }
    li.second_seller_data_left_li{ width:100%; }
    #lightSlider3 li{ width:100%; margin-left:5px; }
    #lightSlider3 img{ width:100%; max-width:100%; }
  }
</style>
@endpush

@section('content')
<section class="wow fadeIn cover-background buyer-banner-sec socail-buzz background-position-top top-space"
         style="background-image:url({{ asset('assets/images/buyer/blue-bg.png') }});">
  <div class="bg-border">
    <div class="container">
      <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12 display-table page-title-large">
          <div class="display-table-cell vertical-align-middle banner-heading text-center" style="padding-top:45px; padding-bottom:45px;">
            <h2 class="text-white"><i class="fa fa-camera" aria-hidden="true"></i><br/></h2>
            <span class="display-block text-white alt-font">Upload your image</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="seller-profile">
  <div class="container">
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">

        <div class="col-md-12 seller_data">
          <div class="col-md-12 col-sm-12 col-xs-12">

            {{-- LEFT --}}
            <div class="col-md-6 col-sm-6 col-xs-12 seller_data_left">
              {{-- Replace hardcoded assets with dynamic data when available --}}
              <img src="{{ asset('assets/images/buyer/Layer 13.png') }}" width="250" alt="profileImage">

              <h3 class="pt-3">{{ $seller->name ?? 'Seller' }}</h3>
              <p class="join_date">
                {{ !empty($seller?->created_at) ? $seller->created_at->format('n/j/Y') : '—' }} (Joined)
              </p>

              <ul class="seller_data_left_ul">
                <li class="seller_data_left_li">
                  <i class="fa fa-bar-chart" aria-hidden="true" style="color:red;font-size:20px;"></i><br/>
                  <p>Sales ({{ $sellerStats['sales'] ?? 0 }})</p>
                </li>
                <li style="display:none;" class="seller_data_left_li">
                  <i class="fa fa-envelope" aria-hidden="true" style="color:red;font-size:20px;"></i><br/>
                  <p>Message ({{ $sellerStats['messages'] ?? 0 }})</p>
                </li>
                <li class="seller_data_left_li">
                  <i class="fa fa-trophy" aria-hidden="true" style="color:#f1f10a;font-size:20px;"></i><br/>
                  <p>Awards ({{ $sellerStats['awards'] ?? 0 }})</p>
                </li>
              </ul>

              <ul class="second_seller_data_left_ul">
                <li class="second_seller_data_left_li">
                  <i class="fa fa-motorcycle" aria-hidden="true" style="color:green;font-size:20px;"></i><br/>
                  <p>Riders ({{ $sellerStats['riders'] ?? 0 }})</p>
                </li>
                <li class="second_seller_data_left_li">
                  <i class="fa fa-motorcycle" aria-hidden="true" style="color:blue;font-size:20px;"></i><br/>
                  <p>Following ({{ $sellerStats['following'] ?? 0 }})</p>
                </li>
              </ul>
            </div>

            {{-- RIGHT --}}
            <div class="col-md-6 col-sm-6 col-xs-12 seller_data_right">
              <h3>Video Bio</h3>
              <img src="{{ asset('assets/images/buyer/Rounded Rectangle 2.png') }}" class="round-rect" alt="frame">

              {{-- If you have a real bio video URL, render <video>; else show placeholder --}}
              @if(!empty($seller?->bio_video_url))
                <video width="100%" height="290" controls preload="metadata" style="border-radius:10px;">
                  <source src="{{ $seller->bio_video_url }}" type="video/mp4">
                </video>
              @else
                <h5>
                  <i class="fa fa-video-camera" aria-hidden="true"></i><br/><br/>
                  Upload Video Only
                </h5>
              @endif
            </div>

          </div>

          {{-- Bio --}}
          <div class="col-md-12 col-sm-12 col-xs-12 bio_info">
            <div class="text-center">
              <h3>Bio Info</h3>
              <p>{{ $seller?->bio ?? '—' }}</p>
            </div>

            {{-- Live Products For Sale --}}
            <div class="demo">
              <h3>Live Products For Sale</h3>

              {{-- IMPORTANT: remove inline lightSlider init. Prefer CSS scroll-snap (no plugin, no jQuery). --}}
              <div class="fs-product-strip" id="fsProductStrip" style="display:flex; gap:15px; overflow:auto; scroll-snap-type:x mandatory; padding:0 5px;">
                @forelse(($liveProducts ?? []) as $p)
                  <a href="{{ $p['url'] ?? '#' }}" style="display:block; flex:0 0 auto; width:260px; scroll-snap-align:start; text-decoration:none;">
                    <div class="cards" style="padding:0;">
                      <img src="{{ $p['image'] ?? asset('assets/images/buyer/buyer-profile-banner.jpg') }}" alt="{{ $p['title'] ?? 'Product' }}" style="width:100%; border-radius:10px;">
                    </div>
                  </a>
                @empty
                  {{-- fallback placeholders --}}
                  @for($i=0;$i<4;$i++)
                    <div style="flex:0 0 auto; width:260px; scroll-snap-align:start;">
                      <div class="cards"><img src="{{ asset('assets/images/buyer/buyer-profile-banner.jpg') }}" alt="product"></div>
                    </div>
                  @endfor
                @endforelse
              </div>
            </div>

            <div class="p-1">
              <div class="text-center">
                {{-- Wire these to real routes when available --}}
                <a href="{{ route('seller.messages') ?? 'javascript:void(0)' }}" class="btn btn-primary msgme">Message me</a>
                <a href="{{ route('seller.riders') ?? 'javascript:void(0)' }}" class="btn btn-primary rd">
                  <i class="fa fa-motorcycle" aria-hidden="true" style="color:green;"></i> Riders
                </a>
              </div>
            </div>

          </div>

        </div>
      </div>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
/**
 * 2026 stabilization:
 * - Removes dependency on jQuery + lightSlider (common runtime break + heavy).
 * - Uses native horizontal scroll. No script needed; kept as stub for future enhancements.
 *
 * If you later want a richer carousel, implement it as a small Vite module
 * imported from app-v2.js for this page only.
 */
</script>
@endpush

{{-- REQUIRED in layouts.talent.blade.php (ONLY place @vite should exist):
@routes
@vite(['resources/css/app-v2.css','resources/js/app-v2.js'])
@stack('head')
...
@stack('scripts')
--}}
