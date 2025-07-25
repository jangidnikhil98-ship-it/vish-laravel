@extends('frontend.layouts.app')
@section('content')
<section class="success-section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="success-card">
          <h1>🎉 Order Successful!</h1>
          <p>Your product has been ordered successfully.</p>
          <p>Your Order ID is:</p>
          <div class="order-id">{{$order->order_number}}</div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection