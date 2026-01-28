{{-- ======================================================================
   2026 Vite/Inertia/Ziggy refactor for legacy inline scripts
   Goal: remove inline JS blocks, dedupe handlers, prevent 500s, support app-v2 modules
   ====================================================================== --}}

{{-- 1) Replace ALL legacy <script> blocks below with module markers + @vite --}}
{{-- 2) Ensure base layout includes: @vite(['resources/js/app-v2.js']) --}}
{{-- 3) Move all logic into resources/js/app-v2/modules/*.js --}}

{{-- Page module markers (booted by app-v2.js bootModules registry) --}}
<div data-module="flash-toastr"></div>
<div data-module="buyer-login-check"></div>

{{-- Optional: only include when needed by the page --}}
@if(View::hasSection('uses_lightbox') || View::hasSection('uses_lightslider'))
  <div data-module="media-ui"></div>
@endif

@if(View::hasSection('uses_auth_actions'))
  <div data-module="auth-actions"></div>
@endif

@if(View::hasSection('uses_bulk_select'))
  <div data-module="bulk-select"></div>
@endif

@if(View::hasSection('uses_global_search'))
  <div data-module="global-search"></div>
@endif

@if(View::hasSection('uses_profile_upload'))
  <div data-module="profile-upload"></div>
@endif

{{-- IMPORTANT: Ensure @vite points to app-v2 entry --}}
@vite(['resources/js/app-v2.js'])
