@extends('layouts.talent')
@section('content')

<style>
  .extra-str {
    font-size: 46px !important;
    line-height: 49px !important;
    font-family: Overpass, sans-serif;
    font-weight: 600 !important;
  }

  .navbar,
  .navbar>.container,
  .navbar>.container-fluid,
  nav {
    background-color: rgb(21, 24, 41) !important;
  }

  .talent-mall-ban-pro {
    margin-top: 72px;
  }

  .talent-mall-ban-pro-raw {
    margin-top: 30px;
  }

  section {
    padding: 0 !important;
    overflow: hidden;
  }
</style>

<section class="pt-5 product-info talent-mall-ban-pro">
  <div class="container">
    <div class="row talent-mall-ban-pro-raw">

      <div class="col-md-3 tm-pi-section-1 text-center">
        <div class="talent-mall-ban-pro-raws-da">
          @php
            $mediaPath = $talentInformation['commercialMedia'][0]->image_path ?? null;
            $defaultImage = asset('assets/images/star-logo.png');

            $allowedImages = ['image/jpeg','image/gif','image/png','image/bmp','image/svg+xml'];
            $allowedAudios = ['audio/mpeg', 'audio/mp3'];
            $allowedVideos = ['video/mp4', 'video/x-matroska', 'video/ogg'];

            $contentType = null;
            if ($mediaPath && file_exists(public_path($mediaPath))) {
                $contentType = mime_content_type(public_path($mediaPath));
            }
          @endphp

          @if(in_array($contentType, $allowedImages))
            <img src="{{ asset($mediaPath) }}" class="product-img" alt="product-img">
          @elseif(in_array($contentType, $allowedAudios))
            <audio controls style="width:100%">
              <source src="{{ asset($mediaPath) }}" type="{{ $contentType }}">
              Your browser does not support HTML5 audio.
            </audio>
          @elseif(in_array($contentType, $allowedVideos))
            <video controls style="width:100%">
              <source src="{{ asset($mediaPath) }}" type="{{ $contentType }}">
              Your browser does not support HTML5 video.
            </video>
          @else
            <img src="{{ $defaultImage }}" class="product-img" alt="default-img">
          @endif

          @include('frontend.talentmall.partials.sidebar', ['talentInformation' => $talentInformation])

        </div>
      </div>

      <div class="col-md-9">
        @include('frontend.talentmall.partials.product-info-main', ['talentInformation' => $talentInformation, 'similarTalent' => $similarTalent])
      </div>

    </div>
  </div>
</section>

@endsection
