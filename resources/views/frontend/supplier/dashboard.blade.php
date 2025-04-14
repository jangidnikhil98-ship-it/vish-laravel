@extends('frontend.layouts.app')
@section('content')
<section class="dashboard dashboardpage">
  <div class="container-fluid px-3 px-xl-4">
    <div class="product-searchpage">
      @include('frontend.includes.sidebar')
      <div class="right-products pt-4 pt-xl-5">

        {{-- <div class="supplier-statics">
          <div class="supplier-lp">
            <div class="supplier-box">
              <h2>YOUR PROFIT</h2>
              <div class="cost-icon-supp">
                <img src="{{ asset('img/frontend/cost-sve.svg')}}" alt="cost" class="img-fluid">
                <span>Cost savings</span>
              </div>
              <h1><span>£</span>568</h1>
            </div>
          </div>
          <div class="suppliyer-esg">
            <div class="suppliyer-rating">
              <h3>YOUR ESG RATING </h3>
              <img src="{{ asset('img/frontend/pie-chart.svg')}}" class="img-fluid" alt="chart">
            </div>
          </div>
          <div class="total-kg">
            <div class="saved-data">
              <h3>YOUR SUSTAINABILITY STATISTICS </h3>
              <div class="prodcut-blur">
                <img src="{{ asset('img/frontend/product-blur.png')}}" class="img-fluid" alt="prodcut">
                <button> <img src="{{ asset('img/frontend/lock.svg')}}" class="img-fluid" alt="lock">UNLOCK</button>
              </div>
            </div>
          </div>
        </div> --}}


        <div class="supplier-statics">
          <div class="rating-esg">
            <div class="wce-box wce-b">

              <div class="costss">
                <div class="cost-saving dotsrepeat">
                  <div class="cost-saving-content">
                    <h2>YOUR PROFIT</h2>
                    <div class="cost-icon">
                      <img src="{{ asset('img/frontend/cost-sve.svg')}}" alt="cost" class="img-fluid">
                      <span>Cost savings</span>
                    </div>
                    {{-- <h1><span>£</span>N/A</h1> --}}
                    <h1>N/A</h1>
                  </div>
                </div>
                <div class="esg-graph">
                  <div class="esg-graph-content">
                    <h3>YOUR ESG RATING </h3>
                    <img src="{{ asset('img/frontend/pie-chart.svg')}}" class="img-fluid" alt="chart">
                  </div>
                </div>
              </div>
            </div>
            <div class="your-suns your-sun">
              <div class="your-suns-content">
                <h3>YOUR SUSTAINABILITY STATISTICS </h3>
                <div class="prodcut-blur">
                  <img src="{{ asset('img/frontend/product-blur.png')}}" class="img-fluid" alt="prodcut">
                  <button> <img src="{{ asset('img/frontend/lock.svg')}}" class="img-fluid" alt="lock">UNLOCK</button>
                </div>
              </div>
            </div>
          </div>

        </div>





        <div class="rec-activites">
          <h2>Recent Activities</h2>
        </div>


            @if($requestToMarketPlace->count()> 0 )
                <div class="order-list">
                    @foreach ( $requestToMarketPlace as $request)
                        <div class="order-box recent-order-box" data-orderID ={{$request->id}}>
                            @if($request->status =='Pending')
                                <div class="pending-order">
                                    <span>Pending</span>
                                </div>
                            @endif
                            @if(\Carbon\Carbon::parse($request->created_at)->diffInDays(now()) <= 7)
                                <span>New order</span>
                            @endif

                            <h2>{{$request->material_type}}</h2>
                            <div class="order-price">
                                <div class="request-price">
                                    <h6>PRICE</h6>
                                    <h2>£{{$request->price_recommendation}} /<span>kg</span></h2>
                                </div>

                            <div class="request-price">
                                <h6>Requested</h6>
                                <h2>{{ $request->weight }} <span>kg</span></h2>
                            </div>
                            </div>
                        </div>

                    @endforeach
                </div>
            @else
                <div class="row justify-content-center pb-3">
                    <div class="col-md-12">
                    <div class="activites-found">
                        <div class="activites-found-data">
                        <h2>No activities found.</h2>
                        <p>It looks like there haven't been any activities recently. Start engaging with the platform to see
                            updates here.</p>
                        </div>
                    </div>
                    </div>
                </div>
            @endif

        <div class="manage-rent">
          <div class="d-flex align-items-center mb-2">
            <h3 class="mb-0">Orders list </h3>
           {{-- @if ($resentOrderData->count()> 0) --}}
            <a href="{{ route('frontend.supplier.orderManagement') }}" class="manage-btn" style="display: none">Manage
              Orders</a>
           {{-- @endif --}}

          </div>

        </div>

        {{--@if ($resentOrderData->count()> 0) --}}
        <div class="order-inspiration" style="display: none">
            <div class="orderlist-tabing">
            <div class="order-man">
                <p>Orders</p>
            </div>
            <div class="user-listtabing">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="allTab" data-bs-toggle="tab" data-bs-target="#home" type="button"
                    role="tab" aria-controls="home" aria-selected="true"><span>All</span></button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="Unconfirmed" data-bs-toggle="tab" data-bs-target="#profile" type="button"
                    role="tab" aria-controls="profile" aria-selected="false"><span>Unconfirmed</span></button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="Confirmed" data-bs-toggle="tab" data-bs-target="#contact" type="button"
                    role="tab" aria-controls="contact" aria-selected="false"><span>Confirmed</span></button>
                </li>

                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="InShipment" data-bs-toggle="tab" data-bs-target="#contact4" type="button"
                    role="tab" aria-controls="contact4" aria-selected="false"><span>In Shipment</span></button>
                </li>

                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="Delivered" data-bs-toggle="tab" data-bs-target="#contact5" type="button"
                    role="tab" aria-controls="contact5" aria-selected="false"><span>Delivered</span></button>
                </li>

                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="Rejected" data-bs-toggle="tab" data-bs-target="#contact6" type="button"
                    role="tab" aria-controls="contact6" aria-selected="false"><span>Rejected</span></button>
                </li>

                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="Canceled" data-bs-toggle="tab" data-bs-target="#contact7" type="button"
                    role="tab" aria-controls="contact7" aria-selected="false"><span>Canceled</span></button>
                </li>

                </ul>

            </div>

            </div>
            <div class="user-selectid">
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                <div class="table-responsive">
                    <table>
                    <thead>
                        <tr>
                        <th>Name</th>
                        <th>#Order ID</th>
                        <th>Material</th>
                        <th>Ordered</th>
                        <th>Cost</th>
                        <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="allTabListBody">
                        {{-- @if ($resentOrderData->count() > 0)
                        @foreach ($resentOrderData as $resentOrder)
                        <tr>
                        <td class="name">
                            <div class="branded">
                            <img src="{{ asset('img/frontend/pr-listimg.png')}}" class="img-fluid" alt="Lion Brand">
                            <h6>{{$resentOrder->products->product_name ?? 'N/A'}}</h6>
                            </div>
                        </td>
                        <td>#{{$resentOrder->products->pc_id ?? 'N/A'}}</td>
                        <td>{{$resentOrder->products->fabric_name ?? 'N/A'}}</td>
                        <td>{{$resentOrder->quantity ?? 'N/A'}}kg</td>
                        <td>£{{$resentOrder->products->trade_price ?? 'N/A'}}</td>
                        <td class="status">{{$resentOrder->delivery_status ?? 'N/A'}}</td>
                        <td class="payment"><button>{{$resentOrder->payment_status ?? 'N/A'}}</button></td>
                        </tr>
                        @endforeach
                        @endif --}}
                    </tbody>
                    </table>
                </div>
                </div>
                <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                <div class="table-responsive">
                    <table id="orderListContainer">
                    <thead>
                        <tr>
                        <th>Name</th>
                        <th>#Order ID</th>
                        <th>Material</th>
                        <th>Ordered</th>
                        <th>Cost</th>
                        <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="unconfirmedTabListBody">
                    </tbody>
                    </table>
                </div>
                </div>
                <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
                <div class="table-responsive">
                    <table>
                    <thead>
                        <tr>
                        <th>Name</th>
                        <th>#Order ID</th>
                        <th>Material</th>
                        <th>Ordered</th>
                        <th>Cost</th>
                        <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="confirmedTabListBody">
                    </tbody>
                    </table>
                </div>
                </div>
                <div class="tab-pane fade" id="contact4" role="tabpanel" aria-labelledby="contact-tab4">
                <div class="table-responsive">
                    <table>
                    <thead>
                        <tr>
                        <th>Name</th>
                        <th>#Order ID</th>
                        <th>Material</th>
                        <th>Ordered</th>
                        <th>Cost</th>
                        <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="inShipmentTabListBody">
                    </tbody>
                    </table>
                </div>
                </div>
                <div class="tab-pane fade" id="contact5" role="tabpanel" aria-labelledby="contact-tab5">
                <div class="table-responsive">
                    <table>
                    <thead>
                        <tr>
                        <th>Name</th>
                        <th>#Order ID</th>
                        <th>Material</th>
                        <th>Ordered</th>
                        <th>Cost</th>
                        <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="deliveredTabListBody">

                    </tbody>
                    </table>
                </div>
                </div>
                <div class="tab-pane fade" id="contact6" role="tabpanel" aria-labelledby="contact-tab6">
                <div class="table-responsive">
                    <table>
                    <thead>
                        <tr>
                        <th>Name</th>
                        <th>#Order ID</th>
                        <th>Material</th>
                        <th>Ordered</th>
                        <th>Cost</th>
                        <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="rejectedTabListBody">

                    </tbody>
                    </table>
                </div>
                </div>
                <div class="tab-pane fade" id="contact7" role="tabpanel" aria-labelledby="contact-tab6">
                    <div class="table-responsive">
                    <table>
                        <thead>
                        <tr>
                            <th>Name</th>
                            <th>#Order ID</th>
                            <th>Material</th>
                            <th>Ordered</th>
                            <th>Cost</th>
                            <th>Status</th>
                        </tr>
                        </thead>
                        <tbody id="canceledTabListBody">

                        </tbody>
                    </table>
                    </div>
                </div>
            </div>

            <div class="pabenation-nexting order-pagenation pagination">
                <div class="previous-page">
                <ul id="priviousButton">
                    <!-- Previous page link will be dynamically added here -->
                </ul>
                </div>
                <div class="previous-page list-user-data">
                <ul id="paginationLinks">
                    <!-- Dynamic pagination links will be added here -->
                </ul>
                </div>
                <div class="previous-page">
                <ul id="nextButton">
                    <!-- Next page link will be dynamically added here -->
                </ul>
                </div>
            </div>
            </div>
        <!-- Next Page Link -->

            <div class="row">
            <div class="col-xl-6 mb-5">
                <div class="cric-market">
                <div class="cricualr-menu market-filter">
                    <div class="cric">
                    <div class="d-flex align-items-center mb-2">
                        <h3 class="mb-0">Inspirations</h3>
                    </div>
                    </div>
                </div>
                </div>
                <div class="inspration-product">
                @if ($inspirations->count()>0)
                @foreach ($inspirations as $inspirationsItem)
                <div class="ins-gearden">
                    <div class="ins-gearden-img">
                    <img src="{{ asset($inspirationsItem->image) }}" class="img-fluid" alt="garden">
                    </div>
                    <div class="ins-gearden-content">
                    <h2>{{$inspirationsItem->title}}</h2>
                    {!! Str::limit($inspirationsItem->description, 200, '...') !!}
                    <a href="#">Read more</a>
                    </div>
                </div>
                @endforeach
                @endif
                </div>
            </div>

            <div class="col-md-6">
                <div class="cric-market">
                <div class="cricualr-menu market-filter">
                    <div class="cric">
                    <div class="d-flex align-items-center mb-2">
                        <h3 class="mb-0">News</h3>
                    </div>
                    </div>
                </div>
                </div>
                <div class="news-lastestpost">
                @if ($newsData->count()>0)
                @foreach ($newsData as $news)
                <div class="new-prountproduct">
                    <div class="new-prountproduct-img">
                    <img src="{{ asset($news->image) }}" class="img-fluid" alt="latest">
                    </div>
                    <div class="new-prountproduct-content">
                    <h2>{{$news->title}}</h2>
                    <span>{{ \Carbon\Carbon::parse($news->date)->format('F j, Y') }}, by {{$news->author}}</span>
                    </div>
                </div>
                @endforeach
                @endif
                </div>
            </div>
            </div>
        </div>

        <div class="w-100 justify-content-center d-flex no-orders" >
          <div class="ccw-80">
            <div class="withoutProductMessageOpen">
              <div class="mobile-blankimg">
                <img src="{{ asset('img/frontend/without-product.png')}}" class="img-fluid" alt="upd">
              </div>
              <div class="without-message mb-4 mb-md-0">
                <h3>It looks like you haven't received any orders yet.</h3>
                <p>Let's change that! Click below to explore the Circular marketplace and start listing your
                  materials to attract potential buyers.</p>
                <div class="dashboardEmptyDiv">
                  <a href="{{route('frontend.supplier.circularMarketPlace')}}" class="dashboardMaketplaceBtn">MARKETPLACE
                    <img src="{{ asset('img/frontend/circle-plus.svg')}}" alt="">
                  </a>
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

<script>
  $(document).ready(function () {
      let isRequestInProgress = false; // Track if an AJAX request is ongoing

      // Parse URL parameters for 'tab' and 'page'
      const urlParams = new URLSearchParams(window.location.search);
      const tabId = urlParams.get('tab') || $('.nav-link').first().attr('id'); // Default to the first tab
      const page = urlParams.get('page') || 1; // Default to page 1

      // Update the URL and show the appropriate tab
      //window.history.replaceState(null, null, window.location.pathname);
      $('#' + tabId).tab('show');

      // Initial data load
      loadOrders(tabId, page);

      // Handle tab clicks
      $(document).on('click', '.nav-link', function () {
          if (isRequestInProgress) return;

          const newTabId = $(this).attr('id');
          updateContent(newTabId, 1);
      });

        // Handle pagination clicks
        $(document).on('click', '.pagination a', function (event) {
            event.preventDefault();
            if (isRequestInProgress) return;

            const newPage = $(this).attr('href').split('page=')[1];
            const activeTab = $('.nav-link.active').attr('id');
            updateContent(activeTab, newPage);
        });

        $(document).on('click','.recent-order-box',function (e){
            let requestId = $(this).attr('data-orderid');
            let routeUrl = "{{ route('frontend.supplier.marketplaceRequestDetail') }}?request_id=" + requestId;
            window.location.href = routeUrl;
        })

        function updateContent(tabId, page) {
            // Update the URL
            window.history.pushState(null, null, `?tab=${tabId}&page=${page}`);
            loadOrders(tabId, page);
        }

        function loadOrders(tabId, page) {

            $.ajax({
                url: "{{ route('frontend.supplier.supplierOrders') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    tabId: tabId,
                    page: page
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

                    if(response.ordersIDs.length > 0){
                        $('.order-inspiration').show();
                        $('.no-orders').removeClass('d-flex').hide();
                        $('.manage-btn').show();
                        // Update the order list and pagination
                        updateOrderTable(response.orders,response.tbody);
                        createPagination(response.pagination);
                        updateTabCounts(response.counts);
                    }

                },
                error: function (xhr) {
                    console.error("Error:", xhr.responseText);
                    toastr.error("Failed to load orders.");
                }
            });
        }

        function updateTabCounts(tabCounts) {
            if (!tabCounts) return;

                const all = ['Unconfirmed', 'Confirmed', 'InShipment', 'Delivered', 'Rejected', 'Canceled']
                    .reduce((sum, status) => sum + (tabCounts[status] || 0), 0);

                $('#allTab span').text(`All ${all}`);
            if (tabCounts.Unconfirmed !== undefined) {
                $('#Unconfirmed span').text(`Unconfirmed ${tabCounts.Unconfirmed}`);
            }
            if (tabCounts.Confirmed !== undefined) {
                $('#Confirmed span').text(`Confirmed ${tabCounts.Confirmed}`);
            }
            if (tabCounts.InShipment !== undefined) {
                $('#InShipment span').text(`In Shipment ${tabCounts.InShipment}`);
            }
            if (tabCounts.Delivered !== undefined) {
                $('#Delivered span').text(`Delivered ${tabCounts.Delivered}`);
            }
            if (tabCounts.Rejected !== undefined) {
                $('#Rejected span').text(`Rejected ${tabCounts.Rejected}`);
            }

            if (tabCounts.Canceled !== undefined) {
                $('#Canceled span').text(`Canceled ${tabCounts.Canceled}`);
            }
        }

        function updateOrderTable(orderItemsData, tbodyData) {
            const orderListContainer = $(tbodyData);
            orderListContainer.empty();

            if (orderItemsData && Array.isArray(orderItemsData) && orderItemsData.length > 0) {

                var baseUrl = "{{ asset('') }}";
                orderItemsData.forEach(item => {

                    let productName = '';
                    let orderId = '';
                    let fabricName = '';
                    let quantity = '';
                    let price = '';
                    let deliveryStatus = '';
                    let proImg = '';

                    const product = item.products;

                    productName = product.product_name ? product.product_name : "N/A";
                    orderId = item.order.order_id ? item.order.order_id : "N/A";
                    fabricName = product.fabric_name ? product.fabric_name : "N/A";
                    quantity = item.quantity ? item.quantity : "0";
                    price = item.price ? `£${item.price}` : "£0.00";
                    deliveryStatus = item.order.order_status ? item.order.order_status : "Not Available";

                    // Set product image with fallback
                    proImg = product.product_image && product.product_image[0] && product.product_image[0].image_url
                        ? `${baseUrl}storage/productMediaLibrary/${product.product_image[0].image_url}`
                        : "{{ asset('img/frontend/pr-listimg.png') }}";

                    orderListContainer.append(`
                        <tr>
                            <td class="name">
                                <div class="branded">
                                    <img src="${proImg}" class="img-fluid" alt="Lion Brand">
                                    <h6>${productName}</h6>
                                </div>
                            </td>
                            <td>#${orderId}</td>
                            <td>${fabricName}</td>
                            <td>${quantity}</td>
                            <td>${price}</td>
                            <td>${deliveryStatus}</td>
                        </tr>
                    `);
                });

            } else {
                orderListContainer.append('<tr><td colspan="7" class="text-center">No orders available</td></tr>');
            }
        }


        function createPagination(paginationData) {
            // Get the pagination container
            const paginationLinks = document.getElementById("paginationLinks");
            const previousButton = document.getElementById("priviousButton");
            const nextButton = document.getElementById("nextButton");

            // Clear any existing content
            paginationLinks.innerHTML = '';
            previousButton.innerHTML = '';
            nextButton.innerHTML = '';

            const { current_page, total_pages } = paginationData;

            // Number of page links to display at once
            const maxPagesToShow = 5;
            const pageRange = [];

            // Handle the case where there are too many pages
            if (total_pages <= maxPagesToShow) {
                // If the total pages are less than or equal to the maxPagesToShow, show all pages
                for (let i = 1; i <= total_pages; i++) {
                    pageRange.push(i);
                }
            } else {
                // If there are more pages, display the first few, the last few, and ellipses in between
                pageRange.push(1);

                // Determine the range of pages to show based on the current page
                if (current_page > 3) {
                    pageRange.push('...');
                }

                let start = Math.max(current_page - 2, 2);
                let end = Math.min(current_page + 2, total_pages - 1);

                for (let i = start; i <= end; i++) {
                    pageRange.push(i);
                }

                if (current_page < total_pages - 2) {
                    pageRange.push('...');
                }

                if (total_pages > 1) {
                    pageRange.push(total_pages);
                }
            }

            // Previous page link
            previousButton.innerHTML = current_page > 1
                ? `<li><a href="?page=${current_page - 1}"><img src="{{ asset('img/frontend/pagenation-arrow.svg')}}" alt="arrow" class="img-fluid"> <span> Previous </span></a></li>`
                : `<li style="pointer-events: none;opacity: 0.5;"><a href="javascript:void(0);"><img src="{{ asset('img/frontend/pagenation-arrow.svg')}}" alt="arrow" class="img-fluid"> <span> Previous </span></a></li>`;

            // Add Pagination Links
            pageRange.forEach(page => {
                if (page === '...') {
                    paginationLinks.innerHTML += '<li class="disabled"><span>...</span></li>';
                } else {
                    paginationLinks.innerHTML += page === current_page
                        ? `<li class="active"><a>${page}</a></li>`
                        : `<li><a href="?page=${page}">${page}</a></li>`;
                }
            });

            // Next page link
            nextButton.innerHTML = current_page < total_pages
                ? `<li><a href="?page=${current_page + 1}">Next<img src="{{ asset('img/frontend/pagenation-arrow.svg')}}" alt="arrow" class="img-fluid img-next"></a></li>`
                : `<li class="disabled"><a href="javascript:void(0);" style="pointer-events: none;opacity: 0.5;"><span>Next</span><img src="{{ asset('img/frontend/pagenation-arrow.svg')}}" alt="arrow" class="img-fluid img-next"></a></li>`;
        }


  });
</script>


@endsection
