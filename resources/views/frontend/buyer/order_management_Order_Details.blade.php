@extends('frontend.layouts.app')
@section('content')
@php
$overAllShippingCost = get_order_shipping($orderListData->id);
$importDuty = config('constant.importDuty');
@endphp

<section class="dashboard dashboardpage">
  <div class="container-fluid px-3 px-xl-4">
    <div class="product-searchpage">
      @include('frontend.includes.sidebar')
      <div class="right-products pt-4 pt-xl-5">
        <div class="purchase-orderdetails">
          <div class="back-skulist">
            <div class="backlist-icon" onclick="history.back();">
                @if (!empty($_SERVER['HTTP_REFERER']))
                    <img src="{{ asset('img/frontend/arrow-left.svg')}}" class="img-fluid" alt="arrow">
                @else
                    <a href="{{route('frontend.buyer.orderManagement')}}"><img src="{{ asset('img/frontend/arrow-left.svg')}}" class="img-fluid" alt="arrow" ></a>
                @endif
            </div>

            <div class="backlist-content">
                <h6>Back to your orders</h6>
                <h2>Order Details #{{$orderListData->order_id}} </h2>
                <div>
                    @if ($orderListData->order_status =='Unconfirmed')
                    <button class="orderWatting">WAITING FOR APPROVAL</button>
                    @elseif ($orderListData->order_status =='Confirmed')
                    <button class="orderupdate">UPDATED</button>
                    @elseif ($orderListData->order_status =='Delivered')
                    <button class="orderDelivered">DELIVERED</button>
                    @elseif ($orderListData->order_status =='In Shipment')
                    <button class="orderWatting">IN SHIPMENT</button>

                    @elseif ($orderListData->order_status =='Rejected')
                    <button class="orderRejected">REJECTED</button>
                    @else
                    <button class="orderRejected">CANCELED</button>
                    @endif
                </div>
            </div>
          </div>
          <div class="po-number">
            <div class="price-number">
              <h6> <span>Order date: </span>  {{$orderListData->created_at->format('d/m/y')}}</h6>
            </div>
            <div class="price-number shp-cost">
              <div>
                <h6> <span>Total Price: </span> </h6>
              </div>
              <div>
                <h6> £&nbsp;{{$orderListData->price+$overAllShippingCost+$importDuty }}</h6>

              </div>

            </div>

            <div class="price-number">
              <div class="clipboard-container">
                <div class="clipboard-text" onclick="toggleButton()">
                  <img src="{{ asset('img/frontend/clipboard-text.svg')}}" class="img-fluid" alt="clipboard-text">
                </div>
                <div id="top-button" class="hidden">
                  <button>Download Summary</button>
                </div>
              </div>

              {{-- <div class="cric-icon">
                <div class="sortedby-lowtohigh" style="display: none">
                  <h6>Sort by:</h6>
                  <ul>
                    <li class="active"><a href="">REPEAT THE ORDER</a></li>
                    <li><a href="">Report a problem </a></li>
                    <li><a href="">Return/Refund request </a></li>
                    <li><a href="">Cancel order</a></li>

                  </ul>
                </div>
              </div> --}}

              <div class="menu-container">
                <button class="menu-button" onclick="toggleMenu()"><img src="{{ asset('img/frontend/stock-dot.svg')}}" class="img-fluid" alt="stock"></button>
                <div class="dropdown-menu order-detail-dropdown" id="dropdownMenu">
                  <ul>
                    <li id="repeatOrder" data-order-id={{$orderListData->id}}><img src="{{ asset('img/frontend/repeat_order.png')}}" class="img-fluid" alt="stock" >REPEAT THE ORDER</li>
                    <li><img src="{{ asset('img/frontend/report_problem.png')}}" class="img-fluid" alt="stock"><a href="{{route('frontend.page.buyerContactUs')}}">REPORT A PROBLEM</a></li>
                    {{-- <li><img src="{{ asset('img/frontend/return_order.png')}}" class="img-fluid disabled" alt="stock">RETURN/REFUND REQUEST</li> --}}
                    <li><img src="{{ asset('img/frontend/cancel_order.png')}}" class="img-fluid disabled" alt="stock"><a href="#productImageUpload" data-bs-toggle="modal" role="button"> CANCEL ORDER</a></li>


                  </ul>
                </div>
              </div>


            </div>
          </div>
        </div>

        <div class="row">
            <div class="col-xl-8 col-lg-8 col-md-12">
                <div class="gallery-box flex-column">
                    @php
                        $billings = '';
                        $totalShippingCost = 0;
                        $totalShippingQuantity = 0;
                    @endphp
                    @if ($orderItemData->count() > 0)
                        @foreach ($orderItemData as $addressId => $orderItems)
                            <div class="orderplace-list">
                                <div class="orderplace-heading">
                                    <h3>Order Summary:</h3>
                                    <h2>Shipping to</h2>
                                </div>
                                @php
                                    $address = $orderItems->first()->address ?? null;
                                    $billings = $orderListData->billingAddress ?? null;
                                    $orderCurrency = $orderItems->first()->products->currency ?? null;
                                @endphp
                                <div class="byerOrderDetails buyer-fabricr-shsut">
                                    @if ($address)
                                        <div class="usershiping-details" style="border-bottom: none;">
                                            <p><strong>Name:</strong> {{ $address->contact_person }}</p>
                                            <p><strong>Street:</strong> {{ $address->address_line_1 }} {{ $address->address_line_2 }}</p>
                                            <p><strong>City: </strong>{{ $address->city }}</p>
                                            <p><strong>Phone number: </strong>{{ $address->country_code }} {{ $address->phone_number }}</p>
                                            <p><strong>Zip code: </strong>{{ $address->postal_code }}</p>
                                            <p> <strong> Country: </strong>{{ $address->country }}</p>
                                        </div>
                                    @endif

                                    @php
                                        // Group order items by supplier
                                        $groupedBySupplier = $orderItems->groupBy('supplier_id');
                                    @endphp

                                    @foreach ($groupedBySupplier as $supplierId => $supplierItems)
                                        @php
                                            $supplier = $supplierItems->first()->supplier ?? null;
                                            $shippingCostTotal = 0;
                                            $shippingQtyTotal = 0;
                                            $deliveryDate = $supplierItems->first()->shipping_date ?? null;
                                            $trackingDetails = $supplierItems->first()->tracking_detail ?? null;
                                            $trackingNumber = $supplierItems->first()->tracking_number ?? null;
                                        @endphp

                                        @foreach ($supplierItems as $orderData)
                                            @php
                                                // Skip if supplier_status is 'Declined'
                                                if ($orderData->supplier_status === 'Declined') {
                                                    continue;
                                                }
                                            
                                                $shippingCost = is_numeric($orderData->shipping_cost) ? floatval($orderData->shipping_cost) : 0;
                                                $orderQty = is_numeric($orderData->quantity) ? ($orderData->quantity) : 0;
                                                $shippingCostTotal += $shippingCost;
                                                $shippingQtyTotal += $orderQty;
                                            @endphp
                                        @endforeach
                                            
                                        @php
                                            $totalShippingCost += $shippingCostTotal;
                                            $totalShippingQuantity += $shippingQtyTotal;
                                        @endphp

                                        <!-- Display delivery information per supplier -->
                                        <div class="confirm-orderlist summary-box expery-datatruck">
                                            <div class="trap-vehicle">
                                                <img src="{{ asset('img/frontend/delivery-icon.svg')}}" class="img-fluid" alt="delivery">
                                                <h6>Courier Name: <span>{{ $trackingDetails ?? 'N/A' }}</span></h6> <!-- Display supplier name -->
                                            </div>
                                            <div class="trap-vehicle">
                                                <h6>Shipping cost:<span>{{ get_currency_symbol($orderCurrency) }} {{ number_format($shippingCostTotal, 2) }}</span></h6>
                                            </div>
                                            <div class="trap-vehicle">
                                                <h6>Est. Delivery Date:<span>{{ $deliveryDate ? date('d/m/Y', strtotime($deliveryDate)) : 'N/A' }}</span></h6>
                                            </div>
                                            @if($shippingCostTotal !== 0 && $trackingNumber !== null && $deliveryDate !== null)
                                            <div class="trackcsvorder">
                                                <a href="javascript:void(0);" class="track-order-btn" data-bs-toggle="modal" data-bs-target="#trackingModal"
                                                    data-delivery-date="{{ $deliveryDate ? date('d/m/Y', strtotime($deliveryDate)) : 'N/A' }}"
                                                    data-tracking-details="{{ $trackingDetails ?? 'N/A' }}" data-tracking-number="{{ $trackingNumber ?? 'N/A' }}">
                                                    <span> Track order </span>
                                                    <img src="{{ asset('img/frontend/truck-delivery.svg')}}" class="img-fluid" alt="delivery">
                                                </a>
                                            </div>
                                            @endif
                                        </div>

                                        <!-- Display products for this supplier -->
                                        @foreach ($supplierItems as $orderData)
                                            <div class="confirm-orderlist details-pro cous-sippingdata">
                                                <div class="brand-name">
                                                    @if($orderData->products->productImage && count($orderData->products->productImage) > 0)
                                                        <img src="{{ asset('storage/productMediaLibrary/'.$orderData->products->productImage[0]->image_url)}}" width="100" height="100">
                                                    @else
                                                        <img src="{{ asset('img/frontend/parod-1.png') }}" class="img-fluid" alt="product22">
                                                    @endif
                                                    <h6>{{ $orderData->products->product_name }}</h6>
                                                </div>
                                                <div class="cn-product">
                                                    <div class="system-fabcd">
                                                        <div class="pr-cotton">
                                                            <p>{{ $orderData->products->fabric_type }}</p>
                                                        </div>
                                                        <div class="pr-cotton">
                                                            <p>{{ $orderData->quantity }} m</p>
                                                        </div>
                                                    </div>
                                                    <div class="natural-dye">
                                                        <div class="pr-cotton">
                                                            <p>{{ get_currency_symbol($orderData->products->currency) }} {{ $orderData->price/$orderData->quantity }}/m </p>
                                                        </div>
                                                        <div class="pr-cotton">
                                                            <h6>{{ get_currency_symbol($orderData->products->currency) }} {{ $orderData->price }}</h6>
                                                        </div>
                                                        @if ($orderData->supplier_status == 'Confirmed')
                                                            <div class="fulfilled-btn fulfilled">
                                                                <a href="javascript:void(0);">Fulfilled</a>
                                                            </div>
                                                        @elseif ($orderData->supplier_status == 'Waiting')
                                                            <div class="partialy-fulfiled pending">
                                                                <a href="javascript:void(0);">Pending</a>
                                                            </div>
                                                        @elseif ($orderData->supplier_status == 'Declined')
                                                            <div class="rejected-btndata cancelled cancelled-msg" data-msg-region="{{$orderData->decline_reason}}" data-msg-des="{{$orderData->short_description}}" >
                                                                <a href="javascript:void(0);"><img src="{{ asset('img/frontend/info-circle.svg')}}" class="img-fluid" alt="info">Rejected</a>
                                                            </div>
                                                        @elseif ($orderData->supplier_status == 'Cancelled')
                                                            <div class="rejected-btndata cancelled cancelled-msg" data-msg-region="{{$orderData->decline_reason}}" data-msg-des="{{$orderData->short_description}}" >
                                                                <a href="javascript:void(0);"><img src="{{ asset('img/frontend/info-circle.svg')}}" class="img-fluid" alt="info">Canceled</a>
                                                            </div>
                                                        @else
                                                            <div class="fulfilled-btn default-status">
                                                                <a href="javascript:void(0);">{{ $orderData->supplier_status }}</a>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
                <div class="gallery-box">
                    <div class="orderplace-list">
                        <div class="orderplace-heading">
                            <h2>Billing Information:</h2>
                        </div>
                        @if(!empty($billings))
                            <div class="usershiping-details" style="border-bottom: none;">
                                <p><strong>Company’s Tax or VAT number:</strong> {{$billings->tax_vat_id}}</p>
                                <p><strong>Name of the company:</strong>{{$billings->company_name}}</p>
                                <p><strong>Street: </strong>{{$billings->address_line_1}} {{$billings->address_line_2}}</p>
                                <p><strong>City: </strong>{{$billings->city}}</p>
                                <p><strong>Zip code: </strong>{{$billings->postal_code}}</p>
                                <p> <strong> Country: </strong>{{$billings->country}}</p>
                            </div>
                        @endif
                        <div class="payment-method">
                            <h6> <strong> Payment Method: </strong> </h6>
                        </div>
                        @if($cardDetails)
                            <div class="payment-card payment-cardedit">
                                <div class="paymentcard-image">
                                    @if ($cardDetails['brand'] === 'visa')
                                        <img src="{{ asset('img/frontend/visa.png') }}" class="img-fluid" alt="payment-card">
                                    @elseif ($cardDetails['brand'] === 'amex')
                                        <img src="{{ asset('img/frontend/payment-card.png') }}" class="img-fluid" alt="payment-card">
                                    @elseif ($cardDetails['brand'] === 'mastercard')
                                        <img src="{{ asset('img/frontend/master.png') }}" class="img-fluid" alt="payment-card">
                                    @else
                                        {{ $cardDetails['brand'] }}
                                    @endif
                                    <h6>XXXX XXXX XXXX {{$cardDetails->last4}}</h6>
                                </div>
                                <div class="card-expiredate">
                                    <h6>Expires: <span> {{$cardDetails->exp_month}}/{{ substr($cardDetails->exp_year, -2) }}</span></h6>
                                </div>
                            </div>
                        @else
                            <p>The payment method is not a card</p>
                        @endif
                    </div>
                </div>
            </div>
    <div class="col-xl-4 col-lg-4 col-md-12">
        <div class="shp-shopping">
            <div class="sh-bg">
                <div class="basket-box">
                    <div class="qun-total">
                        <div class="qunaty-total">
                            <p>Shipping Cost:  </p>
                            <p>{{ get_currency_symbol($orderCurrency) }}  {{ number_format($totalShippingCost, 2) }}</p>
                        </div>
                        <div class="qunaty-total">
                            <p>Quantity: </p>
                            <p>{{$totalShippingQuantity}} m </p>
                        </div>
                        <div class="qunaty-total">
                            <p>Subtotal:  </p>
                            <p>{{ get_currency_symbol($orderCurrency) }} {{ number_format(($orderTotalPrice + $totalShippingCost), 2)}}</p>
                        </div>
                        <div class="qunaty-total">
                            @php
                                $vat = config('constant.VAT');
                                $totalAmountBeforeTax = $orderListData->price + $totalShippingCost;
                                $totaltax = 0;
                                $totalAmountWithTax  = $totalAmountBeforeTax;
                                $importDuty  = config('constant.importDuty');
                                $overAllAmount = $totalAmountWithTax + $importDuty;
                            @endphp
                        </div>
                        <div class="qunaty-total">
                            <p>Import Duties:  </p>
                            <p>{{ get_currency_symbol($orderCurrency) }}  {{config('constant.importDuty')}}</p>
                        </div>
                        <div class="total-price">
                            <h2>Total:</h2>
                            <h2>{{ get_currency_symbol($orderCurrency) }} {{ number_format($overAllAmount, 2) }}</h2>
                        </div>
                    </div>
                    @if($orderListData->order_status =='Cancelled')
                        <div class="go-basket">
                            <a href="javascript:void(0)" style="background:#F87171;">CANCELED ORDER</a>
                        </div>
                    @elseif($orderListData->order_status =='Rejected')
                        <div class="go-basket">
                            <a href="javascript:void(0)" style="background:#F87171;">REJECTED ORDER</a>
                        </div>
                    @elseif($orderListData->order_status =='Delivered')
                        <div class="go-basket">
                            <a href="javascript:void(0)" style="background:#E0EEDF;color:#065F46">DELIVERED ORDER</a>
                        </div>
                    @else
                        @if($orderListData->transaction->payment_status === 'pending' && $orderListData->transaction->payment_for === 'initial_cost')
                            @php
                                // Check if all non-declined items have shipping details
                                $allItemsHaveShipping = true;
                                foreach ($orderItemData as $addressId => $orderItems) {
                                    foreach ($orderItems as $orderData) {
                                        // Skip items with Declined status
                                        if ($orderData->supplier_status == 'Declined') {
                                            continue;
                                        }
                                        // Check shipping details for non-declined items
                                        if (empty($orderData->shipping_cost) || empty($orderData->tracking_number) || empty($orderData->shipping_date)) {
                                            $allItemsHaveShipping = false;
                                            break 2;
                                        }
                                    }
                                }
                            @endphp
                            
                            @if($allItemsHaveShipping)
                                <div class="go-basket">
                                    <a href="#" id="purchaseOrder" data-order-id="{{$orderListData->id}}">Purchase Order</a>
                                    <a href="#productImageUpload" data-bs-toggle="modal" role="button" class="gobasket">Cancel Order</a>
                                </div>
                            @else
                                <div class="go-basket">
                                    <a href="javascript:void(0);" disabled style="opacity: 0.5; cursor: no-drop">Purchase Order</a>
                                    <a href="#productImageUpload" data-bs-toggle="modal" role="button" class="gobasket">Cancel Order</a>
                                </div>
                            @endif
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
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

{{-- pop up for delete the product --}}
<section class="removal-product">
  <div class="modal fade" id="productImageUpload" aria-hidden="true" aria-labelledby="productImageUploadLabel"
    tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <!--    <div class="modal-header">
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div> -->
        <div class="modal-body">
          <h2>Confirm Cancel</h2>
          <p> Are you sure you want to cancal this order? </p>

          <p>This action cannot be undone.</p>
          <div class="login-ss">
            <a href="#" class="log confirm-cancel" data-order-id="{{$orderListData->id}}">
              <img src="{{ asset('img/frontend/dlt-image.svg')}}" class="img-fluid" alt="delete">
              Confirm
            </a>
            <a href="#" class="sign" data-bs-dismiss="modal">Cancel</a>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>





<section class="removal-product">
    <div class="modal fade" id="trackingModal" aria-hidden="true" aria-labelledby="trackingModalLabel" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body">
                    <h2>Order Tracking Details</h2>

                    <p><strong>Courier Name:</strong> <span id="modal-tracking-details">N/A</span></p>
                    <p><strong>Tracking Number:</strong> <span id="modal-tracking-number">N/A</span></p>
                    <p><strong>Estimated Delivery Date:</strong> <span id="modal-delivery-date">N/A</span></p>

                    <div class="login-ss">
                        <a href="#" class="sign" data-bs-dismiss="modal">Close</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="removal-product cancelRegionModal">
    <div class="modal fade" id="cancelRegionModal" aria-hidden="true" aria-labelledby="trackingModalLabel" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body">
                    <h2 id="regionMsg">Order Tracking Details</h2>

                    <p id='cancelMessage'></p>

                    <div class="login-ss">
                        <a href="#" class="sign" data-bs-dismiss="modal">Close</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
  function toggleMenu() {
        document.getElementById("dropdownMenu").classList.toggle("show");
    }

    document.addEventListener("click", function(event) {
        var menu = document.getElementById("dropdownMenu");
        var button = document.querySelector(".menu-button");

        if (!menu.contains(event.target) && !button.contains(event.target)) {
            menu.classList.remove("show");
        }
    });
</script>

<script>

    $(".track-order-btn").on("click", function () {
        let trackingDetails = $(this).data("tracking-details");
        let trackingNumber = $(this).data("tracking-number");
        let deliveryDate = $(this).data("delivery-date");

        $("#modal-tracking-details").text(trackingDetails);
        $("#modal-tracking-number").text(trackingNumber);
        $("#modal-delivery-date").text(deliveryDate);
    });


    $('#repeatOrder').on('click', function () {
            let orderId = $(this).data('order-id'); // Get Order ID

            $.ajax({
                url: "{{ route('frontend.buyer.repeatOrder') }}", // Laravel route
                type: "POST",
                data: {
                    order_id: orderId,
                    _token: "{{ csrf_token() }}"
                },
                beforeSend: function () {
                $(".loderClass").show();
                },
                complete: function () {
                $(".loderClass").hide();
                },
                success: function (response) {
                    if (response.success) {
                        toastr.success('Your items in the repeated order have been added to the basket');
                        window.location.reload();
                        // You can update the UI here (e.g., show items in the cart)
                    } else {
                        toastr.error('Something went wrong');
                    }
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                }
            });
        });



    $('.confirm-cancel').on('click', function (e) {
            e.preventDefault();
            orderId = $(this).data('order-id');

            $.ajax({
                url: "{{ route('frontend.buyer.cancelOrder') }}", // Laravel route
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}", // CSRF token for security
                    order_id: orderId
                },
                success: function (response) {
                    if (response.success) {
                        toastr.success('Order Cancelled successfully');
                        window.location.href = "{{ route('frontend.buyer.orderManagement') }}"; // Redirect to desired page
                    }
                },
                error: function () {
                    alert("Something went wrong!");
                }
            });
    });


    $(document).on("click", "#purchaseOrder", function () {
    const currency = "GBP";
    const orderId = "{{ $orderListData->order_id }}";
        $.ajax({
            url: "{{ route('frontend.buyer.payShipingCost') }}",
            method: "POST",
            data: {
                currency: currency,
                orderId:orderId,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                $(".loderClass").show();
            },
            complete: function () {
                $(".loderClass").hide();
                },
            success: function (response) {
                if (response.success) {
                window.location.href = response.redirect_url;
                } else {
                    alert("Payment initiation failed: " + response.message);
                }
            },
            error: function (xhr, status, error) {
                alert("An error occurred: " + (xhr.responseText || error));
            },
        });
    });

    $('.cancelled-msg').click(function(){
        let regionCancel =$(this).attr('data-msg-region');
        let descCancel =$(this).attr('data-msg-des');

        $('#cancelRegionModal').find('#regionMsg').text(regionCancel);
        $('#cancelRegionModal').find('#cancelMessage').text(descCancel);
        $('#cancelRegionModal').modal('show');


    });
</script>
@endsection
