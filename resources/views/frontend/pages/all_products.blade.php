@extends('frontend.layouts.app')
@section('content')
<div class="search-bar">
    <h2>Product Search</h2>

</div>
<div class="container">
    <div class="filter-sort">
        <div class="filter-sort-price">
            <h6> Filter: Availability | Price </h6>
        </div>
        <div class="search-result">
            <input type="text" value="Search your products" readonly>
        </div>
        <div class="filter-sort-price">
            <h6> Sort by: Relevance | 14 results </h6>
        </div>
    </div>
</div>
<section class="products-section">
    <div class="container">

        <div class="row g-4">
            @if($allProducts->count() > 0)
            @foreach ($allProducts as $allProductsProduct)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-duration="1000">
                <div class="product-card">
                    <div class="product-image">
                        <span class="sale-badge">Sale</span>
                        <img src="{{ asset('storage/' .$allProductsProduct->productImage[0]->image_url) }}"
                            class="default-img" alt="{{ $allProductsProduct->name }}">
                        <img src="{{ asset('storage/' .$allProductsProduct->productImage[1]->image_url) }}"
                            class="hover-img" alt="{{ $allProductsProduct->name }} Hover">
                    </div>
                    <h4>{{ $allProductsProduct->product_name}}</h4>
                    <p class="price">
                        @if (isset($allProductsProduct->price) && isset($allProductsProduct->discount))
                        @php
                        $discountPrice = $allProductsProduct->price - ($allProductsProduct->price *
                        $allProductsProduct->discount_percentage / 100);
                        @endphp
                        <span class="discounted">Rs. {{ number_format($discountPrice, 2) }}</span>
                        <span class="original">Rs. {{ number_format($allProductsProduct->price, 2) }}</span>
                        @else
                        <span class="price">Rs. {{ number_format($allProductsProduct->price, 2) }}</span>
                        @endif
                    </p>
                </div>
            </div>
            @endforeach
            @endif

        </div>
        <div class="product-pagination">
            {{ $allProducts->links() }}
        </div>
    </div>
</section>

@endsection