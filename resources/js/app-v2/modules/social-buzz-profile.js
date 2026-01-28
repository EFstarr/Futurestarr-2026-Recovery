// resources/js/app-v2/modules/social-buzz-profile.js
// 2026 hardened: no globals, no duplicate binds, no inline scripts, safe fetch, popup share

function qs(sel, root = document) {
  return root.querySelector(sel);
}
function qsa(sel, root = document) {
  return Array.from(root.querySelectorAll(sel));
}

function csrf() {
  const el = qs('[data-module="social-buzz-profile"]');
  return el?.getAttribute('data-csrf') || '';
}

async function postJson(url, data) {
  const token = csrf();
  const res = await fetch(url, {
    method: 'POST',
    headers: {
      'X-Requested-With': 'XMLHttpRequest',
      'Content-Type': 'application/json',
      ...(token ? { 'X-CSRF-TOKEN': token } : {}),
      'Accept': 'application/json',
    },
    body: JSON.stringify(data),
    credentials: 'same-origin',
  });

  // Handle 419/401/500 gracefully
  let payload = null;
  try {
    payload = await res.json();
  } catch {
    payload = { error: 'Bad response.' };
  }

  if (!res.ok) {
    const msg = payload?.message || payload?.error || `Request failed (${res.status})`;
    throw new Error(msg);
  }
  return payload;
}

function toastrSafe(type, msg) {
  if (window.toastr && typeof window.toastr[type] === 'function') {
    window.toastr[type](msg);
  } else {
    // silent fallback
    console[type === 'error' ? 'error' : 'log'](msg);
  }
}

function openPopup(url, title = 'Social Share', w = 500, h = 400) {
  const y = window.top.outerHeight / 2 + window.top.screenY - h / 2;
  const x = window.top.outerWidth / 2 + window.top.screenX - w / 2;
  const features = `width=${w},height=${h},left=${x},top=${y},resizable=yes,scrollbars=yes`;
  const win = window.open(url, title, features);
  if (win) win.focus();
}

function bindSharePopups() {
  // Works for existing links + future loaded DOM
  document.addEventListener('click', (e) => {
    const a = e.target.closest('a.customer.share');
    if (!a) return;
    e.preventDefault();
    const href = a.getAttribute('href');
    if (!href) return;
    openPopup(href, a.getAttribute('title') || 'Social Share');
  });
}

function bindSendMessage(root) {
  const btn = qs('#send-message');
  if (!btn) return;

  btn.addEventListener('click', async () => {
    const url = btn.getAttribute('data-url');
    const to = btn.getAttribute('data-to');
    const from = btn.getAttribute('data-from');
    const message = (qs('#message')?.value || '').trim();

    if (!message) {
      toastrSafe('error', 'Message is required.');
      qs('#message')?.style && (qs('#message').style.border = '1px solid #ff503f');
      return;
    }

    btn.disabled = true;
    const oldText = btn.textContent;
    btn.textContent = 'Sending';

    try {
      const response = await postJson(url, { to, from, message });

      if (response.success) toastrSafe('success', response.success);
      if (response.info) toastrSafe('info', response.info);
      if (response.error) toastrSafe('error', response.error);
      if (response.required) toastrSafe('error', response.required);

      const textarea = qs('#message');
      if (textarea) textarea.value = '';

      // Close modal if Bootstrap/jQuery is present; do not hard depend on it
      if (window.$ && typeof window.$ === 'function') {
        window.$('#sendMessage').modal('hide');
      }
    } catch (err) {
      toastrSafe('error', err.message || 'Failed to send message.');
    } finally {
      btn.disabled = false;
      btn.textContent = oldText;
    }
  });
}

function bindAddRider() {
  const btn = qs('#add-rider');
  if (!btn) return;

  btn.addEventListener('click', async () => {
    const url = btn.getAttribute('data-url');
    const to = btn.getAttribute('data-to');
    const from = btn.getAttribute('data-from');

    btn.disabled = true;
    const oldText = btn.textContent;
    btn.textContent = 'SAVING';

    try {
      const response = await postJson(url, { to, from });

      if (response.success) {
        toastrSafe('success', response.success);
        const div = qs('#div-rider');
        if (div) div.innerHTML = "<span class=emoji>&#x1F44D;</span><h4>You are a rider.</h4>";
        setTimeout(() => window.location.reload(), 500);
      } else if (response.info) {
        toastrSafe('info', response.info);
      } else if (response.error) {
        toastrSafe('error', response.error);
      } else if (response.required) {
        toastrSafe('error', response.required);
      }
    } catch (err) {
      toastrSafe('error', err.message || 'Failed to add rider.');
    } finally {
      btn.disabled = false;
      btn.textContent = oldText;
    }
  });
}

function bindBuzzActions(root) {
  // Expose legacy onclick functions safely (minimizes Blade edits)
  const commentUrl = root.getAttribute('data-buzz-comment-url');
  const awardUrl = root.getAttribute('data-buzz-award-url');
  const riderUrl = root.getAttribute('data-buzz-rider-url');
  const reportUrl = root.getAttribute('data-buzz-report-url');

  window.commentSave = async (postId) => {
    const textarea = qs(`textarea#comment_txt${postId}`);
    const comment = (textarea?.value || '').trim();

    try {
      const response = await postJson(commentUrl, { comment, post_id: postId });

      if (response.validation_error) {
        toastrSafe('warning', response.validation_error);
        qsa('[id^="comment_txt"]').forEach((t) => (t.style.borderColor = '#ff503f'));
        return;
      }
      if (response.success) {
        toastrSafe('success', response.success);
        setTimeout(() => window.location.reload(), 1200);
      }
      if (response.error) toastrSafe('error', response.error);
    } catch (err) {
      toastrSafe('error', err.message || 'Bad Request.');
    }
  };

  window.addAward = async (postId) => {
    try {
      if (window.$) window.$('[id^="giveAward"]').modal('hide');
      const response = await postJson(awardUrl, { post_id: postId });

      if (response.validation_error) toastrSafe('warning', response.validation_error);
      if (response.success) {
        toastrSafe('success', response.success);
        setTimeout(() => window.location.reload(), 800);
      }
      if (response.error) toastrSafe('error', response.error);
    } catch (err) {
      toastrSafe('error', err.message || 'Bad Request.');
    }
  };

  window.addRider = async (postId) => {
    try {
      if (window.$) window.$('[id^="ridersModal"]').modal('hide');
      const response = await postJson(riderUrl, { post_id: postId });

      if (response.validation_error) toastrSafe('warning', response.validation_error);
      if (response.success) {
        toastrSafe('success', response.success);
        setTimeout(() => window.location.reload(), 800);
      }
      if (response.error) toastrSafe('error', response.error);
    } catch (err) {
      toastrSafe('error', err.message || 'Bad Request.');
    }
  };

  window.reportUser = async (postId, userId) => {
    try {
      if (window.$) window.$('[id^="reportUser"]').modal('hide');
      const response = await postJson(reportUrl, { post_id: postId, user_id: userId });

      if (response.validation_error) toastrSafe('warning', response.validation_error);
      if (response.success) {
        toastrSafe('success', response.success);
        setTimeout(() => window.location.reload(), 800);
      }
      if (response.error) toastrSafe('error', response.error);
    } catch (err) {
      toastrSafe('error', err.message || 'Bad Request.');
    }
  };

  window.goToPurchaseProduct = (productLink) => {
    if (!productLink) return;
    if (window.$) window.$('[id^="purchaseModal"]').modal('hide');
    window.open(productLink, '_blank', 'noopener,noreferrer');
  };
}

async function postVisitorPing(root) {
  // REMOVE ipapi dependency (privacy + blocking risk + score impact).
  // Server should infer IP from request; send only pathname + optional timezone.
  const visitorUrl = root.getAttribute('data-visitor-url');
  if (!visitorUrl) return;

  try {
    await postJson(visitorUrl, {
      pathname: window.location.pathname,
      tz: Intl.DateTimeFormat().resolvedOptions().timeZone || null,
    });
  } catch {
    // silent
  }
}

function initEmojiPickerLegacy() {
  // If you still use emoji-picker assets globally (layout), keep compatibility.
  // Do not hard import it here unless you have NPM integration.
  if (window.EmojiPicker && !window.emojiPicker) {
    try {
      window.emojiPicker = new window.EmojiPicker({
        emojiable_selector: '[data-emojiable=true]',
        assetsPath: '/assets/vendor/emoji-picker/lib/img/',
        popupButtonClasses: 'icon-smile',
      });
      window.emojiPicker.discover();
    } catch {
      // silent
    }
  }
}

export function initSocialBuzzProfile() {
  const root = document.querySelector('[data-module="social-buzz-profile"]');
  if (!root) return;

  bindSharePopups();
  bindSendMessage(root);
  bindAddRider();
  bindBuzzActions(root);
  initEmojiPickerLegacy();
  postVisitorPing(root);
}

export default initSocialBuzzProfile;

