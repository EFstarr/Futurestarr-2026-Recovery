// resources/js/app-v2/modules/talent-grid.js
// 2026 re-optimized: Vite + Inertia safe, no jQuery, idempotent boot, abortable fetch,
// concurrency-friendly (debounce + in-flight cancellation), tolerant response parsing,
// single WS session, sequential joins, safe re-init on Inertia navigations.

let _booted = false;
let _abortFilter = null;
let _abortLoadMore = null;
let _filterTimer = null;

let _ws = null;
let _peer = null;
let _currentUserId = null;

function safeJSON(text) {
  try { return JSON.parse(text); } catch { return null; }
}

async function postJSON(url, body, csrf, signal) {
  const res = await fetch(url, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': csrf,
      'X-Requested-With': 'XMLHttpRequest',
      'Accept': 'application/json, text/plain, */*',
    },
    body: JSON.stringify(body),
    credentials: 'same-origin',
    signal,
  });

  const rawText = await res.text();
  const json = safeJSON(rawText);

  // backend may return JSON OR HTML OR JSON with embedded HTML
  return json ?? { raw: rawText };
}

function getCfg() {
  return window.FS?.talentGrid?.config || null;
}

function $(sel, root = document) {
  return root.querySelector(sel);
}
function $all(sel, root = document) {
  return Array.from(root.querySelectorAll(sel));
}

// -----------------------------
// Read more toggles (delegated)
// -----------------------------
function bindReadMore() {
  document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-moreless]');
    if (!btn) return;

    const id = btn.getAttribute('data-target');
    const el = id ? document.getElementById(id) : null;
    if (!el) return;

    const isHidden = getComputedStyle(el).display === 'none';
    el.style.display = isHidden ? 'block' : 'none';
    btn.textContent = isHidden ? 'Read less' : 'Read more';
  });
}

// -----------------------------
// Filters + Load more (fetch)
// -----------------------------
function getFilters() {
  const price = $('#customRange1')?.value ?? null;

  const categories = $all('[id^="checkbox"]:checked')
    .map((el) => el.getAttribute('data-cat-id') || el.dataset.catId)
    .filter(Boolean);

  const stars = $all('[id^="star-check"]:checked')
    .map((el) => el.getAttribute('data-star') || el.dataset.star)
    .filter(Boolean);

  return { price, categories, stars };
}

function setLoading(show) {
  const loading = $('.loding');
  if (!loading) return;
  loading.style.display = show ? '' : 'none';
}

function debounceFilterRun(fn, wait = 200) {
  if (_filterTimer) window.clearTimeout(_filterTimer);
  _filterTimer = window.setTimeout(fn, wait);
}

async function runFilter(cfg) {
  const talentList = $('#talent_list');
  const pagination = $('.pagination');
  if (!talentList || !pagination) return;

  if (_abortFilter) _abortFilter.abort();
  _abortFilter = new AbortController();

  const { price, categories, stars } = getFilters();

  const data = await postJSON(
    cfg.routes.filter,
    { price, categories, stars },
    cfg.csrf,
    _abortFilter.signal
  ).catch(() => null);

  if (!data) return;

  // Keep existing backend keys
  if (data.talnets !== undefined) talentList.innerHTML = data.talnets;
  if (data.load_more !== undefined) pagination.innerHTML = data.load_more;

  // If backend returned raw HTML, don’t crash—just ignore.
}

function bindFilters(cfg) {
  document.addEventListener('change', (e) => {
    const t = e.target;
    if (!t) return;

    const id = String(t.id || '');
    if (id === 'customRange1' || id.startsWith('checkbox') || id.startsWith('star-check')) {
      debounceFilterRun(() => runFilter(cfg).catch(() => {}), 200);
    }
  });
}

async function runLoadMore(cfg, btn) {
  const talentList = $('#talent_list');
  const pagination = $('.pagination');
  if (!talentList || !pagination) return;

  if (_abortLoadMore) _abortLoadMore.abort();
  _abortLoadMore = new AbortController();

  const talentId = btn?.getAttribute('id');
  const { price, categories, stars } = getFilters();

  if (btn) btn.style.display = 'none';
  setLoading(true);

  const data = await postJSON(
    cfg.routes.loadMore,
    { price, categories, stars, talent_id: talentId },
    cfg.csrf,
    _abortLoadMore.signal
  ).catch(() => null);

  setLoading(false);

  // Remove old load-more buttons (backend returns fresh one)
  $all('.show_more').forEach((el) => el.remove());

  if (!data) return;

  if (data.talnets !== undefined) {
    talentList.insertAdjacentHTML('beforeend', data.talnets);
  }
  if (data.load_more !== undefined) {
    pagination.innerHTML = data.load_more;
  }
}

function bindLoadMore(cfg) {
  document.addEventListener('click', (e) => {
    const btn = e.target.closest('.show_more');
    if (!btn) return;
    runLoadMore(cfg, btn).catch(() => {});
  });
}

// ---------------------------------------
// Live previews (WebRTC viewer, 1 WS only)
// ---------------------------------------
function closePeer() {
  try { _peer?.close(); } catch {}
  _peer = null;
}

function closeWS() {
  try { _ws?.close(); } catch {}
  _ws = null;
}

function createPeer(videoEl, cfg) {
  const pc = new RTCPeerConnection({
    iceServers: [
      { urls: ['stun:stun.l.google.com:19302','stun:stun1.l.google.com:19302','stun:stun2.l.google.com:19302'] }
    ]
  });

  // Modern event
  pc.ontrack = (e) => {
    const stream = e.streams?.[0];
    if (!stream) return;
    videoEl.srcObject = stream;

    // optional UI hooks
    const poster = videoEl.closest('a')?.querySelector('.fs-live-poster');
    if (poster) poster.style.display = 'none';

    const badge =
      videoEl.closest('li')?.querySelector('.badge-danger') ||
      videoEl.closest('li')?.querySelector('.talent-live-badge');
    if (badge) badge.style.display = '';
  };

  // Back-compat (some older senders still trigger addstream)
  pc.onaddstream = (e) => {
    if (!e?.stream) return;
    videoEl.srcObject = e.stream;
  };

  pc.onicecandidate = (e) => {
    if (!e.candidate || !_ws || _ws.readyState !== WebSocket.OPEN) return;
    _ws.send(JSON.stringify({ type: 'send_candidate', candidate: e.candidate, username: _currentUserId }));
  };

  return pc;
}

async function handleWSMessage(event) {
  if (!_peer) return;

  let data;
  try { data = JSON.parse(event.data); } catch { return; }

  if (data.type === 'offer' && data.offer) {
    await _peer.setRemoteDescription(data.offer);
    const answer = await _peer.createAnswer();
    await _peer.setLocalDescription(answer);
    _ws?.send(JSON.stringify({ type: 'send_answer', answer, username: _currentUserId }));
  }

  if (data.type === 'candidate' && data.candidate) {
    try { await _peer.addIceCandidate(data.candidate); } catch {}
  }
}

async function bootLive(cfg) {
  const liveItems = $all('li[data-live="1"]');
  if (!liveItems.length) return;

  // Avoid duplicate WS sessions across Inertia navigations
  if (_ws && (_ws.readyState === WebSocket.OPEN || _ws.readyState === WebSocket.CONNECTING)) return;

  _ws = new WebSocket(cfg.wsUrl);

  _ws.addEventListener('message', (event) => {
    handleWSMessage(event).catch(() => {});
  });

  _ws.addEventListener('close', () => {
    closePeer();
    _ws = null;
  });

  _ws.addEventListener('open', async () => {
    // sequential joins (server expects one username at a time)
    for (const item of liveItems) {
      const videoEl = item.querySelector('video.fs-remote-video');
      const userId = item.getAttribute('data-user-id');

      if (!videoEl || !userId) continue;

      _currentUserId = userId;

      // ensure correct visibility
      const poster = item.querySelector('.fs-live-poster');
      if (poster) poster.style.display = '';
      const badge =
        item.querySelector('.badge-danger') ||
        item.querySelector('.talent-live-badge');
      if (badge) badge.style.display = 'none';

      closePeer();
      _peer = createPeer(videoEl, cfg);

      _ws.send(JSON.stringify({ type: 'join_call', username: _currentUserId }));

      // small spacing avoids bursts
      await new Promise((r) => setTimeout(r, 150));
    }
  });
}

// ---------------------------------------
// Public init (idempotent)
// ---------------------------------------
export function initTalentGrid() {
  const cfg = getCfg();
  if (!cfg) return;

  // Allow re-init on Inertia navigations, but prevent double event listeners.
  if (_booted) return;
  _booted = true;

  bindReadMore();
  bindFilters(cfg);
  bindLoadMore(cfg);

  // Live streams boot only if live items exist.
  bootLive(cfg).catch(() => {});
}

// Optional: allow manual teardown if you wire it to Inertia events
export function destroyTalentGrid() {
  if (_abortFilter) _abortFilter.abort();
  if (_abortLoadMore) _abortLoadMore.abort();
  _abortFilter = null;
  _abortLoadMore = null;

  closePeer();
  closeWS();

  _booted = false;
}
