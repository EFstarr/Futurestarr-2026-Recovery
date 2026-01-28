let booted = false;

export function initThankYou() {
  if (booted) return;
  booted = true;

  // Example: auto-open register modal if URL has ?register=1
  const url = new URL(window.location.href);
  if (url.searchParams.get('register') !== '1') return;

  const el = document.getElementById('register_my_model');
  if (!el) return;

  // Bootstrap 5
  const bs = window.bootstrap?.Modal;
  if (bs) {
    bs.getOrCreateInstance(el).show();
    return;
  }

  // Legacy bootstrap/jQuery fallback (tolerate only)
  if (window.$ && typeof window.$.fn?.modal === 'function') {
    window.$(el).modal('show');
  }
}

