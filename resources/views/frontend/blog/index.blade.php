{{-- RE-OPTIMIZED: Blog index/list view (layouts.talent) --}}
@extends('layouts.talent')

@section('content')
@php
  // Safe defaults to avoid undefined variable crashes (Route::view, ViewController, etc.)
  $catid = $catid ?? null;
  $talentCategories = $talentCategories ?? collect();
  $latestBlog = $latestBlog ?? null;
  $blogs = $blogs ?? collect(); // if paginator, it still works
@endphp

{{-- NOTE: Move this CSS into app-v2.css long-term. Kept inline to match your current structure. --}}
<style>
  .color:hover { color:#000 !important; background-color:lightgray !important; }
  .blog-title { font-size:24px; font-weight:bold; text-transform:uppercase; }
  .blog-sec { padding: 0; }
  .blog-section { padding: 40px 0; }
  .blog-header { background:#6a11cb; color:#fff; padding:15px 20px; border-radius:8px; margin-bottom:20px; }
  .guest-post-btn { background:#ff9800; color:#fff; font-weight:bold; padding:10px 15px; border-radius:5px; border:none; transition:.3s; }
  .guest-post-btn:hover { background:#e68900; }
  .active-category { font-weight:bold; color:#6a11cb; }
  .read-more-btn { background:#6a11cb; color:#fff; padding:10px 15px; border-radius:5px; font-weight:bold; text-transform:uppercase; display:inline-block; transition:.3s; }
  .read-more-btn:hover { background:#2575fc; }
  @media (max-width:768px){
    .blog-title { font-size:20px; }
  }
</style>

{{-- Banner --}}
<section class="wow fadeIn blog-sec cover-background background-position-top top-space"
         style="background-image:url('{{ asset('assets/images/blog-list-banner.jpg') }}');">
  <div class="opacity-medium bg-extra-dark-gray" style="opacity:.1;"></div>
  <div class="container">
    <div class="row">
      <div class="col-md-12 text-center padding-30px-tb">
        <h1 class="blog-title">
          Latest Blogs {{ $catid->name ?? '' }}
        </h1>
      </div>
    </div>
  </div>
</section>

<section class="container py-5">
  <div class="row">

    {{-- Controls row --}}
    <div class="col-12 mb-4 d-flex flex-wrap gap-3 justify-content-between align-items-start">

      {{-- Guest Post CTA --}}
      <div class="mb-2" style="width: 100%; max-width: 360px;">
        @php
          $isRole3 = \Illuminate\Support\Facades\Auth::check()
            && (int)\Illuminate\Support\Facades\Auth::user()->role_id === 3;
        @endphp

        @if(\Illuminate\Support\Facades\Auth::check())
          @if($isRole3)
            <button type="button"
                    class="guest-post-btn w-100"
                    data-toggle="modal"
                    data-target="#buyguestpostModal">
              Submit Guest Post
            </button>
          @endif
        @else
          <button type="button"
                  class="guest-post-btn w-100"
                  data-toggle="modal"
                  data-target="#register_my_model">
            Submit Guest Post
          </button>
        @endif
      </div>

      {{-- Category dropdown --}}
      <div class="dropdown mb-2">
        <button class="btn btn-secondary dropdown-toggle"
                type="button"
                id="categoryDropdown"
                data-toggle="dropdown"
                aria-haspopup="true"
                aria-expanded="false">
          {{ $catid->name ?? 'Categories' }}
        </button>

        <div class="dropdown-menu" aria-labelledby="categoryDropdown">
          @forelse($talentCategories as $category)
            <a class="dropdown-item {{ request()->segment(2) === $category->slug ? 'active-category' : '' }}"
               href="{{ route('blog.index', $category->slug) }}">
              {{ $category->name }}
            </a>
          @empty
            <span class="dropdown-item">No Categories Found</span>
          @endforelse
        </div>
      </div>

    </div>

    {{-- Featured blog --}}
    @if(!empty($latestBlog))
      @php
        $featuredSlug = data_get($latestBlog, 'getBlogCatagories.slug');
        $featuredRouteOk = $featuredSlug && !empty($latestBlog['slug']);
        $featuredImg = $latestBlog['blog_img'] ?? null;
        $featuredImgExists = $featuredImg && file_exists(public_path($featuredImg));
      @endphp

      <div class="col-12 mb-5">
        <div class="card">
          <img class="card-img-top"
               style="height: 350px; object-fit: cover;"
               src="{{ asset($featuredImgExists ? $featuredImg : 'assets/images/defaultblog.png') }}"
               alt="Featured Blog Image">

          <div class="card-body">
            <h2>{{ $latestBlog['meta_tags'] ?? '' }}</h2>
            <p class="text-muted">
              Posted on {{ \Carbon\Carbon::parse($latestBlog['date'] ?? now())->format('F d, Y') }}
              by {{ trim(($latestBlog['author_first_name'] ?? '').' '.($latestBlog['author_last_name'] ?? '')) }}
            </p>

            <p>{!! \Illuminate\Support\Str::limit(strip_tags($latestBlog['content'] ?? ''), 485) !!}</p>

            @if($featuredRouteOk)
              <a href="{{ route('blog.detailed', [$featuredSlug, $latestBlog['slug']]) }}" class="read-more-btn">Explore</a>
            @else
              <a href="javascript:void(0)" class="read-more-btn" aria-disabled="true">Explore</a>
            @endif
          </div>
        </div>
      </div>
    @endif

    {{-- All blogs --}}
    @forelse($blogs as $blog)
      @php
        $catSlug = data_get($blog, 'getBlogCatagories.slug');
        $routeOk = $catSlug && !empty($blog->slug);
        $img = $blog->blog_img ?? null;
        $imgExists = $img && file_exists(public_path($img));
      @endphp

      <div class="col-md-6 mb-4">
        <div class="card h-100">
          <img class="card-img-top"
               style="height: 250px; object-fit: cover;"
               src="{{ asset($imgExists ? $img : 'assets/images/default-ad-banner.png') }}"
               alt="Blog Thumbnail">

          <div class="card-body">
            <h3 class="card-title">{{ $blog->meta_tags ?? '' }}</h3>
            <p class="card-text">{!! \Illuminate\Support\Str::limit(strip_tags($blog->content ?? ''), 105) !!}</p>

            @if($routeOk)
              <a href="{{ route('blog.detailed', [$catSlug, $blog->slug]) }}" class="read-more-btn">Explore</a>
            @else
              <a href="javascript:void(0)" class="read-more-btn" aria-disabled="true">Explore</a>
            @endif
          </div>

          <div class="border-top p-3 d-flex align-items-center gap-3">
            @php
              $aImg = $blog->author_image ?? null;
              $aImgExists = $aImg && file_exists(public_path($aImg));
            @endphp

            <img class="author-img"
                 src="{{ asset($aImgExists ? str_replace(' ', '%20', $aImg) : 'assets/images/aside-image-4.jpg') }}"
                 alt="Author Profile Image">

            <div class="text-left">
              <div class="post-date">
                {{ \Carbon\Carbon::parse($blog->date ?? now())->format('F d, Y') }}
              </div>
              <div class="author-name">
                {{ trim(($blog->author_first_name ?? '').' '.($blog->author_last_name ?? '')) }}
              </div>
            </div>
          </div>
        </div>
      </div>

    @empty
      <div class="col-12 text-center">
        <p>No blogs found in this category.</p>
      </div>
    @endforelse

    {{-- Pagination (works for paginator; safely hidden for plain collections) --}}
    <div class="col-12 text-center mt-4">
      @if(is_object($blogs) && method_exists($blogs, 'links'))
        {{ $blogs->links() }}
      @endif
    </div>

  </div>
</section>

{{-- Subscribe modal kept (unchanged), but moved below content to reduce DOM churn --}}
<div id="myModal-subscibed" class="modal fade" role="dialog" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Subscribe to new trendy updates</h5>
      </div>
      <div class="modal-body">
        <span class="text-danger" id="validation_error"></span>
        <form class="pt-4" id="subscribeForm" onsubmit="return false;">
          <div class="form-group">
            <label>First Name</label>
            <input type="text" class="form-control" id="subscribe-first-name"
                   value="{{ \Illuminate\Support\Facades\Auth::check() ? (\Illuminate\Support\Facades\Auth::user()->first_name ?? '') : '' }}"
                   placeholder="First Name" required>
          </div>

          <div class="form-group">
            <label>Last Name</label>
            <input type="text" class="form-control" id="subscribe-last-name"
                   value="{{ \Illuminate\Support\Facades\Auth::check() ? (\Illuminate\Support\Facades\Auth::user()->last_name ?? '') : '' }}"
                   placeholder="Last Name" required>
          </div>

          <div class="form-group">
            <label>Email address</label>
            <input type="email" class="form-control" id="subscribe-email"
                   value="{{ \Illuminate\Support\Facades\Auth::check() ? (\Illuminate\Support\Facades\Auth::user()->email ?? '') : '' }}"
                   placeholder="Enter email" required>
          </div>

          <small class="form-text text-muted">
            We may communicate with you about the information you’ve requested and other FutureStarr services.
            The use of your information is governed by FutureStarr privacy policy.
          </small>
        </form>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" id="subscribe" class="btn btn-primary">Save</button>
      </div>
    </div>
  </div>
</div>

<a class="scroll-top-arrow" href="javascript:void(0);" style="display:inline;"><i class="ti-arrow-up"></i></a>

{{-- Buy Guest Post Modal (kept, deduped) --}}
<div class="modal fade" id="buyguestpostModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content" style="width: 425px;">
      <div class="modal-header">
        <h5 class="modal-title" style="text-align:center;">Purchase & Start Posting</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        <div id="donate-button-container">
          <img style="max-height:75px;" src="{{ asset('assets/images/futurestarr_logo.jpg') }}" alt="FutureStarr Logo"/>
          <h5 style="text-align:center;padding:24px;font-size:18px;">Donate to Future Starr</h5>
          <p style="font-size:14px;text-align:center;" class="buy_post_para">Please Donate No Less than $20 to help keep our site up and running.</p>
          <p style="font-size:13px;text-align:center;" class="buy_post_para">Login access will be emailed within 24hrs or less after purchase.</p>
          <p style="font-size:13px;text-align:center;" class="buy_post_para">You will have access to account for up to 24hrs. Thank You!</p>

          <div id="donate-button"></div>

          <p style="font-size:14px;text-align:center;margin-top:40px;">
            Notice: We do not accept blogs that include discrimination, porn, casino or illegal related content.
          </p>

          <script src="https://www.paypalobjects.com/donate/sdk/donate-sdk.js" charset="UTF-8"></script>
          <script>
            PayPal.Donation.Button({
              env:'production',
              hosted_button_id:'24DYFDVH327KG',
              image:{
                src:'https://www.paypalobjects.com/en_US/i/btn/btn_donateCC_LG.gif',
                alt:'Donate with PayPal button',
                title:'PayPal - The safer, easier way to pay online!'
              }
            }).render('#donate-button');
          </script>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
      </div>

    </div>
  </div>
</div>

@endsection

@section('javascript')
<script type="text/javascript">
  $(document).ready(function () {
    $("#subscribe").click(function(e){
      e.preventDefault();
      $("#validation_error").text('');

      var url  = '{!! route("blog.subscribe.store") !!}';
      var first_name = $("#subscribe-first-name").val();
      var last_name  = $("#subscribe-last-name").val();
      var email      = $("#subscribe-email").val();

      var regex = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,})+$/;
      if(!regex.test(email)) {
        if (window.toastr) toastr.error('', 'You have entered an invalid email address');
        return false;
      }

      $("#subscribe").prop('disabled', true);

      $.ajax({
        type: 'POST',
        url: url,
        data: {
          "_token": "{{ csrf_token() }}",
          "first_name": first_name,
          "last_name": last_name,
          "email": email
        },
        success: function(response){
          $("#subscribe").prop('disabled', false);

          if(response.success && window.toastr) toastr.success(response.success);
          if(response.error) {
            if (window.toastr) toastr.error(response.error);
            if(response.status) $("#validation_error").text(response.error);
          }
          if(response.info && window.toastr) toastr.info(response.info);
        },
        complete: function(){
          $("#subscribe").prop('disabled', false);
        }
      });
    });
  });
</script>
@endsection
