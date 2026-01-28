{{-- 2026 OPTIMIZED: replace legacy @section('javascript') block
   Goals:
   - No <link>/<script> tags in views (Vite manages assets)
   - No PHP inside <script> (serialize data safely)
   - Keep behavior identical (chat boot values)
   - Prevent 500s (undefined vars, quoting issues)
--}}

@push('styles')
<style>
  .chat_img.online::after { background:#0ee60e; }
</style>
@endpush

@php
  // Normalize query inputs safely (avoid null/undefined)
  $chatBoot = [
    'chat_id'      => (int) request()->integer('chat_id', 0),
    'pic'          => (string) request()->string('pic', ''),
    'first_name'   => (string) request()->string('first_name', ''),
    'last_name'    => (string) request()->string('last_name', ''),
    'received_by'  => (int) request()->integer('received_by', 0),
    'a'            => (string) request()->string('a', ''),
  ];

  $fullName = trim(($chatBoot['first_name'] ?? '').' '.($chatBoot['last_name'] ?? ''));
  $chatBoot['name'] = $fullName;
@endphp

@push('scripts')
<script>
  // Boot payload (safe JSON encoding)
  window.FS_CHAT_BOOT = @json($chatBoot);

  // Preserve legacy globals used by existing chat JS
  (function () {
    var boot = window.FS_CHAT_BOOT || {};
    window.chat_id = Number(boot.chat_id || 0);

    if (window.chat_id !== 0) {
      window._pic = String(boot.pic || '');
      window.name = String(boot.name || '');
      window.received_by = Number(boot.received_by || 0);
      window.onlyMessageChatPage = 1;

      // If you later want auto-open:
      // if (typeof window.getMessage === 'function') window.getMessage(window.name, window.received_by);
    }
  })();
</script>
@endpush
