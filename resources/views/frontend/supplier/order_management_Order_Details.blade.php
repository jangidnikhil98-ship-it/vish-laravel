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
              <h2>Confirm details </h2>
            </div>
          </div>
          <div class="po-number">
            <div class="price-number">
              <h6>{{$orderId}} </h6>
            </div>
            <div class="price-number">
              <h6> <span>Order date: </span> {{date('d/m/Y', strtotime($orderListData->created_at))}} </h6>
            </div>

            <div class="price-number shp-cost">
              <div>
                <h6> <span>Total Price: </span> </h6>
              </div>
              <div>
                <h6> £ {{$orderListData->trade_price}}</h6>
                <small>+ £ {{$totalShippingCost}}shipping cost</small>
              </div>

            </div>
          </div>
        </div>
        <div class="gallery-box">
          <div class="orderplace-list">
            <div class="orderplace-heading">
              <h3>Order Summary:</h3>
              <h2>Shipping to</h2>
            </div>
            @foreach($orderItemData as $addressId => $items)
            <div class="usershiping-details" style="border-bottom: none;">
              @php
              $firstItem = $items->first(); // Get the first item in the collection
              $address = $firstItem->address;
              $totalShippingCost = number_format($items->sum('shipping_cost'), 2);
              @endphp
              <p><strong>Name:</strong> {{ $address->contact_person ?? '' }}</p>
              <p><strong>Street:</strong> {{ $address->address_line_1 ?? ''}} {{ $address->address_line_2 ?? ''}}</p>
              <p><strong>City: </strong>{{ $address->city ?? ''}}</p>
              <p><strong>Phone number: </strong>{{ $address->country_code ?? ''}} {{ $address->phone_number ?? ''}}</p>
              <p><strong>Zip code: </strong>{{ $address->postal_code ?? ''}}</p>
              <p><strong>Country: </strong>{{ $address->country ?? ''}}</p>
            </div>
            {{-- <div class="confirm-orderlist">
              <div class="trap-vehicle">
                <img src="{{ asset('img/frontend/image_truck_order_details.svg')}}" class="img-fluid" alt="delivery">
                <h6>Courier Name:<span>{{$firstItem->tracking_detail}}</span></h6>

              </div>
            </div> --}}
            <div class="confirm-orderlist summary-box">
              <div class="trap-vehicle">
                <img src="{{ asset('img/frontend/delivery-icon.svg')}}" class="img-fluid" alt="delivery">
                <h6>Courier Name:<span> {{$firstItem->tracking_detail}}</span></h6>
              </div>
              <div class="trap-vehicle">
                <img src="{{ asset('img/frontend/image_truck_order_details.svg')}}" class="img-fluid" alt="delivery">
                <h6>Tracking Number:<span> {{$firstItem->tracking_number}}</span></h6>
              </div>

              <div class="trap-vehicle">
                <h6>Shipping cost:<span>{{$totalShippingCost}}</span></h6>
              </div>
              <div class="trap-vehicle">
                <h6>Est. Delivery Date:<span>{{$firstItem->shipping_date}}</span></h6>
              </div>
            </div>
            @foreach($items as $item)
            <div class="confirm-orderlist track-sumry {{ $item->supplier_status === 'Declined' ? 'declineCase' : '' }}">
              <div class="brand-name">
                @if($item->products->productImage && count($item->products->productImage) > 0)
                <img src="{{ asset('storage/productMediaLibrary/'.$item->products->productImage[0]->image_url)}}"
                  width="100" height="100">
                @else
                <img src="{{ asset('img/frontend/parod-1.png') }}" class="img-fluid" alt="product22">
                @endif
                <h6>{{ $item->products->product_name }}</h6>
                @if($item->supplier_status === 'Declined')
                <button class="orderRejected">DECLINE</button>
                @endif
              </div>
              <div class="cn-product">
                <div class="pr-cotton">
                  <p>{{ $item->products->fabric_type }}</p>
                </div>
                <div class="pr-cotton">
                  <p>{{ $item->quantity }} m</p>
                </div>
                <div class="pr-cotton">
                  <p>£ {{ number_format($item->trade_price / $item->quantity, 2) }}/m</p>
                </div>
                <div class="pr-cotton">
                  <h6>£ {{ number_format($item->trade_price,2) }}</h6>
                </div>

              </div>
            </div>
            @endforeach

            @endforeach
          </div>
        </div>
        <div class="gallery-box">
          <div class="billing-information">
            <div class="orderplace-heading">
              <h2>Billing Information:</h2>
            </div>
            <div class="row g-5">
              <div class="col-md-7">
                <div class="payment-method">
                  <h6> Payment Method: </h6>
                </div>
                @if($cardDetails)
                <div class="payment-card">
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
                <div class="usershiping-details" style="border-bottom: none;">

                  <p><strong>Company’s Tax or VAT number:</strong> {{$billingInfo->billingAddress->tax_vat_id ?? ''}}
                  </p>
                  <p><strong>Name of the company:</strong> {{$billingInfo->billingAddress->company_name ?? ''}}</p>
                  <p><strong>Street: </strong>{{$billingInfo->billingAddress->address_line_1 ?? ''}}
                    {{$billingInfo->billingAddress->address_line_2 ?? ''}}</p>
                  <p><strong>City: </strong>{{$billingInfo->billingAddress->city ?? ''}}</p>
                  <p><strong>Zip code: </strong>{{$billingInfo->billingAddress->postal_code ?? ''}}</p>
                  <p> <strong> Country: </strong>{{$billingInfo->billingAddress->country ?? ''}}</p>
                </div>

              </div>
              <div class="col-md-5">
                <div class="invoice-summary">
                  <div class="billing-summary">
                    <h6>Summary</h6>
                    <a data-bs-toggle="modal" href="#invoiceModal" role="button">Add Invoice</a>
                  </div>
                  <div class="importtax-list">
                    {{-- <div class="importtax-total">
                      <p>Price per qty:</p>
                      <p>£20.00</p>
                    </div> --}}
                    <div class="importtax-total">
                      <p>Subtotal: </p>
                      <p>£ {{$orderListData->trade_price}}</p>
                    </div>
                    {{-- <div class="importtax-total">
                      <p>Tax (VAT 20%)</p>
                      <p>£509.83</p>
                    </div> --}}
                    <div class="importtax-total">
                      <p>Import Duties:</p>
                      <p>£ {{number_format(config('constant.importDuty'),2)}}</p>
                    </div>
                    <div class="importtax-total">
                      <p>Shipping Cost: </p>
                      <p>£ {{$totalShippingCost}}</p>
                    </div>
                  </div>
                  <div class="total-cost">
                    <h6>Total:</h6>

                    @php

                    $totalPrice = $orderListData->trade_price + $totalShippingCost + config('constant.importDuty');
                    @endphp
                    <h6>£ {{number_format($totalPrice,2)}}</h6>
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



      <!-- Modal for Uploading Invoice -->
      {{-- <div class="modal fade" id="invoiceModal" tabindex="-1" aria-labelledby="invoiceModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="invoiceModalLabel">Upload Invoice</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form id="invoiceForm" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                  <label for="invoiceFile" class="form-label">Select Invoice (PDF/Image)</label>
                  <input type="file" class="form-control" id="invoiceFile" name="invoice">
                </div>
                <button type="submit" class="btn btn-primary">Upload</button>
              </form>
            </div>
          </div>
        </div>
      </div> --}}
      <input type="hidden" id="original_order_id" value="{{$orderListData->id}}">

      <section class="removal-product">
        <div class="modal fade" id="invoiceModal" aria-hidden="true" aria-labelledby="invoiceModalLabel" tabindex="-1">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
              <!--    <div class="modal-header">
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div> -->
              <div class="modal-body">
                <h2>Upload Invoice</h2>
                <p class="success-invoice"></p>
                <form id="invoiceForm" enctype="multipart/form-data">
                  @csrf
                  <div class="mb-3">
                    <label for="invoiceFile" class="form-label">Select Invoice (PDF/Image)</label>
                    <input type="file" class="form-control" id="invoiceFile" name="invoice">
                  </div>
                  <div class="invoice-error">

                  </div>
                  <div class="add-supplier-invoice">
                    <button type="submit" id="uploadBtn" class="buttonUpload">Upload</button>
                    <button type="button" class="cancel-upload" data-bs-dismiss="modal">Cancel</button>
                  </div>

                </form>
              </div>
            </div>
          </div>
        </div>
      </section>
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


    //Upload supplier invoice

    $('#invoiceForm').on('submit', function (e) {
        e.preventDefault();

        $('.invoice-error').text('');
        let originalOrderId = $('#original_order_id').val();

        let fileInput = $('#invoiceFile')[0];
        let file = fileInput.files[0];

        if (!file) {
          $('.invoice-error').text('Please select a file to upload.');
            return;
        }

        let allowedExtensions = ["pdf"];
        let fileExtension = file.name.split('.').pop().toLowerCase();

        if (!allowedExtensions.includes(fileExtension)) {
          $('.invoice-error').text('Invalid file type! Only PDF files are allowed.');
          return;
        }

        if (file.size > 10 * 1024 * 1024) { // 2MB file size limit
          $('.invoice-error').text('File size should not exceed 10MB.');
          return;
        }

        let formData = new FormData(this);
        formData.append('original_order_id', originalOrderId); // Append order ID to form data
        $.ajax({
            url: "{{ route('frontend.supplier.uploadInvoice') }}", // Laravel route for handling the upload
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // CSRF Token
            },
            beforeSend: function () {
                $('#invoiceForm button[type="submit"]').prop('disabled', true).text("Uploading...");
            },
            success: function (response) {
                $('#invoiceForm button[type="submit"]').prop('disabled', false).text("Upload");

                if (response.success) {
                    $('.success-invoice').text("Invoice uploaded successfully!");

                    setTimeout(() => {
                        $('#invoiceModal').modal('hide');
                        $('#invoiceForm')[0].reset(); // Reset form after upload
                        $('.success-invoice').text(""); // Clear success message
                    }, 2000); // 2 seconds delay
                } else {
                    alert("Failed to upload invoice.");
                }
            },
            error: function (error) {
                $('#invoiceForm button[type="submit"]').prop('disabled', false).text("Upload");
                alert("Error uploading invoice!");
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
        $("#unit_price").text(`£ ${productUnitPrice} /m`);  // Unit price per meter
        $("#requested_qty").text(`${productQuantity} m`);  // Quantity
        $("#total_price").text(`£ ${productTotalPrice}`);  // Total price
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
            order_item_id: $("#orderItemId").val(),
            decline_reason: $("#declineReason").val(),
            short_description: $("#shortDescription").val(),
            _token: "{{ csrf_token() }}", // CSRF token for security
          };

          $.ajax({
            url: "{{ route('frontend.supplier.DeclineOrderItem') }}", // Define this route in your Laravel app
            type: "POST",
            data: formData,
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
            order_item_id: $("#orderItemId").val(),
            decline_reason: $("#declineReasonAll").val(),
            short_description: $("#shortDescriptionAll").val(),
            _token: "{{ csrf_token() }}", // CSRF token for security
          };

          $.ajax({
            url: "{{ route('frontend.supplier.DeclineOrder') }}", // Define this route in your Laravel app
            type: "POST",
            data: formData,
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