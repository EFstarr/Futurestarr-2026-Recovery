{{-- resources/views/partials/nav.blade.php (example)
   2026 re-optimized: Vite(app-v2) + Ziggy-safe + no inline CSS + route-safe + SEO/Perf tweaks
--}}

@php
  // 1) Safe Site Config (prevents 500 if table empty)
  $site_config = $site_config ?? (function_exists('site_config') ? site_config() : null);
  $phoneNumber = optional($site_config)->contact_number ?: '888-704-0504';

  // 2) Dashboard route (route-safe; avoids exceptions if route missing)
  $dashboardRoute = url('/');
  if (auth()->check()) {
      $role = (string) auth()->user()->role_id;
      $dashboardRoute = match ($role) {
          '1' => (function () { return \Illuminate\Support\Facades\Route::has('admin.dashboard') ? route('admin.dashboard') : url('/'); })(),
          '3' => (function () { return \Illuminate\Support\Facades\Route::has('buyer.dashboard') ? route('buyer.dashboard') : url('/'); })(),
          '4' => (function () { return \Illuminate\Support\Facades\Route::has('seller.index') ? route('seller.index') : url('/'); })(),
          default => url('/'),
      };
  }

  // 3) Profile link (route-safe)
  $profileLink = null;
  if (auth()->check()) {
      $role = (string) auth()->user()->role_id;
      if ($role === '4' && \Illuminate\Support\Facades\Route::has('seller.public.profile')) {
          $profileLink = route('seller.public.profile', auth()->user()->public_profile);
      } elseif ($role === '3' && \Illuminate\Support\Facades\Route::has('buyer.public.profile')) {
          $profileLink = route('buyer.public.profile', auth()->user()->public_profile);
      }
  }

  // 4) Active helpers
  $current = \Illuminate\Support\Facades\Route::currentRouteName();
@endphp

{{-- NOTE: Move these styles into resources/css/app-v2.css --}}
{{-- Keeping only minimal class hooks here to avoid inline CSS bloat. --}}

<nav class="navbar navbar-inverse fixed-top navhide nmbar navbar-bottom fs-nav" role="navigation" aria-label="Primary">
  <div class="container-fluid h-font nmbar">
    <div class="navbar-header">
      <button
        type="button"
        class="navbar-toggle"
        data-toggle="collapse"
        data-target="#myNavbar"
        aria-controls="myNavbar"
        aria-expanded="false"
        aria-label="Toggle navigation"
      >
        <span class="icon-bar" aria-hidden="true"></span>
        <span class="icon-bar" aria-hidden="true"></span>
        <span class="icon-bar" aria-hidden="true"></span>
      </button>

      <a
        class="navbar-brand {{ auth()->check() ? 'header-login-sec' : '' }}"
        href="{{ url('/') }}"
        title="FutureStarr"
        aria-label="FutureStarr Home"
      >
        <img
          loading="lazy"
          decoding="async"
          class="img-responsive sm-logo {{ auth()->check() ? 'fs-logo-auth' : 'fs-logo-guest' }}"
          alt="FutureStarr Logo"
          src="{{ asset('assets/images/futurelogo.png') }}"
          width="160"
          height="44"
        >
      </a>
    </div>

    <div class="collapse navbar-collapse" id="myNavbar">
      <ul class="nav navbar-nav navbar-right fs-nav-links">
        <li class="{{ $current === 'home' ? 'active' : '' }}">
          <a href="{{ url('/') }}">HOME</a>
        </li>

        @auth
          <li class="{{ request()->fullUrlIs($dashboardRoute) ? 'active' : '' }}">
            <a href="{{ $dashboardRoute }}">DASHBOARD</a>
          </li>
        @endauth

        <li class="{{ $current === 'search.index' ? 'active' : '' }}">
          <a href="{{ route('search.index') }}">STARR SEARCH</a>
        </li>

        <li class="{{ $current === 'talent.index' ? 'active' : '' }}">
          <a href="{{ route('talent.index') }}">TALENT MALL</a>
        </li>

        <li class="{{ $current === 'social-buzz.index' ? 'active' : '' }}">
          <a href="{{ route('social-buzz.index') }}">SOCIAL BUZZ</a>
        </li>

        <li class="{{ in_array($current, ['blog.index', 'blog.detailed'], true) ? 'active' : '' }}">
          <a href="{{ route('blog.index') }}">BLOG</a>
        </li>

        @auth
          @if((string)auth()->user()->role_id === '3' && \Illuminate\Support\Facades\Route::has('blog.post'))
            <li class="{{ $current === 'blog.post' ? 'active' : '' }}">
              <a href="{{ route('blog.post') }}">GUEST BLOG</a>
            </li>
          @endif
        @endauth

        @auth
          @if((string)auth()->user()->role_id !== '1')
            <li class="dropdown">
              <a
                href="javascript:void(0);"
                role="button"
                data-toggle="dropdown"
                aria-haspopup="true"
                aria-expanded="false"
              >
                MY ACCOUNT <span class="caret" aria-hidden="true"></span>
              </a>

              <ul class="dropdown-menu seller-menu">
                @if($profileLink)
                  <li><a href="{{ $profileLink }}">Manage Public Profile</a></li>
                @endif

                @if(\Illuminate\Support\Facades\Route::has('user.delete-account.view'))
                  <li><a href="{{ route('user.delete-account.view') }}">Delete Account</a></li>
                @endif

                @if((string)auth()->user()->role_id === '3')
                  @if(\Illuminate\Support\Facades\Route::has('buyer.edit')) <li><a href="{{ route('buyer.edit') }}">Account Info</a></li> @endif
                  @if(\Illuminate\Support\Facades\Route::has('buyer.billing.account')) <li><a href="{{ route('buyer.billing.account') }}">Billing Account</a></li> @endif
                  @if(\Illuminate\Support\Facades\Route::has('buyer.changePassword')) <li><a href="{{ route('buyer.changePassword') }}">Security</a></li> @endif
                  @if(\Illuminate\Support\Facades\Route::has('buyer.t-shirt')) <li><a href="{{ route('buyer.t-shirt') }}">T-Shirt</a></li> @endif
                  @if(\Illuminate\Support\Facades\Route::has('buyer.checkout.show')) <li><a href="{{ route('buyer.checkout.show') }}">T-Shirt Checkout</a></li> @endif
                @else
                  @if(\Illuminate\Support\Facades\Route::has('seller.edit')) <li><a href="{{ route('seller.edit') }}">Account Info</a></li> @endif
                  @if(\Illuminate\Support\Facades\Route::has('seller.changePassword')) <li><a href="{{ route('seller.changePassword') }}">Security</a></li> @endif
                @endif

                <li class="divider" role="separator"></li>

                <li>
                  <a
                    href="{{ route('logout') }}"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                  >
                    Logout
                  </a>
                  <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                  </form>
                </li>
              </ul>
            </li>
          @endif
        @endauth

        <li class="{{ $current === 'contact-us.index' ? 'active' : '' }}">
          <a href="{{ route('contact-us.index') }}" class="btn-customm" aria-label="Call {{ $phoneNumber }}">
            <span class="header-icon" aria-hidden="true"><i class="fas fa-phone"></i></span>
            <span>{{ $phoneNumber }}</span>
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

{{-- =================================================================== --}}
{{-- VITE(app-v2) --}}
{{-- Put this ONCE in the base layout (layouts.talent), not per-partial. --}}
{{-- =================================================================== --}}
{{-- @vite(['resources/js/app-v2.js']) --}}

{{-- =================================================================== --}}
{{-- OPTIONAL: tell app-v2 module loader to boot navbar enhancements (no-op if you don’t create it) --}}
{{-- =================================================================== --}}
<div data-module="nav"></div>
