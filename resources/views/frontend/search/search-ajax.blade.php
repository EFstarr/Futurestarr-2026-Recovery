{{-- 2026 Optimized Category Cards (AJAX append safe, no duplication, fixed CSS url syntax) --}}

@php
  $isOddStart = ($event ?? 'odd') === 'odd';
  $j = 0;
  $i = 0;

  // Helper: safe banner url (fallback prevents broken UI and reduces 500-risk from missing files)
  $fallbackBanner = asset('assets/images/maxresdefault.jpg');
@endphp

@if(!empty($categories) && count($categories) > 0)

  @foreach($categories as $catagory)

    @php
      // Alternate layout direction based on event + counter pattern you already used.
      // When $layoutFlip is true, text-left / image-right (or vice versa).
      $layoutFlip = ($i <= 1 && $j < 1);

      // Event decides which side starts first.
      // For "odd" event: first item shows TEXT first then IMAGE.
      // For "even" event: first item shows IMAGE first then TEXT.
      $textFirst = $isOddStart ? $layoutFlip : !$layoutFlip;

      // Next chunk should flip for the next ajax call
      $nextEvent = $isOddStart ? 'even' : 'odd';

      // Banner URL fix (your original code had malformed url(...) syntax)
      $bannerPath = !empty($catagory->catagory_banner) ? $catagory->catagory_banner : null;
      $bannerUrl = $bannerPath ? asset($bannerPath) : $fallbackBanner;

      $desc = isset($catagory->catagory_desc) ? strip_tags($catagory->catagory_desc) : '';
      $descShort = \Illuminate\Support\Str::limit($desc, 200);

      // Defensive: slug + name
      $name = $catagory->name ?? 'Category';
      $slug = $catagory->slug ?? null;
      $href = $slug ? route('search.index', $slug) : 'javascript:void(0)';
    @endphp

    <div class="col-lg-6 mb-4 mb-sm-0 post-id" id="{{ $catagory->id }}" data-even-odd="{{ $nextEvent }}">
      <div class="row h-100">

        @if($textFirst)
          {{-- TEXT --}}
          <div class="order-2 order-lg-1 d-flex flex-column col-sm-6 p-5 position-relative bg-extra-dark-gray wow fadeIn" data-wow-delay="0.2s">
            <div class="alt-font text-extra-large text-white mb-3">{{ $name }}</div>

            <p class="mb-4" style="color:#fff !important;">
              {{ $descShort }}
            </p>

            <div class="mt-auto">
              <a href="{{ $href }}" class="btn btn-transparent-white btn-small border-radius-4" @if(!$slug) aria-disabled="true" @endif>
                <i class="fa fa-play-circle icon-very-small mr-2" aria-hidden="true"></i>
                Read More
              </a>
            </div>
          </div>

          {{-- IMAGE --}}
          <div
            class="order-1 order-lg-2 col-sm-6 p-0 xs-height-300px cover-background position-relative wow fadeIn"
            style="background-image: url('{{ $bannerUrl }}'); background-size: cover; background-position: center;"
            role="img"
            aria-label="{{ $name }} banner"
          ></div>

        @else
          {{-- IMAGE --}}
          <div
            class="col-sm-6 p-0 xs-height-300px cover-background position-relative wow fadeIn"
            style="background-image: url('{{ $bannerUrl }}'); background-size: cover; background-position: center;"
            role="img"
            aria-label="{{ $name }} banner"
          ></div>

          {{-- TEXT --}}
          <div class="d-flex flex-column col-sm-6 p-5 position-relative bg-extra-dark-gray wow fadeIn" data-wow-delay="0.2s">
            <div class="alt-font text-extra-large text-white mb-3">{{ $name }}</div>

            <p class="mb-4" style="color:#fff !important;">
              {{ $descShort }}
            </p>

            <div class="mt-auto">
              <a href="{{ $href }}" class="btn btn-transparent-white btn-small border-radius-4" @if(!$slug) aria-disabled="true" @endif>
                <i class="fa fa-play-circle icon-very-small mr-2" aria-hidden="true"></i>
                Read More
              </a>
            </div>
          </div>
        @endif

      </div>
    </div>

    @php
      // Preserve your original flip math
      if ($j == 2) { $i = 0; $j = 0; }
      elseif ($i == 1) { $j++; }
      elseif ($i < 1) { $i++; }
    @endphp

  @endforeach

@endif
