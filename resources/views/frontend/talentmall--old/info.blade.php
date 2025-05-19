@extends('layouts.talent')
@section('content')

<!-- Start Banner -->
<section class="wow fadeIn cover-background background-position-top top-space">
    <img src="{{ asset($category['catagory_image_path'] ?? 'assets/images/homepage-5-slider-img-2.jpg') }}" width="100%" alt="Banner" />
    <div class="opacity-medium"></div>
</section>
<!-- End Banner -->

<!-- Start Content -->
<link href="https://fonts.googleapis.com/css?family=Righteous&display=swap" rel="stylesheet">

<section class="talent-mall-ban">
    <h1 class="text-uppercase alt-font text-extra-dark-gray margin-20px-bottom font-weight-700 sm-width-100 xs-width-100 fnd-tlt-hr">
        <img src="/assets/images/f-star.png" class="star" alt="star"> Find The Best Talent Here <img src="/assets/images/f-star.png" class="star" alt="american dream mall">
    </h1>

    <div class="container-fluid talent-mall-con-adjust">
        <div class="row">
            <!-- Left Side (Filters) -->
            <aside class="col-lg-3 col-md-4 col-sm-4 col-xs-12 fnd-tlt-hr-aside">
                <div class="fnd-tlt-hr-asides">

                    <!-- Price Filter -->
                    <div class="aside-title mb-2">
                        <span>Filter Price</span>
                    </div>
                    <input type="range" class="slider_r" id="customRange1" min="0" max="1000" value="0">
                    <p>Price: <span id="demo" class="text-danger">0</span></p>

                    <script>
                        const slider = document.getElementById("customRange1");
                        const output = document.getElementById("demo");
                        output.innerHTML = slider.value;
                        slider.oninput = function() {
                            output.innerHTML = this.value;
                        }
                    </script>

                    <!-- Categories Filter -->
                    <div class="aside-title mb-4"><span>Categories</span></div>
                    <ul class="list-style-6 mb-4">
                        @foreach($catagories as $catagory)
                            <li id="list-checkbox{{$catagory->id}}" class="talent-mall-category d-flex justify-content-between pr-0 @if($id == $catagory->id) custom-disabled disabled @endif">
                                {{ $catagory->name }}
                                <input class="catagoryInputs" type="checkbox" {{$id == $catagory->id ? 'checked' : ''}} data-cat-id="{{$catagory->id}}">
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

            <!-- Right Side (Talent Listings) -->
            <main class="col">
                <div class="row">
                    <div class="col-12 xs-padding-15px-lr">
                        <div id="talent-mal-list" class="filter-content overflow-hidden">
                            <ul class="portfolio-grid work-3col gutter-medium hover-option6 {{$class ?? ''}}" id="talent_list">

                                @forelse($talents as $talent)
                                    @php
                                        $defaultImage = 'assets/images/star-logo.png';
                                        $mediaPath = $talent->commercialMedia[0]->image_path ?? $talent->sampleMedia[0]->image_path ?? $defaultImage;
                                        $extension = strtolower(pathinfo($mediaPath, PATHINFO_EXTENSION));
                                        $allowedVideoTypes = ['mp4', 'ogv', 'mkv'];
                                        $allowedAudioTypes = ['mp3', 'mpeg'];
                                        $allowedImageTypes = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'svg'];
                                    @endphp

                                    <li class="design web photography grid-item wow fadeInUp">
                                        <figure>
                                            @if(in_array($extension, $allowedVideoTypes))
                                                <video controls poster="{{ asset('assets/images/talent-mall/audio-bg.png') }}">
                                                    <source src="{{ asset($mediaPath) }}" type="video/{{ $extension === 'mkv' ? 'x-matroska' : $extension }}">
                                                    Your browser does not support HTML5 video.
                                                </video>
                                            @elseif(in_array($extension, $allowedAudioTypes))
                                                <audio controls>
                                                    <source src="{{ asset($mediaPath) }}" type="audio/{{ $extension }}">
                                                    Your browser does not support HTML5 audio.
                                                </audio>
                                            @elseif(in_array($extension, $allowedImageTypes))
                                                <img src="{{ asset($mediaPath) }}" alt="productInfo">
                                            @else
                                                <img src="{{ asset($defaultImage) }}" alt="default image">
                                            @endif

                                            <figcaption class="bg-white p-3 border border-top-0">
                                                <a href="{{ route('talent.productInfo', $talent->slug) }}">
                                                    <span class="pro-tit">{{$talent->title}}</span>
                                                </a>
                                                <p class="pro-info">{{ Str::limit($talent->product_info, 35) }}</p>
                                                <p class="pro-pri"><strong>${{$talent->price}}</strong>
                                                    <a class="pro-more" href="{{ route('talent.productInfo', $talent->slug) }}">View more <i class="fa fa-arrow-right"></i></a>
                                                </p>
                                            </figcaption>
                                        </figure>
                                    </li>
                                @empty
                                    <li>No products found.</li>
                                @endforelse
                            </ul>

                            <div class="pagination-row wow fadeInUp mt-5">
                                <div class="pagination d-flex w-100">
                                    {!! $talents->render() !!}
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
