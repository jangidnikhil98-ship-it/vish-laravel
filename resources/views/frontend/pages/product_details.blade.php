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

                        @if(isset($productDtails->productImage[3]))
                        <div class="product-detailsimages-list">
                            <img src="{{ asset('storage/' . $productDtails->productImage[3]->image_url) }}"
                                class="default-img" alt="{{ $productDtails->name }}">
                        </div>
                        @endif
                    </div>
                </div>
            </div>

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

                    <!-- Hidden fields for product data -->
                    <input type="hidden" id="product_id" value="{{ $productDtails->id }}">
                    <input type="hidden" id="product_type" value="{{ $productDtails->product_type }}">
                    <input type="hidden" id="product_price" value="{{ $productDtails->price }}">
                    <input type="hidden" id="discounted_price"
                        value="{{ $productDtails->discounted_price ?? $productDtails->price }}">
                    {{-- {{dd($productDtails->product_type);}} --}}
                    @if($productDtails->product_type === 'frame')
                    <div class="size-options">
                        <button type="button" data-size="5x4">5x4 Inch</button>
                        <button type="button" class="best-value" data-size="6x4">6x4 Inch</button>
                        <button type="button" data-size="8x6">8x6 Inch</button>
                        <button type="button" data-size="10x8">10x8 Inch</button>
                        <button type="button" data-size="12x9">12x9 Inch</button>
                    </div>
                    <input type="hidden" id="selected_size" value="6x4"> <!-- Default selected size -->
                    @elseif($productDtails->product_type === 'slice')
                    <div class="size-options">
                        <button type="button" class="best-value" data-size="6">6 inches</button>
                        <button type="button" data-size="8">8 inches</button>
                    </div>
                    <input type="hidden" id="selected_size" value="6"> <!-- Default selected size -->
                    @endif

                    <div class="variation-options">
                        <button type="button" class="most-popular" data-variation="one_side">One Side Photo &
                            Message</button>
                        <button type="button" data-variation="both_sides">Both Sides Photos & Messages</button>
                    </div>
                    <input type="hidden" id="selected_variation" value="one_side"> <!-- Default selection -->

                    <div class="gift-wrap">
                        <button type="button" data-gift="no" class="gift-wrap-active">No</button>
                        <button type="button" data-gift="yes">Yes (+₹50)</button>
                    </div>
                    <input type="hidden" id="gift_wrapping" value="no"> <!-- Default selection -->

                    <div class="customize-section">
                        <p>Customize Your Product Before Order! 🎉</p>
                        <input type="text" id="front_message" placeholder="Front Side Message" class="form-control mb-2"
                            required>
                        <input type="text" id="back_message" placeholder="Back Side Message" class="form-control mb-2"
                            style="display:none;">

                        <div class="document-upload creat-artisttoken mb-sm-2 mb-0">
                            <div class="form-group">
                                <div class="dropzone dropzone-single dz-clickable" data-toggle="dropzone"
                                    data-dropzone-url="http://">
                                    <div class="dz-default dz-message">
                                        <div class="upload-doc">
                                            <img src="{{ asset('img/frontend/upload.svg')}}" alt="" class="img-fluid">
                                        </div>
                                        <h6>Upload Front Image</h6>
                                        <input type="file" id="front_image" accept="image/*" required>
                                        <span class="file-name"></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="document-upload creat-artisttoken mb-sm-2 mb-0" id="back_image_upload"
                            style="display:none;">
                            <div class="form-group">
                                <div class="dropzone dropzone-single dz-clickable" data-toggle="dropzone"
                                    data-dropzone-url="http://">
                                    <div class="dz-default dz-message">
                                        <div class="upload-doc">
                                            <img src="{{ asset('img/frontend/upload.svg')}}" alt="" class="img-fluid">
                                        </div>
                                        <h6>Upload Back Image</h6>
                                        <input type="file" id="back_image" accept="image/*">
                                        <span class="file-name"></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="prtyuj">
                            <div class="practice-plus-minus">
                                <button type="button" class="minus">-</button>
                                <input type="number" id="mtr_quantity" value="1" min="1" class="valid"
                                    aria-invalid="false">
                                <button type="button" class="plus">+</button>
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
        @forelse($productDtails->productRatting as $review)
        <div class="single-review border-bottom pb-3 mb-3">
            <strong>{{ $review->first_name .' '. $review->last_name ?? 'Anonymous' }}</strong>

            {{-- Display star ratings --}}
            <span class="text-warning">
                @for ($i = 1; $i <= 5; $i++) @if ($i <=$review->rating)
                    ★
                    @else
                    ☆
                    @endif
                    @endfor
            </span>

            <p>{{ $review->comment }}</p>
        </div>
        @empty
        <p>No reviews yet. Be the first to review this product!</p>
        @endforelse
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

             $('.size-options button').click(function() {
            $('.size-options button').removeClass('active');
            $(this).addClass('active');
            $('#selected_size').val($(this).data('size'));
        });
         $('.size-options button').click(function() {
        $(this).siblings().removeClass('best-value');
        $(this).addClass('best-value');
        const selectedSize = $(this).data('size');
        $('#selected_size').val(selectedSize);
    });
    
       $('.gift-wrap button').click(function() {
        $(this).siblings().removeClass('gift-wrap-active');
        $(this).addClass('gift-wrap-active');
        const giftOption = $(this).data('gift');
        $('#gift_wrapping').val(giftOption);
    });
    
    // Trigger click on the default selected button
    $('.gift-wrap .gift-wrap-active').trigger('click');
    $('.size-options .best-value').trigger('click');

     $('.variation-options button').click(function() {
        $(this).siblings().removeClass('most-popular');
        $(this).addClass('most-popular');
        const selectedVariation = $(this).data('variation');
        $('#selected_variation').val(selectedVariation);
        
        // Show/hide back message and image fields based on selection
        if (selectedVariation === 'both_sides') {
            $('#back_message').show().attr('required', true);
            $('#back_image_upload').show();
            $('#back_image').attr('required', true);
        } else {
            $('#back_message').hide().removeAttr('required');
            $('#back_image_upload').hide();
            $('#back_image').removeAttr('required');
        }
    });
    
    // Trigger click on the default selected button
    $('.variation-options .most-popular').trigger('click');
        // Variation selection
        $('.variation-options button').click(function() {
            $('.variation-options button').removeClass('active');
            $(this).addClass('active');
            const variation = $(this).data('variation');
            $('#selected_variation').val(variation);
            
            // Show/hide back message and image based on variation
            if (variation === 'both_sides') {
                $('#back_message').show().attr('required', true);
                $('#back_image_upload').show();
                if ($('#back_image').prop('required') !== true) {
                    $('#back_image').attr('required', true);
                }
            } else {
                $('#back_message').hide().removeAttr('required');
                $('#back_image_upload').hide();
                $('#back_image').removeAttr('required');
            }
        });

        // Gift wrapping selection
        $('.gift-wrap button').click(function() {
            $('.gift-wrap button').removeClass('active');
            $(this).addClass('active');
            $('#gift_wrapping').val($(this).data('gift'));
        });

        // File upload display
        $('input[type="file"]').change(function() {
            const fileName = $(this).val().split('\\').pop();
            $(this).siblings('.file-name').text(fileName);
        });

        // Quantity controls
        $('.minus').click(function() {
            var $input = $(this).siblings('input'); 
            var count = parseInt($input.val(), 10) - 1; 
            count = Math.max(count, 1); 
            $input.val(count).change(); 
        });  
        
        $('.plus').click(function() {
            var $input = $(this).siblings('input'); 
            var count = parseInt($input.val(), 10) + 1; 
            $input.val(count).change(); 
        });

        // Add to cart functionality
        $('#add-to-basket').click(function(e) {
            e.preventDefault();
            
            // Validate required fields
            const frontImage = $('#front_image')[0].files[0];
            if (!frontImage) {
                toastr.error('Please upload a front image');
                return;
            }
            
            if ($('#selected_variation').val() === 'both_sides' && !$('#back_image')[0].files[0]) {
                toastr.error('Please upload a back image for this variation');
                return;
            }
            
            if (!$('#front_message').val()) {
                toastr.error('Please enter a front message');
                return;
            }
            
            // Collect all data
            const formData = new FormData();
            formData.append('product_id', $('#product_id').val());
            formData.append('product_type', $('#product_type').val());
            formData.append('size', $('#selected_size').val());
            formData.append('variation', $('#selected_variation').val());
            formData.append('gift_wrapping', $('#gift_wrapping').val());
            formData.append('front_message', $('#front_message').val());
            formData.append('back_message', $('#back_message').val() || '');
            formData.append('quantity', $('#mtr_quantity').val());
            formData.append('price', $('#discounted_price').val());
            formData.append('front_image', frontImage);
            
            if ($('#selected_variation').val() === 'both_sides') {
                formData.append('back_image', $('#back_image')[0].files[0]);
            }
            
            formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

            // Submit via AJAX
            $.ajax({
                url: "{{ route('frontend.basket.basketDataSave') }}",
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $(".loderClass").show();
                },
                complete: function() {
                    $(".loderClass").hide();
                },
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        location.reload(); // Reload the page to reflect changes
                        
                        // Update the cart count in the header
                        $('.proudcu-counter span').text(response.basket_count);
                        
                        // If the cart offcanvas is open, update its contents
                        if ($('#offcanvasExample').hasClass('show')) {
                            updateCartContents();
                        }
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function(xhr) {
                    const errors = xhr.responseJSON.errors;
                    if (errors) {
                        $.each(errors, function(key, value) {
                            toastr.error(value[0]);
                        });
                    } else {
                        toastr.error('There was an error adding the product to the basket.');
                    }
                }
            });
        });
    
       });
</script>
@endsection