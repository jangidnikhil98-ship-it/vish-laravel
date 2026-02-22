@extends('frontend.layouts.app')
@section('content')
@php
$title = 'All Products';
if(request('category')) $title = request('category').' Wooden Gifts';
if(request('type') == 'bestseller') $title = 'Bestseller Wooden Gifts';
@endphp
<div class="search-bar">
    <h2>Products</h2>

</div>
<section class="products-section">
    <div class="container">
        <div class="row text-center justify-content-center g-4">

            @if($allProducts->isNotEmpty())
            @foreach ($allProducts as $bestsellersProduct)
            <div class="col-6 col-sm-4 col-md-3 col-lg-3" data-aos="fade-up" data-aos-duration="500">
                <div class="category-item-annivesary">
                    <a href="{{ route('frontend.page.productDetails', $bestsellersProduct->product_name_slug) }}">
                        <div class="birthday-item">
                            <img src="{{ $bestsellersProduct->mainImage?->image_url
                        ? asset('storage/'.$bestsellersProduct->mainImage?->image_url)
                        : asset('img/no-image.png') }}"
                                class="default-img"
                                alt="{{ $bestsellersProduct->product_name }}">
                        </div>
                    </a>
                    <div class="artificial-engvraed">
                        <a href="{{ route('frontend.page.productDetails', $bestsellersProduct->product_name_slug) }}">
                            <p>{{ $bestsellersProduct->product_name }}</p>
                            <div class="product-price">
                                <h2>₹{{ number_format($bestsellersProduct->defaultSize->final_price, 2) }}</h2>
                                <h6>₹{{ number_format($bestsellersProduct->defaultSize->price, 2) }}</h6>

                            </div>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
            @endif
        </div>
    </div>
</section>


@endsection