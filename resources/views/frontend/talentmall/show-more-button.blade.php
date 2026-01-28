@if(count($totalCount) > count($talents))
    @php
        $lastId = $talents->last()->id ?? null;
    @endphp

    @if($lastId)
        <div class="pagination-row text-center mt-4">
            <a
                href="javascript:void(0);"
                class="btn btn-success"
                data-action="load-more"
                data-last-id="{{ $lastId }}"
            >
                Show more
            </a>

            <span
                class="btn btn-success"
                data-loading
                hidden
            >
                <span class="loding_txt">Loading…</span>
            </span>
        </div>
    @endif
@endif
