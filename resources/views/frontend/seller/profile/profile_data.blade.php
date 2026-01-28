{{-- resources/views/seller/public-profile/manage.blade.php (2026 Vite+Ziggy+Inertia hybrid safe) --}}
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
    <div class="row"></div>

    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="buyer-form commercial-sec update">
          <div class="row">
            <div class="col-md-6">
              <h4>Manage Public Profile</h4>
            </div>
          </div>

          <div class="row new-update">
            <form id="public-profile-form"
                  action="{{ route('seller.public.profile.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  novalidate>
              @csrf

              {{-- Cover Picture --}}
              <div class="form-group col-md-12">
                <label>Cover Picture:&nbsp;<small class="text-danger">jpg, png, jpeg format allowed.</small></label>
                <input type="file"
                       name="banner_image"
                       class="form-control"
                       id="banner-image"
                       accept=".jpg,.jpeg,.png">

                <img id="preview-banner"
                     src="{{ !empty($data['banner_image']) ? asset($data['banner_image']) : asset('userImage/banner/placeholder.gif') }}"
                     alt="Cover preview"
                     style="display:block;" />

                <div class="col-md-10 show-cropper" style="display:none;border-right:1px solid #ddd;">
                  <div id="image-preview"></div>
                  <button type="button" class="btn btn-success crop_image">Crop Image</button>
                </div>

                <img id="encode_image_img" src="" alt="" style="display:none;">
                <input type="hidden" name="encode_image" id="encode_image" value="">
                <input type="hidden" name="db-banner-image" value="{{ !empty($data['banner_image']) ? $data['banner_image'] : '' }}">
              </div>

              {{-- Video Bio --}}
              <div class="form-group col-md-12">
                <label>Video Bio:&nbsp;<small class="text-danger">Allowed formats: mp4 and video duration of max 1min 30 sec.</small></label>
                <input type="file" name="video_bio" class="form-control" id="video-bio" accept="video/mp4">

                <video width="400" height="300" controls>
                  <source src="{{ !empty($data['bio_video']) ? asset($data['bio_video']) : '' }}" id="video_here">
                  Your browser does not support HTML5 video.
                </video>

                <input type="hidden" name="db-video-name" value="{{ !empty($data['bio_video']) ? $data['bio_video'] : '' }}">
              </div>

              {{-- Bio --}}
              <div class="form-group col-md-12">
                <label class="mb-0">Bio Information:</label><br>
                <label><small class="text-danger">(Maximum 160 characters allowed.)</small></label>

                <textarea id="bio_info" name="bio_info" rows="4" cols="50" maxlength="160">{{ old('bio_info', $data['description'] ?? '') }}</textarea>

                <span id="charter-left" class="text-danger" style="display:none;">
                  You have&nbsp;<span id="my-textarea-length-left"></span>&nbsp;characters left.
                </span>
              </div>

              <div class="form-group col-md-12">
                <button type="submit"
                        class="btn btn-primary hide-off"
                        id="upload-profile"
                        style="background-color:#FF503F; color:#fff; font-weight:bold;">
                  Upload
                </button>
              </div>

              <div class="form-group col-md-12" id="loader-profile" style="display:none;">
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
  </div>
</section>

@include('frontend.talent.login')
<a class="scroll-top-arrow" href="javascript:void(0);"><i class="ti-arrow-up"></i></a>
@endsection

@push('scripts')
<script>
/**
 * 2026 stabilization:
 * - Removes jQuery dependency.
 * - Loads Croppie via Vite/ app-v2 (preferred). If you cannot yet, keep a script tag in layout once.
 * - Fixes accept list and MIME checks.
 * - Fixes invalid "video/wav" check (removed) and keeps mp4 only.
 * - Fixes filesize math: enforce 10MB true limit.
 * - Fixes duration check for 90 seconds.
 * - Avoids undefined toastr failures (fallback to alert).
 *
 * REQUIRED: layouts.talent loads app-v2 via:
 * @routes
 * @vite(['resources/css/app-v2.css','resources/js/app-v2.js'])
 * @stack('scripts')
 */

(function () {
  const MAX_BIO = 160;
  const MAX_VIDEO_BYTES = 10 * 1024 * 1024; // 10MB
  const MAX_VIDEO_SECONDS = 90;

  function notify(type, msg) {
    if (window.toastr && typeof window.toastr[type] === 'function') return window.toastr[type](msg);
    window.alert(msg);
  }

  // Bio counter
  const bio = document.getElementById('bio_info');
  const counterWrap = document.getElementById('charter-left');
  const leftEl = document.getElementById('my-textarea-length-left');

  function updateBioCounter() {
    if (!bio || !counterWrap || !leftEl) return;
    const len = bio.value.length;
    const left = Math.max(0, MAX_BIO - len);
    counterWrap.style.display = 'inline';
    leftEl.textContent = String(left);
    if (len > MAX_BIO) bio.value = bio.value.substring(0, MAX_BIO);
  }

  if (bio) {
    bio.setAttribute('maxlength', String(MAX_BIO));
    bio.addEventListener('input', updateBioCounter);
    updateBioCounter();
  }

  // Submit loader UX
  const form = document.getElementById('public-profile-form');
  const loader = document.getElementById('loader-profile');
  const uploadBtn = document.getElementById('upload-profile');
  if (form && loader && uploadBtn) {
    form.addEventListener('submit', () => {
      loader.style.display = 'block';
      uploadBtn.style.display = 'none';
    });
  }

  // Cover crop (Croppie)
  const bannerInput = document.getElementById('banner-image');
  const previewBanner = document.getElementById('preview-banner');
  const showCropper = document.querySelector('.show-cropper');
  const cropBtn = document.querySelector('.crop_image');
  const encodeInput = document.getElementById('encode_image');
  const encodeImg = document.getElementById('encode_image_img');

  let croppieInstance = null;

  function ensureCroppie() {
    // Croppie must exist on window from app-v2 or a single layout script include
    if (!window.Croppie) return false;
    if (croppieInstance) return true;

    const el = document.getElementById('image-preview');
    if (!el) return false;

    croppieInstance = new Croppie(el, {
      enableExif: false,
      viewport: { width: 600, height: 200, type: 'square' },
      boundary: { width: 900, height: 200 },
    });

    return true;
  }

  if (bannerInput) {
    bannerInput.addEventListener('change', async () => {
      const file = bannerInput.files && bannerInput.files[0];
      if (!file) return;

      const okType = ['image/png','image/jpeg','image/jpg','image/webp','image/gif'].includes(file.type);
      if (!okType) {
        notify('error', 'Only jpg, jpeg, png format allowed.');
        bannerInput.value = '';
        return;
      }

      // Show cropper UI
      if (previewBanner) previewBanner.style.display = 'none';
      if (showCropper) showCropper.style.display = 'block';

      if (uploadBtn) {
        uploadBtn.disabled = true;
        uploadBtn.title = 'Crop the image first or refresh the page';
      }

      if (!ensureCroppie()) {
        notify('error', 'Cropping tool not loaded. Add Croppie to app-v2 or layout.');
        return;
      }

      notify('info', 'Please crop the image before submit by clicking crop button.');

      const reader = new FileReader();
      reader.onload = async (e) => {
        try {
          await croppieInstance.bind({ url: e.target.result });
        } catch (_) {}
      };
      reader.readAsDataURL(file);
    });
  }

  if (cropBtn) {
    cropBtn.addEventListener('click', async () => {
      if (!croppieInstance) {
        notify('error', 'Cropper not initialized.');
        return;
      }
      try {
        const response = await croppieInstance.result({
          type: 'canvas',
          size: { width: 1200, height: 280 }
        });

        if (!response) {
          notify('error', 'Technical error.');
          return;
        }

        notify('success', 'Image cropped successfully!');
        if (uploadBtn) { uploadBtn.disabled = false; uploadBtn.title = ''; }
        if (encodeInput) encodeInput.value = response;
        if (encodeImg) { encodeImg.src = response; encodeImg.style.display = 'block'; }
      } catch (e) {
        notify('error', 'Technical error.');
      }
    });
  }

  // Video validation (mp4 only)
  const videoInput = document.getElementById('video-bio');
  const videoSource = document.getElementById('video_here');

  if (videoInput) {
    videoInput.addEventListener('change', async () => {
      const file = videoInput.files && videoInput.files[0];
      if (!file) return;

      if (file.type !== 'video/mp4') {
        notify('error', 'Invalid file format. Only MP4 allowed.');
        videoInput.value = '';
        return;
      }

      if (file.size > MAX_VIDEO_BYTES) {
        notify('info', 'FutureStarr accepts maximum file size of 10MB.');
        videoInput.value = '';
        return;
      }

      // Duration check
      const url = URL.createObjectURL(file);
      const probe = document.createElement('video');
      probe.preload = 'metadata';

      probe.onloadedmetadata = function () {
        const dur = probe.duration || 0;
        URL.revokeObjectURL(url);

        if (dur > MAX_VIDEO_SECONDS) {
          notify('error', 'Video can be max of 1min 30sec duration.');
          videoInput.value = '';
          return;
        }

        // Preview
        if (videoSource) {
          videoSource.src = URL.createObjectURL(file);
          const videoEl = videoSource.parentElement;
          if (videoEl && typeof videoEl.load === 'function') videoEl.load();
        }
      };

      probe.src = url;
    });
  }
})();
</script>
@endpush

{{-- IMPORTANT: remove this from the view to prevent mixed asset strategy:
<script src="{{ asset('assets/admin/js/croppie.js')}}"></script>

Preferred: add Croppie to app-v2.js or include once in layouts.talent, not per-view.
--}}
