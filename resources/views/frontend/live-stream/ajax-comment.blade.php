{{-- ========= 2026 COMMENTS / LIVE FEED (SCALABLE UI) =========
  Goals:
  - Modern “social feed” layout (cards, spacing, dark/light safe)
  - LiveStream-style updates (new comments appended, “new” badge)
  - AI-image friendly avatars (fallbacks + lazy loading)
  - Security hardening (escape output, avoid inline styles)
  - Performance for large volumes (pagination/virtualization hooks + minimal DOM)
  Notes:
  - Keep $view_comment as-is (server should paginate/limit: e.g. 20-50 per page).
  - For true “millions”, do NOT render all at once; stream/paginate.
============================================================== --}}

<style>
  :root{
    --fs-bg:#0a0b1a;
    --fs-card:#11132a;
    --fs-border:rgba(255,255,255,.10);
    --fs-text:#ffffff;
    --fs-muted:rgba(255,255,255,.72);
    --fs-accent:#ff503f;
    --fs-radius:16px;
  }

  .fs-comments-wrap{
    margin: 0 auto;
    max-width: 980px;
  }

  .fs-feed-header{
    display:flex;
    align-items:flex-end;
    justify-content:space-between;
    gap:12px;
    margin: 14px 0 12px;
  }
  .fs-feed-title{
    margin:0;
    font-weight: 900;
    letter-spacing: -.2px;
    line-height: 1.1;
  }
  .fs-feed-sub{
    margin: 4px 0 0;
    color: var(--fs-muted);
    font-size: 13px;
  }

  .fs-live-pill{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding: 8px 12px;
    border-radius: 999px;
    border: 1px solid var(--fs-border);
    background: rgba(255,255,255,.06);
    color: var(--fs-text);
    font-size: 12px;
    font-weight: 800;
    letter-spacing:.3px;
    text-transform: uppercase;
    white-space: nowrap;
  }
  .fs-live-dot{
    width:8px;height:8px;border-radius:50%;
    background: var(--fs-accent);
    box-shadow: 0 0 0 6px rgba(255,80,63,.18);
    animation: fsPulse 1.5s infinite ease-in-out;
  }
  @keyframes fsPulse {
    0%{ transform:scale(.9); opacity:.8; }
    50%{ transform:scale(1.05); opacity:1; }
    100%{ transform:scale(.9); opacity:.8; }
  }

  .fs-comments{
    display:flex;
    flex-direction:column;
    gap: 10px;
  }

  .fs-comment-card{
    display:flex;
    gap: 12px;
    padding: 14px;
    border-radius: var(--fs-radius);
    border: 1px solid var(--fs-border);
    background:
      radial-gradient(900px 160px at 0% 0%, rgba(138,92,255,.18), transparent 60%),
      radial-gradient(900px 160px at 100% 0%, rgba(255,80,63,.14), transparent 60%),
      rgba(255,255,255,.04);
    backdrop-filter: blur(8px);
  }

  .fs-avatar{
    width: 44px;
    height: 44px;
    border-radius: 999px;
    object-fit: cover;
    border: 1px solid rgba(255,255,255,.14);
    flex: 0 0 auto;
    background: rgba(255,255,255,.08);
  }

  .fs-comment-body{
    flex:1 1 auto;
    min-width: 0;
  }
  .fs-comment-top{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap: 10px;
    margin-bottom: 4px;
  }
  .fs-user{
    font-weight: 900;
    color: var(--fs-text);
    font-size: 13px;
    overflow:hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    max-width: 60%;
  }
  .fs-meta{
    display:flex;
    align-items:center;
    gap: 8px;
    color: var(--fs-muted);
    font-size: 12px;
    white-space: nowrap;
  }
  .fs-badge-new{
    display:none;
    padding: 4px 8px;
    border-radius: 999px;
    background: rgba(255,80,63,.18);
    color: #fff;
    border: 1px solid rgba(255,80,63,.35);
    font-weight: 900;
    text-transform: uppercase;
    letter-spacing:.25px;
    font-size: 10px;
  }
  .fs-badge-new.show{ display:inline-flex; }

  .fs-comment-text{
    color: rgba(255,255,255,.86);
    font-size: 13px;
    line-height: 1.55;
    margin: 0;
    word-break: break-word;
  }

  /* Light mode safety if your layout is white */
  .fs-comments-light .fs-comment-card{
    background: #fff;
    border-color:#eee;
  }
  .fs-comments-light .fs-user{ color:#111; }
  .fs-comments-light .fs-comment-text{ color:#333; }
  .fs-comments-light .fs-meta{ color:#777; }
  .fs-comments-light .fs-live-pill{
    color:#111; background:#fff; border-color:#eee;
  }
  .fs-comments-light .fs-live-dot{ box-shadow: 0 0 0 6px rgba(255,80,63,.10); }

  /* Skeleton (optional when live loading) */
  .fs-skeleton{
    display:none;
    border-radius: var(--fs-radius);
    border: 1px solid var(--fs-border);
    padding: 14px;
    background: rgba(255,255,255,.03);
  }
  .fs-skeleton.show{ display:block; }
  .fs-skel-line{
    height: 10px;
    border-radius: 999px;
    background: rgba(255,255,255,.08);
    margin: 8px 0;
    overflow:hidden;
    position:relative;
  }
  .fs-skel-line::after{
    content:"";
    position:absolute; top:0; left:-40%;
    height:100%; width:40%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,.14), transparent);
    animation: fsShimmer 1.2s infinite;
  }
  @keyframes fsShimmer {
    0%{ left:-40%; }
    100%{ left:120%; }
  }
</style>

@php
  // Toggle if your page is light background:
  // $lightMode = true;
  $lightMode = $lightMode ?? false;

  // Fallback avatar (AI/brand friendly placeholder)
  $fallbackAvatar = asset('assets/images/buyer/b-acount.png');
@endphp

<div class="fs-comments-wrap {{ $lightMode ? 'fs-comments-light' : '' }}">
  <div class="fs-feed-header">
    <div>
      <h3 class="fs-feed-title">Live Comments</h3>
      <p class="fs-feed-sub">Real-time reactions and feedback (optimized for high-volume streams).</p>
    </div>

    {{-- LiveStream indicator (UI only; JS below can wire updates) --}}
    <div class="fs-live-pill" title="Live updates">
      <span class="fs-live-dot" aria-hidden="true"></span>
      Live
    </div>
  </div>

  {{-- Optional skeleton while live fetching --}}
  <div class="fs-skeleton" id="fsCommentSkeleton">
    <div class="fs-skel-line" style="width:35%"></div>
    <div class="fs-skel-line" style="width:85%"></div>
    <div class="fs-skel-line" style="width:65%"></div>
  </div>

  <div class="fs-comments" id="fsCommentsFeed">
    @forelse($view_comment as $view_comm)
      @php
        // Defensive avatar path
        $avatar = !empty($view_comm->profile_pic) ? asset($view_comm->profile_pic) : $fallbackAvatar;

        // If you have created_at available, format it; otherwise remove gracefully
        $createdAt = isset($view_comm->created_at) ? \Carbon\Carbon::parse($view_comm->created_at)->diffForHumans() : null;

        // Unique identifier for live de-dupe (prefer id if exists)
        $cid = $view_comm->id ?? (md5(($view_comm->username ?? '').'|'.($view_comm->comment ?? '').'|'.($createdAt ?? '')));
      @endphp

      <article class="fs-comment-card" data-comment-id="{{ $cid }}">
        <img
          class="fs-avatar"
          src="{{ $avatar }}"
          alt="{{ e($view_comm->username ?? 'User') }}"
          loading="lazy"
          decoding="async"
          onerror="this.onerror=null;this.src='{{ $fallbackAvatar }}';"
        >

        <div class="fs-comment-body">
          <div class="fs-comment-top">
            <div class="fs-user" title="{{ e($view_comm->username ?? '') }}">
              {{ e($view_comm->username ?? 'User') }}
            </div>

            <div class="fs-meta">
              @if($createdAt)
                <span>{{ $createdAt }}</span>
              @endif
              <span class="fs-badge-new" aria-hidden="true">New</span>
            </div>
          </div>

          <p class="fs-comment-text">
            {{ e($view_comm->comment ?? '') }}
          </p>
        </div>
      </article>
    @empty
      <div class="fs-comment-card">
        <div class="fs-comment-body">
          <div class="fs-comment-top">
            <div class="fs-user">No comments yet</div>
          </div>
          <p class="fs-comment-text">Be the first to leave feedback.</p>
        </div>
      </div>
    @endforelse
  </div>

  {{-- Pagination hook (recommended for scale). If you paginate $view_comment, enable this: --}}
  {{-- <div style="margin-top:14px;">{{ $view_comment->links() }}</div> --}}
</div>

<script>
/**
 * ========= 2026 LIVE COMMENTS HOOK =========
 * This is a lightweight client hook.
 * For real scale:
 * - Use WebSockets (Laravel Echo + Pusher/Ably) OR SSE endpoint.
 * - Never poll every second at millions scale.
 * - Server should return only new comments since last_id/last_ts.
 *
 * Below supports:
 * - appendComment(payload) to insert new comments
 * - optional polling demo (disabled by default)
 */
(function () {
  const feed = document.getElementById('fsCommentsFeed');
  if (!feed) return;

  const fallbackAvatar = @json(asset('assets/images/buyer/b-acount.png'));
  const skeleton = document.getElementById('fsCommentSkeleton');

  // De-dupe by data-comment-id
  function hasComment(id){
    return !!feed.querySelector('[data-comment-id="'+ CSS.escape(String(id)) +'"]');
  }

  function esc(s){
    return String(s ?? '')
      .replaceAll('&','&amp;')
      .replaceAll('<','&lt;')
      .replaceAll('>','&gt;')
      .replaceAll('"','&quot;')
      .replaceAll("'","&#039;");
  }

  // Public: call this when you receive a new comment from WS/SSE
  window.appendComment = function (payload) {
    // payload: { id, username, comment, profile_pic_url, created_human }
    const id = payload?.id ?? (Date.now() + '-' + Math.random().toString(16).slice(2));
    if (hasComment(id)) return;

    const username = payload?.username ?? 'User';
    const comment = payload?.comment ?? '';
    const created = payload?.created_human ?? 'just now';
    const avatar = payload?.profile_pic_url || fallbackAvatar;

    const html = `
      <article class="fs-comment-card" data-comment-id="${esc(id)}">
        <img class="fs-avatar" src="${esc(avatar)}" alt="${esc(username)}" loading="lazy" decoding="async"
             onerror="this.onerror=null;this.src='${esc(fallbackAvatar)}';">
        <div class="fs-comment-body">
          <div class="fs-comment-top">
            <div class="fs-user" title="${esc(username)}">${esc(username)}</div>
            <div class="fs-meta">
              <span>${esc(created)}</span>
              <span class="fs-badge-new show" aria-hidden="true">New</span>
            </div>
          </div>
          <p class="fs-comment-text">${esc(comment)}</p>
        </div>
      </article>
    `;

    feed.insertAdjacentHTML('afterbegin', html);

    // Remove “New” badge after a short time for cleanliness
    const el = feed.querySelector('[data-comment-id="'+ CSS.escape(String(id)) +'"] .fs-badge-new');
    if (el) setTimeout(() => el.classList.remove('show'), 3500);
  };

  // Optional: demo polling (DISABLED). Prefer WS/SSE.
  // Enable only if you have an endpoint that returns deltas: /api/comments?after_id=123
  const ENABLE_POLL = false;
  let lastId = null;

  async function poll(){
    try{
      if (skeleton) skeleton.classList.add('show');
      const url = lastId ? `/api/comments?after_id=${encodeURIComponent(lastId)}` : `/api/comments`;
      const res = await fetch(url, { headers: { 'Accept':'application/json' }});
      if (!res.ok) throw new Error('Bad response');
      const data = await res.json(); // { items: [...] }
      const items = data?.items || [];
      items.forEach(item => {
        window.appendComment({
          id: item.id,
          username: item.username,
          comment: item.comment,
          profile_pic_url: item.profile_pic_url,
          created_human: item.created_human
        });
      });
      if (items.length) lastId = items[0].id; // assuming newest-first
    } catch(e){
      // silent fail to avoid UI noise
    } finally{
      if (skeleton) skeleton.classList.remove('show');
      if (ENABLE_POLL) setTimeout(poll, 5000);
    }
  }

  if (ENABLE_POLL) poll();
})();
</script>
