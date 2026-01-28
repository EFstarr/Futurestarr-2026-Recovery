<!-- ============================================================
  2026 BUYER SIDEBAR — OPTIMIZED FOR CONVERSION + SCALE
  Goals:
  - Modern “dashboard” card UI (clean, fast, mobile-first)
  - Clear primary actions: Purchases, Messages, Edit Profile
  - Inbox preview with unread badge + presence dot
  - “AI-ready” banner/avatar slots (drop-in AI images later)
  - Avoid inline styles, reduce nested divs, accessible markup
============================================================ -->

<style>
  :root{
    --fs-bg:#07081a;
    --fs-card:#10122a;
    --fs-border:rgba(255,255,255,.12);
    --fs-text:#fff;
    --fs-muted:rgba(255,255,255,.72);
    --fs-accent:#ff503f;
    --fs-accent2:#8a5cff;
    --fs-radius:18px;
  }

  .fs-sidebar{position:sticky;top:90px;}
  .fs-panel{
    border-radius:var(--fs-radius);
    border:1px solid var(--fs-border);
    background:
      radial-gradient(900px 260px at 0% 0%, rgba(138,92,255,.14), transparent 60%),
      rgba(255,255,255,.04);
    box-shadow:0 18px 55px rgba(0,0,0,.28);
    overflow:hidden;
  }

  .fs-cover{
    position:relative;
    min-height:84px;
    background:
      linear-gradient(180deg, rgba(0,0,0,.15), rgba(0,0,0,.55)),
      url("{{ asset('assets/images/homepage-5-slider-img-2.jpg') }}") center/cover no-repeat;
  }
  /* AI cover swap: replace background image with AI-generated hero */
  .fs-cover:after{
    content:"";
    position:absolute;inset:0;
    background:
      radial-gradient(600px 220px at 18% 30%, rgba(255,80,63,.28), transparent 65%),
      radial-gradient(520px 200px at 85% 25%, rgba(138,92,255,.24), transparent 62%);
    pointer-events:none;
  }

  .fs-head{padding:12px 14px 14px;background:rgba(0,0,0,.28);border-bottom:1px solid var(--fs-border);position:relative;}
  .fs-title{margin:0;font-weight:950;letter-spacing:-.4px;color:#fff;font-size:16px;}
  .fs-sub{margin:3px 0 0;color:var(--fs-muted);font-size:12px;}

  .fs-profile{display:flex;gap:10px;align-items:center;margin-top:-24px;padding:0 14px 12px;}
  .fs-avatar{
    width:54px;height:54px;border-radius:999px;
    border:1px solid var(--fs-border);
    background:rgba(255,255,255,.06);
    overflow:hidden;flex:0 0 auto;
    box-shadow:0 10px 26px rgba(0,0,0,.35);
  }
  .fs-avatar img{width:100%;height:100%;object-fit:cover;display:block;}
  /* AI avatar swap: replace src with AI headshot, keep same container */

  .fs-identity{min-width:0}
  .fs-name{margin:0;font-weight:950;color:#fff;font-size:14px;line-height:1.15;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
  .fs-badges{display:flex;gap:8px;align-items:center;margin-top:6px;flex-wrap:wrap;}
  .fs-pill{
    display:inline-flex;align-items:center;gap:8px;
    padding:7px 10px;border-radius:999px;
    border:1px solid var(--fs-border);
    background:rgba(255,255,255,.06);
    font-size:12px;font-weight:900;color:#fff;
  }
  .fs-pill .dot{width:8px;height:8px;border-radius:50%;background:var(--fs-accent);}
  .fs-count{color:#fff;background:rgba(255,80,63,.22);border:1px solid rgba(255,80,63,.55);padding:1px 8px;border-radius:999px;font-size:12px;font-weight:950;}

  .fs-actions{display:grid;grid-template-columns:1fr 1fr;gap:10px;padding:12px 14px;border-top:1px solid rgba(255,255,255,.06);}
  .fs-btn{
    display:inline-flex;align-items:center;justify-content:center;gap:8px;
    padding:10px 12px;border-radius:14px;
    border:1px solid var(--fs-border);
    background:rgba(255,255,255,.06);
    color:#fff;font-weight:950;text-decoration:none;
    cursor:pointer;user-select:none;
  }
  .fs-btn.primary{border-color:rgba(255,80,63,.55);background:rgba(255,80,63,.18);}
  .fs-btn.full{grid-column:1 / -1;}
  .fs-btn:hover{filter:brightness(1.04);}

  .fs-inbox{padding:12px 14px 14px;border-top:1px solid rgba(255,255,255,.06);}
  .fs-inbox-head{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:10px;}
  .fs-inbox-head h5{margin:0;font-weight:950;color:#fff;font-size:13px;letter-spacing:.2px;text-transform:uppercase;}
  .fs-inbox-meta{display:flex;gap:8px;align-items:center;color:var(--fs-muted);font-size:12px;}
  .fs-divider{height:1px;background:rgba(255,255,255,.08);margin:10px 0;}

  .fs-thread{
    display:flex;gap:10px;align-items:center;
    border-radius:14px;border:1px solid rgba(255,255,255,.10);
    background:rgba(0,0,0,.24);
    padding:10px;
    text-decoration:none;color:#fff;
  }
  .fs-thread:hover{background:rgba(255,255,255,.06);}
  .fs-thread-pic{
    width:42px;height:42px;border-radius:999px;border:1px solid var(--fs-border);
    overflow:hidden;background:rgba(255,255,255,.06);flex:0 0 auto;position:relative;
  }
  .fs-thread-pic img{width:100%;height:100%;object-fit:cover;display:block;}
  .fs-online{
    position:absolute;right:2px;bottom:2px;width:10px;height:10px;border-radius:50%;
    background:#2ee59d;border:2px solid rgba(0,0,0,.55);
  }

  .fs-thread-body{min-width:0;flex:1 1 auto;}
  .fs-thread-top{display:flex;gap:8px;align-items:center;justify-content:space-between;}
  .fs-thread-name{margin:0;font-weight:950;font-size:13px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
  .fs-thread-unread{margin-left:8px;}
  .fs-thread-snippet{margin:4px 0 0;color:var(--fs-muted);font-size:12px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:230px;}

  @media (max-width: 991px){
    .fs-sidebar{position:static;top:auto;}
    .fs-thread-snippet{max-width:100%;}
  }
</style>

<aside class="fs-sidebar" aria-label="Buyer sidebar">
  <div class="fs-panel">
    <div class="fs-cover" aria-hidden="true"></div>

    <div class="fs-head">
      <h3 class="fs-title">Buyer Dashboard</h3>
      <p class="fs-sub">Your purchases, inbox, and profile in one place.</p>
    </div>

    <div class="fs-profile">
      <div class="fs-avatar">
        <!-- AI avatar ready: swap to user AI headshot -->
        <img src="{{ asset('assets/images/profile.png') }}"
             alt="Profile photo"
             onerror="this.onerror=null;this.src='{{ asset('assets/images/profile.png') }}';">
      </div>

      <div class="fs-identity">
        <p class="fs-name">Test Last</p>

        <div class="fs-badges">
          <span class="fs-pill" title="Purchases">
            <i class="fa fa-shopping-cart" aria-hidden="true"></i>
            Purchases <span class="fs-count">(1)</span>
          </span>

          <span class="fs-pill" title="Inbox">
            <span class="dot" aria-hidden="true"></span>
            Inbox <span class="fs-count">1</span>
          </span>
        </div>
      </div>
    </div>

    <!-- Primary actions (conversion-first) -->
    <div class="fs-actions">
      <a class="fs-btn primary" href="javascript:void(0);" aria-label="View purchases">
        <i class="fa fa-shopping-cart" aria-hidden="true"></i> Purchases
      </a>

      <a class="fs-btn" href="javascript:void(0);" aria-label="Open messages">
        <i class="fa fa-envelope" aria-hidden="true"></i> Messages
      </a>

      <a class="fs-btn full" href="javascript:void(0);" aria-label="Edit account">
        <i class="fa fa-user" aria-hidden="true"></i> Edit Account
      </a>
    </div>

    <!-- Inbox preview (fast path to engagement) -->
    <div class="fs-inbox">
      <div class="fs-inbox-head">
        <h5>Inbox</h5>
        <div class="fs-inbox-meta">
          <span>Unread</span> <span class="fs-count">(1)</span>
        </div>
      </div>

      <a class="fs-thread" href="javascript:void(0);" aria-label="Open thread with test test">
        <div class="fs-thread-pic">
          <img src="{{ asset('assets/images/profile.png') }}" alt="User photo"
               onerror="this.onerror=null;this.src='{{ asset('assets/images/profile.png') }}';">
          <!-- online indicator (toggle with backend presence) -->
          <span class="fs-online" aria-hidden="true"></span>
        </div>

        <div class="fs-thread-body">
          <div class="fs-thread-top">
            <p class="fs-thread-name">test test <span class="fs-thread-unread fs-count">(7)</span></p>
            <span class="fs-count" title="New">1</span>
          </div>
          <p class="fs-thread-snippet">tetsetset..</p>
        </div>
      </a>

      <div class="fs-divider"></div>

      <!-- Growth CTA slot (mass signups & sales) -->
      <a class="fs-btn full primary" href="javascript:void(0);" aria-label="Start selling digital products">
        <i class="fa fa-bolt" aria-hidden="true"></i> Start Selling Digital Products
      </a>
      <p class="fs-sub" style="padding:10px 2px 0;margin:0;">
        Add AI cover art, pin products to Live, and convert viewers into buyers.
      </p>
    </div>
  </div>
</aside>
