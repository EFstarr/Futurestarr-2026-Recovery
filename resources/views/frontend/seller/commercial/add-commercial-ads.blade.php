@extends('layouts.talent')

@section('title', 'Add Commercial Ad | FutureStarr')

@section('content')
@php
  // Precompute product -> url map to avoid extra round trips and JS route ambiguity.
  // If your Talent model already has a slug, keep it. Otherwise fall back to id.
  $productUrlMap = [];
  if (!empty($getSellerTalents)) {
    foreach ($getSellerTalents as $t) {
      // If your product route is different, swap it here (do not guess in JS).
      // Example uses talent.productInfo by slug if present.
      $productUrlMap[$t->id] = !empty($t->slug)
        ? route('talent.productInfo', $t->slug)
        : (method_exists($t, 'getKey') ? route('talent.productInfo', $t->id) : '');
    }
  }
@endphp

{{-- Page styles/scripts via Vite (create these files if not already) --}}
@vite([
  'resources/css/pages/seller-commercial-ad-create.css',
  'resources/js/pages/seller-commercial-ad-create.js'
])

<div class="fs-seller-shell">
  <header class="fs-seller-topbar">
    <div class="container-fluid">
      <div class="fs-seller-topbar__row">
        <div class="fs-seller-topbar__spacer"></div>
      </div>
    </div>
  </header>

  <section class="fs-seller-content">
    <div class="container">
      <div class="row">
        @include('frontend.sidebar.seller')

        <div class="col-md-8 col-sm-8 col-xs-12">
          <div class="fs-card">
            <div class="fs-card__header">
              <div class="fs-card__titlewrap">
                <h1 class="fs-card__title">Add Commercial Ad</h1>
                <p class="fs-card__subtitle">
                  Attach an existing product, upload creative, and publish to your ad inventory.
                </p>
              </div>

              <a
                href="{{ route('seller.commercial-ads-dashboard') }}"
                class="fs-btn fs-btn--secondary"
                title="Go Back"
              >
                <i class="ti-arrow-left" aria-hidden="true"></i>
                <span>Back</span>
              </a>
            </div>

            <div class="fs-card__body">
              {{-- Flash / global errors --}}
              @if(session('status'))
                <div class="alert alert-success" role="alert">{{ session('status') }}</div>
              @endif

              @if($errors->any())
                <div class="alert alert-danger" role="alert">
                  <strong>Fix the errors below and try again.</strong>
                </div>
              @endif

              <form
                method="POST"
                action="{{ route('seller.storeCommercialAd') }}"
                enctype="multipart/form-data"
                id="fsAdCreateForm"
                novalidate
                data-product-url-map='@json($productUrlMap)'
              >
                @csrf

                {{-- Title --}}
                <div class="form-group">
                  <label for="title">Title</label>
                  <input
                    id="title"
                    name="title"
                    type="text"
                    value="{{ old('title') }}"
                    class="form-control @error('title') is-invalid @enderror"
                    placeholder="Ad title (e.g., “New Single Release – Stream Now”)"
                    required
                    maxlength="120"
                    autocomplete="off"
                  >
                  @error('title')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                  @enderror
                </div>

                {{-- Product --}}
                <div class="form-group">
                  <label for="product">Attach a product</label>
                  <select
                    id="product"
                    name="product"
                    class="form-control @error('product') is-invalid @enderror"
                    required
                  >
                    <option value="">Select a product</option>
                    @foreach(($getSellerTalents ?? []) as $talent)
                      <option value="{{ $talent->id }}" @selected(old('product') == $talent->id)>
                        {{ $talent->title }}
                      </option>
                    @endforeach
                  </select>
                  <small class="form-text text-muted">
                    Ads perform best when they link to a specific product page.
                  </small>
                  @error('product')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                  @enderror
                </div>

                {{-- Product URL --}}
                <div class="form-group">
                  <label for="product_url">Product URL</label>
                  <input
                    id="product_url"
                    name="product_url"
                    type="url"
                    value="{{ old('product_url') }}"
                    class="form-control @error('product_url') is-invalid @enderror"
                    placeholder="Select a product to auto-fill"
                    required
                    readonly
                  >
                  <small class="form-text text-muted">
                    Auto-filled from the product you select.
                  </small>
                  @error('product_url')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                  @enderror
                </div>

                {{-- Upload --}}
                <div class="form-group">
                  <label for="banner">Upload your ad creative</label>
                  <div class="fs-upload">
                    <input
                      id="banner"
                      name="banner"
                      type="file"
                      class="@error('banner') is-invalid @enderror"
                      required
                      accept=".mp4,.mkv,.wav,.mp3,.jpg,.jpeg,.png,.gif"
                    >
                    <div class="fs-upload__meta">
                      <span id="fsSelectedFileName">No file selected</span>
                      <span class="text-danger">(max 10MB)</span>
                    </div>
                  </div>
                  <small class="form-text text-muted">
                    Supported: MP4/MKV/WAV/MP3 and JPG/JPEG/PNG/GIF.
                  </small>
                  @error('banner')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                  @enderror
                </div>

                {{-- Actions --}}
                <div class="fs-actions">
                  <button type="submit" class="fs-btn fs-btn--primary" id="fsSubmitBtn">
                    Upload
                  </button>

                  <div class="fs-loader" id="fsLoader" style="display:none;">
                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                    <span>Please wait — processing upload…</span>
                  </div>
                </div>

              </form>
            </div>
          </div>

          {{-- Optional: compliance note (ad approvals, safety, etc.) --}}
          <div class="fs-hint">
            <strong>Tip:</strong> For higher ad sales and conversions, use a short video creative and a product page
            with strong thumbnail + clear CTA.
          </div>

        </div>
      </div>
    </div>
  </section>

  @include('frontend.talent.login')

  <a class="scroll-top-arrow" href="javascript:void(0);">
    <i class="ti-arrow-up"></i>
  </a>
</div>
@endsection
