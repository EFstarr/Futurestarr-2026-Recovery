{{-- resources/views/partials/vite.blade.php --}}
@php
    $devServer = 'http://localhost:5173';
    $hotFile = public_path('hot');
@endphp

@if (file_exists($hotFile))
    {{-- ✅ Development mode: Use Vite's hot module replacement --}}
    <script type="module" src="{{ $devServer }}/@vite/client"></script>
    <script type="module" src="{{ $devServer }}/resources/js/app-v2.js"></script>
@else
    {{-- ✅ Production mode: Load assets from Vite manifest --}}
    @php
        $manifestPath = public_path('build/manifest.json');
        $manifest = [];

        try {
            if (file_exists($manifestPath)) {
                $content = file_get_contents($manifestPath);
                $manifest = json_decode($content, true, 512, JSON_THROW_ON_ERROR);
            }
        } catch (\JsonException $e) {
            logger()->error('Vite manifest JSON error: ' . $e->getMessage());
        }

        $entry = $manifest['resources/js/app-v2.js'] ?? null;
        $js  = $entry['file'] ?? null;
        $css = $entry['css'][0] ?? null;
    @endphp

    @if ($css)
        <link rel="stylesheet" href="{{ asset('build/' . $css) }}">
    @else
        <script>console.warn("⚠️ No CSS found for app-v2.js in Vite manifest.")</script>
    @endif

    @if ($js)
        <script type="module" src="{{ asset('build/' . $js) }}"></script>
    @else
        <script>console.error("❌ JS not found for app-v2.js in Vite manifest.")</script>
    @endif
@endif
