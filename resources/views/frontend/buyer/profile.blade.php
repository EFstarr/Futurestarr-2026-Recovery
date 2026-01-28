{{-- 2026-optimized: Buyer Account Setting (Blade)
     - Keeps your layout/classes but modernizes form semantics + validation hooks
     - Adds image preview + file type checks
     - Fixes textarea maxlength counter (160)
     - Removes unused moment.js include
     - Uses @push for styles/scripts (safer than inline in content)
--}}

@extends('layouts.talent')

@section('title', 'Future Starr | Buyer Account Setting')

@section('content')

{{-- Banner --}}
<section class="wow fadeIn cover-background buyer-banner-sec socail-buzz background-position-top top-space"
  style="background-image:url({{ asset('assets/images/buyer/buyer-banner.png') }});">
  <div class="bg-extra-dark-gray"></div>
  <div class="container">
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12 display-table page-title-large">
        <div class="display-table-cell vertical-align-middle banner-heading text-center padding-30px-tb">
          <h2 class="text-white">Buyer</h2>
          <span class="display-block text-white opacity6 alt-font">Profile</span>
        </div>
      </div>
    </div>
  </div>
</section>

@push('styles')
<style>
  /* Keep it minimal here; move to your main CSS when possible */
  .profile-preview {
    width: 100%;
    max-width: 560px;
    height: auto;
    border-radius: 10px;
    border: 1px solid #eee;
    display: none;
    margin-top: 10px;
  }
  .help-counter {
    display: none;
    font-size: 12px;
    margin-top: 6px;
  }
  .help-counter strong { font-weight: 700; }
  .invalid-feedback { display: block; }
</style>
@endpush

<section class="buyer-con-section">
  <div class="container">
    <div class="row">

      @include('frontend.sidebar.buyer')

      <div class="col-md-6 col-sm-12 col-xs-12">
        <div class="buyer-form">
          <h4>Edit Account</h4>

          <form method="POST" action="{{ route('buyer.update') }}" enctype="multipart/form-data" novalidate>
            @csrf

            <div class="row">
              <div class="col-md-12">
                <div class="form-sec">

                  {{-- Username --}}
                  <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12 form-list">
                      <h3>User Name</h3>
                      <div class="form-group">
                        <input
                          type="text"
                          class="form-control @error('username') is-invalid @enderror"
                          placeholder="Profile Name"
                          name="username"
                          value="{{ old('username', $profileData['username'] ?? '') }}"
                          autocomplete="username"
                        >
                        @error('username')
                          <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                      </div>
                    </div>

                    {{-- Profile Image --}}
                    <div class="col-md-12 col-sm-12 col-xs-12 form-list">
                      <h3>Profile Image</h3>
                      <div class="form-group">
                        <input
                          id="uploadBtn"
                          type="file"
                          name="profile_pic"
                          accept=".jpg,.jpeg,.png"
                        >

                        {{-- Preview: show selected image OR fallback to existing --}}
                        @php
                          $existingProfile = !empty($profileData['profile_pic']) ? asset($profileData['profile_pic']) : '';
                        @endphp

                        <img
                          id="showImage"
                          class="profile-preview"
                          src="{{ $existingProfile }}"
                          alt="Profile preview"
                        >

                        <input type="hidden" name="old_image" value="{{ $profileData['profile_pic'] ?? '' }}">
                        <small class="text-muted" style="display:block;margin-top:6px;">
                          Allowed: JPG / PNG. Recommended square image.
                        </small>
                      </div>
                    </div>

                    {{-- Bio --}}
                    <div class="col-md-12 col-sm-12 col-xs-12 form-list">
                      <h3>Buyer Bio Information</h3>
                      <small class="text-danger">(Maximum 160 characters allowed.)</small>

                      <div class="form-group">
                        <textarea
                          name="buyer_bio_information"
                          id="description"
                          class="@error('buyer_bio_information') is-invalid @enderror"
                          placeholder="Bio (max 160 characters)"
                          maxlength="160"
                          rows="4"
                          required
                        >{{ old('buyer_bio_information', $profileData['description'] ?? '') }}</textarea>

                        <span id="charter-left" class="text-danger help-counter">
                          You have <strong id="my-textarea-length-left"></strong> characters left.
                        </span>

                        @error('buyer_bio_information')
                          <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                      </div>
                    </div>
                  </div>

                  {{-- Contact Info --}}
                  <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12 form-list">
                      <h3>Contact Information</h3>
                      <div class="form-group">
                        <label>First name</label>
                        <input
                          type="text"
                          class="form-control @error('first_name') is-invalid @enderror"
                          placeholder="First Name"
                          name="first_name"
                          value="{{ old('first_name', $profileData['first_name'] ?? '') }}"
                          autocomplete="given-name"
                        >
                        @error('first_name')
                          <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                      </div>
                    </div>

                    <div class="col-md-12 col-sm-12 col-xs-12 form-list">
                      <div class="form-group">
                        <label>Last name</label>
                        <input
                          type="text"
                          class="form-control @error('last_name') is-invalid @enderror"
                          placeholder="Last name"
                          name="last_name"
                          value="{{ old('last_name', $profileData['last_name'] ?? '') }}"
                          autocomplete="family-name"
                        >
                        @error('last_name')
                          <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                      </div>
                    </div>

                    <div class="col-md-6 col-sm-6 col-xs-12 form-list">
                      <div class="form-group">
                        <label>Email</label>
                        <input
                          type="email"
                          class="form-control @error('email') is-invalid @enderror"
                          placeholder="email"
                          name="email"
                          value="{{ old('email', $profileData['email'] ?? '') }}"
                          readonly
                          autocomplete="email"
                        >
                        @error('email')
                          <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                      </div>
                    </div>

                    <div class="col-md-6 col-sm-6 col-xs-12 form-list">
                      <div class="form-group">
                        <label>Phone</label>
                        <input
                          type="tel"
                          class="form-control @error('phone') is-invalid @enderror"
                          placeholder="Phone"
                          name="phone"
                          value="{{ old('phone', $profileData['phone'] ?? '') }}"
                          inputmode="numeric"
                          autocomplete="tel"
                        >
                        <small class="text-muted" style="display:block;margin-top:6px;">
                          Enter digits only (10+ digits). Server-side validation should normalize formatting.
                        </small>
                        @error('phone')
                          <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                      </div>
                    </div>

                    <div class="col-md-4 col-sm-4 col-xs-12 form-list">
                      <div class="form-group">
                        <label>City</label>
                        <input
                          type="text"
                          class="form-control @error('city') is-invalid @enderror"
                          placeholder="City"
                          name="city"
                          value="{{ old('city', $profileData['city'] ?? '') }}"
                          autocomplete="address-level2"
                        >
                        @error('city')
                          <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                      </div>
                    </div>

                    <div class="col-md-4 col-sm-4 col-xs-12 form-list">
                      <div class="form-group">
                        <label>State</label>
                        <input
                          type="text"
                          class="form-control @error('state') is-invalid @enderror"
                          placeholder="State"
                          name="state"
                          value="{{ old('state', $profileData['state'] ?? '') }}"
                          autocomplete="address-level1"
                        >
                        @error('state')
                          <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                      </div>
                    </div>

                    <div class="col-md-4 col-sm-4 col-xs-12 form-list">
                      <div class="form-group">
                        <label>Zip Code</label>
                        <input
                          type="text"
                          class="form-control @error('zip_code') is-invalid @enderror"
                          placeholder="Zip Code"
                          name="zip_code"
                          value="{{ old('zip_code', $profileData['zip_code'] ?? '') }}"
                          inputmode="numeric"
                          autocomplete="postal-code"
                        >
                        @error('zip_code')
                          <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                      </div>
                    </div>

                    <div class="col-md-12 col-sm-12 col-xs-12 form-list">
                      <div class="form-group">
                        <label>Address</label>
                        <textarea
                          name="address"
                          id="address"
                          placeholder="Address"
                          rows="3"
                          required
                          class="@error('address') is-invalid @enderror"
                          autocomplete="street-address"
                        >{{ old('address', $profileData['address'] ?? '') }}</textarea>
                        @error('address')
                          <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                      </div>
                    </div>

                  </div>{{-- /row --}}
                </div>{{-- /form-sec --}}
              </div>
            </div>

            <div class="sec-btn">
              <button type="submit">Save</button>
              <a href="{{ route('buyer.dashboard') }}">Cancel</a>
            </div>

          </form>
        </div>
      </div>

    </div>
  </div>
</section>

<script>
  var onlyMessageChatPage = 1;
</script>

@endsection

@push('scripts')
<script>
(function () {
  // Image preview
  const upload = document.getElementById('uploadBtn');
  const img = document.getElementById('showImage');

  // show existing image if present
  if (img && img.getAttribute('src')) {
    const src = img.getAttribute('src');
    if (src && src !== '#') img.style.display = 'block';
  }

  if (upload && img) {
    upload.addEventListener('change', function () {
      const file = this.files && this.files[0];
      if (!file) return;

      const ok = ['image/jpeg', 'image/png'].includes(file.type);
      if (!ok) {
        if (window.toastr) toastr.error('Only JPG/JPEG/PNG images are allowed.');
        upload.value = '';
        img.style.display = 'none';
        return;
      }

      const url = URL.createObjectURL(file);
      img.src = url;
      img.style.display = 'block';
      img.onload = () => URL.revokeObjectURL(url);
    });
  }

  // Bio counter (160)
  const bio = document.getElementById('description');
  const leftWrap = document.getElementById('charter-left');
  const left = document.getElementById('my-textarea-length-left');
  const MAX = 160;

  function updateCounter() {
    if (!bio || !leftWrap || !left) return;
    const len = (bio.value || '').length;
    leftWrap.style.display = 'inline-block';
    left.textContent = Math.max(0, MAX - len);
  }

  if (bio) {
    bio.addEventListener('input', updateCounter);
    updateCounter();
  }
})();
</script>
@endpush
