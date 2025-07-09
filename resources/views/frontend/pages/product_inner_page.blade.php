@extends('frontend.layouts.app')
@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personalized Wooden Slice Photo Frame</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
        .header { background-color: #4A2C2A; color: white; padding: 10px; text-align: center; }
        .nav { background-color: #fff; padding: 10px; display: flex; justify-content: space-between; }
        .nav a { margin: 0 15px; text-decoration: none; color: #4A2C2A; }
        .nav .right-icons { display: flex; gap: 10px; }
        .container { display: flex; padding: 20px; }
        .product-image { flex: 1; }
        .product-image img { max-width: 100%; height: auto; }
        .product-details { flex: 1; padding-left: 20px; }
        .product-title { font-size: 24px; margin-bottom: 10px; }
        .rating { color: #FFD700; margin-bottom: 10px; }
        .price { color: #4A2C2A; font-size: 20px; margin-bottom: 10px; }
        .sale { color: red; }
        .features { margin-bottom: 10px; }
        .size-options button, .variation-options button, .gift-wrap button { padding: 5px 10px; margin-right: 5px; }
        .size-options .best-value, .variation-options .most-popular { background-color: #ff0000; color: white; }
        .customize-section { margin-top: 20px; }
        .customize-section input { width: 100%; padding: 10px; margin-bottom: 10px; }
        .add-to-cart { background-color: #4A2C2A; color: white; padding: 10px 20px; border: none; cursor: pointer; width: 100%; }
    </style>
</head>
<body>

    <div class="container">
        <div class="product-image">
            <img src="product_image.jpg" alt="Personalized Wooden Slice Photo Frame">
            <div style="display: flex; gap: 10px; margin-top: 10px;">
                <img src="{{ asset('img/frontend/gift-image.jpg')}}" alt="Thumbnail 1" style="width: 80px; height: auto;">
                <img src="{{ asset('img/frontend/gift-image.jpg')}}" alt="Thumbnail 2" style="width: 80px; height: auto;">
                <img src="{{ asset('img/frontend/gift-image.jpg')}}" alt="Thumbnail 3" style="width: 80px; height: auto;">
                <img src="{{ asset('img/frontend/gift-image.jpg')}}" alt="Thumbnail 4" style="width: 80px; height: auto;">
            </div>
        </div>
        <div class="product-details">
            <h1 class="product-title">Personalized Wooden Slice Photo Frame – Wedding Anniversary</h1>
            <div class="rating">★★★★★ (6 reviews)</div>
            <p class="price">Rs. 690.00 <span class="sale">Rs. 1,490.00</span> <span class="sale">Sale</span></p>
            <p class="features">Made From Himalayan Deodar Wood</p>
            <p class="features">+ Free Shipping</p>
            <p class="features">+ Free Wooden Stand</p>
            <p class="features">+ Free Damage Cover</p>
            <p class="features">+ Photo Customization</p>
            <div class="size-options">
                <button>4 to 5 inches</button>
                <button class="best-value">5 to 6 inches</button>
                <button>6 to 7 inches</button>
                <button>7 to 8 inches</button>
                <button>8 to 9 inches</button>
            </div>
            <div class="variation-options">
                <button class="most-popular">One Side Photo & Message</button>
                <button>Both Sides Photos & Messages</button>
            </div>
            <div class="gift-wrap">
                <button>No</button>
                <button>Yes (+₹50)</button>
            </div>
            <div class="customize-section">
                <p>Customize Your Product Before Order! 🎉</p>
                <input type="text" placeholder="Front Side Message" />
                <input type="text" placeholder="Front Side Photo" disabled />
                <p>Your Pictures ⬇</p>
                <p>No file chosen</p>
                <button class="add-to-cart">Add to Cart</button>
                <p style="border: 1px dashed red; padding: 10px; margin-top: 10px;">How to select pictures and write message? <br> Before making any order please read product specification carefully!</p>
            </div>
        </div>
    </div>
@endsection