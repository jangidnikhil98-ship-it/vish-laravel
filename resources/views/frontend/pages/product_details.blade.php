@extends('frontend.layouts.app')
@section('content')
<section class="product-inner-page-content">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="product-details-outer">
                    <div class="image-wrapper-details">
                        <img src="{{ asset('storage/' .$productDtails->productImage[0]->image_url) }}"
                            class="default-img" alt="{{ $productDtails->name }}">
                    </div>
                    <div class="product-detailsimages">
                        <div class="product-detailsimages-list active"> <img
                                src="{{ asset('storage/' .$productDtails->productImage[1]->image_url) }}"
                                class="default-img" alt="{{ $productDtails->name }}"></div>
                        @if(isset($productDtails->productImage[2]))
                        <div class="product-detailsimages-list">
                            <img src="{{ asset('storage/' . $productDtails->productImage[2]->image_url) }}"
                                class="default-img" alt="{{ $productDtails->name }}">
                        </div>
                        @endif

                        {{-- Third image (conditionally shown) --}}
                        @if(isset($productDtails->productImage[3]))
                        <div class="product-detailsimages-list">
                            <img src="{{ asset('storage/' . $productDtails->productImage[3]->image_url) }}"
                                class="default-img" alt="{{ $productDtails->name }}">
                        </div>
                        @endif
                    </div>

                </div>
            </div>
            {{-- {{dd($productDtails->product_type);}} --}}
            <div class="col-md-6">
                <div class="product-details-outer">
                    <h1 class="product-title">{{$productDtails->product_name}}</h1>
                    <div class="rating">★★★★★ (6 reviews)</div>
                    <p class="price">Rs. 690.00 <span class="sale">Rs. 1,490.00</span> <span class="sale">Sale</span>
                    </p>
                    <p class="features">Made From Himalayan Deodar Wood</p>
                    <p class="features"><i class="fa-solid fa-plus"></i> <span> Free Shipping </span></p>
                    <p class="features"><i class="fa-solid fa-plus"></i> <span> Free Wooden Stand </span></p>
                    <p class="features"><i class="fa-solid fa-plus"></i> <span> Free Damage Cover </span></p>
                    <p class="features"><i class="fa-solid fa-plus"></i> <span> Photo Customization </span></p>
                    @if($productDtails->product_type === 'frame')
                    <div class="size-options">
                        <button>5x4 Inch</button>
                        <button class="best-value">6x4 Inch<</button>
                        <button>8x6 Inch</button>
                        <button>10x8 Inch</button>
                        <button>12x9 Inch</button>
                    </div>
                    @elseif($productDtails->product_type === 'slice')
                    <div class="size-options">
                        <button class="best-value">6 inches</button>
                        <button>8 inches</button>
                    </div>
                    @endif  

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
                        <div class="document-upload creat-artisttoken mb-sm-2 mb-0">
                            <div class="form-group">
                                <div class="dropzone dropzone-single dz-clickable" data-toggle="dropzone"
                                    data-dropzone-url="http://">
                                    <div class="dz-default dz-message">
                                        <div class="upload-doc">
                                            <img src="{{ asset('img/frontend/upload.svg')}}" alt="" class="img-fluid">
                                        </div>
                                        <h6>Upload a copy of your ID document (Back-side).</h6>
                                        <input type="file">
                                        <span>User.jpg</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="prtyuj">
                            <div class="practice-plus-minus">
                                <button class="minus">-</button>
                                <input type="text" id="mtr_quantity" value="1" class="valid" aria-invalid="false">
                                <button class="plus">+</button>
                            </div>
                            <button class="add-to-cart donate-btn" id="add-to-basket">Add to Cart</button>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="product-section container">
    <div class="row g-4">
        <h3 class="mb-4 similerpro">You may also like</h3>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-duration="1000">
            <div class="product-card">
                <div class="product-image">
                    <span class="sale-badge">Sale</span>
                    <img src="{{ asset('storage/images/product1-default.jpg') }}" class="default-img" alt="Product 1">
                    <img src="{{ asset('storage/images/product1-hover.jpg') }}" class="hover-img" alt="Product 1 Hover">
                </div>
                <h4>Product 1 Name</h4>
                <p class="price">
                    <span class="discounted">Rs. 1,200.00</span>
                    <span class="original">Rs. 1,500.00</span>
                </p>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-duration="1000">
            <div class="product-card">
                <div class="product-image">
                    <span class="sale-badge">Sale</span>
                    <img src="{{ asset('storage/images/product2-default.jpg') }}" class="default-img" alt="Product 2">
                    <img src="{{ asset('storage/images/product2-hover.jpg') }}" class="hover-img" alt="Product 2 Hover">
                </div>
                <h4>Product 2 Name</h4>
                <p class="price">
                    <span class="discounted">Rs. 2,500.00</span>
                    <span class="original">Rs. 3,000.00</span>
                </p>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-duration="1000">
            <div class="product-card">
                <div class="product-image">
                    <span class="sale-badge">Sale</span>
                    <img src="{{ asset('storage/images/product2-default.jpg') }}" class="default-img" alt="Product 2">
                    <img src="{{ asset('storage/images/product2-hover.jpg') }}" class="hover-img" alt="Product 2 Hover">
                </div>
                <h4>Product 2 Name</h4>
                <p class="price">
                    <span class="discounted">Rs. 2,500.00</span>
                    <span class="original">Rs. 3,000.00</span>
                </p>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-duration="1000">
            <div class="product-card">
                <div class="product-image">
                    <span class="sale-badge">Sale</span>
                    <img src="{{ asset('storage/images/product2-default.jpg') }}" class="default-img" alt="Product 2">
                    <img src="{{ asset('storage/images/product2-hover.jpg') }}" class="hover-img" alt="Product 2 Hover">
                </div>
                <h4>Product 2 Name</h4>
                <p class="price">
                    <span class="discounted">Rs. 2,500.00</span>
                    <span class="original">Rs. 3,000.00</span>
                </p>
            </div>
        </div>


        <!-- Add more product blocks here as needed -->
    </div>

</section>

<section class="review-section container mt-5">
    <h3 class="mb-4" style="color: #613a18;">Customer Reviews</h3>

    <div class="reviews-list mb-4">
        <div class="single-review border-bottom pb-3 mb-3">
            <strong>Priya Sharma</strong>
            <span class="text-warning">★★★★★</span>
            <p>Absolutely loved the quality! It was a perfect anniversary gift. Highly recommended.</p>
        </div>
        <div class="single-review border-bottom pb-3 mb-3">
            <strong>Rahul Verma</strong>
            <span class="text-warning">★★★★☆</span>
            <p>Beautifully crafted. Just wish the delivery was a bit faster.</p>
        </div>
        <div class="single-review border-bottom pb-3 mb-3">
            <strong>Meena Kapoor</strong>
            <span class="text-warning">★★★★★</span>
            <p>This wooden frame is so unique! The engraving was neat and exactly as I wanted.</p>
        </div>
        <div class="single-review border-bottom pb-3 mb-3">
            <strong>Aman Gupta</strong>
            <span class="text-warning">★★★★★</span>
            <p>Perfect gift idea. Great packaging, timely delivery, and beautiful finish.</p>
        </div>
        <div class="single-review border-bottom pb-3 mb-3">
            <strong>Sneha Joshi</strong>
            <span class="text-warning">★★★★☆</span>
            <p>Really happy with the customization. Will order again for birthdays!</p>
        </div>
    </div>
</section>


<script>
    $(document).ready(function () {
       var weight = $('#weight').val();
       $('.total_weight').html(weight);
       var discounted_price = $('#discounted_price').val();
           $('.minus').click(function () {
               var $input = $(this).siblings('input'); 
               var count = parseInt($input.val(), 10) - 1; 
               count = Math.max(count, 1); 
               $input.val(count).change(); 
           });  
       
           $('.plus').click(function () {
               var $input = $(this).siblings('input'); 
               var count = parseInt($input.val(), 10) + 1; 
               $input.val(count).change(); 
           });      

           $('#mtr_quantity').on('change', function () {
               var value = $(this).val(); 
               var weight = $('#weight').val(); 

             var totalWeight = value*weight;
             totalWeight = totalWeight.toFixed(2);

             $('.total_weight').text(totalWeight);
             $('.total_meters').text(value);

             var totalPrice = discounted_price*value;
             $('.total_amount').text(totalPrice.toFixed(2) + ' ');

            });

            $(document).on('click', '#add-to-basket', function (e) {
                e.preventDefault();
                const productId = $(this).data('product-id');
                const quantity = $('#mtr_quantity').val();
                const minimumOrderQty = $('#minimum_order_qty').val();
                const amount = $('.total_amount').text().replace(/[^0-9.-]+/g, "");
                if (quantity < minimumOrderQty) {
                    toastr.warning(`Quantity cannot be less than ${minimumOrderQty}`);
                    $(this).val(minimumOrderQty); // Reset to minimum
                    return false;
                }
              $.ajax({
                url: "{{ route('frontend.temporary.basketDataSave') }}",
                type: 'POST',
                beforeSend: function () {
                    $(".loderClass").show();
                    isRequestInProgress = true;
                },
                complete: function () {
                    $(".loderClass").hide();
                    isRequestInProgress = false;
                },
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    product_id: productId,
                    quantity: quantity,
                    amount: amount,
                },
                success: function(response) {
                  toastr.success('Added to basket successfully.Please login or signup to see your basket.');
                },
                error: function(xhr, status, error) {
                    alert('There was an error adding the product to the basket.');
                }
            });
            });
       });
</script>
@endsection