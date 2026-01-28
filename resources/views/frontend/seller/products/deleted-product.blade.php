@extends('layouts.talent')

@section('title', 'Deleted Items | Seller')

@section('content')
@vite([
  'resources/css/pages/seller-deleted-items.css',
  'resources/js/pages/seller-deleted-items.js',
])

<div id="seller-header">
  <div id="sub-header" class="container-fluid fs-subheader">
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
        <div class="buyer-form commercial-sec deleted">
          <div class="row">
            <div class="col-md-6">
              <h4 class="mb-3">Deleted Items</h4>
            </div>
            <div class="col-md-6 text-right">
              <a href="{{ route('seller.index') }}" class="back-btn seller-graph-back-btn" title="Go Back" aria-label="Go back">
                <i class="ti-arrow-left" aria-hidden="true"></i>
              </a>
            </div>
          </div>

          @php
            /** @var \Illuminate\Pagination\LengthAwarePaginator|\Illuminate\Support\Collection|null $talents */
            $talents = $talents ?? collect();
            $hasRows = method_exists($talents, 'count') ? $talents->count() > 0 : count($talents) > 0;

            $days = request('days'); // preferred over Request::segment()
            $fallbackImg = asset('assets/images/star-logo.png');
          @endphp

          @if(!$hasRows)
            <div class="alert alert-info mt-3">
              No deleted items found.
            </div>
          @else
            <div class="dash-box-sec table-sec-btn">
              <div class="filter-n-btn-sec">
                <label class="sr-only" for="deletedFilterDays">Filter</label>
                <span class="mr-2">Filter</span>

                <select id="deletedFilterDays" class="form-control b-select fs-filter-select" data-filter-base-url="{{ route('seller.my-deleted-product') }}">
                  <option value="">Default</option>
                  <option value="30" @selected($days == '30')>Last 30 Days</option>
                  <option value="20" @selected($days == '20')>Last 20 Days</option>
                  <option value="10" @selected($days == '10')>Last 10 Days</option>
                </select>
              </div>

              <div class="filter-n-btn-sec">
                {{-- Bulk actions (POST + CSRF) --}}
                <form id="bulkUndoForm" method="POST" action="{{ route('seller.deleted.bulk-restore') }}" class="d-inline">
                  @csrf
                  <input type="hidden" name="ids" id="bulkUndoIds" value="">
                  <button type="submit" class="btn btn-link p-0 fs-action-link" id="delete_records_undo" disabled>
                    <i class="fa fa-undo" aria-hidden="true"></i> Undelete Item
                  </button>
                </form>

                <form id="bulkTrashForm" method="POST" action="{{ route('seller.deleted.bulk-destroy') }}" class="d-inline" onsubmit="return confirm('Permanently delete selected items? This cannot be undone.');">
                  @csrf
                  @method('DELETE')
                  <input type="hidden" name="ids" id="bulkTrashIds" value="">
                  <button type="submit" class="btn btn-link p-0 fs-action-link" id="delete_records_permanently" disabled>
                    <i class="fa fa-trash-o" aria-hidden="true"></i> Trash Completely
                  </button>
                </form>
              </div>
            </div>

            <div class="dash-box-sec commercila tabs-n">
              <div class="img-box-tab">
                <div class="table-data">
                  <div class="table-responsive">
                    <table class="table table-striped fs-table" id="deletedItemsTable">
                      <thead>
                        <tr>
                          <th style="width: 36px;">
                            <input type="checkbox" id="select_all" aria-label="Select all">
                          </th>
                          <th style="width: 70px;">Image</th>
                          <th>Product</th>
                          <th style="width: 160px;">Deleted</th>
                        </tr>
                      </thead>

                      <tbody>
                        @foreach($talents as $talent)
                          @php
                            // Controller should provide a safe thumbnail URL:
                            // $talent->thumbnail_url (preferred). If not, fall back.
                            $thumb = $talent->thumbnail_url ?? null;

                            // If legacy relation is present but missing, avoid errors:
                            if (!$thumb && isset($talent->getCommercila) && !empty($talent->getCommercila->image_url)) {
                              $thumb = $talent->getCommercila->image_url;
                            }

                            $thumb = $thumb ?: $fallbackImg;

                            $deletedAt = $talent->deleted_at ?? null;
                          @endphp

                          <tr>
                            <td>
                              <input
                                type="checkbox"
                                class="emp_checkbox"
                                value="{{ $talent->id }}"
                                data-id="{{ $talent->id }}"
                                aria-label="Select {{ $talent->title }}"
                              >
                            </td>

                            <td class="img-sec">
                              <img
                                src="{{ $thumb }}"
                                alt="Product image"
                                loading="lazy"
                                decoding="async"
                                onerror="this.onerror=null;this.src='{{ $fallbackImg }}';"
                              >
                            </td>

                            <td>
                              <span class="fs-title">{{ $talent->title }}</span>
                            </td>

                            <td>
                              @if($deletedAt)
                                <span class="text-muted">
                                  {{ \Carbon\Carbon::parse($deletedAt)->format('M j, Y') }}
                                </span>
                              @else
                                <span class="text-muted">—</span>
                              @endif
                            </td>
                          </tr>
                        @endforeach
                      </tbody>
                    </table>

                    @if(method_exists($talents, 'links'))
                      <div class="pagination-n">
                        {{ $talents->withQueryString()->links() }}
                      </div>
                    @endif
                  </div>
                </div>
              </div>
            </div>
          @endif

        </div>
      </div>
    </div>
  </div>
</section>

@include('frontend.talent.login')
<a class="scroll-top-arrow" href="javascript:void(0);"><i class="ti-arrow-up"></i></a>
@endsection
