{{-- 2026-optimized: Buyer Manage Public Profile (Blade)
     - Removes duplicate @extends / duplicate page markup
     - Normalizes routes (choose ONE)
     - Moves CSS/JS into stacks
     - Hardens validation (image/video)
     - Fixes Croppie viewport type + enables preview
     - Uses proper Bootstrap modal/loader patterns
--}}

@extends('layouts.talent')

@section('title', 'Future Starr | Buyer Manage Public Profile')

@section('content')

{{-- Banner --}}
<section
  class="wow fadeIn cover-background social-buzz background-position-top top-space buyer-banner-sec dash"
  style="background-image:url({{ asset('assets/images/buyer/buyer-banner.jpg') }});"
>
  <div class="bg-extra-dark-gray"></div>
  <div class="container">
    <div class="row">
      <div class="col-12 display-table page-title-large">
        <div class="display-table-cell vertical-align-middle text-center padding-30px-tb"></div>
      </div>
    </div>
  </div>
</section>

@push('styles')
<style>
  .profile-card {
    background:#fff;
    border:1px solid #eee;
    border-radius:12px;
    padding:18px;
  }
  .profile-card h4 { margin: 0 0 10px; }
  .profile-divider { border-top:1px solid #eee; margin: 12px 0 18px; }

  .preview-wrap img {
    width:100%;
    max-width: 900px;
    height:auto;
    display:block;
    border-radius:10px;
    border:1px solid #eee;
    margin-top:10px;
  }

  .cropper-wrap {
    display:none;
    margin-top:12px;
    padding:12px;
    border:1px solid #eee;
    border-radius:12px;
    background:#fafafa;
  }

  .btn-fs-primary {
    background:#FF503F;
    border-color:#FF503F;
    color:#fff;
    font-weight:700;
  }
  .btn-fs-primary[disabled] { opacity:.65; cursor:not-allowed; }

  .helper-text { display:block; margin-top:6px; font-size:12px; color:#b02a37; }
  .counter { display:block; margin-top:6px; font-size:12px; color:#b02a37; }

  .loader-area { display:none; margin-top:10px; }
  .video-preview { width:100%; max-width: 640px; border-radius:10px; border:1px solid #eee; margin-top:10px; }
</style>
@endpush

<section class="buyer-con-section">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="buyer-form buyer-product-trophy profile-card">
          <h4>Manage Public Profile</h4>
          <div class="profile-divider"></div>

          {{-- Pick ONE route. I kept "buyer.public.profile.store" (your second version) --}}
          <form
            id="public-profile-form"
            action="{{ route('buyer.public.profile.store') }}"
            method="POST"
            enctype="multipart/form-data"
            novalidate
          >
            @csrf

            {{-- Cover Image --}}
            <div class="form-group">
              <label for="banner-image">
                Cover Picture:
                <small class="text-danger">jpg, jpeg, png (recommended wide banner)</small>
              </label>

              <input
                type="file"
                name="banner_image"
                class="form-control"
                id="banner-image"
                accept=".jpg,.jpeg,.png"
              />

              <div class="preview-wrap">
                <img
                  id="preview-banner"
                  src="{{ !empty($data['banner_image']) ? asset($data['banner_image']) : asset('userImage/banner/placeholder.gif') }}"
                  alt="Cover preview"
                />
              </div>

              <div class="cropper-wrap" id="cropper-wrap">
                <div id="image-preview"></div>
                <div style="display:flex; gap:10px; align-items:center; margin-top:10px; flex-wrap:wrap;">
                  <button type="button" class="btn btn-success" id="btn-crop">
                    Crop Image
                  </button>
                  <button type="button" class="btn btn-default" id="btn-cancel-crop">
                    Cancel
                  </button>
                  <small class="text-muted">
                    Tip: Crop before uploading. Upload button stays disabled until cropped.
                  </small>
                </div>
              </div>

              <input type="hidden" name="encode_image" id="encode_image" value="">
              <input type="hidden" name="db-banner-image" value="{{ !empty($data['banner_image']) ? $data['banner_image'] : '' }}">
            </div>

            {{-- Video Bio --}}
            <div class="form-group">
              <label for="video-bio">
                Video Bio:
                <small class="text-danger">MP4 only, max 10MB, max duration 1min 30sec</small>
              </label>

              <input
                type="file"
                name="video_bio"
                class="form-control"
                id="video-bio"
                accept=".mp4,video/mp4"
              />

              <video class="video-preview" id="videoPreview" controls preload="metadata">
                <source
                  src="{{ !empty($data['bio_video']) ? asset($data['bio_video']) : '' }}"
                  type="video/mp4"
                />
                Your browser does not support HTML5 video.
              </video>

              <input type="hidden" name="db-video-name" value="{{ !empty($data['bio_video']) ? $data['bio_video'] : '' }}">
            </div>

            {{-- Bio --}}
            <div class="form-group">
              <label for="bio_info">
                Bio Information:
                <small class="text-danger">(Max 160 characters)</small>
              </label>

              <textarea
                id="bio_info"
                name="bio_info"
                class="form-control"
                rows="4"
                maxlength="160"
              >{{ old('bio_info', $data['description'] ?? '') }}</textarea>

              <span class="counter" id="charter-left" style="display:none;">
                You have <span id="my-textarea-length-left"></span> characters left.
              </span>
            </div>

            {{-- Actions --}}
            <div class="form-group">
              <button type="submit" class="btn btn-fs-primary" id="upload-profile">
                Upload
              </button>

              <div class="loader-area" id="loader-profile">
                <button class="btn btn-primary" type="button" disabled>
                  <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                  Processing...
                </button>
              </div>
            </div>

          </form>

        </div>
      </div>
    </div>
  </div>
</section>

@endsection

@push('scripts')
<script src="{{ asset('assets/admin/js/croppie.js') }}"></script>
<script>
(function ($) {
  // constants
  const MAX_BIO = 160;
  const MAX_VIDEO_BYTES = 10 * 1024 * 1024; // 10MB
  const MAX_VIDEO_SECONDS = 90;

  const $form = $('#public-profile-form');
  const $bio = $('#bio_info');
  const $leftWrap = $('#charter-left');
  const $left = $('#my-textarea-length-left');

  const $bannerInput = $('#banner-image');
  const $previewBanner = $('#preview-banner');
  const $cropWrap = $('#cropper-wrap');
  const $encode = $('#encode_image');

  const $uploadBtn = $('#upload-profile');
  const $loader = $('#loader-profile');

  const $videoInput = $('#video-bio');
  const $videoPreview = $('#videoPreview');

  let croppie = null;
  let hasCrop = false;

  // Bio counter (use maxlength + live counter)
  function updateBioCounter() {
    const len = ($bio.val() || '').length;
    $leftWrap.show();
    $left.text(Math.max(0, MAX_BIO - len));
  }

  $bio.on('input', updateBioCounter);
  updateBioCounter();

  // Init croppie once
  function initCroppie() {
    if (croppie) return croppie;

    croppie = $('#image-preview').croppie({
      enableExif: true,
      viewport: { width: 900, height: 240, type: 'rectangle' }, // banner shape
      boundary: { width: 980, height: 320 }
    });

    return croppie;
  }

  function resetCropUI() {
    hasCrop = false;
    $encode.val('');
    $cropWrap.hide();
    $previewBanner.show();
    $uploadBtn.prop('disabled', false).attr('title', '');
  }

  // Banner image validation + bind to croppie
  $bannerInput.on('change', function () {
    const file = this.files && this.files[0];
    if (!file) return;

    const validTypes = ['image/jpeg', 'image/png'];
    if (!validTypes.includes(file.type)) {
      if (window.toastr) toastr.error('Only JPG/JPEG/PNG formats are allowed.');
      $(this).val('');
      return resetCropUI();
    }

    // Require crop before submit (only if a new image is selected)
    hasCrop = false;
    $encode.val('');
    $previewBanner.hide();
    $cropWrap.show();
    $uploadBtn.prop('disabled', true).attr('title', 'Crop the image first.');

    if (window.toastr) toastr.info('Please crop the image, then upload.');

    const reader = new FileReader();
    reader.onload = function (e) {
      initCroppie().croppie('bind', { url: e.target.result });
    };
    reader.readAsDataURL(file);
  });

  // Crop button
  $('#btn-crop').on('click', function () {
    if (!croppie) return;

    croppie.croppie('result', {
      type: 'canvas',
      size: { width: 1600, height: 420 }, // export banner
      format: 'png',
      quality: 1
    }).then(function (base64) {
      hasCrop = true;
      $encode.val(base64);
      $uploadBtn.prop('disabled', false).attr('title', '');
      if (window.toastr) toastr.success('Image cropped successfully.');
    }).catch(function () {
      if (window.toastr) toastr.error('Unable to crop image. Please try again.');
    });
  });

  // Cancel crop
  $('#btn-cancel-crop').on('click', function () {
    $bannerInput.val('');
    resetCropUI();
  });

  // Video validation: type, size, duration
  $videoInput.on('change', function () {
    const file = this.files && this.files[0];
    if (!file) return;

    if (file.type !== 'video/mp4') {
      if (window.toastr) toastr.error('Invalid video format. MP4 only.');
      $(this).val('');
      return;
    }
    if (file.size > MAX_VIDEO_BYTES) {
      if (window.toastr) toastr.error('Video exceeds 10MB.');
      $(this).val('');
      return;
    }

    // Duration check using object URL
    const url = URL.createObjectURL(file);
    const tempVideo = document.createElement('video');
    tempVideo.preload = 'metadata';
    tempVideo.src = url;

    tempVideo.onloadedmetadata = function () {
      URL.revokeObjectURL(url);
      const dur = tempVideo.duration || 0;

      if (dur > MAX_VIDEO_SECONDS) {
        if (window.toastr) toastr.error('Video can be max 1min 30sec duration.');
        $videoInput.val('');
        return;
      }

      // preview
      $videoPreview.find('source').attr('src', URL.createObjectURL(file));
      $videoPreview[0].load();
    };

    tempVideo.onerror = function () {
      URL.revokeObjectURL(url);
      if (window.toastr) toastr.error('Could not read the selected video.');
      $videoInput.val('');
    };
  });

  // Submit: show loader, enforce crop if new image picked
  $form.on('submit', function () {
    // If a new banner file selected, require crop result
    const hasNewBanner = $bannerInput[0].files && $bannerInput[0].files.length > 0;

    if (hasNewBanner && !$encode.val()) {
      if (window.toastr) toastr.error('Please crop the cover image before uploading.');
      return false;
    }

    $uploadBtn.hide();
    $loader.show();
    return true;
  });

})(jQuery);
</script>
@endpush
