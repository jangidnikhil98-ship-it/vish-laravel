@extends('frontend.layouts.app')
@section('content')
<section class="dashboard dashboardpage">
  <div class="container-fluid px-3 px-xl-4">
    <div class="product-searchpage">
      @include('frontend.includes.sidebar')
      <div class="right-products pt-4 pt-xl-5">
        <div class="purchase-orderdetails">
          <div class="back-skulist">
            <div class="backlist-icon">
              @if (!empty($_SERVER['HTTP_REFERER']))
              <img src="{{ asset('img/frontend/arrow-left.svg')}}" class="img-fluid" alt="arrow"
                onclick="redirectToUrl('{{ route('frontend.supplier.orderManagement') }}')">
              @else
              <a href="{{route('frontend.supplier.orderManagement')}}"><img
                  src="{{ asset('img/frontend/arrow-left.svg')}}" class="img-fluid" alt="arrow"></a>
              @endif
            </div>
            <input type="hidden" id="current_order_id" value="{{$orderListData->id}}">
            <div class="backlist-content">
              <h6>Back to your orders</h6>
              <h2>Shipping cost confirmation</h2>
            </div>
          </div>
          <div class="po-number">
            <div class="price-number">
              <h6> <span>PO</span> {{$orderListData->order_id}}</h6>
            </div>
            <div class="price-number">
              <h6> <span>Order date: </span> {{ \Carbon\Carbon::parse($orderListData->created_at)->format('Y-m-d') }}
              </h6>
            </div>
            <div class="price-number shp-cost">
              <div>
                <h6> <span>Total Price: </span> </h6>
              </div>
              <div>
                <h6> £{{$orderListData->trade_price}}</h6>
                <small id="totalShippingCost">+£{{ number_format($totalShippingCost, 2) }} shipping cost</small>
              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <div class="gallery-box addnew-address flex-column">

              <div class="orderplace-list">
                <div class="orderplace-heading">

                  <div class="orderplace-list">
                    <div class="orderplace-heading">
                      <h2>Shipping to</h2>
                    </div>

                    <div class="shippingCost shiping-orderitems">
                      @foreach($orderItemData as $addressId => $items)
                      <div class="usershiping-details" style="border-bottom: none;">
                        @php
                        $firstItem = $items->first(); // Get the first item in the collection
                        $address = $firstItem->address;
                        @endphp
                        <p><strong>Name:</strong> {{ $address->contact_person ?? '' }}</p>
                        <p><strong>Street:</strong> {{ $address->address_line_1 ?? ''}} {{ $address->address_line_2 ??
                          ''}}</p>
                        <p><strong>City: </strong>{{ $address->city ?? ''}}</p>
                        <p><strong>Phone number: </strong>{{ $address->country_code ?? ''}} {{ $address->phone_number ??
                          ''}}</p>
                        <p><strong>Zip code: </strong>{{ $address->postal_code ?? ''}}</p>
                        <p><strong>Country: </strong>{{ $address->country ?? ''}}</p>
                      </div>

                      <div class="orderplace-heading">
                        <h2>Shipping Details</h2>
                      </div>
                      <div class="write-trackingdetails weiting-shingcosat" data-address-id="{{ $addressId }}">

                        <div class="hand-spundata">
                          <div class="trap-vehicle">
                            <img src="{{ asset('img/frontend/truck-delivery.svg')}}" class="img-fluid" alt="delivery">
                            <h6>Courier Name</h6>
                            <input type="text" class="form-control trackingDetails"
                              id="trackingDetails_{{ $addressId }}" placeholder="Write courier details in here."
                              value="{{$firstItem->tracking_detail ?? ''}}" {{ $firstItem->tracking_detail ? 'readonly'
                            : '' }}>
                          </div>

                          <div class="trap-vehicle">
                            {{-- <img src="{{ asset('img/frontend/truck-delivery.svg')}}" class="img-fluid"
                              alt="delivery"> --}}
                            <h6>Tracking Number</h6>
                            <input type="text" class="form-control trackingNumber" id="trackingNumber_{{ $addressId }}"
                              placeholder="Write tracking number in here." value="{{$firstItem->tracking_number ?? ''}}"
                              {{ $firstItem->tracking_detail ? 'readonly' : '' }}>
                          </div>

                        </div>

                        <div class="productpick-date">
                          <div class="d-picker">
                            <h6>Est. Delivery Date</h6>
                            <input type="text" class="form-control date-picker deliveryDate"
                              id="deliveryDate_{{ $addressId }}" placeholder="Select date"
                              value="{{$firstItem->shipping_date ?? ''}}" {{ $firstItem->shipping_date ? 'disabled' : ''
                            }}>
                          </div>
                          <div class="d-picker">
                            <h6>Shipping Cost</h6>
                            <input type="number" class="form-control shippingCost" id="shippingCost_{{ $addressId }}"
                              placeholder="£0.00"
                              value="{{ $firstItem->shipping_cost ? $firstItem->shipping_cost * count($items) : '' }}"
                              {{ $firstItem->shipping_cost ? 'readonly' : '' }}>
                          </div>
                        </div>
                      </div>

                      <div class="orderplace-heading py-2">
                        <h2>Products</h2>
                      </div>
                      @php
                      $totalItems = count($items);
                      $declinedItems = 0;

                      foreach ($items as $item) {
                      if ($item->supplier_status === 'Declined') {
                      $declinedItems++;
                      }
                      }

                      $allDeclined = ($declinedItems === $totalItems);
                      @endphp

                      @foreach($items as $item)
                      <div class="confirm-orderlist {{ $item->supplier_status === 'Declined' ? 'declineCase' : '' }}">
                        <div class="brand-name">
                          @if($item->products->productImage && count($item->products->productImage) > 0)
                          <img
                            src="{{ asset('storage/productMediaLibrary/'.$item->products->productImage[0]->image_url)}}"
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
                            <p>£{{ number_format($item->trade_price / $item->quantity, 2) }}/m</p>
                          </div>
                          <div class="pr-cotton">
                            <h6>£{{ number_format($item->trade_price, 2) }}</h6>
                          </div>
                        </div>
                        <input type="hidden" class="itemId" value="{{ $item->id }}">
                      </div>
                      @endforeach

                      @if($firstItem->tracking_detail && $firstItem->shipping_date && $firstItem->shipping_cost)
                      <div class="nextstep stbn">
                        <a href="javascript:void(0);" class="saveDetailsbutton disabled"
                          data-address-id="{{ $addressId }}">Submit</a>
                      </div>
                      @else
                      <div class="nextstep stbn">
                        <a href="javascript:void(0);" class="saveDetails {{ $allDeclined ? 'disabled' : '' }}"
                          data-address-id="{{ $addressId }}">Submit</a>
                      </div>
                      @endif
                      @endforeach
                    </div>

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

<!-- Flatpickr CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<!-- Flatpickr JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
  document.addEventListener("DOMContentLoaded", function () {
      // Initialize Flatpickr
      flatpickr(".date-picker", {
          dateFormat: "y-m-d",
          minDate: "today",
      });
  });
</script>


<script>
  $(document).ready(function () {
    $('.saveDetails').on('click', function (e) {
        e.preventDefault();

        // Get the address ID for this set
        const addressId = $(this).data('address-id');
        const container = $(`.write-trackingdetails[data-address-id="${addressId}"]`);
        const trackingDetails = container.find('.trackingDetails').val();
        const trackingNumber = container.find('.trackingNumber').val();
        const deliveryDate = container.find('.deliveryDate').val();
        const shippingCost = container.find('.shippingCost').val();
        const currentOrderId = $('#current_order_id').val();

        let itemIds = [];
          container.closest('.shippingCost').find('.itemId').each(function () {
            itemIds.push($(this).val());
        });

        // Field-specific validation

        if (!trackingDetails && !deliveryDate && !shippingCost && !trackingNumber) {
            toastr.error("Please fill all the fields.");
            return;
        }

        if (!trackingDetails) {
            toastr.error("Please fill the courier details");
            return;
        }

        if (!trackingNumber) {
          toastr.error("Please fill the tracking number");
          return;
        }

        if (!deliveryDate) {
            toastr.error("Please fill the delivery date.");
            return;
        }

        if (!shippingCost) {
            toastr.error("Please fill the shipping cost");
            return;
        }


        // Send AJAX request
        $.ajax({
            url: '{{ route("frontend.supplier.saveShippingDetails") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                address_id: addressId,
                tracking_details: trackingDetails,
                tracking_number: trackingNumber,
                delivery_date: deliveryDate,
                shipping_cost: shippingCost,
                current_order_id: currentOrderId,
                item_ids: itemIds,
                order_id :{{$orderListData->id}}
            },
            beforeSend: function() {
                        $(".loderClass").show();
                    },
                    complete: function() {
                        $(".loderClass").hide();
                    },
            success: function (response) {
                toastr.success(`Shipping Details saved successfully!`);
                const submitButton = $(`.saveDetails[data-address-id="${addressId}"]`);
                submitButton.addClass('disabled');
                submitButton.addClass('saveDetailsbutton');
                submitButton.css({
                    'pointer-events': 'none',
                    'opacity': '0.6',
                    'cursor': 'not-allowed'
                });
                container.find('.trackingDetails').prop('readonly', true);
                container.find('.trackingNumber').prop('readonly', true);
                container.find('.deliveryDate').prop('disabled', true);
                container.find('.shippingCost').prop('readonly', true);
                $('#totalShippingCost').text(`+${response.total_shipping_cost} shipping cost`);
            },
            error: function (xhr) {
                toastr.error(`Error saving details for address ID: ${addressId}: ${xhr.responseJSON.message}`);
            }
        });
    });
});
</script>
@endsection