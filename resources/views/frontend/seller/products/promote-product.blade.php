@extends('layouts.talent')

@section('content')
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

            <div class="col-md-8 col-sm-8 col-xs-12">
                <div class="buyer-form commercial-sec">
                    <div class="row align-items-center mb-4">
                        <div class="col-md-6">
                            <h4 class="m-0">Promoted Products</h4>
                        </div>
                        <div class="col-md-6 text-right">
                            <a href="{{ route('seller.index') }}" class="btn btn-secondary btn-sm back-btn" title="Go Back">
                                <i class="ti-arrow-left" aria-hidden="true"></i> Back to Dashboard
                            </a>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="dash-box-sec table-sec-btn mb-4">
                                <div class="filter-n-btn-sec d-flex justify-content-between align-items-center">
                                    <div class="form-group mb-0 d-flex align-items-center">
                                        <label class="mr-2 mb-0">Filter:</label>
                                        <select class="form-control b-select" onchange="window.location.href = this.value">
                                            <option value="{{ route('seller.promote-product') }}">All Time</option>
                                            @foreach ([30, 20, 10] as $day)
                                                <option value="{{ route('seller.promote-product', $day) }}" {{ Request::segment(4) == $day ? 'selected' : '' }}>
                                                    Last {{ $day }} Days
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <a href="{{ route('seller.my-product') }}" class="btn btn-primary btn-sm">Promote New Product</a>
                                    </div>
                                </div>
                            </div>

                            @if ($products->count())
                                <div class="dash-box-sec commercila tabs-n">
                                    <div class="img-box-tab">
                                        <div class="inbox_chat product-sec">
                                            @foreach ($products as $product)
                                                @php
                                                    // Image Handling Logic
                                                    $imagePath = $product->getCommercila['image_path'] ?? null;
                                                    $productImage = asset('assets/images/star-logo.png'); // Default

                                                    if ($imagePath && file_exists(public_path($imagePath))) {
                                                        $contentType = mime_content_type(public_path($imagePath));
                                                        if (str_starts_with($contentType, 'image/')) {
                                                            $productImage = asset($imagePath);
                                                        }
                                                    }
                                                    
                                                    $urlToShare = route('talent-mall.show', $product->getTalent->slug ?? $product->id);
                                                @endphp

                                                <div class="chat_list border-bottom py-3">
                                                    <div class="chat_people d-flex">
                                                        <div class="chat_img {{ $product->active ? 'online' : '' }} mr-3">
                                                            <img src="{{ $productImage }}" alt="{{ $product->getTalent->title ?? 'Product' }}" class="img-fluid rounded" style="width: 60px; height: 60px; object-fit: cover;">
                                                        </div>
                                                        <div class="chat_ib flex-grow-1">
                                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                                <h5 class="mb-0 font-weight-bold">{{ $product->getTalent['title'] ?? 'Unknown Product' }}</h5>
                                                                <span class="chat_date text-muted small">
                                                                    <a href="#" data-toggle="modal" data-target="#editPromoteModal{{ $product->id }}" class="text-primary">Edit</a> |
                                                                    <a href="#" data-toggle="modal" data-target="#deleteModal{{ $product->id }}" class="text-danger">Delete</a>
                                                                </span>
                                                            </div>
                                                            
                                                            <p class="mb-2 text-muted">{{ Str::limit($product->getTalent['description'] ?? '', 100) }}</p>
                                                            
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <div class="share-link-modal">
                                                                    <ul class="list-inline mb-0">
                                                                        <li class="list-inline-item"><a href="http://www.facebook.com/sharer.php?u={{ $urlToShare }}" target="_blank" class="text-primary"><i class="fa fa-facebook"></i></a></li>
                                                                        <li class="list-inline-item"><a href="http://www.linkedin.com/shareArticle?mini=true&url={{ $urlToShare }}" target="_blank" class="text-info"><i class="fa fa-linkedin"></i></a></li>
                                                                        <li class="list-inline-item"><a href="http://twitter.com/share?text={{ urlencode($product->getTalent['title'] ?? '') }}&url={{ $urlToShare }}" target="_blank" class="text-info"><i class="fa fa-twitter"></i></a></li>
                                                                    </ul>
                                                                </div>
                                                                <div class="stats small text-muted">
                                                                    <span>{{ $product->getTalent['view'] ?? 0 }} Views</span> | 
                                                                    <span>{{ promotedAwardCount($product->talent_id) }} Rewards</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                {{-- Include Modals --}}
                                                @include('frontend.seller.products.partials.edit-promote-modal', ['product' => $product])
                                                @include('frontend.seller.products.partials.delete-promote-modal', ['product' => $product])
                                            @endforeach
                                        </div>
                                    </div>
                                    
                                    <div class="pagination-n mt-4 d-flex justify-content-center">
                                        {{ $products->links() }}
                                    </div>
                                </div>
                            @else
                                <div class="alert alert-info text-center">
                                    <p class="mb-0">No promoted products found. <a href="{{ route('seller.my-product') }}" class="alert-link">Promote a product now</a> to boost your sales!</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('frontend.talent.login')
<a class="scroll-top-arrow" href="#"><i class="ti-arrow-up"></i></a>
@endsection
