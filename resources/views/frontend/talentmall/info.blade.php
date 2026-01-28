@extends('layouts.talent')

@section('content')

{{-- Page-scoped Vite modules (NO inline JS) --}}
<div
    data-module="talent-grid"
    data-filter-endpoint="{{ route('talent.show') }}"
    data-loadmore-endpoint="{{ route('show.more.talent') }}"
    data-ws-url="wss://futurestarr.com:3002"
></div>

<div data-module="talent-mall"></div>

<section class="talent-mall-ban">
    <h1 class="talent-mall-title">
        <img src="/assets/images/f-star.png" class="star" alt="star">
        Find The Best Talent Here
        <img src="/assets/images/f-star.png" class="star" alt="star">
    </h1>

    <div class="container-fluid talent-mall-con-adjust">
        <div class="row">

            {{-- FILTERS --}}
            <aside class="col-lg-3 col-md-4 col-sm-4 fnd-tlt-hr-aside">
                <div class="fnd-tlt-hr-asides">

                    <div class="aside-title">Filter Price</div>
                    <input type="range" min="0" max="1000" value="0" data-price-range>
                    <p>Price: <span class="text-danger" data-price-output>0</span></p>

                    <div class="aside-title mt-4">Categories</div>
                    <ul class="list-style-6">
                        @foreach($catagories as $catagory)
                            <li id="list-checkbox{{ $catagory->id }}"
                                class="talent-mall-category {{ $id == $catagory->id ? 'custom-active-talent-li' : '' }}">
                                {{ $catagory->name }}
                                <input
                                    type="checkbox"
                                    data-filter-cat
                                    data-cat-id="{{ $catagory->id }}"
                                    {{ $id == $catagory->id ? 'checked' : '' }}
                                >
                            </li>
                        @endforeach
                    </ul>

                    <div class="aside-title mt-4">Award Rating</div>
                    <ul class="list-style-6">
                        @for($s = 5; $s >= 1; $s--)
                            <li>
                                <span class="trophy-cust">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fa fa-trophy {{ $i <= $s ? 'gold' : 'grey' }}"></i>
                                    @endfor
                                </span>
                                <input type="checkbox" data-filter-star data-star="{{ $s }}">
                            </li>
                        @endfor
                    </ul>

                </div>
            </aside>

            {{-- TALENT GRID --}}
            <main class="col">
                <ul id="talent_list"
                    class="portfolio-grid work-3col gutter-medium hover-option6 {{ count($talents) ? '' : 'talent_list' }}">

                    @foreach($talents as $talent)
                        @php
                            $userId = data_get($talent,'getUserData.id');
                            $media = data_get($talent,'commercialMedia.0.image_path');
                            $ext = $media ? strtolower(pathinfo($media, PATHINFO_EXTENSION)) : null;

                            $isLive = collect($livestream_data_get)
                                ->first(fn($l)=>$l->user_id==$userId && $l->status==1);

                            $image = 'assets/images/star-logo.png';
                            if ($media && in_array($ext,['jpg','jpeg','png']) && file_exists(public_path($media))) {
                                $image = $media;
                            }
                        @endphp

                        <li class="grid-item"
                            @if($isLive) data-live="1" data-user-id="{{ $userId }}" @endif>

                            <figure>

                                {{-- MEDIA --}}
                                @if(in_array($ext,['mp4','ogv','mkv']))
                                    <video autoplay muted loop playsinline controls>
                                        <source src="{{ asset($media) }}">
                                    </video>

                                @elseif(in_array($ext,['mp3','mpeg']))
                                    <audio controls>
                                        <source src="{{ asset($media) }}">
                                    </audio>

                                @else
                                    <img src="{{ asset($image) }}"
                                         loading="lazy"
                                         decoding="async"
                                         class="optional_video_live{{ $userId }}">

                                    @if($isLive)
                                        <div class="user_live{{ $userId }}">Live</div>
                                        <video class="fs-remote-video remote-video-stream-view{{ $userId }}"
                                               autoplay playsinline></video>
                                    @endif
                                @endif

                                {{-- META --}}
                                <figcaption>
                                    <a href="{{ route('talent.productInfo',$talent->slug) }}">
                                        <span class="pro-tit">{{ Str::limit($talent->title,32) }}</span>
                                    </a>

                                    <p class="pro-info">{{ Str::limit($talent->product_info,35) }}</p>

                                    <p class="pro-pri">
                                        <strong>${{ $talent->price }}</strong>
                                        <a href="{{ route('talent.productInfo',$talent->slug) }}">
                                            View more →
                                        </a>
                                    </p>

                                    <p class="trophy-cust">
                                        @for($i=1;$i<=5;$i++)
                                            <i class="fa fa-trophy {{ $talent->get_talent_awards_count >= $i ? 'gold':'grey' }}"></i>
                                        @endfor
                                        ({{ $talent->get_talent_awards_count }})
                                    </p>

                                    {{-- READ MORE --}}
                                    <a data-moreless
                                       data-target="desc{{ $talent->id }}"
                                       data-label-collapsed="Read more"
                                       data-label-expanded="Read less">
                                        Read more
                                    </a>

                                    <p id="desc{{ $talent->id }}" hidden data-expanded="0">
                                        {{ $talent->product_info }}
                                    </p>

                                </figcaption>
                            </figure>
                        </li>
                    @endforeach
                </ul>

                {{-- LOAD MORE --}}
                @if(count($totalCount) > count($talents))
                    <div class="pagination">
                        <a data-action="load-more"
                           id="{{ $talents->last()->id }}"
                           class="btn btn-success">
                            Show more
                        </a>
                        <span data-loading hidden>Loading…</span>
                    </div>
                @endif
            </main>

        </div>
    </div>
</section>

@endsection
