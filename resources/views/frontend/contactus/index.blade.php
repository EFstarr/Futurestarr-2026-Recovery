@extends('layouts.talent')

@section('title', 'Future Starr | Contact')

@section('content')
@php $site_config = site_config(); @endphp

{{-- ========= 2026 CONTACT (MODERN / CONVERSION-FIRST) =========
  Goals:
  - Modern hero w/ “AI image” feel (gradient + optional generated assets)
  - Clear CTAs: Create Account / Explore Talent Mall / Contact Support
  - Trust blocks + social proof placeholders
  - Cleaner form UX (inline errors + JS hardening + anti-spam honey + optional reCAPTCHA hook)
  - SEO-friendly headings + structured sections
  Note: Keep existing classes (wow, cover-background) to avoid breaking theme.
============================================================== --}}

<style>
  :root{
    --fs-bg:#070725;
    --fs-card:#0d0f2a;
    --fs-accent:#ff503f;
    --fs-accent-2:#8a5cff;
    --fs-text:#ffffff;
    --fs-muted:rgba(255,255,255,.72);
    --fs-border:rgba(255,255,255,.12);
    --fs-shadow:0 20px 60px rgba(0,0,0,.35);
    --fs-radius:18px;
  }

  /* HERO */
  .fs-contact-hero{
    position:relative;
    overflow:hidden;
    padding: 110px 0 70px;
    background:
      radial-gradient(1100px 500px at 20% 20%, rgba(138,92,255,.35), transparent 60%),
      radial-gradient(900px 450px at 80% 10%, rgba(255,80,63,.25), transparent 55%),
      linear-gradient(180deg, rgba(7,7,37,.92), rgba(7,7,37,.98));
  }
  .fs-contact-hero::before{
    content:"";
    position:absolute; inset:0;
    background-image:url('{{ asset('assets/images/homepage-5-slider-img-2.jpg') }}');
    background-size:cover;
    background-position:center;
    filter: blur(6px);
    opacity:.18; /* “AI image” vibe without needing new assets */
    transform: scale(1.08);
  }
  .fs-contact-hero .container{ position:relative; z-index:2; }
  .fs-hero-badge{
    display:inline-flex;
    align-items:center;
    gap:10px;
    padding: 8px 14px;
    border:1px solid var(--fs-border);
    border-radius: 999px;
    color: var(--fs-muted);
    background: rgba(255,255,255,.06);
    backdrop-filter: blur(8px);
    font-size: 12px;
    letter-spacing: .4px;
    text-transform: uppercase;
  }
  .fs-hero-title{
    color: var(--fs-text);
    margin: 14px 0 10px;
    font-weight: 800;
    letter-spacing: -.5px;
    line-height: 1.1;
  }
  .fs-hero-sub{
    color: var(--fs-muted);
    max-width: 860px;
    margin: 0 auto 22px;
    font-size: 16px;
    line-height: 1.6;
  }
  .fs-hero-cta{
    display:flex;
    gap:12px;
    justify-content:center;
    flex-wrap:wrap;
    margin-top: 18px;
  }
  .fs-btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:10px;
    padding: 12px 18px;
    border-radius: 999px;
    border: 1px solid transparent;
    font-weight: 700;
    letter-spacing: .2px;
    text-transform: uppercase;
    font-size: 12px;
    min-width: 190px;
    transition: transform .18s ease, box-shadow .18s ease, background .18s ease, border-color .18s ease;
  }
  .fs-btn:hover{ transform: translateY(-1px); box-shadow: var(--fs-shadow); }
  .fs-btn-primary{
    background: linear-gradient(90deg, var(--fs-accent), #ff7a6d);
    color: #fff;
  }
  .fs-btn-ghost{
    background: rgba(255,255,255,.06);
    border-color: var(--fs-border);
    color: #fff;
  }
  .fs-btn-ghost:hover{ background: rgba(255,255,255,.10); }

  /* SECTION WRAPS */
  .fs-section{
    padding: 40px 0;
    background: #fff;
  }
  .fs-section-dark{
    padding: 40px 0;
    background: var(--fs-bg);
    color: #fff;
  }

  /* CARDS */
  .fs-card{
    background: rgba(255,255,255,.04);
    border: 1px solid var(--fs-border);
    border-radius: var(--fs-radius);
    box-shadow: 0 10px 30px rgba(0,0,0,.22);
    padding: 18px;
  }
  .fs-card-light{
    background: #fff;
    border: 1px solid #eee;
    border-radius: var(--fs-radius);
    box-shadow: 0 10px 30px rgba(0,0,0,.08);
    padding: 22px;
  }

  .fs-kpi{
    display:flex;
    align-items:flex-start;
    gap:12px;
    padding: 16px;
    border-radius: 14px;
    border: 1px solid var(--fs-border);
    background: rgba(255,255,255,.04);
  }
  .fs-kpi .icon{
    width: 40px; height: 40px;
    border-radius: 12px;
    display:flex; align-items:center; justify-content:center;
    background: rgba(255,80,63,.16);
    color:#fff;
    flex: 0 0 auto;
  }
  .fs-kpi h6{
    margin:0;
    color:#fff;
    font-weight:800;
    letter-spacing:.2px;
  }
  .fs-kpi p{
    margin:4px 0 0;
    color: var(--fs-muted);
    font-size: 13px;
    line-height: 1.45;
  }

  /* FORM */
  .fs-form-title{
    font-weight: 900;
    letter-spacing: -.2px;
    margin: 0 0 6px;
    color:#101010;
  }
  .fs-form-sub{
    margin: 0 0 18px;
    color:#666;
    line-height:1.55;
  }
  .fs-field{
    margin-bottom: 14px;
  }
  .fs-input, .fs-textarea{
    width: 100%;
    border: 1px solid #e7e7e7;
    border-radius: 14px;
    padding: 12px 14px;
    outline: none;
    transition: border-color .15s ease, box-shadow .15s ease;
    background: #fff;
  }
  .fs-textarea{ min-height: 150px; resize: vertical; }
  .fs-input:focus, .fs-textarea:focus{
    border-color: rgba(255,80,63,.6);
    box-shadow: 0 0 0 4px rgba(255,80,63,.12);
  }
  .fs-help{
    font-size: 12px;
    color:#7a7a7a;
    margin-top:6px;
  }
  .fs-error{
    display:none;
    margin-top:6px;
    font-size: 12px;
    color: #d83a2e;
    font-weight: 700;
  }
  .fs-error.show{ display:block; }
  .fs-submit{
    width:100%;
    border:none;
    border-radius: 999px;
    padding: 12px 16px;
    font-weight: 900;
    text-transform: uppercase;
    letter-spacing: .3px;
    background: linear-gradient(90deg, var(--fs-accent), #ff7a6d);
    color:#fff;
    transition: transform .18s ease, box-shadow .18s ease;
  }
  .fs-submit:hover{ transform: translateY(-1px); box-shadow: var(--fs-shadow); }
  .fs-submit[disabled]{ opacity:.7; cursor:not-allowed; transform:none; box-shadow:none; }

  /* “AI VISUAL” BLOCK (image placeholders you can swap later) */
  .fs-ai-visual{
    position:relative;
    border-radius: var(--fs-radius);
    overflow:hidden;
    min-height: 380px;
    border: 1px solid var(--fs-border);
    background:
      radial-gradient(800px 280px at 20% 20%, rgba(255,80,63,.25), transparent 60%),
      radial-gradient(700px 260px at 80% 30%, rgba(138,92,255,.28), transparent 55%),
      linear-gradient(180deg, rgba(255,255,255,.06), rgba(255,255,255,.02));
  }
  .fs-ai-visual::after{
    content:"";
    position:absolute; inset:0;
    background-image:url('{{ asset('assets/images/contact-img2.jpg') }}');
    background-size:cover;
    background-position:center;
    opacity:.22;
    filter: saturate(1.1) contrast(1.05);
    transform: scale(1.03);
  }
  .fs-ai-visual .overlay{
    position:absolute; inset:0;
    background: linear-gradient(0deg, rgba(7,7,37,.75), rgba(7,7,37,.15));
    z-index:2;
  }
  .fs-ai-visual .content{
    position:relative; z-index:3;
    padding: 22px;
    color:#fff;
  }
  .fs-ai-visual .content h5{
    margin:0 0 8px;
    font-weight: 900;
    letter-spacing: -.2px;
  }
  .fs-ai-visual .content p{
    margin:0;
    color: rgba(255,255,255,.78);
    line-height:1.55;
    font-size: 13px;
  }

  /* Social icons minor spacing */
  .fs-social ul{ padding-left:0; list-style:none; margin:0; display:flex; gap:12px; justify-content:center; flex-wrap:wrap; }
  .fs-social a{
    display:inline-flex; align-items:center; justify-content:center;
    width:44px; height:44px;
    border-radius: 14px;
    border:1px solid rgba(0,0,0,.08);
    background:#fff;
    box-shadow: 0 8px 20px rgba(0,0,0,.08);
  }
</style>

{{-- HERO --}}
<section class="fs-contact-hero wow fadeIn">
  <div class="container">
    <div class="row">
      <div class="col-md-12 text-center">
        <span class="fs-hero-badge">
          <i class="fa fa-bolt" aria-hidden="true"></i>
          Creator marketplace • Digital products • Talent services
        </span>

        <h1 class="fs-hero-title alt-font">
          Contact Future Starr
        </h1>

        <p class="fs-hero-sub">
          Questions about selling your digital products, promoting your talent, or buying content safely?
          Send a message and we’ll route it to the right team. If you’re new here, create an account and start earning.
        </p>

        <div class="fs-hero-cta">
          <a class="fs-btn fs-btn-primary" href="{{ url('/register') }}" data-turbolinks="false">
            <i class="fa fa-user-plus" aria-hidden="true"></i> Create Free Account
          </a>
          <a class="fs-btn fs-btn-ghost" href="{{ url('/talent-mall') }}" data-turbolinks="false">
            <i class="fa fa-shopping-bag" aria-hidden="true"></i> Explore Talent Mall
          </a>
          <a class="fs-btn fs-btn-ghost" href="#start-your-project">
            <i class="fa fa-envelope" aria-hidden="true"></i> Send Message
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- INFO STRIP (conversion + trust) --}}
<section class="fs-section-dark">
  <div class="container">
    <div class="row" style="gap:14px;">
      <div class="col-md-4">
        <div class="fs-kpi">
          <div class="icon"><i class="fa fa-shield" aria-hidden="true"></i></div>
          <div>
            <h6>Secure transactions</h6>
            <p>Checkout and content delivery workflows designed for safe buying and selling.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="fs-kpi">
          <div class="icon"><i class="fa fa-rocket" aria-hidden="true"></i></div>
          <div>
            <h6>Faster onboarding</h6>
            <p>Clear next steps for creators to publish, price, and start selling quickly.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="fs-kpi">
          <div class="icon"><i class="fa fa-comments" aria-hidden="true"></i></div>
          <div>
            <h6>Human support</h6>
            <p>Send a message here or use Live Chat from the home page during business hours.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- CONTACT + FORM --}}
<section class="fs-section" id="start-your-project">
  <div class="container">
    <div class="row" style="display:flex; align-items:stretch;">
      {{-- Left “AI visual” + contact cards --}}
      <div class="col-md-6" style="margin-bottom:18px;">
        <div class="fs-ai-visual">
          <div class="overlay"></div>
          <div class="content">
            <h5>Build your audience. Sell your work.</h5>
            <p>
              Future Starr helps creators monetize digital products and services. Use this form to ask anything:
              onboarding, payouts, product uploads, buyer issues, or partnerships.
            </p>
          </div>
        </div>

        <div style="height:14px;"></div>

        <div class="fs-card" style="display:grid; gap:12px;">
          <div class="fs-kpi" style="margin:0;">
            <div class="icon"><i class="fa fa-map-marker" aria-hidden="true"></i></div>
            <div>
              <h6>Address</h6>
              <p>{!! strip_tags($site_config->address) !!}</p>
            </div>
          </div>

          <div class="fs-kpi" style="margin:0;">
            <div class="icon"><i class="fa fa-phone" aria-hidden="true"></i></div>
            <div>
              <h6>Phone</h6>
              <p>
                <a style="color:#fff; text-decoration:underline;"
                   href="tel:{{ $site_config->contact_number }}">{{ $site_config->contact_number }}</a>
              </p>
            </div>
          </div>

          <div class="fs-kpi" style="margin:0;">
            <div class="icon"><i class="fa fa-clock-o" aria-hidden="true"></i></div>
            <div>
              <h6>Working hours</h6>
              <p>{{ $site_config->work_hours_weekdays }}<br>{{ $site_config->work_hours_weekends }}</p>
            </div>
          </div>
        </div>
      </div>

      {{-- Right: form --}}
      <div class="col-md-6">
        <div class="fs-card-light">
          <h3 class="fs-form-title alt-font">Send a message</h3>
          <p class="fs-form-sub">
            We typically respond as soon as possible during business hours. Provide the best email/phone so we can reach you.
          </p>

          <form id="project-contact-form"
                method="POST"
                action="{{ route('contact-us.store') }}"
                novalidate>
            @csrf

            {{-- Honeypot (anti-bot). Keep hidden. If filled, server should ignore/deny. --}}
            <input type="text" name="website" value="" autocomplete="off" tabindex="-1"
                   style="position:absolute; left:-9999px; top:-9999px; height:1px; width:1px; opacity:0;">

            <div class="row">
              <div class="col-md-6 fs-field">
                <label for="name" class="sr-only">Name</label>
                <input
                  type="text"
                  name="name"
                  id="name"
                  class="fs-input @error('name') is-invalid @enderror"
                  placeholder="Name *"
                  value="{{ old('name') }}"
                  required
                  maxlength="80"
                  autocomplete="name"
                >
                @error('name')
                  <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
                <span class="fs-error" id="err_name">Name is required.</span>
              </div>

              <div class="col-md-6 fs-field">
                <label for="phone" class="sr-only">Phone</label>
                <input
                  type="tel"
                  name="phone"
                  id="phone"
                  class="fs-input @error('phone') is-invalid @enderror"
                  placeholder="Phone *"
                  value="{{ old('phone') }}"
                  required
                  inputmode="numeric"
                  autocomplete="tel"
                  maxlength="15"
                >
                @error('phone')
                  <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
                <span class="fs-error" id="err_phone">Phone is required (digits only).</span>
                <div class="fs-help">Digits only (we’ll format it later if needed).</div>
              </div>

              <div class="col-md-12 fs-field">
                <label for="email" class="sr-only">Email</label>
                <input
                  type="email"
                  name="email"
                  id="email"
                  class="fs-input @error('email') is-invalid @enderror"
                  placeholder="Email *"
                  value="{{ old('email') }}"
                  required
                  maxlength="120"
                  autocomplete="email"
                >
                @error('email')
                  <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
                <span class="fs-error" id="err_email">Enter a valid email.</span>
              </div>

              <div class="col-md-12 fs-field">
                <label for="message" class="sr-only">Message</label>
                <textarea
                  name="message"
                  id="message"
                  class="fs-textarea @error('message') is-invalid @enderror"
                  placeholder="Describe your question / issue / project *"
                  required
                  maxlength="4000"
                >{{ old('message') }}</textarea>
                @error('message')
                  <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
                <span class="fs-error" id="err_message">Message is required.</span>
                <div class="fs-help">Tip: include your username (if any), order id, or the page where the issue happened.</div>
              </div>

              {{-- Keep your existing captcha fields for compatibility --}}
              <div class="col-md-12">
                <div class="row" style="margin-top:8px;">
                  <div class="col-sm-offset-2 col-sm-8 col-xs-12">
                    <input type="hidden" name="mng-cap" class="captcha-recall-assign" value="iWaIHO">
                    <div class="form-group cap-box" style="margin-bottom:10px;">
                      <p class="cap-text-string" style="margin:0 0 8px; font-weight:800; color:#444;"></p>
                      <input class="form-control captcha-recall fs-input"
                             placeholder="Write Captcha"
                             name="cap"
                             type="text"
                             autocomplete="off"
                             required>
                    </div>
                    <span id="error" class="fs-error" style="display:block;"></span>
                  </div>
                </div>
              </div>

              <div class="col-md-12" style="margin-top:6px;">
                <button id="project-contact-us-button" type="submit" class="fs-submit">
                  Send Message
                </button>
              </div>

              <div class="col-md-12" style="margin-top:10px;">
                <small style="display:block; color:#777; text-align:center;">
                  By submitting, you agree we may contact you about your request. Do not share passwords or sensitive payment details.
                </small>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

    {{-- Map (keep, but modern wrap) --}}
    <div class="row" style="margin-top:26px;">
      <div class="col-md-12">
        <div class="fs-card-light" style="padding:0; overflow:hidden;">
          <iframe
            title="Future Starr location"
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3312.5531132979972!2d-84.38015228530566!3d33.87540613447669!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x88f50f16871a7025%3A0xa40666ac7a7007bf!2s285%20W%20Wieuca%20Rd%20NE%2C%20Atlanta%2C%20GA%2030342%2C%20USA!5e0!3m2!1sen!2sin!4v1623160637798!5m2!1sen!2sin"
            height="380"
            width="100%"
            style="border:0;"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            allowfullscreen
          ></iframe>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- Social --}}
<section class="fs-section" style="background:#f7f7f9;">
  <div class="container">
    <div class="row">
      <div class="col-md-12 text-center">
        <h5 class="alt-font" style="font-weight:900; margin:0 0 10px;">Follow Future Starr</h5>
        <p style="color:#666; margin:0 0 18px;">Product drops, creator spotlights, and platform updates.</p>

        <div class="fs-social">
          <ul>
            <li><a class="facebook" href="https://www.facebook.com/FutureStarrcom/" target="_blank" rel="noopener"><i class="fa fa-facebook"></i></a></li>
            <li><a class="twitter" href="https://twitter.com/futurestarrcom?lang=en/" target="_blank" rel="noopener"><i class="fa fa-twitter"></i></a></li>
            <li><a class="instagram" href="https://www.instagram.com/futurestarrmediallc" target="_blank" rel="noopener"><i class="fa fa-instagram"></i></a></li>
            <li><a class="linkedin" href="https://www.linkedin.com/in/futurestarr/" target="_blank" rel="noopener"><i class="fa fa-linkedin"></i></a></li>
          </ul>
        </div>

        <div style="margin-top:18px;">
          <a class="fs-btn fs-btn-primary" href="{{ url('/register') }}" data-turbolinks="false">
            Create Free Account
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<a class="scroll-top-arrow" href="javascript:void(0);" style="display:inline;"><i class="ti-arrow-up"></i></a>
@endsection

@section('javascript')
<script>
  (function () {
    const form = document.getElementById('project-contact-form');
    if (!form) return;

    const btn = document.getElementById('project-contact-us-button');
    const nameEl = document.getElementById('name');
    const phoneEl = document.getElementById('phone');
    const emailEl = document.getElementById('email');
    const msgEl = document.getElementById('message');

    const err = {
      name: document.getElementById('err_name'),
      phone: document.getElementById('err_phone'),
      email: document.getElementById('err_email'),
      message: document.getElementById('err_message'),
    };

    // Digits-only phone (keeps your original behavior but smoother)
    phoneEl && phoneEl.addEventListener('input', function () {
      const cleaned = this.value.replace(/\D/g, '');
      if (this.value !== cleaned) {
        this.value = cleaned;
        if (window.toastr) toastr.error('', 'Only digit values are allowed in phone field.');
      }
    });

    function show(el, on) {
      if (!el) return;
      el.classList.toggle('show', !!on);
    }

    function isEmail(v) {
      return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(String(v || '').trim());
    }

    function validate() {
      const nameOk = !!(nameEl && nameEl.value.trim().length >= 2);
      const phoneOk = !!(phoneEl && phoneEl.value.trim().length >= 7);
      const emailOk = !!(emailEl && isEmail(emailEl.value));
      const msgOk = !!(msgEl && msgEl.value.trim().length >= 10);

      show(err.name, !nameOk);
      show(err.phone, !phoneOk);
      show(err.email, !emailOk);
      show(err.message, !msgOk);

      return nameOk && phoneOk && emailOk && msgOk;
    }

    form.addEventListener('submit', function (e) {
      // Honeypot check (client-side). Server should also enforce.
      const hp = form.querySelector('input[name="website"]');
      if (hp && hp.value) {
        e.preventDefault();
        return false;
      }

      if (!validate()) {
        e.preventDefault();
        if (window.toastr) toastr.error('', 'Please fix the highlighted fields.');
        return false;
      }

      // Prevent double submits
      if (btn) {
        btn.disabled = true;
        btn.textContent = 'Sending...';
      }
    });

    // Live validation (light)
    [nameEl, phoneEl, emailEl, msgEl].forEach(el => {
      if (!el) return;
      el.addEventListener('blur', validate);
    });
  })();
</script>
@stop
