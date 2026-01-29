@extends('frontend.layouts.app')
@section('content')
@php
$title = 'All Products';
if(request('category')) $title = request('category').' Wooden Gifts';
if(request('type') == 'bestseller') $title = 'Bestseller Wooden Gifts';
@endphp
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
            <div class="discover-more">
                <div class="produc-type appearnc-arrow">
                    <label for="exampleInputEmail1" class="form-label">Filter by</label>
                    <select class="form-select inspiration-filter">
                        <option value="">All Products</option>
                        <option value="section-1">Birthday</option>
                        <option value="section-2">Wedding & Anniversary</option>
                        <option value="section-3">Bestseller</option>
                        <option value="section-4">PROCURECIRCULAR</option>
                        <option value="section-5">OIZA</option>
                    </select>
                </div>
            </div>
            <div>
            </div>
        </div>
    </div>
</div>
<section class="products-section">
    <!-- <div class="container">
                <div class="row g-4">
                    @if($allProducts->count() > 0)
                    @foreach ($allProducts as $allProductsProduct)
                    @php
                    $images = $allProductsProduct->productImage ?? collect();
                    $mainImage = $images->first();
                    @endphp

                    <div class="col-12 col-sm-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-duration="1000">
                        <div class="product-card">
                            <a href="{{ route('frontend.page.productDetails', $allProductsProduct->product_name_slug) }}">
                                <div class="product-image">
                                    <span class="sale-badge">Sale</span>
                                    <img src="{{ asset('storage/' .$allProductsProduct->productImage[0]->image_url) }}"
                                        class="default-img" alt="{{ $allProductsProduct->name }}">
                                </div>
                            </a>
                            <a href="{{ route('frontend.page.productDetails', $allProductsProduct->product_name_slug) }}">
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
                            </a>
                        </div>
                    </div>
                    @endforeach
                    @endif

                </div>
                <div class="product-pagination">
                    {{ $allProducts->links() }}
                </div>
            </div> -->
    <div class="container">
        <div class="row text-center justify-content-center g-4">

            @if($allProducts->isNotEmpty())
            @foreach ($allProducts as $bestsellersProduct)

            @php
            $images = $bestsellersProduct->productImage ?? collect();
            $mainImage = $images->first();
            $hoverImage = $images->skip(1)->first();
            @endphp
            <div class="col-6 col-sm-4 col-md-3 col-lg-3" data-aos="fade-up" data-aos-duration="500">
                <div class="category-item-annivesary">
                    <a href="{{ route('frontend.page.productDetails', $bestsellersProduct->product_name_slug) }}">
                        <div class="birthday-item">
                            <img src="{{ $mainImage
                        ? asset('storage/'.$mainImage->image_url)
                        : asset('img/no-image.png') }}"
                                class="default-img"
                                alt="{{ $bestsellersProduct->product_name }}">
                        </div>
                    </a>
                    <div class="artificial-engvraed">
                        <a href="{{ route('frontend.page.productDetails', $bestsellersProduct->product_name_slug) }}">
                            <p>{{ $bestsellersProduct->product_name }}</p>
                            <div class="product-price">
                                @php
                                $defaultSize = $bestsellersProduct->sizes->where('is_default', 1)->first()
                                ?? $bestsellersProduct->sizes->first();
                                @endphp
                                <h2>₹{{ number_format($defaultSize->final_price, 2) }}</h2>
                                <h6>₹{{ number_format($defaultSize->price, 2) }}</h6>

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