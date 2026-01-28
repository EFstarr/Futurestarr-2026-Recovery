{{-- resources/views/seller/products/index.blade.php (re-optimized for 2026 Vite+Ziggy+Inertia hybrid) --}}
@extends('layouts.talent')

@section('content')
<div id="seller-header">
  <div id="sub-header" class="container-fluid">
    <div class="row">
      <div class="col-sm-12 top-cls top-cls-l"></div>
    </div>
  </div>
</div>

@push('head')
  <style>
    /* NOTE: Move to app-v2.css when convenient. Kept here to avoid breaking legacy styling. */
    .product-sell a{
      padding:9px 10px !important;
      background:#2167c5 !important;
      border:0 !important;
      font-size:11px !important;
      color:#fff;
    }
    #facebookCheckbox{ visibility:hidden; }
  </style>
@endpush

<section class="buyer-con-section">
  <div class="container">
    <div class="row">
      @include('frontend.sidebar.seller')

      <div class="col-md-8 col-sm-8 col-xs-12">
        <div class="buyer-form commercial-sec">

          <div class="row">
            <div class="col-md-6">
              <h4>Product Section</h4>
            </div>
            <div class="col-md-6">
              <a href="{{ route('seller.index') }}"
                 class="pull-right back-btn seller-graph-back-btn"
                 title="Go Back">
                <i class="ti-arrow-left" aria-hidden="true"></i>
              </a>
            </div>
          </div>

          <div class="row">
            @php
              $class = (count($talents) === 0) ? 'talent_list' : '';
            @endphp

            @if(count($talents) > 0)
              <div class="col-md-12 col-sm-12 col-xs-12">

                <div class="dash-box-sec table-sec-btn">
                  <div class="filter-n-btn-sec">
                    Filter
                    <select class="form-control b-select" id="fsFilterSelect">
                      <option value="">Default</option>
                      <option value="30" {{ Request::segment(4) == '30' ? 'selected' : '' }}>Last 30 Days</option>
                      <option value="20" {{ Request::segment(4) == '20' ? 'selected' : '' }}>Last 20 Days</option>
                      <option value="10" {{ Request::segment(4) == '10' ? 'selected' : '' }}>Last 10 Days</option>
                    </select>
                  </div>

                  <div class="filter-n-btn-sec">
                    <a href="javascript:void(0)" id="delete_records">
                      <i class="fa fa-trash" aria-hidden="true"></i> Mass Delete
                    </a>

                    @if(!empty($checkSellerStripeAccount))
                      <a href="{{ route('seller.add-product') }}">
                        <i class="fa fa-plus" aria-hidden="true"></i> Create a Product
                      </a>
                    @else
                      <a href="javascript:void(0)" data-toggle="modal" data-target="#stripeModal">
                        <i class="fa fa-plus" aria-hidden="true"></i> Create a Product
                      </a>
                    @endif
                  </div>
                </div>

                <div class="dash-box-sec commercila tabs-n">
                  <div class="img-box-tab">
                    <div class="table-data">
                      <div class="table-responsive">
                        <table class="table table-striped" id="fsProductsTable">
                          <thead>
                          <tr>
                            <th>
                              <input type="checkbox" id="select_all" style="display:block !important;">
                            </th>
                            <th>Product</th>
                            <th>Active/Deactive</th>
                            <th>Views</th>
                            <th>Awards</th>
                            <th>Price</th>
                            <th></th>
                            <th></th>
                            <th></th>
                          </tr>
                          </thead>

                          <tbody>
                          @foreach($talents as $talent)
                            @php
                              $urlToShare = route('talent.productInfo', $talent->id);

                              // Safer image handling:
                              // - Avoid mime_content_type warnings if file missing
                              // - Fall back to a known public asset
                              $fallback = 'assets/images/star-logo.png';
                              $productImage = $fallback;

                              $imagePath = data_get($talent, 'getCommercila.image_path'); // legacy key spelling preserved
                              if (!empty($imagePath) && is_string($imagePath) && file_exists($imagePath)) {
                                  $allowedMimeTypes = ['image/jpeg','image/gif','image/png','image/bmp','image/svg+xml','image/webp'];
                                  $contentType = @mime_content_type($imagePath) ?: null;
                                  $productImage = ($contentType && in_array($contentType, $allowedMimeTypes, true))
                                      ? $imagePath
                                      : $fallback;
                              }
                            @endphp

                            <tr>
                              <td>
                                <input type="checkbox"
                                       name="products"
                                       value="{{ $talent->id }}"
                                       class="emp_checkbox"
                                       data-emp-id="{{ $talent->id }}">
                              </td>

                              <td style="padding:0 !important;" class="img-sec pro-sec-image">
                                <a target="_blank" href="{{ route('talent.productInfo', $talent->slug) }}">
                                  <img src="{{ asset($productImage) }}" alt="Product">
                                  <span>{!! Str::limit(strip_tags($talent->title), 25) !!}</span>
                                </a>
                              </td>

                              <td>{{ $talent->active }}</td>
                              <td>{{ $talent->view }}</td>
                              <td>{{ !empty($talent->getTalentAwards) ? count($talent->getTalentAwards) : 0 }}</td>
                              <td style="max-width:100px; word-wrap:break-word;">{{ $talent->price }}</td>

                              @if($talent->approved == 0)
                                <td>Pending</td>
                              @elseif($talent->approved == 1)
                                <td>
                                  <a class="pencil" href="{{ url('seller/edit-product/'.$talent->id) }}">
                                    <i class="fa fa-pencil-square-o" aria-hidden="true" style="color:#ff503f;"></i>
                                  </a>
                                </td>
                              @else
                                <td>Rejected</td>
                              @endif

                              <td>
                                <i class="fa fa-trash"
                                   aria-hidden="true"
                                   style="color:#000;"
                                   data-toggle="modal"
                                   data-target="#myModal-del{{ $talent->id }}"></i>
                              </td>

                              <td class="product-sell">
                                <a class="product-sell-pp fs-share-open"
                                   href="javascript:void(0)"
                                   data-toggle="modal"
                                   data-target="#myModal-share{{ $talent->id }}">
                                  Promote Product
                                </a>
                              </td>
                            </tr>

                            {{-- Delete modal --}}
                            <div class="modal fade" id="myModal-del{{ $talent->id }}" role="dialog" aria-hidden="true">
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
                                    <a href="javascript:void(0);" onclick="deleteSellerProduct('{{ $talent->id }}')">Yes</a>
                                    <a href="javascript:void(0)" data-dismiss="modal">No</a>
                                  </div>
                                </div>
                              </div>
                            </div>

                            {{-- Share modal --}}
                            <div class="modal fade trophy-mod myModal-share" id="myModal-share{{ $talent->id }}" role="dialog" aria-hidden="true">
                              <div class="modal-dialog">
                                <div class="modal-content buyer-form">
                                  <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal">×</button>
                                    <h4 class="modal-title">Share on Social Media</h4>
                                  </div>

                                  <form class="sharingform" data-talentid="{{ $talent->id }}">
                                    <div class="modal-body">
                                      <div class="form-group">
                                        <label>Title</label>
                                        <input type="text" class="fs-share-title" id="s-title{{ $talent->id }}" value="">
                                        <span id="titleError{{ $talent->id }}" class="invalid-feedback"></span>
                                      </div>

                                      <div class="form-group">
                                        <label>Your Message</label>
                                        <textarea class="fs-share-message" id="commentToShare{{ $talent->id }}" placeholder="Message" required></textarea>
                                        <span id="messageError{{ $talent->id }}" class="invalid-feedback"></span>
                                      </div>

                                      <input type="hidden" name="url" id="url{{ $talent->id }}" value="{{ $urlToShare }}">

                                      <div class="share-link-modal">
                                        <ul>
                                          <li>
                                            <a class="facebook customer share fs-social-share"
                                               data-name="facebook"
                                               data-talentid="{{ $talent->id }}"
                                               href="https://www.facebook.com/sharer.php?u={{ route('talent.productInfo',$talent->slug) }}&quote="
                                               title="Facebook share"
                                               target="_blank"
                                               rel="noopener"
                                               data-link="facebook">
                                              <i class="fa fa-facebook" aria-hidden="true"></i> Facebook
                                            </a>
                                          </li>
                                          <li>
                                            <a class="linkedin customer share fs-social-share"
                                               data-name="linkedin"
                                               data-talentid="{{ $talent->id }}"
                                               href="https://www.linkedin.com/shareArticle?mini=true&url={{ route('talent.productInfo',$talent->slug) }}&amp;summary="
                                               title="linkedin Share"
                                               target="_blank"
                                               rel="noopener"
                                               data-link="linkedin">
                                              <i class="fa fa-linkedin" aria-hidden="true"></i> LinkedIn
                                            </a>
                                          </li>
                                          <li>
                                            <a class="twitter customer share fs-social-share"
                                               data-name="twitter"
                                               data-talentid="{{ $talent->id }}"
                                               href="https://twitter.com/share?url={{ route('talent.productInfo',$talent->id) }}&amp;text=Share talent&amp;hashtags="
                                               title="Twitter share"
                                               target="_blank"
                                               rel="noopener"
                                               data-link="twitter">
                                              <i class="fa fa-twitter" aria-hidden="true"></i> Twitter
                                            </a>
                                          </li>
                                        </ul>

                                        <span id="socialNameError{{ $talent->id }}" class="invalid-feedback"></span>
                                      </div>
                                    </div>
                                  </form>

                                  <div class="modal-footer sec-btn">
                                    <a href="javascript:void(0)" data-dismiss="modal">Cancel</a>
                                  </div>
                                </div>
                              </div>
                            </div>
                          @endforeach
                          </tbody>
                        </table>

                        <div class="pagination-n">
                          {!! $talents->render() !!}
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

              </div>
            @else
              <div class="col-md-12 col-sm-12 col-xs-12 {{ $class }}">
                <div class="dash-box-sec table-sec-btn">
                  <div class="filter-n-btn-sec"></div>
                  <div class="filter-n-btn-sec">
                    @if(!empty($checkSellerStripeAccount))
                      <a href="{{ route('seller.add-product') }}">
                        <i class="fa fa-plus" aria-hidden="true"></i> Create a Product
                      </a>
                    @else
                      <a href="javascript:void(0)" data-toggle="modal" data-target="#stripeModal">
                        <i class="fa fa-plus" aria-hidden="true"></i> Create a Product
                      </a>
                    @endif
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

{{-- Stripe modal --}}
<div class="modal fade myModal-del" id="stripeModal" role="dialog" data-keyboard="false" data-backdrop="static" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content buyer-form">
      <div class="modal-header">
        <h4 class="modal-title">Add Product and Stripe Information</h4>
      </div>
      <div class="modal-body">
        <p>
          Dear Seller, Futurestarr found that you have not connected your stripe account with Future Starr Stripe.
          To upload the products and make it for selling. Please connect your stripe account first.
        </p>
        <br/>
        <h4>Already have stripe? Activate with FutureStarr</h4>
        <br/>
        <h3 style="color:#000 !important;">
          Create your stripe account here
          <a href="https://dashboard.stripe.com/register" target="_blank" rel="noopener">Click Here</a>
        </h3>
      </div>
      <div class="modal-footer sec-btn">
        <a href="https://dashboard.stripe.com/express/oauth/authorize?response_type=code&client_id=ca_F6ShA9nmj7rFyWAacUK5jHM002arTCh9&scope=read_write"
           target="_blank" rel="noopener">
          Connect Stripe Account
        </a>
        <a href="javascript:void(0)" data-dismiss="modal">Skip</a>
      </div>
    </div>
  </div>
</div>

@include('frontend.talent.login')
<a class="scroll-top-arrow" href="javascript:void(0);"><i class="ti-arrow-up"></i></a>
@endsection

@push('scripts')
<script>
/**
 * 2026 stabilization notes:
 * - Removed hard dependency on jQuery plugins in this page.
 * - Does not add any @vite here (layout owns app-v2).
 * - Uses fetch + CSRF token.
 * - Popup share uses window.open safely.
 * - Toastr is optional: will use alert if toastr is not present.
 * - Prevents “first element fails” bug by not using $.inArray at all.
 */

(function () {
  const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
  const promoteRoute = @json(route('seller.post-promote-product'));

  function notify(type, msg) {
    if (window.toastr && typeof window.toastr[type] === 'function') {
      window.toastr[type](msg);
      return;
    }
    // Fallback: no toastr loaded
    window.alert(msg);
  }

  function openPopup(url, title = 'Social Share', w = 500, h = 400, resize = true) {
    const dualScreenLeft = window.screenLeft !== undefined ? window.screenLeft : window.screenX;
    const dualScreenTop = window.screenTop !== undefined ? window.screenTop : window.screenY;
    const width = window.innerWidth || document.documentElement.clientWidth || screen.width;
    const height = window.innerHeight || document.documentElement.clientHeight || screen.height;

    const left = ((width / 2) - (w / 2)) + dualScreenLeft;
    const top = ((height / 2) - (h / 2)) + dualScreenTop;

    const features = `scrollbars=yes,width=${w},height=${h},top=${top},left=${left},resizable=${resize ? 'yes' : 'no'}`;
    const win = window.open(url, title, features);
    if (win && win.focus) win.focus();
  }

  function buildShareText(title, message) {
    // Encode to prevent URL breakage
    const combined = `${title},${message}`;
    return encodeURIComponent(combined);
  }

  async function postPromote({ talentId, title, message, socialName }) {
    const res = await fetch(promoteRoute, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrf,
        'Accept': 'application/json'
      },
      body: JSON.stringify({
        talent_id: talentId,
        title,
        message,
        social_name: socialName
      })
    });

    const contentType = res.headers.get('content-type') || '';
    const data = contentType.includes('application/json') ? await res.json() : null;

    if (!res.ok) {
      // Attempt to map legacy validation structure
      const ve = data?.validation_errors || data?.errors || null;
      return { ok: false, data, validation: ve };
    }
    return { ok: true, data };
  }

  function setFieldError(id, text) {
    const el = document.getElementById(id);
    if (el) el.textContent = text || '';
  }

  // Filter select (replaces inline onchange="filter(this)")
  const filterSelect = document.getElementById('fsFilterSelect');
  if (filterSelect) {
    filterSelect.addEventListener('change', (e) => {
      const val = e.target.value || '';
      // Keep your existing URL pattern based on Request::segment(4)
      // Example: /seller/products/{days}
      const base = window.location.pathname.split('/').slice(0, 4).join('/'); // adjust if needed
      const next = val ? `${base}/${val}` : base;
      window.location.href = next;
    });
  }

  // Share click handler (event delegation)
  document.addEventListener('click', async (e) => {
    const a = e.target.closest('a.fs-social-share');
    if (!a) return;

    const talentId = a.getAttribute('data-talentid');
    const socialName = a.getAttribute('data-name');

    const titleEl = document.getElementById(`s-title${talentId}`);
    const msgEl = document.getElementById(`commentToShare${talentId}`);

    const title = (titleEl?.value || '').trim();
    const message = (msgEl?.value || '').trim();

    // clear previous errors
    setFieldError(`titleError${talentId}`, '');
    setFieldError(`messageError${talentId}`, '');
    setFieldError(`socialNameError${talentId}`, '');

    if (!title || !message) {
      e.preventDefault();
      notify('error', 'Write something in title and message box.');
      return;
    }

    e.preventDefault();

    const sharingText = buildShareText(title, message);
    let url = a.getAttribute('href') || '';

    // Update per network
    if (socialName === 'twitter') {
      // existing template uses hashtags=
      url = url.replace('hashtags=', `hashtags=${sharingText}`);
    } else if (socialName === 'linkedin') {
      url = url.replace('summary=', `summary=${sharingText}`);
    } else if (socialName === 'facebook') {
      url = url.replace('quote=', `quote=${sharingText}`);
    }

    // Open share popup
    openPopup(url, a.getAttribute('title') || 'Social Share');

    // Post to server (non-blocking UX)
    try {
      const result = await postPromote({ talentId, title, message, socialName });

      if (result.ok) {
        // Reset only the current modal form fields
        if (titleEl) titleEl.value = '';
        if (msgEl) msgEl.value = '';

        // Hide the modal via Bootstrap if present
        const modal = document.getElementById(`myModal-share${talentId}`);
        if (modal && window.jQuery && window.jQuery.fn && window.jQuery.fn.modal) {
          window.jQuery(modal).modal('hide');
        }

        if (result.data?.success) notify('success', result.data.success);
        else notify('success', 'Promotion saved.');
      } else {
        // Validation errors
        const ve = result.validation || {};
        setFieldError(`titleError${talentId}`, ve.title || '');
        setFieldError(`messageError${talentId}`, ve.message || '');
        setFieldError(`socialNameError${talentId}`, ve.social_name || '');
        if (result.data?.error) notify('error', result.data.error);
      }
    } catch (err) {
      notify('error', 'Network error while saving promotion. Please try again.');
    }
  });
})();
</script>
@endpush
