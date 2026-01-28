{{-- 2026 Vite/Ziggy/Inertia-safe partial (app-v2)
     Key changes:
     - Hardens media access (no undefined index, no raw file_exists on relative path)
     - Uses <audio> for mp3/mpeg
     - Removes duplicate/invalid IDs (no repeated id="my-player")
     - LiveStream placeholders become data-driven; WebRTC is moved to app-v2 JS
     - Inline jQuery/WS/AJAX removed from Blade; replaced by config block + data attributes
     - Fixes typos: video/oggy -> video/ogg, "talnets" key not changed (kept as-is to avoid backend mismatch)
--}}

@if(($talents ?? collect())->count() > 0)
  @foreach($talents as $talent)
    @php
      $talentId     = (int) data_get($talent, 'id', 0);
      $slug         = (string) data_get($talent, 'slug', '');
      $title        = (string) data_get($talent, 'title', '');
      $price        = data_get($talent, 'price', '');
      $productInfo  = (string) data_get($talent, 'product_info', '');

      $userId       = (int) data_get($talent, 'getUserData.id', 0);

      $fallbackImg  = asset('assets/images/star-logo.png');

      // Commercial media (preferred)
      $commercialRel = data_get($talent, 'commercialMedia.0.image_path');
      $commercialUrl = null;
      $commercialAbs = null;
      $commercialType = null;
      $commercialExt = null;

      if (is_string($commercialRel) && $commercialRel !== '' && !str_starts_with($commercialRel, 'http')) {
        $commercialAbs = public_path(ltrim($commercialRel, '/'));
        if (is_file($commercialAbs)) {
          $commercialUrl  = asset(ltrim($commercialRel, '/'));
          $commercialType = @mime_content_type($commercialAbs) ?: null;
          $commercialExt  = strtolower(pathinfo($commercialAbs, PATHINFO_EXTENSION));
        }
      }

      // Sample media (fallback)
      $sampleRel = data_get($talent, 'sampleMedia.0.image_path');
      $sampleUrl = null;
      if (is_string($sampleRel) && $sampleRel !== '' && !str_starts_with($sampleRel, 'http')) {
        $sampleAbs = public_path(ltrim($sampleRel, '/'));
        if (is_file($sampleAbs)) $sampleUrl = asset(ltrim($sampleRel, '/'));
      }

      // Live status lookup (fast + safe)
      $isLive = false;
      if (!empty($livestream_data_get)) {
        foreach ($livestream_data_get as $ls) {
          if ((int)($ls->user_id ?? 0) === $userId && (int)($ls->status ?? 0) === 1) { $isLive = true; break; }
        }
      }

      // Decide render mode
      $mode = 'image';
      if ($commercialUrl && $commercialType) {
        if (str_starts_with($commercialType, 'image/')) $mode = 'image';
        elseif (in_array($commercialExt, ['mp4','ogv','webm','mkv'], true)) $mode = 'video';
        elseif (in_array($commercialExt, ['mp3','mpeg'], true)) $mode = 'audio';
      } elseif ($sampleUrl) {
        $mode = 'image';
      }

      $thumbUrl = $commercialUrl ?: ($sampleUrl ?: $fallbackImg);
      $detailUrl = $slug ? route('talent.productInfo', $slug) : 'javascript:void(0);';

      // Awards count already exists on model; keep original behavior
      $awardsCount = (int) data_get($talent, 'get_talent_awards_count', 0);
    @endphp

    <li class="design web photography grid-item wow fadeInUp last-paragraph-no-margin"
        data-talent-id="{{ $talentId }}"
        data-user-id="{{ $userId }}"
        data-live="{{ $isLive ? 1 : 0 }}">
      <figure>
        <div class="portfolio-img bg-extra-dark-gray position-relative text-center overflow-hidden border border-bottom-0">
          <a class="cursor" href="{{ $detailUrl }}">
            {{-- Live preview placeholder (video tag only when live; stream attached by app-v2.js) --}}
            @if($isLive)
              <span class="badge badge-danger position-absolute" style="left:5px;top:5px;z-index:2;">Live</span>
              <video class="fs-remote-video"
                     autoplay
                     playsinline
                     muted
                     style="min-height:16vw;width:95%;background:#000;"></video>

              {{-- Optional poster image behind video (hidden by JS once stream plays) --}}
              <img class="fs-live-poster"
                   src="{{ $thumbUrl }}"
                   alt="{{ e($title ?: 'product') }}"
                   loading="lazy" decoding="async"
                   style="width:100%;height:auto;">
            @else
              {{-- Non-live media rendering --}}
              @if($commercialUrl && $mode === 'video')
                <video autoplay muted loop playsinline preload="metadata" style="width:100%;" controls>
                  <source src="{{ $commercialUrl }}" type="{{ $commercialType ?: 'video/mp4' }}">
                  @if($commercialExt === 'ogv')
                    <source src="{{ $commercialUrl }}" type="video/ogg">
                  @endif
                  Your browser does not support HTML5 video.
                </video>

              @elseif($commercialUrl && $mode === 'audio')
                <audio controls preload="metadata" style="width:100%">
                  <source src="{{ $commercialUrl }}" type="{{ $commercialType ?: 'audio/mpeg' }}">
                  Your browser does not support HTML5 audio.
                </audio>

              @else
                <img src="{{ $thumbUrl }}"
                     alt="{{ e($title ?: 'product') }}"
                     loading="lazy" decoding="async"
                     style="width:100%;height:auto;"
                     onerror="this.onerror=null;this.src='{{ $fallbackImg }}';">
              @endif
            @endif
          </a>
        </div>

        <figcaption class="bg-white p-3 border border-top-0">
          <div class="portfolio-hover-main">
            <div class="portfolio-hover-box">
              <div class="portfolio-hover-content position-relative text-left">

                <a href="{{ $detailUrl }}">
                  <span class="line-height-normal font-weight-600 text-small margin-5px-bottom text-extra-dark-gray display-block pro-tit">
                    {{ $title }}
                  </span>
                </a>

                <p class="text-medium-gray text-extra-small mb-0 pro-info">
                  {{ \Illuminate\Support\Str::limit($productInfo, 35) }}
                </p>

                <p class="d-flex justify-content-between text-primary pt-1 mt-2 pro-pri">
                  <strong>${{ $price }}</strong>
                  <a class="pro-more" href="{{ $detailUrl }}">
                    View more <i class="fa fa-arrow-right" aria-hidden="true"></i>
                  </a>
                </p>

                <p class="trophy-cust mb-0">
                  <i class="fa fa-trophy {{ $awardsCount >= 1 ? 'gold' : 'grey' }}" aria-hidden="true"></i>
                  <i class="fa fa-trophy {{ $awardsCount >= 2 ? 'gold' : 'grey' }}" aria-hidden="true"></i>
                  <i class="fa fa-trophy {{ $awardsCount >= 3 ? 'gold' : 'grey' }}" aria-hidden="true"></i>
                  <i class="fa fa-trophy {{ $awardsCount >= 4 ? 'gold' : 'grey' }}" aria-hidden="true"></i>
                  <i class="fa fa-trophy {{ $awardsCount >= 5 ? 'gold' : 'grey' }}" aria-hidden="true"></i>
                  <span class="cmt-count">({{ $awardsCount }})</span>
                </p>

                {{-- Read more (no inline jQuery; JS toggles via data attributes) --}}
                <a class="moreless-button"
                   href="javascript:void(0);"
                   data-moreless
                   data-target="moretext-{{ $talentId }}">
                  Read more
                </a>

                <p id="moretext-{{ $talentId }}"
                   class="moretext mt-2"
                   style="display:none;margin-top:10px;text-align:justify;">
                  {{ $productInfo }}
                </p>

              </div>
            </div>
          </div>
        </figcaption>
      </figure>
    </li>
  @endforeach
@endif

{{-- Blade should NOT contain the WS/AJAX logic in 2026.
     Provide a small config payload for app-v2.js to bind:
     - WebRTC live previews
     - Filter AJAX
     - Load-more pagination
     - Read-more toggles
--}}
@push('scripts')
<script>
  window.FS = window.FS || {};
  window.FS.talentGrid = window.FS.talentGrid || {};
  window.FS.talentGrid.config = {
    wsUrl: "wss://futurestarr.com:3000",
    routes: {
      filter: @json(route('talent.show')),
      loadMore: @json(route('show.more.talent'))
    },
    csrf: @json(csrf_token())
  };
</script>
@endpush
