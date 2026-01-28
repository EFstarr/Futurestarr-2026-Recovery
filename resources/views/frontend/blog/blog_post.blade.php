{{-- Re-optimized: blog create view (Blade) --}}
@extends('layouts.blog')

@section('title', 'Create Blog')

@section('content')
<div class="content-wrapper">
  <section class="content post_new_blog">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Post new blog</h3>
      </div>

      {{-- SINGLE FORM ONLY (fixes nested-form HTML breakage) --}}
      <form id="blog-form"
            class="mgt"
            action="{{ route('blog.post-create') }}"
            method="POST"
            enctype="multipart/form-data">
        @csrf

        <div class="row">
          <div class="col-sm-3 col-md-6">
            <div class="card-header">
              {{-- reserved --}}
            </div>
          </div>

          <div class="col-sm-3 col-md-3" id="loader" style="display:none;">
            <div class="card-body">
              <button class="btn btn-primary" type="button" disabled>
                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                Loading...
              </button>
            </div>
          </div>

          <div class="col-sm-3 col-md-3"></div>

          <div class="col-sm-6 col-md-3">
            <div class="card-body">
              <input type="submit" class="btn btn-primary pp hide-off" name="draft" value="PUBLISH POST">
            </div>
          </div>
        </div>

        <div class="container-fluid">
          <div class="row">
            {{-- LEFT --}}
            <div class="col-md-9">
              <div class="card-body">

                {{-- NOTE: Your original "Title" field used name="meta-tags".
                   That causes controller/validation confusion.
                   If you truly want a title, use name="title". --}}
                <div class="card-details mb-2">
                  <label for="title">Title</label>
                  <input id="title"
                         type="text"
                         class="form-control @error('title') is-invalid @enderror"
                         placeholder="Enter Title here"
                         name="title"
                         value="{{ old('title') }}">
                  @error('title')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                  @enderror
                </div>

                <div class="card-details mb-2">
                  <label for="meta_tags">Meta Tags</label>
                  <input id="meta_tags"
                         type="text"
                         class="form-control @error('meta_tags') is-invalid @enderror"
                         placeholder="Enter Meta tags here"
                         name="meta_tags"
                         value="{{ old('meta_tags') }}">
                  @error('meta_tags')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                  @enderror
                </div>

                <div class="card-details mb-2">
                  <label for="alt_tags">Alt Tag</label>
                  <input id="alt_tags"
                         type="text"
                         class="form-control @error('alt_tags') is-invalid @enderror"
                         placeholder="Enter Alt tag here"
                         name="alt_tags"
                         value="{{ old('alt_tags') }}">
                  @error('alt_tags')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                  @enderror
                </div>

                <div class="card-details mb-2">
                  <label for="meta_keywords">Keywords</label>
                  <input id="meta_keywords"
                         type="text"
                         class="form-control @error('meta_keywords') is-invalid @enderror"
                         placeholder="Enter keywords here"
                         name="meta_keywords"
                         value="{{ old('meta_keywords') }}">
                  @error('meta_keywords')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                  @enderror
                </div>

                <div class="card-details mb-2">
                  <label for="meta_description">Description</label>
                  <textarea id="meta_description"
                            class="form-control @error('meta_description') is-invalid @enderror"
                            rows="3"
                            placeholder="Enter description here"
                            name="meta_description"
                            required>{{ old('meta_description') }}</textarea>
                  @error('meta_description')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                  @enderror
                </div>

                <div class="card-details mb-2">
                  <label for="feature_image">Feature image</label>

                  <input id="feature_image"
                         type="file"
                         name="feature_image"
                         class="form-control @error('feature_image') is-invalid @enderror">

                  @error('feature_image')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                  @enderror

                  <img id="feature-image-preview"
                       src="#"
                       alt="feature preview image"
                       style="display:none;width:300px;height:250px;">
                </div>

                <div class="card-details mb-2">
                  <div class="card card-outline card-info">
                    <div class="card-header">
                      <h3 class="card-title">Content <small>Body</small></h3>
                      <div class="card-tools">
                        <button type="button" class="btn btn-tool btn-sm" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
                          <i class="fas fa-minus"></i>
                        </button>
                        <button type="button" class="btn btn-tool btn-sm" data-card-widget="remove" data-toggle="tooltip" title="Remove">
                          <i class="fas fa-times"></i>
                        </button>
                      </div>
                    </div>

                    <div class="card-body pad">
                      <div class="mb-3">
                        <textarea name="content"
                                  id="summernote-editor"
                                  class="form-control @error('content') is-invalid @enderror"
                                  rows="5">{{ old('content') }}</textarea>
                        @error('content')
                          <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                      </div>
                    </div>
                  </div>
                </div>

                <div class="card-details mb-2">
                  <label for="author_image">Author Image</label>
                  <input type="file"
                         name="author_image"
                         id="author_image"
                         class="form-control @error('author_image') is-invalid @enderror">

                  @error('author_image')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                  @enderror

                  @error('encode_image')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                  @enderror

                  <div class="col-md-4 show-cropper" style="display:none;border-right:1px solid #ddd;">
                    <div id="image-preview"></div>
                    <button type="button" class="btn btn-success crop_image">Crop Image</button>
                  </div>

                  <input type="hidden" name="encode_image" id="encode_image" value="{{ old('encode_image') }}">
                </div>

                <div class="card-details mb-2">
                  <label for="author_first_name">First Name</label>
                  <input id="author_first_name"
                         type="text"
                         class="form-control @error('author_first_name') is-invalid @enderror"
                         placeholder="Enter author first name here"
                         name="author_first_name"
                         value="{{ old('author_first_name') }}">
                  @error('author_first_name')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                  @enderror
                </div>

                <div class="card-details mb-2">
                  <label for="author_last_name">Last Name</label>
                  <input id="author_last_name"
                         type="text"
                         class="form-control @error('author_last_name') is-invalid @enderror"
                         placeholder="Enter author last name here"
                         name="author_last_name"
                         value="{{ old('author_last_name') }}">
                  @error('author_last_name')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                  @enderror
                </div>

              </div>
            </div>

            {{-- RIGHT --}}
            <div class="col-md-3">
              <div class="card-body">
                <div class="row">
                  <div class="col-sm-12">
                    <div class="form-group">
                      <label>Categories</label><br/>

                      {{-- SAFE DEFAULT to avoid undefined variable when routes render unexpectedly --}}
                      @php($talent_categories = $talent_categories ?? collect())

                      @if($talent_categories->count() > 0)
                        @foreach($talent_categories as $value)
                          <div class="form-check">
                            <input id="checkbox-listing-{{ $value->id }}"
                                   class="form-check-input @error('category') is-invalid @enderror"
                                   type="checkbox"
                                   name="category[]"
                                   value="{{ $value->id }}">
                            <label class="form-check-label" for="checkbox-listing-{{ $value->id }}">
                              {{ $value->name }}
                            </label>
                          </div>
                        @endforeach
                      @else
                        <small class="text-muted">No categories available.</small>
                      @endif

                      @error('category')
                        <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                      @enderror

                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>{{-- /.row --}}
        </div>{{-- /.container-fluid --}}
      </form>
    </div>
  </section>
</div>

{{-- NOTE: ideally load these in your layout via Vite.
   Kept here because your original view injected them directly. --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-lite.min.js"></script>

<script>
  $(document).ready(function () {
    $('#summernote-editor').summernote({
      height: 300,
      placeholder: 'Write your content here...',
      toolbar: [
        ['style', ['bold', 'italic', 'underline', 'clear']],
        ['font', ['strikethrough', 'superscript', 'subscript']],
        ['fontsize', ['fontsize']],
        ['color', ['color']],
        ['para', ['ul', 'ol', 'paragraph']],
        ['table', ['table']],
        ['insert', ['link', 'picture', 'video']],
        ['view', ['fullscreen', 'codeview', 'help']]
      ]
    });

    // Optional: feature image preview
    const input = document.getElementById('feature_image');
    const preview = document.getElementById('feature-image-preview');

    if (input && preview) {
      input.addEventListener('change', function (e) {
        const file = e.target.files && e.target.files[0];
        if (!file) { preview.style.display = 'none'; return; }
        const url = URL.createObjectURL(file);
        preview.src = url;
        preview.style.display = 'block';
      });
    }
  });
</script>
@endsection
