{{-- resources/views/seller/services/index.blade.php (2026 Vite+Ziggy+Inertia hybrid safe) --}}
@extends('layouts.talent')

@push('head')
<style>
  /* NOTE: move into app-v2.css when convenient */
  .seller-add-product-h1 { margin: 0 0 12px 0; }
  .panel-m { margin-top: 10px; }
  .fs-service-trigger {
    display:inline-block;
    border:1px solid #ccc;
    color: rgba(111,111,111,.75);
    padding:10px 14px;
    border-radius:10px;
    cursor:pointer;
    width:100%;
    max-width:520px;
  }
  .fs-modal-close {
    float:right;
    border:1px solid #ddd;
    border-radius:6px;
    padding:6px 10px;
    background:transparent;
  }
  .fs-service-row { padding: 6px 0; }
  .fs-service-name { font-size:16px; }
</style>
@endpush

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

      <div class="col-md-8 col-sm-8 col-xs-12 seller-add-product">
        <div class="row">
          <div class="col-md-6">
            <h1 class="seller-add-product-h1">Seller Add Services</h1>
          </div>
        </div>

        <div class="well panel panel-danger panel-m">
          <div class="panel-body">
            <div class="main-sec-listinhg" style="padding:20px;">
              <button type="button"
                      class="fs-service-trigger"
                      data-toggle="modal"
                      data-target="#blogpostModal">
                Seller Add Service
              </button>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

  {{-- Modal --}}
  <div class="modal fade" id="blogpostModal" tabindex="-1" role="dialog" aria-labelledby="blogpostModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document" style="margin-top:140px;">
      <div class="modal-content">
        <div class="listing-buzz row">
          <div class="col-md-12">
            <div class="main-sec-listinhg">

              <div class="comment-sec align-sec">
                <img src="{{ asset('assets/images/social-buzz/logo-listing.png') }}" alt="Future Starr">
                <span>Start Servicing!</span>
                <button type="button" class="fs-modal-close" data-dismiss="modal" aria-label="Close">
                  <span><i class="fa fa-times text-danger" aria-hidden="true"></i></span>
                </button>
              </div>

              <form method="POST" enctype="multipart/form-data" action="{{ route('seller.seller-services.store') }}">
                @csrf

                <div class="message-box align-sec">
                  {{-- keep Laravel error rendering correct --}}
                  @error('services_seller')
                    <span class="invalid-feedback" role="alert">
                      <strong>{{ $message }}</strong>
                    </span>
                  @enderror
                </div>

                <div class="input-sec" style="padding:20px; padding-top:0; padding-bottom:0;">
                  <div class="chose_product">

                    @php
                      // Hardening: prevent undefined warnings
                      $post_cat = $post_cat ?? [];
                      $servicesIdArray = $servicesIdArray ?? [];
                    @endphp

                    @foreach($post_cat as $post)
                      @php
                        $id = is_array($post) ? ($post['id'] ?? null) : ($post->id ?? null);
                        $name = is_array($post) ? ($post['name'] ?? '') : ($post->name ?? '');
                        $checked = $id !== null && in_array($id, $servicesIdArray, false);
                      @endphp

                      @if($id !== null)
                        <div class="row fs-service-row">
                          <div class="col-md-1">
                            {{-- NOTE: "multiple" is invalid on checkbox; removed --}}
                            <input name="services_seller[]"
                                   type="checkbox"
                                   value="{{ $id }}"
                                   {{ $checked ? 'checked' : '' }}>
                          </div>
                          <div class="col-md-8">
                            <span class="fs-service-name">{{ $name }}</span>
                          </div>
                        </div>
                      @endif
                    @endforeach

                    <div class="row" style="padding: 10px 0 20px 0;">
                      <div class="col-md-12">
                        <button type="submit" class="btn btn-danger pull-right">
                          Add Service
                        </button>
                      </div>
                    </div>

                  </div>
                </div>
              </form>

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
 * 2026 stabilization notes:
 * - No @vite here; layouts.talent must load app-v2.
 * - Removes invalid checkbox attribute "multiple".
 * - Fixes broken @error('comment') placeholder ("Test") to proper field rendering.
 * - Keeps Bootstrap modal behavior (requires Bootstrap JS available globally).
 * - For future: convert this modal to a Vue/Inertia component, but not required for 500 stability.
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
