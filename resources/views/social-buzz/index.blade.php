{{-- resources/views/frontend/social-buzz/index.blade.php (example path) --}}
@extends('layouts.app-v2')

@section('title', 'Social Buzz')

@section('content')
<main class="container py-4 py-md-5" data-module="social-buzz-index">
  <div class="row justify-content-center">
    <div class="col-12 col-lg-10">

      {{-- Header --}}
      <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-4">
        <div>
          <h1 class="mb-1">Social Buzz</h1>
          <p class="text-muted mb-0">Trends, fan comments, talent awards, and highlights.</p>
        </div>

        {{-- Quick nav (guarded to avoid 500s if a route name is missing) --}}
        <div class="d-flex flex-wrap gap-2">
          @if(Route::has('social-buzz.index'))
            <a class="btn btn-outline-primary" href="{{ route('social-buzz.index') }}">All Posts</a>
          @endif

          @if(Route::has('talent.index'))
            <a class="btn btn-outline-secondary" href="{{ route('talent.index') }}">Talent Mall</a>
          @endif

          @auth
            @if(auth()->user()->role_id === '3' && Route::has('blog.post'))
              <a class="btn btn-primary" href="{{ route('blog.post') }}">Create Post</a>
            @endif
          @endauth
        </div>
      </div>

      {{-- Flash messages via app-v2 module (no inline scripts) --}}
      @if (session()->has('success') || session()->has('error') || session()->has('warning') || session()->has('info'))
        @php
          $flashType = session()->has('success') ? 'success' :
                       (session()->has('error') ? 'error' :
                       (session()->has('warning') ? 'warning' : 'info'));

          $flashMsg  = session()->get($flashType);
        @endphp

        <div
          class="alert alert-{{ $flashType === 'error' ? 'danger' : $flashType }} mb-4"
          role="alert"
          data-module="flash-toastr"
          data-flash-type="{{ $flashType }}"
          data-flash-message="{{ $flashMsg }}"
        >
          {{ $flashMsg }}
        </div>
      @endif

      {{-- Content shell (safe placeholder; wire to real feed later) --}}
      <section class="card">
        <div class="card-body">
          <h2 class="h5 mb-2">What’s happening</h2>
          <p class="text-muted mb-0">
            This page is now Vite/Ziggy-ready (app-v2). Plug in your Social Buzz feed component or Blade loop here.
          </p>

          {{-- Example future hook for enhanced UI (optional) --}}
          <div class="mt-3" data-buzz-feed></div>
        </div>
      </section>

    </div>
  </div>
</main>
@endsection
