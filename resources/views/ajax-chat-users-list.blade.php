{{-- 2026 Vite/Inertia-safe chat user list (NO @vite here; keep in layout only) --}}

@php
    // Normalize collections (avoid count() on null)
    $fav_users = $fav_users ?? collect();
    $users     = $users ?? collect();

    // Centralize default avatar
    $defaultAvatar = asset('assets/images/star-logo.png');

    // Helper: resolve public profile link by role (NO route renames)
    $resolveProfileLink = function ($user) {
        if (($user->role_id ?? null) == '4') return route('seller-public-profile', $user->public_profile);
        if (($user->role_id ?? null) == '3') return route('buyer-public-profile', $user->public_profile);
        return 'javascript:void(0)';
    };

    // Helper: resolve avatar safely (avoid file_exists pitfalls + support local/remote)
    $resolveAvatar = function ($user) use ($defaultAvatar) {
        $pic = $user->profile_pic ?? null;
        if (!$pic) return $defaultAvatar;

        // If it's a full URL, use it as-is
        if (filter_var($pic, FILTER_VALIDATE_URL)) return $pic;

        // If it's a storage path, prefer Storage::exists (no 500 risk)
        try {
            if (\Illuminate\Support\Facades\Storage::exists($pic)) {
                return \Illuminate\Support\Facades\Storage::url($pic);
            }
        } catch (\Throwable $e) {
            // fall through to asset/path check
        }

        // If it's a public relative path, check on disk safely
        $publicPath = public_path($pic);
        if (is_string($publicPath) && @is_file($publicPath)) {
            return asset($pic);
        }

        return $defaultAvatar;
    };

    // Helper: online flag
    $isOnline = function ($userId) {
        return \Illuminate\Support\Facades\Cache::has('user_is_online_' . $userId);
    };
@endphp

{{-- SUPER STAR --}}
@if($fav_users->count() > 0)
    <h6 class="fs-chat-section-title">Super Star</h6>

    @foreach($fav_users as $user)
        @php
            $uid         = $user->user_id ?? null;
            $online      = $uid ? $isOnline($uid) : false;
            $onOff       = $online ? 'online' : 'offline';
            $profileLink = $resolveProfileLink($user);
            $avatarSrc   = $resolveAvatar($user);
            $displayName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
            $displayName = $displayName !== '' ? $displayName : ($user->username ?? 'User');
        @endphp

        <li class="fs-chat-item cssdss-{{ $uid }}">
            <button
                type="button"
                class="fs-chat-toggle chat-toggle"
                data-id="{{ $uid }}"
                data-user="{{ $user->username }}"
                data-imgsrc="{{ $avatarSrc }}"
                data-plink="{{ $profileLink }}"
                data-onoff="{{ $onOff }}"
                data-email="{{ $user->email }}"
                aria-label="Open chat with {{ $displayName }}"
            >
                <div class="d-flex bd-highlight align-items-center">
                    <div class="img_cont position-relative">
                        <img
                            src="{{ $avatarSrc }}"
                            alt="{{ $displayName }}"
                            class="rounded-circle user_img"
                            loading="lazy"
                            decoding="async"
                        />
                        <span class="fs-chat-status" data-status="{{ $onOff }}" aria-hidden="true">
                            <i class="fa fa-star {{ $online ? 'text-success' : 'text-warning' }}" aria-hidden="true"></i>
                        </span>
                    </div>

                    <div class="user_info ms-2 text-start">
                        <div class="d-flex align-items-center gap-2">
                            <span class="fs-chat-name">{{ $displayName }}</span>

                            <button
                                type="button"
                                class="fs-chat-fav-remove remove-fav-user"
                                data-id="{{ $uid }}"
                                title="Remove from Super Star list"
                                aria-label="Remove {{ $displayName }} from Super Star list"
                            >
                                <i class="fa fa-heart text-danger" aria-hidden="true"></i>
                            </button>
                        </div>

                        <p class="fs-chat-presence mb-0">{{ $online ? 'online' : 'offline' }}</p>
                    </div>
                </div>
            </button>
        </li>
    @endforeach
@endif

{{-- CHATS --}}
@if($users->count() > 0)
    <h6 class="fs-chat-section-title">Chats</h6>

    @foreach($users as $user)
        @php
            $uid         = $user->user_id ?? null;
            $online      = $uid ? $isOnline($uid) : false;
            $onOff       = $online ? 'online' : 'offline';
            $profileLink = $resolveProfileLink($user);
            $avatarSrc   = $resolveAvatar($user);
            $displayName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
            $displayName = $displayName !== '' ? $displayName : ($user->username ?? 'User');
        @endphp

        <li class="fs-chat-item">
            <button
                type="button"
                class="fs-chat-toggle chat-toggle"
                data-id="{{ $uid }}"
                data-user="{{ $user->username }}"
                data-imgsrc="{{ $avatarSrc }}"
                data-plink="{{ $profileLink }}"
                data-onoff="{{ $onOff }}"
                data-email="{{ $user->email }}"
                aria-label="Open chat with {{ $displayName }}"
            >
                <div class="d-flex bd-highlight align-items-center">
                    <div class="img_cont position-relative">
                        <img
                            src="{{ $avatarSrc }}"
                            alt="{{ $displayName }}"
                            class="rounded-circle user_img"
                            loading="lazy"
                            decoding="async"
                        />
                        <span class="fs-chat-status" data-status="{{ $onOff }}" aria-hidden="true">
                            <i class="fa fa-star {{ $online ? 'text-success' : 'text-warning' }}" aria-hidden="true"></i>
                        </span>
                    </div>

                    <div class="user_info ms-2 text-start">
                        <span class="fs-chat-name">{{ $displayName }}</span>
                        <p class="fs-chat-presence mb-0">{{ $online ? 'online' : 'offline' }}</p>
                    </div>
                </div>
            </button>
        </li>
    @endforeach
@endif

{{-- EMPTY STATE --}}
@if($users->count() === 0 && $fav_users->count() === 0)
    <p class="text-danger text-center mb-0">No conversation available.</p>
@endif

{{-- Optional: if this partial previously depended on inline styles, move styles into app-v2.css
     Example utility classes (add to app-v2.css or a component stylesheet):
     .fs-chat-section-title { font-size: 15px; padding-left: 12px; }
     .fs-chat-toggle { width: 100%; background: transparent; border: 0; padding: 0; text-align: left; }
     .fs-chat-fav-remove { background: transparent; border: 0; padding: 0; }
--}}
