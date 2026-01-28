// resources/js/app-v2/modules/admin-panel-full.js
// 2026 hardened (Vite + Inertia safe) heavy admin bundle.
// Focus: stability-first, idempotent bindings, fewer globals, safe fallbacks, no runtime hard-crashes.
//
// Key upgrades vs current file:
// - Idempotent event binding (namespaced + single-bind guard) to prevent duplicate handlers on Inertia navigations
// - Safer “flash toast” integration (supports meta/body fs-flash used by flash-toastr module)
// - More defensive plugin loading checks (summernote, daterangepicker, overlayScrollbars v1 jQuery plugin)
// - Avoids assuming jQuery UI exists (bridge only if present)
// - Uses Bootstrap 5 bundle but remains compatible with legacy bootstrap modal triggers in Blade

import $ from 'jquery';

// Core vendor scripts/styles (installed via npm)
import 'bootstrap/dist/js/bootstrap.bundle';
import 'admin-lte/dist/js/adminlte';

// Ensure jQuery globals for legacy plugins that still expect it
if (!window.$) window.$ = window.jQuery = $;

// Optional vendors used by admin features
import Swal from 'sweetalert2';
import toastr from 'toastr';
import 'toastr/build/toastr.min.css';

// Legacy plugins (safe to import; usage guarded below)
import 'daterangepicker/daterangepicker';
import 'summernote/dist/summernote-bs4';

// OverlayScrollbars v1 (CSS + jQuery plugin)
import 'overlayscrollbars/css/OverlayScrollbars.min.css';
import 'overlayscrollbars/js/jquery.overlayScrollbars.min.js';

// jsGrid (if used)
import 'jsgrid/dist/jsgrid';
import 'jsgrid/dist/jsgrid.css';

// Croppie (if used)
import Croppie from 'croppie';
import 'croppie/croppie.css';

/* ---------------------------
   Internal helpers
--------------------------- */

const NS = '.fsAdmin'; // jQuery event namespace

function csrfToken() {
  return (
    document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
    document.querySelector('input[name="_token"]')?.value ||
    ''
  );
}

function parseJsonSafe(raw) {
  try {
    return raw ? JSON.parse(raw) : null;
  } catch {
    return null;
  }
}

function readFlashPayload() {
  // Supports BOTH strategies:
  // 1) legacy window.__FS_FLASH__ = { success, error, warning, info }
  // 2) meta/body JSON used by flash-toastr module: <meta name="fs-flash" content='{"type":"success","message":"..."}'>
  const legacy = window.__FS_FLASH__ || null;

  const meta = document.querySelector('meta[name="fs-flash"]');
  const metaPayload = meta ? parseJsonSafe(meta.getAttribute('content') || '') : null;

  const bodyPayload = document.body?.dataset?.flash ? parseJsonSafe(document.body.dataset.flash) : null;

  return { legacy, metaPayload, bodyPayload };
}

function fireFlashToasts() {
  if (!toastr) return;

  const { legacy, metaPayload, bodyPayload } = readFlashPayload();

  // 1) Legacy object map
  if (legacy && typeof legacy === 'object') {
    if (legacy.success) toastr.success(legacy.success);
    if (legacy.error) toastr.error(legacy.error);
    if (legacy.warning) toastr.warning(legacy.warning);
    if (legacy.info) toastr.info(legacy.info);
  }

  // 2) JSON payload (type/message/title)
  const p = metaPayload || bodyPayload;
  if (p?.type && p?.message) {
    const fn = toastr[p.type];
    if (typeof fn === 'function') fn(p.message, p.title || '');
  }

  // Clear JSON payloads to prevent duplicates in Inertia sessions
  try {
    if (document.querySelector('meta[name="fs-flash"]')) {
      document.querySelector('meta[name="fs-flash"]').setAttribute('content', '');
    }
    if (document.body?.dataset?.flash) delete document.body.dataset.flash;
  } catch {}
}

function oncePerSessionFlag(key) {
  window.__FS_ADMIN_FULL = window.__FS_ADMIN_FULL || {};
  if (window.__FS_ADMIN_FULL[key]) return false;
  window.__FS_ADMIN_FULL[key] = true;
  return true;
}

function isMobile() {
  return !!window.matchMedia?.('(max-width: 992px)')?.matches;
}

/* ---------------------------
   UI actions
--------------------------- */

function commonDeleteAjax(url, postData) {
  const swalWithBootstrapButtons = Swal.mixin({
    customClass: { confirmButton: 'btn btn-success', cancelButton: 'btn btn-danger' },
    buttonsStyling: false,
  });

  return swalWithBootstrapButtons
    .fire({
      title: 'Are you sure?',
      text: "You won't be able to revert this!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes, delete it!',
      cancelButtonText: 'No, cancel',
      reverseButtons: true,
    })
    .then((result) => {
      if (!result.isConfirmed) return;

      return $.ajax({
        type: 'POST',
        url,
        data: postData,
      }).then((response) => {
        if (response?.success) {
          return Swal.fire({ icon: 'success', title: 'Deleted!', text: response.success }).then(() =>
            window.location.reload()
          );
        }
        return Swal.fire({
          icon: 'error',
          title: response?.error || 'Error',
          text: 'Not able to process your request',
        }).then(() => window.location.reload());
      });
    });
}

/* ---------------------------
   Bindings (idempotent)
--------------------------- */

function bindBulkDelete() {
  $(document)
    .off(`click${NS}`, '#select_all')
    .on(`click${NS}`, '#select_all', function () {
      $('.emp_checkbox').prop('checked', this.checked);
      $('#select_count').html(`${$('input.emp_checkbox:checked').length} Selected`);
    });

  $(document)
    .off(`click${NS}`, '.emp_checkbox')
    .on(`click${NS}`, '.emp_checkbox', function () {
      $('#select_all').prop('checked', $('.emp_checkbox:checked').length === $('.emp_checkbox').length);
      $('#select_count').html(`${$('input.emp_checkbox:checked').length} Selected`);
    });

  $(document)
    .off(`click${NS}`, '#delete_records')
    .on(`click${NS}`, '#delete_records', function () {
      const url = $('#bulk_del_url').val();
      const ids = $('.emp_checkbox:checked')
        .map((_, el) => $(el).data('emp-id'))
        .get();

      if (!ids.length) {
        Swal.fire({ icon: 'error', title: 'Oops...', text: 'Please select an item to delete!' });
        return;
      }

      commonDeleteAjax(url, { _token: csrfToken(), ids });
    });
}

function bindSingleDelete() {
  $(document)
    .off(`click${NS}`, '[id^="delete-"]')
    .on(`click${NS}`, '[id^="delete-"]', function () {
      const url = $(this).data('url');
      if (!url) return;
      commonDeleteAjax(url, { _token: csrfToken() });
    });
}

function bindFilters() {
  $(document)
    .off(`change${NS}`, '#filter-records, #filter-blog')
    .on(`change${NS}`, '#filter-records, #filter-blog', function () {
      const optionValue = $(this).val();
      const route = $(this).data('url');
      if (!optionValue || !route) return;

      const [filter, month] = String(optionValue).split('-');
      window.location.href = `${route}?filter=${encodeURIComponent(filter)}&month=${encodeURIComponent(month)}`;
    });
}

function bindInProgress() {
  $(document)
    .off(`click${NS}`, '#in-progress')
    .on(`click${NS}`, '#in-progress', function () {
      Swal.fire({ icon: 'error', title: 'Coming Soon', text: 'Functionality is under construction.' });
    });
}

function bindBlogFormLoader() {
  $(document)
    .off(`submit${NS}`, '#blog-form')
    .on(`submit${NS}`, '#blog-form', function () {
      $('#loader').show();
      $('.hide-off').hide();
      return true;
    });
}

function bindFilePreviewValidation() {
  function readURL(input, preview) {
    if (!input?.files?.[0]) return;
    const reader = new FileReader();
    reader.onload = (e) => {
      $(preview).css('display', 'block').attr('src', e.target.result);
    };
    reader.readAsDataURL(input.files[0]);
  }

  function isAllowedImage(type) {
    return ['image/png', 'image/jpeg', 'image/jpg', 'image/gif', 'image/webp'].includes(type);
  }

  $(document)
    .off(`change${NS}`, '#author-image')
    .on(`change${NS}`, '#author-image', function () {
      const type = this.files?.[0]?.type;
      if (type && isAllowedImage(type)) readURL(this, '#blah');
      else {
        toastr?.error?.('Only jpg, jpeg, png, webp format allowed.');
        $(this).val('');
      }
    });

  $(document)
    .off(`change${NS}`, '#fileid')
    .on(`change${NS}`, '#fileid', function () {
      const type = this.files?.[0]?.type;
      if (type && isAllowedImage(type)) readURL(this, '#feature-image-preview');
      else {
        toastr?.error?.('Only jpg, jpeg, png, webp format allowed.');
        $(this).val('');
      }
    });
}

function bindApproveDisapprove() {
  $(document)
    .off(`click${NS}`, '.approve_disapprove_yes, .approve_disapprove_no')
    .on(`click${NS}`, '.approve_disapprove_yes, .approve_disapprove_no', function () {
      const talantId = $(this).data('id');
      const status = $(this).hasClass('approve_disapprove_yes') ? 1 : 0;
      const url = $(this).data('url') || $(this).attr('data-url');
      if (!url || !talantId) return;

      $.ajax({
        type: 'POST',
        url,
        data: { _token: csrfToken(), talant_id: talantId, status },
        success: (data) => {
          if (data?.status === 1) {
            $(`.apdqww${talantId}`).removeClass('btn-danger btn-primary').addClass('btn-success').text('Yes');
            $(`.adtext${talantId}`).text('Approved');
          }
          if (data?.status === 0) {
            $(`.apdqww${talantId}`).removeClass('btn-success').addClass('btn-danger').text('No');
            $(`.adtext${talantId}`).text('Disapproved');
          }
        },
      });
    });
}

function bindSearchTag() {
  let t;

  $(document)
    .off(`keyup${NS} change${NS}`, '#search-tag')
    .on(`keyup${NS} change${NS}`, '#search-tag', function () {
      const tag = $(this).val();
      const url = $(this).data('url');
      if (!url) return;

      clearTimeout(t);
      t = setTimeout(() => {
        $.ajax({
          type: 'POST',
          url,
          data: { _token: csrfToken(), search: tag },
          success: (data) => {
            $('#search-results').html(data?.tags || '');
          },
        });
      }, 220);
    });
}

/* ---------------------------
   Feature inits (guarded)
--------------------------- */

function initSummernote() {
  if (!$('.textarea').length) return;

  // Guard: summernote plugin must exist
  if (typeof $.fn?.summernote !== 'function') return;

  $('.textarea').summernote({
    imageAttributes: {
      icon: '<i class="note-icon-pencil"/>',
      figureClass: 'figureClass',
      figcaptionClass: 'captionClass',
      captionText: 'Caption Goes Here.',
      manageAspectRatio: true,
    },
    popover: {
      image: [
        ['image', ['resizeFull', 'resizeHalf', 'resizeQuarter', 'resizeNone']],
        ['float', ['floatLeft', 'floatRight', 'floatNone']],
        ['remove', ['removeMedia']],
        ['custom', ['imageAttributes']],
      ],
    },
  });

  const preset = document.querySelector('[data-blog-content-json]')?.getAttribute('data-blog-content-json');
  if (preset) {
    try {
      $('.textarea').summernote('code', JSON.parse(preset));
    } catch {}
  }
}

function initCroppie() {
  const $preview = $('#image-preview');
  if (!$preview.length) return;

  // Prevent multiple croppie instances on Inertia nav
  if ($preview.data('fs-croppie') === '1') return;
  $preview.data('fs-croppie', '1');

  const crop = new Croppie($preview[0], {
    enableExif: true,
    viewport: { width: 200, height: 200, type: 'circle' },
    boundary: { width: 300, height: 300 },
  });

  $(document)
    .off(`change${NS}`, '#upload_image')
    .on(`change${NS}`, '#upload_image', function () {
      const file = this.files?.[0];
      if (!file) return;

      $('.show-cropper').css({ display: 'block' });

      const ok = ['image/png', 'image/jpeg', 'image/jpg', 'image/gif', 'image/webp'].includes(file.type);
      if (!ok) {
        toastr?.error?.('Only jpg, jpeg, png, webp format allowed.');
        $('#author-image').val('');
        return;
      }

      toastr?.info?.('Please crop the image before submit by clicking crop button.');

      const reader = new FileReader();
      reader.onload = (event) => {
        crop.bind({ url: event.target.result });
        $('#blah').css({ display: 'none' });
      };
      reader.readAsDataURL(file);
    });

  $(document)
    .off(`click${NS}`, '.crop_image')
    .on(`click${NS}`, '.crop_image', function () {
      crop
        .result({ type: 'canvas', size: 'viewport' })
        .then((response) => {
          if (!response) return toastr?.error?.('Technical error.');
          toastr?.success?.('Image cropped successfully!');
          $('#encode_image').val(response);
        })
        .catch(() => toastr?.error?.('Technical error.'));
    });
}

function initOverlayScrollbars() {
  try {
    const sidebarWrapper =
      document.querySelector('.sidebar-wrapper') ||
      document.querySelector('.main-sidebar') ||
      document.querySelector('[data-lte-sidebar]');

    if (!sidebarWrapper) return;
    if (isMobile()) return;

    const $el = $(sidebarWrapper);

    // Guard: plugin must exist
    if (typeof $el?.overlayScrollbars !== 'function') return;

    // Avoid re-initialization on Inertia
    if ($el.data('fs-osb') === '1') return;
    $el.data('fs-osb', '1');

    $el.overlayScrollbars({
      scrollbars: { autoHide: 'leave' },
    });
  } catch (e) {
    // eslint-disable-next-line no-console
    console.warn('[admin-panel] OverlayScrollbars init failed', e);
  }
}

/* ---------------------------
   Public init
--------------------------- */

export function initAdminPanel() {
  // Full bundle should only bind once per Inertia session, but handlers are idempotent anyway
  if (!oncePerSessionFlag('booted')) {
    // Still re-run overlayscrollbars on page transitions when sidebar element changes
    // (No-op if already initialized)
    initOverlayScrollbars();
    return;
  }

  // Fix jQuery UI / Bootstrap tooltip conflict ONLY if jQuery UI is present
  if ($?.widget?.bridge && $.ui?.button) {
    try {
      $.widget.bridge('uibutton', $.ui.button);
    } catch {}
  }

  // Prefer global flash-toastr module; this is a fallback for admin-only flows
  fireFlashToasts();

  bindSingleDelete();
  bindBulkDelete();
  bindFilters();
  bindInProgress();
  bindBlogFormLoader();
  bindFilePreviewValidation();
  bindApproveDisapprove();
  bindSearchTag();

  initSummernote();
  initCroppie();

  // Initialize overlayscrollbars last (non-blocking)
  initOverlayScrollbars();
}

export default initAdminPanel;

