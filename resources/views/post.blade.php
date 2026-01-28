{{-- resources/views/blog/create.blade.php (example path) --}}
@extends('layouts.app')

@section('content')
    <section class="container py-5">
        <div class="row">
            <div class="col-12 col-lg-9 col-xl-8 mx-auto">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
                    <div>
                        <h1 class="h3 mb-1">Create a New Blog Post</h1>
                        <p class="text-muted mb-0">Publish a new article to FutureStarr.</p>
                    </div>

                    <a href="{{ route('blog.index') ?? url('/blog') }}" class="btn btn-outline-secondary">
                        Back to Blogs
                    </a>
                </div>

                {{-- Flash messages --}}
                @if(session('success'))
                    <div class="alert alert-success" role="alert">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <div class="fw-semibold mb-2">Please fix the following:</div>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="card shadow-sm border-0">
                    <div class="card-body p-4 p-md-5">
                        <form
                            method="POST"
                            action="{{ route('blog.store') ?? url('/blog') }}"
                            enctype="multipart/form-data"
                            novalidate
                        >
                            @csrf

                            <div class="mb-3">
                                <label for="title" class="form-label">Title</label>
                                <input
                                    id="title"
                                    name="title"
                                    type="text"
                                    class="form-control @error('title') is-invalid @enderror"
                                    value="{{ old('title') }}"
                                    required
                                    maxlength="160"
                                    autocomplete="off"
                                >
                                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text">Recommended: 50–70 characters for SEO.</div>
                            </div>

                            <div class="mb-3">
                                <label for="slug" class="form-label">Slug (optional)</label>
                                <input
                                    id="slug"
                                    name="slug"
                                    type="text"
                                    class="form-control @error('slug') is-invalid @enderror"
                                    value="{{ old('slug') }}"
                                    maxlength="200"
                                    placeholder="e.g. how-to-sell-music-online"
                                    autocomplete="off"
                                >
                                @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text">Leave blank to auto-generate from title.</div>
                            </div>

                            <div class="mb-3">
                                <label for="category_id" class="form-label">Category</label>
                                <select
                                    id="category_id"
                                    name="category_id"
                                    class="form-select @error('category_id') is-invalid @enderror"
                                    required
                                >
                                    <option value="" disabled {{ old('category_id') ? '' : 'selected' }}>Select a category</option>
                                    @foreach(($categories ?? []) as $cat)
                                        <option value="{{ $cat->id }}" {{ (string)old('category_id') === (string)$cat->id ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-3">
                                <label for="excerpt" class="form-label">Excerpt (optional)</label>
                                <textarea
                                    id="excerpt"
                                    name="excerpt"
                                    rows="3"
                                    class="form-control @error('excerpt') is-invalid @enderror"
                                    maxlength="300"
                                >{{ old('excerpt') }}</textarea>
                                @error('excerpt')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text">Short summary used in previews and SEO meta description.</div>
                            </div>

                            <div class="mb-3">
                                <label for="content" class="form-label">Content</label>
                                <textarea
                                    id="content"
                                    name="content"
                                    rows="12"
                                    class="form-control @error('content') is-invalid @enderror"
                                    required
                                >{{ old('content') }}</textarea>
                                @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="row g-3">
                                <div class="col-12 col-md-7">
                                    <label for="cover_image" class="form-label">Cover Image (optional)</label>
                                    <input
                                        id="cover_image"
                                        name="cover_image"
                                        type="file"
                                        class="form-control @error('cover_image') is-invalid @enderror"
                                        accept="image/*"
                                    >
                                    @error('cover_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    <div class="form-text">Recommended: 1200×630 for social sharing.</div>
                                </div>

                                <div class="col-12 col-md-5">
                                    <label for="status" class="form-label">Status</label>
                                    <select
                                        id="status"
                                        name="status"
                                        class="form-select @error('status') is-invalid @enderror"
                                    >
                                        @php($status = old('status','draft'))
                                        <option value="draft" {{ $status === 'draft' ? 'selected' : '' }}>Draft</option>
                                        <option value="published" {{ $status === 'published' ? 'selected' : '' }}>Published</option>
                                    </select>
                                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <hr class="my-4">

                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                <a href="{{ route('blog.index') ?? url('/blog') }}" class="btn btn-link px-0">
                                    Cancel
                                </a>

                                <button type="submit" class="btn btn-primary">
                                    Save Blog Post
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <p class="text-muted small mt-3 mb-0">
                    Vite note: do not add <code>@vite</code> here if your <code>layouts.app</code> already loads
                    <code>@vite(['resources/css/app-v2.css','resources/js/app-v2.js'])</code>.
                </p>
            </div>
        </div>
    </section>
@endsection
