{{-- resources/views/frontend/home/home-page-css.blade.php (REPLACEMENT) --}}
{{-- 2026: Blade file becomes a compatibility stub. No inline CSS. No @vite here. --}}
{{-- CSS is now in resources/css/app-v2.css (or split into resources/css/app-v2/legacy/*.css). --}}

@once
    {{-- Optional: allow page-specific additions without reintroducing inline CSS --}}
    @push('meta_tags')
        {{-- Keep empty unless you truly need page-only meta. --}}
    @endpush

    {{-- Optional: add a body hook class for targeting in app-v2.css --}}
    @push('body_attrs')
        data-page="home"
    @endpush
@endonce
