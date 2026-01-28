// resources/js/app-v2/modules/product-page.js
// Product detail page module: cart, sample media, share, optional live view.
// No jQuery. Inertia-safe patterns.

let booted = false;

function $(sel, root = document) { return root.querySelector(sel); }
function $all(sel, root = document) { return Array.from(root.querySelectorAll(sel)); }

function getCSRF() {
  return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}

function openModalById(id) {
  // Bootstrap modal is still present in legacy; if later removed, swap to Vue modal.
  const el = document.getElementById(id);
  if (!el) return;

  // If Bootstrap exists
  const bs = window.bootstrap?.Modal;
  if (bs) {
    bs.getOrCreateInstance(el).show();
    return;
  }

  // jQuery fallback if still present (do not reintroduce usage—only tolerate legacy)
  if (window.$ && typeof window.$.fn?.modal === 'function') {
    window.$(el).modal('show');
  }
}

function closeModalById(id) {
  const el = document.getElementById(id);
  if (!el) return;

  const bs = window.bootstrap?.Modal;
  if (bs) {
    bs.getOrCreateInstance(el).hide();
    return;
  }
  if (window.$ && typeof window.$.fn?.modal === 'function') {
    window.$(el).modal('hide');
  }
}

function share(kind, url, title) {
  const u = encodeURIComponent(url);
  const t = encodeURIComponent(title || '');

  const map = {
    facebook: `https://www.facebook.com/sharer/sharer.php?u=${u}`,
    twitter: `https://twitter.com/intent/tweet?url=${u}&text=${t}`,
    linkedin: `https://www.linkedin.com/sharing/share-offsite/?url=${u}`,
  };

  const target = map[kind];
  if (!target) return;

  window.open(target, '_blank', 'noopener,noreferrer,width=900,height=650');
}

function stopVideo(video) {
  if (!video) return;
  try {
    video.pause();
    video.removeAttribute('src');
    video.load();
  } catch (_) {}
}

async function addToCart(talentId) {
  // Prefer Ziggy route if available, otherwise fall back to a known endpoint.
  // You must keep your existing backend route names; adjust only the route name string if needed.
  const url = window.route ? window.route('cart.add') : '/cart/add';

  const res = await fetch(url, {
    method: 'POST',
    headers: {
      'X-CSRF-TOKEN': getCSRF(),
      'X-Requested-With': 'XMLHttpRequest',
      'Accept': 'application/json',
      'Content-Type': 'application/json',
    },
    credentials: 'same-origin',
    body: JSON.stringify({ talent_id: talentId }),
  });

  // If backend returns redirect HTML, treat non-JSON gracefully
  const ct = res.headers.get('content-type') || '';
  if (!ct.includes('application/json')) {
    // Fallback: navigate to cart
    window.location.href = window.route ? window.route('cart.index') : '/cart';
    return;
  }

  const data = await res.json();
  if (data?.ok) {
    window.location.href = window.route ? window.route('cart.index') : '/cart';
  } else {
    // If your API sends message
    alert(data?.message || 'Unable to add to cart.');
  }
}

export default function init() {
  if (booted) return;
  booted = true;

  const hook = document.querySelector('[data-module="product-page"]');
  if (!hook) return;

  const openStripe = hook.getAttribute('data-open-stripe') === '1';

  // Stripe modal open (if you have one)
  if (openStripe) {
    // Replace 'stripeModal' with your real modal id if present
    openModalById('stripeModal');
  }

  // Delegated clicks
  document.addEventListener('click', async (e) => {
    // Add to cart
    const cartBtn = e.target.closest('[data-action="add-to-cart"]');
    if (cartBtn) {
      e.preventDefault();
      const id = cartBtn.getAttribute('data-talent-id');
      if (id) await addToCart(id);
      return;
    }

    // Open sample
    const sampleBtn = e.target.closest('[data-action="open-sample"]');
    if (sampleBtn) {
      e.preventDefault();
      const src = sampleBtn.getAttribute('data-sample-src');
      const video = document.getElementById('my-player');
      if (video && src) {
        video.src = src;
        video.load();
        openModalById('seller-video-modal');
      }
      return;
    }

    // Stop sample
    const stopBtn = e.target.closest('[data-action="stop-sample"]');
    if (stopBtn) {
      const video = document.getElementById('my-player');
      stopVideo(video);
      closeModalById('seller-video-modal');
      return;
    }

    // Social share
    const shareBtn = e.target.closest('[data-share-kind]');
    if (shareBtn) {
      e.preventDefault();
      const kind = shareBtn.getAttribute('data-share-kind');
      const shareWrap = shareBtn.closest('[data-share]');
      const title = shareWrap?.getAttribute('data-share-title') || document.title;
      const url = shareWrap?.getAttribute('data-share-url') || window.location.href;
      share(kind, url, title);
    }
  });

  // If later you want: attach live stream via your existing single WS/PC logic.
  // Keep it centralized (recommended) rather than duplicating WebRTC per page.
}
