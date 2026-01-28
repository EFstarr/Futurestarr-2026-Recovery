{{-- resources/views/frontend/seller/dashboard.blade.php (example path) --}}
@extends('layouts.app-v2')

@section('title', 'Seller Dashboard')

@section('content')
<main class="container py-4 py-md-5" data-module="seller-dashboard">
  <div class="row justify-content-center">
    <div class="col-12 col-lg-10">

      {{-- Header --}}
      <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-4">
        <div>
          <h1 class="mb-1">Seller Dashboard</h1>
          <p class="text-muted mb-0">
            Manage products, promotions, payouts, and your public profile.
          </p>
        </div>

        {{-- Quick actions (safe even if routes change; guards prevent 500s) --}}
        <div class="d-flex flex-wrap gap-2">
          @if (Route::has('seller.my-product'))
            <a class="btn btn-primary" href="{{ route('seller.my-product') }}">My Products</a>
          @endif

          @if (Route::has('seller.promote-product'))
            <a class="btn btn-outline-primary" href="{{ route('seller.promote-product') }}">Promotions</a>
          @endif

          @if (Route::has('seller.public.profile') && auth()->check())
            <a class="btn btn-outline-secondary" href="{{ route('seller.public.profile', auth()->user()->public_profile) }}">
              Public Profile
            </a>
          @endif
        </div>
      </div>

      {{-- Flash messages via app-v2 module (no inline script) --}}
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

      {{-- KPIs (optional; can be wired later) --}}
      <section class="row g-3 mb-4">
        <div class="col-12 col-md-4">
          <div class="card h-100">
            <div class="card-body">
              <div class="text-muted small">Active Products</div>
              <div class="fs-3 fw-bold" data-kpi="active-products">—</div>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-4">
          <div class="card h-100">
            <div class="card-body">
              <div class="text-muted small">Promotions Running</div>
              <div class="fs-3 fw-bold" data-kpi="promotions-running">—</div>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-4">
          <div class="card h-100">
            <div class="card-body">
              <div class="text-muted small">Orders (30 days)</div>
              <div class="fs-3 fw-bold" data-kpi="orders-30d">—</div>
            </div>
          </div>
        </div>
      </section>

      {{-- Next steps --}}
      <section class="card">
        <div class="card-body">
          <h2 class="h5 mb-3">Next steps</h2>
          <ol class="mb-0">
            <li class="mb-2">
              @if (Route::has('seller.my-product'))
                <a href="{{ route('seller.my-product') }}">Add / update products</a>
              @else
                Add / update products
              @endif
            </li>
            <li class="mb-2">
              @if (Route::has('seller.promote-product'))
                <a href="{{ route('seller.promote-product') }}">Run a promotion</a>
              @else
                Run a promotion
              @endif
            </li>
            <li>
              @if (Route::has('seller.edit'))
                <a href="{{ route('seller.edit') }}">Confirm payout + profile settings</a>
              @else
                Confirm payout + profile settings
              @endif
            </li>
          </ol>
        </div>
      </section>

    </div>
  </div>
</main>
@endsection
