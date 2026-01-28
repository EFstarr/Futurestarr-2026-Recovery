@extends('layouts.talent')

@section('title', 'Add Post | Seller')

@section('content')
@vite([
  'resources/css/pages/seller-press-release-create.css',
  'resources/js/pages/seller-press-release-create.js'
])

<div id="seller-header">
  <div id="sub-header" class="container-fluid">
    <div class="row">
      <div class="col-sm-12 top-cls top-cls-l"></div>
    </div>
  </div>
</div>

<section class="buyer-con-section">
  <div class="container">
    <div class="row">
      @include('frontend.sidebar.seller')

      <div class="col-md-8 col-sm-8 col-xs-12 seller-add-product">
        <div class="row align-items-center">
          <div class="col-md-6">
            <h1 class="seller-add-product-h1">Add Post</h1>
          </div>
          <div class="col-md-6 text-right">
            <a href="{{ route('seller.my-product') }}" class="back-btn ap-back-btn" title="Go Back" aria-label="Go back">
              <i class="ti-arrow-left" aria-hidden="true"></i>
            </a>
          </div>
        </div>

        <div class="well panel panel-danger panel-m">
          <div class="panel-body">

            <form
              method="POST"
              action="{{ route('seller.press-realease-store') }}"
              enctype="multipart/form-data"
              id="fsPressReleaseForm"
              novalidate
            >
              @csrf

              {{-- Title --}}
              <div class="form-group">
                <label for="title">Title <span class="text-danger">*</span></label>
                <input
                  type="text"
                  class="form-control @error('title') is-invalid @enderror"
                  name="title"
                  id="title"
                  value="{{ old('title') }}"
                  placeholder="Title"
                  required
                  maxlength="160"
                  autocomplete="off"
                >
                @error('title')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>

              {{-- Media Upload --}}
              <div class="form-group p-b-upload">
                <label for="video">
                  Sample Post media
                  <span class="text-danger">
                    Upload audio, image (jpeg/png), or video. (Tip: watermark images)
                  </span>
                </label>

                <div class="file-upload">
                  <div class="file-select">
                    <div class="file-select-button" id="fileName1">Browse</div>
                    <div class="file-select-name" id="selected-video-file">No file selected</div>

                    <input
                      type="file"
                      name="video"
                      id="video"
                      class="@error('video') is-invalid @enderror"
                      accept="image/jpeg,image/png,image/gif,video/mp4,video/quicktime,video/x-matroska,audio/mpeg,audio/mp3,audio/wav,audio/x-wav,audio/mp4"
                    >
                  </div>
                </div>

                <small class="text-muted d-block mt-2">
                  Recommended: MP4/H.264 for video; JPEG/PNG for images; MP3/WAV for audio.
                </small>

                @error('video')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>

              {{-- Description --}}
              <div class="form-group">
                <label for="description">Post Information <span class="text-danger">*</span></label>
                <textarea
                  class="form-control @error('description') is-invalid @enderror"
                  name="description"
                  id="description"
                  rows="6"
                  placeholder="Post information of seller"
                  required
                >{{ old('description') }}</textarea>

                @error('description')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>

              {{-- Actions --}}
              <div class="fs-form-actions">
                <button
                  type="submit"
                  class="btn btn-success"
                  id="fsSubmitBtn"
                >
                  Save
                </button>

                <div class="form-group" id="loader-product" style="display:none;">
                  <button class="btn btn-primary" type="button" disabled>
                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                    Please wait! Processing…
                  </button>
                </div>
              </div>

            </form>

          </div>
        </div>

      </div>
    </div>
  </div>
</section>
@endsection
