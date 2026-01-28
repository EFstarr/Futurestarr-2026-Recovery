{{-- resources/views/seller/promote-products/index.blade.php (2026 Vite+Ziggy+Inertia hybrid compliant) --}}
@extends('layouts.talent')

@section('content')
<div id="seller-header">
  <div id="sub-header" class="container-fluid">
    <div class="row">
      <div class="col-sm-12 top-cls top-cls-l"></div>
    </div>
  </div>
</div>

<section class="buyer-con-section">
  <div class="container">
    <div class="row">
      @include('frontend.sidebar.seller')

      <div class="col-md-8 col-sm-8 col-xs-12">
        <div class="buyer-form commercial-sec">

          <div class="row">
            <div class="col-md-6">
              <h4>Promote Product Section</h4>
            </div>
            <div class="col-md-6">
              <a href="{{ route('seller.index') }}" class="pull-right back-btn seller-graph-back-btn" title="Go Back">
                <i class="ti-arrow-left" aria-hidden="true"></i>
              </a>
            </div>
          </div>

          <div class="row">
            @php
              $class = (count($products) === 0) ? 'talent_list' : '';
            @endphp

            @if(count($products) > 0)
              <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="dash-box-sec table-sec-btn">
                  <div class="filter-n-btn-sec">
                    Filter
                    <select class="form-control b-select" id="fsPromotedFilterSelect">
                      <option value="">Default</option>
                      <option value="30" {{ Request::segment(4) == '30' ? 'selected' : '' }}>Last 30 Days</option>
                      <option value="20" {{ Request::segment(4) == '20' ? 'selected' : '' }}>Last 20 Days</option>
                      <option value="10" {{ Request::segment(4) == '10' ? 'selected' : '' }}>Last 10 Days</option>
                    </select>
                  </div>

                  <div class="filter-n-btn-sec">
                    <a href="{{ route('seller.my-product') }}">Promote New Product</a>
                  </div>
                </div>

                <div class="dash-box-sec commercila tabs-n">
                  <div class="img-box-tab">
                    <div class="inbox_chat product-sec">

                      @foreach($products as $value)
                        @php
                          $urlToShare = route('talent.productInfo', $value->id);

                          // Safer image handling (avoid warnings / broken mime checks)
                          $fallback = 'assets/images/star-logo.png';
                          $productImage = $fallback;

                          $imagePath = data_get($value, 'getCommercila.image_path');
                          if (!empty($imagePath) && is_string($imagePath) && file_exists($imagePath)) {
                              $allowedMimeTypes = ['image/jpeg','image/gif','image/png','image/bmp','image/svg+xml','image/webp'];
                              $contentType = @mime_content_type($imagePath) ?: null;
                              $productImage = ($contentType && in_array($contentType, $allowedMimeTypes, true))
                                  ? $imagePath
                                  : $fallback;
                          }

                          // Normalize displayed data (avoid undefined index notices)
                          $talentTitle = data_get($value, 'getTalent.title', '');
                          $talentDesc  = data_get($value, 'getTalent.description', '');
                          $talentView  = data_get($value, 'getTalent.view', 0);
                          $talentActive= data_get($value, 'getTalent.active', '');
                        @endphp

                        <div class="chat_list">
                          <div class="chat_people">

                            <div class="chat_img {{ $value->active ? 'online' : '' }}">
                              <img src="{{ asset($productImage) }}" alt="Product">
                            </div>

                            <div class="chat_ib">
                              <h5>
                                {{ $talentTitle }}
                                <span class="chat_date">
                                  <a href="javascript:void(0)" data-toggle="modal" data-target="#myModal-editPromoteProduct{{ $value->id }}">Edit</a>
                                  &nbsp;&nbsp;|&nbsp;&nbsp;
                                  <a href="javascript:void(0)" data-toggle="modal" data-target="#myModal-del{{ $value->id }}">Delete</a>
                                </span>
                              </h5>

                              <p>{{ $talentDesc }}</p>

                              {{-- Keep share links (client-side popup will rewrite params + open) --}}
                              <div class="share-link-modal">
                                <ul>
                                  <li>
                                    <a class="fs-social-share"
                                       data-name="facebook"
                                       data-promoteid="{{ $value->id }}"
                                       href="https://www.facebook.com/sharer.php?u={{ $urlToShare }}&quote="
                                       title="Facebook share"
                                       target="_blank" rel="noopener">
                                      <i class="fa fa-facebook facebook" aria-hidden="true"></i> Facebook
                                    </a>
                                  </li>
                                  <li>
                                    <a class="fs-social-share"
                                       data-name="linkedin"
                                       data-promoteid="{{ $value->id }}"
                                       href="https://www.linkedin.com/shareArticle?mini=true&url={{ $urlToShare }}&amp;summary="
                                       title="LinkedIn share"
                                       target="_blank" rel="noopener">
                                      <i class="fa fa-linkedin linkedin" aria-hidden="true"></i> LinkedIn
                                    </a>
                                  </li>
                                  <li>
                                    <a class="fs-social-share"
                                       data-name="twitter"
                                       data-promoteid="{{ $value->id }}"
                                       href="https://twitter.com/share?url={{ $urlToShare }}&amp;text=&amp;hashtags="
                                       title="Twitter share"
                                       target="_blank" rel="noopener">
                                      <i class="fa fa-twitter twitter" aria-hidden="true"></i> Twitter
                                    </a>
                                  </li>
                                </ul>
                              </div>

                              <div class="share-linkn">
                                <ul>
                                  <li><a href="javascript:void(0)">{{ $talentActive }}&nbsp;&nbsp;|&nbsp;&nbsp;</a></li>
                                  <li><a href="javascript:void(0)">{{ $talentView }} Views&nbsp;&nbsp;|&nbsp;&nbsp;</a></li>
                                  <li><a href="javascript:void(0)">{{ promotedAwardCount($value->talent_id) }} Rewards</a></li>
                                </ul>
                              </div>
                            </div>

                          </div>
                        </div>

                        {{-- Edit Promote modal --}}
                        <div class="modal fade trophy-mod myModal-share" id="myModal-editPromoteProduct{{ $value->id }}" role="dialog" aria-hidden="true">
                          <div class="modal-dialog">
                            <div class="modal-content buyer-form">
                              <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">×</button>
                                <h4 class="modal-title">Share on Social Media</h4>
                              </div>

                              <div class="modal-body">
                                <div class="form-group">
                                  <label>Title</label>
                                  <input type="text" id="s-title{{ $value->id }}" value="{{ $value->title }}">
                                  <span id="titleError{{ $value->id }}" class="invalid-feedback"></span>
                                </div>

                                <div class="form-group">
                                  <label>Your Message</label>
                                  <textarea name="message" id="commentToShare{{ $value->id }}" placeholder="Message" required>{{ $value->message }}</textarea>
                                  <span id="messageError{{ $value->id }}" class="invalid-feedback"></span>
                                </div>

                                <input type="hidden" id="url{{ $value->id }}" value="{{ $urlToShare }}">

                                <div class="share-link-modal">
                                  <ul>
                                    <li>
                                      <a class="fs-modal-share fs-social-share"
                                         data-name="facebook"
                                         data-promoteid="{{ $value->id }}"
                                         href="https://www.facebook.com/sharer.php?u={{ route('talent.productInfo',$value->talent_id) }}&quote="
                                         title="Facebook share" target="_blank" rel="noopener">
                                        <i class="fa fa-facebook" aria-hidden="true"></i> Facebook
                                      </a>
                                    </li>
                                    <li>
                                      <a class="fs-modal-share fs-social-share"
                                         data-name="linkedin"
                                         data-promoteid="{{ $value->id }}"
                                         href="https://www.linkedin.com/shareArticle?mini=true&url={{ route('talent.productInfo',$value->talent_id) }}&amp;summary="
                                         title="LinkedIn share" target="_blank" rel="noopener">
                                        <i class="fa fa-linkedin" aria-hidden="true"></i> LinkedIn
                                      </a>
                                    </li>
                                    <li>
                                      <a class="fs-modal-share fs-social-share"
                                         data-name="twitter"
                                         data-promoteid="{{ $value->id }}"
                                         href="https://twitter.com/share?url={{ route('talent.productInfo',$value->talent_id) }}&amp;text=&amp;hashtags="
                                         title="Twitter share" target="_blank" rel="noopener">
                                        <i class="fa fa-twitter" aria-hidden="true"></i> Twitter
                                      </a>
                                    </li>
                                  </ul>

                                  <span id="socialNameError{{ $value->id }}" class="invalid-feedback"></span>
                                </div>
                              </div>

                              <div class="modal-footer sec-btn">
                                <a href="javascript:void(0)" data-dismiss="modal">Cancel</a>
                              </div>
                            </div>
                          </div>
                        </div>

                        {{-- Delete modal --}}
                        <div class="modal fade" id="myModal-del{{ $value->id }}" role="dialog" aria-hidden="true">
                          <div class="modal-dialog">
                            <div class="modal-content buyer-form">
                              <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">×</button>
                                <h4 class="modal-title"></h4>
                              </div>
                              <div class="modal-body">
                                <p>"Are You Sure you want to Remove this item"</p>
                              </div>
                              <div class="modal-footer sec-btn">
                                <a href="javascript:void(0);" onclick="deleteSellerPromoteProduct('{{ $value->id }}')">Yes</a>
                                <a href="javascript:void(0)" data-dismiss="modal">No</a>
                              </div>
                            </div>
                          </div>
                        </div>
                      @endforeach

                    </div>
                  </div>

                  <div class="pagination-n">
                    {!! $products->render() !!}
                  </div>
                </div>

              </div>
            @else
              <div class="col-md-12 col-sm-12 col-xs-12 {{ $class }}">
                <div class="dash-box-sec table-sec-btn">
                  <div class="filter-n-btn-sec"></div>
                  <div class="filter-n-btn-sec">
                    <a href="{{ route('seller.my-product') }}">Promote New Product</a>
                  </div>
                </div>
              </div>
            @endif

          </div>

        </div>
      </div>
    </div>
  </div>
</section>

@include('frontend.talent.login')
<a class="scroll-top-arrow" href="javascript:void(0);"><i class="ti-arrow-up"></i></a>
@endsection

@push('scripts')
<script>
/**
 * 2026 stabilization (no inline @vite here; layouts.talent must load app-v2).
 * Fixes:
 * - Removes jQuery dependency for share popup + ajax update.
 * - Fixes broken error handler variable (talentId vs talentid).
 * - Uses fetch + CSRF token meta.
 * - URL-encodes share text to avoid malformed URLs.
 * - Toastr optional fallback to alert.
 * - Replaces inline onchange="filterPromotedProduct(this)" with event listener.
 */
(function () {
  const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
  const editRoute = @json(route('seller.edit-promote-product'));

  function notify(type, msg) {
    if (window.toastr && typeof window.toastr[type] === 'function') return window.toastr[type](msg);
    window.alert(msg);
  }

  function setFieldError(id, text) {
    const el = document.getElementById(id);
    if (el) el.textContent = text || '';
  }

  function openPopup(url, title = 'Social Share', w = 500, h = 400) {
    const dualScreenLeft = window.screenLeft !== undefined ? window.screenLeft : window.screenX;
    const dualScreenTop = window.screenTop !== undefined ? window.screenTop : window.screenY;
    const width = window.innerWidth || document.documentElement.clientWidth || screen.width;
    const height = window.innerHeight || document.documentElement.clientHeight || screen.height;

    const left = ((width / 2) - (w / 2)) + dualScreenLeft;
    const top = ((height / 2) - (h / 2)) + dualScreenTop;

    const features = `scrollbars=yes,width=${w},height=${h},top=${top},left=${left},resizable=yes`;
    const win = window.open(url, title, features);
    if (win && win.focus) win.focus();
  }

  function buildShareText(title, message) {
    return encodeURIComponent(`${title},${message}`);
  }

  async function postEditPromote({ promoteId, title, message, socialName }) {
    const res = await fetch(editRoute, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrf,
        'Accept': 'application/json'
      },
      body: JSON.stringify({
        promote_id: promoteId,
        title,
        message,
        social_name: socialName
      })
    });

    const ct = res.headers.get('content-type') || '';
    const data = ct.includes('application/json') ? await res.json() : null;

    if (!res.ok) {
      const ve = data?.validation_errors || data?.errors || {};
      return { ok: false, data, ve };
    }
    return { ok: true, data };
  }

  // Replace inline onchange filter
  const filterSelect = document.getElementById('fsPromotedFilterSelect');
  if (filterSelect) {
    filterSelect.addEventListener('change', (e) => {
      const val = e.target.value || '';
      // Keep legacy URL pattern (adjust base slicing if your route differs)
      const parts = window.location.pathname.split('/').filter(Boolean);
      const base = '/' + parts.slice(0, 3).join('/'); // e.g. /seller/promoted-products
      window.location.href = val ? `${base}/${val}` : base;
    });
  }

  // Share + save handler (delegated)
  document.addEventListener('click', async (e) => {
    const a = e.target.closest('a.fs-social-share');
    if (!a) return;

    const promoteId = a.getAttribute('data-promoteid');
    const socialName = a.getAttribute('data-name');

    const titleEl = document.getElementById(`s-title${promoteId}`);
    const msgEl = document.getElementById(`commentToShare${promoteId}`);

    const title = (titleEl?.value || '').trim();
    const message = (msgEl?.value || '').trim();

    // clear errors
    setFieldError(`titleError${promoteId}`, '');
    setFieldError(`messageError${promoteId}`, '');
    setFieldError(`socialNameError${promoteId}`, '');

    if (!title || !message) {
      e.preventDefault();
      notify('error', 'Write something in title and message box.');
      return;
    }

    e.preventDefault();

    const sharingText = buildShareText(title, message);
    let url = a.getAttribute('href') || '';

    if (socialName === 'twitter') {
      url = url.replace('hashtags=', `hashtags=${sharingText}`);
    } else if (socialName === 'linkedin') {
      url = url.replace('summary=', `summary=${sharingText}`);
    } else if (socialName === 'facebook') {
      url = url.replace('quote=', `quote=${sharingText}`);
    }

    openPopup(url, a.getAttribute('title') || 'Social Share');

    try {
      const result = await postEditPromote({ promoteId, title, message, socialName });

      if (result.ok) {
        // hide modal if bootstrap+jQuery exists; otherwise user can close manually
        const modal = document.getElementById(`myModal-editPromoteProduct${promoteId}`);
        if (modal && window.jQuery && window.jQuery.fn?.modal) window.jQuery(modal).modal('hide');

        if (result.data?.success) notify('success', result.data.success);
        else notify('success', 'Promotion updated.');
      } else {
        const ve = result.ve || {};
        setFieldError(`titleError${promoteId}`, ve.title || '');
        setFieldError(`messageError${promoteId}`, ve.message || '');
        setFieldError(`socialNameError${promoteId}`, ve.social_name || '');
        if (result.data?.error) notify('error', result.data.error);
      }
    } catch (err) {
      notify('error', 'Network error while saving promotion. Please try again.');
    }
  });
})();
</script>
@endpush

{{-- IMPORTANT: layouts.talent.blade.php must include:
@routes
@vite(['resources/css/app-v2.css','resources/js/app-v2.js'])
@stack('head')
...
@stack('scripts')
--}}
