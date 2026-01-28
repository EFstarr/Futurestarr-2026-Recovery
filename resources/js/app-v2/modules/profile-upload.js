// resources/js/app-v2/modules/profile-upload.js
// Profile picture preview + ajax upload
// - Supports jQuery (preferred) and vanilla fallback
// - Uses data-url on form when present, falls back to action attribute
// - Uses Bootstrap 5 native modal API when available, falls back to jQuery bootstrap 4 API
// - Safe guards to avoid double-binding when module is initialized multiple times

const VALID_TYPES = new Set(['image/gif', 'image/jpeg', 'image/png', 'image/jpg']);

function getCsrf() {
  return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}

function markNodeBooted(node) {
  if (!node) return false;
  if (node.dataset?.fsBooted === '1') return false;
  try {
    node.dataset.fsBooted = '1';
  } catch {
    // ignore
  }
  return true;
}

export function initProfileUpload(root = document) {
  // If a specific root node passed and it has been booted, skip
  if (root !== document && !markNodeBooted(root)) return;

  // Prefer jQuery if present (many admin pages rely on it)
  const $ = window.jQuery || window.$;
  if ($) {
    const $file = $(root).find('#profile_pic');
    if (!$file.length) return;

    const readPreview = (file) => {
      if (!file) return;
      const reader = new FileReader();
      reader.onload = (e) => {
        const $img = $(root).find('#profile-image');
        if ($img.length) $img.attr('src', e.target.result);
      };
      reader.readAsDataURL(file);
    };

    // Hide optional showImage area if present
    $(function () {
      $(root).find('#showImage').hide();
    });

    $file.on('change', function () {
      const file = this.files?.[0];
      if (!file) return;

      if (!VALID_TYPES.has(file.type)) {
        window.toastr?.error?.('Only jpg, jpeg, png, gif allowed.');
        $file.val('');
        $(root).find('#noFile2').text('');
        return;
      }

      readPreview(file);
      $(root).find('#noFile2').text(file.name);
    });

    // Modal closed: reset preview and optionally reload
    $(root).find('#profile-imageModal').on('hidden.bs.modal', function () {
      $(root).find('#profile-image').attr('src', '');
      $(root).find('#noFile2').val('');
      window.toastr?.info?.('No changes done to profile picture.');
      // reload to reflect any server-side changes consistently
      window.location.reload();
    });

    // Ajax upload form (expects: <form id="upload_form" data-url="...">)
    $(root).find('#upload_form').on('submit', function (e) {
      e.preventDefault();
      const $form = $(this);
      const url = $form.data('url') || $form.attr('action');
      if (!url) return;

      $.ajax({
        url,
        method: 'POST',
        data: new FormData(this),
        dataType: 'JSON',
        contentType: false,
        cache: false,
        processData: false,
        headers: { 'X-CSRF-TOKEN': getCsrf() },
      })
        .done((resp) => {
          if (resp?.success) window.toastr?.success?.(resp.success);
          if (resp?.error) window.toastr?.error?.(resp.error);
          if (resp?.warning) window.toastr?.warning?.(resp.warning);
          setTimeout(() => window.location.reload(), 800);
        })
        .fail(() => {
          window.toastr?.error?.('Upload failed.');
        });
    });

    return;
  }

  // Vanilla fallback (no jQuery)
  const fileInput = root.querySelector('#profile_pic');
  const img = root.querySelector('#profile-image');
  const label = root.querySelector('#noFile2');
  const modalEl = root.querySelector('#profile-imageModal');
  const form = root.querySelector('#upload_form');
  const showImage = root.querySelector('#showImage');

  if (!fileInput) return;

  if (showImage) showImage.style.display = 'none';

  fileInput.addEventListener('change', () => {
    const file = fileInput.files?.[0];
    if (!file) return;

    if (!VALID_TYPES.has(file.type)) {
      window.toastr?.error?.('Only gif, jpeg, png allowed.');
      fileInput.value = '';
      if (label) label.textContent = '';
      return;
    }

    if (label) label.textContent = file.name;

    if (img) {
      const reader = new FileReader();
      reader.onload = (e) => {
        img.src = String(e.target?.result || '');
      };
      reader.readAsDataURL(file);
    }
  });

  // Modal close reset: prefer Bootstrap 5 native API
  const handleModalHide = () => {
    if (img) img.src = '';
    if (label) label.textContent = '';
    window.toastr?.info?.('No changes done to profile picture.');
    window.location.reload();
  };

  if (modalEl) {
    // Bootstrap 5
    if (window.bootstrap?.Modal) {
      try {
        const modalInstance = window.bootstrap.Modal.getOrCreateInstance(modalEl);
        modalEl.addEventListener('hidden.bs.modal', handleModalHide);
      } catch {
        // fallback no-op
      }
    } else if (window.jQuery && window.jQuery.fn?.modal) {
      // bootstrap 4 fallback if jQuery exists (unlikely here since we're in vanilla path)
      window.jQuery(modalEl).on('hidden.bs.modal', handleModalHide);
    } else {
      // no modal API -> no-op
    }
  }

  // Ajax upload using fetch
  if (form) {
    form.addEventListener('submit', async (event) => {
      event.preventDefault();
      const url = form.getAttribute('action') || form.dataset?.url;
      if (!url) return;

      try {
        const fd = new FormData(form);
        const res = await fetch(url, {
          method: 'POST',
          headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': getCsrf() },
          body: fd,
          credentials: 'same-origin',
        });

        const contentType = res.headers.get('content-type') || '';
        let data;
        if (contentType.includes('application/json')) data = await res.json();
        else {
          const text = await res.text();
          try {
            data = JSON.parse(text);
          } catch {
            data = { error: 'Invalid response' };
          }
        }

        if (data?.success) {
          window.toastr?.success?.(data.success);
          setTimeout(() => window.location.reload(), 800);
        } else if (data?.warning) window.toastr?.warning?.(data.warning);
        else window.toastr?.error?.(data?.error || 'Upload failed.');
      } catch (err) {
        window.toastr?.error?.('Bad Request.');
      }
    });
  }
}

export default initProfileUpload;
