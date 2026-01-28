// resources/js/app-v2/modules/public-profile-buyer.js
import { safeBoot } from '../utils/boot';

function notify(type, msg) {
  try {
    if (window.toastr && typeof window.toastr[type] === 'function') {
      window.toastr[type](msg);
      return;
    }
    // fallback (never throws)
    console[type === 'error' ? 'error' : 'log'](msg);
  } catch {}
}

function postJson(url, data) {
  return fetch(url, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-Requested-With': 'XMLHttpRequest',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
    },
    body: JSON.stringify(data),
  }).then(async (r) => {
    let payload = null;
    try { payload = await r.json(); } catch {}
    if (!r.ok) throw payload || new Error('Request failed');
    return payload;
  });
}

export function bootPublicProfileBuyer() {
  safeBoot('public-profile-buyer', () => {
    const root = document.querySelector('[data-page="public-profile-buyer"]');
    if (!root) return;

    // Close modal on send click (guarded)
    document.addEventListener('click', (e) => {
      const btn = e.target.closest('#send-message');
      if (!btn) return;

      // bootstrap modal hide (legacy)
      try { window.jQuery && window.jQuery('#sendMessage').modal('hide'); } catch {}
    });

    // Send message
    document.addEventListener('click', async (e) => {
      const btn = e.target.closest('#send-message');
      if (!btn) return;

      const url = btn.getAttribute('data-url') || root.dataset.messageSendUrl;
      const to = btn.getAttribute('data-to') || '';
      const from = btn.getAttribute('data-from') || '';
      const message = document.getElementById('message')?.value || '';

      if (!url) return notify('error', 'Missing send URL.');
      if (!message.trim()) return notify('warning', 'Message is required.');

      btn.disabled = true;
      const oldText = btn.textContent;
      btn.textContent = 'Sending';

      try {
        const resp = await postJson(url, { to, from, message });
        if (resp?.success) notify('success', resp.success);
        if (resp?.error) notify('error', resp.error);
        if (resp?.info) notify('info', resp.info);
        if (resp?.required) notify('error', resp.required);

        const msgEl = document.getElementById('message');
        if (msgEl) msgEl.value = '';
      } catch (err) {
        notify('error', 'Request failed.');
      } finally {
        btn.disabled = false;
        btn.textContent = oldText || 'Send';
      }
    });

    // Add rider
    document.addEventListener('click', async (e) => {
      const btn = e.target.closest('#add-rider');
      if (!btn) return;

      const url = btn.getAttribute('data-url') || root.dataset.riderAddUrl;
      const to = btn.getAttribute('data-to') || '';
      const from = btn.getAttribute('data-from') || '';

      if (!url) return notify('error', 'Missing rider URL.');

      btn.disabled = true;
      const oldText = btn.textContent;
      btn.textContent = 'SAVING';

      try {
        const resp = await postJson(url, { to, from });
        if (resp?.success) {
          notify('success', resp.success);
          const div = document.getElementById('div-rider');
          if (div) div.innerHTML = "<span class=emoji>&#x1F44D;</span><h4>You are a rider.</h4>";
          setTimeout(() => window.location.reload(), 500);
          return;
        }
        if (resp?.error) notify('error', resp.error);
        if (resp?.info) notify('info', resp.info);
        if (resp?.required) notify('error', resp.required);
      } catch {
        notify('error', 'Request failed.');
      } finally {
        btn.disabled = false;
        btn.textContent = oldText || 'SAVE';
      }
    });

    // Profile visitor logging (remove ipapi dependency; use server-side IP if possible)
    // If you must keep geo: do it fail-safe and do not block render.
    try {
      const url = root.dataset.profileVisitorUrl;
      if (!url) return;

      // Send only pathname; server can resolve IP from request.
      postJson(url, {
        pathname: window.location.pathname,
      }).catch(() => {});
    } catch {}
  });
}

export default bootPublicProfileBuyer;

