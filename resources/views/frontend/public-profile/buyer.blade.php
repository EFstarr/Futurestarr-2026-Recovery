@extends('layouts.talent')

@section('title', ($user['username'] ?? 'Profile').' | FutureStarr')

@section('content')
@php
  /**
   * 2026 NOTE (performance + scale):
   * - Avoid file_exists() in Blade for remote/storage paths. Prefer controller-precomputed URLs:
   *   $bannerUrl, $profilePicUrl, $bioVideoUrl (or null).
   * - Below uses safe fallbacks; wire those vars in controller when ready.
   */
  $bannerUrl     = $aiBannerUrl ?? (!empty($user['banner_image']) ? asset($user['banner_image']) : asset('assets/images/maxresdefault.jpg'));
  $profilePicUrl = $aiAvatarUrl ?? (!empty($user['profile_pic']) ? asset($user['profile_pic']) : asset('assets/images/star-logo.png'));
  $bioPosterUrl  = $aiBioPosterUrl ?? asset('assets/images/futurestarrlogo.jpg');

  $fullName = trim(($user['first_name'] ?? '').' '.($user['last_name'] ?? '')) ?: ($user['username'] ?? 'Talent');
  $location = trim(($user['city'] ?? '').((!empty($user['city']) && !empty($user['state'])) ? ' / ' : '').($user['state'] ?? ''));
  $bioText  = !empty($user['description']) ? $user['description'] : 'User has not uploaded their bio yet.';
@endphp

<section class="fs-profile">
  {{-- AI-ready Hero --}}
  <header class="fs-hero" aria-label="Profile header">
    <img class="fs-hero__img" src="{{ $bannerUrl }}" alt="" loading="eager" decoding="async">
    <div class="fs-hero__overlay" aria-hidden="true"></div>

    <div class="fs-hero__content">
      <div class="fs-hero__kicker">FutureStarr Public Profile</div>

      <div class="fs-hero__row">
        <div class="fs-identity">
          <div class="fs-avatarWrap" aria-hidden="true">
            <img class="fs-avatar" src="{{ $profilePicUrl }}" alt="" loading="lazy" decoding="async">
            <span class="fs-badgeLive" hidden data-live-badge>LIVE</span>
          </div>

          <div class="fs-identity__text">
            <h1 class="fs-name">{{ $fullName }}</h1>
            <p class="fs-loc">{{ $location }}</p>

            {{-- conversion-safe CTAs: message, riders, live --}}
            <div class="fs-ctaRow">
              @if(Auth::check())
                <button type="button" class="fs-btn fs-btn--primary" data-bs-toggle="modal" data-bs-target="#fsModalMessage">
                  Message
                </button>
                <button type="button" class="fs-btn fs-btn--ghost" data-bs-toggle="modal" data-bs-target="#fsModalRiders">
                  Riders
                </button>
              @else
                <button type="button" class="fs-btn fs-btn--primary" data-bs-toggle="modal" data-bs-target="#register_my_model">
                  Message
                </button>
                <button type="button" class="fs-btn fs-btn--ghost" data-bs-toggle="modal" data-bs-target="#register_my_model">
                  Riders
                </button>
              @endif

              {{-- Live entry point (wire to your livestream route) --}}
              <a class="fs-btn fs-btn--ghost" href="{{ route('live.index') ?? 'javascript:void(0)' }}">
                Browse Live
              </a>
            </div>

            {{-- “scale proof” rail (future sockets) --}}
            <div class="fs-rail" aria-hidden="true">
              <span class="fs-liveDot"></span>
              <span>Live commerce ready • Event-driven updates (Phase 2 sockets)</span>
            </div>
          </div>
        </div>

        {{-- Stats (fast scan) --}}
        <div class="fs-stats" role="group" aria-label="Profile metrics">
          <div class="fs-stat">
            <div class="fs-stat__label">Views</div>
            <div class="fs-stat__value">{{ $profile_views ?? 0 }}</div>
          </div>
          <div class="fs-stat">
            <div class="fs-stat__label">Purchases</div>
            <div class="fs-stat__value">{{ buyerPurchased($user['id']) ?? 0 }}</div>
          </div>
          <div class="fs-stat">
            <div class="fs-stat__label">Riders</div>
            <div class="fs-stat__value">{{ isset($riders) ? count($riders) : 0 }}</div>
          </div>
          <div class="fs-stat">
            <div class="fs-stat__label">Following</div>
            <div class="fs-stat__value">{{ $following ?? 0 }}</div>
          </div>
        </div>
      </div>
    </div>
  </header>

  <div class="container fs-container">
    <div class="fs-grid">
      {{-- LEFT: Bio + Video --}}
      <aside class="fs-left">
        <section class="fs-card">
          <div class="fs-card__head">
            <div class="fs-card__title">Video bio</div>
            <div class="fs-card__hint">Short videos improve trust and conversion.</div>
          </div>

          <div class="fs-card__body">
            @if(!empty($user['bio_video']))
              <video
                class="fs-video"
                controls
                preload="metadata"
                playsinline
                poster="{{ $bioPosterUrl }}"
              >
                <source src="{{ asset($user['bio_video']) }}" type="video/mp4">
                Your browser does not support HTML5 video.
              </video>
            @else
              <div class="fs-empty">
                <img src="{{ $bioPosterUrl }}" alt="" class="fs-empty__img" loading="lazy" decoding="async">
                <div class="fs-empty__text">
                  <div class="fs-empty__title">No video available</div>
                  <div class="fs-empty__sub">Creators with video bios typically convert better.</div>
                </div>
              </div>
            @endif
          </div>
        </section>

        <section class="fs-card">
          <div class="fs-card__head">
            <div class="fs-card__title">Bio</div>
            <div class="fs-card__hint">Clear positioning sells products and live drops.</div>
          </div>
          <div class="fs-card__body">
            <p class="fs-bioText">{{ $bioText }}</p>
          </div>
        </section>
      </aside>

      {{-- CENTER: Trending / Social Buzz Feed --}}
      <main class="fs-main" id="fsFeed" tabindex="-1">
        <div class="fs-feedHead">
          <h2 class="fs-feedTitle">{{ $fullName }} — Trending</h2>
          <div class="fs-feedHint">Optimized for large media, fast actions, and purchase intent.</div>
        </div>

        @if(!empty($socialBuzzList) && count($socialBuzzList) > 0)
          <div class="fs-feed">
            @foreach($socialBuzzList as $post)
              @php
                // Safe-ish comment title (legacy did preg_replace)
                $headline = trim(preg_replace('/[^\p{L}\p{N}\s]/u', ' ', (string)($post->comment ?? '')));
                $headline = $headline ?: 'Trending post';

                $mediaPath = $post->product_img_path ?? '';
                $hasMedia  = !empty($mediaPath);
                $isImg     = $hasMedia && preg_match('/\.(jpg|jpeg|png|webp)$/i', $mediaPath);
                $isMp4     = $hasMedia && preg_match('/\.(mp4)$/i', $mediaPath);
                $isMp3     = $hasMedia && preg_match('/\.(mp3)$/i', $mediaPath);

                $awardsCount   = !empty($post->getSocialBuzzAwards) ? count($post->getSocialBuzzAwards) : 0;
                $commentsCount = !empty($post->getSocialBuzzComments) ? count($post->getSocialBuzzComments) : 0;
                $ridersCount   = !empty($post->getSocialBuzzRiders) ? count($post->getSocialBuzzRiders) : 0;
                $viewsCount    = !empty($post->getSocialBuzzViewcount) ? count($post->getSocialBuzzViewcount) : 0;

                $productLink = $post->product_link ?? null;

                // Purchase count logic kept (legacy extraction) — consider moving to backend
                $talentId = '';
                if (!empty($productLink)) {
                  $host = explode('/', $productLink);
                  $talentId = $host[5] ?? '';
                }
                $purchaseCount = !empty($talentId) ? (totalPurchasePerTalent($talentId) ?? 0) : 0;

                $canInteract = ($check ?? false) === true;
              @endphp

              <article class="fs-post" data-post-id="{{ $post->id }}">
                <header class="fs-post__head">
                  <h3 class="fs-post__title">{{ $headline }}</h3>

                  {{-- Optional: product link (kept minimal; used by purchase/share) --}}
                  @if(!empty($productLink))
                    <a class="fs-post__link" href="{{ $productLink }}" target="_blank" rel="noopener">
                      View product
                    </a>
                  @endif
                </header>

                {{-- Media --}}
                @if($isImg)
                  <img class="fs-post__media" src="{{ asset($mediaPath) }}" alt="Post media" loading="lazy" decoding="async">
                @elseif($isMp4)
                  <video class="fs-post__media" controls preload="metadata" playsinline>
                    <source src="{{ asset($mediaPath) }}" type="video/mp4">
                    Your browser does not support HTML5 video.
                  </video>
                @elseif($isMp3)
                  <audio class="fs-post__audio" controls preload="metadata">
                    <source src="{{ asset($mediaPath) }}" type="audio/mpeg">
                    Your browser does not support audio.
                  </audio>
                @endif

                {{-- Actions --}}
                <div class="fs-actions">
                  {{-- Awards --}}
                  <button
                    type="button"
                    class="fs-action"
                    data-action="award"
                    data-requires-auth="{{ $canInteract ? '1' : '0' }}"
                  >
                    <span class="fs-action__label">Awards</span>
                    <span class="fs-action__count">{{ $awardsCount }}</span>
                  </button>

                  {{-- Comments --}}
                  <button
                    type="button"
                    class="fs-action"
                    data-action="comment"
                    data-requires-auth="{{ $canInteract ? '1' : '0' }}"
                  >
                    <span class="fs-action__label">Comments</span>
                    <span class="fs-action__count">{{ $commentsCount }}</span>
                  </button>

                  {{-- Share --}}
                  <button
                    type="button"
                    class="fs-action"
                    data-action="share"
                    data-link="{{ $productLink }}"
                    data-requires-auth="{{ $canInteract ? '1' : '0' }}"
                  >
                    <span class="fs-action__label">Share</span>
                  </button>

                  {{-- Purchase --}}
                  <button
                    type="button"
                    class="fs-action"
                    data-action="purchase"
                    data-link="{{ $productLink }}"
                    data-requires-auth="{{ $canInteract ? '1' : '0' }}"
                  >
                    <span class="fs-action__label">Purchase</span>
                    <span class="fs-action__count">{{ $purchaseCount }}</span>
                  </button>

                  {{-- Riders --}}
                  <button
                    type="button"
                    class="fs-action"
                    data-action="rider"
                    data-requires-auth="{{ $canInteract ? '1' : '0' }}"
                  >
                    <span class="fs-action__label">Riders</span>
                    <span class="fs-action__count">{{ $ridersCount }}</span>
                  </button>

                  {{-- Views --}}
                  <div class="fs-action fs-action--static" aria-label="Views">
                    <span class="fs-action__label">Views</span>
                    <span class="fs-action__count">{{ $viewsCount }}</span>
                  </div>

                  {{-- Report --}}
                  <button
                    type="button"
                    class="fs-action fs-action--danger"
                    data-action="report"
                    data-requires-auth="{{ $canInteract ? '1' : '0' }}"
                    data-user-id="{{ $post->user_id }}"
                  >
                    <span class="fs-action__label">Report</span>
                  </button>
                </div>
              </article>
            @endforeach
          </div>
        @else
          <div class="fs-emptyFeed">
            <div class="fs-emptyFeed__title">No trending available.</div>
            <div class="fs-emptyFeed__sub">When creators post, their top content shows here.</div>
          </div>
        @endif
      </main>
    </div>
  </div>
</section>

{{-- =========================================================
   Single reusable modal (replaces per-post duplicated modals)
   Requires Bootstrap modal (works with BS3/4 via jQuery fallback).
========================================================= --}}
<div class="modal fade" id="fsActionModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content fs-modal">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
        <h4 class="modal-title" id="fsActionModalTitle">Action</h4>
      </div>
      <div class="modal-body" id="fsActionModalBody">
        {{-- injected --}}
      </div>
      <div class="modal-footer" id="fsActionModalFooter">
        <button type="button" class="btn btn-default btn-d" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

{{-- Riders modal (kept from legacy, but cleaned for 2026 layout) --}}
<div class="modal fade" id="fsModalRiders" role="dialog" data-keyboard="false" data-backdrop="static">
  <div class="modal-dialog">
    <div class="modal-content fs-modal">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Riders</h4>
        <span class="pull-right fs-modal__meta">({{ isset($riders) ? count($riders) : 0 }})</span>
      </div>

      <div class="modal-body">
        @if(!empty($self_rider))
          <div class="fs-modal__center">
            <div class="fs-emoji">👍</div>
            <h4>You are already a rider.</h4>
          </div>
        @else
          <div class="fs-modal__center" id="fsRiderCTA">
            <h4>Are you ready to ride?</h4>
            <button
              type="button"
              class="btn btn-danger"
              id="fsAddRider"
              data-to="{{ Crypt::encryptString($user['id']) }}"
              data-from="{{ !empty(Auth::user()->id) ? Auth::user()->id : '' }}"
              data-url="{{ route('public.profile.rider.add') }}"
            >SAVE</button>
            <button type="button" class="btn btn-default btn-d" data-dismiss="modal">CANCEL</button>
          </div>
        @endif

        <hr>

        <div class="fs-fanbase">
          <h5 class="fs-fanbase__title">Fan Base</h5>

          @if(!empty($riders) && count($riders) > 0)
            @foreach($riders as $rider)
              @php
                if(Auth::check() && ($rider->role ?? '') == 'seller') $rLink = route('seller-public-profile', $rider->public_profile);
                elseif(Auth::check() && ($rider->role ?? '') == 'buyer') $rLink = route('buyer-public-profile', $rider->public_profile);
                else $rLink = 'javascript:void(0)';
              @endphp
              <div class="fs-person">
                <a target="_blank" href="{{ $rLink }}" aria-label="Open rider profile">
                  <img class="fs-person__img" src="{{ !empty($rider->profile_pic) ? asset($rider->profile_pic) : asset('assets/images/profile.png') }}" alt="" loading="lazy" decoding="async">
                </a>
                <div class="fs-person__meta">
                  <div class="fs-person__name">{{ trim(($rider->first_name ?? '').' '.($rider->last_name ?? '')) }}</div>
                </div>
              </div>
            @endforeach
          @else
            <div class="fs-fanbase__empty">No riders yet.</div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Message modal (kept, modernized) --}}
<div class="modal fade" id="fsModalMessage" role="dialog" data-keyboard="false" data-backdrop="static">
  <div class="modal-dialog">
    <div class="modal-content fs-modal">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Send message</h4>
      </div>

      <div class="modal-body">
        @if(Auth::check() && !empty($user['id']) && $user['id'] == Auth::user()->id)
          <div class="fs-modal__center">
            <h4>You cannot send messages to yourself.</h4>
          </div>
        @else
          <p class="fs-modal__note">
            Tip: Riders unlock faster 1:1 chat. Use “Riders” to join this creator’s fanbase.
          </p>

          <div class="form-group">
            <label>Your message</label>
            <textarea class="form-control" id="fsMessageText" rows="6" placeholder="Write here..." required></textarea>
            <span class="invalid-feedback" id="fsMessageError"></span>
          </div>
        @endif
      </div>

      <div class="modal-footer">
        @if(Auth::check() && (!empty($user['id']) && $user['id'] != Auth::user()->id))
          <button
            type="button"
            class="btn btn-danger"
            id="fsSendMessage"
            data-to="{{ Crypt::encryptString($user['id']) }}"
            data-from="{{ Auth::id() }}"
            data-url="{{ route('public.profile.message.send') }}"
          >Send</button>
        @endif
        <button type="button" class="btn btn-default btn-d" data-dismiss="modal">Cancel</button>
      </div>
    </div>
  </div>
</div>

{{-- Scroll-to-top (kept) --}}
<a class="scroll-top-arrow fs-scrollTop" href="javascript:void(0);" aria-label="Scroll to top">
  <i class="ti-arrow-up"></i>
</a>

@push('styles')
<style>
/* =========================
   2026 Tokenized Styling
   Move to global design system when ready.
========================= */
:root{
  --fs-bg:#070A12;
  --fs-surface: rgba(12,16,28,.78);
  --fs-border: rgba(255,255,255,.10);
  --fs-text: rgba(255,255,255,.92);
  --fs-muted: rgba(255,255,255,.68);
  --fs-dim: rgba(255,255,255,.52);
  --fs-accent:#ff2d55;
  --fs-accent2: rgba(255,45,85,.16);
  --fs-danger:#ff4d4f;
  --fs-radius:18px;
  --fs-shadow: 0 18px 50px rgba(0,0,0,.22);
  --fs-font: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial;
}

.fs-profile{
  background: radial-gradient(1200px 800px at 20% 0%, rgba(255,45,85,.12), transparent 60%),
              radial-gradient(900px 650px at 90% 10%, rgba(0,153,255,.10), transparent 55%),
              var(--fs-bg);
  color: var(--fs-text);
  font-family: var(--fs-font);
  min-height: 100vh;
}

/* Hero */
.fs-hero{ position: relative; height: clamp(280px, 34vw, 420px); overflow:hidden; }
.fs-hero__img{ width:100%; height:100%; object-fit:cover; transform: scale(1.02); opacity:.9; }
.fs-hero__overlay{ position:absolute; inset:0; background: linear-gradient(180deg, rgba(7,10,18,.10), rgba(7,10,18,.88) 66%, rgba(7,10,18,1)); }
.fs-hero__content{ position:absolute; inset:0; display:grid; align-content:end; gap: 10px; padding: 18px 16px; max-width: 1200px; margin: 0 auto; }
.fs-hero__kicker{ font-size: 12px; letter-spacing:.12em; text-transform:uppercase; color: var(--fs-muted); }

.fs-hero__row{
  display:grid;
  grid-template-columns: 1fr 360px;
  gap: 16px;
  align-items: end;
}

.fs-identity{ display:flex; gap: 14px; align-items: center; }
.fs-avatarWrap{ position: relative; width: 86px; height: 86px; border-radius: 26px; border: 1px solid rgba(255,255,255,.12); background: rgba(255,255,255,.05); overflow:hidden; box-shadow: 0 14px 35px rgba(0,0,0,.25); }
.fs-avatar{ width:100%; height:100%; object-fit: cover; }
.fs-badgeLive{
  position:absolute; left: 8px; bottom: 8px;
  background: rgba(0,255,153,.92);
  color: #07120f;
  font-weight: 900;
  font-size: 11px;
  padding: 4px 8px;
  border-radius: 999px;
}

.fs-name{ margin:0; font-size: clamp(22px, 3.2vw, 34px); line-height: 1.12; }
.fs-loc{ margin: 4px 0 0; color: var(--fs-muted); font-size: 14px; }

.fs-ctaRow{ display:flex; gap: 10px; flex-wrap: wrap; margin-top: 10px; }
.fs-btn{
  display:inline-flex; align-items:center; justify-content:center;
  padding: 10px 12px;
  border-radius: 14px;
  text-decoration:none;
  font-weight: 900;
  border: 1px solid rgba(255,255,255,.10);
  background: rgba(255,255,255,.04);
  color: var(--fs-text);
}
.fs-btn--primary{
  background: linear-gradient(180deg, rgba(255,45,85,1), rgba(255,45,85,.84));
  border-color: rgba(255,45,85,.25);
  box-shadow: 0 12px 26px rgba(255,45,85,.16);
  color:#fff;
}
.fs-btn--ghost:hover{ border-color: rgba(255,255,255,.18); }
.fs-btn--primary:hover{ filter: brightness(1.05); }

.fs-rail{
  margin-top: 10px;
  display:flex; align-items:center; gap: 10px;
  padding: 10px 12px;
  border-radius: 14px;
  border: 1px solid rgba(255,255,255,.10);
  background: rgba(255,255,255,.03);
  color: var(--fs-muted);
  font-size: 13px;
}
.fs-liveDot{
  width: 8px; height: 8px; border-radius: 999px;
  background: rgba(0,255,153,.92);
  box-shadow: 0 0 0 6px rgba(0,255,153,.12);
}

/* Stats */
.fs-stats{
  display:grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 10px;
}
.fs-stat{
  border-radius: var(--fs-radius);
  border: 1px solid rgba(255,255,255,.10);
  background: rgba(0,0,0,.18);
  padding: 12px;
}
.fs-stat__label{ font-size: 12px; color: var(--fs-dim); text-transform: uppercase; letter-spacing:.10em; }
.fs-stat__value{ margin-top: 6px; font-size: 18px; font-weight: 900; }

/* Main grid */
.fs-container{ padding-top: 18px; padding-bottom: 30px; }
.fs-grid{
  display:grid;
  grid-template-columns: 360px 1fr;
  gap: 16px;
  align-items: start;
}
.fs-left{ min-width: 0; }
.fs-main{ min-width: 0; }

/* Cards */
.fs-card{
  border-radius: var(--fs-radius);
  border: 1px solid var(--fs-border);
  background: linear-gradient(180deg, rgba(12,16,28,.92), rgba(10,14,26,.82));
  box-shadow: var(--fs-shadow);
  overflow: hidden;
  margin-bottom: 14px;
}
.fs-card__head{ padding: 12px 14px; border-bottom: 1px solid rgba(255,255,255,.08); }
.fs-card__title{ font-weight: 900; font-size: 14px; }
.fs-card__hint{ margin-top: 4px; font-size: 12px; color: var(--fs-dim); }
.fs-card__body{ padding: 14px; }

.fs-video{ width: 100%; border-radius: 14px; border: 1px solid rgba(255,255,255,.10); background: rgba(0,0,0,.25); }
.fs-bioText{ margin: 0; color: var(--fs-muted); line-height: 1.55; font-size: 14px; }

/* Empty */
.fs-empty{ display:flex; gap: 12px; align-items:center; padding: 12px; border-radius: 14px; border: 1px dashed rgba(255,255,255,.14); background: rgba(255,255,255,.03); }
.fs-empty__img{ width: 56px; height: 56px; border-radius: 16px; object-fit: cover; border: 1px solid rgba(255,255,255,.10); }
.fs-empty__title{ font-weight: 900; }
.fs-empty__sub{ margin-top: 2px; color: var(--fs-dim); font-size: 12px; }

.fs-feedHead{ margin-bottom: 12px; }
.fs-feedTitle{ margin: 0; font-size: 18px; font-weight: 900; }
.fs-feedHint{ margin-top: 4px; color: var(--fs-dim); font-size: 12px; }

.fs-feed{ display:grid; gap: 12px; }

/* Post */
.fs-post{
  border-radius: var(--fs-radius);
  border: 1px solid rgba(255,255,255,.10);
  background: rgba(0,0,0,.16);
  overflow: hidden;
}
.fs-post__head{ padding: 12px 14px; display:flex; justify-content:space-between; gap: 10px; align-items:flex-start; }
.fs-post__title{ margin: 0; font-size: 14px; font-weight: 900; color: var(--fs-text); }
.fs-post__link{ font-size: 12px; color: rgba(255,255,255,.80); text-decoration: none; border: 1px solid rgba(255,255,255,.12); padding: 6px 10px; border-radius: 999px; background: rgba(255,255,255,.04); white-space: nowrap; }
.fs-post__media{ width:100%; display:block; max-height: 520px; object-fit: cover; border-top: 1px solid rgba(255,255,255,.08); border-bottom: 1px solid rgba(255,255,255,.08); }
.fs-post__audio{ width: 100%; padding: 10px 12px; }

/* Actions */
.fs-actions{
  padding: 10px 10px;
  display:flex;
  flex-wrap: wrap;
  gap: 8px;
}
.fs-action{
  display:inline-flex;
  align-items:center;
  gap: 8px;
  padding: 8px 10px;
  border-radius: 999px;
  border: 1px solid rgba(255,255,255,.10);
  background: rgba(255,255,255,.03);
  color: var(--fs-text);
  font-weight: 900;
  font-size: 12px;
  cursor: pointer;
}
.fs-action__count{ color: var(--fs-muted); font-weight: 900; }
.fs-action--static{ cursor: default; opacity: .9; }
.fs-action--danger{ border-color: rgba(255,77,79,.30); color: rgba(255,77,79,.95); }

.fs-emptyFeed{
  border-radius: var(--fs-radius);
  border: 1px dashed rgba(255,255,255,.14);
  background: rgba(255,255,255,.03);
  padding: 18px;
  text-align: center;
}
.fs-emptyFeed__title{ font-weight: 900; }
.fs-emptyFeed__sub{ margin-top: 6px; color: var(--fs-dim); font-size: 13px; }

/* Modal */
.fs-modal .modal-header{ background: #fff; }
.fs-modal .modal-title{ color:#111; font-weight: 900; }
.fs-modal__meta{ color:#111; font-weight: 900; }
.fs-modal__note{ color:#111; font-size: 13px; }
.fs-modal__center{ text-align:center; padding: 10px 0; }
.fs-emoji{ font-size: 28px; margin-bottom: 6px; }

.fs-fanbase__title{ color:#111; font-weight: 900; margin: 0 0 10px; }
.fs-person{ display:flex; gap: 10px; align-items:center; padding: 8px 0; }
.fs-person__img{ width: 40px; height: 40px; border-radius: 999px; object-fit: cover; }
.fs-person__name{ font-weight: 900; color:#111; }

/* Responsive */
@media (max-width: 992px){
  .fs-hero__row{ grid-template-columns: 1fr; }
  .fs-grid{ grid-template-columns: 1fr; }
  .fs-stats{ grid-template-columns: repeat(4, 1fr); }
}
@media (max-width: 520px){
  .fs-stats{ grid-template-columns: repeat(2, 1fr); }
}
</style>
@endpush

{{-- 2026 JS: minimize jQuery usage; Bootstrap modal fallback is supported --}}
<script>
(() => {
  const csrf = @json(csrf_token());
  const isAuthed = @json(Auth::check() ? true : false);

  const $ = window.jQuery || null;

  function openModal(title, bodyHtml, footerHtml) {
    const t = document.getElementById('fsActionModalTitle');
    const b = document.getElementById('fsActionModalBody');
    const f = document.getElementById('fsActionModalFooter');
    if (t) t.textContent = title || 'Action';
    if (b) b.innerHTML = bodyHtml || '';
    if (f) f.innerHTML = footerHtml || '<button type="button" class="btn btn-default btn-d" data-dismiss="modal">Close</button>';

    if ($ && $('#fsActionModal').modal) $('#fsActionModal').modal('show');
  }

  async function postJson(url, payload) {
    const res = await fetch(url, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
      body: JSON.stringify(payload || {})
    });
    // backend may return text; try json first
    const text = await res.text();
    try { return JSON.parse(text); } catch { return { raw: text, ok: res.ok }; }
  }

  function toast(type, msg) {
    // Keeps legacy toastr if present
    if (window.toastr && window.toastr[type]) return window.toastr[type](msg);
    alert(msg);
  }

  // Feed actions (award/comment/share/purchase/rider/report)
  document.addEventListener('click', async (e) => {
    const btn = e.target.closest('[data-action]');
    if (!btn) return;

    const requiresAuth = btn.getAttribute('data-requires-auth') === '1';
    if (requiresAuth && !isAuthed) {
      // keep legacy behavior
      if ($ && $('#register_my_model').modal) $('#register_my_model').modal('show');
      return;
    }

    const postEl = btn.closest('[data-post-id]');
    const postId = postEl ? postEl.getAttribute('data-post-id') : null;
    const action = btn.getAttribute('data-action');
    const link = btn.getAttribute('data-link');
    const userId = btn.getAttribute('data-user-id');

    if (!postId) return;

    // ROUTES (keep your existing endpoints)
    const routes = {
      commentStore: @json(route('social-buzz.storeComments')),
      awardStore: @json(route('social-buzz.storeAward')),
      riderStore: @json(route('social-buzz.storeRider')),
      reportUser: @json(route('social-buzz.reportUser')),
    };

    if (action === 'share') {
      if (!link) {
        openModal('Share', '<p>No product link available to share.</p>');
        return;
      }
      const enc = encodeURIComponent(link);
      openModal(
        'Share',
        `
          <div class="fs-shareGrid">
            <a class="btn btn-default" target="_blank" rel="noopener" href="http://www.facebook.com/sharer.php?u=${enc}">Facebook</a>
            <a class="btn btn-default" target="_blank" rel="noopener" href="http://twitter.com/share?text=share&url=${enc}">Twitter</a>
            <a class="btn btn-default" target="_blank" rel="noopener" href="http://www.linkedin.com/shareArticle?mini=true&url=${enc}">LinkedIn</a>
          </div>
        `
      );
      return;
    }

    if (action === 'purchase') {
      if (!link) {
        openModal('Purchase', '<p>No product added to purchase. Keep exploring Social Buzz.</p>');
        return;
      }
      openModal(
        'Purchase',
        `<p>Open the product page to purchase?</p>`,
        `
          <button type="button" class="btn btn-danger" id="fsGoPurchase">YES</button>
          <button type="button" class="btn btn-default btn-d" data-dismiss="modal">CANCEL</button>
        `
      );
      setTimeout(() => {
        const go = document.getElementById('fsGoPurchase');
        if (go) go.onclick = () => window.open(link, '_blank', 'noopener');
      }, 0);
      return;
    }

    if (action === 'comment') {
      openModal(
        'Leave a comment',
        `
          <textarea class="form-control" id="fsCommentText" rows="4" placeholder="Your comment..."></textarea>
          <div style="height:14px"></div>
          <div class="text-muted" style="font-size:12px">Comments list should be loaded via API (Phase 2) to avoid rendering large DOM.</div>
        `,
        `
          <button type="button" class="btn btn-danger" id="fsSaveComment">SAVE</button>
          <button type="button" class="btn btn-default btn-d" data-dismiss="modal">CANCEL</button>
        `
      );

      setTimeout(() => {
        const save = document.getElementById('fsSaveComment');
        if (!save) return;
        save.onclick = async () => {
          const txt = (document.getElementById('fsCommentText')?.value || '').trim();
          const resp = await postJson(routes.commentStore, { comment: txt, post_id: postId });
          if (resp.validation_error) return toast('warning', resp.validation_error);
          if (resp.required) return toast('error', resp.required);
          if (resp.error) return toast('error', resp.error);
          if (resp.success) {
            toast('success', resp.success);
            if ($ && $('#fsActionModal').modal) $('#fsActionModal').modal('hide');
            setTimeout(() => window.location.reload(), 900);
          }
        };
      }, 0);
      return;
    }

    if (action === 'award') {
      openModal(
        'Awards',
        `<p>Are you sure you want to award this talent?</p>`,
        `
          <button type="button" class="btn btn-danger" id="fsSaveAward">SAVE</button>
          <button type="button" class="btn btn-default btn-d" data-dismiss="modal">CANCEL</button>
        `
      );

      setTimeout(() => {
        const save = document.getElementById('fsSaveAward');
        if (!save) return;
        save.onclick = async () => {
          const resp = await postJson(routes.awardStore, { post_id: postId });
          if (resp.validation_error) return toast('warning', resp.validation_error);
          if (resp.error) return toast('error', resp.error);
          if (resp.success) {
            toast('success', resp.success);
            if ($ && $('#fsActionModal').modal) $('#fsActionModal').modal('hide');
            setTimeout(() => window.location.reload(), 800);
          }
        };
      }, 0);
      return;
    }

    if (action === 'rider') {
      openModal(
        'Riders',
        `<p>Are you ready to ride?</p>`,
        `
          <button type="button" class="btn btn-danger" id="fsSaveRider">SAVE</button>
          <button type="button" class="btn btn-default btn-d" data-dismiss="modal">CANCEL</button>
        `
      );

      setTimeout(() => {
        const save = document.getElementById('fsSaveRider');
        if (!save) return;
        save.onclick = async () => {
          const resp = await postJson(routes.riderStore, { post_id: postId });
          if (resp.validation_error) return toast('warning', resp.validation_error);
          if (resp.error) return toast('error', resp.error);
          if (resp.success) {
            toast('success', resp.success);
            if ($ && $('#fsActionModal').modal) $('#fsActionModal').modal('hide');
            setTimeout(() => window.location.reload(), 800);
          }
        };
      }, 0);
      return;
    }

    if (action === 'report') {
      openModal(
        'Report',
        `<p>Flag this user for inappropriate behavior?</p>`,
        `
          <button type="button" class="btn btn-danger" id="fsReport">YES</button>
          <button type="button" class="btn btn-default btn-d" data-dismiss="modal">CANCEL</button>
        `
      );

      setTimeout(() => {
        const save = document.getElementById('fsReport');
        if (!save) return;
        save.onclick = async () => {
          const resp = await postJson(routes.reportUser, { post_id: postId, user_id: userId });
          if (resp.validation_error) return toast('warning', resp.validation_error);
          if (resp.error) return toast('error', resp.error);
          if (resp.success) {
            toast('success', resp.success);
            if ($ && $('#fsActionModal').modal) $('#fsActionModal').modal('hide');
            setTimeout(() => window.location.reload(), 800);
          }
        };
      }, 0);
      return;
    }
  });

  // Send message (replaces jQuery AJAX with fetch; keeps toastr compatibility)
  const sendBtn = document.getElementById('fsSendMessage');
  if (sendBtn) {
    sendBtn.addEventListener('click', async () => {
      const url = sendBtn.getAttribute('data-url');
      const to = sendBtn.getAttribute('data-to');
      const from = sendBtn.getAttribute('data-from');
      const message = (document.getElementById('fsMessageText')?.value || '').trim();

      if (!message) {
        toast('error', 'Message is required.');
        return;
      }

      sendBtn.disabled = true;
      sendBtn.textContent = 'Sending';

      try {
        const resp = await postJson(url, { to, from, message, _token: csrf });
        if (resp.success) toast('success', resp.success);
        else if (resp.error) toast('error', resp.error);
        else if (resp.info) toast('info', resp.info);
        else if (resp.required) toast('error', resp.required);

        if ($ && $('#fsModalMessage').modal) $('#fsModalMessage').modal('hide');
        const t = document.getElementById('fsMessageText');
        if (t) t.value = '';
      } catch (err) {
        toast('error', 'Failed to send message.');
      } finally {
        sendBtn.disabled = false;
        sendBtn.textContent = 'Send';
      }
    });
  }

  // Add rider (profile-level)
  const riderBtn = document.getElementById('fsAddRider');
  if (riderBtn) {
    riderBtn.addEventListener('click', async () => {
      const url = riderBtn.getAttribute('data-url');
      const to = riderBtn.getAttribute('data-to');
      const from = riderBtn.getAttribute('data-from');

      riderBtn.disabled = true;
      riderBtn.textContent = 'SAVING';

      try {
        const resp = await postJson(url, { to, from, _token: csrf });
        if (resp.success) {
          toast('success', resp.success);
          const cta = document.getElementById('fsRiderCTA');
          if (cta) cta.innerHTML = '<div class="fs-emoji">👍</div><h4>You are a rider.</h4>';
          setTimeout(() => window.location.reload(), 700);
        } else if (resp.error) toast('error', resp.error);
        else if (resp.info) toast('info', resp.info);
        else if (resp.required) toast('error', resp.required);
      } catch (err) {
        toast('error', 'Failed to add rider.');
      } finally {
        riderBtn.disabled = false;
        riderBtn.textContent = 'SAVE';
      }
    });
  }

  // Visitor tracking (2026 recommendation):
  // Move IP/country detection server-side. If you must keep client-side, do it lazily and without third-party.
  // This block is intentionally removed to avoid privacy/performance issues.
})();
</script>
@endsection
