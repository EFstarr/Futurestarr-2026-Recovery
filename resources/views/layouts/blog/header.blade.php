{{-- resources/views/layouts/admin.blade.php (HEAD + SHELL re-optimized for Vite app-v2 + module boot) --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Future Starr Admin | @yield('title')</title>

  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="site-url" content="{{ url('/') }}">
  <meta name="robots" content="noindex,nofollow">

  {{-- Preconnects (perf) --}}
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  {{-- Google Font --}}
  <link href="https://fonts.googleapis.com/css?family=Overpass:300,400,600,700&display=swap" rel="stylesheet">

  {{-- Legacy Admin vendor CSS (kept; can be migrated to Vite later) --}}
  <link rel="stylesheet" href="{{ asset('assets/admin/plugins/fontawesome-free/css/all.min.css') }}">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <link rel="stylesheet" href="{{ asset('assets/admin/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/admin/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/admin/plugins/jqvmap/jqvmap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/admin/dist/css/adminlte.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/admin/plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/admin/plugins/daterangepicker/daterangepicker.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/admin/plugins/summernote/summernote-bs4.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/admin/plugins/jsgrid/jsgrid.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/admin/plugins/jsgrid/jsgrid-theme.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/admin/css/croppie.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/admin/css/custom.css') }}">

  {{-- Vite: app-v2 (required for Ziggy globals + module boot) --}}
  @vite(['resources/js/app-v2.js'])

  {{-- Minimal safe overrides (avoid inline CSS sprawl) --}}
  <style>
    .invalid-feedback { display:block !important; }
    .active { margin-top:0 !important; }
  </style>

  @yield('admin_page_head')
</head>

<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">

    {{-- Navbar --}}
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
      <ul class="navbar-nav ml-auto">
        <li class="nav-item">
          <div class="header-icon he-ic">
            @php
              $pp = Auth::user()->profile_pic ?? null;
              $ppExists = $pp && file_exists(public_path($pp));
            @endphp

            @if($ppExists)
              <span style="color:white;">{{ Auth::user()->username }}</span>&nbsp;&nbsp;
              <img
                class="fa-icon-font"
                src="{{ asset($pp) }}"
                alt="Profile"
                style="border-radius:50%;height:45px;object-fit:cover;"
                loading="lazy"
                decoding="async"
              >
            @else
              <img class="fa-icon-font" src="{{ asset('assets/images/home/starr_s.png') }}" alt="FutureStarr" loading="lazy" decoding="async">
            @endif
          </div>
        </li>
      </ul>
    </nav>

    {{-- Sidebar --}}
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
      <a href="#" class="brand-link logo">
        <img src="{{ asset('assets/admin/dist/img/futurelogo.png') }}" alt="Admin Logo" class="img-responsive center-block" loading="lazy" decoding="async">
      </a>

      <div class="sidebar">
        <nav class="mt-2">
          {{-- your admin menu --}}
        </nav>
      </div>
    </aside>

    {{-- IMPORTANT: triggers your app-v2 module loader for admin --}}
    <div data-module="admin-panel"></div>

    {{-- Content --}}
    @yield('content')

  </div>

  @yield('script')
</body>
</html>
