{{-- 2026 Inertia-safe chat launcher (NO @vite here; keep app-v2 in layout only) --}}

@php
    // Auth::check() already returns bool; no need for !empty()
    $isAuthed = \Illuminate\Support\Facades\Auth::check();

    // Safe user getter
    $me = $isAuthed ? \Illuminate\Support\Facades\Auth::user() : null;

    // Default avatar
    $defaultAvatar = asset('assets/images/star-logo.png');

    // Resolve avatar safely (avoid file_exists on non-public paths / URLs)
    $resolveAvatar = function ($user) use ($defaultAvatar) {
        if (!$user) return $defaultAvatar;

        $pic = $user->profile_pic ?? null;
        if (!$pic) return $defaultAvatar;

        // Full URL
        if (filter_var($pic, FILTER_VALIDATE_URL)) return $pic;

        // Storage path
        try {
            if (\Illuminate\Support\Facades\Storage::exists($pic)) {
                return \Illuminate\Support\Facades\Storage::url($pic);
            }
        } catch (\Throwable $e) {
            // fall through
        }

        // Public relative path
        $publicPath = public_path($pic);
        if (is_string($publicPath) && @is_file($publicPath)) {
            return asset($pic);
        }

        return $defaultAvatar;
    };

    $meName = $me
        ? trim(($me->first_name ?? '') . ' ' . ($me->last_name ?? ''))
        : '';

    if ($meName === '') {
        $meName = $me->username ?? 'Account';
    }

    $meAvatar = $resolveAvatar($me);
@endphp

@if($isAuthed)
    <div id="chat" data-fs-component="chat-launcher">
        <div class="container-fluid h-100">
            <div class="row justify-content-center h-100">
                <div id="chat-overlay" class="row"></div>

                <div class="col-md-8 col-xl-6 chat">
                    <div class="card">
                        <div class="card-header d-flex align-items-center gap-2">
                            <div class="img_cont position-relative">
                                <img
                                    src="{{ $meAvatar }}"
                                    alt="{{ $meName }}"
                                    class="rounded-circle user_img"
                                    width="50"
                                    height="50"
                                    loading="lazy"
                                    decoding="async"
                                />
                                <span class="fs-chat-status" aria-hidden="true">
                                    <i class="fa fa-star text-success" aria-hidden="true"></i>
                                </span>
                            </div>

                            <button
                                type="button"
                                class="message_data btn btn-link p-0 text-start"
                                id="open-chat-window"
                                aria-label="Open messaging"
                            >
                                <span class="d-block">Messaging</span>
                                <span class="user-name">{{ $meName }}</span>
                            </button>
                        </div>

                        <div class="card-body contacts_body position-relative">
                            {{-- Prefer CSS-based loader visibility; avoid inline styles --}}
                            <div class="spinnerloader" id="loader" aria-live="polite" aria-busy="true">
                                <div class="spinner-border" role="status">
                                    <span class="sr-only">Loading...</span>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Optional: register this component for page-scoped legacy boot (prevents double-init on Inertia nav) --}}
    @push('legacy:page')
        <script>
            window.__fsLegacy = window.__fsLegacy || {};
            window.__fsLegacy.page = window.__fsLegacy.page || {};
            window.__fsLegacy.page.chatLauncher = true;
        </script>
    @endpush
@endif
