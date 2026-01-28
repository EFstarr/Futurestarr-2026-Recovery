@extends('layouts.talent')

@section('title', 'Future Starr | Delete Account')

@section('content')
  {{-- Banner --}}
  <section class="wow fadeIn cover-background buyer-banner-sec socail-buzz background-position-top top-space"
           style="background-image:url({{ asset('assets/images/buyer/buyer-banner.png') }});">
    <div class="bg-extra-dark-gray"></div>
    <div class="container">
      <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12 display-table page-title-large">
          <div class="display-table-cell vertical-align-middle banner-heading text-center padding-30px-tb">
            <h2 class="text-white">Delete Account</h2>
            <span class="display-block text-white opacity6 alt-font"></span>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- Content --}}
  <section class="buyer-con-section">
    <div class="container">
      <div class="row">
        <div class="col-md-3 col-sm-4 col-xs-12">
          <div class="buyer-acont"></div>
        </div>

        <div class="col-md-7 col-sm-7 col-xs-12">
          <div class="buyer-form">
            <h4>Delete Account</h4>

            <form method="POST" action="{{ route('delete-account') }}" novalidate>
              @csrf

              <div class="row">
                <div class="col-md-12">
                  <div class="form-sec">
                    <div class="row">
                      <div class="col-md-12 col-sm-12 col-xs-12 form-list">
                        <h3>Please let us know the reason you’re deleting your account:</h3>

                        <div class="form-group">
                          <label for="delete_account" class="sr-only">Reason for deleting account</label>

                          <textarea
                            id="delete_account"
                            name="delete_account"
                            class="form-control @error('delete_account') is-invalid @enderror"
                            rows="5"
                            required
                            maxlength="1000"
                            placeholder="Optional details (what didn’t work, what we could improve, etc.)"
                          >{{ old('delete_account') }}</textarea>

                          @error('delete_account')
                            <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                            </span>
                          @enderror

                          <small class="help-block" style="display:block; margin-top:6px; color:#777;">
                            Required. Max 1000 characters.
                          </small>
                        </div>

                        {{-- Optional safety confirmation (client-side only; server should still verify) --}}
                        <div class="checkbox" style="margin-top:10px;">
                          <label>
                            <input type="checkbox" id="confirm_delete" required>
                            I understand this action may be permanent.
                          </label>
                        </div>

                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="sec-btn">
                <button type="submit" id="delete_btn" class="btn btn-danger">Delete Account</button>
              </div>
            </form>

          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- Minimal hardening: prevent accidental double-submit --}}
  @push('scripts')
    <script>
      (function () {
        const form = document.querySelector('form[action="{{ route('delete-account') }}"]');
        if (!form) return;

        form.addEventListener('submit', function (e) {
          const confirmBox = document.getElementById('confirm_delete');
          const btn = document.getElementById('delete_btn');

          // HTML required handles this, but keep a safe guard for older browsers
          if (confirmBox && !confirmBox.checked) {
            e.preventDefault();
            return false;
          }

          if (btn) {
            btn.disabled = true;
            btn.textContent = 'Deleting...';
          }
        });
      })();
    </script>
  @endpush
@endsection
