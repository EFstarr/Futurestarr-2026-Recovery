{{-- resources/views/layouts/blog/app.blade.php --}}
{{-- 2026-hardened Blog Layout: Vite(app-v2) + Ziggy-safe + module boot hooks (no 500s) --}}

@include('layouts.blog.header')

{{-- Optional: flash + legacy modules can read these safely (no inline JS required) --}}
@php
  $flashType = null;
  $flashMsg  = null;

  if (session()->has('success')) { $flashType = 'success'; $flashMsg = session('success'); }
  elseif (session()->has('error')) { $flashType = 'error'; $flashMsg = session('error'); }
  elseif (session()->has('warning')) { $flashType = 'warning'; $flashMsg = session('warning'); }
  elseif (session()->has('info')) { $flashType = 'info'; $flashMsg = session('info'); }

  $flashPayload = $flashType && $flashMsg
    ? json_encode(['type' => $flashType, 'msg' => $flashMsg], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
    : null;
@endphp

@if($flashPayload)
  <meta name="flash" content='{{ $flashPayload }}'>
  {{-- Enables the Vite module boot loader (app-v2.js) to show toastr via flash-toastr module --}}
  <div data-module="flash-toastr" style="display:none"></div>
@endif

<main id="blog-app" role="main">
  @yield('content')
</main>

@include('layouts.blog.footer')

{{-- ============================================================
  VITE (app-v2) — REQUIRED
  Ensure you updated vite.config.js to build "resources/js/app-v2.js"
============================================================= --}}
@vite(['resources/js/app-v2.js'])

{{-- Optional: page-level scripts still supported (keep for legacy pages) --}}
@stack('scripts')
@yield('script')
