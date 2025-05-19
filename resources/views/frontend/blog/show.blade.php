@extends('layouts.talent')

@section('content')
<div class="container py-5">

    @if(isset($blog))
        <div class="row">
            <div class="col-md-12 mb-4">
                <h1 class="text-extra-dark-gray text-uppercase font-weight-600">
                    {{ $blog->meta_tags }}
                </h1>
                <p class="text-muted">
                    Posted on {{ \Carbon\Carbon::parse($blog->date)->format('F d, Y') }}
                    by {{ $blog->author_first_name }} {{ $blog->author_last_name }}
                </p>
            </div>

            <div class="col-md-12 mb-5">
                <img src="{{ asset($blog->blog_img ?? 'assets/images/defaultblog.png') }}"
                     class="img-fluid rounded"
                     alt="{{ $blog->meta_tags }}">
            </div>

            <div class="col-md-12">
                <div class="blog-content">
                    {!! $blog->content !!}
                </div>
            </div>

            <div class="col-md-12 mt-5 text-center">
                <a href="{{ route('blog.index', $blog->getBlogCatagories->slug ?? 'blog') }}" class="btn btn-primary">
                    Back to Blog
                </a>
            </div>
        </div>
    @else
        <div class="alert alert-warning text-center">
            Blog post not found.
        </div>
    @endif

</div>
@endsection
