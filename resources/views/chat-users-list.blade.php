{{-- 2026 chat contacts list (Vite/Inertia-safe): NO @vite here; keep app-v2 in layout only --}}

@php
    $fav_users = $fav_users ?? collect();
    $users     = $users ?? collect();

    $defaultAvatar = asset('assets/images/star-logo.png');
    $fallbackAvatar = asset('assets/images/buyer/b-acount.png');

    $resolveProfileLink = function ($user) {
        if (($user->role_id ?? null) == '4') return route('seller-public-profile', $user->public_profile);
        if (($user->role_id ?? null) == '3') return route('buyer-public-profile', $user->public_profile);
        return 'javascript:void(0)';
    };

    $resolveAvatar = function ($user) use ($defaultAvatar) {
        $pic = $user->profile_pic ?? null;
        if (!$pic) return $defaultAvatar;

        if (filter_var($pic, FILTER_VALIDATE_URL)) return $pic;

        try {
            if (\Illuminate\Support\Facades\Storage::exists($pic)) {
                return \Illuminate\Support\Facades\Storage::url($pic);
            }
        } catch (\Throwable $e) {}

        $publicPath = public_path($pic);
        if (is_string($publicPath) && @is_file($publicPath)) {
            return asset($pic);
        }

        return $defaultAvatar;
    };

    $onlineStatus = function ($userId) {
        return \Illuminate\Support\Facades\Cache::has('user_is_online_' . $userId) ? 'online' : 'offline';
    };

    $displayName = function ($user) {
        $name = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
        return $name !== '' ? $name : ($user->username ?? 'User');
    };

    $meId = \Illuminate\Support\Facades\Auth::id();
@endphp

<div class="input-group search_data">
    <label class="sr-only" for="chatSearchInput">Search chats</label>
    <input
        id="chatSearchInput"
        type="text"
        placeholder="Search..."
        class="form-control search chat-s-onup"
        autocomplete="off"
    >
    <div class="input-group-prepend">
        <span class="input-group-text search_btn" aria-hidden="true">
            <i class="fas fa-search"></i>
        </span>
    </div>
</div>

<ul class="contacts" id="contacts" data-fs-component="chat-contacts">
    @if($fav_users->count() > 0)
        <li class="contacts__section">
            <h6 class="contacts__title">Super Star</h6>
        </li>

        @foreach($fav_users as $user)
            @php
                $uid   = $user->user_id ?? null;
                $plink = $resolveProfileLink($user);
                $onOff = $uid ? $onlineStatus($uid) : 'offline';
                $name  = $displayName($user);
                $img   = $resolveAvatar($user);
            @endphp

            <li class="contacts__item">
                <button
                    type="button"
                    class="contacts__row chat-toggle"
                    data-id="{{ $uid }}"
                    data-user="{{ $name }}"
                    data-imgsrc="{{ $img }}"
                    data-plink="{{ $plink }}"
                    data-onoff="{{ $onOff }}"
                    data-email="{{ $user->email }}"
                    aria-label="Open chat with {{ $name }}"
                >
                    <div class="d-flex bd-highlight align-items-center">
                        <div class="img_cont position-relative">
                            <img
                                src="{{ $img }}"
                                class="rounded-circle user_img"
                                alt="{{ $name }}"
                                loading="lazy"
                                decoding="async"
                                onerror="this.onerror=null;this.src='{{ $fallbackAvatar }}';"
                            >
                            <span class="contacts__status" aria-hidden="true">
                                <i class="fa fa-star {{ $onOff === 'online' ? 'text-success' : 'text-warning' }}" aria-hidden="true"></i>
                            </span>
                        </div>

                        <div class="user_info ms-2 text-start">
                            <div class="d-flex align-items-center gap-2">
                                <span class="contacts__name">{{ $name }}</span>

                                <button
                                    type="button"
                                    class="contacts__fav-remove remove-fav-user"
                                    data-id="{{ $uid }}"
                                    title="Remove from Super Star list"
                                    aria-label="Remove {{ $name }} from Super Star list"
                                >
                                    <i class="fa fa-heart text-danger" aria-hidden="true"></i>
                                </button>
                            </div>

                            <p class="contacts__presence mb-0">{{ $onOff }}</p>
                        </div>
                    </div>
                </button>
            </li>
        @endforeach
    @endif

    @if($users->count() > 0)
        <li class="contacts__section">
            <h6 class="contacts__title">Chats</h6>
        </li>

        @foreach($users as $user)
            @php
                $uid   = $user->user_id ?? null;
                $plink = $resolveProfileLink($user);
                $onOff = $uid ? $onlineStatus($uid) : 'offline';
                $name  = $displayName($user);
                $img   = $resolveAvatar($user);
            @endphp

            <li class="contacts__item">
                <button
                    type="button"
                    class="contacts__row chat-toggle"
                    data-id="{{ $uid }}"
                    data-user="{{ $name }}"
                    data-imgsrc="{{ $img }}"
                    data-plink="{{ $plink }}"
                    data-onoff="{{ $onOff }}"
                    data-email="{{ $user->email }}"
                    aria-label="Open chat with {{ $name }}"
                >
                    <div class="d-flex bd-highlight align-items-center">
                        {{-- Keep sender id OUT of repeated loop; attach once via dataset or hidden input outside --}}
                        <div class="img_cont position-relative">
                            <img
                                src="{{ $img }}"
                                class="rounded-circle user_img"
                                alt="{{ $name }}"
                                loading="lazy"
                                decoding="async"
                                onerror="this.onerror=null;this.src='{{ $fallbackAvatar }}';"
                            >
                            <span class="contacts__status" aria-hidden="true">
                                <i class="fa fa-star {{ $onOff === 'online' ? 'text-success' : 'text-warning' }}" aria-hidden="true"></i>
                            </span>
                        </div>

                        <div class="user_info ms-2 text-start">
                            <span class="contacts__name">{{ $name }}</span>
                            <p class="contacts__presence mb-0">{{ $onOff }}</p>
                        </div>
                    </div>
                </button>
            </li>
        @endforeach
    @endif

    @if($users->count() === 0 && $fav_users->count() === 0)
        <li class="contacts__empty">
            <p class="text-danger text-center mb-0">No conversation available.</p>
        </li>
    @endif
</ul>

{{-- Single sender id (avoid duplicate IDs inside loops) --}}
<input id="user_sender_id" type="hidden" value="{{ $meId }}" />

{{-- Move inline styles to app-v2.css (recommended) --}}
{{-- Example CSS to migrate:
.contacts__title { font-size:15px; padding-left:12px; }
.search_data .form-control { width:auto; }
.search_btn { padding: 1.375rem 1.75rem; }
.contacts__row { width:100%; background:transparent; border:0; padding:0; text-align:left; }
.contacts__fav-remove { background:transparent; border:0; padding:0; }
--}}
