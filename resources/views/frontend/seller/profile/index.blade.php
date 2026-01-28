{{-- resources/views/seller/profile/edit.blade.php (2026 Vite+Ziggy+Inertia hybrid safe) --}}
@extends('layouts.talent')

@section('content')
{{-- banner start --}}
<section
  class="wow fadeIn cover-background buyer-banner-sec socail-buzz background-position-top top-space"
  style="background-image:url({{ asset('assets/images/buyer/buyer-banner.png') }});"
>
  <div class="bg-extra-dark-gray"></div>
  <div class="container">
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12 display-table page-title-large">
        <div class="display-table-cell vertical-align-middle banner-heading text-center padding-30px-tb">
          <h2 class="text-white">Seller</h2>
          <span class="display-block text-white opacity6 alt-font">Profile</span>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="buyer-con-section">
  <div class="container">
    <div class="row">
      @include('frontend.sidebar.seller')

      <div class="col-md-7 col-sm-7 col-xs-12">
        <div class="buyer-form">
          <h4>Edit Account</h4>

          <form method="POST" action="{{ route('seller.update') }}" enctype="multipart/form-data" id="fsSellerProfileForm">
            @csrf

            <div class="row">
              <div class="col-md-12">
                <div class="form-sec">
                  <div class="row">

                    <div class="col-md-12 col-sm-12 col-xs-12 form-list">
                      <h3>User Name</h3>
                      <div class="form-group">
                        <input
                          type="text"
                          class="form-control"
                          placeholder="Profile Name"
                          name="username"
                          value="{{ old('username', data_get($profileData, 'username', '')) }}"
                          autocomplete="username"
                        >
                        @error('username')
                          <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                      </div>
                    </div>

                    <div class="col-md-12 col-sm-12 col-xs-12 form-list">
                      <h3>Profile Image</h3>
                      <div class="form-group">
                        <input id="uploadBtn" type="file" name="profile_pic" accept="image/*">

                        {{-- Preview (hidden until a file is chosen) --}}
                        <img
                          id="showImage"
                          style="height:300px;width:556px;display:none;"
                          src="#"
                          alt="Selected profile image preview"
                        >

                        <input type="hidden" name="old_image" value="{{ data_get($profileData, 'profile_pic', '') }}">
                      </div>
                    </div>

                    <div class="col-md-12 col-sm-12 col-xs-12 form-list">
                      <h3>Seller - Bio information <span class="reqq">*</span></h3>
                      <small class="text-danger">(Maximum 160 characters allowed.)</small>
                      <div class="form-group">
                        <textarea
                          name="seller_bio_information"
                          id="description"
                          placeholder="Seller bio information"
                          maxlength="160"
                        >{{ old('seller_bio_information', data_get($profileData, 'description', '')) }}</textarea>

                        <span id="charter-left" class="text-danger" style="display:none;">
                          You have&nbsp;<span id="my-textarea-length-left"></span>&nbsp;characters left.
                        </span>

                        @error('seller_bio_information')
                          <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                      </div>
                    </div>

                  </div>

                  <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12 form-list">
                      <h3>Contact Information</h3>

                      <div class="form-group">
                        <label>First name</label>
                        <input
                          type="text"
                          class="form-control"
                          placeholder="First Name"
                          name="first_name"
                          value="{{ old('first_name', data_get($profileData, 'first_name', '')) }}"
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
                          class="form-control"
                          placeholder="Lastname"
                          name="last_name"
                          value="{{ old('last_name', data_get($profileData, 'last_name', '')) }}"
                          autocomplete="family-name"
                        >
                        @error('last_name')
                          <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                      </div>
                    </div>

                    <div class="col-md-6 col-sm-6 col-xs-12 form-list">
                      <div class="form-group">
                        <label>Email <span class="reqq">*</span></label>
                        <input
                          type="email"
                          class="form-control"
                          placeholder="email"
                          name="email"
                          readonly
                          value="{{ old('email', data_get($profileData, 'email', '')) }}"
                          autocomplete="email"
                        >
                        @error('email')
                          <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                      </div>
                    </div>

                    <div class="col-md-6 col-sm-6 col-xs-12 form-list">
                      <div class="form-group">
                        <label>Phone <span class="reqq">*</span></label>
                        <input
                          id="mobile-num"
                          type="tel"
                          class="form-control"
                          placeholder="Phone"
                          name="phone"
                          value="{{ old('phone', data_get($profileData, 'phone', '')) }}"
                          inputmode="numeric"
                          autocomplete="tel"
                        >
                        @error('phone')
                          <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                      </div>
                    </div>

                    <div class="col-md-4 col-sm-4 col-xs-12 form-list">
                      <div class="form-group">
                        <label>City <span class="reqq">*</span></label>
                        <input
                          type="text"
                          class="form-control"
                          placeholder="City"
                          name="city"
                          value="{{ old('city', data_get($profileData, 'city', '')) }}"
                          autocomplete="address-level2"
                        >
                        @error('city')
                          <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                      </div>
                    </div>

                    <div class="col-md-4 col-sm-4 col-xs-12 form-list">
                      <div class="form-group">
                        <label>State <span class="reqq">*</span></label>
                        <input
                          type="text"
                          class="form-control"
                          placeholder="State"
                          name="state"
                          value="{{ old('state', data_get($profileData, 'state', '')) }}"
                          autocomplete="address-level1"
                        >
                        @error('state')
                          <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                      </div>
                    </div>

                    <div class="col-md-4 col-sm-4 col-xs-12 form-list">
                      <div class="form-group">
                        <label>Zip Code <span class="reqq">*</span></label>
                        <input
                          type="text"
                          class="form-control"
                          placeholder="Zip Code"
                          name="zip_code"
                          value="{{ old('zip_code', data_get($profileData, 'zip_code', '')) }}"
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
                        <label>Address <span class="reqq">*</span></label>
                        <textarea
                          name="address"
                          id="address"
                          placeholder="Address"
                          autocomplete="street-address"
                        >{{ old('address', data_get($profileData, 'address', '')) }}</textarea>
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
              <a href="{{ route('seller.index') }}">Cancel</a>
            </div>

          </form>
        </div>
      </div>

    </div>
  </div>
</section>

@include('frontend.talent.login')
@endsection

@push('head')
<style>
  /* NOTE: move into app-v2.css when convenient */
  .reqq{ color:red; }
</style>
@endpush

@push('scripts')
<script>
/**
 * 2026 stabilization:
 * - Removes jQuery usage to avoid runtime failures when $ isn't loaded.
 * - Prevents XSS by not injecting HTML from user input.
 * - Uses maxlength attribute + live counter (160).
 * - Safe image preview for chosen file.
 * - Inbox count request uses fetch; toastr optional fallback.
 *
 * NOTE: Layout must include:
 * @routes
 * @vite(['resources/css/app-v2.css','resources/js/app-v2.js'])
 * @stack('head')
 * @stack('scripts')
 */

(function () {
  // Bio character counter (160)
  const textarea = document.getElementById('description');
  const counterWrap = document.getElementById('charter-left');
  const leftEl = document.getElementById('my-textarea-length-left');
  const MAX = 160;

  function updateCounter() {
    if (!textarea || !counterWrap || !leftEl) return;
    const len = textarea.value.length;
    const left = Math.max(0, MAX - len);
    counterWrap.style.display = 'inline';
    leftEl.textContent = String(left);
    if (len > MAX) textarea.value = textarea.value.substring(0, MAX);
  }

  if (textarea) {
    textarea.setAttribute('maxlength', String(MAX));
    textarea.addEventListener('input', updateCounter);
    updateCounter();
  }

  // Image preview
  const upload = document.getElementById('uploadBtn');
  const preview = document.getElementById('showImage');

  if (upload && preview) {
    upload.addEventListener('change', () => {
      const file = upload.files && upload.files[0];
      if (!file) {
        preview.style.display = 'none';
        preview.src = '#';
        return;
      }
      if (!file.type || !file.type.startsWith('image/')) {
        preview.style.display = 'none';
        preview.src = '#';
        return;
      }
      const url = URL.createObjectURL(file);
      preview.src = url;
      preview.style.display = 'block';
      // cleanup
      preview.onload = () => URL.revokeObjectURL(url);
    });
  }

  // Inbox count (optional; if element not present, it no-ops)
  const msgCountEl = document.querySelector('.msg-count');
  if (msgCountEl) {
    fetch(@json(url('buyer-seller/inbox-message')), { headers: { 'Accept': 'application/json' }})
      .then(r => r.ok ? r.json() : Promise.reject(r))
      .then(data => { if (typeof data?.count !== 'undefined') msgCountEl.textContent = String(data.count); })
      .catch(() => {
        if (window.toastr && typeof window.toastr.error === 'function') window.toastr.error('Bad Request.');
      });
  }
})();
</script>
@endpush
