{{-- resources/views/frontend/talentmall/product-info.blade.php (example)
     2026 cleanup: remove inline CSS, harden media detection, avoid file_exists(public_path()) pitfalls,
     prepare for Vite/app-v2 + Ziggy + Inertia coexistence. --}}

@extends('layouts.talent')

@push('styles')
  {{-- Move these rules into resources/css/app-v2.css ASAP; keeping here only to avoid breaking layout today --}}
  <style>
    .extra-str{
      font-size:46px!important;line-height:49px!important;
      font-family:Overpass,sans-serif;font-weight:600!important;
    }
    .navbar,.navbar>.container,.navbar>.container-fluid,nav{
      background-color:rgb(21,24,41)!important;
    }
    .talent-mall-ban-pro{margin-top:72px}
    .talent-mall-ban-pro-raw{margin-top:30px}
    section{padding:0!important;overflow:hidden}
  </style>
@endpush

@section('content')
<section class="pt-5 product-info talent-mall-ban-pro">
  <div class="container">
    <div class="row talent-mall-ban-pro-raw">

      <div class="col-md-3 tm-pi-section-1 text-center">
        <div class="talent-mall-ban-pro-raws-da">
          @php
            // If your media is stored via Storage (recommended), switch to Storage::disk(...)->exists()
            // For now we safely resolve a public-path candidate.
            $mediaRel = data_get($talentInformation, 'commercialMedia.0.image_path'); // e.g. "uploads/...."
            $defaultImage = asset('assets/images/star-logo.png');

            $allowedImages = ['image/jpeg','image/png','image/gif','image/webp','image/svg+xml','image/bmp'];
            $allowedAudios = ['audio/mpeg','audio/mp3','audio/ogg','audio/wav'];
            $allowedVideos = ['video/mp4','video/ogg','video/webm','video/x-matroska'];

            $mediaPublicPath = null;
            $contentType = null;

            // Guard against empty/absolute/remote values that can cause warnings.
            if (is_string($mediaRel) && $mediaRel !== '' && !str_starts_with($mediaRel, 'http')) {
              $mediaPublicPath = public_path(ltrim($mediaRel, '/'));
              if (is_file($mediaPublicPath)) {
                // mime_content_type() can throw warnings in some environments; suppress + null-safe.
                $contentType = @mime_content_type($mediaPublicPath) ?: null;
              }
            }

            $mediaUrl = ($mediaRel && is_string($mediaRel) && !str_starts_with($mediaRel, 'http'))
              ? asset(ltrim($mediaRel, '/'))
              : null;
          @endphp

          @if($contentType && in_array($contentType, $allowedImages, true) && $mediaUrl)
            <img
              src="{{ $mediaUrl }}"
              class="product-img img-fluid"
              alt="{{ e(data_get($talentInformation, 'title', 'Product media')) }}"
              loading="lazy"
              decoding="async"
              onerror="this.onerror=null;this.src='{{ $defaultImage }}';"
            >
          @elseif($contentType && in_array($contentType, $allowedAudios, true) && $mediaUrl)
            <audio controls preload="metadata" style="width:100%">
              <source src="{{ $mediaUrl }}" type="{{ $contentType }}">
              Your browser does not support HTML5 audio.
            </audio>
          @elseif($contentType && in_array($contentType, $allowedVideos, true) && $mediaUrl)
            <video controls preload="metadata" playsinline style="width:100%">
              <source src="{{ $mediaUrl }}" type="{{ $contentType }}">
              Your browser does not support HTML5 video.
            </video>
          @else
            <img
              src="{{ $defaultImage }}"
              class="product-img img-fluid"
              alt="default-img"
              loading="lazy"
              decoding="async"
            >
          @endif

          {{-- Keep partials Blade-safe. No @vite here; layout owns app-v2 --}}
          @include('frontend.talentmall.partials.sidebar', [
            'talentInformation' => $talentInformation
          ])
        </div>
      </div>

      <div class="col-md-9">
        @include('frontend.talentmall.partials.product-info-main', [
          'talentInformation' => $talentInformation,
          'similarTalent' => $similarTalent
        ])
      </div>

    </div>
  </div>
</section>
@endsection
