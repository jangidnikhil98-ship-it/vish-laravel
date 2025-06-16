@extends('frontend.layouts.app')

@section('content')
<style>
    .product-page {
        max-width: 1200px;
        margin: 50px auto;
        padding: 20px;
        font-family: Arial, sans-serif;
    }

    .product-container {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }

    /* Left Section: Images */
    .product-images {
        flex: 1;
        min-width: 300px;
    }

    .product-main-image img {
        width: 100%;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .product-thumbnails {
        display: flex;
        margin-top: 10px;
        gap: 10px;
    }

    .product-thumbnails img {
        width: 60px;
        height: 60px;
        border-radius: 5px;
        cursor: pointer;
        border: 1px solid #ddd;
    }

    .product-thumbnails img:hover {
        border-color: #f82ba9;
    }

    /* Right Section: Details */
    .product-details {
        flex: 2;
        background: #fff;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .product-title {
        font-size: 24px;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .product-price {
        font-size: 22px;
        color: #e63946;
        margin-bottom: 15px;
    }

    .product-options label {
        font-size: 14px;
        font-weight: bold;
        margin-bottom: 5px;
        display: block;
        color: #444;
    }

    .product-options select,
    .product-options textarea,
    .product-options input[type="file"] {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 14px;
    }

    .product-options textarea {
        resize: none;
        height: 80px;
    }

    .add-to-cart-btn {
        display: inline-block;
        background-color: #f82ba9;
        color: #fff;
        font-size: 16px;
        padding: 10px 25px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    .add-to-cart-btn:hover {
        background-color: #e22594;
    }

    /* Features Section */
    .product-features {
        display: flex;
        justify-content: space-around;
        align-items: center;
        margin-top: 30px;
        padding: 20px;
        background-color: #f9f9f9;
        border-radius: 10px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }

    .feature-item {
        text-align: center;
    }

    .feature-item img {
        width: 50px;
        height: 50px;
        margin-bottom: 10px;
    }

    .feature-item h4 {
        font-size: 16px;
        color: #444;
        margin-bottom: 5px;
    }

    .feature-item p {
        font-size: 12px;
        color: #777;
    }

    /* Similar Products Section */
    .similar-products {
.similar-products-section {
    margin-top: 40px;
    padding: 20px;
    background-color: #f9f9f9;
    border-radius: 8px;
}

.similar-products-section h3 {
    margin-bottom: 20px;
    font-size: 1.5rem;
    font-weight: bold;
    text-align: center;
}

.product-card {
    text-align: center;
    border: 1px solid #eaeaea;
    border-radius: 8px;
    overflow: hidden;
    background-color: #fff;
    margin: 10px 0;
}

.product-image {
    position: relative;
    overflow: hidden;
}

.product-image img {
    width: 100%;
    transition: transform 0.3s ease;
}

.product-image .hover-img {
    position: absolute;
    top: 0;
    left: 0;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.product-image:hover img.default-img {
    transform: scale(1.1);
}

.product-image:hover .hover-img {
    opacity: 1;
}

.sale-badge {
    position: absolute;
    top: 10px;
    left: 10px;
    background-color: #e74c3c;
    color: #fff;
    padding: 5px 10px;
    font-size: 0.8rem;
    border-radius: 5px;
}

.product-card h4 {
    font-size: 1rem;
    margin: 10px 0;
    font-weight: bold;
}

.product-card .price {
    font-size: 1rem;
    color: #444;
}

.product-card .price .discounted {
    color: #27ae60;
    font-weight: bold;
}

.product-card .price .original {
    text-decoration: line-through;
    color: #bbb;
    margin-left: 5px;
}


.review-section {
    margin-top: 40px;
    padding: 20px;
    background-color: #f9f9f9;
    border-radius: 8px;
}

.review-section h3 {
    margin-bottom: 20px;
    font-size: 1.5rem;
    font-weight: bold;
    text-align: center;
}

.reviews {
    margin-bottom: 20px;
}

.review {
    padding: 10px 0;
}

.review h4 {
    font-size: 1.2rem;
    margin-bottom: 5px;
}

.review p {
    margin: 5px 0;
}

.reply {
    margin-left: 20px;
    padding: 5px 10px;
    background-color: #f1f1f1;
    border-left: 3px solid #007bff;
}

.review-form {
    margin-top: 20px;
    padding: 20px;
    background-color: #fff;
    border: 1px solid #eaeaea;
    border-radius: 8px;
}

.review-form h4 {
    margin-bottom: 20px;
    font-size: 1.2rem;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    font-weight: bold;
}

.form-buttons {
    display: flex;
    gap: 10px;
}

.form-buttons .btn {
    padding: 8px 20px;
}

</style>

<div class="product-page">
    <div class="product-container">
        <!-- Left: Images -->
        <div class="product-images">
            <div class="product-main-image">
                <img src="/path-to-main-image.jpg" alt="Main Product Image">
            </div>
            <div class="product-thumbnails">
                <img src="/path-to-thumbnail1.jpg" alt="Thumbnail 1">
                <img src="/path-to-thumbnail2.jpg" alt="Thumbnail 2">
                <img src="/path-to-thumbnail3.jpg" alt="Thumbnail 3">
            </div>
        </div>

        <!-- Right: Details -->
        <div class="product-details">
            <h1 class="product-title">Personalized Wooden Slice Photo Frame</h1>
            <div class="product-price">Rs. 840.00 <span style="text-decoration: line-through; color: #888;">Rs. 1600.00</span></div>
            <form action="/add-to-cart" method="POST">
                @csrf
                <div class="product-options">
                    <label for="size">Size</label>
                    <select id="size" name="size">
                        <option value="small">4 to 5 Inches</option>
                        <option value="medium">5 to 6 Inches</option>
                        <option value="large">7 to 8 Inches</option>
                    </select>

                    <label for="message">Front Side Message</label>
                    <textarea id="message" name="message" placeholder="Enter your custom message here"></textarea>

                    <label for="photo">Upload Your Picture</label>
                    <input type="file" id="photo" name="photo">
                </div>

                <button type="submit" class="add-to-cart-btn">Add to Cart</button>
            </form>
        </div>
    </div>

    <!-- Features Section -->
    <div class="product-features">
        <div class="feature-item">
            <img src="/path-to-icon1.png" alt="Orders Icon">
            <h4>15k+ Orders</h4>
            <p>Dispatched</p>
        </div>
        <div class="feature-item">
            <img src="/path-to-icon2.png" alt="Damage Cover Icon">
            <h4>Damage Cover</h4>
            <p>Free</p>
        </div>
        <div class="feature-item">
            <img src="/path-to-icon3.png" alt="Replacement Icon">
            <h4>7 Days</h4>
            <p>Wrong Delivered Replacement</p>
        </div>
        <div class="feature-item">
            <img src="/path-to-icon4.png" alt="Secure Checkout Icon">
            <h4>Secure Checkout</h4>
            <p>Secure Payment</p>
        </div>
    </div>

    <!-- Similar Products Section -->
<div class="similar-products-section">
    <h3>Similar Products You May Like</h3>
    <div class="row">
        <!-- Product Card 1 -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="product-card">
                <div class="product-image">
                    <span class="sale-badge">Sale</span>
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary.jpg') }}"
                        class="default-img" alt="Wooden Frame">
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary-2.jpg') }}"
                        class="hover-img" alt="Wooden Frame Hover">
                </div>
                <h4>Personalized Wooden Slice Photo Frame – Wedding Anniversary</h4>
                <p class="price">
                    <span class="discounted">Rs. 690.00</span>
                    <span class="original">Rs. 1,380.00</span>
                </p>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="product-card">
                <div class="product-image">
                    <span class="sale-badge">Sale</span>
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary.jpg') }}"
                        class="default-img" alt="Wooden Frame">
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary-2.jpg') }}"
                        class="hover-img" alt="Wooden Frame Hover">
                </div>
                <h4>Personalized Wooden Slice Photo Frame – Wedding Anniversary</h4>
                <p class="price">
                    <span class="discounted">Rs. 690.00</span>
                    <span class="original">Rs. 1,380.00</span>
                </p>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="product-card">
                <div class="product-image">
                    <span class="sale-badge">Sale</span>
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary.jpg') }}"
                        class="default-img" alt="Wooden Frame">
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary-2.jpg') }}"
                        class="hover-img" alt="Wooden Frame Hover">
                </div>
                <h4>Personalized Wooden Slice Photo Frame – Wedding Anniversary</h4>
                <p class="price">
                    <span class="discounted">Rs. 690.00</span>
                    <span class="original">Rs. 1,380.00</span>
                </p>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="product-card">
                <div class="product-image">
                    <span class="sale-badge">Sale</span>
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary.jpg') }}"
                        class="default-img" alt="Wooden Frame">
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary-2.jpg') }}"
                        class="hover-img" alt="Wooden Frame Hover">
                </div>
                <h4>Personalized Wooden Slice Photo Frame – Wedding Anniversary</h4>
                <p class="price">
                    <span class="discounted">Rs. 690.00</span>
                    <span class="original">Rs. 1,380.00</span>
                </p>
            </div>
        </div>

        <!-- Add more product cards as needed -->
    </div>
</div>

<div class="review-section">
    <h3>Customer Reviews</h3>
    
    <!-- Display Existing Reviews -->
    <div class="reviews">
        <!-- Review 1 -->
        <div class="review">
            <h4>Great Product!</h4>
            <p><strong>John Doe</strong> on <em>10th June 2024</em></p>
            <p>I loved the quality of this product. Highly recommend it!</p>
            
            <!-- Reply -->
            <div class="reply">
                <p><strong>Admin Reply:</strong> Thank you, John! We're glad you loved it!</p>
            </div>
        </div>
        <hr>
        
        <!-- Add more reviews here -->
    </div>
    
    <!-- Write Review Button -->
    <button id="writeReviewBtn" class="btn btn-primary">Write a Review</button>

    <!-- Review Form (Initially Hidden) -->
    <div id="reviewForm" class="review-form" style="display: none;">
        <h4>Write a Review</h4>
        <form>
            <div class="form-group">
                <label for="reviewTitle">Review Title</label>
                <input type="text" id="reviewTitle" class="form-control" placeholder="Enter review title" required>
            </div>
            <div class="form-group">
                <label for="displayName">Display Name</label>
                <input type="text" id="displayName" class="form-control" placeholder="Enter your name" required>
            </div>
            <div class="form-group">
                <label for="reviewImage">Upload Image</label>
                <input type="file" id="reviewImage" class="form-control">
            </div>
            <div class="form-group">
                <label for="email">Email ID</label>
                <input type="email" id="email" class="form-control" placeholder="Enter your email" required>
            </div>
            <div class="form-group">
                <label for="reviewMessage">Your Review</label>
                <textarea id="reviewMessage" class="form-control" rows="4" placeholder="Write your review here..." required></textarea>
            </div>
            <div class="form-buttons">
                <button type="submit" class="btn btn-success">Submit</button>
                <button type="button" id="cancelReviewBtn" class="btn btn-secondary">Cancel</button>
            </div>
        </form>
    </div>
</div>

</div>
@endsection
   <script src="{{ asset('js/frontend/jquery-3.6.0.min.js') }}"></script>
<script>
$(document).ready(function () {
    $('#writeReviewBtn').on('click', function () {
        alert('Please login to write a review.');
        $('#reviewForm').show();
    });

    $('#cancelReviewBtn').on('click', function () {
        $('#reviewForm').hide();
    });
});


</script>
