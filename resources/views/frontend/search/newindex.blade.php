@extends('layouts.talent')

@section('content')
@php
  $isAuthed = Auth::check();
  $heroBg = asset('assets/images/star-search/bg.jpg');

  // Optional AI hero override (add later in DB)
  // $heroBg = !empty($aiHeroUrl) ? $aiHeroUrl : $heroBg;

  // Curated category cards (swap to dynamic later)
  $featured = [
    ['title' => 'Actors', 'img' => asset('assets/images/Layer 8.png'), 'slug' => 'actors'],
    ['title' => 'Musicians', 'img' => asset('assets/images/Layer 3.png'), 'slug' => 'musicians'],
    ['title' => 'Models', 'img' => asset('assets/images/model.jpeg'), 'slug' => 'models'],
    ['title' => 'Authors', 'img' => asset('assets/images/Layer 5.png'), 'slug' => 'authors'],
    ['title' => 'Teachers', 'img' => asset('assets/images/Layer 7.png'), 'slug' => 'teachers'],
  ];
@endphp

@vite([
  'resources/css/pages/public-profile.css',
  'resources/js/pages/public-profile.js'
])

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Play:wght@700&family=Rowdies&display=swap" rel="stylesheet">

<style>
  /* 2026: keep most styling in resources/css; minimal local glue here */
  :root{
    --fs-bg:#07070A;
    --fs-card: rgba(0,0,0,.45);
    --fs-border: rgba(255,255,255,.14);
    --fs-text: rgba(255,255,255,.92);
    --fs-muted: rgba(255,255,255,.72);
    --fs-accent: #ff214f;
    --fs-accent2: #f9d423;
  }

  .star-search nav.navbar.navbar-inverse.fixed-top { background-color: rgba(0,0,0,.9) !important; }

  .fs-hero {
    min-height: 92vh;
    display:flex;
    align-items:center;
    justify-content:center;
    background: url('{{ $heroBg }}') center/cover no-repeat;
    position:relative;
    padding: 28px 0;
  }
  .fs-hero::before{
    content:"";
    position:absolute; inset:0;
    background: radial-gradient(60% 60% at 50% 40%, rgba(0,0,0,.35), rgba(0,0,0,.85));
  }
  .fs-hero__card{
    position:relative;
    z-index:2;
    width:min(760px, calc(100% - 24px));
    background: var(--fs-card);
    border: 1px solid var(--fs-border);
    border-radius: 18px;
    padding: 28px 18px;
    text-align:center;
    backdrop-filter: blur(10px);
  }
  @media(min-width:992px){
    .fs-hero__card{ padding: 38px 34px; }
  }

  .fs-brand{
    font-family: 'Rowdies', system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
    letter-spacing: 2px;
    font-size: 42px;
    color: #fff;
    margin: 0;
  }
  .fs-sub{
    margin: 8px 0 0;
    color: var(--fs-muted);
    text-transform: uppercase;
    letter-spacing: 2px;
    font-weight: 700;
    font-size: 14px;
  }
  .fs-tagline{
    margin-top: 14px;
    color: var(--fs-text);
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 800;
  }

  .fs-search {
    margin-top: 18px;
    position: relative;
    width: 100%;
    display:flex;
    justify-content:center;
  }
  .fs-search__wrap{
    width:min(560px, 100%);
    position:relative;
  }
  .fs-search input{
    width:100%;
    padding: 12px 46px 12px 16px;
    border-radius: 999px;
    border: 1px solid rgba(255,255,255,.14);
    outline: none;
    background: rgba(255,255,255,.92);
    color: #111;
    font-weight: 700;
  }
  .fs-search input::placeholder{ color:#111; opacity:.85; font-weight:800; }
  .fs-search__icon{
    position:absolute;
    right: 6px;
    top: 50%;
    transform: translateY(-50%);
    width: 40px;
    height: 40px;
    border-radius: 999px;
    border: none;
    background: var(--fs-accent2);
    color: #4a3629;
    display:inline-flex;
    align-items:center;
    justify-content:center;
  }

  /* Results dropdown */
  .fs-results{
    position:absolute;
    top: calc(100% + 8px);
    left: 0;
    right: 0;
    background:#fff;
    border: 1px solid rgba(0,0,0,.12);
    border-radius: 14px;
    overflow:hidden;
    max-height: 320px;
    overflow-y:auto;
    z-index: 1000;
    display:none;
    box-shadow: 0 18px 50px rgba(0,0,0,.24);
  }
  .fs-results.is-open{ display:block; }
  .fs-results__item{
    display:flex;
    align-items:center;
    gap: 12px;
    padding: 10px 12px;
    cursor:pointer;
    border-bottom: 1px solid rgba(0,0,0,.06);
  }
  .fs-results__item:hover{ background:#f6f6f7; }
  .fs-results__item:last-child{ border-bottom:none; }

  /* Featured cards */
  .fs-featured{
    background: #0b0b10;
    padding: 28px 0 40px;
  }
  .fs-featured__grid{
    display:grid;
    grid-template-columns: repeat(1, minmax(0,1fr));
    gap: 14px;
    justify-items:center;
  }
  @media(min-width:768px){
    .fs-featured__grid{ grid-template-columns: repeat(5, minmax(0,1fr)); gap: 16px; }
  }
  .fs-tile{
    width: 100%;
    max-width: 240px;
    border-radius: 16px;
    overflow:hidden;
    border: 1px solid rgba(255,255,255,.10);
    background: #12121a;
    transition: transform .18s ease, box-shadow .18s ease;
  }
  .fs-tile:hover{
    transform: translateY(-6px);
    box-shadow: 0 18px 40px rgba(0,0,0,.35);
  }
  .fs-tile__img{
    height: 150px;
    width: 100%;
    object-fit: cover;
    display:block;
  }
  .fs-tile__body{
    padding: 12px 12px 14px;
    text-align:center;
  }
  .fs-tile__title{
    color:#fff;
    text-transform: uppercase;
    letter-spacing: 2px;
    font-size: 11px;
    font-weight: 900;
    margin: 0 0 10px;
  }
  .fs-tile__btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap: 8px;
    border-radius: 999px;
    padding: 8px 12px;
    border: 1px solid rgba(255,255,255,.16);
    background: transparent;
    color: rgba(255,255,255,.92);
    font-weight: 800;
    font-size: 12px;
    text-decoration:none;
  }
  .fs-tile__btn:hover{
    background: rgba(255,255,255,.06);
    color:#fff;
    text-decoration:none;
  }

  .scroll-top-arrow{ z-index: 50; }

  @media (max-width: 768px) {
    .footer .col-sm-3 { width: 100%; flex: 0 0 54%; max-width: 100%; }
    .footer .row { display:flex; flex-wrap:wrap; }
  }
</style>

{{-- HERO SEARCH --}}
<section class="fs-hero" aria-label="Starr Search">
  <div class="fs-hero__card">
    <h1 class="fs-brand">STARR</h1>
    <div class="fs-sub">Search</div>

    <div class="fs-search" data-fs-search
         data-search-url="{{ route('search.index') }}"
         data-auth="{{ $isAuthed ? 1 : 0 }}">
      <div class="fs-search__wrap">
        <input id="fsSearchInput" name="name" placeholder="Search creators, categories, products…" type="text" autocomplete="off" />
        <button class="fs-search__icon" type="button" aria-label="Search">
          <i class="fa fa-search" aria-hidden="true"></i>
        </button>

        {{-- Results injected by JS --}}
        <div id="fsSearchResults" class="fs-results" role="listbox" aria-label="Search results"></div>
      </div>
    </div>

    <div class="fs-tagline">The ultimate talent marketplace</div>

    {{-- Conversion actions (mass signups) --}}
    <div class="mt-3 d-flex justify-content-center flex-wrap" style="gap:10px;">
      @if($isAuthed)
        <a href="{{ route('talent.index') }}" class="fs-tile__btn" style="border-color: rgba(255,255,255,.22);">
          <i class="fa fa-shopping-cart" aria-hidden="true"></i>
          Buy talent
        </a>
        <a href="{{ route('seller.index') }}" class="fs-tile__btn" style="border-color: rgba(255,255,255,.22);">
          <i class="fa fa-plus-circle" aria-hidden="true"></i>
          Sell talent
        </a>
      @else
        <button type="button" class="fs-tile__btn" data-toggle="modal" data-target="#register_my_model">
          <i class="fa fa-user-plus" aria-hidden="true"></i>
          Join free
        </button>
        <button type="button" class="fs-tile__btn" data-toggle="modal" data-target="#register_my_model">
          <i class="fa fa-shopping-cart" aria-hidden="true"></i>
          Buy talent
        </button>
      @endif
    </div>

    {{-- Live + AI cues (kept lightweight; real implementation ties to your livestream + AI pipeline) --}}
    <div class="mt-3" style="color: var(--fs-muted); font-weight:700; font-size: 13px;">
      LiveStream-ready • AI visuals optional • Digital products at scale
    </div>
  </div>
</section>

{{-- FEATURED CATEGORIES --}}
<section class="fs-featured" aria-label="Featured categories">
  <div class="container">
    <div class="text-center mb-4">
      <h2 style="color:#fff; font-weight:900; letter-spacing:.4px; margin:0;">Explore categories</h2>
      <div style="color:rgba(255,255,255,.70); font-weight:700; margin-top:6px;">
        Fast entry points designed for conversion
      </div>
    </div>

    <div class="fs-featured__grid">
      @foreach($featured as $item)
        <div class="fs-tile">
          <img class="fs-tile__img" src="{{ $item['img'] }}" alt="{{ $item['title'] }}" loading="lazy">
          <div class="fs-tile__body">
            <div class="fs-tile__title">{{ $item['title'] }}</div>

            {{-- Use your existing category route if different; this is a safe default pattern --}}
            <a class="fs-tile__btn" href="{{ route('search.index', $item['slug']) }}">
              View
              <i class="fa fa-arrow-right" aria-hidden="true"></i>
            </a>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

<a class="scroll-top-arrow" href="javascript:void(0);" style="display:inline;">
  <i class="ti-arrow-up"></i>
</a>

{{-- Buy Your Talent Modal --}}
<div class="modal-ask-to-login fade" id="askToJoinAsBuyer" role="dialog">
  <div class="modal-dialog">
    <form>
      <div class="ask-to-login">
        <div class="modal-body">
          <h3 class="ask-register">
            To use this feature please register as Buyer or Seller.
            <br />
            <small>By clicking Register, you will be logged out from your current account.</small>
          </h3>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-danger" data-dismiss="modal">REGISTER</button>
          <button type="button" class="btn btn-default btn-d" data-dismiss="modal">CANCEL</button>
        </div>
      </div>
    </form>
  </div>
</div>

{{-- Ask to Login Modal --}}
<div class="modal-ask-to-login fade" id="askToLogin" role="dialog">
  <div class="modal-dialog">
    <form>
      <div class="ask-to-login">
        <div class="modal-body">
          <div class="form-group text-spinner">
            <h3 class="deleteConfirmation">Please login to use this feature!</h3>
            <i class="fa fa-circle-o-notch fa-spin"></i>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>

@endsection

@section('javascript')
<script>
/**
 * 2026: no jQuery. This page does:
 * - Search dropdown UI (results populated by a JSON endpoint you implement)
 * - Infinite scroll hook (keeps your existing server HTML append contract)
 *
 * IMPORTANT:
 * For best performance at scale, create a JSON search endpoint for typeahead:
 *   GET /starr/suggest?q=...
 * returning [{label, url, type, thumb}]
 */

(function () {
  const qs = (s, r=document) => r.querySelector(s);

  // ---------- Typeahead (UI only; wire to your endpoint) ----------
  const input = qs('#fsSearchInput');
  const results = qs('#fsSearchResults');
  const wrap = input ? input.closest('[data-fs-search]') : null;

  function closeResults() {
    if (results) results.classList.remove('is-open');
    if (results) results.innerHTML = '';
  }

  function openResults() {
    if (results) results.classList.add('is-open');
  }

  function renderItems(items) {
    if (!results) return;
    if (!items || !items.length) { closeResults(); return; }

    results.innerHTML = items.map((it) => {
      const safeLabel = (it.label || '').replace(/</g,'&lt;').replace(/>/g,'&gt;');
      const thumb = it.thumb ? `<img src="${it.thumb}" alt="" style="width:34px;height:34px;border-radius:10px;object-fit:cover;">` : '';
      return `
        <div class="fs-results__item" data-url="${it.url || '#'}" role="option" tabindex="0">
          ${thumb}
          <div style="display:flex;flex-direction:column;gap:2px;">
            <div style="font-weight:900;color:#111;line-height:1.1;">${safeLabel}</div>
            ${it.type ? `<div style="font-size:12px;color:rgba(0,0,0,.60);font-weight:700;">${it.type}</div>` : ``}
          </div>
        </div>
      `;
    }).join('');

    openResults();
  }

  async function fetchSuggest(q) {
    // Replace with your real JSON endpoint for scale
    // Example:
    // const url = `/starr/suggest?q=${encodeURIComponent(q)}`;
    // const res = await fetch(url, { headers:{ 'Accept':'application/json' }});
    // return await res.json();

    // Fallback: no endpoint -> don't show dropdown
    return [];
  }

  let t = null;
  if (input && results) {
    input.addEventListener('input', () => {
      const q = (input.value || '').trim();
      if (t) clearTimeout(t);
      if (!q || q.length < 2) { closeResults(); return; }

      t = setTimeout(async () => {
        const items = await fetchSuggest(q).catch(() => []);
        renderItems(items);
      }, 180);
    });

    document.addEventListener('click', (e) => {
      if (!results.contains(e.target) && e.target !== input) closeResults();
    });

    results.addEventListener('click', (e) => {
      const row = e.target.closest('.fs-results__item');
      if (!row) return;
      const url = row.getAttribute('data-url');
      if (url) window.location.href = url;
    });

    input.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeResults();
    });
  }

  // ---------- Infinite scroll (keeps your existing server contract) ----------
  // This assumes you have:
  // - .post-id elements with id and data-even-odd
  // - .starr-search-area container to append response.messages (HTML)
  // If this page doesn’t have those elements, this does nothing.
  let scrollTimer = null;

  async function loadMoreData() {
    const last = document.querySelector('.post-id:last-of-type');
    const area = document.querySelector('.starr-search-area');
    if (!last || !area) return;

    const nearBottom = (window.scrollY + window.innerHeight) >= (document.documentElement.scrollHeight - 200);
    if (!nearBottom) return;

    const lastId = last.getAttribute('id');
    const ev = last.getAttribute('data-even-odd') || 'odd';
    if (!lastId) return;

    const urlBase = @json(route('search.index'));
    const url = `${urlBase}/${encodeURIComponent(lastId)}?event=${encodeURIComponent(ev)}`;

    try {
      const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' }});
      const data = await res.json().catch(() => null);
      if (data && data.state === 1 && data.messages) {
        const tmp = document.createElement('div');
        tmp.innerHTML = data.messages;
        while (tmp.firstChild) area.appendChild(tmp.firstChild);
      }
    } catch (err) {
      // silent fail
    }
  }

  window.addEventListener('scroll', () => {
    if (scrollTimer) clearTimeout(scrollTimer);
    scrollTimer = setTimeout(loadMoreData, 120);
  });

})();
</script>
@endsection
