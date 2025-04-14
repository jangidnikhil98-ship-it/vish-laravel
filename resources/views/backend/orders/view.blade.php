@extends('backend.layouts.app')

@section('content')
        <div class="container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-xl-4 col-sm-7 box-col-3">
                      <h3>Order Details</h3>
                    </div>
                    <div class="col-5 d-none d-xl-block">
                    </div>
                    <div class="col-xl-3 col-sm-5 box-col-4">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">
                                    <svg class="stroke-icon">
                                        <use href="{{ asset('backend/svg/icon-sprite.svg#stroke-home')}}"></use>
                                    </svg></a>
                            </li>
                            <li class="breadcrumb-item"><a href="{{route('admin.orders.index')}}">Orders</a></li>
                            <li class="breadcrumb-item active">View</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!-- Container-fluid starts-->
        <div class="container-fluid">
            <div class="row">
              <div class="col-sm-12">
                <div class="card">
                  <div class="card-body">
                    <div class="table-responsive custom-scrollbar">
                        <table class="table">
                          <tbody>
                              <tr class="border-bottom-secondary">
                                <td><strong>Order Id</strong></td>
                                <td>{{$order->order_id}}</td>
                              </tr>
                              <tr class="border-bottom-secondary">
                                <td><strong>Buyer Name</strong></td>
                                <td>{{$order->user->first_name }} {{$order->user->last_name }}</td>
                              </tr>

                              
                             <tr class="border-bottom-secondary">
                              <td><strong>Products</strong></td>
                              <td>
                                <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                      <th>Product Name</th>
                                      <th>Quantity</th>
                                      <th>Price</th>
                                      <th>Supplier Name</th>
                                      <th>Supplier Status</th>
                                      <th>Delivery Status</th>
                                      <th>Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    @foreach($order->orderItemsAdmin as $item)
                                    <tr>
                                      <td>{{ $item->products->product_name ?? 'N/A' }}</td>
                                      <td>{{ $item->quantity }}</td>
                                      <td>£{{ number_format($item->price, 2) }}</td>
                                      <td>{{$item->supplier->first_name }} {{$item->supplier->last_name }}</td>
                                      <td>{{$item->supplier_status }} </td>
                                      <td>{{ucfirst($item->delivery_status) }} </td>
                                      <td><a class="btn btn-pill btn-info btn-sm viewOrderItem" data-product-name="{{ $item->products->product_name ?? 'N/A' }}"
                                        data-quantity="{{ $item->quantity }}" data-price="£{{ number_format($item->price, 2) }}"
                                        data-supplier="{{ $item->supplier->first_name }} {{ $item->supplier->last_name }}"
                                        data-supplier-status="{{ $item->supplier_status }}" data-delivery-status="{{ ucfirst($item->delivery_status) }}" data-shipping-date="{{ ucfirst($item->shipping_date) }}" data-tracking-detail="{{ ucfirst($item->tracking_detail) }}" data-tracking-number="{{ ucfirst($item->tracking_number) }}" data-shipping-cost="£{{ ucfirst($item->shipping_cost) }}" 
                                        data-bs-toggle="modal" data-bs-target="#orderItemModal">
                                        View
                                      </a> </td>
                                    </tr>
                                    @endforeach
                                  </tbody>
                                </table>
                              </td>
                            </tr>

                              {{-- <tr class="border-bottom-secondary">
                                <td><strong>Image</strong></td>
                                <td>
                                    @forelse ($order->productImage as $image)
                                    <div class='viewImg'>

                                        <img src="{{ $image->url }}" alt="{{$order->product_name}}" style="width: 120; height: auto;">
                                    </div>
                                  @empty
                                    <p>No images available for this product.</p>
                                  @endforelse
                                </td>
                              </tr> --}}
                              <tr class="border-bottom-secondary">
                                <td><strong>Total Shipping Cost</strong></td>
                                <td>£{{get_order_shipping($order->id)}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Status</strong></td>
                                <td>
                                  @if($order->order_status == 'Unconfirmed')
                                  <span class="badge badge-unconfirmed">Unconfirmed</span>
                                  @elseif($order->order_status == 'Confirmed')
                                  <span class="badge badge-confirmed">Confirmed</span>
                                  @elseif($order->order_status == 'In Shipment')
                                  <span class="badge badge-in-shipment">In Shipment</span>
                                  @elseif($order->order_status == 'Delivered')
                                  <span class="badge badge-delivered">Delivered</span>
                                  @elseif($order->order_status == 'Rejected')
                                  <span class="badge badge-rejected">Rejected</span>
                                  @elseif($order->order_status == 'Canceled')
                                  <span class="badge badge-canceled">Canceled</span>
                                  @else
                                  <span class="badge badge-secondary">Unknown</span>
                                  @endif
                                </td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Created At</strong></td>
                                <td>{{\Carbon\Carbon::parse($order->created_at)->format('Y-m-d')}}</td>
                              </tr>
                          </tbody>
                        </table>
                      </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Order Item Details Modal -->
          <div class="modal fade" id="orderItemModal" tabindex="-1" aria-labelledby="orderItemModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="orderItemModalLabel">Order Item Details</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <table class="table table-bordered">
                    <tr>
                      <th>Product Name</th>
                      <td id="modalProductName"></td>
                    </tr>
                    <tr>
                      <th>Quantity</th>
                      <td id="modalQuantity"></td>
                    </tr>
                    <tr>
                      <th>Price</th>
                      <td id="modalPrice"></td>
                    </tr>
                    <tr>
                      <th>Shipping Cost</th>
                      <td id="modalShippingCost"></td>
                    </tr>
                    <tr>
                      <th>Shipping Date</th>
                      <td id="modalShippingDate"></td>
                    </tr>
                    <tr>
                      <th>Tracking Detail</th>
                      <td id="modalTrackingDetail"></td>
                    </tr>
                    <tr>
                      <th>Tracking Number</th>
                      <td id="modalTrackingNumber"></td>
                    </tr>
                    <tr>
                      <th>Supplier Name</th>
                      <td id="modalSupplier"></td>
                    </tr>
                    <tr>
                      <th>Supplier Status</th>
                      <td id="modalSupplierStatus"></td>
                    </tr>
                    <tr>
                      <th>Delivery Status</th>
                      <td id="modalDeliveryStatus"></td>
                    </tr>
                  </table>
                </div>
              </div>
            </div>
          </div>

<script>
  $(document).on('click', '.viewOrderItem', function () {
  $('#modalProductName').text($(this).data('product-name'));
  $('#modalQuantity').text($(this).data('quantity'));
  $('#modalPrice').text($(this).data('price'));
  $('#modalSupplier').text($(this).data('supplier'));
  $('#modalShippingCost').text($(this).data('shipping-cost'));
  $('#modalShippingDate').text($(this).data('shipping-date'));
  $('#modalTrackingDetail').text($(this).data('tracking-detail'));
  $('#modalTrackingNumber').text($(this).data('tracking-number'));
  $('#modalSupplierStatus').text($(this).data('supplier-status'));
  $('#modalDeliveryStatus').text($(this).data('delivery-status'));
  });
</script>
          
@endsection










