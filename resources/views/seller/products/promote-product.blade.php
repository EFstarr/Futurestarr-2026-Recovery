{{-- resources/views/frontend/seller/products/promote-product.blade.php --}}
@extends('layouts.app-v2')

@section('title', 'Promoted Products')

@section('content')
@php
  // Safer: avoid mime_content_type + file_exists per-row on remote/relative paths (slow + can break).
  // Use Storage URLs if available; otherwise fall back to asset().
  $fallbackImage = asset('assets/images/star-logo.png');

  // Share URL should be the product URL (not Request::url()).
  // Your original computed $urlToShare but didn’t use it.
@endphp

<main class="container-fluid" data-module="seller-promoted-products">
  <div class="row">
    <div class="col-12">

      {{-- Header / actions --}}
      <div class="dash-box-sec table-sec-btn d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="filter-n-btn-sec d-flex align-items-center gap-2">
          <span class="fw-bold">Filter</span>

          {{-- 2026: no inline onchange; module boot can attach event listener --}}
          <select
            class="form-control b-select"
            id="promoted-filter-days"
            aria-label="Filter promoted products by days"
            data-route-base="{{ route('seller.promote-product') }}"
          >
            <option value="" @selected(!request()->segment(4))>Default</option>
            <option value="30" @selected(request()->segment(4) === '30')>Last 30 Days</option>
            <option value="20" @selected(request()->segment(4) === '20')>Last 20 Days</option>
            <option value="10" @selected(request()->segment(4) === '10')>Last 10 Days</option>
          </select>
        </div>

        <div class="filter-n-btn-sec">
          <a class="btn btn-primary" href="{{ route('seller.my-product') }}">Promote New Product</a>
        </div>
      </div>

      {{-- List --}}
      <div class="dash-box-sec commercila tabs-n">
        <div class="img-box-tab">
          <div class="inbox_chat product-sec">

            @forelse($products as $value)
              @php
                $productId = $value->id;

                // Use product page URL for sharing
                $urlToShare = route('talent.productInfo', $productId);

                // Safe title/desc access (prevents “Trying to access array offset on null”)
                $talentTitle = data_get($value, 'getTalent.title', 'Untitled');
                $talentDesc  = data_get($value, 'getTalent.description', '');

                // Image (avoid file_exists/mime_content_type per row)
                // If your DB stores a relative path under public/, asset() works.
                $imagePath = data_get($value, 'getCommercila.image_path');
                $imageUrl  = $imagePath ? asset($imagePath) : $fallbackImage;

                // Active badge
                $isOnline = (bool) ($value->active ?? false);
              @endphp

              <div class="chat_list" data-product-id="{{ $productId }}">
                <div class="chat_people">
                  <div class="chat_img {{ $isOnline ? 'online' : '' }}">
                    <img
                      src="{{ $imageUrl }}"
                      alt="Promoted product image"
                      loading="lazy"
                      decoding="async"
                      onerror="this.onerror=null;this.src='{{ $fallbackImage }}';"
                    >
                  </div>

                  <div class="chat_ib">
                    <h5 class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                      <span>{{ $talentTitle }}</span>

                      <span class="chat_date d-inline-flex gap-2">
                        <button
                          type="button"
                          class="btn btn-link p-0"
                          data-bs-toggle="modal"
                          data-bs-target="#modal-edit-promote-{{ $productId }}"
                        >Edit</button>

                        <span aria-hidden="true">|</span>

                        <button
                          type="button"
                          class="btn btn-link p-0 text-danger"
                          data-bs-toggle="modal"
                          data-bs-target="#modal-delete-promote-{{ $productId }}"
                        >Delete</button>
                      </span>
                    </h5>

                    @if($talentDesc)
                      <p class="mb-2">{{ $talentDesc }}</p>
                    @endif

                    {{-- Share links --}}
                    <div class="share-link-modal">
                      <ul class="list-unstyled d-flex flex-wrap gap-3 mb-0">
                        <li>
                          <a
                            href="https://www.facebook.com/sharer.php?u={{ urlencode($urlToShare) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                          >
                            <i class="fa fa-facebook facebook" aria-hidden="true"></i> Facebook
                          </a>
                        </li>
                        <li>
                          <a
                            href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode($urlToShare) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                          >
                            <i class="fa fa-linkedin linkedin" aria-hidden="true"></i> LinkedIn
                          </a>
                        </li>
                        <li>
                          <a
                            href="https://twitter.com/share?text={{ urlencode($talentTitle) }}&url={{ urlencode($urlToShare) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                          >
                            <i class="fa fa-twitter twitter" aria-hidden="true"></i> Twitter/X
                          </a>
                        </li>
                      </ul>
                    </div>

                  </div>
                </div>
              </div>

              {{-- MODALS (keep your existing modal bodies/partials; IDs updated to be unique + predictable) --}}
              {{-- Edit modal --}}
              <div class="modal fade" id="modal-edit-promote-{{ $productId }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title">Edit Promotion</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                      {{-- include your existing edit form partial here --}}
                      {{-- @include('frontend.seller.products.partials.edit-promote', ['value' => $value]) --}}
                      <div class="alert alert-light border mb-0">
                        Wire your existing edit modal content here.
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              {{-- Delete modal --}}
              <div class="modal fade" id="modal-delete-promote-{{ $productId }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title">Delete Promotion</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                      {{-- include your existing delete confirmation partial here --}}
                      {{-- @include('frontend.seller.products.partials.delete-promote', ['value' => $value]) --}}
                      <div class="alert alert-warning mb-0">
                        Wire your existing delete confirmation here.
                      </div>
                    </div>
                  </div>
                </div>
              </div>

            @empty
              <div class="alert alert-info text-center">
                No products available for promotion.
              </div>
            @endforelse

          </div>

          {{-- Pagination (if $products is LengthAwarePaginator) --}}
          @if(method_exists($products, 'links'))
            <div class="mt-3">
              {{ $products->links() }}
            </div>
          @endif
        </div>
      </div>

    </div>
  </div>
</main>
@endsection
