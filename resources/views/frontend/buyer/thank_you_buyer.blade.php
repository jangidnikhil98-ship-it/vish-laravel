@extends('frontend.layouts.app')
@section('content')
<section class="thankyou-purchase">
    <div class="order-confirmationdetails">
        <div class="confirmation-orderbox">
            <h6>Order Confirmation</h6>
            <h2>Thank You for your purchase!</h2>                
            <p class="final-text-order">
                Your orders has been successfully processed. Please check your shipping tracking details in <a href="{{route('frontend.buyer.orderManagement')}}"> Order Management </a>.
            </p>
        </div>
    </div>
</section>
<div class="other-bought">
    <h2>Others bought also</h2>
</div>
<div class="conf-purchaseorder">
    <div class="lising-product">
        @foreach($orderItems as $key=>$item)
        <div class="lp-col">
            <div class="prod-img">
                <a href="{{ route('frontend.buyer.buyerProductDetails') }}?id={{$item->id}}">
                    <img src="{{ isset($item->productImage) && count($item->productImage) > 0 
                                            ? asset('storage/productMediaLibrary/' . $item->productImage[0]->image_url) 
                                            : asset('img/frontend/parod-1.png') }}" class="img-fluid"
                        alt="{{$item->product_name}}">
                </a>

                <a href="#" class="favoriteProduct" productId="{{ $item->id }}">
                    <span>
                        @if ($item->favouriteProduct && $item->favouriteProduct->product_id)
                        <i class="fa-solid fa-heart" style="color: #ff8787;"></i>
                        @else
                        <i class="fa-regular fa-heart"></i>
                        @endif
                    </span>
                </a>


            </div>
            <div class="product-content">
                <a href="{{ route('frontend.buyer.buyerProductDetails') }}?id={{$item->id}}">
                    <h2>{{$item->product_name}}</h2>
                </a>
            </div>
            <div class="product-price">
                <div class="roduct-price-kg">
                    <span>PRICE </span>
                    <h6>{{get_currency_symbol($item->currency)}} {{$item->price}} /kg</h6>
                </div>
                <div class="roduct-price-kg">
                    <span>Available </span>
                    <h6>{{$item->stock_quantity}} kg</h6>
                </div>
            </div>
        
            <div class="color-picker" style="background-color: {{ $item->colour }};">
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection