@extends('frontend.layouts.app')
@section('content')
<section class="dashboard dashboardpage">
  <div class="container-fluid px-3 px-xl-4">
    <div class="product-searchpage">
      @include('frontend.includes.sidebar')
      <div class="right-products pt-4 pt-xl-5">

        <div class="cric">
          <div class="d-flex align-items-center mb-2">
            <div class="favorties-heading">
              <h3 class="mb-0">Favourites</h3>
              <p>Your Favorite List is a personalized collection of materials you've saved for easy access.</p>
            </div>
          </div>
        </div>

        <section class="order-information favouritesC">
          <div class="container-fluid">
            <div class="row">
              @if ($favouritesData->count() > 0)
              @foreach ($favouritesData as $favourite)
              @if (!empty($favourite->favouritesProducts))
              <div class="col-md-12">
                <div class="orderlist-view" data-product-id="{{ $favourite->favouritesProducts->id }}">
                  <div class="for-mobilefav">
                    <div class="accept-condition">
                      <div class="form-check mb-3 delete-favourite" data-id="{{ $favourite->id }}">
                        <img src="{{ asset('img/frontend/favourites_icon.svg')}}" class="img-fluid" alt="favourites">
                      </div>

                    </div>
                    <div class="product-image">

                      @if($favourite->favouritesProducts->productImage->count() > 0)
                      <img
                        src="{{ asset('storage/productMediaLibrary/'.$favourite->favouritesProducts->productImage[0]['image_url']) }}"
                        class="img-fluid" alt="product">
                      @else
                      <img src="{{ asset('img/frontend/parod-1.png')}}" class="img-fluid"
                        alt="{{$favourite->favouritesProducts->product_name}}">
                      @endif
                      <h6>{{$favourite->favouritesProducts->product_name}} </h6>
                    </div>
                  </div>
                  <div class="favrate-product">
                    <div class="practice-plus-minus">
                      <button class="minus">-</button>
                      <input type="text" value="1" class="valid mtr_quantity" aria-invalid="false">
                      <button class="plus">+</button>
                      <button class="Metres">Metres</button>
                    </div>

                    @php
                    $discounted_price = number_format($favourite->favouritesProducts->price -
                    ($favourite->favouritesProducts->price * $favourite->favouritesProducts->discount / 100), 2);
                    @endphp

                    <span class="price-per-unit" data-price="{{ $favourite->favouritesProducts->price }}"
                      data-discount-price="{{ $discounted_price }}"
                      data-discount="{{ $favourite->favouritesProducts->discount }}"
                      data-stock="{{ $favourite->favouritesProducts->stock_quantity }}">
                      @if($favourite->favouritesProducts->stock_quantity > 0)
                      {{get_currency_symbol($favourite->favouritesProducts->currency)}} {{
                      number_format($discounted_price, 2) }} /m
                      @else
                      <span class="text-danger">Stock not available</span>
                      @endif
                    </span>

                  </div>
                  <div class="pr-price">
                    <h2 class="total-price total_amount">
                      {{get_currency_symbol($favourite->favouritesProducts->currency)}} {{
                      number_format($discounted_price, 2) }}</h2>
                  </div>
                  <div class="addedtobasket-product">
                   

                    <div class="order-btn">
                      <button class="white-btn add-to-basket"
                        data-product-id="{{ $favourite->favouritesProducts->id }}">Add to basket</button>
                    </div>
                  </div>
                </div>
              </div>
              @endif
              @endforeach
              @else
              <h2>No favourites product found</h2>
              @endif
            </div>
          </div>
        </section>
      </div>
    </div>
  </div>
  <div class="loaded loderClass" style="display:none">
    <div id="loader-wrapper" style="visibility: visible;">
      <div id="loader"></div>
      <div class="loader-section section-left"></div>
      <div class="loader-section section-right"></div>
    </div>
  </div>
</section>
<script>
  $(document).ready(function () {
      var weight = $('#weight').val();
      $('.total_weight').html(weight);
     
        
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
          
          $(document).on("change", ".mtr_quantity", function () {
          var value = $(this).val(); // Get the quantity input value
          var weight = $("#weight").val(); // Get the weight value (common for all)
          
          // Calculate total weight
          var totalWeight = (value * weight).toFixed(2);
          
          // Get the parent container
          var parent = $(this).closest(".favrate-product");
          
          // Update the total weight and meters
          parent.find(".total_weight").text(totalWeight);
          parent.find(".total_meters").text(value);
          
          // Get the respective discounted price
          var discounted_price = parseFloat(parent.find(".price-per-unit").data("discount-price"));
          
          // Calculate the total price
          var totalPrice = (discounted_price * value).toFixed(2);
          
          // Find the `.total_amount` inside `.pr-price` within `.orderlist-view`
          var totalAmountElement = parent.closest(".orderlist-view").find(".total_amount");
          
          // Check if element exists
          if (totalAmountElement.length === 0) {
          console.log("Error: .total_amount element not found!");
          return;
          } else {
          console.log("Success: .total_amount element found.");
          }
          
          // Extract the currency symbol
          var currencySymbol = totalAmountElement.text().trim().charAt(0);
          
          // Update the total amount while keeping the currency symbol
          setTimeout(function () {
          totalAmountElement.text(currencySymbol + " " + totalPrice);
          }, 1);
          });

  });


  $(document).ready(function () {
    // Add to Basket Functionality
    $(document).on('click', '.add-to-basket', function (e) {
        e.preventDefault();

        const productId = $(this).data('product-id');
        const container = $(this).closest('.orderlist-view');
        const quantityInput = container.find('.mtr_quantity');
        const priceElement = container.find('.price-per-unit');
        const pricePerUnit = parseFloat(priceElement.data('price'));
        const discount = parseFloat(priceElement.data('discount')) || 0;
        const quantity = parseInt(quantityInput.val());

        if (!productId || quantity <= 0 || isNaN(pricePerUnit)) {
            toastr.error('Invalid product or quantity.');
            return;
        }

        const totalWithoutDiscount = pricePerUnit * quantity;
        const discountedTotal = totalWithoutDiscount - (totalWithoutDiscount * discount / 100);

        $.ajax({
            url: "{{ route('frontend.basket.addToBasket') }}",
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                product_id: productId,
                quantity: quantity,
                amount: discountedTotal.toFixed(2),
            },
            beforeSend: function () {
                $(".loderClass").show();
            },
            complete: function () {
                $(".loderClass").hide();
            },
            success: function (response) {
               // Debug response to verify its structure
            $('.without-product').remove();

            const existingItem = $(`.addproduct-list[data-id="${response.basket.id}"]`);
            if (existingItem.length > 0) {
                // Update the existing item's quantity and amount
                existingItem.find('.product-quantity').text(response.quantity + ' m');
                existingItem.find('.product-amount').text('£' + parseFloat(response.amount).toFixed(2));
            } else {
                // Append the new product to the basket list
                const basketItem = `
                <div class="addproduct-list active" data-id="${response.basket.id}">
                    <div class="product-image">
                        <img src="${response.product_image}" class="img-fluid" alt="product">
                        <h6>${response.product_name} <br>${response.material_type}</h6>
                    </div>
                    <div class="pr-price">
                        <p class="product-quantity">${response.quantity} m</p>
                    </div>
                    <div class="pr-price">
                        <h2 class="product-amount">£${parseFloat(response.amount).toFixed(2)}</h2>
                        <img src="{{ asset('img/frontend/dlt-product.svg') }}" class="img-fluid delete-product" alt="delete" data-id="${response.basket.id}">
                    </div>
                </div>`;
                $('#basket-list').append(basketItem);
                $('#baskettotal').empty();
                const basketItemsad = `
                <div class="qun-total">
                  <div class="qunaty-total">
                    <p>Quantity: </p>
                    <p id="total-quantity">0 m</p>
                  </div>
    
                <div class="qunaty-total">
                    <p>Subtotal: </p>
                    <p id="subtotal-amount">£0.00</p>
                </div>
                <div class="total-price total_amount">
                    <h2>Total:</h2>
                    <h2 id="total-amount">£0.00</h2>
                </div>
                </div>
                <div class="go-basket">
                  <a href="{{ route('frontend.basket.basketDetail') }}">Go to Basket</a>
                </div>`;
                $('#baskettotal').append(basketItemsad);
            }

            // Update basket summary
            $('#total-quantity').text(response.total_quantity + ' m');
            $('#subtotal-amount').text('£' + parseFloat(response.subtotal_amount).toFixed(2));
            $('#total-amount').text('£' + parseFloat(response.total_amount).toFixed(2));

            toastr.success('Product added to basket!');
            $('.shopingIcon span').text(response.basket_count);


            if (response.basket_count > 0) {
              $(".basketCount").text(response.userBasketCount).show();
            } else {
              $(".basketCount").hide();
            }
            },
            error: function (xhr) {
                console.error(xhr.responseText);
                toastr.error('An error occurred. Please try again.');
            },
        });
    });

    // Delete Favourite Functionality
    $(document).on('click', '.delete-favourite', function (e) {
        e.preventDefault();

        const favouriteId = $(this).data('id');
        const row = $(this).closest('.orderlist-view');

        if (!favouriteId) {
            toastr.error('Favourite ID not found.');
            return;
        }

        $.ajax({
            url: "{{ route('frontend.user.favouriteProductDelete') }}",
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                id: favouriteId,
            },
            beforeSend: function () {
                $(".loderClass").show();
            },
            complete: function () {
                $(".loderClass").hide();
            },
            success: function (response) {
                if (response.success) {
                    row.remove();
                    toastr.success(response.message);
                } else {
                    toastr.error(response.message || 'Failed to delete favourite.');
                }
            },
            error: function (xhr) {
                console.error(xhr.responseText);
                toastr.error('An error occurred. Please try again.');
            },
        });
    });
});

 
</script>
@endsection