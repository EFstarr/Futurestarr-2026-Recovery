// resources/js/app-v2/modules/buyer-login-check.js
export function initBuyerLoginCheck(root = document) {
  const el =
    root.querySelector?.('[data-module="buyer-login-check"]') ||
    document.querySelector?.('[data-module="buyer-login-check"]');

  if (!el) return;

  const roleId =
    document.querySelector('meta[name="fs-role-id"]')?.getAttribute('content') ||
    document.body?.dataset?.roleId ||
    el.dataset.roleId;

  if (String(roleId) !== '3') return;

  const url =
    el.dataset.checkUrl ||
    document.querySelector('meta[name="buyer-check-url"]')?.getAttribute('content');

  if (!url) return;

  const modalSelector = el.dataset.modalSelector || '#account_change_modal';

  const showModal = () => {
    const modalEl = document.querySelector(modalSelector);
    if (!modalEl) return;

    try {
      if (window.bootstrap?.Modal) {
        window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
        return;
      }
    } catch {}

    if (window.jQuery && window.jQuery.fn?.modal) {
      window.jQuery(modalSelector).modal('show');
    }
  };

  // stronger dedupe: global per-page guard
  window.__FS_BUYER_LOGIN_CHECK__ = window.__FS_BUYER_LOGIN_CHECK__ || {};
  if (window.__FS_BUYER_LOGIN_CHECK__.ran) return;
  window.__FS_BUYER_LOGIN_CHECK__.ran = true;

  // avoid firing while hidden; retry once on focus
  if (document.visibilityState === 'hidden') {
    const onFocus = () => {
      window.removeEventListener('focus', onFocus);
      initBuyerLoginCheck(document);
    };
    window.addEventListener('focus', onFocus, { once: true });
    return;
  }

  const controller = new AbortController();
  const timeoutMs = Number(el.dataset.timeoutMs || 6000);
  const t = setTimeout(() => controller.abort(), timeoutMs);

  fetch(url, {
    method: 'GET',
    headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
    credentials: 'same-origin',
    signal: controller.signal,
  })
    .then(async (res) => {
      const contentType = res.headers.get('content-type') || '';
      if (contentType.includes('application/json')) return res.json();
      const text = await res.text();
      try { return JSON.parse(text); } catch { return { raw: text }; }
    })
    .then((data) => {
      const flag =
        data?.checkUserlogin ??
        data?.data?.checkUserlogin ??
        data?.check ??
        data?.shouldShowModal ??
        null;

      if (flag != null && flag !== false && flag !== 0 && flag !== '0') showModal();
    })
    .catch(() => {})
    .finally(() => clearTimeout(t));
}

export default initBuyerLoginCheck;

