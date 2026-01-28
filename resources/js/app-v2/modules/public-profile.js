// resources/js/app-v2/modules/public-profile.js
// 2026 hardened public profile module
// - No inline JS, no jQuery dependency
// - Uses fetch + CSRF dataset values
// - Works across Inertia navigations (module booted by app-v2.js)

function csrfFrom(node) {
  return (
    node?.dataset?.csrf ||
    document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
    ''
  );
}

async function postJson(url, payload, csrf) {
  const res = await fetch(url, {
    method: 'POST',
    credentials: 'same-origin',
    headers: {
      'Content-Type': 'application/json',
      'X-Requested-With': 'XMLHttpRequest',
      'X-CSRF-TOKEN': csrf,
      Accept: 'application/json',
    },
    body: JSON.stringify(payload),
  });
  const ct = res.headers.get('content-type') || '';
  if (ct.includes('application/json')) return res.json();
  return { ok: res.ok, text: await res.text() };
}

function getModalInstance(id) {
  const el = document.getElementById(id);
  if (!el) return null;

  // Bootstrap 5
  if (window.bootstrap?.Modal) return window.bootstrap.Modal.getOrCreateInstance(el);

  // Legacy fallback (if any old pages still load jQuery/BS4)
  if (window.jQuery && window.jQuery.fn?.modal) {
    return {
      show: () => window.jQuery(el).modal('show'),
      hide: () => window.jQuery(el).modal('hide'),
    };
  }
  return null;
}

export function initPublicProfile(root = document) {
  const page = root.querySelector?.('[data-module="public-profile"]') || document.querySelector?.('[data-module="public-profile"]');
  if (!page) return;

  // Dedup per navigation
  page.dataset.booted = page.dataset.booted || '0';
  if (page.dataset.booted === '1') return;
  page.dataset.booted = '1';

  const riderBtn = root.querySelector('#fsAddRiderBtn');
  const sendBtn = root.querySelector('#fsSendMessageBtn');

  // Riders: join
  if (riderBtn) {
    riderBtn.addEventListener('click', async () => {
      const url = riderBtn.dataset.url;
      const to = riderBtn.dataset.to;
      const from = riderBtn.dataset.from;
      const csrf = csrfFrom(riderBtn);
      if (!url || !to || !from) return;

      try {
        const data = await postJson(url, { to, from }, csrf);
        if (data?.success && window.toastr) window.toastr.success(data.success);
        // Close modal if possible
        getModalInstance('riderModal')?.hide?.();
        // Minimal refresh
        window.location.reload();
      } catch {
        if (window.toastr) window.toastr.error('Unable to add rider right now.');
      }
    });
  }

  // Messaging
  if (sendBtn) {
    sendBtn.addEventListener('click', async () => {
      const url = sendBtn.dataset.url;
      const to = sendBtn.dataset.to;
      const from = sendBtn.dataset.from;
      const csrf = csrfFrom(sendBtn);
      const msg = root.querySelector('#fsMessageText')?.value?.trim();
      const errEl = root.querySelector('#fsMessageError');

      if (errEl) errEl.style.display = 'none';
      if (!url || !to || !from || !msg) {
        if (errEl) {
          errEl.textContent = 'Message is required.';
          errEl.style.display = 'block';
        }
        return;
      }

      try {
        const data = await postJson(url, { to, from, message: msg }, csrf);
        if (data?.success && window.toastr) window.toastr.success(data.success);
        getModalInstance('sendMessageModal')?.hide?.();
        root.querySelector('#fsMessageText').value = '';
      } catch {
        if (errEl) {
          errEl.textContent = 'Unable to send message right now.';
          errEl.style.display = 'block';
        }
      }
    });
  }

  // Product search (client filter; scalable)
  const search = root.querySelector('#fsProductSearch');
  const grid = root.querySelector('#fsProductsGrid');
  if (search && grid) {
    search.addEventListener('input', () => {
      const q = search.value.trim().toLowerCase();
      grid.querySelectorAll('[data-title]').forEach((card) => {
        const t = (card.getAttribute('data-title') || '').toLowerCase();
        card.style.display = !q || t.includes(q) ? '' : 'none';
      });
    });
  }
}

export default initPublicProfile;

