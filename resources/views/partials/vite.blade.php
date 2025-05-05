{{-- resources/views/partials/vite.blade.php --}}
@php
    $devServer = 'http://localhost:5173';
    $hotFile = public_path('hot');
@endphp

@if (file_exists($hotFile))
    <script type="module" src="{{ $devServer }}/@vite/client"></script>
    <script type="module" src="{{ $devServer }}/resources/js/app.js"></script>
@endif