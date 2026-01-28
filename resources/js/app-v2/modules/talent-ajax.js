// resources/js/app-v2/modules/talent-ajax.js
function csrfToken() {
  return (
    document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
    document.querySelector('input[name="_token"]')?.value ||
    ''
  );
}

function toastrSafe(type, msg) {
  const t = window.toastr;
  if (!t || typeof t[type] !== 'function') return;
  try { t[type](msg); } catch {}
}

function jq() {
  return window.jQuery || window.$ || null;
}

export function initTalentAjax() {
  const $ = jq();
  if (!$) return;

  // Dedup
  window.__FS_TALENT_AJAX = window.__FS_TALENT_AJAX || {};
  if (window.__FS_TALENT_AJAX.booted) return;
  window.__FS_TALENT_AJAX.booted = true;

  // ---- Login (convert to event-based, no inline onclick needed)
  $(document).on('submit', '#fsLoginForm', function (e) {
    e.preventDefault();
    const url = $(this).data('url'); // set data-url in form
    if (!url) return;

    const email = $(this).find('input[name="email"]').val();
    const password = $(this).find('input[name="password"]').val();

    $('#loader').show();
    $('#login-button').hide();

    $.ajax({
      type: 'POST',
      url,
      data: { _token: csrfToken(), email, password },
    })
      .done((data) => {
        if (data?.status === 'success') {
          $('#login').modal('hide');
          toastrSafe('success', data.message || 'Success');

          if (String(data.role_id) === '3' && data.redirect_buyer) {
            window.location.href = data.redirect_buyer;
            return;
          }
          if (String(data.role_id) === '4' && data.redirect_seller) {
            window.location.href = data.redirect_seller;
            return;
          }
          window.location.reload();
        } else if (data?.status === 'error') {
          $('#login-button').show();
          $('#cred_error').html(data.message || 'Login failed');
        }
      })
      .fail((xhr) => {
        const v = xhr?.responseJSON?.validation_errors;
        if (v?.email) $('#email').html(v.email);
        if (v?.password) $('#password').html(v.password);
      })
      .always(() => {
        $('#loader').hide();
      });
  });

  // ---- Generic bulk action buttons (delete/undo/permanent) using data attributes
  // Buttons must have: data-action="bulk-delete|bulk-undo|bulk-permanent" data-url="..."
  $(document).on('click', '[data-action="bulk-delete"], [data-action="bulk-undo"], [data-action="bulk-permanent"]', function () {
    const url = $(this).data('url');
    if (!url) return;

    const ids = $('.emp_checkbox:checked')
      .map((_, el) => $(el).data('emp-id'))
      .get();

    if (!ids.length) {
      toastrSafe('warning', 'Please select products first.');
      return;
    }

    const label =
      $(this).data('action') === 'bulk-undo'
        ? 'undo'
        : $(this).data('action') === 'bulk-permanent'
        ? 'delete permanently'
        : 'delete';

    if (!window.confirm(`Are you sure you want to ${label} ${ids.length > 1 ? 'these' : 'this'} product(s)?`)) {
      toastrSafe('info', 'No changes made.');
      return;
    }

    $.ajax({
      type: 'POST',
      url,
      cache: false,
      data: { _token: csrfToken(), talent_id: ids.join(',') },
    })
      .done((resp) => {
        if (resp?.success) toastrSafe('success', resp.success);
        if (resp?.error) toastrSafe('error', resp.error);
        if (resp?.warning) toastrSafe('warning', resp.warning);

        setTimeout(() => window.location.reload(), 800);
      })
      .fail(() => toastrSafe('error', 'Bad Request.'));
  });

  // ---- Select all + count
  $(document).on('click', '#select_all', function () {
    $('.emp_checkbox').prop('checked', this.checked);
    $('#select_count').html(`${$('input.emp_checkbox:checked').length} Selected`);
  });

  $(document).on('click', '.emp_checkbox', function () {
    $('#select_all').prop('checked', $('.emp_checkbox:checked').length === $('.emp_checkbox').length);
    $('#select_count').html(`${$('input.emp_checkbox:checked').length} Selected`);
  });
}

export default initTalentAjax;

