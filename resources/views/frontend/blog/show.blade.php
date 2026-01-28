{{-- 2026-optimized Blade screen (Inertia/Vite/Ziggy-safe) --}}
@extends('layouts.talent')

@section('content')
@php
  // Safe defaults (prevents hard 500s if this view is hit without controller data)
  $blog = $blog ?? null;

  // Build URL-safe share URL once
  $shareUrl = urlencode(request()->fullUrl());

  // Image existence (use public_path for server-side)
  $imgPath = $blog?->blog_img ?: null;
  $imgExists = $imgPath ? file_exists(public_path($imgPath)) : false;

  // Category slug (safe)
  $catSlug = data_get($blog, 'getBlogCatagories.slug') ?: 'blog';
@endphp

<div class="container py-5">

  @if(!$blog)
    <div class="alert alert-warning text-center mb-0">
      Blog post not found.
    </div>
  @else

    {{-- Header --}}
    <div class="row">
      <div class="col-12 mb-4">
        <h1 class="text-extra-dark-gray text-uppercase font-weight-600 mb-2">
          {{ $blog->meta_tags ?? 'Blog' }}
        </h1>

        <p class="text-muted mb-0">
          Posted on {{ \Carbon\Carbon::parse($blog->date ?? now())->format('F d, Y') }}
          by {{ trim(($blog->author_first_name ?? '').' '.($blog->author_last_name ?? '')) ?: 'FutureStarr' }}
        </p>
      </div>

      {{-- Hero image --}}
      <div class="col-12 mb-4">
        <img
          src="{{ asset($imgExists ? $imgPath : 'assets/images/defaultblog.png') }}"
          class="img-fluid rounded"
          alt="{{ $blog->meta_tags ?? 'Blog image' }}"
          style="max-height: 520px; object-fit: cover; width: 100%;">
      </div>

      {{-- Content --}}
      <div class="col-12">
        <article class="blog-content">
          {{-- NOTE: content is rendered raw. Sanitize at save-time to avoid XSS. --}}
          {!! $blog->content !!}
        </article>
      </div>

      {{-- Share row (optional but modern UX) --}}
      <div class="col-12 mt-4">
        <div class="d-flex flex-wrap gap-2 align-items-center">
          <span class="text-muted mr-2">Share:</span>

          <a class="btn btn-outline-secondary btn-sm"
             href="https://www.facebook.com/sharer.php?u={{ $shareUrl }}"
             target="_blank" rel="noopener">
            Facebook
          </a>

          <a class="btn btn-outline-secondary btn-sm"
             href="https://twitter.com/share?url={{ $shareUrl }}&text={{ urlencode($blog->meta_tags ?? 'FutureStarr Blog') }}"
             target="_blank" rel="noopener">
            X
          </a>

          <a class="btn btn-outline-secondary btn-sm"
             href="https://www.linkedin.com/shareArticle?mini=true&url={{ $shareUrl }}"
             target="_blank" rel="noopener">
            LinkedIn
          </a>
        </div>
      </div>

      {{-- Navigation --}}
      <div class="col-12 mt-5 d-flex justify-content-center">
        {{-- Ziggy-safe: route() will work if Ziggy is loaded; otherwise it still resolves server-side --}}
        <a href="{{ route('blog.index', $catSlug) }}" class="btn btn-primary">
          Back to Blog
        </a>
      </div>
    </div>

  @endif

</div>
@endsection
