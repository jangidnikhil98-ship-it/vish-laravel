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
            <input type="text" id="product-search" placeholder="Search your products" autocomplete="off">
        </div>

        {{-- <div class="filter-sort-price">
            <h6> Sort by: Relevance | 14 results </h6>
            <div class="discover-more">
                <div class="produc-type appearnc-arrow">
                    <label for="exampleInputEmail1" class="form-label">Filter by</label>
                    <select class="form-select inspiration-filter">
                        <option value="">All Products</option>
                        <option value="section-1">Birthday</option>
                        <option value="section-2">Wedding & Anniversary</option>
                        <option value="section-3">Bestseller</option>
                    </select>
                </div>
            </div>
            <div>
            </div>
        </div> --}}
    </div>
</div>
<section class="products-section">
    <div class="container">
        <div class="row text-center justify-content-center g-4" id="product-grid">

            @if($allProducts->isNotEmpty())
            @foreach ($allProducts as $bestsellersProduct)
            <div class="col-6 col-sm-4 col-md-3 col-lg-3">
                <div class="category-item-annivesary">
                    <a href="{{ route('frontend.page.productDetails', $bestsellersProduct->product_name_slug) }}">
                        <div class="birthday-item">
                            <img src="{{ $bestsellersProduct->mainImage?->image_url
                            ? asset('storage/'.$bestsellersProduct->mainImage?->image_url)
                            : asset('img/no-image.png') }}" class="default-img"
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
            @else
            <h4>No products found</h4>
            @endif

        </div>
    </div>
</section>


<script>
$(document).ready(function(){

    let typingTimer;
    let delay = 400; // debounce

    $('#product-search').on('keyup', function(){

        clearTimeout(typingTimer);

        let search = $(this).val();

        typingTimer = setTimeout(function(){

            $.ajax({
                url: "{{ route('frontend.page.ajaxSearch') }}",
                type: "GET",
                data: {
                    search: search
                },
                success: function(response){
                     $('#product-grid').html(response.html);
                }
            });

        }, delay);
    });

});
</script>
@endsection