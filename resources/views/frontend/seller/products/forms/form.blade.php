@extends('layouts.talent')

@section('title', 'Add Product | Seller')

@section('content')
@vite([
  'resources/css/pages/seller-product-create.css',
  'resources/js/pages/seller-product-create.js'
])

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
        <div class="row align-items-center">
          <div class="col-md-6">
            <h1 class="seller-add-product-h1">Add Product</h1>
          </div>
          <div class="col-md-6 text-right">
            <a href="{{ route('seller.my-product') }}" class="back-btn ap-back-btn" title="Go Back" aria-label="Go back">
              <i class="ti-arrow-left" aria-hidden="true"></i>
            </a>
          </div>
        </div>

        <div class="well panel panel-danger panel-m">
          <div class="panel-body">

            <form
              id="add-product-form"
              method="POST"
              action="{{ route('seller.store-product') }}"
              enctype="multipart/form-data"
              novalidate
            >
              @csrf

              {{-- Category --}}
              <div class="form-group">
                <label for="category">Category <span class="text-danger">*</span></label>
                <select
                  required
                  name="category"
                  id="category"
                  class="form-control b-select @error('category') is-invalid @enderror"
                >
                  <option value="">Select category of product</option>
                  @foreach(($catagories ?? []) as $category)
                    <option value="{{ $category->id }}" @selected(old('category') == $category->id)>
                      {{ $category->name }}
                    </option>
                  @endforeach
                </select>
                @error('category')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>

              {{-- Title --}}
              <div class="form-group">
                <label for="title">Title <span class="text-danger">*</span></label>
                <input
                  type="text"
                  class="form-control @error('title') is-invalid @enderror"
                  required
                  name="title"
                  id="title"
                  value="{{ old('title') }}"
                  placeholder="Title"
                  maxlength="160"
                  autocomplete="off"
                >
                @error('title')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>

              {{-- Commercial (logo/commercial section) --}}
              <div class="form-group p-b-upload">
                <label for="commercial">
                  Product Logo / Commercial
                  <span class="text-danger">Upload audio, image, or video (1–2 min recommended)</span>
                </label>

                <div class="file-upload">
                  <div class="file-select">
                    <div class="file-select-button" id="fileNameCommercial">Browse</div>
                    <div class="file-select-name" id="selected-commercial-file">No file selected</div>

                    <input
                      type="file"
                      required
                      name="commercial"
                      id="commercial"
                      class="@error('commercial') is-invalid @enderror"
                      accept="image/jpeg,image/png,image/gif,video/mp4,video/quicktime,video/x-matroska,audio/mpeg,audio/mp3,audio/wav,audio/x-wav,audio/mp4"
                    >
                  </div>
                </div>

                @error('commercial')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>

              {{-- Sample media --}}
              <div class="form-group p-b-upload">
                <label for="video">
                  Sample Product Media
                  <span class="text-danger">Upload audio, image, or video (watermark images)</span>
                </label>

                <div class="file-upload">
                  <div class="file-select">
                    <div class="file-select-button" id="fileNameSample">Browse</div>
                    <div class="file-select-name" id="selected-video-file">No file selected</div>

                    <input
                      type="file"
                      required
                      name="video"
                      id="video"
                      class="@error('video') is-invalid @enderror"
                      accept="image/jpeg,image/png,image/gif,video/mp4,video/quicktime,video/x-matroska,audio/mpeg,audio/mp3,audio/wav,audio/x-wav,audio/mp4"
                    >
                  </div>
                </div>

                @error('video')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>

              {{-- Product info --}}
              <div class="form-group">
                <label for="product_info">Bio Information of Product <span class="text-danger">*</span></label>
                <textarea
                  class="form-control @error('product_info') is-invalid @enderror"
                  required
                  placeholder="Bio Information of Product"
                  rows="4"
                  name="product_info"
                  id="product_info"
                >{{ old('product_info') }}</textarea>
                @error('product_info')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>

              {{-- Seller bio --}}
              <div class="form-group">
                <label for="description">Bio Information of Seller <span class="text-danger">*</span></label>
                <textarea
                  class="form-control @error('description') is-invalid @enderror"
                  required
                  name="description"
                  id="description"
                  rows="4"
                  placeholder="Bio Information of Seller"
                >{{ old('description') }}</textarea>
                @error('description')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>

              {{-- Price --}}
              <div class="form-group">
                <label for="price">Price of Product <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-addon"><i class="fas fa-usd" aria-hidden="true"></i></span>
                  <input
                    type="text"
                    name="price"
                    required
                    id="price"
                    class="form-control price @error('price') is-invalid @enderror"
                    placeholder="Price (e.g., 9.99)"
                    value="{{ old('price') }}"
                    inputmode="decimal"
                    autocomplete="off"
                  >
                </div>
                @error('price')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
                <div class="text-danger mt-1" id="digit-only" style="display:none;"></div>
              </div>

              {{-- Files for sale --}}
              <div class="form-group">
                <label for="pdf">
                  Upload Product For Sale
                  <span class="text-danger">(mp3, images, video, pdf)</span>
                </label>

                <div class="file-upload">
                  <div class="file-select">
                    <div class="file-select-button" id="fileNameUploads">Browse</div>
                    <div class="file-select-name" id="selected-pdf-file">No file selected</div>

                    <input
                      type="file"
                      required
                      multiple
                      id="pdf"
                      name="pdf[]"
                      class="@error('pdf') is-invalid @enderror"
                      accept="application/pdf,image/jpeg,image/png,image/gif,video/mp4,video/quicktime,video/x-matroska,audio/mpeg,audio/mp3,audio/wav,audio/x-wav,audio/mp4"
                    >
                  </div>

                  <div class="container">
                    <div class="row gallery" id="fsGallery"></div>
                  </div>
                </div>

                @error('pdf')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>

              {{-- Social links (make optional for scale; don’t hard-require) --}}
              <div class="upload-products social-media-icons">
                <label>Social media links (optional)</label>

                <div class="form-group">
                  <div class="row">
                    <div class="col-sm-1 icon">
                      <i class="fa fa-facebook-f facebook-icon-large" aria-hidden="true"></i>
                    </div>
                    <div class="col-sm-11">
                      <input
                        class="form-control"
                        type="url"
                        name="facebookLink"
                        id="facebookLink"
                        placeholder="Facebook URL"
                        value="{{ old('facebookLink') }}"
                      >
                      @error('facebookLink')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                      @enderror
                    </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="row">
                    <div class="col-sm-1 icon">
                      <i class="fa fa-instagram facebook-icon-large" aria-hidden="true"></i>
                    </div>
                    <div class="col-sm-11">
                      <input
                        class="form-control"
                        type="url"
                        name="instagramLink"
                        id="instagramLink"
                        placeholder="Instagram URL"
                        value="{{ old('instagramLink') }}"
                      >
                      @error('instagramLink')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                      @enderror
                    </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="row">
                    <div class="col-sm-1 icon">
                      <i class="fa fa-twitter facebook-icon-large" aria-hidden="true"></i>
                    </div>
                    <div class="col-sm-11">
                      <input
                        class="form-control"
                        type="url"
                        name="twitterLink"
                        id="twitterLink"
                        placeholder="X / Twitter URL"
                        value="{{ old('twitterLink') }}"
                      >
                      @error('twitterLink')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                      @enderror
                    </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="checkbox">
                    <label>
                      <input type="checkbox" name="productright" value="1" @checked(old('productright') == 1)>
                      You agree that you are the original owner and have full rights to this product
                    </label>
                  </div>
                  @error('productright')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                  @enderror
                </div>
              </div>

              {{-- Submit --}}
              <button
                type="submit"
                class="btn btn-success"
                id="upload-product"
              >
                Save
              </button>

              <div class="form-group col-md-12" id="loader-product" style="display:none;">
                <button class="btn btn-primary" type="button" disabled>
                  <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                  Please wait! Processing…
                </button>
              </div>

            </form>

          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Popups (leave markup; control via Vite JS) --}}
  <div class="error-pop upload-limit-10" id="fsUploadLimitModal" aria-hidden="true">
    <div class="error-pop-inner">
      <button type="button" class="close-error-pop-btn" data-fs-close="fsUploadLimitModal" aria-label="Close">
        <i class="fa fa-times" aria-hidden="true"></i>
      </button>
      <div class="error-content">
        <div class="center-img">
          <img src="{{ asset('assets/images/uploadlimit10mb.png') }}" alt="Upload limit">
        </div>
        <p class="pop-text-1">Please upload video/music 1–2 mins long.</p>
        <p class="pop-text-2">File size no larger than 10MB</p>
      </div>
    </div>
  </div>

  <div class="error-pop send-to-approval" id="fsApprovalModal" aria-hidden="true">
    <div class="error-pop-inner">
      <button type="button" class="close-error-pop-btn" data-fs-close="fsApprovalModal" aria-label="Close">
        <i class="fa fa-times" aria-hidden="true"></i>
      </button>
      <div class="error-content">
        <div class="center-img">
          <img src="{{ asset('assets/images/sendtoapproval.png') }}" alt="Sent to approval">
        </div>
        <p class="pop-text-3">Your product has been sent to admin for approval</p>
      </div>
    </div>
  </div>

  <div class="error-pop upload-process" id="fsUploadProgressModal" aria-hidden="true">
    <div class="error-pop-inner">
      <div class="error-content">
        <div class="center-img">
          <div class="upload-percentage" id="fsUploadPercentText">Uploading…</div>
        </div>
        <p class="pop-text-3">Product is uploading</p>
        <p class="pop-text-3">Please wait…</p>
      </div>
    </div>
  </div>

</section>

@include('frontend.talent.login')
<a class="scroll-top-arrow" href="javascript:void(0);"><i class="ti-arrow-up"></i></a>
@endsection
