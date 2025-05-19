@extends('layouts.talent')
@section('content')

<!-- Start Banner -->
<style>
   .talent-mall-ban { margin-top: 73px; }
   .nmbar, .top-bg, nav { background-color: rgb(21, 24, 41)!important; }
</style>

<link href="https://fonts.googleapis.com/css?family=Righteous&display=swap" rel="stylesheet">

<section class="talent-mall-ban">
   <h1 class="text-uppercase alt-font text-extra-dark-gray margin-20px-bottom font-weight-700 sm-width-100 xs-width-100 fnd-tlt-hr">
      <img src="/assets/images/f-star.png" class="star" alt="star"> Find The Best Talent Here <img src="/assets/images/f-star.png" class="star" alt="star">
   </h1>

   <div class="container-fluid talent-mall-con-adjust">
      <div class="row">
         <!-- Filters Section -->
         <aside class="col-lg-3 col-md-4 col-sm-4 col-xs-12 fnd-tlt-hr-aside">
            <div class="fnd-tlt-hr-asides">

               <!-- Price Filter -->
               <div class="aside-title mb-2"><span>Filter Price</span></div>
               <input type="range" class="slider_r" id="customRange1" min="0" max="1000" value="0">
               <p>Price: <span id="demo" class="text-danger">0</span></p>

               <!-- Categories Filter -->
               <div class="aside-title mb-4"><span>Categories</span></div>
               <ul class="list-style-6 mb-4">
                  @foreach($catagories as $catagory)
                     <li id="list-checkbox{{$catagory->id}}" class="talent-mall-category d-flex justify-content-between pr-0 @if($id == $catagory->id) custom-active-talent-li @endif">
                        {{ $catagory->name }}
                        <input class="catagoryInputs" type="checkbox" {{$id == $catagory->id ? 'checked':''}} data-cat-id="{{$catagory->id}}">
                     </li>
                  @endforeach
               </ul>

               <!-- Award Rating Filter -->
               <div class="aside-title mb-4"><span>Award Rating</span></div>
               <ul class="list-style-6">
                  @for($stars = 5; $stars >= 1; $stars--)
                  <li class="d-flex justify-content-between pr-0">
                     <span class="trophy-cust">
                        @for($i = 1; $i <= 5; $i++)
                           <i class="fa fa-trophy {{ $i <= $stars ? 'gold' : 'grey' }}"></i>
                        @endfor
                     </span>
                     <input type="checkbox" value="{{$stars}}" data-star="{{$stars}}" class="chech">
                  </li>
                  @endfor
               </ul>
            </div>
         </aside>

         <!-- Talent Listings -->
         <main class="col">
            <div class="row">
               <div class="col-lg-12 fl-data">
                  <div id="talent-mal-list" class="filter-content overflow-hidden">
                     <ul class="portfolio-grid work-3col gutter-medium hover-option6 {{$class ?? ''}}" id="talent_list">

                        @foreach($talents as $talent)
                        <li class="design web photography grid-item wow fadeInUp">
                           <figure>
                              @php
                                 $defaultImage = asset('assets/images/star-logo.png');
                                 $mediaPath = $talent->commercialMedia[0]->image_path ?? $talent->sampleMedia[0]->image_path ?? $defaultImage;
                                 $allowedImages = ['image/jpeg','image/gif','image/png','image/bmp','image/svg+xml'];
                                 $contentType = file_exists(public_path($mediaPath)) ? mime_content_type(public_path($mediaPath)) : null;
                                 $extension = pathinfo($mediaPath, PATHINFO_EXTENSION);
                              @endphp

                              @if(str_starts_with($contentType, 'video'))
                                 <video muted autoplay loop controls>
                                    <source src="{{ asset($mediaPath) }}" type="{{$contentType}}">
                                 </video>
                              @elseif(str_starts_with($contentType, 'audio'))
                                 <audio controls>
                                    <source src="{{ asset($mediaPath) }}" type="{{$contentType}}">
                                 </audio>
                              @elseif(in_array($contentType, $allowedImages))
                                 <a href="javascript:void(0);">
                                    <img src="{{ asset($mediaPath) }}" alt="productInfo">
                                    @foreach($livestream_data_get as $live)
                                       @if($live->user_id == $talent['getUserData']['id'] && $live->status == 1)
                                          <div class="live-badge">Live</div>
                                       @endif
                                    @endforeach
                                 </a>
                              @else
                                 <img src="{{ $defaultImage }}" alt="default image">
                              @endif

                              <figcaption class="bg-white p-3 border border-top-0">
                                 <a href="{{ route('talent.productInfo', $talent->slug) }}">
                                    <span class="pro-tit">{{ Str::limit($talent->title, 32) }}</span>
                                 </a>
                                 <p class="pro-info">{{ Str::limit($talent->product_info, 35) }}</p>
                                 <p class="pro-pri d-flex justify-content-between">
                                    <strong>${{ $talent->price }}</strong>
                                    <a class="pro-more" href="{{ route('talent.productInfo', $talent->slug) }}">View more <i class="fa fa-arrow-right"></i></a>
                                 </p>
                                 <p class="trophy-cust">
                                    @for($i = 1; $i <= 5; $i++)
                                       <i class="fa fa-trophy {{ $talent->get_talent_awards_count >= $i ? 'gold' : 'grey' }}"></i>
                                    @endfor
                                    <span class="cmt-count">({{ $talent->get_talent_awards_count }})</span>
                                 </p>
                              </figcaption>
                           </figure>
                        </li>
                        @endforeach
                     </ul>
                  </div>
               </div>
            </div>
         </main>
      </div>
   </div>
</section>

<a class="scroll-top-arrow" href="javascript:void(0);"><i class="ti-arrow-up"></i></a>
@endsection