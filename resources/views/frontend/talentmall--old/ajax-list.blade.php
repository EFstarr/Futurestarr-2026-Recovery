  @if(count($talents) > 0)
  @foreach($talents as $talent)
    <li class="design web photography grid-item wow fadeInUp last-paragraph-no-margin">
        <figure>
            @php
                $defaultImage = 'assets/images/star-logo.png';
                $mediaPath = $defaultImage;
                $allowedImageTypes = ['image/jpeg', 'image/gif', 'image/png', 'image/bmp', 'image/svg+xml'];
                $allowedVideoTypes = ['mp4', 'ogv', 'mkv'];
                $allowedAudioTypes = ['mp3', 'mpeg'];

                if (!empty($talent->sampleMedia[0]->path_name) && file_exists(public_path($talent->sampleMedia[0]->path_name))) {
                    $mediaPath = $talent->sampleMedia[0]->path_name;
                } elseif (!empty($talent->commercialMedia[0]->image_path) && file_exists(public_path($talent->commercialMedia[0]->image_path))) {
                    $mediaPath = $talent->commercialMedia[0]->image_path;
                }

                $extension = strtolower(pathinfo($mediaPath, PATHINFO_EXTENSION));
                $mimeType = $mediaPath !== $defaultImage ? mime_content_type(public_path($mediaPath)) : null;
            @endphp

            @if(in_array($extension, $allowedVideoTypes))
                <video controls muted autoplay loop poster="{{ asset('assets/images/talent-mall/audio-bg.png') }}">
                    <source src="{{ asset($mediaPath) }}" type="video/{{ $extension === 'ogv' ? 'ogg' : ($extension === 'mkv' ? 'x-matroska' : $extension) }}">
                    Your browser does not support HTML5 video.
                </video>

            @elseif(in_array($extension, $allowedAudioTypes))
                <audio controls>
                    <source src="{{ asset($mediaPath) }}" type="audio/{{ $extension === 'mpeg' ? 'mpeg' : 'mp3' }}">
                    Your browser does not support HTML5 audio.
                </audio>

            @elseif($mimeType && in_array($mimeType, $allowedImageTypes))
                <div class="portfolio-img bg-extra-dark-gray position-relative text-center overflow-hidden border border-bottom-0">
                    <a href="javascript:void(0);" class="cursor">
                        <img src="{{ asset($mediaPath) }}" alt="productInfo"/>
                    </a>
                </div>

            @else
                <div class="portfolio-img bg-extra-dark-gray position-relative text-center overflow-hidden border border-bottom-0">
                    <a href="javascript:void(0);" class="cursor">
                        <img src="{{ asset($defaultImage) }}" alt="default image"/>
                    </a>
                </div>
            @endif

            <figcaption class="bg-white p-3 border border-top-0">
                <div class="portfolio-hover-main">
                    <div class="portfolio-hover-box">
                        <div class="portfolio-hover-content position-relative text-left">
                            <a href="{{ route('talent.productInfo', $talent->slug) }}">
                                <span class="line-height-normal font-weight-600 text-small margin-5px-bottom text-extra-dark-gray display-block pro-tit">{{ $talent->title }}</span>
                            </a>
                            <p class="text-medium-gray text-extra-small mb-0 pro-info">{{ Str::limit($talent->product_info, 35) }}</p>
                            <p class="d-flex justify-content-between text-primary pt-1 mt-2 pro-pri">
                                <strong>${{ $talent->price }}</strong>
                                <a class="pro-more" href="{{ route('talent.productInfo', $talent->slug) }}">View more <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
                            </p>
                        </div>
                    </div>
                </div>
            </figcaption>
        </figure>
    </li>
  @endforeach
@endif
