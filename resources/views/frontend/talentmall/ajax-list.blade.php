@if(count($talents) > 0)
  @foreach($talents as $talent)
  <li class="design web photography grid-item wow fadeInUp last-paragraph-no-margin">
    <figure>
      @php
          $defaultImage = asset('assets/images/star-logo.png');
          $mediaPath = $talent->commercialMedia[0]->image_path ?? $talent->sampleMedia[0]->image_path ?? null;
          $allowedImages = ['image/jpeg', 'image/png', 'image/gif', 'image/bmp', 'image/svg+xml'];
          $allowedVideos = ['mp4', 'ogv', 'mkv'];
          $allowedAudios = ['mp3', 'mpeg'];

          $contentType = null;
          $extension = null;

          if ($mediaPath && file_exists(public_path($mediaPath))) {
              $extension = strtolower(pathinfo($mediaPath, PATHINFO_EXTENSION));
              $contentType = mime_content_type(public_path($mediaPath));
          }
      @endphp

      @if(in_array($extension, $allowedVideos))
          <video muted autoplay loop controls style="width: 100%;">
              <source src="{{ asset($mediaPath) }}" type="video/{{ $extension === 'mkv' ? 'x-matroska' : ($extension === 'ogv' ? 'ogg' : 'mp4') }}">
              Your browser does not support HTML5 video.
          </video>
      @elseif(in_array($extension, $allowedAudios))
          <audio controls style="width: 100%;">
              <source src="{{ asset($mediaPath) }}" type="audio/mpeg">
              Your browser does not support HTML5 audio.
          </audio>
      @elseif(in_array($contentType, $allowedImages))
          <a href="javascript:void(0);" class="cursor position-relative">
              <img class="optional_video_live{{ $talent['getUserData']['id'] }}" alt="productInfo" src="{{ asset($mediaPath) }}" style="width: 100%;">
              @php $liveCount = 0; @endphp
              @foreach($livestream_data_get as $livestream)
                  @if($livestream->user_id == $talent['getUserData']['id'] && $livestream->status == 1)
                      @php $liveCount++; @endphp
                      <div class="user_live{{ $talent['getUserData']['id'] }}" style="display: none; position: absolute; padding: 0 6px; background-color: #ef174f; border-radius: 2px; text-transform: uppercase; left:5px; top:5px; color: white; font-weight: 600;">Live</div>
                      <video class="remote-video-stream-view{{$livestream->user_id}}" autoplay style="min-height: 16vw; width: 95%;"></video>
                      <input type="hidden" value="{{ $livestream->user_id }}" class="live_page_userid">
                      <input type="hidden" class="loop_stream_count" value="{{ $liveCount }}">
                  @endif
              @endforeach
          </a>
      @else
          @php
              $sampleImagePath = 'assets/images/star-logo.png';
              if (!empty($talent->sampleMedia[0]->image_path) && file_exists(public_path($talent->sampleMedia[0]->image_path))) {
                  $sampleContentType = mime_content_type(public_path($talent->sampleMedia[0]->image_path));
                  if(in_array($sampleContentType, $allowedImages)) {
                      $sampleImagePath = $talent->sampleMedia[0]->image_path;
                  }
              }
          @endphp
          <a href="javascript:void(0);" class="cursor">
              <img src="{{ asset($sampleImagePath) }}" alt="productInfo" style="width: 100%;">
          </a>
      @endif

      <figcaption class="bg-white p-3 border border-top-0">
        <div class="portfolio-hover-main">
          <div class="portfolio-hover-box">
            <div class="portfolio-hover-content position-relative text-left">
              <a href="{{ route('talent.productInfo', $talent->slug )}}">
                <span class="line-height-normal font-weight-600 text-small margin-5px-bottom text-extra-dark-gray display-block pro-tit">{{ $talent->title }}</span>
              </a>
              <p class="text-medium-gray text-extra-small mb-0 pro-info">{{ Str::limit($talent->product_info,35) }}</p>
              <p class="d-flex justify-content-between text-primary pt-1 mt-2 pro-pri">
                <strong>${{ $talent->price }}</strong>
                <a class="pro-more text-uppercase text-small" href="{{ route('talent.productInfo', $talent->slug )}}">View more <i class="fa fa-arrow-right"></i></a>
              </p>
              <p class="trophy-cust">
                @for($i = 1; $i <= 5; $i++)
                  <i class="fa fa-trophy {{ $talent->get_talent_awards_count >= $i ? 'gold' : 'grey' }}"></i>
                @endfor
                <span class="cmt-count">({{ $talent->get_talent_awards_count }})</span>
                <a class="moreless-button" data-id="{{$talent->id}}" href="javascript:void(0)">Read more</a>
                <p class="moretext{{$talent->id}}" style="display: none; margin-top: 30px; text-align: justify;">{{$talent->product_info}}</p>
              </p>
            </div>
          </div>
        </div>
      </figcaption>
    </figure>
  </li>
  @endforeach
@endif

