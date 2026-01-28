// resources/js/app-v2/modules/auth-actions.js
// Consolidates LoginUser + modal switching + avoids inline onclick/keypress issues

export function initAuthActions() {
  // Tabs active class
  document.addEventListener('click', (e) => {
    const a = e.target.closest('ul.nav-tabs li a');
    if (!a) return;
    const li = a.closest('li');
    if (!li) return;
    li.parentElement?.querySelectorAll('li.active')?.forEach((x) => x.classList.remove('active'));
    li.classList.add('active');
  });

  // Login form submit handler
  const loginForm = document.querySelector('[data-login-form]');
  if (loginForm) {
    loginForm.addEventListener('submit', async (event) => {
      event.preventDefault();
      const email = loginForm.querySelector('input[name="email"]')?.value || '';
      const password = loginForm.querySelector('input[name="password"]')?.value || '';

      const url = loginForm.getAttribute('data-login-url');
      if (!url) return;

      const loader = document.querySelector('#loader');
      const btn = document.querySelector('#login-button');
      const credErr = document.querySelector('#cred_error');

      try {
        loader?.classList.remove('d-none');
        if (btn) btn.style.display = 'none';

        const res = await fetch(url, {
          method: 'POST',
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            'Content-Type': 'application/json',
          },
          body: JSON.stringify({ email, password }),
        });

        const data = await res.json();

        if (data.status === 'success') {
          // hide modal if present (Bootstrap/jQuery)
          if (window.jQuery) window.jQuery('#login').modal('hide');
          window.toastr?.success?.(data.message);

          if (data.role_id === '3' && data.redirect_buyer) return (window.location.href = data.redirect_buyer);
          if (data.role_id === '4' && data.redirect_seller) return (window.location.href = data.redirect_seller);

          // fallback
          return window.location.reload();
        }

        if (data.status === 'error') {
          if (btn) btn.style.display = '';
          if (credErr) credErr.textContent = data.message || 'Login failed.';
          return;
        }
      } catch (e) {
        window.toastr?.error?.('Login request failed.');
      } finally {
        loader?.classList.add('d-none');
      }
    });
  }

  // Modal open helpers via data-actions
  document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-open-modal]');
    if (!btn) return;
    const target = btn.getAttribute('data-open-modal');
    const close = btn.getAttribute('data-close-modal');
    if (window.jQuery) {
      if (close) window.jQuery(close).modal('hide');
      if (target) window.jQuery(target).modal('show');
    }
  });
}

export default initAuthActions;

