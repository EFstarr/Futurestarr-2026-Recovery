{{-- resources/views/.../payment-success.blade.php --}}
@extends('layouts.talent')

@section('content')
    <section class="container py-5">
        <div class="card shadow-sm border-0 mx-auto" style="max-width: 640px;">
            <div class="card-body p-4 p-md-5 text-center">
                <h1 class="h4 mb-2">Payment successful</h1>
                <p class="text-muted mb-4">
                    Your payment was processed successfully.
                </p>

                {{-- Optional: show a reference if your controller passes it --}}
                @isset($payment_reference)
                    <div class="small text-muted mb-4">
                        Reference: <span class="fw-semibold">{{ $payment_reference }}</span>
                    </div>
                @endisset

                <div class="d-flex gap-2 justify-content-center flex-wrap">
                    <a href="{{ url('/') }}" class="btn btn-primary">Go to homepage</a>
                    <a href="{{ route('buyer.dashboard') ?? url('/buyer/dashboard') }}" class="btn btn-outline-secondary">
                        Go to dashboard
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
