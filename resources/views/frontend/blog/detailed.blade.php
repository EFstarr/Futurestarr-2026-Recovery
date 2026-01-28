{{-- RE-OPTIMIZED: blog detail (layouts.talent) --}}
@extends('layouts.talent')

@section('head_script')
{{-- Keep head-only items here. Avoid duplicating @extends/@section('content') blocks. --}}
@endsection

@section('content')
@php
  // Safety defaults to prevent undefined-variable crashes
  $blogData = $blogData ?? null;
  $relatedBlogs = $relatedBlogs ?? collect();
  $totalSubscribers = $totalSubscribers ?? 0;
  $check = $check ?? 'false';

  // Guard: if blogData is missing, fail gracefully (prevents hard 500s on Route::view misuse)
@endphp

@if(!$blogData)
  <section class="container py-5">
    <div class="alert alert-warning">
      Blog content is unavailable.
    </div>
  </section>
@else

{{-- Banner --}}
<section class="wow fadeIn cover-background background-position-top top-space"
         style="background-image:url({{ asset('assets/images/blog-list-banner-one.png') }});">
  <div class="opacity-medium bg-extra-dark-gray"></div>
  <div class="container text-center">
    <h1 class="alt-font text-white font-weight-600 mb-2">{{ $blogData->meta_tags ?? 'FutureStarr' }}</h1>
    <span class="text-white opacity6 alt-font">
      Posted on {{ \Carbon\Carbon::parse($blogData->date ?? now())->format('F d, Y') }}
      by {{ trim(($blogData->author_first_name ?? '').' '.($blogData->author_last_name ?? '')) ?: 'FutureStarr' }}
    </span>
  </div>
</section>

<section>
  <div class="container">

    {{-- Top Ad (component-based preferred; keep one system) --}}
    @if (View::exists('components.ad-sense-ad'))
      <x-ad-sense-ad slotId="1805327372" />
    @else
      <ins class="adsbygoogle"
           style="display:block;margin-bottom:20px"
           data-ad-client="ca-pub-5874817565023470"
           data-ad-slot="3470356622"
           data-ad-format="auto"
           data-full-width-responsive="true"></ins>
    @endif

    <div class="row">
      {{-- Main --}}
      <main class="col-md-8 col-lg-9 mb-5 detail-blog-secss">
        <div class="text-extra-dark-gray margin-20px-bottom alt-font text-uppercase text-large font-weight-600">
          <h1 class="aside-title margin-0">{{ $blogData->meta_tags ?? '' }}</h1>
        </div>

        <article class="blog-details-da border-all blog-details-text last-paragraph-no-margin text-center">
          @php
            $imgPath = !empty($blogData->blog_img) ? $blogData->blog_img : null;
            $imgExists = $imgPath && file_exists(public_path($imgPath));
          @endphp

          @if($imgExists)
            <img src="{{ asset($imgPath) }}"
                 class="img-fluid mb-3"
                 alt="{{ $blogData->alt ?? 'blog image' }}"
                 style="max-height:450px;object-fit:cover;">
          @else
            <img src="{{ asset('assets/images/defaultblog.png') }}"
                 class="img-fluid mb-3"
                 alt="Blog Banner"
                 style="max-height:450px;object-fit:cover;">
          @endif

          {{-- Optional video --}}
          @if(!empty($blogData->blog_video) && file_exists(public_path($blogData->blog_video)))
            <div class="blog-video-container mb-4">
              <video width="100%" height="360" controls>
                <source src="{{ asset($blogData->blog_video) }}" type="video/mp4">
                Your browser does not support the video tag.
              </video>
            </div>
          @endif

          {{-- SECURITY NOTE: content is rendered raw.
             Ensure content is sanitized on save (server-side) to avoid XSS. --}}
          <div class="content pt-3 text-left">
            {!! $blogData->content !!}
          </div>
        </article>

        {{-- Mid Ad --}}
        @if (View::exists('components.ad-sense-ad'))
          <x-ad-sense-ad slotId="1805327372" />
        @else
          <ins class="adsbygoogle"
               style="display:block;margin:25px 0"
               data-ad-client="ca-pub-5874817565023470"
               data-ad-slot="6773524425"
               data-ad-format="auto"
               data-full-width-responsive="true"></ins>
        @endif

        {{-- Share --}}
        <div class="col-md-12 blog-sectionss social-icon-style-6 text-center border-all pt-5 border-top-none">
          <h2 class="pb-4">Share Article</h2>
          @php($shareUrl = urlencode(request()->fullUrl()))
          <ul class="extra-small-icon pb-4 sharebut">
            <li class="pl-3 pr-3">
              <a class="facebook customer share"
                 href="https://www.facebook.com/sharer.php?u={{ $shareUrl }}"
                 target="_blank" rel="noopener">
                <i class="fa fa-facebook"></i>
              </a>
            </li>
            <li class="pl-3 pr-3">
              <a class="twitter customer share"
                 href="https://twitter.com/share?url={{ $shareUrl }}&text={{ urlencode('Share') }}&hashtags={{ urlencode('FutureStarr') }}"
                 target="_blank" rel="noopener">
                <i class="fa fa-twitter"></i>
              </a>
            </li>
            <li class="pl-3 pr-3">
              <a class="linkedin customer share"
                 href="https://www.linkedin.com/shareArticle?mini=true&url={{ $shareUrl }}"
                 target="_blank" rel="noopener">
                <i class="fa fa-linkedin"></i>
              </a>
            </li>
          </ul>
        </div>

        {{-- Related Articles --}}
        <div class="col-md-12 blog-sectionss border-all padd-15">
          <h3 class="pb-4 text-center">Related Articles</h3>

          @if($relatedBlogs instanceof \Illuminate\Support\Collection ? $relatedBlogs->count() : count($relatedBlogs))
            <div class="demo">
              <ul id="lightSlider2">
                @foreach($relatedBlogs as $blog)
                  @php
                    $rImg = !empty($blog->blog_img) ? $blog->blog_img : null;
                    $rImgExists = $rImg && file_exists(public_path($rImg));
                    $aImg = !empty($blog->author_image) ? $blog->author_image : null;
                    $aImgExists = $aImg && file_exists(public_path($aImg));
                    $catSlug = data_get($blog, 'getBlogCatagories.slug');
                  @endphp

                  <li>
                    <div class="col-md-12 col-sm-12 blog-rela" style="padding:0px;">
                      <div class="card mb-2">
                        <img width="350" height="100" class="p-4"
                             alt="Related Blog Image"
                             src="{{ asset($rImgExists ? $rImg : 'assets/images/default-ad-banner.png') }}"/>

                        <div class="card-body">
                          <h4 class="card-title">{{ $blog->meta_tags ?? '' }}</h4>
                          <p style="margin: 15px 5px;" class="card-text">
                            {!! \Illuminate\Support\Str::limit(strip_tags($blog->content ?? ''), 105) !!}
                          </p>

                          @if($catSlug && !empty($blog->slug))
                            <a href="{{ route('blog.detailed', [$catSlug, $blog->slug]) }}" class="btn btn-primary">
                              Explore
                            </a>
                          @else
                            <a href="javascript:void(0)" class="btn btn-secondary" aria-disabled="true">Explore</a>
                          @endif
                        </div>

                        <div class="col-md-12 border-top padd-15">
                          <div class="dt-au-lestar col-xs-2 col-md-3 star-author text-medium-gray text-extra-small text-uppercase alt-font">
                            <img class="au-img-au" width="100" height="100"
                                 src="{{ asset($aImgExists ? str_replace(' ', '%20', $aImg) : 'assets/images/aside-image-4.jpg') }}"
                                 alt="Author Profile Image">
                          </div>

                          <div class="dt-au-le col-md-9 col-xs-9 txt-sm-f pt-5 text-left text-medium-gray text-extra-small text-uppercase alt-font">
                            {{ \Carbon\Carbon::parse($blog->date ?? now())->format('F d, Y') }} &nbsp; | &nbsp;
                            {{ trim(($blog->author_first_name ?? '').' '.($blog->author_last_name ?? '')) }}
                          </div>
                        </div>
                      </div>
                    </div>
                  </li>
                @endforeach
              </ul>
            </div>
          @else
            <p class="text-danger text-center">No related articles found.</p>
          @endif
        </div>

      </main>

      {{-- Sidebar --}}
      <aside class="col-md-4 col-lg-3">
        <div class="margin-45px-bottom xs-margin-25px-bottom">
          <div class="text-extra-dark-gray margin-20px-bottom alt-font font-weight-600 text-small text-center">
            <h2>Super Star Author</h2>
          </div>

          @php
            $authorImg = !empty($blogData->author_image) ? $blogData->author_image : null;
            $authorImgExists = $authorImg && file_exists(public_path($authorImg));
          @endphp

          <div class="row justify-content-between align-items-center">
            <div class="border-all bgcs">
              <div class="tag-cloud tt-au-data margin-20px-bottom">
                <img width="250" height="100" class="au-img-dd"
                     src="{{ asset($authorImgExists ? str_replace(' ', '%20', $authorImg) : 'assets/images/aside-image-4.jpg') }}"
                     alt="Profile Image Author">
              </div>

              <div class="border-top pl-3 pr-3 pt-2 pb-t text-medium-gray text-small margin-5px-bottom text-uppercase alt-font">
                <a href="javascript:void(0);">
                  {{ trim(($blogData->author_first_name ?? '').' '.($blogData->author_last_name ?? '')) }}
                </a><br/>
                <a href="javascript:void(0);">
                  Posted on {{ date('F d, Y', strtotime($blogData->date ?? now())) }}
                </a>
              </div>

              {{-- Subscribe --}}
              <div class="border-top pl-3 pr-3 pt-2 pb-t text-medium-gray text-small margin-5px-bottom text-uppercase alt-font">
                <div class="col-xs-12 pt-5">
                  <div class="border-top border-light pt-4 mb-4">
                    <div class="text-center">
                      <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModal-subscibed">
                        <i class="fa fa-envelope-o" aria-hidden="true"></i>&nbsp; Subscribe
                      </button>
                    </div>
                  </div>
                </div>
              </div>

              {{-- Stats --}}
              <div class="border-all bgc">
                <div class="width-100 margin-lr-auto text-center margin-four-tb sm-margin-50px-tb xs-margin-30px-tb">
                  <div class="position-relative overflow-hidden width-100">
                    <span class="text-medium text-outside-line-full alt-font font-weight-600 text-uppercase text-extra-dark-gray">
                      {{ (int)($blogData->views ?? 0) }} Views
                    </span><br/>
                    <span class="text-medium text-outside-line-full alt-font font-weight-600 text-uppercase text-extra-dark-gray">
                      {{ (int)$totalSubscribers }} Subscribers
                    </span>
                  </div>

                  <div class="position-relative overflow-hidden width-100">
                    <span class="text-medium text-outside-line-full alt-font font-weight-600 text-uppercase text-extra-dark-gray">
                      {{ is_countable($blogData->getBlogComments ?? null) ? count($blogData->getBlogComments) : 0 }} Comments
                    </span>
                  </div>
                </div>
              </div>

              {{-- Diamond + Guest Post --}}
              <div class="diamond-div">
                <img style="display:block;margin:auto;"
                     src="{{ asset('assets/images/diamond.png') }}"
                     width="300" height="100" alt="diamond">

                @php
                  $isRole3 = \Illuminate\Support\Facades\Auth::check() && (int)\Illuminate\Support\Facades\Auth::user()->role_id === 3;
                @endphp

                @if(\Illuminate\Support\Facades\Auth::check())
                  @if($isRole3)
                    <a href="javascript:void(0)" data-toggle="modal" data-target="#buyguestpostModal">Buy Guest Post</a>
                  @endif
                @else
                  <a href="javascript:void(0)" data-toggle="modal" data-target="#register_my_model">Buy Guest Post</a>
                @endif

                <form action="https://www.paypal.com/donate" method="post" target="_top" class="paypal-donate">
                  <input type="hidden" name="hosted_button_id" value="TGNTCSWLKKNJW" />
                  <input type="image"
                         src="https://pics.paypal.com/00/s/YWY5YzdmZDctNDczOC00YmNkLWFiYTYtNzdiMWM2YmM4OTQx/file.PNG"
                         border="0"
                         name="submit"
                         title="PayPal - The safer, easier way to pay online!"
                         alt="Donate with PayPal button" />
                </form>
              </div>

            </div>
          </div>
        </div>

        {{-- Sidebar Ad --}}
        <div class="side-ad-desktop sticky-top">
          @if (View::exists('components.ad-sense-ad'))
            <x-ad-sense-ad slotId="1452080838" />
          @else
            <ins class="adsbygoogle"
                 style="display:block"
                 data-ad-client="ca-pub-5874817565023470"
                 data-ad-slot="1452080838"
                 data-ad-format="auto"
                 data-full-width-responsive="true"></ins>
          @endif
        </div>

      </aside>
    </div>

    {{-- Footer Ad (mobile only via CSS) --}}
    <div class="sticky-footer-ad">
      @if (View::exists('components.ad-sense-ad'))
        <x-ad-sense-ad slotId="1805327372" />
      @else
        <ins class="adsbygoogle"
             style="display:block"
             data-ad-client="ca-pub-5874817565023470"
             data-ad-slot="5937771705"
             data-ad-format="auto"
             data-full-width-responsive="true"></ins>
      @endif
    </div>

  </div>
</section>

{{-- Subscribe Modal --}}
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
            <input type="text"
                   class="form-control"
                   id="subscribe-first-name"
                   placeholder="First Name"
                   value="{{ \Illuminate\Support\Facades\Auth::check() ? (\Illuminate\Support\Facades\Auth::user()->first_name ?? '') : '' }}"
                   required>
          </div>

          <div class="form-group">
            <label>Last Name</label>
            <input type="text"
                   class="form-control"
                   id="subscribe-last-name"
                   placeholder="Last Name"
                   value="{{ \Illuminate\Support\Facades\Auth::check() ? (\Illuminate\Support\Facades\Auth::user()->last_name ?? '') : '' }}"
                   required>
          </div>

          <div class="form-group">
            <label>Email address</label>
            <input type="email"
                   class="form-control"
                   id="subscribe-email"
                   value="{{ \Illuminate\Support\Facades\Auth::check() ? (\Illuminate\Support\Facades\Auth::user()->email ?? '') : '' }}"
                   placeholder="Enter email"
                   required>
          </div>

          <input type="hidden" id="subscribe_author_token" value="{{ $blogData->author_token ?? '' }}">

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

{{-- Comment form (kept near end to avoid sidebar bloat) --}}
<section class="container pb-4">
  <div class="border-all bgc p-3">
    <div class="margin-lr-auto text-center margin-four-tb sm-margin-50px-tb xs-margin-30px-tb">
      <div class="position-relative overflow-hidden width-100">
        <span class="text-small text-outside-line-full alt-font font-weight-600 text-uppercase text-extra-dark-gray">
          Write A Comment
        </span>
      </div>
    </div>

    <form class="pl-3 pr-3 pb-4" action="{{ route('comment.blog') }}" method="POST">
      @csrf
      <div class="row">
        <div class="col-md-12">
          <textarea placeholder="Enter your comment here.." rows="8" class="medium-textarea form-control" name="message" required></textarea>
          @error('message')
            <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
          @enderror
        </div>

        <div class="col-md-12 text-center">
          <input type="hidden" name="category_id" value="{{ request()->segment(3) }}">
          <input type="hidden" name="blog_id" value="{{ $blogData->id }}">

          @if($check === 'true')
            <button class="btn btn-dark-gray btn-small margin-15px-top" type="submit">Send message</button>
          @else
            <button type="button" class="btn btn-dark-gray btn-small margin-15px-top" data-toggle="modal" data-target="#register_my_model">
              Send message
            </button>
          @endif
        </div>
      </div>
    </form>
  </div>
</section>

{{-- Buy Guest Post Modal --}}
<div class="modal fade" id="buyguestpostModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content" style="width: 425px;">
      <div class="modal-header">
        <h5 style="text-align:center;" class="modal-title">Purchase & Start Posting</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div id="donate-button-container">
          <img style="max-height:75px;" src="{{ asset('assets/images/futurestarr_logo.jpg') }}" alt="FutureStarr" width="100" height="100"/>
          <h5 style="text-align:center;padding:24px;font-size:18px;">Donate to Future Starr</h5>
          <p style="font-size:14px;text-align:center;" class="buy_post_para">Please Donate No Less than $20 to help keep our site up and running.</p>
          <p style="font-size:13px;text-align:center;" class="buy_post_para">Login access will be emailed within 24hrs or less after purchase.</p>
          <p style="font-size:13px;text-align:center;" class="buy_post_para">You will have access to account for up to 24hrs. Thank You!</p>
          <div id="donate-button"></div>
          <p style="font-size:14px;text-align:center;margin-top:40px;">Notice: We do not accept blogs that include discrimination, porn, casino, or illegal content.</p>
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

{{-- Ask to login modal (kept) --}}
<div class="modal-ask-to-login fade" id="askToLogin" role="dialog">
  <div class="modal-dialog">
    <form>
      <div class="ask-to-login">
        <div class="modal-body">
          <div class="form-group text-spinner">
            <h3 class="deleteConfirmation">Please login to use this feature!</h3>
            <i class="fa fa-circle-o-notch fa-spin"></i>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>

<a class="scroll-top-arrow" href="javascript:void(0);"><i class="ti-arrow-up"></i></a>

{{-- Styles that should move to app-v2.css long-term; kept for now --}}
<style>
  .diamond-div{display:block;margin:20px auto;}
  .diamond-div a{display:block;background:#f5e315;text-align:center;padding:12px 0;font-weight:600;color:#000;border-radius:8px;font-size:15px;margin-top:20px;}
  .paypal-donate{margin-top:30px;}
  .sticky-footer-ad{position:fixed;bottom:0;width:100%;background:#fff;z-index:1000;text-align:center;display:none;}
  @media screen and (max-width:768px){.sticky-footer-ad{display:block;}}
</style>

@endif {{-- blogData guard --}}
@endsection

@section('javascript')
<script type="text/javascript">
  ;(function($){
    $.fn.customerPopup = function (e, intWidth, intHeight, blnResize) {
      e.preventDefault();
      intWidth = intWidth || '500';
      intHeight = intHeight || '400';
      var strResize = (blnResize ? 'yes' : 'no');
      var strTitle = (this.attr('title') !== undefined ? this.attr('title') : 'Social Share');
      var strParam = 'width=' + intWidth + ',height=' + intHeight + ',resizable=' + strResize;
      window.open(this.attr('href'), strTitle, strParam).focus();
    };

    $(document).ready(function () {
      $('.customer.share').on("click", function(e) { $(this).customerPopup(e); });

      // Initialize slider only if present
      if ($('#lightSlider2').length && $.fn.lightSlider) {
        $('#lightSlider2').lightSlider({
          item: 2,
          dots: true,
          loop: true,
          slideMargin: 5,
          useCSS: true,
          pager: true,
          responsive: [{ breakpoint: 991, settings: { item: 1, slideMove: 1 } }]
        });
      }

      // Subscribe AJAX
      $("#subscribe").click(function(e){
        e.preventDefault();
        $("#validation_error").text('');

        var url  = '{!! route("blog.subscribe.store") !!}';
        var first_name = $("#subscribe-first-name").val();
        var last_name  = $("#subscribe-last-name").val();
        var email      = $("#subscribe-email").val();
        var author_token = $("#subscribe_author_token").val();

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
            "email": email,
            "author_token": author_token
          },
          success: function(response){
            $("#subscribe").prop('disabled', false);

            if (response.success && window.toastr) toastr.success(response.success);
            if (response.error) {
              if (window.toastr) toastr.error(response.error);
              if (response.status) $("#validation_error").text(response.error);
            }
            if (response.info && window.toastr) toastr.info(response.info);
          },
          complete: function(){
            $("#subscribe").prop('disabled', false);
          }
        });
      });

      // Adblock warning (best-effort)
      setTimeout(function(){
        var ad = document.querySelector('ins.adsbygoogle');
        if (ad && ad.offsetHeight === 0) {
          var warning = document.createElement('div');
          warning.innerText = "Please consider disabling your ad blocker to support FutureStarr!";
          warning.style = "position:fixed;bottom:60px;width:100%;background:yellow;text-align:center;padding:8px;font-weight:bold;z-index:10000;";
          document.body.appendChild(warning);
        }
      }, 2000);

      // Push ads once (avoid repeated pushes across multiple ins tags in the same render)
      if (window.adsbygoogle) {
        try { (adsbygoogle = window.adsbygoogle || []).push({}); } catch (e) {}
      }
    });
  })(jQuery);
</script>
@stop
