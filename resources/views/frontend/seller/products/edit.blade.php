{{-- resources/views/seller/edit-product.blade.php (example path) --}}
@extends('layouts.talent')

@section('title', 'Edit Product')

@push('head')
  {{-- No page-level @vite needed if layouts.talent already loads app-v2 --}}
@endpush

@section('content')
<div id="seller-header">
  <div id="sub-header" class="container-fluid fs-seller-header">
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
          <div class="row align-items-center">
            <div class="col-md-6">
              <h4>Edit Product</h4>
            </div>
            <div class="col-md-6">
              <a href="{{ route('seller.my-product') }}"
                 class="pull-right back-btn fs-back-btn"
                 title="Go Back">
                <i class="ti-arrow-left" aria-hidden="true"></i>
              </a>
            </div>
          </div>

          <form id="edit-product-form"
                method="POST"
                action="{{ route('seller.update-product') }}"
                enctype="multipart/form-data"
                novalidate>
            @csrf

            <input type="hidden" name="talent_id" value="{{ $talent['id'] }}">

            <div class="row">
              <div class="col-md-12">
                <div class="form-sec">
                  <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12 form-list">
                      <label for="category">Select category of product</label>
                      <div class="form-group">
                        <select id="category" name="category" class="form-control b-select">
                          <option value="">Select category of product</option>
                          @if(!empty($talentCategories))
                            @foreach($talentCategories as $category)
                              <option value="{{ $category->id }}"
                                @selected((int)$category->id === (int)$talent['talent_category_id'])>
                                {{ $category->name }}
                              </option>
                            @endforeach
                          @endif
                        </select>
                        @error('category')
                          <span class="alert alert-danger" role="alert">{{ $message }}</span>
                        @enderror
                      </div>
                    </div>

                    <div class="col-md-12 col-sm-12 col-xs-12 form-list">
                      <label for="title">Title</label>
                      <div class="form-group">
                        <input id="title"
                               name="title"
                               type="text"
                               class="form-control"
                               placeholder="Title"
                               value="{{ old('title', $talent['title']) }}">
                      </div>
                      @error('title')
                        <span class="alert alert-danger" role="alert">{{ $message }}</span>
                      @enderror
                    </div>

                    <div class="col-md-12 col-sm-12 col-xs-12 form-list">
                      <label for="commercial">
                        Product Logo/Commercial Section -
                        <span class="text-danger">Upload Audio, Jpeg, Png Image or Video (1–2 min limit)</span>
                      </label>

                      <div class="form-group">
                        <input id="commercial"
                               type="file"
                               name="commercial"
                               accept="image/*,video/mp4,video/webm,audio/mpeg,audio/wav">
                        <div class="help-block">
                          <span id="selected-commercial-file" class="text-muted"></span>
                        </div>
                      </div>

                      <label class="text-danger">
                        <span id="prevCommercial">{{ $talent['getCommercila']['image_name'] ?? '' }}</span>
                      </label>

                      <input type="hidden" name="old_commercial" value="{{ $talent['getCommercila']['image_name'] ?? '' }}">
                      @error('commercial')
                        <span class="alert alert-danger" role="alert">{{ $message }}</span>
                      @enderror
                    </div>

                    <div class="col-md-12 col-sm-12 col-xs-12 form-list">
                      <label for="video">
                        Sample Product section -
                        <span class="text-danger">Upload Audio, Jpeg/png images or Video (Note: Image should be water marked)</span>
                      </label>

                      <div class="form-group">
                        <input id="video"
                               type="file"
                               name="video"
                               accept="image/*,video/mp4,video/webm,audio/mpeg,audio/wav">
                        <div class="help-block">
                          <span id="selected-video-file" class="text-muted"></span>
                        </div>
                      </div>

                      <label class="text-danger">
                        <span id="prevSample">{{ $talent['getSampleMedia']['video_name'] ?? '' }}</span>
                      </label>

                      <input type="hidden" name="old_video" value="{{ $talent['getSampleMedia']['video_name'] ?? '' }}">
                      @error('video')
                        <span class="alert alert-danger" role="alert">{{ $message }}</span>
                      @enderror
                    </div>

                    <div class="col-md-12 col-sm-12 col-xs-12 form-list">
                      <label for="product_info">Bio information of product</label>
                      <div class="form-group">
                        <textarea name="product_info"
                                  id="product_info"
                                  class="form-control"
                                  placeholder="Product information"
                                  required>{{ old('product_info', $talent['product_info']) }}</textarea>
                      </div>
                      @error('product_info')
                        <span class="alert alert-danger" role="alert">{{ $message }}</span>
                      @enderror
                    </div>

                    <div class="col-md-12 col-sm-12 col-xs-12 form-list">
                      <label for="description">Bio information of seller</label>
                      <div class="form-group">
                        <textarea name="description"
                                  id="description"
                                  class="form-control"
                                  placeholder="Seller information"
                                  required>{{ old('description', $talent['description']) }}</textarea>
                      </div>
                      @error('description')
                        <span class="alert alert-danger" role="alert">{{ $message }}</span>
                      @enderror
                    </div>

                    <div class="col-md-12 col-sm-12 col-xs-12 form-list">
                      <label for="price">Price</label>
                      <div class="form-group">
                        <input id="price"
                               type="text"
                               class="form-control js-price"
                               placeholder="Price"
                               value="{{ old('price', $talent['price']) }}"
                               name="price"
                               inputmode="decimal"
                               autocomplete="off">
                      </div>

                      @error('price')
                        <span class="alert alert-danger" role="alert">{{ $message }}</span>
                      @enderror
                      <span class="alert alert-danger" role="alert" id="digit-only" style="display:none;"></span>
                    </div>

                    <div class="col-md-12 col-sm-12 col-xs-12 form-list">
                      <label for="pdf">
                        Upload Product
                        <span class="text-danger">(Mp3, jpeg, video, Audio)</span>
                      </label>

                      <div class="form-group">
                        <input id="pdf"
                               type="file"
                               name="pdf[]"
                               multiple
                               accept="image/*,video/mp4,video/webm,audio/mpeg,audio/wav,application/pdf">
                        <div class="help-block">
                          <span id="selected-pdf-file" class="text-muted"></span>
                        </div>
                      </div>

                      <label class="text-danger">
                        <span id="prevProduct">{{ $talent['getProductMedia']['pdf_name'] ?? '' }}</span>
                      </label>

                      <input type="hidden" name="old_pdf" value="{{ $talent['getProductMedia']['pdf_name'] ?? '' }}">
                      @error('pdf')
                        <span class="alert alert-danger" role="alert">{{ $message }}</span>
                      @enderror
                    </div>

                  </div>
                </div>
              </div>
            </div>

            <button type="submit"
                    class="btn btn-primary hide-off"
                    id="upload-product-edit"
                    style="background-color:#FF503F;color:#fff;font-weight:bold;">
              Save
            </button>

            <div class="form-group col-md-12" id="loader-product-edit" style="display:none;">
              <button class="btn btn-primary" type="button" disabled>
                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                Please wait! we are processing your request.
              </button>
            </div>
          </form>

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
 * 2026-safe: no inline jQuery dependency.
 * If toastr exists globally, it will be used. Otherwise falls back to alert().
 */
(function () {
  const form = document.getElementById('edit-product-form');
  const loader = document.getElementById('loader-product-edit');
  const submitBtn = document.getElementById('upload-product-edit');

  const priceInput = document.getElementById('price');
  const digitOnly = document.getElementById('digit-only');

  const commercial = document.getElementById('commercial');
  const video = document.getElementById('video');
  const pdf = document.getElementById('pdf');

  const commercialName = document.getElementById('selected-commercial-file');
  const videoName = document.getElementById('selected-video-file');
  const pdfName = document.getElementById('selected-pdf-file');

  const MAX_BYTES = 10 * 1024 * 1024; // 10MB
  const MAX_VIDEO_SECONDS = 90; // 1m30s

  const ALLOWED_MIME = new Set([
    'image/gif',
    'image/jpeg',
    'image/png',
    'image/webp',
    'video/mp4',
    'video/webm',
    'audio/mpeg', // mp3
    'audio/wav',
    'application/pdf'
  ]);

  function notifyError(msg) {
    if (window.toastr && typeof window.toastr.error === 'function') {
      window.toastr.error(msg);
      return;
    }
    alert(msg);
  }

  function setSelectedName(el, file) {
    if (!el) return;
    el.textContent = file ? file.name : '';
  }

  function isVideo(file) {
    return file && (file.type === 'video/mp4' || file.type === 'video/webm');
  }

  async function getVideoDurationSeconds(file) {
    const url = URL.createObjectURL(file);
    try {
      const v = document.createElement('video');
      v.preload = 'metadata';
      v.src = url;

      await new Promise((resolve, reject) => {
        v.onloadedmetadata = () => resolve();
        v.onerror = () => reject(new Error('Unable to read video metadata'));
      });

      return Number(v.duration || 0);
    } finally {
      URL.revokeObjectURL(url);
    }
  }

  async function validateSingleFile(file, { allowPdf = false } = {}) {
    if (!file) return true;

    if (!ALLOWED_MIME.has(file.type)) {
      notifyError('Invalid file format. Please choose an allowed file type.');
      return false;
    }

    if (!allowPdf && file.type === 'application/pdf') {
      notifyError('PDF not allowed in this field.');
      return false;
    }

    if (file.size > MAX_BYTES) {
      notifyError('Future Starr accepts maximum file size 10 MB.');
      return false;
    }

    if (isVideo(file)) {
      try {
        const seconds = await getVideoDurationSeconds(file);
        if (seconds > MAX_VIDEO_SECONDS) {
          notifyError('Video can be max of 1min 30sec duration.');
          return false;
        }
      } catch (e) {
        notifyError('Could not validate video duration. Please try a different file.');
        return false;
      }
    }

    return true;
  }

  async function handleInputChange(input, labelEl, options) {
    const file = input.files && input.files[0] ? input.files[0] : null;
    setSelectedName(labelEl, file);

    const ok = await validateSingleFile(file, options);
    if (!ok) {
      input.value = '';
      setSelectedName(labelEl, null);
    }
  }

  if (form) {
    form.addEventListener('submit', () => {
      if (loader) loader.style.display = 'block';
      if (submitBtn) submitBtn.style.display = 'none';
    });
  }

  // Price validation: digits + one decimal dot
  if (priceInput) {
    priceInput.addEventListener('keypress', (event) => {
      const ch = String.fromCharCode(event.which || event.keyCode);
      const isDot = ch === '.';
      const isDigit = ch >= '0' && ch <= '9';

      if (!isDigit && !isDot) {
        event.preventDefault();
        if (digitOnly) {
          digitOnly.style.display = 'block';
          digitOnly.textContent = 'Only digits and decimal values are allowed.';
        }
        return;
      }

      if (isDot && priceInput.value.includes('.')) {
        event.preventDefault();
        if (digitOnly) {
          digitOnly.style.display = 'block';
          digitOnly.textContent = 'Only one decimal point is allowed.';
        }
      } else if (digitOnly) {
        digitOnly.style.display = 'none';
        digitOnly.textContent = '';
      }
    });
  }

  if (commercial) {
    commercial.addEventListener('change', () => handleInputChange(commercial, commercialName, { allowPdf: false }));
  }

  if (video) {
    video.addEventListener('change', () => handleInputChange(video, videoName, { allowPdf: false }));
  }

  if (pdf) {
    // pdf[] can be multiple; validate each quickly, but keep UX simple:
    pdf.addEventListener('change', async () => {
      const files = pdf.files ? Array.from(pdf.files) : [];
      if (pdfName) pdfName.textContent = files.length ? `${files.length} file(s) selected` : '';

      for (const f of files) {
        const ok = await validateSingleFile(f, { allowPdf: true });
        if (!ok) {
          pdf.value = '';
          if (pdfName) pdfName.textContent = '';
          break;
        }
      }
    });
  }
})();
</script>
@endpush

@push('head')
<style>
  .fs-seller-header{
    background-color: rgb(21, 24, 41);
    min-height: 75px;
  }
  .fs-back-btn{
    background:#b43e38 !important;
    color:#fff !important;
  }
</style>
@endpush
