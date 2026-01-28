{{-- resources/views/pages/terms.blade.php (or your existing path) --}}
@extends('layouts.app')

@section('title', 'Terms & Conditions')
@section('meta_description', 'Terms and conditions governing use of the FutureStarr platform.')

@section('content')
<div class="container py-5">
    <header class="mb-4">
        <h1 class="mb-2">Terms &amp; Conditions</h1>
        <p class="text-muted mb-0">
            Review the terms of service that govern your use of the FutureStarr platform.
        </p>
    </header>

    <div class="card shadow-sm">
        <div class="card-body">
            <p class="mb-0">
                This page is served through the shared layout, which should load the 2026 Vite bundle:
                <code>@vite(['resources/css/app-v2.css','resources/js/app-v2.js'])</code>.
                No page-level assets are needed here to avoid duplication and prevent build/runtime conflicts.
            </p>
        </div>
    </div>
</div>
@endsection

@push('head')
    {{-- Canonical/SEO hooks (safe even if your layout ignores stacks) --}}
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="Terms &amp; Conditions - {{ config('app.name', 'FutureStarr') }}">
    <meta property="og:description" content="Terms and conditions governing use of the FutureStarr platform.">
@endpush
