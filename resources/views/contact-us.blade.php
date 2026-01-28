{{-- resources/views/contact/index.blade.php (example) --}}
{{-- 2026 compliant: NO @vite here (layout handles app-v2). SEO hooks via stacks. --}}

@extends('layouts.talent')

@push('meta_tags')
    <meta name="description" content="Contact FutureStarr. Send us a message and we’ll get back to you as soon as possible.">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="Contact Us — {{ config('app.name','FutureStarr') }}">
    <meta property="og:description" content="Contact FutureStarr. Send us a message and we’ll get back to you as soon as possible.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary">
@endpush

@push('schema_org')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'ContactPage',
            'name' => 'Contact Us',
            'url' => url()->current(),
            'isPartOf' => [
                '@type' => 'WebSite',
                'name' => config('app.name','FutureStarr'),
                'url' => url('/'),
            ],
        ], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush

@section('content')
    <div class="container my-5 py-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <header class="mb-4">
                    <h1 class="mb-2">Contact Us</h1>
                    <p class="mb-0 text-muted">
                        Send a message and our team will respond as soon as possible.
                    </p>
                </header>

                {{-- Flash success (works with your meta-based flash approach too) --}}
                @if(session('success'))
                    <div class="alert alert-success" role="alert">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Validation errors --}}
                @if($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <strong>Whoops!</strong> There were some problems with your input.
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form
                    action="{{ route('contact.store') }}"
                    method="POST"
                    class="card p-4 shadow-sm"
                    novalidate
                >
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Name</label>
                            <input
                                type="text"
                                class="form-control @error('name') is-invalid @enderror"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                autocomplete="name"
                                inputmode="text"
                            >
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input
                                type="email"
                                class="form-control @error('email') is-invalid @enderror"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="email"
                                inputmode="email"
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="subject" class="form-label">Subject</label>
                            <input
                                type="text"
                                class="form-control @error('subject') is-invalid @enderror"
                                id="subject"
                                name="subject"
                                value="{{ old('subject') }}"
                                required
                                autocomplete="off"
                            >
                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="message" class="form-label">Message</label>
                            <textarea
                                class="form-control @error('message') is-invalid @enderror"
                                id="message"
                                name="message"
                                rows="6"
                                required
                            >{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 d-flex align-items-center gap-3">
                            <button type="submit" class="btn btn-primary">
                                Send Message
                            </button>

                            <p class="mb-0 text-muted small">
                                By submitting, you confirm you are authorized to contact us.
                            </p>
                        </div>
                    </div>
                </form>

                {{-- Optional: anti-spam honeypot (only if backend supports it) --}}
                {{-- <input type="text" name="website" class="d-none" tabindex="-1" autocomplete="off"> --}}
            </div>
        </div>
    </div>
@endsection
