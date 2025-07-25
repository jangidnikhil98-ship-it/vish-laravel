@extends('frontend.layouts.app')
@section('content')
  <style>

    .success-card {
      background-color: white;
      padding: 40px;
      border-radius: 16px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      text-align: center;
      max-width: 400px;
    }

    .success-card h1 {
      color: #613a18;
      font-size: 28px;
      margin-bottom: 20px;
    }

    .success-card p {
      font-size: 18px;
      margin-bottom: 10px;
    }

    .order-id {
      font-weight: bold;
      font-size: 20px;
      color: #613a18;
      background-color: #ece4da;
      padding: 10px;
      border-radius: 8px;
      display: inline-block;
      margin-top: 10px;
    }
  </style>
  <div class="success-card">
    <h1>🎉 Order Successful!</h1>
    <p>Your product has been ordered successfully.</p>
    <p>Your Order ID is:</p>
    <div class="order-id">{{$order->order_number}}</div>
  </div>

@endsection