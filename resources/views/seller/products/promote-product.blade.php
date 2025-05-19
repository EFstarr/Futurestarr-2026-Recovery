<!-- resources/views/frontend/seller/products/promote-product.blade.php -->
@extends('layouts.app')

@section('content')
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="dash-box-sec table-sec-btn">
        <div class="filter-n-btn-sec">
            Filter
            <select class="form-control b-select" onchange="filterPromotedProduct(this)">
                <option value="">Default</option>
                <option value="30" {{ request()->segment(4) == '30' ? 'selected' : '' }}>Last 30 Days</option>
                <option value="20" {{ request()->segment(4) == '20' ? 'selected' : '' }}>Last 20 Days</option>
                <option value="10" {{ request()->segment(4) == '10' ? 'selected' : '' }}>Last 10 Days</option>
            </select>
        </div>
        <div class="filter-n-btn-sec">
            <a href="{{ route('seller.my-product') }}">Promote New Product</a>
        </div>
    </div>

    <div class="dash-box-sec commercila tabs-n">
        <div class="img-box-tab">
            <div class="inbox_chat product-sec">
                @foreach($products as $value)
                    @php
                        $urlToShare = route('talent.productInfo', $value->id);
                        $allowedMimeTypes = ['image/jpeg', 'image/gif', 'image/png', 'image/bmp', 'image/svg+xml'];
                        $productImage = 'assets/images/star-logo.png';

                        if (!empty($value->getCommercila['image_path']) && file_exists($value->getCommercila['image_path'])) {
                            $contentType = mime_content_type($value->getCommercila['image_path']);
                            if (in_array($contentType, $allowedMimeTypes)) {
                                $productImage = $value->getCommercila['image_path'];
                            }
                        }
                    @endphp

                    <div class="chat_list">
                        <div class="chat_people">
                            <div class="chat_img {{ $value->active ? 'online' : '' }}">
                                <img src="{{ asset($productImage) }}" alt="product-image">
                            </div>
                            <div class="chat_ib">
                                <h5>{{ $value->getTalent['title'] }}
                                    <span class="chat_date">
                                        <a href="javascript:void(0)" data-toggle="modal" data-target="#myModal-editPromoteProduct{{ $value->id }}">Edit</a>
                                        &nbsp;&nbsp;|&nbsp;&nbsp;
                                        <a href="javascript:void(0)" data-toggle="modal" data-target="#myModal-del{{ $value->id }}">Delete</a>
                                    </span>
                                </h5>
                                <p>{{ $value->getTalent['description'] }}</p>
                                <div class="share-link-modal">
                                    <ul>
                                        <li><a href="http://www.facebook.com/sharer.php?u={{ urlencode(Request::url()) }}"><i class="fa fa-facebook facebook"></i> Facebook</a></li>
                                        <li><a href="http://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(Request::url()) }}"><i class="fa fa-linkedin linkedin"></i> LinkedIn</a></li>
                                        <li><a href="http://twitter.com/share?text=share&url={{ urlencode(Request::url()) }}"><i class="fa fa-twitter twitter"></i> Twitter</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                @if($products->isEmpty())
                    <div class="alert alert-info text-center">
                        No products available for promotion.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
