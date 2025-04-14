@php
$basketData = \App\Models\Basket::where('user_id',Auth::user()->id)->with('productsItems.productImage')->get();
$basketCount = \App\Models\Basket::where('user_id', Auth::user()->id)->where('product_mode', 'basket')->count();
@endphp
<section class="search-material headerpage">
    <div class="container-fluid px-3 px-lg-4 ps-0">
        <div class="search-top-bar">
            <div class="">
                <a class="javascript:void(0)" id="left-menu-toggle" class="left-menu-toggle">
                    <img src="{{ asset('img/frontend/menu-bar.svg')}}" class="img-fluid" alt="toggle-bar">
                </a>
                @if($currentSegment = request()->segment(1) == 'buyer')
                <a href={{ route('frontend.buyer.circularMarketPlace') }}>
                    <img src="{{ asset('img/frontend/image_logo.svg')}}" class="img-fluid" alt="logo">
                </a>
                @elseif($currentSegment = request()->segment(1) == 'supplier')
                <a href={{ route('frontend.supplier.dashboard') }}>
                        <img src="{{ asset('img/frontend/image_logo.svg')}}" class="img-fluid" alt="logo">
                </a>
                @endif
            </div>

            <div class="centerContainer">
                <div class="threedotOuter">
                    <div class="threedotInner leftInner"><span><img src="{{ asset('img/frontend/header-threedot.svg')}}"
                                alt="icon"></span>
                    </div>
                </div>

                @if($currentSegment = request()->segment(1) == 'buyer')
                <div class="searchContainer">
                    <div class="tabSearchIcons">
                        <a href="javascript:void(0)" class="showSearchPage">
                            <img src="{{ asset('img/frontend/mob-search-icon.svg')}}" alt="icon">
                        </a>
                        <a href="javascript:void(0)">
                            <img src="{{ asset('img/frontend/mob-bell-icon.svg')}}" alt="icon">
                        </a>
                        <a class="pos-rel" data-bs-toggle="offcanvas" href="#offcanvasExample" role="button"
                            aria-controls="offcanvasExample">

                            @if($basketCount > 0)
                            <span class="cart-counting basketCount mob-basketCount">{{$basketCount}}</span>
                            @endif
                            <span class="cart-counting basketCount mob-basketCount" style="display: none;"></span>
                            <img src="{{ asset('img/frontend/mob-cart-icon.svg')}}" alt="icon">
                        </a>
                    </div>

                    <span class="searchIcon showSearchPage">
                        <a href="javascript:void(0);" class="showSearchPage">
                            <img src="{{ asset('img/frontend/header-search-icon.svg')}}" alt="icon">
                        </a>
                    </span>
                    <span class="searchText">
                        <a href="javascript:void(0);" class="showSearchPage">
                            SEARCH MATERIAL BY NAME, CATEGORY, LOCATION
                        </a>
                    </span>
                    <div class="aiContainer"><span class="aiIcon"><img
                                src="{{ asset('img/frontend/header-ai.svg')}}"></span><span class="voiceIcon"><img
                                src="{{ asset('img/frontend/header-voice-record.svg')}}"></span></div>
                </div>
                @else

                <div class="searchContainer">
                    <div class="tabSearchIcons">
                        <a href="javascript:void(0)">
                            <img src="{{ asset('img/frontend/mob-bell-icon.svg')}}" alt="icon">
                        </a>
                    </div>

                    {{-- <span class="searchIcon showSearchPage">
                        <a href="javascript:void(0);" class="showSearchPage">
                            <img src="{{ asset('img/frontend/header-search-icon.svg')}}" alt="icon">
                        </a>
                    </span> --}}
                    <span class="searchText">
                        <div class="latestplan-data">
                            <a href="javascript:void(0);">
                                Your current plan is
                            </a>
                            <h2> <img src="{{ asset('img/frontend/group.png')}}" alt="icon"> 
                                @if(auth()->user()->hasActiveSubscription())
                                {{Auth::user()->subscription_name}}
                                @else
                                NO SUBSCRIPTION
                                @endif
                                ​</h2>
                        </div>
                    </span>
                    <div class="aiContainer change-cricular"><span><a href="{{ route('frontend.supplier.paymentPage') }}">Change</a></span></div>
                </div>
                @endif

                <div class="threedotOuter">
                    <div class="threedotInner rightInner"><span><img
                                src="{{ asset('img/frontend/header-threedot.svg')}}"></span></div>
                </div>
            </div>
            <div class="rightIconContainer">
                <span class="chatIcon">
                    <img src="{{ asset('img/frontend/header-chat.svg')}}" alt="Icon">
                </span>
                <span class="notifyIcon">
                    <img src="{{ asset('img/frontend/header-notify.svg')}}" alt="icon">
                </span>

                <span class="shopingIcon">
                    @if($currentSegment = request()->segment(1) == 'buyer')
                    <a data-bs-toggle="offcanvas" href="#offcanvasExample" role="button"
                        aria-controls="offcanvasExample">
                        @if($basketCount > 0)
                        <span class="basketCount">{{$basketCount}}</span>
                        @endif
                        <span class="basketCount" style="display: none"></span>
                        <img src="{{ asset('img/frontend/header-shoping.svg')}}" alt="Icon">
                    </a>
                    @endif
                </span>
            </div>
        </div>
    </div>
</section>

<section class="add-productbasket">

    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
        <div class="offcanvas-header">
            <div class="basket-heading">
                <div class="basket-model">
                    <img src="{{ asset('img/frontend/ico-basket-1.svg')}}" class="img-fluid" alt="basket">
                    <h5 class="offcanvas-title" id="offcanvasExampleLabel">Basket</h5>
                </div>
                <div class="basket-close">
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
            </div>
        </div>
        <div class="offcanvas-body">
            <div class="lr-paymentbox">
                <div class="pd-list" id="basket-list">
                    @if ($basketData->count()> 0)
                    @foreach($basketData as $basket)
                    <div class="addproduct-list active" data-id="{{ $basket->id }}">



                        <div class="product-image">
                            @if(!empty($basket->productsItems) && $basket->productsItems->productImage->isNotEmpty() && $basket->productsItems->productImage[0]->image_url)
                                <a href="{{ route('frontend.buyer.buyerProductDetails') }}?id={{ $basket->productsItems->id }}">
                                    <img src="{{ asset('storage/productMediaLibrary/' . $basket->productsItems->productImage[0]->image_url) }}" class="img-fluid" alt="product">
                                </a>
                            @else
                                <a href="{{ route('frontend.buyer.buyerProductDetails') }}?id={{ $basket->productsItems->id ?? '' }}">
                                    <img src="{{ asset('img/frontend/parod-1.png') }}" class="img-fluid" alt="product">
                                </a>
                            @endif
                        
                            @if(!empty($basket->productsItems))
                                <a href="{{ route('frontend.buyer.buyerProductDetails') }}?id={{ $basket->productsItems->id }}">
                                    <h6>
                                        {{ $basket->productsItems->product_name }}
                                        <br>{{ $basket->productsItems->material_type }}
                                    </h6>
                                </a>
                            @endif
                        </div>                        
                        <div class="pr-price">
                            <p class="product-quantity">{{$basket->quantity}} m</p>
                        </div>
                        <div class="pr-price">
                            <h2 class="product-amount">£{{$basket->amount}}</h2>
                            <img src="{{ asset('img/frontend/dlt-product.svg')}}" class="img-fluid delete-product"
                                alt="delete" data-id="{{ $basket->id }}">
                        </div>
                    </div>
                    @endforeach
                    @else
                    <div class="without-product">
                        <img src="{{ asset('img/frontend/nothing-product.png')}}" class="img-fluid"
                            alt="nothing-product">
                        <h6>There is nothing here</h6>
                    </div>
                    @endif
                </div>
                @if($basketData->count()> 0)
                <div class="basket-box" id="baskettotal">
                    @else
                    <div class="basket-box" id="baskettotal" style="padding: 0px;">
                        @endif
                        @if ($basketData->count()> 0)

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
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Add to favourite function
  $(document).on('click', '.favoriteProduct', function(e) {
        e.preventDefault();
        var productId = $(this).attr('productId');
        
        // Find all matching icons related to this productId
        var icons = $('.favoriteProduct[productId="'+productId+'"]').find('i');

        $.ajax({
            url: '{{ route("frontend.user.favoriteProduct") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                product_id: productId
            },
            beforeSend: function() {
                $(".loderClass").show();
            },
            complete: function() {
                $(".loderClass").hide();
            },
            success: function(response) {
                if(response.success) {
                    if(response.action === 'add') {
                        icons.removeClass('fa-regular fa-heart')
                            .addClass('fa-solid fa-heart')
                            .css('color', '#ff8787');
                    } else if(response.action === 'remove') {
                        icons.removeClass('fa-solid fa-heart')
                            .addClass('fa-regular fa-heart')
                            .css('color', '');
                    }
                } else {
                    alert('Failed to update favorite status.');
                }
            },
            error: function() {
                alert('An error occurred while updating favorite status.');
            }
        });
    });



    $(document).on('click', '.delete-product', function () {
    const productId = $(this).data('id');
    const productRow = $(this).closest('.addproduct-list');

        $.ajax({
            url: "{{ route('frontend.basket.destroy') }}",
            type: 'DELETE',
            data: {
                data:productId,
                _token: '{{ csrf_token() }}'
            },
            beforeSend: function () {
                $(".loderClass").show();
                isRequestInProgress = true;
            },
            complete: function () {
                $(".loderClass").hide();
                isRequestInProgress = false;
            },
            success: function (response) {
                if (response.success) {
                    productRow.remove();
                    calculateTotals();
                    if ($('.addproduct-list').length === 0) {
                        $('.lr-paymentbox .pd-list').html(`
                            <div class="without-product">
                                <img src="{{ asset('img/frontend/nothing-product.png')}}" class="img-fluid" alt="nothing-product">
                                <h6>There is nothing here</h6>
                            </div>
                        `);
                        $('.basket-box').empty();
                    }
                    if (response.basketCount > 0) {
                        $(".basketCount").text(response.basketCount).show();
                    } else {
                        $(".basketCount").hide();
                    }
                    toastr.success(response.message);
                }
            },
            error: function (xhr) {
                toastr.error('Failed to remove the product. Please try again.');
            }
        });
});
  function calculateTotals() {
      let totalQuantity = 0;
      let totalAmount = 0;

      $('.addproduct-list').each(function () {
          const quantity = parseFloat($(this).find('.product-quantity').text().replace(' m', '')) || 0;
          const amount = parseFloat($(this).find('.product-amount').text().replace('£', '')) || 0;

          totalQuantity += quantity;
          totalAmount += amount;
      });

      $('#total-quantity').text(`${totalQuantity} m`);
      $('#subtotal-amount').text(`£${totalAmount.toFixed(2)}`);
      $('#total-amount').text(`£${totalAmount.toFixed(2)}`);
  }

    $(document).ready(function () {
      function calculateTotals() {
        let totalQuantity = 0;
        let totalAmount = 0;

        // Loop through each product and sum the quantities and amounts
        $('.addproduct-list').each(function () {
            let quantity = parseFloat($(this).find('.product-quantity').text()) || 0;
            let amount = parseFloat($(this).find('.product-amount').text().replace('£', '')) || 0;

            totalQuantity += quantity;
            totalAmount += amount;
        });

        // Update the totals in the basket box
        $('#total-quantity').text(`${totalQuantity} m`);
        $('#subtotal-amount').text(`£${totalAmount.toFixed(2)}`);
        $('#total-amount').text(`£${totalAmount.toFixed(2)}`);
      }

      // Initial calculation on page load
      calculateTotals();

      // Optionally, recalculate if products are dynamically added or updated
      $(document).on('click', '.remove-product, .update-quantity', function () {
          calculateTotals();
      });
  });

</script>