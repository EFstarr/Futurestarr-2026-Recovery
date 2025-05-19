@extends('layouts.talent')
@section('content')

<style>
  .color:hover {
    color: black !important;
    background-color: lightgray !important;
  }
  .blog-title {
    font-size: 24px;
    font-weight: bold;
    text-transform: uppercase;
  }
  .read-more-btn {
    background: #6a11cb;
    color: white;
    padding: 10px 15px;
    border-radius: 5px;
    font-weight: bold;
    text-transform: uppercase;
    display: inline-block;
    transition: 0.3s;
  }
  .read-more-btn:hover {
    background: #2575fc;
  }
</style>

<!-- Blog Header -->
<section class="wow fadeIn blog-sec cover-background background-position-top top-space" style="background-image:url('{{ asset('assets/images/blog-list-banner.jpg') }}');">
  <div class="opacity-medium bg-extra-dark-gray" style="opacity: 0.1;"></div>
  <div class="container">
    <div class="row">
      <div class="col-md-12 text-center padding-30px-tb">
        <h1 class="blog-title">Latest Blogs {{ $catid->name ?? '' }}</h1>
      </div>
    </div>
  </div>
</section>

<!-- Blog Content -->
<section class="container py-5">
  <div class="row">

    <!-- Category Dropdown -->
    <div class="col-12 mb-4">
      <div class="dropdown">
        <button class="btn btn-secondary dropdown-toggle" type="button" id="categoryDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          {{ $catid->name ?? 'Categories' }}
        </button>
        <div class="dropdown-menu" aria-labelledby="categoryDropdown">
          @forelse($talentCategories as $category)
            <a class="dropdown-item {{ Request::segment(2) === $category->slug ? 'active-category' : '' }}" href="{{ route('blog.index', $category->slug) }}">
              {{ $category->name }}
            </a>
          @empty
            <span class="dropdown-item">No Categories Found</span>
          @endforelse
        </div>
      </div>
    </div>

    <!-- Featured Blog -->
    @if(!empty($latestBlog))
      <div class="col-12 mb-5">
        <div class="card">
          <img class="card-img-top" src="{{ asset($latestBlog['blog_img'] ?? 'assets/images/defaultblog.png') }}" alt="Featured Blog Image">
          <div class="card-body">
            <h2>{{ $latestBlog['meta_tags'] ?? '' }}</h2>
            <p class="text-muted">Posted on {{ \Carbon\Carbon::parse($latestBlog['date'])->format('F d, Y') }} by {{ $latestBlog['author_first_name'] }} {{ $latestBlog['author_last_name'] }}</p>
            <p>{!! Str::limit(strip_tags($latestBlog['content']), 485) !!}</p>
            <a href="{{ route('blog.detailed', [$latestBlog['getBlogCatagories']['slug'], $latestBlog['slug']]) }}" class="read-more-btn">Explore</a>
          </div>
        </div>
      </div>
    @endif

    <!-- All Blogs -->
    @forelse($blogs as $blog)
      <div class="col-md-6 mb-4">
        <div class="card h-100">
          <img class="card-img-top" style="height: 250px; object-fit: cover;" src="{{ asset($blog->blog_img ?? 'assets/images/default-ad-banner.png') }}" alt="Blog Thumbnail">
          <div class="card-body">
            <h3 class="card-title">{{ $blog->meta_tags }}</h3>
            <p class="card-text">{!! Str::limit(strip_tags($blog->content), 105) !!}</p>
            <a href="{{ route('blog.detailed', [$blog->getBlogCatagories['slug'], $blog->slug]) }}" class="read-more-btn">Explore</a>
          </div>
        </div>
      </div>
    @empty
      <div class="col-12 text-center">
        <p>No blogs found in this category.</p>
      </div>
    @endforelse

    <!-- Pagination -->
    <div class="col-12 text-center mt-4">
      {{ $blogs->links() }}
    </div>
  </div>
</section>
@endsection
