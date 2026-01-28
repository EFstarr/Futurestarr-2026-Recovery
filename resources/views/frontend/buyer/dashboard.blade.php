{{-- 2026-optimized (Blade): Buyer Dashboard / Buyer Products --}}
@extends('layouts.talent')
@section('title', 'Future Starr | Buyer Dashboard')

@section('content')

@push('styles')
<style>
  /* Scoped, minimal overrides (prefer your global CSS + utility classes) */
  .buyer-product-grid .dash-box-sec { background:#fff; border:1px solid #e7e7e7; border-radius:14px; overflow:hidden; }
  .buyer-product-grid .img-box-n { position:relative; }
  .buyer-product-grid .product-media { width:100%; aspect-ratio: 4 / 3; object-fit:cover; display:block; background:#f6f6f6; }
  .buyer-product-grid .links-n { position:absolute; inset:auto 10px 10px 10px; }
  .buyer-product-grid .links-n ul { list-style:none; display:flex; gap:10px; justify-content:flex-end; margin:0; padding:0; }
  .buyer-product-grid .links-n a { display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border-radius:10px; background:rgba(0,0,0,.55); color:#fff; text-decoration:none; }
  .buyer-product-grid .links-n a:hover { background:rgba(0,0,0,.75); }

  .buyer-product-grid .heading-sec { padding:12px 14px 0; }
  .buyer-product-grid .heading-sec p { margin:0 0 6px; }
  .buyer-product-grid .rating-list { list-style:none; display:flex; gap:6px; align-items:center; padding:0; margin:6px 0 0; }
  .buyer-product-grid .rating-list .trophy i { opacity:.25; }

  .buyer-product-grid .download-btn-sec { padding:12px 14px 14px; display:flex; justify-content:space-between; gap:12px; }
  .buyer-product-grid .download-btn-sec a { font-weight:600; text-decoration:none; }

  p.no-msg { color:#c9302c; font-family: Oswald, sans-serif; font-size: 20px; padding: 12px 0; margin:0; }
  .unread-msg { background:#69d569db; padding:3px 7px; border-radius:999px; color:#000; font-weight:700; margin-left:8px; font-size:12px; }
</style>
@endpush

{{-- Banner --}}
<section class="wow fadeIn cover-background socail-buzz background-position-top top-space buyer-banner-sec dash"
  style="background-image:url({{ asset('assets/images/buyer/buyer-banner.jpg') }});">
  <div class="bg-extra-dark-gray"></div>
  <div class="container">
    <div class="row">
      <div class="col-12 display-table page-title-large">
        <div class="display-table-cell vertical-align-middle text-center padding-30px-tb">
          {{-- intentionally blank (existing design) --}}
        </div>
      </div>
    </div>
  </div>
</section>

<section class="buyer-con-section">
  <div class="container">
    <div class="row">

      @include('frontend.sidebar.buyer')

      <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
        <div class="buyer-form buyer-product-trophy">
          <h4>Buyer Products</h4>
          <hr>

          <div class="row buyer-product-grid">
            @if(count($buyers) > 0)
              @foreach($buyers as $buyer)
                @php
                  // Prefer doing this in controller/view-model (2026), but kept here to avoid breaking changes.
                  $urlToShare = route('talent.productInfo', $buyer->talent_id);
                  $path = $buyer->getCommercila->image_path ?? null;
                  $hasFile = $path && (file_exists($path) || file_exists(public_path($path)));
                  $ext = $path ? strtolower(pathinfo($path, PATHINFO_EXTENSION)) : null;

                  $isImg = in_array($ext, ['jpg','jpeg','png','gif','bmp','webp','svg']);
                  $isAudio = in_array($ext, ['mp3','mpeg','wav','ogg']);
                  $isVideo = in_array($ext, ['mp4','ogv','webm','mkv']);
                @endphp

                <div class="col-lg-4 col-md-6 col-sm-4 col-xs-12">
                  <div class="dash-box-sec">

                    <div class="img-box-n">
                      @if($hasFile && $isImg)
                        <img
                          src="{{ asset($path) }}"
                          class="product-media"
                          alt="product"
                          loading="lazy"
                          decoding="async"
                        >
                      @elseif($hasFile && $isAudio)
                        <video
                          class="product-media"
                          poster="{{ asset('assets/images/talent-mall/audio-bg.png') }}"
                          controls
                          preload="none"
                        >
                          <source src="{{ asset($path) }}" type="audio/{{ $ext === 'mp3' ? 'mpeg' : $ext }}">
                        </video>
                      @elseif($hasFile && $isVideo)
                        <video class="product-media" controls preload="none">
                          <source src="{{ asset($path) }}" type="{{ $ext === 'mkv' ? 'video/x-matroska' : 'video/'.$ext }}">
                        </video>
                      @else
                        <img
                          src="{{ asset('assets/images/default-ad-banner.png') }}"
                          class="product-media"
                          alt="product"
                          loading="lazy"
                          decoding="async"
                        >
                      @endif

                      {{-- Action buttons: keep Bootstrap 4 attributes (data-toggle) to avoid breaking existing stack --}}
                      <div class="links-n">
                        <ul>
                          <li>
                            <a href="javascript:void(0)"
                               data-toggle="modal"
                               data-target="#modalConfirm"
                               data-action="delete"
                               data-buyer-id="{{ $buyer->id }}"
                               data-talent-id="{{ $buyer->talent_id }}"
                               title="Remove">
                              <i class="fa fa-trash" aria-hidden="true"></i>
                            </a>
                          </li>
                          <li>
                            <a href="javascript:void(0)"
                               data-toggle="modal"
                               data-target="#modalShare"
                               data-talent-id="{{ $buyer->talent_id }}"
                               data-share-url="{{ $urlToShare }}"
                               title="Share">
                              <i class="fa fa-share-alt" aria-hidden="true"></i>
                            </a>
                          </li>
                          <li>
                            <a href="javascript:void(0)"
                               data-toggle="modal"
                               data-target="#modalAward"
                               data-talent-id="{{ $buyer->talent_id }}"
                               data-buyer-id="{{ $buyer->buyer_id }}"
                               title="Award">
                              <i class="fa fa-trophy" aria-hidden="true"></i>
                            </a>
                          </li>
                          <li>
                            <a href="javascript:void(0)"
                               data-toggle="modal"
                               data-target="#modalMessage"
                               data-talent-id="{{ $buyer->talent_id }}"
                               title="Message">
                              <i class="fa fa-envelope" aria-hidden="true"></i>
                            </a>
                          </li>
                        </ul>
                      </div>
                    </div>

                    <div class="heading-sec">
                      <p>{{ $buyer->getTalent->title ?? '' }}</p>
                      <p>By : {{ getUserName($buyer->getTalent->user_id ?? '') }}</p>

                      @php $rating = getTalentRating($buyer->talent_id); @endphp
                      <ul class="rating-list" aria-label="Rating">
                        @for($k=0; $k < min(5, (int)$rating); $k++)
                          <li><i class="fa fa-trophy" aria-hidden="true"></i></li>
                        @endfor
                        @for($l=0; $l < (5 - min(5, (int)$rating)); $l++)
                          <li class="trophy"><i class="fa fa-trophy" aria-hidden="true"></i></li>
                        @endfor
                        <li><span>({{ (int)$rating }})</span></li>
                      </ul>
                    </div>

                    <div class="download-btn-sec">
                      <a class="d-load"
                         href="javascript:void(0)"
                         data-toggle="modal"
                         data-target="#modalConfirm"
                         data-action="download"
                         data-talent-id="{{ $buyer->talent_id }}">
                        Download
                      </a>

                      <a href="javascript:void(0)"
                         data-toggle="modal"
                         data-target="#modalComment"
                         data-talent-id="{{ $buyer->talent_id }}">
                        Leave comments
                      </a>
                    </div>

                  </div>
                </div>
              @endforeach
            @else
              <div class="col-12 text-center">
                <div class="no_product_img mb-3">
                  <img src="{{ asset('assets/images/no_product.jpg') }}" alt="" style="max-width:320px;width:100%;height:auto;">
                </div>
                <p class="npa">Sorry, No Product available.</p>
                <p style="color:#000; font-size:15px;">Start Shopping Here</p>
                <a class="btn btn-small btn-dark-gray talent-mall" href="{{ url('talent-mall') }}">
                  Talent Mall <span class="talent-icon"><i class="fa fa-shopping-bag" aria-hidden="true"></i></span>
                </a>
              </div>
            @endif
          </div>

        </div>
      </div>

    </div>
  </div>
</section>

<a class="scroll-top-arrow" href="javascript:void(0);" style="display: inline;"><i class="ti-arrow-up"></i></a>

{{-- Reusable modals (2026: reduce per-item modal duplication) --}}

{{-- Confirm modal (delete/download) --}}
<div class="modal fade" id="modalConfirm" role="dialog" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content buyer-form">
      <div class="modal-body">
        <p id="confirmText">Are you sure?</p>
      </div>
      <div class="modal-footer sec-btn">
        <a href="javascript:void(0)" id="confirmYes">Yes</a>
        <a href="javascript:void(0)" data-dismiss="modal">No</a>
      </div>
    </div>
  </div>
</div>

{{-- Message modal --}}
<div class="modal fade trophy-mod" id="modalMessage" role="dialog" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content buyer-form">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">×</button>
        <h4 class="modal-title">Send Message</h4>
      </div>
      <div class="modal-body">
        <form id="messageForm">
          @csrf
          <input type="hidden" id="msgTalentId" value="">
          <div class="form-group">
            <label>Message Title</label>
            <input type="text" id="msgTitle" class="form-control" maxlength="120">
            <span class="invalid-feedback" id="msgTitleErr"></span>
          </div>
          <div class="form-group">
            <label>Your Message</label>
            <textarea id="msgBody" placeholder="Message" required></textarea>
            <span class="invalid-feedback" id="msgBodyErr"></span>
          </div>
        </form>
      </div>
      <div class="modal-footer sec-btn">
        <a href="javascript:void(0)" id="msgSendBtn">Send</a>
        <a href="javascript:void(0)" data-dismiss="modal">Cancel</a>
      </div>
    </div>
  </div>
</div>

{{-- Comment modal --}}
<div class="modal fade trophy-mod" id="modalComment" role="dialog" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content buyer-form">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">×</button>
        <h4 class="modal-title">Leave Comment</h4>
      </div>
      <div class="modal-body">
        <form id="commentForm">
          @csrf
          <input type="hidden" id="commentTalentId" value="">
          <div class="form-group">
            <label>Leave Comment</label>
            <textarea id="commentBody" placeholder="Comment" required></textarea>
            <span class="invalid-feedback" id="commentErr"></span>
          </div>
        </form>
      </div>
      <div class="modal-footer sec-btn">
        <a href="javascript:void(0)" id="commentYesBtn">Yes</a>
        <a href="javascript:void(0)" data-dismiss="modal">No</a>
      </div>
    </div>
  </div>
</div>

{{-- Share modal --}}
<div class="modal fade trophy-mod" id="modalShare" role="dialog" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content buyer-form">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">×</button>
        <h4 class="modal-title">Share on Social Media</h4>
      </div>
      <div class="modal-body">
        <input type="hidden" id="shareTalentId" value="">
        <input type="hidden" id="shareUrl" value="">
        <div class="form-group">
          <label>Your Message</label>
          <textarea id="shareMsg" placeholder="Message" required></textarea>
        </div>
        <div class="share-link-modal">
          <ul>
            <li><a href="javascript:void(0)" class="fsShareBtn" data-network="facebook"><i class="fa fa-facebook"></i> Facebook</a></li>
            <li><a href="javascript:void(0)" class="fsShareBtn" data-network="linkedin"><i class="fa fa-linkedin"></i> LinkedIn</a></li>
            <li><a href="javascript:void(0)" class="fsShareBtn" data-network="twitter"><i class="fa fa-twitter"></i> Twitter</a></li>
          </ul>
        </div>
      </div>
      <div class="modal-footer sec-btn">
        <a href="javascript:void(0)" data-dismiss="modal">Cancel</a>
      </div>
    </div>
  </div>
</div>

{{-- Award modal (keeps your original behavior via addRating()) --}}
<div class="modal fade" id="modalAward" role="dialog" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content buyer-form">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">×</button>
        <h4 class="modal-title">Award Talent</h4>
      </div>
      <div class="modal-body">
        <input type="hidden" id="awardTalentId" value="">
        <div class="heading-sec">
          <span>Give Award to Talent</span>
          <div class="rating-sec">
            <ul style="display:inline!important;">
              @for($r=1; $r<=5; $r++)
                <li>
                  <input type="radio" name="rating" value="{{ $r }}">
                  @for($x=0; $x<$r; $x++)
                    <i class="fa fa-trophy" aria-hidden="true"></i>
                  @endfor
                </li>
              @endfor
            </ul>
          </div>
          <span class="invalid-feedback" id="awardRatingErr"></span>
        </div>
        <div class="form-group">
          <label>Leave Comment</label>
          <textarea id="awardComment" placeholder="Comment" required></textarea>
          <span class="invalid-feedback" id="awardCommentErr"></span>
        </div>
      </div>
      <div class="modal-footer sec-btn">
        <a href="javascript:void(0)" id="awardYesBtn">Yes</a>
        <a href="javascript:void(0)" data-dismiss="modal">No</a>
      </div>
    </div>
  </div>
</div>

@endsection

@section('javascript')
<script>
(function () {
  // --- Confirm modal wiring (delete/download) ---
  const modalConfirm = document.getElementById('modalConfirm');
  const confirmText = document.getElementById('confirmText');
  const confirmYes = document.getElementById('confirmYes');

  let confirmState = { action: null, buyerId: null, talentId: null };

  // Bootstrap 4: hook into shown event if available; otherwise use click delegation
  document.addEventListener('click', function (e) {
    const a = e.target.closest('a[data-target="#modalConfirm"]');
    if (!a) return;

    confirmState = {
      action: a.getAttribute('data-action'),
      buyerId: a.getAttribute('data-buyer-id'),
      talentId: a.getAttribute('data-talent-id')
    };

    confirmText.textContent =
      confirmState.action === 'delete'
        ? 'Are you sure you want to remove this item?'
        : 'Do you want to download your product?';
  });

  confirmYes.addEventListener('click', function () {
    // Preserve your existing functions if they exist in global scope.
    if (confirmState.action === 'delete' && typeof window.deleteBuyerProduct === 'function') {
      window.deleteBuyerProduct(confirmState.buyerId, confirmState.talentId);
      return;
    }
    if (confirmState.action === 'download' && typeof window.downloadProduct === 'function') {
      window.downloadProduct(confirmState.talentId);
      return;
    }
  });

  // --- Message modal ---
  const msgTalentId = document.getElementById('msgTalentId');
  const msgTitle = document.getElementById('msgTitle');
  const msgBody = document.getElementById('msgBody');

  document.addEventListener('click', function (e) {
    const a = e.target.closest('a[data-target="#modalMessage"]');
    if (!a) return;
    msgTalentId.value = a.getAttribute('data-talent-id') || '';
    msgTitle.value = '';
    msgBody.value = '';
  });

  document.getElementById('msgSendBtn').addEventListener('click', function () {
    const tid = msgTalentId.value;
    if (!tid) return;

    // Keep your existing function if present
    if (typeof window.addBuyerMessage === 'function') {
      // your old function expects talent_id and reads DOM by id;
      // here we pass talent_id and you can refactor addBuyerMessage later.
      window.addBuyerMessage(tid);
      return;
    }
  });

  // --- Comment modal ---
  const commentTalentId = document.getElementById('commentTalentId');
  const commentBody = document.getElementById('commentBody');

  document.addEventListener('click', function (e) {
    const a = e.target.closest('a[data-target="#modalComment"]');
    if (!a) return;
    commentTalentId.value = a.getAttribute('data-talent-id') || '';
    commentBody.value = '';
  });

  document.getElementById('commentYesBtn').addEventListener('click', function () {
    const tid = commentTalentId.value;
    if (!tid) return;
    if (typeof window.addCommentToTalent === 'function') {
      window.addCommentToTalent(tid);
      return;
    }
  });

  // --- Share modal (vanilla JS, safe URL building, popup) ---
  const shareTalentId = document.getElementById('shareTalentId');
  const shareUrl = document.getElementById('shareUrl');
  const shareMsg = document.getElementById('shareMsg');

  document.addEventListener('click', function (e) {
    const a = e.target.closest('a[data-target="#modalShare"]');
    if (!a) return;
    shareTalentId.value = a.getAttribute('data-talent-id') || '';
    shareUrl.value = a.getAttribute('data-share-url') || '';
    shareMsg.value = '';
  });

  function openPopup(url, title) {
    const w = 520, h = 420;
    const y = window.top.outerHeight / 2 + window.top.screenY - (h / 2);
    const x = window.top.outerWidth / 2 + window.top.screenX - (w / 2);
    const opts = `width=${w},height=${h},left=${x},top=${y},resizable=yes,scrollbars=yes`;
    window.open(url, title || 'Social Share', opts);
  }

  function buildShareUrl(network, baseUrl, message) {
    const u = encodeURIComponent(baseUrl);
    const m = encodeURIComponent(message);

    if (network === 'facebook') {
      return `https://www.facebook.com/sharer.php?u=${u}&quote=${m}`;
    }
    if (network === 'linkedin') {
      return `https://www.linkedin.com/shareArticle?mini=true&url=${u}&summary=${m}`;
    }
    // "twitter" (X) still commonly supports intent/tweet
    return `https://twitter.com/intent/tweet?url=${u}&text=${m}`;
  }

  document.querySelectorAll('.fsShareBtn').forEach(btn => {
    btn.addEventListener('click', function () {
      const msg = (shareMsg.value || '').trim();
      if (!msg) {
        if (window.toastr) toastr.error('Write something in message box.');
        return;
      }
      const base = shareUrl.value || '';
      const net = btn.getAttribute('data-network');
      const url = buildShareUrl(net, base, msg);
      openPopup(url, 'Social Share');
    });
  });

  // --- Award modal ---
  const awardTalentId = document.getElementById('awardTalentId');
  const awardComment = document.getElementById('awardComment');

  document.addEventListener('click', function (e) {
    const a = e.target.closest('a[data-target="#modalAward"]');
    if (!a) return;
    awardTalentId.value = a.getAttribute('data-talent-id') || '';
    awardComment.value = '';
    // reset rating
    document.querySelectorAll('#modalAward input[name="rating"]').forEach(r => r.checked = false);
  });

  document.getElementById('awardYesBtn').addEventListener('click', function () {
    const tid = awardTalentId.value;
    if (!tid) return;
    if (typeof window.addRating === 'function') {
      window.addRating(tid);
      return;
    }
  });

  // --- Inbox (kept, but rewritten without jQuery; your HTML container must exist where used) ---
  async function getInboxUsersDash() {
    try {
      const res = await fetch(@json(url('buyer-seller/inbox-message/buy')), { credentials: 'same-origin' });
      if (!res.ok) throw new Error('Bad Request');
      const data = await res.json();

      const countEl = document.querySelector('.msg-count');
      if (countEl) countEl.textContent = data.count ?? 0;

      const inbox = document.querySelector('.inbox_chat');
      if (inbox) {
        inbox.innerHTML = (data.messages && String(data.messages).trim()) ? data.messages : "<p class='no-msg'>0 Messages</p>";
      }
    } catch (e) {
      if (window.toastr) toastr.error('Bad Request.');
    }
  }

  // If you still have inbox UI on this page, keep this:
  // getInboxUsersDash();

})();
</script>
@stop
