@extends('layouts.talent')

@push('styles')
<style>
  /*–– your CSS here (exactly as you had it) ––*/
  .hpfs01 { /* … */ }
  /* … */
  @media (max-width:600px){ /* … */ }
  @media (max-width:370px){ /* … */ }
</style>
@endpush

@section('content')
  @php
    use Illuminate\Support\Str;
  @endphp

  <div class="home">

    {{-- HERO VIDEO --}}
    <section class="s1 p-0 parallax mobile-height wow fadeIn hpfs01" data-stellar-background-ratio="0.5">
      <video id="home-slider" muted loop autoplay playsinline>
        <source src="{{ asset('assets/images/homepage-5-slider-img-1.mp4') }}" type="video/mp4">
        Your browser does not support the video.
      </video>
      <div id="videoMessage" class="container position-relative">
        {{-- … your slider text & search form … --}}
      </div>
    </section>

    {{-- FEATURES --}}
    <section class="mrgn wow fadeIn bg-light-cream" style="margin-top:150px">
      {{-- … --}}
    </section>

    {{-- DISCOVER --}}
    <section id="services" class="no-padding wow fadeIn bg-extra-dark-gray hpfs02">
      {{-- … --}}
    </section>

    {{-- GET STARTED --}}
    <section class="wow fadeIn hpfs02">
      {{-- … --}}
    </section>

    {{-- ABOUT & PARALLAX --}}
    <section class="no-padding wow fadeIn xs-text-center hpfs02">
      {{-- … --}}
    </section>

    {{-- MARKETPLACE CATEGORIES --}}
    <section class="bg-extra-dark-gray wow fadeIn hpfs02">
      <div class="container">
        <div class="row">
          @if(!empty($categories) && $categories->count())
            @foreach($categories as $category)
              @php
                $mp4 = str_replace('.gif','.mp4',$category->catagory_image_path);
              @endphp
              <div class="col-sm-6 col-md-4 col-xl-3 mb-4 wow fadeInUp">
                <div class="h-100 blog-post-style1 bg-white text-center">
                  <a href="{{ route('search.index', $category->slug) }}">
                    <video muted loop autoplay>
                      <source src="{{ asset('assets/'.$mp4) }}" type="video/mp4">
                    </video>
                  </a>
                  <div class="post-details p-3">
                    <p class="ovpasstitle">{{ $category->name }}</p>
                    <p>{!! Str::limit(strip_tags($category->catagory_desc), 200) !!}</p>
                  </div>
                </div>
              </div>
            @endforeach
          @else
            <p class="text-center">No categories to show.</p>
          @endif
        </div>
      </div>
    </section>

    {{-- LATEST BLOGS --}}
    <section class="wow fadeIn blog-post-style3">
      <div class="container">
        <div class="text-center mb-5">
          <p class="text-small text-medium-gray">NEWS</p>
          <h2 class="font-weight-700">Latest Blogs</h2>
          <span class="separator-line-horrizontal-medium-light2 bg-deep-pink mx-auto d-block width-100px"></span>
        </div>

        <div class="row">
          @if(isset($blogs) && $blogs->count())
            @foreach($blogs as $blog)
              @php
                $slug = $blog->id . '/' . Str::slug($blog->title);
              @endphp

              <div class="col-md-4 mb-4 wow fadeInUp">
                <div class="blog-post bg-light-gray inner-match-height">
                  <div class="blog-post-images overflow-hidden position-relative">
                    <a href="{{ route('blog.detailed',[ $blog->getBlogCatagories['slug'], $blog->slug ]) }}">
                      <img
                        src="{{ asset($blog->blog_img ?: 'assets/images/default-ad-banner.png') }}"
                        alt="{{ $blog->title }}"
                        loading="lazy"
                      >
                      <div class="blog-hover-icon"><span class="text-extra-large">+</span></div>
                    </a>
                  </div>
                  <div class="post-details p-4 d-flex flex-column">
                    <a
                      href="{{ route('blog.detailed',[ $blog->getBlogCatagories['slug'], $blog->slug ]) }}"
                      class="post-title font-weight-500 text-extra-dark-gray mb-3"
                    >
                      {{ Str::limit($blog->title, 50) }}
                    </a>
                    <p class="flex-grow-1">
                      {!! Str::limit(strip_tags($blog->content), 100) !!}
                    </p>
                    <div class="mt-auto text-medium-gray">
                      By {{ $blog->author_first_name }} {{ $blog->author_last_name }}
                      | {{ $blog->date->format('M d, Y') }}
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          @else
            <p class="text-center">No blog posts to show.</p>
          @endif
        </div>
      </div>
    </section>

  </div>

  {{-- SCROLL TOP, MODALS, POP-UPS, SCRIPTS … --}}
  <a class="scroll-top-arrow" href="#!"><i class="ti-arrow-up"></i></a>
  {{-- … all your modals here … --}}
  <script>
    const vid = document.getElementById('home-slider');
    vid.playbackRate = 0.5;
  </script>

@endsection
