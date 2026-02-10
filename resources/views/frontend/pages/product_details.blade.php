@extends('frontend.layouts.app')
@section('content')
<style>
    .product-detailsimages-list {
        cursor: pointer;
    }

    .product-detailsimages-list.active {
        border: 2px solid #613a18;
        padding: 3px;
    }

    .price {
        font-size: 20px;
        font-weight: 600;
    }

    .price .discounted {
        color: #613a18;
        margin-right: 10px;
        font-size: 25px;
    }

    .price .original {
        text-decoration: line-through;
        color: #999;
        margin-right: 8px;
    }

    .price .sale {
        background: #613a18;
        color: #fff;
        padding: 2px 8px;
        font-size: 12px;
        border-radius: 4px;
    }
    button:disabled {
    cursor: not-allowed;
}

</style>
<section class="product-inner-page-content">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="product-details-outer">
                    <div class="image-wrapper-details">
                        <img id="mainProductImage" src="{{ $productDtails->mainImage?->image_url 
                                ? asset('storage/'.$productDtails->mainImage->image_url)
                                : asset('img/no-image.png') }}" class="default-img"
                            alt="{{ $productDtails->product_name }}">

                    </div>
                    <div class="product-detailsimages">
                        @foreach($productDtails->productImage as $key => $img)
                        <div class="product-detailsimages-list {{ $key == 0 ? 'active' : '' }}"
                            data-image="{{ asset('storage/'.$img->image_url) }}">

                            <img src="{{ asset('storage/'.$img->image_url) }}" class="default-img"
                                alt="{{ $productDtails->product_name }}">
                        </div>
                        @endforeach

                    </div>



                </div>
            </div>

            <div class="col-md-6">
                <div class="product-details-outer">
                    <h1 class="product-title">{{$productDtails->product_name}}</h1>
                    <div class="rating text-warning">

                        {{-- FULL STARS --}}
                        @for ($i = 1; $i <= floor($avgRating); $i++) ★ @endfor {{-- HALF STAR --}} @if($avgRating -
                            floor($avgRating)>= 0.5)
                            ☆
                            @endif

                            {{-- EMPTY STARS --}}
                            @for ($i = ceil($avgRating); $i < 5; $i++) ☆ @endfor <span class="text-dark">
                                ({{ $avgRating }} / 5 • {{ $reviewCount }} reviews)
                                </span>
                    </div>

                    @php
                    $price = $productDtails->price;
                    $discount = $productDtails->discount ?? 0;
                    $discountedPrice = $price - ($price * $discount / 100);
                    $defaultSize = $productDtails->sizes->where('is_default', 1)->first()
                    ?? $productDtails->sizes->first();
                    @endphp
                    <p class="price">
                        <span class="discounted" id="display_discounted_price">
                            Rs. {{ number_format(
                            $defaultSize
                            ? ($defaultSize->price - ($defaultSize->price * $defaultSize->discount / 100))
                            : $productDtails->price,
                            2
                            ) }}
                        </span>

                        @if($defaultSize && $defaultSize->discount > 0)
                        <span class="original" id="display_original_price">
                            Rs. {{ number_format($defaultSize->price, 2) }}
                        </span>
                        <span class="sale">Sale</span>
                        @endif
                    </p>


                    <p class="features"><i class="fa-solid fa-plus"></i> <span> Free Shipping </span></p>
                    <p class="features"><i class="fa-solid fa-plus"></i> <span> Free Stand Wooden / Mdf</span></p>
                    <p class="features"><i class="fa-solid fa-plus"></i> <span> Free Damage Cover </span></p>
                    <p class="features"><i class="fa-solid fa-plus"></i> <span> Photo Customization </span></p>
                    @php
                    $defaultSize = $productDtails->sizes->where('is_default', 1)->first()
                    ?? $productDtails->sizes->first();
                    @endphp

                    <div class="size-options">
                        @foreach($productDtails->sizes as $size)
                        @php
                        $finalPrice = $size->price - ($size->price * $size->discount / 100);
                        @endphp

                        <button type="button"
                            class="size-btn {{ $size->id === optional($defaultSize)->id ? 'best-value active' : '' }}"
                            data-size-id="{{ $size->id }}" data-price="{{ $size->price }}"
                            data-discount="{{ $size->discount }}" data-final-price="{{ $finalPrice }}">
                            {{ $size->label }}
                        </button>
                        @endforeach
                    </div>

                    <input type="hidden" id="selected_size" value="{{ optional($defaultSize)->id }}">

                    <!-- Hidden fields for product data -->
                    <input type="hidden" id="product_id" value="{{ $productDtails->id }}">
                    <input type="hidden" id="product_type" value="{{ $productDtails->product_type }}">
                    <input type="hidden" id="product_price" value="{{ $productDtails->price }}">
                    <input type="hidden" id="discounted_price" value="{{ $defaultSize
        ? ($defaultSize->price - ($defaultSize->price * $defaultSize->discount / 100))
        : $productDtails->price }}">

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
                        <!-- <button type="button" data-variation="both_sides">Both Sides Photos & Messages</button> -->
                    </div>
                    <input type="hidden" id="selected_variation" value="one_side"> <!-- Default selection -->

                    <!-- <div class="gift-wrap">
                        <button type="button" data-gift="no" class="gift-wrap-active">No</button>
                        <button type="button" data-gift="yes">Yes (+₹50)</button>
                    </div> -->
                    <!-- <input type="hidden" id="gift_wrapping" value="no">  -->

                    <div class="customize-section">
                        <p>Customize Your Product Before Order! 🎉</p>
                        <input type="text" id="front_message"
                            placeholder="Please enter the message you want to write on the frame"
                            class="form-control mb-2" required>
                        <div class="invalid-feedback" id="front_message_error"></div>
                        <input type="text" id="back_message" placeholder="Back Side Message" class="form-control mb-2"
                            style="display:none;">
                        <div class="invalid-feedback" id="back_message_error"></div>

                        <div class="document-upload creat-artisttoken mb-sm-2 mb-0">
                            <div class="form-group">
                                <div class="dropzone dropzone-single dz-clickable" data-toggle="dropzone"
                                    data-dropzone-url="http://">
                                    <div class="dz-default dz-message">
                                        <div class="upload-doc">
                                            <img src="{{ asset('img/frontend/upload.svg')}}" alt="" class="img-fluid">
                                        </div>
                                        <h6>Please upload the photo you want to customize.</h6>
                                        <input type="file" id="front_image" accept="image/*" required>
                                        <input type="hidden" id="saved_front_image" value="">
                                        <span class="file-name"></span>
                                        <div class="invalid-feedback d-block" id="front_image_error"></div>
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
                                        <div class="invalid-feedback d-block" id="back_image_error"></div>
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

                            <!-- Buttons Row -->
                            <div class="row mt-3">

                                <!-- Add to Cart -->
                                <div class="col-12 col-md-6 mb-2 mb-md-0">
                                    <button class="add-to-cart donate-btn w-100" id="add-to-basket">
                                        Add to Cart
                                    </button>
                                </div>

                                <!-- Buy Now -->
                                <div class="col-12 col-md-6">
                                    <button class="buy-now-btn donate-btn w-100" id="buy-now">
                                        Buy Now
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="product-section container">
    <div class="row text-center justify-content-center g-4">
        <h3 class="mb-4 similerpro">You may also like</h3>


        @if($relatedProducts->isNotEmpty())
        @foreach ($relatedProducts as $bestsellersProduct)
        <div class="col-6 col-sm-4 col-md-3 col-lg-3" data-aos="fade-up" data-aos-duration="500">
            <div class="category-item-annivesary">
                <a href="{{ route('frontend.page.productDetails', $bestsellersProduct->product_name_slug) }}">
                    <div class="birthday-item">
                        <img src="{{ $bestsellersProduct->mainImage?->image_url
                            ? asset('storage/'.$bestsellersProduct->mainImage->image_url)
                            : asset('img/no-image.png') }}">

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
</section>


<section class="review-section container mt-5">
    <h3 class="mb-4" style="color:#613a18;">Customer Reviews</h3>

    <div class="reviews-list">

        @forelse($reviews as $review)
        <div class="single-review border-bottom pb-3 mb-3">

            <strong>
                {{ $review->first_name }}
                {{ $review->last_name ?? '' }}
            </strong>

            {{-- ⭐ STAR RATING --}}
            <div class="text-warning mb-1">
                @for ($i = 1; $i <= 5; $i++) @if ($i <=floor($review->rating))
                    ★
                    @elseif ($review->rating >= $i - 0.5)
                    ☆
                    @else
                    ☆
                    @endif
                    @endfor
                    <span class="text-muted">({{ $review->rating }})</span>
            </div>

            <p>{{ $review->comment }}</p>

        </div>
        @empty
        <p>No reviews available.</p>
        @endforelse

    </div>
</section>

<div class="loaded loderClass">
    <div id="loader-wrapper" style="visibility: visible;">
        <div id="loader"></div>
        <div class="loader-section section-left"></div>
        <div class="loader-section section-right"></div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/browser-image-compression@2.0.2/dist/browser-image-compression.js"></script>

<script>
    $(document).ready(function() {


        function validateAndPrepareForm() {

            // Clear previous errors
            $('.invalid-feedback').text('');
            $('.form-control').removeClass('is-invalid');

            let isValid = true;
            const variation = $('#selected_variation').val();

            const frontImage = $('#front_image')[0].files[0];
            const backImage = $('#back_image')[0]?.files[0];
            const frontMessage = $('#front_message').val().trim();
            const backMessage = $('#back_message').val().trim();

            // FRONT IMAGE
            if (!frontImage) {
                $('#front_image_error').text('Please upload the photo you want to customize.');
                isValid = false;
            }

            // FRONT MESSAGE
            if (!frontMessage) {
                $('#front_message').addClass('is-invalid');
                $('#front_message_error').text('Please enter the message you want to write on the frame.');
                isValid = false;
            }

            // BOTH SIDES VALIDATION
            if (variation === 'both_sides') {

                if (!backImage) {
                    $('#back_image_error').text('Please upload the back side photo.');
                    isValid = false;
                }

                if (!backMessage) {
                    $('#back_message').addClass('is-invalid');
                    $('#back_message_error').text('Please enter the back side message.');
                    isValid = false;
                }
            }

            if (!isValid) {
                return false;
            }

            // Prepare FormData
            const formData = new FormData();

            formData.append('product_id', $('#product_id').val());
            formData.append('product_type', $('#product_type').val());
            formData.append('size', $('#selected_size').val());
            formData.append('variation', variation);
            formData.append('gift_wrapping', $('#gift_wrapping').val());
            formData.append('front_message', frontMessage);
            formData.append('back_message', backMessage);
            formData.append('quantity', $('#mtr_quantity').val());
            formData.append('price', $('#discounted_price').val());
            // formData.append('front_image', frontImage);
            formData.append('front_image_url', $('#saved_front_image').val());
            


            if (variation === 'both_sides') {
                formData.append('back_image', backImage);
            }

            formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

            return formData;
        }


        $('#front_message').on('input', function() {
            if ($(this).val().trim() !== '') {
                $(this).removeClass('is-invalid');
                $('#front_message_error').text('');
            }
        });

        $('#back_message').on('input', function() {
            if ($(this).val().trim() !== '') {
                $(this).removeClass('is-invalid');
                $('#back_message_error').text('');
            }
        });

        $('#front_image').on('change', function() {
            if (this.files.length > 0) {
                $('#front_image_error').text('');
            }
        });

        $('#back_image').on('change', function() {
            if (this.files.length > 0) {
                $('#back_image_error').text('');
            }
        });

        var weight = $('#weight').val();
        $('.total_weight').html(weight);
        var discounted_price = $('#discounted_price').val();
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

        $('#mtr_quantity').on('change', function() {
            var value = $(this).val();
            var weight = $('#weight').val();

            var totalWeight = value * weight;
            totalWeight = totalWeight.toFixed(2);

            $('.total_weight').text(totalWeight);
            $('.total_meters').text(value);

            var totalPrice = discounted_price * value;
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

            const formData = validateAndPrepareForm();

            if (!formData) return;

            $.ajax({
                url: "{{ route('frontend.basket.basketDataSave') }}",
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,

                success: function(response) {

                    toastr.success(response.message);
                    $('#basket-count').text(response.basketCount);
                    $('#basket-total').text('Rs ' + response.totalAmount);
                    let itemHtml = `
                        <div class="addproduct-list">

                            <div class="product-image-cart">
                                <img src="${response.item.image}" class="img-fluid">
                            </div>

                            <div class="pr-price">
                                <h2>${response.item.name}</h2>

                                <p>Size:
                                    <strong>${response.item.size}</strong>
                                </p>

                                <h6>Rs. ${response.item.price}</h6>

                                <div class="prty-count">
                                    <div class="practice-plus-minus">
                                        <button class="minus" data-id="${response.item.id}">-</button>
                                        <input type="number"
                                            class="quantity-input"
                                            data-id="${response.item.id}"
                                            value="${response.item.quantity}"
                                            min="1">
                                        <button class="plus" data-id="${response.item.id}">+</button>
                                    </div>

                                    <div class="delete-product">
                                        <button><i class="fa-solid fa-trash"></i></button>
                                    </div>
                                </div>
                            </div>

                            <div class="pr-price-yut">
                                <h2>Rs ${response.item.total}</h2>
                            </div>

                        </div>
                    `;

                    // ✅ Remove empty message if exists
                    $('.pd-list .text-center').remove();
                    $('.pd-list .empty-basket').remove();
                    $('.empty-basket').remove();


                    // ✅ Add item to cart UI
                    $('.pd-list').prepend(itemHtml);

                    // ✅ Open cart
                    let offcanvas = new bootstrap.Offcanvas(
                        document.getElementById('offcanvasExample')
                    );
                    offcanvas.show();

                },

                error: function() {
                    toastr.error('Something went wrong.');
                }
            });
        });

        $('#buy-now').click(function(e) {
            e.preventDefault();

            const formData = validateAndPrepareForm();

            if (!formData) return;

            // ✅ Add buy_now flag
            formData.append('buy_now', 1);

            $.ajax({
                url: "{{ route('frontend.basket.basketDataSave') }}",
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function () {
                $(".loderClass").show();
                isRequestInProgress = true;
                },
                complete: function () {
                $(".loderClass").hide();
                isRequestInProgress = false;
                },
                success: function(response) {

                    if (response.success) {

                        // ✅ Redirect to checkout
                        window.location.href = response.redirect_url;

                    } else {
                        toastr.error(response.message);
                    }

                },

                error: function() {
                    toastr.error('Something went wrong.');
                }
            });
        });
    });




    $(document).on('click', '.product-detailsimages-list', function() {
        const newImage = $(this).data('image');

        if (!newImage) return;

        $('#mainProductImage').fadeOut(100, function() {
            $(this).attr('src', newImage).fadeIn(100);
        });

        $('.product-detailsimages-list').removeClass('active');
        $(this).addClass('active');
    });



    $(document).on('click', '.size-btn', function() {

        $('.size-btn').removeClass('active best-value');
        $(this).addClass('active best-value');

        const price = parseFloat($(this).data('price'));
        const discount = parseFloat($(this).data('discount'));
        const finalPrice = parseFloat($(this).data('final-price'));
        const sizeId = $(this).data('size-id');

        $('#display_discounted_price').text('Rs. ' + finalPrice.toFixed(2));
        $('#discounted_price').val(finalPrice);
        $('#selected_size').val(sizeId);

        if (discount > 0) {
            if (!$('#display_original_price').length) {
                $('.price').append(
                    `<span class="original" id="display_original_price">
                    Rs. ${price.toFixed(2)}
                 </span>
                 <span class="sale">Sale</span>`
                );
            } else {
                $('#display_original_price').text('Rs. ' + price.toFixed(2));
            }
        } else {
            $('#display_original_price').remove();
            $('.sale').remove();
        }
    });

    $('#front_image').on('change', async function () {

    function toggleCartButtons(disabled = true) {
        $('#add-to-basket').prop('disabled', disabled);
        $('#buy-now').prop('disabled', disabled);

        if(disabled){
            $('#add-to-basket').css('opacity', '0.6');
            $('#buy-now').css('opacity', '0.6');
        }else{
            $('#add-to-basket').css('opacity', '1');
            $('#buy-now').css('opacity', '1');
        }
    }

    const file = this.files[0];
    if (!file) return;

    const options = {
        maxSizeMB: 0.3,
        maxWidthOrHeight: 1200,
        initialQuality: 0.6,
        useWebWorker: true,
        fileType: 'image/jpeg'
    };

    try {
        $(".loderClass").show();
        toggleCartButtons(true);

        const compressedFile = await imageCompression(file, options);

        console.log(
            `Original: ${(file.size/1024/1024).toFixed(2)} MB → 
             Compressed: ${(compressedFile.size/1024/1024).toFixed(2)} MB`
        );

        let formData = new FormData();
        formData.append('image', compressedFile);
        formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

        $.ajax({
            url: "{{ route('frontend.basket.productcastImage') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,

            success: function (res) {
                $(".loderClass").hide();
                toggleCartButtons(false);

                if (res.success) {
                    $('#saved_front_image').val(res.path);
                    $('#mainProductImage').attr('src', res.url);
                } else {
                    toastr.error('Upload failed');
                }
            },
            error: function () {
                $(".loderClass").hide();
                toggleCartButtons(false);
                toastr.error('Upload error');
            }
        });

    } catch (e) {
        $(".loderClass").hide();
        toastr.error('Compression failed');
        console.error(e);
    }
});


</script>
@endsection