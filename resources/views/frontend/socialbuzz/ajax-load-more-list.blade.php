{{-- Social Buzz Feed (2026 re-optimized: Vite/Ziggy/Inertia-safe, 500-error hardened)
     Key fixes:
     - Remove raw PHP counters; use $loop->index for unique IDs.
     - Never mutate Eloquent models inside the view.
     - Fix accidental assignment (=) in role checks to comparisons (==).
     - Fix invalid javascript::void(0) strings.
     - Use Storage/public_path checks instead of file_exists on relative paths.
     - Fix broken video poster attribute quote.
     - Extract per-item computed values into local variables.
     - Keep route names unchanged (Ziggy-safe).
--}}

@php
  use Illuminate\Support\Str;
  use Illuminate\Support\Facades\Storage;

  // helper closures (safe for view)
  $isPublicFile = function (?string $path): bool {
      if (!$path) return false;
      // normalize "public/..." and "storage/..." and plain relative paths
      $p = ltrim($path, '/');
      // common cases:
      // - "storage/xyz.jpg" => public_path("storage/xyz.jpg")
      // - "userImage/..."   => public_path("userImage/...")
      return file_exists(public_path($p));
  };

  $assetOrFallback = function (?string $path, string $fallback) use ($isPublicFile) {
      return ($path && $isPublicFile($path)) ? asset(ltrim($path, '/')) : asset($fallback);
  };

  $mediaExt = function (?string $path): string {
      if (!$path) return '';
      return strtolower(pathinfo(parse_url($path, PHP_URL_PATH) ?? $path, PATHINFO_EXTENSION));
  };
@endphp

@if(($socialBuzzList ?? collect())->count() > 0)

  @foreach($socialBuzzList as $item)
    @php
      // Guard user relation
      $user = $item->getUserData ?? null;
      if (!$user || empty($user['role_id'])) { continue; }

      $roleId = (string)($user['role_id'] ?? '');
      $publicProfile = $user['public_profile'] ?? null;

      // Profile link routing (keep names stable)
      if ($roleId === '4') {
          $profileLink = $publicProfile ? route('seller-public-profile', $publicProfile) : '#';
      } elseif ($roleId === '3') {
          $profileLink = $publicProfile ? route('buyer-public-profile', $publicProfile) : '#';
      } else {
          $profileLink = '#';
      }

      // Sanitize display comment without mutating the model
      $rawComment = (string)($item->comment ?? '');
      $stripped = str_replace(['https://', 'http://', 'www.'], '', $rawComment);
      $commentDisplay = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $stripped) ?: '';

      // Media
      $mediaPath = $item->product_img_path ?? null;
      $ext = $mediaExt($mediaPath);

      // User image
      $profilePic = $user['profile_pic'] ?? null;
      $userImg = $assetOrFallback($profilePic, 'assets/images/social-buzz/logo-listing.png');

      // Per-item unique suffix (no collisions)
      $uid = 'sb_'.$item->id.'_'.$loop->index;

      // Counts (avoid repeated count() calls on null)
      $awardsCount   = isset($item->getSocialBuzzAwards) ? $item->getSocialBuzzAwards->count() : 0;
      $commentsCount = isset($item->getSocialBuzzComments) ? $item->getSocialBuzzComments->count() : 0;
      $ridersCount   = isset($item->getSocialBuzzRiders) ? $item->getSocialBuzzRiders->count() : 0;
      $viewsCount    = isset($item->getSocialBuzzViewcount) ? $item->getSocialBuzzViewcount->count() : 0;

      // Purchase count (more defensive parsing)
      $talentId = '';
      if (!empty($item->product_link)) {
          $parts = explode('/', trim($item->product_link));
          // keep your legacy index behavior but guard it
          $talentId = $parts[5] ?? '';
      }
      $purchaseCount = $talentId ? (int) totalPurchasePerTalent($talentId) : 0;

      $canInteract = (bool)($check ?? false);
      $isOwner = Auth::check() && Auth::id() === (int)($item->posted_by ?? 0);

      // Precompute modal IDs
      $editModalId     = "edit_social_buzz_$uid";
      $commentModalId  = "comment_$uid";
      $awardModalId    = "giveAward_$uid";
      $ridersModalId   = "ridersModal_$uid";
      $viewsModalId    = "viewsModal_$uid";
      $reportModalId   = "reportUser_$uid";
      $purchaseModalId = "purchaseModal_$uid";
      $shareModalId    = "shareModal_$uid";
    @endphp

    <div class="main-sec-listinhg" data-social-buzz-id="{{ $item->id }}">
      <div class="comment-sec align-sec">
        <a target="_blank" rel="noopener" href="{{ $profileLink }}" alt="public-profile">
          <img class="soc-image" src="{{ $userImg }}" alt="Profile Image Future Starr" loading="lazy">
        </a>

        <span>{{ $user['username'] ?? '' }}</span>

        @if($isOwner)
          <div class="pull-right">
            <a class="text-danger" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#{{ $editModalId }}">
              <i class="fa fa-pencil" title="Edit Social Buzz"></i>
            </a>
          </div>
        @endif
      </div>

      <div class="message-box align-sec">
        <div class="dash-heading colorClass">
          <h3>{{ $commentDisplay }}</h3>
        </div>

        {{-- MEDIA RENDER --}}
        @if($mediaPath)
          @php $mediaExists = file_exists(public_path(ltrim($mediaPath, '/'))); @endphp

          @if(in_array($ext, ['jpg','jpeg','png','jfif','gif'], true) && $mediaExists)
            <img
              data-id="{{ $item->id }}"
              class="img-fluid js-click-video"
              src="{{ asset(ltrim($mediaPath, '/')) }}"
              alt="Social Buzz Image"
              loading="lazy"
            >
          @elseif($ext === 'mp4' && $mediaExists)
            <video
              data-id="{{ $item->id }}"
              muted
              autoplay
              loop
              class="js-click-video"
              poster="{{ asset('assets/images/music-background.png') }}"
              style="width:100%;height:200px;"
              controls
              playsinline
              preload="metadata"
            >
              <source src="{{ asset(ltrim($mediaPath, '/')) }}" type="video/mp4">
              Your browser does not support HTML5 video.
            </video>
          @elseif(in_array($ext, ['mp3','ogg','wav'], true) && $mediaExists)
            <audio
              controls
              preload="metadata"
              style="width:100%;"
            >
              <source src="{{ asset(ltrim($mediaPath, '/')) }}" type="audio/{{ $ext === 'mp3' ? 'mpeg' : $ext }}">
              Your browser does not support HTML5 audio.
            </audio>
          @endif
        @endif
      </div>

      <div class="socail-box">
        <ul>
          {{-- Awards --}}
          <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#{{ $canInteract ? $awardModalId : 'register_my_model' }}">
            <li>
              <img src="{{ asset('assets/images/social-buzz/cup.png') }}" alt="award" loading="lazy">
              &nbsp;{{ $awardsCount }}&nbsp;Awards
            </li>
          </a>

          {{-- Comments --}}
          <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#{{ $canInteract ? $commentModalId : 'register_my_model' }}">
            <li>
              <img src="{{ asset('assets/images/social-buzz/chat.png') }}" alt="chat" loading="lazy">
              &nbsp;{{ $commentsCount }}&nbsp;Comments
            </li>
          </a>

          {{-- Share --}}
          <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#{{ $canInteract ? $shareModalId : 'register_my_model' }}">
            <li>
              <img src="{{ asset('assets/images/social-buzz/share.png') }}" alt="Share" loading="lazy">
              Share
            </li>
          </a>

          {{-- Purchase --}}
          <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#{{ $canInteract ? $purchaseModalId : 'register_my_model' }}">
            <li>
              <img src="{{ asset('assets/images/social-buzz/cart.png') }}" alt="Cart" loading="lazy">
              {{ $canInteract ? $purchaseCount.' Purchase' : 'Purchase' }}
            </li>
          </a>

          {{-- Riders --}}
          <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#{{ $canInteract ? $ridersModalId : 'register_my_model' }}">
            <li>
              <img class="riders" src="{{ asset('assets/images/rider-green.png') }}" alt="Riders" loading="lazy">
              &nbsp;{{ $ridersCount }}&nbsp;Riders
            </li>
          </a>

          {{-- Views --}}
          <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#{{ $canInteract ? $viewsModalId : 'register_my_model' }}">
            <li>
              <img class="riders" src="{{ asset('assets/images/view.png') }}" alt="Views" loading="lazy">
              &nbsp;{{ $viewsCount }}&nbsp;Views
            </li>
          </a>
        </ul>

        <div class="report-sec">
          <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#{{ $canInteract ? $reportModalId : 'register_my_model' }}">
            <img src="{{ asset('assets/images/social-buzz/flag.png') }}" alt="Report" loading="lazy"> Report
          </a>
        </div>
      </div>
    </div>

    {{-- ========================= MODALS (IDs now stable + unique) ========================= --}}

    {{-- Edit Social Buzz --}}
    @if($isOwner)
      <div class="modal fade report-user" id="{{ $editModalId }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              <h4 class="modal-title">Edit Social Buzz</h4>
            </div>

            <div class="modal-body">
              <div class="centered-modal-body">
                <form id="edit_social_buzz_form_{{ $item->id }}" method="POST" enctype="multipart/form-data">
                  @csrf
                  <input type="hidden" name="social_buzz_id" value="{{ $item->id }}">

                  <div class="form-group">
                    <textarea class="form-control" name="comment" id="comment{{ $item->id }}" required rows="3">{{ $rawComment }}</textarea>
                  </div>

                  <div class="form-group">
                    <select class="form-control" id="product_link{{ $item->id }}" name="product_link">
                      <option value="">Please choose product</option>
                      @if(!empty($products))
                        @foreach($products as $value)
                          @php $pUrl = url('talent-mall/product-info/'.$value->id); @endphp
                          <option value="{{ $pUrl }}" {{ ($item->product_link ?? '') === $pUrl ? 'selected' : '' }}>
                            {{ $value->title }}
                          </option>
                        @endforeach
                      @else
                        <option value="" style="color:red;">No Product Available</option>
                      @endif
                    </select>
                  </div>

                  <div class="form-group">
                    <input
                      class="form-control"
                      type="file"
                      title="Add Image(jpeg,png,jpg), Audio(Mp3), Video(Mp4)"
                      id="chooseFile_edit{{ $item->id }}"
                      name="social_buzz_file"
                    >
                  </div>

                  <input type="hidden" name="previous_file" value="{{ $mediaPath }}">

                  <img style="height:150px;width:300px;display:none;" id="show_image_edit{{ $item->id }}" src="#" alt="image preview">
                  <audio id="sound_edit{{ $item->id }}" controls style="display:none;width:100%;"></audio>
                  <video height="400" width="400" controls id="video_here1_edit{{ $item->id }}" style="display:none;">
                    <source src="" id="video_here_edit{{ $item->id }}">
                    Your browser does not support HTML5 video.
                  </video>

                  <button type="submit" id="edit_button{{ $item->id }}" class="pi-btn">Save</button>

                  <div id="loader{{ $item->id }}" style="display:none;">
                    <p>
                      Your file is uploading
                      <img src="{{ asset('assets/images/loading.gif') }}" width="32" height="32" alt="Loading" loading="lazy">
                    </p>
                  </div>
                </form>
              </div>
            </div>

          </div>
        </div>
      </div>
    @endif

    {{-- Comment Modal --}}
    <div class="modal fade" id="{{ $commentModalId }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <h4 class="modal-title">Leave a comment</h4>
          </div>

          <div class="modal-body">
            <div class="centered-modal-body">
              <textarea class="form-control" id="comment_txt{{ $item->id }}" placeholder="Your Comment.."></textarea>

              <div class="row">
                <div class="col-md-12" style="height:250px;overflow-y:auto;">
                  @if(isset($item->getSocialBuzzComments) && $item->getSocialBuzzComments->count() > 0)
                    @foreach($item->getSocialBuzzComments as $comment)
                      @php
                        $cb = $comment->commentBy ?? null;
                        if (!$cb) continue;

                        $cbRole = (string)($cb['role_id'] ?? '');
                        if ($cbRole === '3') {
                          $cLink = !empty($cb['public_profile']) ? route('buyer-public-profile', $cb['public_profile']) : '#';
                        } elseif ($cbRole === '4') {
                          $cLink = !empty($cb['public_profile']) ? route('seller-public-profile', $cb['public_profile']) : '#';
                        } else {
                          $cLink = '#';
                        }

                        $cImg = $assetOrFallback($cb['profile_pic'] ?? null, 'assets/images/profile.png');
                      @endphp

                      <div class="pop-content">
                        <a target="_blank" rel="noopener" href="{{ $cLink }}" alt="profile link">
                          <img class="circular img-40" src="{{ $cImg }}" alt="Comment user" loading="lazy">
                        </a>
                        <div class="content-sec-pop">
                          <h6>{{ $cb['first_name'] ?? '' }} {{ $cb['last_name'] ?? '' }}</h6>
                          <span>{{ $comment->post_comment ?? '' }}</span>
                        </div>
                      </div>
                    @endforeach
                  @else
                    <div class="pop-content">
                      <p>No Comment Yet.</p>
                    </div>
                  @endif
                </div>
              </div>

            </div>
          </div>

          <div class="modal-footer">
            <button class="btn btn-danger btn-d" type="button" onclick="commentSave('{{ $item->id }}')">SAVE</button>
            <button class="btn btn-default btn-d" data-bs-dismiss="modal" type="button">CANCEL</button>
          </div>
        </div>
      </div>
    </div>

    {{-- Awards Modal --}}
    <div class="modal fade" id="{{ $awardModalId }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <h5 class="pull-right">
              <i class="fa fa-trophy" aria-hidden="true"></i>
              <span style="color:black">( {{ $awardsCount }} )</span>&nbsp;Awards
            </h5>
            <h4 class="modal-title">Awards</h4>
          </div>

          <div class="modal-body">
            <div class="centered-modal-body">
              @if(isset($item->alreadyAwarded) && $item->alreadyAwarded->count() > 0)
                <div>
                  <span class="emoji">&#x1F44D;</span>
                  <h4>You have already awarded this talent.</h4>
                </div>
              @else
                <div>
                  <h4>Are you sure to award this talent?</h4>
                  <button type="button" class="btn btn-danger" onclick="addAward('{{ $item->id }}')">SAVE</button>
                  <button type="button" class="btn btn-default btn-d" data-bs-dismiss="modal">CANCEL</button>
                </div>
              @endif
            </div>

            <div class="modal-footer-awards">
              <div class="fanbase-background">
                <h5>Fan Base</h5>
              </div>

              @if(isset($item->getSocialBuzzAwards) && $item->getSocialBuzzAwards->count() > 0)
                @foreach($item->getSocialBuzzAwards as $fanbase)
                  @php
                    $ab = $fanbase->awardBy ?? null;
                    if (!$ab) continue;

                    $abRole = (string)($ab['role_id'] ?? '');
                    if ($abRole === '3') {
                      $aLink = !empty($ab['public_profile']) ? route('buyer-public-profile', $ab['public_profile']) : '#';
                    } elseif ($abRole === '4') {
                      $aLink = !empty($ab['public_profile']) ? route('seller-public-profile', $ab['public_profile']) : '#';
                    } else {
                      $aLink = '#';
                    }
                    $aImg = $assetOrFallback($ab['profile_pic'] ?? null, 'assets/images/profile.png');
                  @endphp

                  <div class="pop-content">
                    <a target="_blank" rel="noopener" href="{{ $aLink }}" alt="profile link">
                      <img class="circular img-40" src="{{ $aImg }}" alt="Award user" loading="lazy">
                    </a>
                    <div class="content-sec-pop">
                      <h6>{{ $ab['first_name'] ?? '' }} {{ $ab['last_name'] ?? '' }}</h6>
                    </div>
                  </div>
                @endforeach
              @else
                <div class="no-fanbase-data-found">
                  <h5>No one awarded this talent yet!</h5>
                </div>
              @endif
            </div>
          </div>

        </div>
      </div>
    </div>

    {{-- Riders Modal --}}
    <div class="modal fade" id="{{ $ridersModalId }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <h5 class="pull-right">
              <img class="hover-images mcycle" src="{{ asset('assets/images/rider-green.png') }}" alt="Riders" loading="lazy">
              <span style="color:black">( {{ $ridersCount }} )</span>&nbsp;Riders
            </h5>
            <h4 class="modal-title">Riders</h4>
          </div>

          <div class="modal-body">
            <div class="centered-modal-body">
              @if(isset($item->selfRider) && $item->selfRider->count() > 0)
                <div>
                  <span class="emoji">&#x1F44D;</span>
                  <h4>You are already a rider to this talent.</h4>
                </div>
              @else
                <div>
                  <h4>Are you ready to ride?</h4>
                  <button type="button" class="btn btn-danger" onclick="addRider('{{ $item->id }}')">SAVE</button>
                  <button type="button" class="btn btn-default btn-d" data-bs-dismiss="modal">CANCEL</button>
                </div>
              @endif
            </div>

            <div class="modal-footer-awards">
              <div class="fanbase-background"><h5>Fan Base</h5></div>

              @if(isset($item->getSocialBuzzRiders) && $item->getSocialBuzzRiders->count() > 0)
                @foreach($item->getSocialBuzzRiders as $fanbase)
                  @php
                    $rb = $fanbase->rideBy ?? null;
                    if (!$rb) continue;

                    $rbRole = (string)($rb['role_id'] ?? '');
                    if ($rbRole === '3') {
                      $rLink = !empty($rb['public_profile']) ? route('buyer-public-profile', $rb['public_profile']) : '#';
                    } elseif ($rbRole === '4') {
                      $rLink = !empty($rb['public_profile']) ? route('seller-public-profile', $rb['public_profile']) : '#';
                    } else {
                      $rLink = '#';
                    }
                    $rImg = $assetOrFallback($rb['profile_pic'] ?? null, 'assets/images/profile.png');
                  @endphp

                  <div class="pop-content">
                    <a target="_blank" rel="noopener" href="{{ $rLink }}" alt="profile link">
                      <img class="circular img-40" src="{{ $rImg }}" alt="Rider user" loading="lazy">
                    </a>
                    <div class="content-sec-pop">
                      <h6>{{ $rb['first_name'] ?? '' }} {{ $rb['last_name'] ?? '' }}</h6>
                    </div>
                  </div>
                @endforeach
              @else
                <div class="no-fanbase-data-found"><h5>No Riders yet!</h5></div>
              @endif
            </div>
          </div>

        </div>
      </div>
    </div>

    {{-- Views Modal --}}
    <div class="modal fade" id="{{ $viewsModalId }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <h5 class="pull-right">
              <span style="color:black">( {{ $viewsCount }} )</span>&nbsp;Views
            </h5>
            <h4 class="modal-title">Views</h4>
          </div>

          <div class="modal-body">
            <div class="modal-footer-awards">
              @if(isset($item->getSocialBuzzViewcount) && $item->getSocialBuzzViewcount->count() > 0)
                @foreach($item->getSocialBuzzViewcount as $fanbase)
                  @php
                    $vb = $fanbase->viewBy ?? null;
                    if (!$vb) continue;

                    $vbRole = (string)($vb['role_id'] ?? '');
                    if ($vbRole === '3') {
                      $vLink = !empty($vb['public_profile']) ? route('buyer-public-profile', $vb['public_profile']) : '#';
                    } elseif ($vbRole === '4') {
                      $vLink = !empty($vb['public_profile']) ? route('seller-public-profile', $vb['public_profile']) : '#';
                    } else {
                      $vLink = '#';
                    }
                    $vImg = $assetOrFallback($vb['profile_pic'] ?? null, 'assets/images/profile.png');
                  @endphp

                  <div class="pop-content">
                    <a target="_blank" rel="noopener" href="{{ $vLink }}" alt="profile link">
                      <img class="circular img-40" src="{{ $vImg }}" alt="Viewer" loading="lazy">
                    </a>
                    <div class="content-sec-pop">
                      <h6>{{ $vb['first_name'] ?? '' }} {{ $vb['last_name'] ?? '' }}</h6>
                    </div>
                  </div>
                @endforeach
              @else
                <div class="no-fanbase-data-found"><h5>No Views yet!</h5></div>
              @endif
            </div>
          </div>

        </div>
      </div>
    </div>

    {{-- Report Modal --}}
    <div class="modal fade report-user" id="{{ $reportModalId }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <h4 class="modal-title">Report</h4>
          </div>
          <div class="modal-body">
            <div class="centered-modal-body">
              @if(($item->report ?? '0') === '1')
                <h4>Flag this user for inappropriate behaviour</h4>
                <button type="button" class="btn btn-danger" onclick="reportUser('{{ $item->id }}','{{ $item->user_id }}')">YES</button>
                <button type="button" class="btn btn-default btn-d" data-bs-dismiss="modal">CANCEL</button>
              @else
                <h4>You have already flagged this user for inappropriate behaviour.</h4>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- Purchase Modal --}}
    <div class="modal fade report-user" id="{{ $purchaseModalId }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <h4 class="modal-title">Purchase</h4>
          </div>
          <div class="modal-body">
            @if(!empty($item->product_link))
              <div class="centered-modal-body">
                <h4>Would you like to purchase?</h4>
                <a class="btn btn-danger" href="{{ $item->product_link }}" target="_blank" rel="noopener">YES</a>
                <button type="button" class="btn btn-default btn-d" data-bs-dismiss="modal">CANCEL</button>
              </div>
            @else
              <div class="centered-modal-body">
                <h4>No product added to purchase..Keep exploring on <b class="text-danger">Future Starr Social Buzz</b></h4>
              </div>
            @endif
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default btn-d" data-bs-dismiss="modal">CANCEL</button>
          </div>
        </div>
      </div>
    </div>

    {{-- Share Modal --}}
    <div class="modal fade share-modal" id="{{ $shareModalId }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <h4 class="modal-title">Share</h4>
          </div>

          <div class="modal-body">
            @if(!empty($item->product_link))
              <div class="form-group">
                <ul class="nav">
                  <li class="list-item-facebook">
                    <a href="http://www.facebook.com/sharer.php?u={{ urlencode($item->product_link) }}"
                       target="_blank" rel="noopener"
                       class="social-btn-facebook btn modal-btn btn-bg customer share">
                      <i class="fa fa-facebook"></i>
                      <span class="separator"></span> FACEBOOK
                    </a>
                  </li>

                  <li class="list-item-instagram">
                    {{-- If you still want Google+, replace with a supported share target; leaving legacy structure intact --}}
                    <a href="https://plus.google.com/share?url={{ urlencode($item->product_link) }}"
                       target="_blank" rel="noopener"
                       class="social-btn-instagram btn modal-btn btn-bg customer share">
                      <i class="fa fa-google-plus"></i>
                      <span class="separator"></span> GOOGLE +
                    </a>
                  </li>

                  <li class="list-item-twitter">
                    <a href="http://twitter.com/share?text={{ urlencode('share') }}&url={{ urlencode($item->product_link) }}"
                       target="_blank" rel="noopener"
                       class="social-btn-twitter btn modal-btn btn-bg customer share">
                      <i class="fa fa-twitter"></i>
                      <span class="separator"></span> TWITTER
                    </a>
                  </li>

                  <li class="list-item-linkedin">
                    <a href="http://www.linkedin.com/shareArticle?mini=true&amp;url={{ urlencode($item->product_link) }}"
                       target="_blank" rel="noopener"
                       class="social-btn-linkedin btn modal-btn btn-bg customer share">
                      <i class="fa fa-linkedin"></i>
                      <span class="separator"></span> LINKEDIN
                    </a>
                  </li>
                </ul>
              </div>
            @else
              <h4 class="text-center">No product added to share..Keep exploring on <b class="text-danger">Future Starr Social Buzz</b></h4>
            @endif
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-default btn-d" data-bs-dismiss="modal">CANCEL</button>
          </div>
        </div>
      </div>
    </div>

  @endforeach

@endif
