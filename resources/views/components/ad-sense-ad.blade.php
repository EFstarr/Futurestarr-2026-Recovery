{{-- Safe fallback for <x-ad-sense-ad slotId="..."/> --}}
@if(!empty($slotId))
  <div class="ad ad-sense" data-slot="{{ $slotId }}"></div>
@else
  <div class="ad ad-sense placeholder"></div>
@endif
