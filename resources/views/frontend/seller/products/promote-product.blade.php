{{-- resources/views/seller/promoted-products/index.blade.php (2026 Vite+Ziggy+Inertia hybrid safe) --}}
@extends('layouts.talent')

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

      <div class="col-md-8 col-sm-8 col-xs-12">
        <div class="buyer-form commercial-sec">
          <div class="row align-items-center mb-4">
            <div class="col-md-6">
              <h4 class="m-0">Promoted Products</h4>
            </div>
            <div class="col-md-6 text-right">
              <a href="{{ route('seller.index') }}" class="btn btn-secondary btn-sm back-btn" title="Go Back">
                <i class="ti-arrow-left" aria-hidden="true"></i> Back to Dashboard
              </a>
            </div>
          </div>

          <div class="row">
            <div class="col-12">
              <div class="dash-box-sec table-sec-btn mb-4">
                <div class="filter-n-btn-sec d-flex justify-content-between align-items-center">
                  <div class="form-group mb-0 d-flex align-items-center">
                    <label class="mr-2 mb-0">Filter:</label>

                    {{-- Avoid inline onchange; bind via JS (keeps CSP-friendly + more stable) --}}
                    <select class="form-control b-select" id="fsPromotedFilter">
                      <option value="{{ route('seller.promote-product') }}">All Time</option>
                      @foreach ([30, 20, 10] as $day)
                        <option value="{{ route('seller.promote-product', $day) }}" {{ (string)Request::segment(4) === (string)$day ? 'selected' : '' }}>
                          Last {{ $day }} Days
                        </option>
                      @endforeach
                    </select>
                  </div>

                  <div>
                    <a href="{{ route('seller.my-product') }}" class="btn btn-primary btn-sm">Promote New Product</a>
                  </div>
                </div>
              </div>

              @if ($products->count())
                <div class="dash-box-sec commercila tabs-n">
                  <div class="img-box-tab">
                    <div class="inbox_chat product-sec">

                      @foreach ($products as $product)
                        @php
                          // 500-safety: never call mime/file funcs on null; never assume relations exist
                          $fallback = 'assets/images/star-logo.png';
                          $productImage = asset($fallback);

                          $imagePath = data_get($product, 'getCommercila.image_path');

                          // If stored as a public-relative path, validate via public_path()
                          if (is_string($imagePath) && $imagePath !== '') {
                              $abs = public_path($imagePath);
                              if (file_exists($abs)) {
                                  $ct = @mime_content_type($abs) ?: '';
                                  if (is_string($ct) && str_starts_with($ct, 'image/')) {
                                      $productImage = asset($imagePath);
                                  }
                              }
                          }

                          $talentTitle = data_get($product, 'getTalent.title', 'Unknown Product');
                          $talentDesc  = data_get($product, 'getTalent.description', '');
                          $talentSlug  = data_get($product, 'getTalent.slug');
                          $talentId    = data_get($product, 'getTalent.id', $product->id);

                          // Route hardened: prefer slug if exists, else id. Keep your chosen route name.
                          $urlToShare = route('talent-mall.show', $talentSlug ?: $talentId);
                        @endphp

                        <div class="chat_list border-bottom py-3">
                          <div class="chat_people d-flex">
                            <div class="chat_img {{ $product->active ? 'online' : '' }} mr-3">
                              <img
                                src="{{ $productImage }}"
                                alt="{{ $talentTitle }}"
                                class="img-fluid rounded"
                                style="width:60px;height:60px;object-fit:cover;"
                                loading="lazy"
                                decoding="async"
                              >
                            </div>

                            <div class="chat_ib flex-grow-1">
                              <div class="d-flex justify-content-between align-items-center mb-1">
                                <h5 class="mb-0 font-weight-bold">{{ $talentTitle }}</h5>
                                <span class="chat_date text-muted small">
                                  <a href="javascript:void(0)" data-toggle="modal" data-target="#editPromoteModal{{ $product->id }}" class="text-primary">Edit</a>
                                  |
                                  <a href="javascript:void(0)" data-toggle="modal" data-target="#deleteModal{{ $product->id }}" class="text-danger">Delete</a>
                                </span>
                              </div>

                              <p class="mb-2 text-muted">{{ Str::limit($talentDesc, 100) }}</p>

                              <div class="d-flex justify-content-between align-items-center">
                                <div class="share-link-modal">
                                  <ul class="list-inline mb-0">
                                    {{-- Use https; add rel=noopener for popup safety --}}
                                    <li class="list-inline-item">
                                      <a class="fs-share"
                                         data-network="facebook"
                                         data-url="{{ $urlToShare }}"
                                         href="https://www.facebook.com/sharer.php?u={{ urlencode($urlToShare) }}&quote="
                                         target="_blank" rel="noopener"
                                         title="Share on Facebook">
                                        <i class="fa fa-facebook"></i>
                                      </a>
                                    </li>
                                    <li class="list-inline-item">
                                      <a class="fs-share"
                                         data-network="linkedin"
                                         data-url="{{ $urlToShare }}"
                                         href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode($urlToShare) }}&summary="
                                         target="_blank" rel="noopener"
                                         title="Share on LinkedIn">
                                        <i class="fa fa-linkedin"></i>
                                      </a>
                                    </li>
                                    <li class="list-inline-item">
                                      <a class="fs-share"
                                         data-network="twitter"
                                         data-url="{{ $urlToShare }}"
                                         href="https://twitter.com/share?text={{ urlencode($talentTitle) }}&url={{ urlencode($urlToShare) }}&hashtags="
                                         target="_blank" rel="noopener"
                                         title="Share on Twitter">
                                        <i class="fa fa-twitter"></i>
                                      </a>
                                    </li>
                                  </ul>
                                </div>

                                <div class="stats small text-muted">
                                  <span>{{ data_get($product, 'getTalent.view', 0) }} Views</span>
                                  |
                                  <span>{{ promotedAwardCount($product->talent_id) }} Rewards</span>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>

                        {{-- Partial modals (keeps view lean + safer) --}}
                        @include('frontend.seller.products.partials.edit-promote-modal', ['product' => $product])
                        @include('frontend.seller.products.partials.delete-promote-modal', ['product' => $product])
                      @endforeach

                    </div>
                  </div>

                  <div class="pagination-n mt-4 d-flex justify-content-center">
                    {{ $products->links() }}
                  </div>
                </div>
              @else
                <div class="alert alert-info text-center">
                  <p class="mb-0">
                    No promoted products found.
                    <a href="{{ route('seller.my-product') }}" class="alert-link">Promote a product now</a> to boost your sales.
                  </p>
                </div>
              @endif

            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

@include('frontend.talent.login')
<a class="scroll-top-arrow" href="javascript:void(0);"><i class="ti-arrow-up"></i></a>
@endsection

@push('scripts')
<script>
/**
 * 2026 compliance notes:
 * - No @vite in this view; layouts.talent must load app-v2.
 * - No jQuery required for the filter behavior.
 * - Share links work directly; optional popup handler is safe.
 */

(function () {
  // Filter navigation (replaces inline onchange)
  const filter = document.getElementById('fsPromotedFilter');
  if (filter) {
    filter.addEventListener('change', (e) => {
      const url = e.target.value;
      if (url) window.location.href = url;
    });
  }

  // Optional: open share links as centered popup (keeps UX consistent)
  function openPopup(url, title = 'Share', w = 600, h = 500) {
    const dualScreenLeft = window.screenLeft !== undefined ? window.screenLeft : window.screenX;
    const dualScreenTop = window.screenTop !== undefined ? window.screenTop : window.screenY;
    const width = window.innerWidth || document.documentElement.clientWidth || screen.width;
    const height = window.innerHeight || document.documentElement.clientHeight || screen.height;

    const left = ((width / 2) - (w / 2)) + dualScreenLeft;
    const top = ((height / 2) - (h / 2)) + dualScreenTop;

    const features = `scrollbars=yes,width=${w},height=${h},top=${top},left=${left},resizable=yes`;
    const win = window.open(url, title, features);
    if (win && win.focus) win.focus();
  }

  document.addEventListener('click', (e) => {
    const a = e.target.closest('a.fs-share');
    if (!a) return;

    // Let it still work even if popup blocked by browser
    e.preventDefault();
    openPopup(a.href, a.getAttribute('title') || 'Share');
  });
})();
</script>
@endpush

{{-- REQUIRED IN layouts.talent.blade.php:
@routes
@vite(['resources/css/app-v2.css','resources/js/app-v2.js'])
@stack('head')
...
@stack('scripts')
--}}
