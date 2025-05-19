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
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h4>Promote Product Section</h4>
                        </div>
                        <div class="col-md-6 text-right">
                            <a href="{{ route('seller.index') }}" class="back-btn seller-graph-back-btn" title="Go Back">
                                <i class="ti-arrow-left" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="dash-box-sec table-sec-btn">
                                <div class="filter-n-btn-sec">
                                    Filter
                                    <select class="form-control b-select" onchange="filterPromotedProduct(this)">
                                        <option value="">Default</option>
                                        @foreach ([30, 20, 10] as $day)
                                            <option value="{{ $day }}" {{ Request::segment(4) == $day ? 'selected' : '' }}>Last {{ $day }} Days</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="filter-n-btn-sec">
                                    <a href="{{ route('seller.my-product') }}">Promote New Product</a>
                                </div>
                            </div>

                            @if ($products->count())
                                <div class="dash-box-sec commercila tabs-n">
                                    <div class="img-box-tab">
                                        <div class="inbox_chat product-sec">
                                            @foreach ($products as $product)
                                                @php
                                                    $imagePath = $product->getCommercila['image_path'] ?? null;
                                                    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/bmp', 'image/svg+xml'];

                                                    $productImage = 'assets/images/star-logo.png';

                                                    if ($imagePath && file_exists(public_path($imagePath))) {
                                                        $contentType = mime_content_type(public_path($imagePath));
                                                        if (in_array($contentType, $allowedTypes)) {
                                                            $productImage = $imagePath;
                                                        }
                                                    }

                                                    $urlToShare = route('talent.productInfo', $product->id);
                                                @endphp

                                                <div class="chat_list">
                                                    <div class="chat_people">
                                                        <div class="chat_img {{ $product->active ? 'online' : '' }}">
                                                            <img src="{{ asset($productImage) }}" alt="Product Image">
                                                        </div>
                                                        <div class="chat_ib">
                                                            <h5>
                                                                {{ $product->getTalent['title'] }}
                                                                <span class="chat_date">
                                                                    <a href="#" data-toggle="modal" data-target="#editPromoteModal{{ $product->id }}">Edit</a> |
                                                                    <a href="#" data-toggle="modal" data-target="#deleteModal{{ $product->id }}">Delete</a>
                                                                </span>
                                                            </h5>
                                                            <p>{{ Str::limit($product->getTalent['description'], 100) }}</p>
                                                            <div class="share-link-modal">
                                                                <ul>
                                                                    <li><a href="http://www.facebook.com/sharer.php?u={{ $urlToShare }}"><i class="fa fa-facebook"></i> Facebook</a></li>
                                                                    <li><a href="http://www.linkedin.com/shareArticle?mini=true&url={{ $urlToShare }}"><i class="fa fa-linkedin"></i> LinkedIn</a></li>
                                                                    <li><a href="http://twitter.com/share?text={{ urlencode($product->title) }}&url={{ $urlToShare }}"><i class="fa fa-twitter"></i> Twitter</a></li>
                                                                </ul>
                                                            </div>
                                                            <div class="share-linkn">
                                                                <ul>
                                                                    <li>{{ $product->getTalent['view'] }} Views |</li>
                                                                    <li>{{ promotedAwardCount($product->talent_id) }} Rewards</li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                @include('partials.modals.edit-promote-product', ['product' => $product])
                                                @include('partials.modals.delete-promote-product', ['product' => $product])
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="pagination-n">
                                        {{ $products->links() }}
                                    </div>
                                </div>
                            @else
                                <p>No promoted products available. <a href="{{ route('seller.my-product') }}">Promote a product now</a>.</p>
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
