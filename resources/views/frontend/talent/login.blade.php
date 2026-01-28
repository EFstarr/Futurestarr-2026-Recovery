{{-- resources/views/frontend/talent/login.blade.php (or a shared auth modal partial)
     2026 cleanup: Bootstrap 5 data-bs-*, fix Form::open nesting, fix password field,
     asset() paths, accessibility, and remove inline background url. --}}

<div id="loginModal"
     class="modal fade modal-m"
     tabindex="-1"
     aria-labelledby="loginModalLabel"
     aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header mob-cls py-2">
        <h5 class="modal-title visually-hidden" id="loginModalLabel">Login</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <div class="row g-0">

          {{-- LEFT: form --}}
          <div class="col-12 col-md-5 login-back bg-white p-3">

            {{-- IMPORTANT: do not nest <form> tags --}}
            {!! Form::open(['route' => 'login', 'method' => 'POST', 'autocomplete' => 'on']) !!}
              @csrf

              <h3 class="mb-3" style="color:#ff503f;font-weight:600;">Login</h3>

              <div class="mb-2">
                <div class="input-group">
                  <span class="input-group-text"><i class="fa fa-user" aria-hidden="true"></i></span>
                  {!! Form::text('email', old('email'), [
                      'class' => 'form-control' . ($errors->has('email') ? ' is-invalid' : ''),
                      'required' => true,
                      'placeholder' => 'User name OR Email',
                      'autocomplete' => 'username',
                    ]) !!}
                </div>
                @error('email')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-2">
                <div class="input-group">
                  <span class="input-group-text"><i class="fa fa-lock" aria-hidden="true"></i></span>

                  {{-- FIX: password must be password field, not hidden --}}
                  {!! Form::password('password', [
                      'class' => 'form-control' . ($errors->has('password') ? ' is-invalid' : ''),
                      'required' => true,
                      'placeholder' => 'Password',
                      'autocomplete' => 'current-password',
                    ]) !!}
                </div>
                @error('password')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>

              <div class="row align-items-center mb-2">
                <div class="col-7">
                  <div class="form-check">
                    {!! Form::checkbox('remember', 1, old('remember'), ['class' => 'form-check-input', 'id' => 'rememberMe']) !!}
                    <label class="form-check-label" for="rememberMe" style="font-size:12px;">
                      Remember Password
                    </label>
                  </div>
                </div>

                <div class="col-5 text-end">
                  @if (Route::has('password.request'))
                    <a class="text-decoration-none" style="color:#ff503f;font-size:12px;"
                       href="{{ route('password.request') }}">
                      {{ __('Forgot Password?') }}
                    </a>
                  @endif
                </div>
              </div>

              <div class="d-grid mb-3">
                <button type="submit" class="btn btn-danger btn-sm login-button">LOG IN</button>
              </div>

              <p class="text-center mb-2" style="color:#151829;">Sign in with</p>
              <div class="text-center login-foooter-box">
                {{-- Keep as placeholders unless your OAuth routes exist --}}
                <a href="javascript:void(0)" class="mx-1" data-bs-toggle="tooltip" title="Facebook" aria-label="Facebook">
                  <i class="fa fa-facebook-f"></i>
                </a>
                <a href="javascript:void(0)" class="mx-1" data-bs-toggle="tooltip" title="Twitter" aria-label="Twitter">
                  <i class="fa fa-twitter"></i>
                </a>
                <a href="javascript:void(0)" class="mx-1" data-bs-toggle="tooltip" title="LinkedIn" aria-label="LinkedIn">
                  <i class="fa fa-linkedin"></i>
                </a>
              </div>

            {!! Form::close() !!}
          </div>

          {{-- RIGHT: hero --}}
          <div class="col-12 col-md-7 text-center login-back-img position-relative p-3"
               style="background-image:url('{{ asset('assets/images/news-2.jpg') }}');background-size:cover;background-position:left;">

            <button type="button"
                    class="btn-close position-absolute top-0 end-0 m-2 d-none d-md-block"
                    data-bs-dismiss="modal"
                    aria-label="Close"></button>

            <div class="py-5 my-4">
              <p class="mb-1" style="color:#fff;">Welcome to</p>
              <h3 class="mb-1" style="color:#fff;">FutureStarr</h3>
              <p class="mb-0" style="color:#fff;">The Official Talent Marketplace</p>
            </div>

          </div>

        </div>
      </div>

    </div>
  </div>
</div>
