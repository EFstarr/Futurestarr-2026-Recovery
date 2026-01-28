@extends('layouts.talent')

@section('title', 'Commercial Ad Dashboard | FutureStarr')

@section('content')
@vite([
  'resources/css/pages/seller-commercial-dashboard.css',
  'resources/js/pages/seller-commercial-dashboard.js'
])

<div class="fs-seller-shell">
  <header class="fs-seller-topbar">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-12 top-cls top-cls-l"></div>
      </div>
    </div>
  </header>

  <section class="buyer-con-section fs-seller-content">
    <div class="container">
      <div class="row">
        @include('frontend.sidebar.seller')

        <div class="col-md-8 col-sm-8 col-xs-12">
          <div class="fs-card fs-card--pad commercial-sec">
            <div class="fs-card__header">
              <div>
                <h1 class="fs-title">Commercial Ad Dashboard</h1>
                <p class="fs-subtitle">Manage ad inventory, plan usage, and performance.</p>
              </div>

              <div class="fs-actions">
                <a
                  href="{{ route('seller.index') }}"
                  class="fs-btn fs-btn--ghost"
                  title="Go Back"
                >
                  <i class="ti-arrow-left" aria-hidden="true"></i>
                  <span>Back</span>
                </a>

                <a
                  class="fs-btn fs-btn--primary"
                  href="{{ route('seller.addCommercilaAds') }}"
                >
                  Create Ads
                </a>
              </div>
            </div>

            {{-- ===== Stats visuals (optional placeholders) ===== --}}
            <div class="fs-grid fs-grid--2">
              <div class="fs-panel">
                <h2 class="fs-panel__title">Commercial Ad Stats</h2>

                {{-- Keep your existing images, but wrap in responsive container --}}
                <div class="fs-stat-images">
                  <img
                    src="{{ asset('assets/images/seller/com-graph.png') }}"
                    alt="Commercial ad stats graph"
                    loading="lazy"
                    decoding="async"
                  >
                  <img
                    src="{{ asset('assets/images/seller/com-graph-2.png') }}"
                    alt="Commercial ad stats graph 2"
                    loading="lazy"
                    decoding="async"
                  >
                </div>
              </div>

              <div class="fs-panel">
                <h2 class="fs-panel__title">Active Plan</h2>

                @php
                  // Normalize active plan access to avoid 500s.
                  // Your view used $activePlan as both array and object.
                  $plan = $activePlan ?? null;

                  // Support both array + object styles safely.
                  $planId     = is_array($plan) ? ($plan['plan_id'] ?? null) : ($plan->plan_id ?? null);
                  $startDate  = is_array($plan) ? ($plan['start_date'] ?? null) : ($plan->start_date ?? null);
                  $endDate    = is_array($plan) ? ($plan['end_date'] ?? null) : ($plan->end_date ?? null);
                  $updatedAt  = is_array($plan) ? ($plan['updated_at'] ?? null) : ($plan->updated_at ?? null);
                  $totalAds   = is_array($plan) ? ($plan['total_ads'] ?? null) : ($plan->total_ads ?? null);

                  $hasPlan = !empty($planId) && !empty($startDate) && !empty($endDate);
                @endphp

                @if($hasPlan)
                  <div class="table-responsive">
                    <table class="table table-striped fs-table">
                      <thead>
                        <tr>
                          <th>Plan</th>
                          <th>Start Date</th>
                          <th>End Date</th>
                          <th>Last Upgraded</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td class="text-info">{{ planName($planId) }}</td>
                          <td class="text-success">{{ \Carbon\Carbon::parse($startDate)->format('j F, Y') }}</td>
                          <td class="text-danger">{{ \Carbon\Carbon::parse($endDate)->format('j F, Y') }}</td>
                          <td class="text-warning">
                            {{ $updatedAt ? \Carbon\Carbon::parse($updatedAt)->format('j F, Y') : '—' }}
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>

                  <div class="fs-inline-metrics">
                    <div class="fs-metric">
                      <div class="fs-metric__label">Total Performance</div>
                      <div class="fs-metric__value">{{ $totalAds ?? '—' }}</div>
                    </div>

                    <div class="fs-metric fs-metric--link">
                      <div class="fs-metric__label">Need more impressions?</div>
                      <a class="fs-link" href="{{ route('seller.commercialAds') }}">Buy More Ads</a>
                    </div>
                  </div>
                @else
                  <div class="alert alert-warning" role="alert">
                    <strong>No active plan.</strong> Purchase an ad plan to renew your services.
                  </div>

                  <a class="fs-btn fs-btn--secondary" href="{{ route('seller.commercialAds') }}">
                    Buy More Ads
                  </a>
                @endif
              </div>
            </div>

            {{-- ===== Purchased ads table ===== --}}
            <div class="fs-panel fs-panel--mt">
              <h2 class="fs-panel__title">Total Commercial Ads Purchased</h2>

              @php
                // Avoid repeated count() calls / null issues.
                $today = now();
              @endphp

              @if(!empty($sellerAds) && count($sellerAds) > 0)
                <div class="table-responsive">
                  <table class="table table-striped fs-table">
                    <thead>
                      <tr>
                        <th>Ad Name</th>
                        <th>Date Start</th>
                        <th>Views</th>
                        <th>Status</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach($sellerAds as $ads)
                        @php
                          // Safely read plan id (relationship may be null)
                          $planDetailId = data_get($ads, 'getPlanDetail.id');

                          // FIXED BUG: your original code checked id=='1' three times.
                          // Map plan id -> allowed views (adjust values to your real plans).
                          $planViewsMap = [
                            1 => 10,
                            2 => 25,
                            3 => 100,
                          ];
                          $planViews = $planViewsMap[(int)$planDetailId] ?? 10;

                          $endDate = data_get($ads, 'getSellerPlan.end_date');
                          $endAt = $endDate ? \Carbon\Carbon::parse($endDate) : null;

                          // Prefer eager-loaded count from controller:
                          // ->withCount('adViews') gives $ads->ad_views_count
                          $views = isset($ads->ad_views_count) ? (int)$ads->ad_views_count : (int) count($ads->adViews ?? []);

                          $status = 'active';
                          if ($views >= $planViews) $status = 'view_completed';
                          if ($endAt && $today->gt($endAt)) $status = 'expired';
                        @endphp

                        <tr>
                          <td>{{ $ads->description ?? '—' }}</td>

                          <td>
                            @if($status === 'expired')
                              <span class="text-danger">Expired</span>
                            @else
                              {{ $ads->created_at ? \Carbon\Carbon::parse($ads->created_at)->format('j F, Y') : '—' }}
                            @endif
                          </td>

                          <td>{{ $views }}</td>

                          <td>
                            @if($status === 'expired')
                              <span class="fs-badge fs-badge--danger">Expired</span>
                            @elseif($status === 'view_completed')
                              <span class="fs-badge fs-badge--warning">Completed</span>
                            @else
                              <span class="fs-badge fs-badge--success">Active</span>
                            @endif
                          </td>
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>
              @else
                <div class="alert alert-info" role="alert">No ads found.</div>
              @endif
            </div>

          </div>
        </div>

      </div>
    </div>
  </section>

  @include('frontend.talent.login')

  <a class="scroll-top-arrow" href="javascript:void(0);">
    <i class="ti-arrow-up"></i>
  </a>
</div>
@endsection
