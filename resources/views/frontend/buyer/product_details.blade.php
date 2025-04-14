@extends('frontend.layouts.app')
@section('content')
<section class="dashboard pt-0 detailspage dashboardpage">
  <div class="container-fluid px-4">
    <div class="product-self">
      @include('frontend.includes.sidebar')
      <div class="prodetail-right pt-4 pt-xl-5">
        <div class="row">
          <div class="col-sm-12 col-lg-5 col-xl-6 mb-4 mb-lg-0">



            <div class="prdt-img" id="zoom-container" @if(isset($productDetail) && $productDetail->stock_quantity < 1)
                style="background-color: white; position: relative;" @endif>

                <a href="javascript:void(0)" class="favoriteProduct" productId="{{$productDetail->id}}">
                  <span>
                    @if ($productDetail->favouriteProduct && $productDetail->favouriteProduct->id)
                    <i class="fa-solid fa-heart" style="color: #ff8787;"></i>
                    @else
                    <i class="fa-regular fa-heart"></i>
                    @endif
                  </span>
                </a>


                {{-- Overlay for Out of Stock --}}
                @if(isset($productDetail) && $productDetail->stock_quantity < 1) <div class="overlay"
                  style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.5); z-index: 1;">
              </div>
              @endif


              {{-- Product Image --}}
              @if(isset($images) && $images->count() > 0 && optional($images->first())->image_url)
              <img id="main-image" src="{{ asset('storage/productMediaLibrary/'.$images->first()->image_url) }}" alt="Product"
                class="img-fluid">
              @else
              <img id="main-image" src="{{ asset('img/frontend/parod-1.png') }}" alt="Product" class="img-fluid">
              @endif

              {{-- Out of Stock Message --}}
              @if(isset($productDetail) && $productDetail->stock_quantity < 1) <div class="out-of-stock">
              <h2> Out of Stock </h2>
              <h6 class="favoriteProduct" productId="{{$productDetail->id}}">Set a reminder <span>or</span> add it to Wishlist</h6>
              </div>
              @endif
            </div>




            <div class="deat-tb">
              @foreach($images as $image)
              <div class="thumbnail">
                <img src="{{ asset('storage/productMediaLibrary/'.$image->image_url) }}" class="img-fluid img-thumbnail"
                  alt="Thumbnail {{ $loop->index + 1 }}">
              </div>
              @endforeach
            </div>
          </div>


          <div class="col-md-12 col-lg-7 col-xl-6 pe-2 pe-lg-4 pe-xxl-5">
            <div class="cricular-market">
              <p>Circular Marketplace / Reused Materials - Deadstock</p>
              <h6>{{$productDetail->product_name}}</h6>
              <span>PC ID <em>#{{$productDetail->pc_id}}</em></span>

            </div>

            <div class="av-price">
              <h2>{{get_currency_symbol($productDetail->currency)}} {{ number_format($productDetail->price -
                ($productDetail->price
                * $productDetail->discount / 100), 2) }}</h2>
              <h6>
                <span> {{get_currency_symbol($productDetail->currency)}} {{$productDetail->price}} </span>
                <br><strong>/metre</strong>
              </h6>

              @if($productDetail->discount > 0)
              <p>{{$productDetail->discount}}% off</p>
              @else
              <p>No discount available</p>
              @endif

            </div>


            <div class="color-tabing">
              <h5>Color: {{$productDetail->colour}}</h5>
              <div class="color-teal">
                <div class="dtgty">
                  <div class="product-colour" style="background-color: {{$productDetail->colour}};">
                    <!-- The color will be shown here as a background -->
                  </div>
                </div>
              </div>
            </div>

            <div class="meter-required">
              <h5>Meters required</h5>
              <div class="mcq-tab">
                <h6><span>MOQ:</span> {{$productDetail->minimum_order_quantity}} metres </h6>




                @if($productDetail->stock_quantity < 1)
                <h6><span>Available quantity: </span> <span class="out-stock">Out of stock</span></h6>
                @else
                <h6><span>Available quantity: </span> {{$productDetail->stock_quantity}} metres</h6>
                @endif


              </div>
            </div>
            <div class="total-weight cotton-reduse">
              <div class="practice-plus-minus">
                <button class="minus">-</button>
                <input type="text" id="mtr_quantity" value="{{ $productDetail->minimum_order_quantity ?? 1 }}" class="valid" aria-invalid="false">
                <button class="plus">+</button>
                <button class="Metres">Metres</button>
              </div>
              <div class="weight-parcel">
                <h6>Total weight: </h6>
                <div class="d-flex weight-cover">
                  <div class="weight-lost">
                    <h6 class="total_weight"></h6>
                  </div>
                  <div class="weight-lost">
                    <button>KG</button>
                  </div>
                </div>
              </div>
            </div>

            <input type="hidden" id="minimum_order_qty" value="{{$productDetail->minimum_order_quantity}}">
            @php
                $totalAmount = number_format($productDetail->price - ($productDetail->price *
                $productDetail->discount /
                100), 2);
                $totalAmount = number_format($productDetail->minimum_order_quantity * $totalAmount,2);
            @endphp

            <div class="price-summary-data">
              <img src="{{ asset('img/frontend/price.svg')}}" class="img-fluid" alt="price">
              <h2><em>Price Summary : &nbsp;</em>{{get_currency_symbol($productDetail->currency)}}</h2> &nbsp; <h2
                class="total_amount"> {{$totalAmount}}</h2> &nbsp;<h2> for </h2>&nbsp; <h2 class="total_meters">&nbsp;{{$productDetail->minimum_order_quantity}}</h2> &nbsp;<h2>meters</h2>
            </div>

            <div class="material-data">
              <h5>Material LCA data</h5>
              <div class="lca-data">
                <img src="{{ asset('img/frontend/lca-img.png')}}" class="lca" alt="lca">
              </div>
            </div>

            <div class="order-btn">
              @if($productDetail->sample_offering == 1)
              <button class="white-btn" id="sample-order" data-product-id="{{ $productDetail->id }}" role="button" {{
                $productDetail->stock_quantity < 1 ? 'disabled' : '' }}>Order a sample
              </button>
              @endif

              <button class="white-btn" id="add-to-basket" data-product-id="{{ $productDetail->id }}" {{ $productDetail->stock_quantity <
                  1 ? 'disabled' : '' }}>Add to basket
              </button>

              <button class="white-btn" id="buy-now" data-product-id="{{ $productDetail->id }}" {{ $productDetail->stock_quantity < 1
                  ? 'disabled' : '' }}>Buy Now
              </button>
            </div>



          </div>
        </div>
        <section class="prodcut-difrenttype">
          <div class="row">
            <div class="col-lg-7 mb-4 mb-lg-0">
              <div class="row">
                <div class="col-md-6">
                  <div class="fabric">
                    <h6>Product Details </h6>
                    <div class="brdr-rt brdr-rt-none">
                      <div class="compostion">
                        <ul>
                          <li>Fabric type</li>
                          <li class="cotton">{{$productDetail->fabric_type}} </li>
                        </ul>
                      </div>

                      <div class="compostion">
                        <ul>
                          <li>Composition</li>
                          <li class="cotton">
                            {{ !empty($productDetail->fibre_1_percentage) ? $productDetail->fibre_1_percentage . '%' : '' }} {{
                            $productDetail->fibre_name_1 ?? '' }}<br>
                            {{ !empty($productDetail->fibre_2_percentage) ? $productDetail->fibre_2_percentage . '%' : '' }} {{
                            $productDetail->fibre_name_2 ?? '' }}<br>
                            {{ !empty($productDetail->fibre_3_percentage) ? $productDetail->fibre_3_percentage . '%' : '' }} {{
                            $productDetail->fibre_name_3 ?? '' }}
                          </li>
                        </ul>
                      </div>

                      <div class="compostion">
                        <ul>
                          <li>Fibre pattern</li>
                          <li class="cotton">{{$productDetail->fabric_pattern}} </li>
                        </ul>
                      </div>


                      <div class="compostion">
                        <ul>
                          <li>Weight (g/cm2)</li>
                          <li class="cotton">{{$productDetail->weight}} </li>
                        </ul>
                      </div>

                      <div class="compostion">
                        <ul>
                          <li>Width (cm)</li>
                          <li class="cotton">{{$productDetail->width}} </li>
                        </ul>
                      </div>

                      <div class="compostion">
                        <ul>
                          <li>Stretch</li>
                          <li class="cotton">{{$productDetail->stretch}} </li>
                        </ul>
                      </div>

                      <div class="compostion">
                        <ul>
                          <li>Country of origin</li>
                          <li class="cotton">{{$productDetail->location_country}} </li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>


                <div class="col-md-6">
                  <div class="fabric">
                    <h6 style="visibility: hidden;">Product Details </h6>
                    <div class="compostion">
                      <ul>
                        <li>Dyed or Non-Dyed </li>
                        <li class="cotton">{{$productDetail->dyed}} </li>
                      </ul>
                    </div>

                    <div class="compostion">
                      <ul>
                        <li>Colour</li>
                        <li class="cotton">
                          {{$productDetail->colour}}</li>
                      </ul>
                    </div>

                    <div class="compostion">
                      <ul>
                        <li>Wash/Dry clean</li>
                        <li class="cotton">{{$productDetail->wash_dry_clean}} </li>
                      </ul>
                    </div>


                    <div class="compostion">
                      <ul>
                        <li>Tumble dry</li>
                        <li class="cotton">{{$productDetail->tumble_dry == 1 ? 'Yes' : 'No' }} </li>
                      </ul>
                    </div>

                    <div class="compostion">
                      <ul>
                        <li>Iron temperature</li>
                        <li class="cotton">{{$productDetail->iron_temperature}} </li>
                      </ul>
                    </div>

                    <div class="compostion">
                      <ul>
                        <li>Bleaching</li>
                        <li class="cotton">{{$productDetail->bleaching}} </li>
                      </ul>
                    </div>

                    <div class="compostion">
                      <ul>
                        <li>Additional care instruction</li>
                        <li class="cotton">{{$productDetail->additional_cleaning_instructions}} </li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>


            <div class="col-lg-5">
              <div class="fabric">
                <h6>Showroom </h6>
                <div class="compostion-sh">
                  <p><strong> In Showroom: </strong> {{ $productDetail->sample_in_showroom ? 'Yes' : 'No' }}</p>
                  <p><strong> Location: </strong> Linen Hall, 162-168 Regent St., London W1B 5TB</p>
                </div>

                <div class="compostion-head">
                  <h6>Description</h6>
                  <p>{{$productDetail->description}}</p>
                </div>

                <div class="compostion-infor">
                  <h6>Logistical Information</h6>
                  <p><strong> Location: </strong> {{$productDetail->location_city_region}},
                    {{$productDetail->location_country}}
                  </p>
                  <p><strong> Lead Time: </strong> This product should be delivered to you in <span> 7-14 working
                      days.</span>
                  </p>
                </div>
              </div>
            </div>
          </div>
        </section>

        @php
        $certifications = [
        'GOTS' => 'img/frontend/gots.png',
        'Fair Trade' => 'img/frontend/fair-trade.png',
        'Better Cotton Initiative' => 'img/frontend/better-cotton.png',
        'FSC' => 'img/frontend/fsc.jpg',
        'Cotton Made in Africa' => 'img/frontend/cotton-africa.jpg',
        'OEKO-TEX' => 'img/frontend/oeko.png',
        'WRAP' => 'img/frontend/wrap.png',
        'Organic Content Standard' => 'img/frontend/organic.png',
        'Responsible Wool Standard' => 'img/frontend/responsible-wool-standard.png',
        'Sedex' => 'img/frontend/sedex.jpg',
        ];

        // Fetch material certifications from the database
        $materialCertifications = array_filter([
          $productDetail->material_certification_1 ?? null,
          $productDetail->material_certification_2 ?? null,
          $productDetail->material_certification_3 ?? null
        ]);

        $validCertifications = array_filter($materialCertifications, function($cert) use ($certifications) {
        return isset($certifications[$cert]);
        });
        @endphp


        <section class="certification">
          <div class="row">
            <div class="col-md-12">
              <h2>Certifications</h2>
              @if(count($validCertifications) > 0)
              <div class="certification-img">
                @foreach($validCertifications as $certification)
                <div class="certification-img-got">
                  <img src="{{ asset($certifications[$certification]) }}" alt="{{ $certification }}" class="img-fluid">
                  <h6>{{ $certification }}</h6>
                </div>
                @endforeach
              </div>
              @else
              <p>No certifications available.</p> <!-- You can remove this if you just want to hide it -->
              @endif
            </div>
          </div>
        </section>
        <section class="insipration">
          <div class="insipration-content">
            <h2>Inspirations</h2>
           <div class="row">
            <div class="col-md-4 text-center">
              @if (!empty($inspiration['image']))
                <img src="{{ asset($inspiration['image']) }}" alt="{{ $inspiration['title'] }}" class="img-fluid">
              @endif

              </div>
           

            <div class="col-md-4">
              <div class="jacket-reve-tb">
                @if (!empty($inspiration['title']))
                    <h6>{{$inspiration['title']}}</h6>
                @endif

                @if (!empty($inspiration['description']))
                     {!! Str::limit($inspiration['description'], 200, '...') !!}
                @endif
              </div>
            </div>

            <div class="col-md-4 text-center">
              <div class="jacket-reve">
                <img src="{{ asset('img/frontend/jacket-2.svg')}}" alt="jacket" class="img-fluid">


              </div>
            </div>
          </div>

          </div>
        </section>
        <section class="similar-product">
          <div class="p-drty">
            <h2>Similar products</h2>
          </div>
          <div class="container-fluid">

            <div class="lising-product">



              @foreach($similarProducts as $key=>$item)
              <div class="lp-col">
                <div class="prod-img">
                  <a href="{{ route('frontend.buyer.buyerProductDetails') }}?id={{$item->id}}">
                    <img src="{{ isset($item->productImage) && count($item->productImage) > 0
                                    ? asset('storage/productMediaLibrary/' . $item->productImage[0]->image_url)
                                    : asset('img/frontend/parod-1.png') }}" class="img-fluid" alt="{{$item->product_name}}">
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
        </section>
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
<input type="hidden" id="weight" value="{{$productDetail->weight}}">
<input type="hidden" id="discounted_price"
  value="{{ number_format($productDetail->price - ($productDetail->price * $productDetail->discount / 100), 2) }}">
<script>

  document.getElementById('zoom-container').addEventListener('mousemove', function (e) {
    const container = e.currentTarget;
    const image = container.querySelector('img');

    // Get container dimensions
    const containerRect = container.getBoundingClientRect();
    const x = e.clientX - containerRect.left; // X-coordinate relative to container
    const y = e.clientY - containerRect.top; // Y-coordinate relative to container

    // Calculate transform origin percentages
    const xPercent = (x / containerRect.width) * 100;
    const yPercent = (y / containerRect.height) * 100;

    // Update the transform origin to follow the cursor
    image.style.transformOrigin = `${xPercent}% ${yPercent}%`;
  });
 $(document).ready(function () {
      var weight = $('#weight').val();
      $('.total_weight').html(weight);

      var discounted_price = $('#discounted_price').val();

      // Remove commas and convert to float
      discounted_price = parseFloat(discounted_price.replace(/,/g, ''));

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

          var totalWeight = value * weight;
          totalWeight = totalWeight.toFixed(2);

          $('.total_weight').text(totalWeight);
          $('.total_meters').text(value);

          var totalPrice = discounted_price * value;
          $('.total_amount').text(totalPrice.toFixed(2) + ' ');
      });
  });

          document.querySelectorAll('.thumbnail img').forEach(thumbnail => {
            thumbnail.addEventListener('click', function() {
              document.getElementById('main-image').src = this.src;
              document.querySelectorAll('.thumbnail img').forEach(img => img.classList.remove('active'));
              this.classList.add('active');
            });
          });
</script>


<script>
  document.querySelectorAll('.thumbnail img').forEach(thumbnail => {
          thumbnail.addEventListener('click', function() {
          document.getElementById('main-image').src = this.src;
          document.querySelectorAll('.thumbnail img').forEach(img => img.classList.remove('active'));
          this.classList.add('active');
          });
          });


          $(document).ready(function() {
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
                    url: "{{ route('frontend.basket.addToBasket') }}",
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
                      // Debug response to verify its structure
                    $('.without-product').remove();

                    const existingItem = $(`.addproduct-list[data-id="${response.basket.id}"]`);
                    if (existingItem.length > 0) {
                        // Update the existing item's quantity and amount
                        existingItem.find('.product-quantity').text(response.quantity + ' m');
                        existingItem.find('.product-amount').text(response.currency + parseFloat(response.amount).toFixed(2));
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
                                <h2 class="product-amount">${response.currency}${parseFloat(response.amount).toFixed(2)}</h2>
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
                        <div class="total-price">
                            <h2>Total:</h2>
                            <h2 id="total-amount">£0.00</h2>
                        </div>
                        </div>
                        <div class="go-basket">
                          <a href="{{ route('frontend.basket.basketDetail') }}">Go to Basket</a>
                        </div>`;
                        $('#baskettotal').append(basketItemsad);
                    }

                    $('.mob-basketCount, .basketCount').text(response.basket_count);

                    if (response.basket_count > 0) {
                      $(".mob-basketCount, .basketCount").show();
                    } else {
                      $(".mob-basketCount, .basketCount").hide();
                    }

                    // Update basket summary
                    $('#total-quantity').text(response.total_quantity + ' m');
                    $('#subtotal-amount').text(response.currency + parseFloat(response.subtotal_amount).toFixed(2));
                    $('#total-amount').text(response.currency + parseFloat(response.total_amount).toFixed(2));

                    $('#add-to-basket').text('Added to Basket');
                  // toastr.success('Product added to basket!');
                    $('.shopingIcon span').text(response.basket_count);
                    $('.tabSearchIcons span').text(response.basket_count);

                    if (response.basket_count > 0) {
                      $(".basketCount").text(response.userBasketCount).show();
                    } else {
                      $(".basketCount").hide();
                    }
                    },
                    error: function(xhr, status, error) {
                        alert('There was an error adding the product to the basket.');
                    }
                });
            });

            $(document).on('click', '#buy-now', function (e) {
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
                    url: "{{ route('frontend.basket.buyNow') }}",
                    type: 'POST',
                    beforeSend: function () {
                        $(".loderClass").show();
                        isRequestInProgress = true;
                    },
                    // complete: function () {
                    //     $(".loderClass").hide();
                    //     isRequestInProgress = false;
                    // },
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        product_id: productId,
                        quantity: quantity,
                        amount: amount,
                    },
                    success: function(response) {
                        // Redirect dynamically
                        $(".loderClass").show();
                        window.location.href = "{{ route('frontend.basket.basketDetailBuyNow') }}?tab=shipping-information";
                    },
                    error: function(xhr, status, error) {
                        alert('There was an error adding the product to the basket.');
                    }
                });
            });


            $(document).on('click', '#sample-order', function (e) {

                    e.preventDefault();
                    const productId = $(this).data('product-id');


                  $.ajax({
                    url: "{{ route('frontend.basket.sampleOrderNow') }}",
                    type: 'POST',
                    beforeSend: function () {
                        $(".loderClass").show();
                        isRequestInProgress = true;
                    },
                    // complete: function () {
                    //     $(".loderClass").hide();
                    //     isRequestInProgress = false;
                    // },
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        product_id: productId,
                    },
                    success: function(response) {
                      // Debug response to verify its structure
                        $(".loderClass").show();
                        window.location.href = "{{ route('frontend.basket.basketDetailSampleOrderNow') }}?tab=shipping-information";
                    },
                    error: function(xhr, status, error) {
                        alert('There was an error adding the product to the basket.');
                    }
                });
            });

      });

</script>
@endsection