{{-- resources/views/privacy-policy.blade.php (or your existing view path) --}}
@extends('layouts.app-v2')

@section('title', 'Privacy Policy')

@section('meta')
    <meta name="description" content="Learn how FutureStarr collects, uses, and protects your data.">
    <meta name="robots" content="index,follow">
    <link rel="canonical" href="{{ url()->current() }}">
@endsection

@section('content')
    <main class="container py-5">
        <div class="row">
            <div class="col-lg-9 mx-auto">
                <header class="mb-4">
                    <h1 class="mb-2">Privacy Policy</h1>
                    <p class="text-muted mb-0">
                        This page outlines how FutureStarr collects, uses, and protects your data.
                    </p>
                </header>

                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <p class="mb-0">
                            Replace this placeholder with your full policy content. If you have a legal version already,
                            paste it here and keep headings structured (<code>h2</code>/<code>h3</code>) for SEO.
                        </p>
                    </div>
                </div>

                <footer class="mt-4 small text-muted">
                    <span>Last updated:</span> <time datetime="{{ now()->toDateString() }}">{{ now()->format('F j, Y') }}</time>
                </footer>
            </div>
        </div>
    </main>
@endsection

@push('styles')
    {{-- Ensure app-v2 CSS is loaded in layouts.app-v2 via Vite --}}
@endpush

@push('scripts')
    {{-- If any page-specific JS is needed, add it to app-v2 bundle or push here --}}
@endpush
