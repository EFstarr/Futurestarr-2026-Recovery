@extends('layouts.talent')

@section('title', 'Edit Product | Seller')

@section('content')
@vite([
  'resources/css/pages/seller-product-edit.css',
  'resources/js/pages/seller-product-edit.js'
])

<div id="seller-header">
  <div id="sub-header" class="container-fluid fs-subheader">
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
        <div class="buyer-form">
          <div class="d-flex align-items-center justify-content-between">
            <h4 class="mb-3">Edit Product</h4>

            <a href="{{ route('seller.my-product') }}" class="back-btn ap-back-btn" title="Go Back" aria-label="Go back">
              <i class="ti-arrow-left" aria-hidden="true"></i>
            </a>
          </div>

          {{-- Expect $product from controller. If not available, fail gracefully. --}}
          @php
            $product = $product ?? null;
          @endphp

          @if(!$product)
            <div class="alert alert-danger">
              Product not found.
            </div>
          @else
            <form
              id="edit-product-form"
              method="POST"
              action="{{ route('seller.update-product', $product->id) }}"
              enctype="multipart/form-data"
              novalidate
            >
              @csrf
              @method('PUT')

              <div class="row">
                {{-- Category --}}
                <div class="col-md-12 col-sm-12 col-xs-12 form-list">
                  <h3>Select category of product</h3>
                  <div class="form-group">
                    <select
                      name="category"
                      id="category"
                      class="form-control b-select @error('category') is-invalid @enderror"
                      required
                    >
                      <option value="">Select category of product</option>
                      @foreach(($talentCategories ?? []) as $category)
                        <option
                          value="{{ $category->id }}"
                          @selected(old('category', $product->category_id ?? null) == $category->id)
                        >
                          {{ $category->name }}
                        </option>
                      @endforeach
                    </select>

                    @error('category')
                      <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                  </div>
                </div>

                {{-- Title --}}
                <div class="col-md-12 col-sm-12 col-xs-12 form-list">
                  <h3>Title</h3>
                  <div class="form-group">
                    <input
                      type="text"
                      name="title"
                      id="title"
                      class="form-control @error('title') is-invalid @enderror"
                      placeholder="Title"
                      required
                      maxlength="160"
                      value="{{ old('title', $product->title ?? '') }}"
                      autocomplete="off"
                    >
                    @error('title')
                      <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                  </div>
                </div>

                {{-- Commercial media --}}
                <div class="col-md-12 col-sm-12 col-xs-12 form-list">
                  <h3>Upload Image / Video / Audio commercial of product</h3>
                  <div class="form-group">
                    <input
                      id="commercial"
                      name="commercial"
                      type="file"
                      class="@error('commercial') is-invalid @enderror"
                      accept="image/jpeg,image/png,image/gif,video/mp4,video/quicktime,video/x-matroska,audio/mpeg,audio/mp3,audio/wav,audio/x-wav,audio/mp4"
                    >
                    <small class="text-muted d-block mt-1">
                      Leave blank to keep existing commercial.
                    </small>

                    @error('commercial')
                      <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror

                    @if(!empty($product->commercial_url))
                      <div class="mt-2">
                        <a href="{{ $product->commercial_url }}" target="_blank" rel="noopener">
                          View current commercial
                        </a>
                      </div>
                    @endif
                  </div>
                </div>

                {{-- Sample media --}}
                <div class="col-md-12 col-sm-12 col-xs-12 form-list">
                  <h3>Upload Music / Video / Image sample of product</h3>
                  <div class="form-group">
                    <input
                      id="sample_media"
                      name="video"
                      type="file"
                      class="@error('video') is-invalid @enderror"
                      accept="image/jpeg,image/png,image/gif,video/mp4,video/quicktime,video/x-matroska,audio/mpeg,audio/mp3,audio/wav,audio/x-wav,audio/mp4"
                    >
                    <small class="text-muted d-block mt-1">
                      Leave blank to keep existing sample.
                    </small>

                    @error('video')
                      <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror

                    @if(!empty($product->sample_url))
                      <div class="mt-2">
                        <a href="{{ $product->sample_url }}" target="_blank" rel="noopener">
                          View current sample
                        </a>
                      </div>
                    @endif
                  </div>
                </div>

                {{-- Product bio --}}
                <div class="col-md-12 col-sm-12 col-xs-12 form-list">
                  <h3>Bio information of product</h3>
                  <div class="form-group">
                    <textarea
                      name="product_info"
                      id="product_info"
                      class="form-control @error('product_info') is-invalid @enderror"
                      placeholder="Product information"
                      rows="4"
                      required
                    >{{ old('product_info', $product->product_info ?? '') }}</textarea>

                    @error('product_info')
                      <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                  </div>
                </div>

                {{-- Seller bio --}}
                <div class="col-md-12 col-sm-12 col-xs-12 form-list">
                  <h3>Bio information of seller</h3>
                  <div class="form-group">
                    <textarea
                      name="description"
                      id="description"
                      class="form-control @error('description') is-invalid @enderror"
                      placeholder="Seller information"
                      rows="4"
                      required
                    >{{ old('description', $product->description ?? '') }}</textarea>

                    @error('description')
                      <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                  </div>
                </div>

                {{-- Price --}}
                <div class="col-md-12 col-sm-12 col-xs-12 form-list create-new">
                  <h3>Price</h3>
                  <div class="form-group">
                    <div class="input-group">
                      <span class="input-group-btn">
                        <span class="btn btn-default btn-file" aria-hidden="true">$</span>
                      </span>
                      <input
                        type="text"
                        name="price"
                        id="price"
                        class="form-control @error('price') is-invalid @enderror"
                        value="{{ old('price', $product->price ?? '') }}"
                        inputmode="decimal"
                        placeholder="e.g., 9.99"
                        required
                        autocomplete="off"
                      >
                    </div>
                    @error('price')
                      <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    <div class="text-danger mt-1" id="digit-only" style="display:none;"></div>
                  </div>
                </div>

                {{-- Product files for sale --}}
                <div class="col-md-12 col-sm-12 col-xs-12 form-list">
                  <h3>Upload Product Files (mp3, images, video, pdf)</h3>
                  <div class="form-group">
                    <input
                      id="sale_files"
                      name="pdf[]"
                      type="file"
                      multiple
                      class="@error('pdf') is-invalid @enderror"
                      accept="application/pdf,image/jpeg,image/png,image/gif,video/mp4,video/quicktime,video/x-matroska,audio/mpeg,audio/mp3,audio/wav,audio/x-wav,audio/mp4"
                    >
                    <small class="text-muted d-block mt-1">
                      Optional. Uploading files may replace or add to current files (controller decides).
                    </small>

                    @error('pdf')
                      <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror

                    <div class="row gallery mt-3" id="fsEditGallery"></div>

                    @if(!empty($product->files) && count($product->files))
                      <div class="mt-3">
                        <h5>Current files</h5>
                        <ul class="list-unstyled">
                          @foreach($product->files as $file)
                            <li>
                              <a href="{{ $file->url }}" target="_blank" rel="noopener">{{ $file->name ?? 'File' }}</a>
                            </li>
                          @endforeach
                        </ul>
                      </div>
                    @endif
                  </div>
                </div>
              </div>

              <div class="sec-btn">
                <button type="submit" class="btn btn-success" id="save-product-btn">Save</button>
                <a href="{{ route('seller.my-product') }}" class="btn btn-default">Cancel</a>
              </div>

              <div class="form-group col-md-12" id="loader-product" style="display:none;">
                <button class="btn btn-primary" type="button" disabled>
                  <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                  Please wait! Processing…
                </button>
              </div>
            </form>
          @endif

        </div>
      </div>
    </div>
  </div>
</section>

@include('frontend.talent.login')
<a class="scroll-top-arrow" href="javascript:void(0);"><i class="ti-arrow-up"></i></a>
@endsection
