@extends('frontend.layouts.app')
@section('content')
<section class="dashboard dashboardpage">
  <div class="container-fluid px-3 px-xl-4">
    <div class="product-searchpage">
      @include('frontend.includes.sidebar')
      <div class="right-products pt-4 pt-xl-5">
        <div class="purchase-orderdetails">
          <div class="back-skulist">
            <div class="backlist-icon" onclick="redirectToUrl('{{ route('frontend.supplier.orderManagement') }}')">
              <img src="{{ asset('img/frontend/arrow-left.svg')}}" class="img-fluid" alt="arrow">
            </div>
            <div class="backlist-content">
              <h6>Back to your orders</h6>
              <h2>Purchase Order Details</h2>
            </div>
          </div>

          <input type="hidden" id="current_order_id" value="{{$orderListData->id}}">
          <div class="po-number">
            <div class="price-number">
              <h6> <span>PO</span> {{$orderListData->order_id}}</h6>
            </div>
            <div class="price-number">
              <h6> <span>Order date: </span> {{date('d/m/Y', strtotime($orderListData->created_at))}} </h6>
            </div>
            <div class="price-number shp-cost">
              <div>
                <h6> <span>Total Price: </span> </h6>
              </div>
              <div>
                <h6> £ {{$individualTradePriceSupplier}}</h6>
              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <div class="gallery-box addnew-address flex-column">

              <div class="orderplace-list">
                <div class="orderplace-heading">

                  <div class="usershiping-details pe-0 pb-0" style="border-bottom: none;">
                    <h2>Orders placed</h2>
                  </div>
                </div>

                @php
                // Initialize an array to hold all order item IDs for "Confirm all" functionality
                $allOrderItemIds = [];
                $confirmedOrderItemIds = [];
                $declinedOrderItemIds = [];
                @endphp

                <div class="confirmOrder">
                  @if ($orderItemData->count() > 0)

                  @foreach ($orderItemData as $addressId => $orderItems)

                 @php
                $allOrderItemIds = [];
                $confirmedOrderItemIds = [];
                $declinedOrderItemIds = [];
                // Collect order item IDs for this group
                $groupOrderItemIds = $orderItems->pluck('id')->toArray();

                // Merge group IDs into the main array
                $allOrderItemIds = array_merge((array) $allOrderItemIds, (array) $groupOrderItemIds);

                // Collect confirmed order item IDs
                $confirmedItems = $orderItems->filter(function($orderItem) {
                return $orderItem->supplier_status === 'Confirmed'; // Filter confirmed items
                });

                // Collect declined order item IDs
                $declinedItems = $orderItems->filter(function($orderItem) {
                return $orderItem->supplier_status === 'Declined'; // Filter declined items
                });

                // Merge confirmed item IDs into the confirmed array
                $confirmedOrderItemIds = array_merge((array) $confirmedOrderItemIds, (array) $confirmedItems->pluck('id')->toArray());
                $declinedOrderItemIds = array_merge((array) $declinedOrderItemIds, (array) $declinedItems->pluck('id')->toArray());
                @endphp

                  @foreach ($orderItems as $orderData)
                  <div class="add-orderdataadd buyer-orderma">
                    <div class="confirm-orderlist chrloc-brand gtyu-previous">
                      <div class="brand-name">

                        @if($orderData->products->productImage && count($orderData->products->productImage) > 0)

                        <img
                          src="{{ asset('storage/productMediaLibrary/'.$orderData->products->productImage[0]->image_url)}}"
                          width="100" height="100">
                        @else
                        <img src="{{ asset('img/frontend/parod-1.png') }}" class="img-fluid" alt="product22">
                        @endif

                        <h6>{{ $orderData->products->product_name }}</h6>
                      </div>
                      <div class="cn-product">
                        <div class="pr-cotton">
                          <p>SKU#: {{ $orderData->products->sku }}</p>
                        </div>
                        <div class="pr-cotton">
                          <p>{{ $orderData->products->fabric_type }}</p>
                        </div>
                        <div class="pr-cotton">
                          <p>{{ $orderData->quantity }} m</p>
                        </div>
                        <div class="pr-cotton">
                          <p>£{{ $orderData->trade_price/$orderData->quantity }}/m</p>
                        </div>
                        <div class="pr-cotton">
                          <h6>£{{ $orderData->trade_price }}</h6>
                        </div>
                        @if($orderData->supplier_status === 'Unconfirmed')
                        <div class="pr-cotton">
                          <a href="javascript:void(0)" class="conft-btn confirm-single-order-item"
                            data-order-item-id={{$orderData->id}}
                            data-order-item-hash-id={{$orderListData->order_id}}>Confirm</a>
                          @if($orderData->products->productImage && count($orderData->products->productImage) > 0)
                          <!-- Add the image URL as data attribute -->
                          <a id="order-status-{{$orderData->id}}" href="#exampleModalToggle" class="decline"
                            data-bs-toggle="modal" data-order-item-id="{{ $orderData->id }}"
                            data-product-name="{{ $orderData->products->product_name }}"
                            data-sku="{{ $orderData->products->sku }}" data-quantity="{{ $orderData->quantity }}"
                            data-unit-price="{{ $orderData->price/$orderData->quantity }}"
                            data-total-price="{{ $orderData->price }}"
                            data-product-image="{{ asset('storage/productMediaLibrary/'.$orderData->products->productImage[0]->image_url) }}">Decline</a>
                          @else
                          <!-- Set a default image URL as data attribute when no image is available -->
                          <a id="order-status-{{$orderData->id}}" href="#exampleModalToggle" class="decline"
                            data-bs-toggle="modal" data-product-name="{{ $orderData->products->product_name }}"
                            data-order-item-id="{{ $orderData->id }}" data-sku="{{ $orderData->products->sku }}"
                            data-quantity="{{ $orderData->quantity }}"
                            data-unit-price="{{ $orderData->price/$orderData->quantity }}"
                            data-total-price="{{ $orderData->price }}"
                            data-product-image="{{ asset('img/frontend/parod-1.png') }}">Decline</a>
                          @endif
                        </div>
                        @elseif($orderData->supplier_status === 'Confirmed')
                        <div class="pr-cotton">
                          <a href="javascript:void(0)">Confirmed</a>
                        </div>
                        @elseif($orderData->supplier_status === 'Declined')
                        <div class="pr-cotton">
                          <a href="javascript:void(0)" class="declined-btn">Declined</a>
                        </div>
                        @endif
                      </div>
                    </div>
                  </div>
                  @endforeach

                  {{-- Display address for this group --}}
                  @php
                  $address = $orderItems->first()->address ?? null;
                  @endphp

                  @if ($address)
                  <div class="orderplace-heading">
                    <div class="usershiping-details pe-0 pb-0" style="border-bottom: none;">
                      <div class="p-3">
                        <p><strong>Name:</strong> {{ $address->contact_person }}</p>
                        <p><strong>Street:</strong> {{ $address->address_line_1 }} {{ $address->address_line_2 }}</p>
                        <p><strong>City: </strong>{{ $address->city }}</p>
                        <p><strong>Phone number: </strong>{{ $address->country_code }} {{ $address->phone_number }}</p>
                        <p><strong>Zip code: </strong>{{ $address->postal_code }}</p>
                        <p><strong>Country: </strong>United Kingdom</p>
                      </div>
                    </div>
                  </div>
                  @endif

                  @php
                  $allOrderItemIds = implode(',',$allOrderItemIds);


                  $confirmedOrderItemIds = implode(',',$confirmedOrderItemIds);
                  $declinedOrderItemIds = implode(',',$declinedOrderItemIds);

                  // Convert comma-separated strings to arrays for comparison
                  $allOrderItemIdsArray = explode(',', $allOrderItemIds);
                  $confirmedOrderItemIdsArray = explode(',', $confirmedOrderItemIds);
                  $declinedOrderItemIdsArray = explode(',', $declinedOrderItemIds);

                  // Sort arrays to ensure the order does not affect the comparison
                  sort($allOrderItemIdsArray);
                  sort($confirmedOrderItemIdsArray);
                  sort($declinedOrderItemIdsArray);

                  @endphp

                  <div class="pr-cotton mt-4 mb-4">
                    <!-- Else show the 'Confirm all' button -->
                    <a href="javascript:void(0)" class="conft-btn confirm-order-item"
                      data-order-item-id="{{$allOrderItemIds}}"
                      data-confirm-order-item-id="{{$confirmedOrderItemIds}}">Confirm all</a>
                    <a href="javascript:void(0)" class="declineAllItems" data-bs-toggle="modal"
                      class="decline decline-order-item" data-order-item-id="{{$allOrderItemIds}}"
                      data-decline-order-item-id="{{$declinedOrderItemIds}}">Decline All</a>
                  </div>
                  @endforeach

                  @endif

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

<section class="orderid-trackingpopup">
  <div class="modal fade" id="exampleModalToggle" aria-hidden="true" aria-labelledby="exampleModalToggleLabel"
    tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
      <div class="product-modal">
        <div class="modal-content">
          <div class="modal-header">
            <h2>Decline</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
              <img src="https://procure.24livehost.com/img/frontend/close-cross.svg" alt="">
            </button>
          </div>

          <form id="declineForm">
            <div class="modal-body">
              <div class="productpopup-details">
                <div class="order-deliverddate">
                  <p><span>Order ID:</span>{{$orderListData->order_id}}</p>
                </div>
                <div class="del-date">
                  <div class="prd-date">
                    <img src="{{ asset('img/frontend/calendar-event.svg')}}" class="img-fluid" alt="clander">
                    <p><span>Order date: </span> {{date('d/m/Y', strtotime($orderListData->created_at))}}</p>
                  </div>

                  {{-- <div class="prd-date">
                    <img src="{{ asset('img/frontend/calendar-check.svg')}}" class="img-fluid" alt="clander">
                    <p><span>Order delievered: </span> 24-8-2024</p>
                  </div> --}}
                </div>
              </div>

              <div class="quantity-section">
                <div class="totla-price">
                  <img id="product_image" src="" class="img-fluid" alt="product">
                  <div class="sku-pr">
                    <h6 id="product_name"></h6>
                    <p id="product_sku"></p>
                  </div>
                </div>

                <div class="decline-reason">
                  <div class="decline-price">
                    <p>Unit price</p>
                    <h6 id="unit_price"></h6>
                  </div>

                  <div class="decline-price">
                    <p>Requested quantity</p>
                    <h6 id="requested_qty"></h6>
                  </div>

                  <div class="decline-price">
                    <p>Total price</p>
                    <h6 id="total_price"></h6>
                  </div>
                </div>
              </div>

              <div class="product-information declinetype-reason">
                <div class="produc-type">
                  <label for="exampleInputEmail1" class="form-label">Decline reason</label>
                  <div class="appearnc-arrow">
                  <select name="decline_reason" id="declineReason" class="form-select"
                    aria-label="Default select example">
                    <option value="">Select your specific reason</option>
                    @foreach(config('constant.DeclineReason') as $key => $type)
                    <option value="{{ $type }}">{{ $type }}</option>
                    @endforeach
                  </select>
                </div>
                </div>

                <div class="produc-type">
                  <label for="exampleInputPassword1" class="form-label">Description </label>
                  <textarea name="short_description" class="form-control" id="shortDescription" rows="3"
                    placeholder="Describe the reason why this product is beeing declined."></textarea>
                </div>
                <input type="hidden" id="orderId" name="order_id" value="{{ $orderListData->order_id }}">
                <input type="hidden" id="orderItemIdAll" name="order_item_id" value="">
              </div>
            </div>

            <div class="modal-footer">
              <div class="sbt-cancel">
                <a href="#">Cancel</a>
                <button type="submit" class="btn submit">Submit</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>


<section class="orderid-trackingpopup">
  <div class="modal fade" id="declinedAllModal" aria-hidden="true" aria-labelledby="declinedAllModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
      <div class="product-modal">
        <div class="modal-content">
          <div class="modal-header">
            <h2>Decline</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
              <img src="https://procure.24livehost.com/img/frontend/close-cross.svg" alt="">
            </button>
          </div>

          <form id="declineAllForm">
            <div class="modal-body">
              <div class="productpopup-details">

                <div class="order-deliverddate">
                  <p><span>Order ID:</span>{{$orderListData->order_id}}</p>
                </div>




                <div class="del-date">
                  <div class="prd-date">
                    <img src="{{ asset('img/frontend/calendar-event.svg')}}" class="img-fluid" alt="clander">
                    <p><span>Order date: </span> {{date('d/m/Y', strtotime($orderListData->created_at))}}</p>
                  </div>

                  {{-- <div class="prd-date">
                    <img src="{{ asset('img/frontend/calendar-check.svg')}}" class="img-fluid" alt="clander">
                    <p><span>Order delievered: </span> 24-8-2024</p>
                  </div> --}}
                </div>
              </div>



              <div class="pord-potyuy">
                @if ($orderItemData->count() > 0)
                @foreach ($orderItemData as $addressId => $orderItems)
                @foreach ($orderItems as $orderData)

                <div class="quantity-section">
                  <div class="totla-price">
                    @if($orderData->products->productImage && count($orderData->products->productImage) > 0)

                    <img
                      src="{{ asset('storage/productMediaLibrary/'.$orderData->products->productImage[0]->image_url)}}"
                      width="100" height="100">
                    @else
                    <img src="{{ asset('img/frontend/parod-1.png') }}" class="img-fluid" alt="product22">
                    @endif
                    <div class="sku-pr">
                      <h6>{{ $orderData->products->product_name }}</h6>
                      <p>SKU#: {{ $orderData->products->sku }}</p>
                    </div>
                  </div>

                  <div class="decline-reason">
                    <div class="decline-price">
                      <p>Unit price</p>
                      <p>{{ get_currency_symbol($orderData->products->currency) }} {{
                        $orderData->price/$orderData->quantity }}/m</p>
                    </div>

                    <div class="decline-price">
                      <p>Requested quantity</p>
                      <h6>{{ $orderData->quantity }} m</h6>
                    </div>

                    <div class="decline-price">
                      <p>Total price</p>
                      <h6>{{ get_currency_symbol($orderData->products->currency) }}{{ $orderData->price }}</h6>
                    </div>
                  </div>
                </div>
                @endforeach
                @endforeach
                @endif
              </div>

              <div class="product-information declinetype-reason">
                <div class="produc-type">
                  <label for="exampleInputEmail1" class="form-label">Decline reason</label>
                  <div class="appearnc-arrow">
                  <select name="decline_reason" id="declineReasonAll" class="form-select"
                    aria-label="Default select example">
                    <option value="">Select your specific reason</option>
                    @foreach(config('constant.DeclineReason') as $key => $type)
                    <option value="{{ $type }}">{{ $type }}</option>
                    @endforeach
                  </select>
                </div>
                </div>

                <div class="produc-type">
                  <label for="exampleInputPassword1" class="form-label">Product short description </label>
                  <textarea name="short_description" class="form-control" id="shortDescriptionAll" rows="3"
                    placeholder="Describe the reason why this product is beeing declined."></textarea>
                </div>
                <input type="hidden" id="orderId" name="order_id" value="{{ $orderListData->order_id }}">
                <input type="hidden" id="orderItemId" name="order_item_id" value="{{$allOrderItemIds}}">
              </div>
            </div>

            <div class="modal-footer">
              <div class="sbt-cancel">
                <a href="#" data-bs-dismiss="modal">Cancel</a>
                <button type="submit" class="btn submit">Submit</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
  //Confirm all orders by Supplier
    $(document).on("click", ".confirm-order-item", function () {
        let orderItemId = $(this).data("order-item-id");
        let confirmOrderItemId = $(this).data("confirm-order-item-id");
        let currentOrderId = $('#current_order_id').val();

        // Ensure orderItemId is processed as an array
        let orderItemIdsArray = Array.isArray(orderItemId)
            ? orderItemId
            : String(orderItemId).split(',');

        // Ensure confirmOrderItemId is processed as an array or set it as an empty array if undefined
        let confirmOrderItemIdsArray = confirmOrderItemId
            ? (Array.isArray(confirmOrderItemId) ? confirmOrderItemId : String(confirmOrderItemId).split(','))
            : [];

        // Remove empty strings or falsy values from confirmOrderItemIdsArray
        confirmOrderItemIdsArray = confirmOrderItemIdsArray.filter(id => id);

        if (orderItemIdsArray.length === confirmOrderItemIdsArray.length) {
            toastr.success('All items are already confirmed!');
            return; // Exit if all items are confirmed
        }

        $.ajax({
            url: "{{ route('frontend.supplier.ConfirmOrderItem') }}", // Your backend route
            type: "POST",
            data: {
                orderItemId: orderItemIdsArray.join(','), // Send all IDs as a comma-separated string
                currentOrderId: currentOrderId,
                _token: $('meta[name="csrf-token"]').attr("content")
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
                    let updatedConfirmOrderItemIds = [...confirmOrderItemIdsArray]; // Start with existing confirmed IDs

                    $(".confirm-single-order-item").each(function () {
                        const currentItemId = $(this).data("order-item-id").toString();

                        if (orderItemIdsArray.includes(currentItemId)) {
                            $(this).closest('.pr-cotton').html('<a href="javascript:void(0)">Confirmed</a>');

                            if (!updatedConfirmOrderItemIds.includes(currentItemId)) {
                                updatedConfirmOrderItemIds.push(currentItemId);
                            }
                        }
                    });

                    // Clean up and update confirm-order-item-id attribute
                    updatedConfirmOrderItemIds = updatedConfirmOrderItemIds.filter(id => id); // Remove falsy values
                    $(".confirm-order-item").each(function () {
                        const updatedIds = updatedConfirmOrderItemIds.join(',');

                        // Update both the DOM attribute and the jQuery cached data
                        $(this).attr("data-confirm-order-item-id", updatedIds);
                        $(this).data("confirm-order-item-id", updatedIds);
                    });
                }
            },
            error: function (xhr) {
                alert('An error occurred: ' + xhr.responseText);
            }
        });
    });

    //Declined all orders by Supplier
     $(document).on("click", ".decline-order-item", function () {

        let orderItemId = $(this).data("order-item-id");
        let declineOrderItemId = $(this).data("decline-order-item-id");
        let currentOrderId = $('#current_order_id').val();


        // Ensure orderItemId is processed as an array
        let orderItemIdsArray = Array.isArray(orderItemId)
            ? orderItemId
            : String(orderItemId).split(',');

        // Ensure declineOrderItemId is processed as an array or set it as an empty array if undefined
        let declineOrderItemIdsArray = declineOrderItemId
            ? (Array.isArray(declineOrderItemId) ? declineOrderItemId : String(declineOrderItemId).split(','))
            : [];

        // Remove empty strings or falsy values from declineOrderItemIdsArray
        declineOrderItemIdsArray = declineOrderItemIdsArray.filter(id => id);

        if (orderItemIdsArray.length === declineOrderItemIdsArray.length) {
            toastr.success('All items are already declined!');
            return; // Exit if all items are confirmed
        }



        $.ajax({
            url: "{{ route('frontend.supplier.DeclineOrder') }}", // Your backend route
            type: "POST",
            data: {
                orderItemId: orderItemIdsArray.join(','), // Send all IDs as a comma-separated string
                currentOrderId: currentOrderId, // Send all IDs as a comma-separated string
                _token: $('meta[name="csrf-token"]').attr("content")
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
                    let updatedDeclineOrderItemIds = [...declineOrderItemIdsArray]; // Start with existing confirmed IDs

                    $(".confirm-single-order-item").each(function () {
                        const currentItemId = $(this).data("order-item-id").toString();

                        if (orderItemIdsArray.includes(currentItemId)) {
                            $(this).closest('.pr-cotton').html(`<div class="pr-cotton">
                              <a href="javascript:void(0)" class="declined-btn">Declined</a>
                            </div>`);

                            if (!updatedDeclineOrderItemIds.includes(currentItemId)) {
                                updatedDeclineOrderItemIds.push(currentItemId);
                            }
                        }
                    });

                    // Clean up and update confirm-order-item-id attribute
                    updatedDeclineOrderItemIds = updatedDeclineOrderItemIds.filter(id => id); // Remove falsy values
                    $(".decline-order-item").each(function () {
                        const updatedIds = updatedDeclineOrderItemIds.join(',');

                        // Update both the DOM attribute and the jQuery cached data
                        $(this).attr("data-decline-order-item-id", updatedIds);
                        $(this).data("decline-order-item-id", updatedIds);
                    });
                }
            },
            error: function (xhr) {
                alert('An error occurred: ' + xhr.responseText);
            }
        });
    });


    let confirmedItemIds = [];
    $(document).on("click", ".confirm-single-order-item", function () {
        let orderItemId = $(this).data("order-item-id");
        let confirmOrderItemId = $(this).data("confirm-order-item-id");
        let currentOrderId = $('#current_order_id').val();

        // Store the clicked element so we can update it after the request
        let $clickedButton = $(this);

        // Ensure confirmOrderItemId is treated as an array or initialize it if undefined
        let confirmOrderItemIdsArray = confirmOrderItemId ? String(confirmOrderItemId).split(',') : [];

        // If the orderItemId is not already in the confirmOrderItemIdsArray, append it
        if (!confirmOrderItemIdsArray.includes(orderItemId.toString())) {
            confirmOrderItemIdsArray.push(orderItemId.toString());
        }

        $.ajax({
            url: "{{ route('frontend.supplier.ConfirmOrderItem') }}", // Your backend route
            type: "POST",
            data: {
                orderItemId: orderItemId, // Send the single item ID
                currentOrderId: currentOrderId, // Send the single item ID
                _token: $('meta[name="csrf-token"]').attr("content")
            },
            success: function (response) {
                if (response.success) {
                    // Update the button text to "Confirmed"
                    $clickedButton.closest('.pr-cotton').html('<a href="javascript:void(0)">Confirmed</a>');

                    // Update the data-confirm-order-item-id attribute with the new list of confirmed item IDs
                    $clickedButton.attr("data-confirm-order-item-id", confirmOrderItemIdsArray.join(','));

                    // Update the global list of confirmed item IDs
                    confirmedItemIds = confirmedItemIds.concat(confirmOrderItemIdsArray);

                    // Update the "Confirm all" button's data-confirm-order-item-id
                    $(".confirm-order-item").attr("data-confirm-order-item-id", confirmedItemIds.join(','));
                }
            },
            error: function (xhr) {
                alert('An error occurred: ' + xhr.responseText);
            }
        });
    });


    $(document).on("click", ".declineAllItems", function (event) {
        event.preventDefault(); // Prevent default behavior of the link

        let orderItemIds = $(this).attr("data-order-item-id"); // Use attr() to get the latest value
        $("#orderItemId").val(orderItemIds);

        let orderItemId = $(this).attr("data-order-item-id"); // Use attr() to fetch updated value
        let declineOrderItemId = $(this).attr("data-decline-order-item-id"); // Use attr() for updated value
        let currentOrderId = $('#current_order_id').val();

        // Ensure orderItemId is processed as an array
        let orderItemIdsArray = Array.isArray(orderItemId)
            ? orderItemId
            : String(orderItemId).split(",");

        // Ensure declineOrderItemId is processed as an array or set it as an empty array if undefined
        let declineOrderItemIdsArray = declineOrderItemId
            ? Array.isArray(declineOrderItemId)
                ? declineOrderItemId
                : String(declineOrderItemId).split(",")
            : [];

        // Remove empty strings or falsy values from declineOrderItemIdsArray
        declineOrderItemIdsArray = declineOrderItemIdsArray.filter((id) => id);

        if (orderItemIdsArray.length === declineOrderItemIdsArray.length) {
            toastr.success("All items are already confirmed!");
            return; // Exit if all items are confirmed
        }

        // Programmatically open the modal after your logic
        $("#declinedAllModal").modal("show");
    });


    $(document).on("click", ".decline", function () {

        // Get the data attributes from the clicked "Decline" button
        let productName = $(this).data("product-name");
        let orderItemIds = $(this).data("order-item-id");
        let productSKU = $(this).data("sku");
        let productQuantity = $(this).data("quantity");
        let productUnitPrice = $(this).data("unit-price");
        let productTotalPrice = $(this).data("total-price");
        let productImage = $(this).data("product-image");

        $("#product_name").text(productName);  // Product name
        $("#product_sku").text(`SKU: ${productSKU}`);  // SKU
        $("#unit_price").text(`£${productUnitPrice} /m`);  // Unit price per meter
        $("#requested_qty").text(`${productQuantity} m`);  // Quantity
        $("#total_price").text(`£${productTotalPrice}`);  // Total price
        $("#product_image").attr("src", productImage);
        $("#orderItemId").val(orderItemIds);
    });


    $(document).ready(function () {
      // Initialize validation
      $("#declineForm").validate({
        rules: {
          decline_reason: {
            required: true,
          },
          short_description: {
            required: true,
            minlength: 5,
          },
        },
        messages: {
          decline_reason: {
            required: "Please select a decline reason.",
          },
          short_description: {
            required: "Please provide a description.",
            minlength: "Description must be at least 5 characters long.",
          },
        },
        errorPlacement: function (error, element) {
          error.insertAfter(element); // Default placement
        },
        submitHandler: function (form) {
          // AJAX submission logic
          let formData = {
            order_id: $("#orderId").val(),
            current_order_id : $("#current_order_id").val(),
            order_item_id: $("#orderItemId").val(),
            decline_reason: $("#declineReason").val(),
            short_description: $("#shortDescription").val(),
            _token: "{{ csrf_token() }}", // CSRF token for security
          };

          $.ajax({
            url: "{{ route('frontend.supplier.DeclineOrderItem') }}", // Define this route in your Laravel app
            type: "POST",
            data: formData,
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
                        toastr.success(response.message);
                        $("#exampleModalToggle").modal("hide");

                        const orderItemId = formData.order_item_id;

                        // Hide the "Decline" button for the item
                        $(`.confirm-single-order-item[data-order-item-id="${orderItemId}"]`).hide();

                        // Update the status to "Declined"
                        $(`#order-status-${orderItemId}`).html(`
                            <div class="pr-cotton">
                                <a href="javascript:void(0)" class="declined-btn">Declined</a>
                            </div>
                        `);

                        // Update the data-decline-order-item-id attribute of the "Decline All" button
                        let declineAllButton = $(".declineAllItems");
                        let currentDeclinedIds = declineAllButton.attr("data-decline-order-item-id") || "";

                        // Add the current order_item_id to the attribute value
                        let updatedDeclinedIds = currentDeclinedIds
                            ? `${currentDeclinedIds},${orderItemId}`
                            : orderItemId;

                        // Remove duplicates and clean up any accidental spaces
                        updatedDeclinedIds = Array.from(new Set(updatedDeclinedIds.split(","))).join(",");

                        // Update the attribute with the new value
                        declineAllButton.attr("data-decline-order-item-id", updatedDeclinedIds);
                    } else {
                        toastr.error(response.message);
                    }
                },
            error: function (xhr) {
              console.error(xhr.responseText);
              toastr.error("An error occurred while processing your request.");
            },
          });

        },
      });
    });

    $(document).ready(function () {
      // Initialize validation
      $("#declineAllForm").validate({
        rules: {
          decline_reason: {
            required: true,
          },
          short_description: {
            required: true,
            minlength: 5,
          },
        },
        messages: {
          decline_reason: {
            required: "Please select a decline reason.",
          },
          short_description: {
            required: "Please provide a description.",
            minlength: "Description must be at least 5 characters long.",
          },
        },
        errorPlacement: function (error, element) {
          error.insertAfter(element); // Default placement
        },
        submitHandler: function (form) {
          // AJAX submission logic
          let formData = {
            order_id: $("#orderId").val(),
            current_order_id : $("#current_order_id").val(),
            order_item_id: $("#orderItemId").val(),
            decline_reason: $("#declineReasonAll").val(),
            short_description: $("#shortDescriptionAll").val(),
            _token: "{{ csrf_token() }}", // CSRF token for security
          };

          $.ajax({
            url: "{{ route('frontend.supplier.DeclineOrder') }}", // Define this route in your Laravel app
            type: "POST",
            data: formData,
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

                toastr.success(response.message);
                $("#declinedAllModal").modal("hide");
                        $('.declineAllItems').attr("data-decline-order-item-id", formData.order_item_id);
                        const orderItemIds = formData.order_item_id.split(",");

                        orderItemIds.forEach(function(orderItemId) {
                            // Hide the "Decline" button for each order item
                            $(`.confirm-single-order-item[data-order-item-id="${orderItemId}"]`).hide();

                            // Update the status to "Declined"
                            $(`#order-status-${orderItemId}`).html(`
                                <div class="pr-cotton">
                                    <a href="javascript:void(0)" class="declined-btn">Declined</a>
                                </div>
                            `);
                        });
              } else {
                toastr.error(response.message);
              }
            },
            error: function (xhr) {
              console.error(xhr.responseText);
              toastr.error("An error occurred while processing your request.");
            },
          });

        },
      });
    });


</script>


@endsection