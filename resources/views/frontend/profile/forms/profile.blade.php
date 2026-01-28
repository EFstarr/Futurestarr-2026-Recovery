{{-- 2026 Modernized Buyer Profile: Edit Account (AI-ready, conversion-safe, scale-friendly) --}}
<div class="fs-shell col-sm-8 col-md-8 buyer-products buyer-profile">
  <section class="fs-panel" aria-labelledby="editAccountTitle">
    {{-- Header: modern hierarchy + AI image slots + commerce context --}}
    <header class="fs-panel__header">
      <div class="fs-panel__titleWrap">
        <div class="fs-badge">Profile</div>
        <h2 id="editAccountTitle" class="fs-title">Edit Account</h2>
        <p class="fs-subtitle">
          Keep your buyer profile current for fast checkout, digital product access, and livestream purchases.
        </p>

        {{-- Optional: status / trust hint for mass signups --}}
        <div class="fs-microRow" aria-hidden="true">
          <span class="fs-dot"></span>
          <span class="fs-microText">Secure • Mobile-first • Creator economy ready</span>
        </div>
      </div>

      {{-- AI-image-ready: avatar + banner/thumb --}}
      <div class="fs-panel__media" aria-hidden="true">
        <div class="fs-mediaStack">
          <img
            src="{{ $aiAvatarUrl ?? ($user->profile_pic_url ?? $user->avatar_url ?? asset('assets/images/avatar-placeholder.png')) }}"
            alt=""
            loading="lazy"
            decoding="async"
            class="fs-avatar"
            onerror="this.style.display='none'"
          />
          <img
            src="{{ $aiBannerUrl ?? asset('assets/images/profile-banner-placeholder.jpg') }}"
            alt=""
            loading="lazy"
            decoding="async"
            class="fs-bannerThumb"
            onerror="this.style.display='none'"
          />
        </div>
      </div>
    </header>

    <div class="fs-panel__body">
      {{-- Modern: multi-column grid, component-ready field blocks --}}
      {!! Form::model($user, [
        'route' => ['profile.update', $user->id],
        'method' => 'PATCH',
        'files' => true,
        'class' => 'fs-form',
        'id' => 'buyerProfileForm'
      ]) !!}
        @csrf

        {{-- =========================
           SECTION: Public Profile
        ========================== --}}
        <div class="fs-section">
          <div class="fs-section__head">
            <h3 class="fs-section__title">Public profile</h3>
            <p class="fs-section__desc">
              This is what creators and sellers see. Keep it clean for trust and conversion.
            </p>
          </div>

          <div class="fs-grid">
            {{-- Display Name --}}
            <div class="fs-field fs-col-12">
              <label for="display_name" class="fs-label required">Profile name</label>
              {!! Form::text(
                'display_name',
                old('display_name', $user->display_name),
                [
                  'id' => 'display_name',
                  'class' => 'fs-input' . ($errors->has('display_name') ? ' is-invalid' : ''),
                  'placeholder' => 'Your public profile name',
                  'maxlength' => 60,
                  'autocomplete' => 'nickname',
                  'aria-describedby' => 'displayNameHelp displayNameError'
                ]
              ) !!}
              <div id="displayNameHelp" class="fs-help">
                Use a real name or brand name. This supports trust during checkout and live events.
              </div>
              @if($errors->has('display_name'))
                <div id="displayNameError" class="fs-error" role="alert">{{ $errors->first('display_name') }}</div>
              @endif
            </div>

            {{-- Profile Image Upload (AI-ready) --}}
            <div class="fs-field fs-col-12">
              <label class="fs-label">Profile image</label>

              <div class="fs-upload" data-upload>
                <div class="fs-upload__preview" aria-hidden="true">
                  <img
                    src="{{ $user->profile_pic_url ?? $user->avatar_url ?? asset('assets/images/avatar-placeholder.png') }}"
                    alt=""
                    class="fs-upload__img"
                    loading="lazy"
                    decoding="async"
                    id="profilePreview"
                    onerror="this.style.display='none'"
                  />
                </div>

                <div class="fs-upload__meta">
                  <div class="fs-upload__title">Upload a photo (or AI headshot)</div>
                  <div class="fs-upload__hint">
                    PNG/JPG/WebP • Recommended 512×512 • Cropped automatically on the frontend later.
                  </div>

                  <div class="fs-upload__controls">
                    <label class="fs-btn fs-btn--ghost fs-btn--sm">
                      Choose file
                      <input type="file" id="profilePicInput" name="profile_pic" class="fs-upload__input" accept="image/*">
                    </label>

                    {{-- Optional: if you have AI generator routes, wire these up later --}}
                    <button type="button" class="fs-btn fs-btn--ai fs-btn--sm" data-ai-avatar>
                      Generate AI image
                    </button>

                    <span class="fs-upload__filename" id="profileFileName">No file selected</span>
                  </div>

                  @if($errors->has('profile_pic'))
                    <div class="fs-error" role="alert">{{ $errors->first('profile_pic') }}</div>
                  @endif
                </div>
              </div>
            </div>

            {{-- Bio --}}
            <div class="fs-field fs-col-12">
              <label for="description" class="fs-label required">Buyer bio</label>
              {!! Form::textarea(
                'description',
                old('description', $user->description),
                [
                  'id' => 'description',
                  'class' => 'fs-textarea' . ($errors->has('description') ? ' is-invalid' : ''),
                  'placeholder' => 'Short bio: what you buy, who you support, what you’re looking for…',
                  'rows' => 4,
                  'maxlength' => 500,
                  'aria-describedby' => 'bioHelp bioError'
                ]
              ) !!}
              <div class="fs-helpRow">
                <div id="bioHelp" class="fs-help">Max 500 characters. Keep it short for mobile readability.</div>
                <div class="fs-counter"><span id="bioCount">0</span>/500</div>
              </div>
              @if($errors->has('description'))
                <div id="bioError" class="fs-error" role="alert">{{ $errors->first('description') }}</div>
              @endif
            </div>
          </div>
        </div>

        {{-- =========================
           SECTION: Contact Info
        ========================== --}}
        <div class="fs-section">
          <div class="fs-section__head">
            <h3 class="fs-section__title">Contact information</h3>
            <p class="fs-section__desc">
              Used for receipts, shipping (if applicable), and support verification.
            </p>
          </div>

          <div class="fs-grid">
            <div class="fs-field fs-col-6">
              <label for="first_name" class="fs-label required">First name</label>
              {!! Form::text('first_name', old('first_name', $user->first_name), [
                'id'=>'first_name',
                'class' => 'fs-input' . ($errors->has('first_name') ? ' is-invalid' : ''),
                'placeholder'=>'First name',
                'autocomplete'=>'given-name'
              ]) !!}
              @if($errors->has('first_name'))
                <div class="fs-error" role="alert">{{ $errors->first('first_name') }}</div>
              @endif
            </div>

            <div class="fs-field fs-col-6">
              <label for="last_name" class="fs-label required">Last name</label>
              {!! Form::text('last_name', old('last_name', $user->last_name), [
                'id'=>'last_name',
                'class' => 'fs-input' . ($errors->has('last_name') ? ' is-invalid' : ''),
                'placeholder'=>'Last name',
                'autocomplete'=>'family-name'
              ]) !!}
              @if($errors->has('last_name'))
                <div class="fs-error" role="alert">{{ $errors->first('last_name') }}</div>
              @endif
            </div>

            <div class="fs-field fs-col-6">
              <label for="email" class="fs-label required">Email</label>
              {!! Form::email('email', old('email', $user->email), [
                'id'=>'email',
                'class' => 'fs-input' . ($errors->has('email') ? ' is-invalid' : ''),
                'placeholder'=>'name@email.com',
                'autocomplete'=>'email',
                'inputmode'=>'email'
              ]) !!}
              @if($errors->has('email'))
                <div class="fs-error" role="alert">{{ $errors->first('email') }}</div>
              @endif
            </div>

            <div class="fs-field fs-col-6">
              <label for="phone" class="fs-label required">Phone</label>
              {!! Form::text('phone', old('phone', $user->phone), [
                'id'=>'phone',
                'class' => 'fs-input' . ($errors->has('phone') ? ' is-invalid' : ''),
                'placeholder'=>'+1 234 567 8900',
                'autocomplete'=>'tel',
                'inputmode'=>'tel'
              ]) !!}
              @if($errors->has('phone'))
                <div class="fs-error" role="alert">{{ $errors->first('phone') }}</div>
              @endif
            </div>

            <div class="fs-field fs-col-4">
              <label for="city" class="fs-label required">City</label>
              {!! Form::text('city', old('city', $user->city), [
                'id'=>'city',
                'class' => 'fs-input' . ($errors->has('city') ? ' is-invalid' : ''),
                'placeholder'=>'City',
                'autocomplete'=>'address-level2'
              ]) !!}
              @if($errors->has('city'))
                <div class="fs-error" role="alert">{{ $errors->first('city') }}</div>
              @endif
            </div>

            <div class="fs-field fs-col-4">
              <label for="state" class="fs-label required">State</label>
              {!! Form::text('state', old('state', $user->state), [
                'id'=>'state',
                'class' => 'fs-input' . ($errors->has('state') ? ' is-invalid' : ''),
                'placeholder'=>'State',
                'autocomplete'=>'address-level1'
              ]) !!}
              @if($errors->has('state'))
                <div class="fs-error" role="alert">{{ $errors->first('state') }}</div>
              @endif
            </div>

            <div class="fs-field fs-col-4">
              <label for="zip_code" class="fs-label required">Zip code</label>
              {!! Form::text('zip_code', old('zip_code', $user->zip_code), [
                'id'=>'zip_code',
                'class' => 'fs-input' . ($errors->has('zip_code') ? ' is-invalid' : ''),
                'placeholder'=>'Zip code',
                'autocomplete'=>'postal-code',
                'inputmode'=>'numeric'
              ]) !!}
              @if($errors->has('zip_code'))
                <div class="fs-error" role="alert">{{ $errors->first('zip_code') }}</div>
              @endif
            </div>

            <div class="fs-field fs-col-12">
              <label for="address" class="fs-label required">Address</label>
              {!! Form::textarea('address', old('address', $user->address), [
                'id'=>'address',
                'class' => 'fs-textarea' . ($errors->has('address') ? ' is-invalid' : ''),
                'placeholder'=>'Street address, apartment/suite, etc.',
                'rows'=>3,
                'autocomplete'=>'street-address'
              ]) !!}
              @if($errors->has('address'))
                <div class="fs-error" role="alert">{{ $errors->first('address') }}</div>
              @endif
            </div>
          </div>
        </div>

        {{-- =========================
           ACTIONS
        ========================== --}}
        <div class="fs-actionsBar">
          <button type="submit" class="fs-btn fs-btn--primary">
            Save changes
          </button>

          <a href="{{ url()->previous() }}" class="fs-btn fs-btn--ghost">
            Cancel
          </a>

          {{-- Optional: conversion-safe helper link --}}
          <a href="{{ route('buyer.orders') ?? '#' }}" class="fs-btn fs-btn--link">
            View recent orders
          </a>
        </div>

        {{-- Optional: livestream/digital product reassurance --}}
        <div class="fs-footnote">
          Updating your profile improves trust during checkout and live commerce events.
        </div>

      {!! Form::close() !!}
    </div>
  </section>
</div>

{{-- No jQuery. Lightweight enhancements only. --}}
<script>
(() => {
  const bio = document.getElementById('description');
  const bioCount = document.getElementById('bioCount');
  if (bio && bioCount) {
    const update = () => bioCount.textContent = String((bio.value || '').length);
    bio.addEventListener('input', update);
    update();
  }

  // Upload filename + preview
  const input = document.getElementById('profilePicInput');
  const fileName = document.getElementById('profileFileName');
  const preview = document.getElementById('profilePreview');

  if (input) {
    input.addEventListener('change', () => {
      const file = input.files && input.files[0];
      if (fileName) fileName.textContent = file ? file.name : 'No file selected';

      if (file && preview) {
        const url = URL.createObjectURL(file);
        preview.src = url;
        preview.style.display = '';
        preview.onload = () => URL.revokeObjectURL(url);
      }
    });
  }

  // AI avatar hook (wire to your modal/endpoint later)
  document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-ai-avatar]');
    if (!btn) return;
    // Replace with your own modal/router event
    alert('AI image generation hook: connect to your AI avatar flow.');
  });
})();
</script>

@push('styles')
<style>
/* =========================
   2026 Tokens (move global)
========================= */
:root{
  --fs-surface: rgba(12,16,28,.78);
  --fs-border: rgba(255,255,255,.10);
  --fs-text: rgba(255,255,255,.92);
  --fs-muted: rgba(255,255,255,.68);
  --fs-dim: rgba(255,255,255,.52);
  --fs-accent: #ff2d55;
  --fs-accent2: rgba(255,45,85,.16);
  --fs-danger: #ff4d4f;
  --fs-radius: 18px;
  --fs-shadow: 0 18px 50px rgba(0,0,0,.22);
  --fs-font: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial;
}

.fs-shell{ width:100%; }
.fs-panel{
  border-radius: var(--fs-radius);
  border: 1px solid var(--fs-border);
  background: linear-gradient(180deg, rgba(12,16,28,.92), rgba(10,14,26,.82));
  box-shadow: var(--fs-shadow);
  overflow: hidden;
  font-family: var(--fs-font);
  color: var(--fs-text);
}

.fs-panel__header{
  padding: 18px 18px 0;
  display:flex;
  align-items:flex-start;
  justify-content:space-between;
  gap: 14px;
}

.fs-panel__titleWrap{ min-width:0; }
.fs-badge{
  display:inline-flex;
  font-size: 12px;
  letter-spacing: .10em;
  text-transform: uppercase;
  color: var(--fs-muted);
  border: 1px solid rgba(255,255,255,.10);
  background: rgba(255,255,255,.04);
  padding: 6px 10px;
  border-radius: 999px;
}

.fs-title{ margin: 10px 0 6px; font-size: 18px; }
.fs-subtitle{ margin: 0; color: var(--fs-muted); font-size: 13px; max-width: 70ch; }

.fs-microRow{ margin-top: 10px; display:flex; align-items:center; gap: 10px; }
.fs-dot{
  width: 8px; height: 8px; border-radius: 999px;
  background: rgba(0,255,153,.9);
  box-shadow: 0 0 0 6px rgba(0,255,153,.12);
}
.fs-microText{ font-size: 12px; color: var(--fs-dim); }

.fs-panel__media{ display:flex; align-items:center; }
.fs-mediaStack{ display:flex; gap: 10px; align-items:center; }
.fs-avatar{
  width: 44px; height: 44px; border-radius: 14px;
  border: 1px solid rgba(255,255,255,.10);
  background: rgba(255,255,255,.06);
}
.fs-bannerThumb{
  width: 84px; height: 44px; border-radius: 14px;
  border: 1px solid rgba(255,255,255,.10);
  background: rgba(255,255,255,.04);
  object-fit: cover;
  opacity: .9;
}

.fs-panel__body{ padding: 14px 18px 18px; }

.fs-form{ display:grid; gap: 16px; }

.fs-section{
  border: 1px solid rgba(255,255,255,.08);
  background: rgba(255,255,255,.03);
  border-radius: 16px;
  padding: 14px;
}

.fs-section__head{ margin-bottom: 10px; }
.fs-section__title{ margin: 0 0 6px; font-size: 15px; }
.fs-section__desc{ margin: 0; color: var(--fs-muted); font-size: 13px; }

.fs-grid{
  display:grid;
  grid-template-columns: repeat(12, 1fr);
  gap: 12px;
}

.fs-col-12{ grid-column: span 12; }
.fs-col-6{ grid-column: span 6; }
.fs-col-4{ grid-column: span 4; }

.fs-field{ display:grid; gap: 8px; }
.fs-label{ font-size: 13px; color: var(--fs-muted); }
.required::after{ content:" *"; color: rgba(255,255,255,.5); }

.fs-input, .fs-textarea{
  width: 100%;
  padding: 12px;
  border-radius: 14px;
  border: 1px solid rgba(255,255,255,.12);
  background: rgba(255,255,255,.04);
  color: var(--fs-text);
  outline: none;
}

.fs-textarea{ resize: vertical; min-height: 90px; }

.fs-input:focus, .fs-textarea:focus{
  border-color: rgba(255,45,85,.55);
  box-shadow: 0 0 0 4px var(--fs-accent2);
}

.fs-helpRow{ display:flex; align-items:center; justify-content:space-between; gap: 10px; }
.fs-help{ font-size: 12px; color: var(--fs-dim); }
.fs-counter{ font-size: 12px; color: var(--fs-dim); }

.fs-error{
  font-size: 12px;
  color: var(--fs-danger);
}

.fs-upload{
  display:flex;
  gap: 12px;
  align-items:flex-start;
  padding: 12px;
  border-radius: 14px;
  border: 1px dashed rgba(255,255,255,.14);
  background: rgba(0,0,0,.12);
}

.fs-upload__preview{
  width: 56px; height: 56px;
  border-radius: 16px;
  border: 1px solid rgba(255,255,255,.10);
  background: rgba(255,255,255,.06);
  display:grid;
  place-items:center;
  overflow:hidden;
  flex: 0 0 auto;
}

.fs-upload__img{ width:100%; height:100%; object-fit: cover; }

.fs-upload__meta{ min-width:0; width:100%; }
.fs-upload__title{ font-weight: 700; font-size: 13px; }
.fs-upload__hint{ margin-top: 4px; font-size: 12px; color: var(--fs-dim); }

.fs-upload__controls{
  margin-top: 10px;
  display:flex;
  gap: 10px;
  flex-wrap: wrap;
  align-items:center;
}

.fs-upload__input{ display:none; }

.fs-upload__filename{
  font-size: 12px;
  color: var(--fs-muted);
}

.fs-actionsBar{
  display:flex;
  gap: 10px;
  flex-wrap: wrap;
  align-items:center;
  justify-content:flex-start;
  padding: 6px 2px 0;
}

.fs-btn{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  padding: 10px 12px;
  border-radius: 14px;
  text-decoration:none;
  font-weight: 800;
  border: 1px solid rgba(255,255,255,.10);
  background: rgba(255,255,255,.04);
  color: var(--fs-text);
  cursor: pointer;
}

.fs-btn--primary{
  background: linear-gradient(180deg, rgba(255,45,85,1), rgba(255,45,85,.84));
  border-color: rgba(255,45,85,.25);
  box-shadow: 0 12px 26px rgba(255,45,85,.18);
  color:#fff;
}

.fs-btn--ghost{ background: rgba(255,255,255,.04); }
.fs-btn--link{
  background: transparent;
  border-color: transparent;
  color: var(--fs-muted);
  padding-left: 6px;
  padding-right: 6px;
}
.fs-btn--link:hover{ color: var(--fs-text); }

.fs-btn--sm{ padding: 8px 10px; border-radius: 12px; font-weight: 800; font-size: 12px; }
.fs-btn--ai{
  background: rgba(255,255,255,.06);
  border-color: rgba(255,255,255,.12);
}

.fs-footnote{
  margin-top: 8px;
  padding-top: 14px;
  border-top: 1px solid rgba(255,255,255,.08);
  color: var(--fs-dim);
  font-size: 12px;
}

/* Responsive grid */
@media (max-width: 900px){
  .fs-col-6{ grid-column: span 12; }
  .fs-col-4{ grid-column: span 12; }
  .fs-mediaStack{ display:none; } /* keep header clean on small widths */
}

@media (max-width: 520px){
  .fs-panel__header, .fs-panel__body{ padding-left: 14px; padding-right: 14px; }
  .fs-section{ padding: 12px; }
}
</style>
@endpush
