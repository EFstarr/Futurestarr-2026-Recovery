{{-- resources/views/layouts/partials/admin-footer.blade.php --}}
{{-- 2026 hardened: Vite(app-v2) + Ziggy-safe + AdminLTE-safe + no duplicate vendor loads --}}

<footer class="main-footer">
  <strong class="fs-footer__copyright">
    © {{ date('Y') }}, FutureStarr, All Rights Reserved
  </strong>
  <div class="float-right d-none d-sm-inline-block"></div>
</footer>

<aside class="control-sidebar control-sidebar-dark"></aside>
</div>{{-- ./wrapper --}}

{{-- ✅ Vite entry (app-v2) --}}
@vite(['resources/js/app-v2.js'])

{{-- ✅ Page module hook(s) (optional) --}}
{{-- <div data-module="admin-panel"></div> --}}

{{-- ✅ Flash toast payload (no inline Session echo inside JS) --}}
<script nonce="{{ csp_nonce() }}">
  window.__FS_FLASH__ = @json([
    'success' => session('success'),
    'error'   => session('error'),
    'warning' => session('warning'),
    'info'    => session('info'),
  ], JSON_UNESCAPED_SLASHES);
</script>

{{-- ✅ Per-page scripts hook (kept) --}}
@yield('script')

</body>
</html>
