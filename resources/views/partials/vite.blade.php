{{-- resources/views/partials/vite.blade.php --}}
@php
    $devServer = 'http://localhost:5173';
    $hotFile   = public_path('hot');
@endphp

@if (file_exists($hotFile))
    {{-- Development mode (Vite HMR) --}}
    <script type="module" src="{{ $devServer }}/@vite/client"></script>
    <script type="module" src="{{ $devServer }}/resources/js/app-v2.js"></script>
@else
    {{-- Production mode --}}
    @php
        $manifestPath = public_path('build/manifest.json');  // ✅ corrected path
        $manifest = [];

        if (file_exists($manifestPath)) {
            $content = file_get_contents($manifestPath);
            $decoded = json_decode($content, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $manifest = $decoded;
            }
        }

        $js  = $manifest['resources/js/app-v2.js']['file'] ?? null;
        $css = $manifest['resources/js/app-v2.js']['css'][0] ?? null;
    @endphp

    @if ($css)
        <link rel="stylesheet" href="{{ asset('build/' . $css) }}">
    @endif

    @if ($js)
        <script type="module" src="{{ asset('build/' . $js) }}"></script>
    @else
        {{-- Optional: error fallback for missing JS --}}
        <script>console.warn("⚠️ app-v2.js not found in Vite manifest")</script>
    @endif
@endif
