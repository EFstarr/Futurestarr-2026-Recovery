{{-- resources/views/partials/vite.blade.php --}}
{{-- 2026 hardened: Vite v5 + Laravel Vite plugin canonical usage (app-v2) --}}
{{-- Goal: eliminate manifest parsing + localhost assumptions + prevent 500s --}}
@vite(['resources/js/app-v2.js'])
