@extends('frontend.layouts.app')
@section('content')
<section class="dashboard dashboardpage uique-page-h">
  <div class="container-fluid px-3 px-xl-4">
    <div class="product-searchpage">
      @include('frontend.includes.sidebar')

      <div class="right-products pt-4 pt-xl-5">
        <div class="cric">
          <div class="d-flex align-items-center mb-2">
            <h3 class="mb-0">Order Management</h3>
            <a href="javascript:void(0)" class="white-btn me-2 py-1 for-modalFilters" data-bs-toggle="modal"
              data-bs-target="#filtersModal">Filters</a>
          </div>
        </div>

        <div class="orderlist-tabing mt-3 mt-lg-5">

          <div class="user-listtabing">
            <ul class="nav nav-tabs" id="myTab" role="tablist">
              <li class="nav-item" role="presentation">
                <button class="nav-link active" id="unconfirmed-orders" data-bs-toggle="tab" data-bs-target="#home"
                  type="button" role="tab" aria-controls="home" aria-selected="true"><span>Unconfirmed orders</span></button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link" id="confirmed-orders" data-bs-toggle="tab" data-bs-target="#profile"
                  type="button" role="tab" aria-controls="profile" aria-selected="false"><span>Confirmed orders</span></button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link" id="in-shipment" data-bs-toggle="tab" data-bs-target="#contact" type="button"
                  role="tab" aria-controls="contact" aria-selected="false"><span>In Shipment </span></button>
              </li>

              <li class="nav-item" role="presentation">
                <button class="nav-link" id="delivered" data-bs-toggle="tab" data-bs-target="#contact4" type="button"
                  role="tab" aria-controls="contact4" aria-selected="false"><span>Delivered </span></button>
              </li>

              <li class="nav-item" role="presentation">
                <button class="nav-link" id="rejected" data-bs-toggle="tab" data-bs-target="#contact5" type="button"
                  role="tab" aria-controls="contact5" aria-selected="false"><span>Rejected </span></button>
              </li>

              <li class="nav-item" role="presentation">
                <button class="nav-link" id="canceled" data-bs-toggle="tab" data-bs-target="#contact6" type="button"
                  role="tab" aria-controls="contact6" aria-selected="false"><span>Canceled </span></button>
              </li>


            </ul>

          </div>

        </div>

        <div class="product-search product-search-date">
          <input type="text" class="form-control orde-search" id="orderSearchInput"
            placeholder="Search your specific order here">
            <div class="ordercallender">
          <div class="input-group cal-order">
            <input type="text" id="fromDate" class="form-control date-picker" placeholder="From Date">
            <span class="input-group-text"><i class="fa fa-calendar"></i></span>
          </div>

          <div class="input-group cal-order">
            <input type="text" id="toDate" class="form-control date-picker" placeholder="To Date">
            <span class="input-group-text"><i class="fa fa-calendar"></i></span>
          </div>
</div>
        </div>
        <div>


        </div>

        <div class="user-selectid undeliverd">
          <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="unconfirmed-orders">
              <div class="table-responsive">
                <table>
                  <thead>
                    <tr>
                      <th></th>
                      <th>Order ID</th>
                      <th>Order date </th>
                      <th>Price</th>
                      <th> </th>
                      <th></th>

                    </tr>
                  </thead>
                  <tbody id="unconfirmedOrdersListBody">

                  </tbody>
                </table>
              </div>
            </div>
            <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="confirmed-orders">
              <div class="table-responsive">
                <table>
                  <thead>
                    <tr>

                      <th>Order ID</th>
                      <th>Order date </th>
                      <th>Price</th>
                      <th> </th>
                      <th></th>

                    </tr>
                  </thead>
                  <tbody id="confirmedOrdersListBody">
                  </tbody>
                </table>
              </div>
            </div>
            <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="in-shipment">
              <div class="table-responsive">
                <table>
                  <thead>
                    <tr>

                      <th>Order ID </th>
                      <th>Order date</th>
                      <th>Price</th>
                      <th>Invoice</th>
                      <th> </th>
                      <th></th>

                    </tr>
                  </thead>
                  <tbody id="inShipmentListBody">
                  </tbody>
                </table>
              </div>
            </div>
            <div class="tab-pane fade" id="contact4" role="tabpanel" aria-labelledby="delivered">
              <div class="table-responsive">
                <table>
                  <thead>
                    <tr>
                      <th></th>
                      <th>Order ID </th>
                      <th>Order date</th>
                      <th>Price</th>
                      <th> </th>
                      <th></th>

                    </tr>
                  </thead>
                  <tbody id="deliveredListBody">
                  </tbody>
                </table>
              </div>
            </div>
            <div class="tab-pane fade" id="contact5" role="tabpanel" aria-labelledby="rejected">
              <div class="table-responsive">
                <table>
                  <thead>
                    <tr>
                      <th>Order ID </th>
                      <th>Order date</th>
                      <th>Price</th>
                      <th> </th>
                      <th></th>

                    </tr>
                  </thead>
                  <tbody id="rejectedListBody">
                  </tbody>
                </table>
              </div>
            </div>
            <div class="tab-pane fade" id="contact6" role="tabpanel" aria-labelledby="canceled">
              <div class="table-responsive">
                <table>
                  <thead>
                    <tr>
                      <th></th>
                      <th>Order ID </th>
                      <th>Order date</th>
                      <th>Price</th>
                      <th> </th>
                      <th></th>

                    </tr>
                  </thead>
                  <tbody id="canceledListBody">
                  </tbody>
                </table>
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
        </div>
      </div>
      {{-- <div class="right-products pt-4 pt-xl-5">
        <div class="clear-filter">
          <div class="filter-products">
            <h1> Order Management</h1>
          </div>
        </div>
      </div> --}}
    </div>
  </div>

  <div class="loaded loderClass" style="display:none">
    <div id="loader-wrapper" style="visibility: visible;">
      <div id="loader"></div>
      <div class="loader-section section-left"></div>
      <div class="loader-section section-right"></div>
    </div>
  </div>


  <!-- Courier Details Modal -->
  {{-- <div class="modal fade" id="courierDetailsModal" tabindex="-1" aria-labelledby="courierDetailsModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="courierDetailsModalLabel">Courier Details</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p><strong>Courier Name:</strong> <span id="courierName"></span></p>
          <p><strong>Tracking Number:</strong> <span id="trackingNumber"></span></p>
          <p><strong>Estimated Delivery:</strong> <span id="estimatedDelivery"></span></p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div> --}}



  <section class="removal-product removeal-product-cricur">
    <div class="modal fade" id="courierDetailsModal" aria-hidden="true" aria-labelledby="courierDetailsModalLabel"
      tabindex="-1">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-body addressbook-drtyu">
            <h2>Courier Details</h2>
  
            <div id="courierDetailsContainer">
              <!-- Courier details will be appended here -->
            </div>
  
            <div class="login-ss">
              <a href="javascript:void(0)" class="sign" data-bs-dismiss="modal">Cancel</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  

<!-- Flatpickr CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<!-- Flatpickr JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
//   document.addEventListener("DOMContentLoaded", function () {
//       // Initialize Flatpickr

//   });

//   $(function () {
//     //   $("#fromDate, #toDate").datepicker({
//     //       dateFormat: 'yy-mm-dd', // Format for backend compatibility
//     //       onSelect: function () {
//     //           $(this).trigger('change'); // Trigger change event when a date is selected
//     //       }
//     //   });
//   });
</script>

<script>
  $(document).ready(function () {
      let isRequestInProgress = false; // Track if an AJAX request is ongoing
      let debounceTimeout;



      // Parse URL parameters for 'tab' and 'page'
      const urlParams = new URLSearchParams(window.location.search);
      const tabId = urlParams.get('tab') || $('.nav-link').first().attr('id');
      const page = urlParams.get('page') || 1;
      let orderId = urlParams.get('order-id') || '';
      let fromDate = urlParams.get('from_date') || '';
      let toDate = urlParams.get('to_date') || '';

      // Populate input fields if values exist
      if (orderId) $('#orderSearchInput').val(orderId);
      if (fromDate) $('#fromDate').val(fromDate);
      if (toDate) $('#toDate').val(toDate);

      // Update the URL and show the appropriate tab
      window.history.replaceState(null, null, `?tab=${tabId}&page=${page}${orderId ? `&order-id=${orderId}` : ''}${fromDate ?
      `&from_date=${fromDate}` : ''}${toDate ? `&to_date=${toDate}` : ''}`);
      $('#' + tabId).tab('show');

      // Initial data load
      loadOrders(tabId, page, orderId, fromDate, toDate);

      flatpickr(".date-picker", {
          dateFormat: "Y-m-d",
      });

    //   $("#fromDate, #toDate").datepicker({
    //       dateFormat: 'yy-mm-dd', // Format for backend compatibility
    //       onSelect: function () {
    //           $(this).trigger('change'); // Trigger change event when a date is selected
    //       }
    //   });

      $('#orderSearchInput').on('input', function () {
        clearTimeout(debounceTimeout); // Clear the previous timeout

        orderId = $(this).val().trim(); // Update orderId
        const activeTab = $('.nav-link.active').attr('id');
        const page = 1;

        // Set a delay (e.g., 300ms) before triggering the request
        debounceTimeout = setTimeout(() => {
            // Update the URL with the search query
           window.history.pushState(null, null, `?tab=${activeTab}&page=${page}${orderId ? `&order-id=${orderId}` : ''}${fromDate ?
          `&from_date=${fromDate}` : ''}${toDate ? `&to_date=${toDate}` : ''}`);

            // Trigger content update with search query
            updateContent(activeTab, page, orderId, fromDate, toDate);
        }, 300); // Adjust the debounce delay as needed
    });


      // Handle date picker changes for from_date and to_date
      $('#fromDate, #toDate').on('change', function () {
          fromDate = $('#fromDate').val();
          toDate = $('#toDate').val();
          const activeTab = $('.nav-link.active').attr('id');
          const page = 1;

          // Update the URL with the date filters
          window.history.pushState(null, null, `?tab=${activeTab}&page=${page}${orderId ? `&order-id=${orderId}` : ''}${fromDate ? `&from_date=${fromDate}` : ''}${toDate ? `&to_date=${toDate}` : ''}`);

          // Trigger content update with date filters
          updateContent(activeTab, page, orderId, fromDate, toDate);
      });



      // Handle tab clicks
      $(document).on('click', '.nav-link', function () {
          if (isRequestInProgress) return;

          const newTabId = $(this).attr('id');
          orderId = '';
          fromDate = '';
          toDate = '';
          $('#orderSearchInput').val('');
          $('#fromDate').val('');
          $('#toDate').val('');
          updateContent(newTabId, 1, orderId, fromDate, toDate);
      });

      // Handle pagination clicks

      $(document).on('click', '.pagination a', function (event) {
          event.preventDefault();
          if (isRequestInProgress) return;

          const newPage = $(this).attr('href').split('page=')[1];
          const activeTab = $('.nav-link.active').attr('id');
          updateContent(activeTab, newPage, orderId, fromDate, toDate);
      });

      function updateContent(tabId, page, orderId, fromDate, toDate) {
          // Update the URL
          window.history.pushState(null, null, `?tab=${tabId}&page=${page}${orderId ? `&order-id=${orderId}` : ''}${fromDate ? `&from_date=${fromDate}` : ''}${toDate ? `&to_date=${toDate}` : ''}`);
          loadOrders(tabId, page, orderId, fromDate, toDate);
      }
      function loadOrders(tabId, page ,orderId) {
          $.ajax({
              url: "{{ route('frontend.supplier.orderManagementData') }}",
              type: "POST",
              data: {
                  _token: "{{ csrf_token() }}",
                  tabId: tabId,
                  page: page,
                  orderId: orderId,
                  fromDate: fromDate,
                  toDate: toDate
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
                  // Update the order list and pagination
                  updateOrderTable(response.orders,response.tbody);
                  createPagination(response.pagination);
                  updateTabCounts(response.counts);
              },
              error: function (xhr) {
                  console.error("Error:", xhr.responseText);
                  toastr.error("Failed to load orders.");
              }
          });
      }

      function updateTabCounts(tabCounts) {

        if (!tabCounts) return;

          // Update each tab with the count provided
          if (tabCounts.Unconfirmed !== undefined) {
              $('#unconfirmed-orders span').text(`Unconfirmed orders ${tabCounts.Unconfirmed}`);
          }
          if (tabCounts.Confirmed !== undefined) {
              $('#confirmed-orders span').text(`Confirmed orders ${tabCounts.Confirmed}`);
          }
          if (tabCounts['InShipment'] !== undefined) {
              $('#in-shipment span').text(`In Shipment ${tabCounts['InShipment']}`);
          }
          if (tabCounts.Delivered !== undefined) {
              $('#delivered span').text(`Delivered ${tabCounts.Delivered}`);
          }
          if (tabCounts.Rejected !== undefined) {
              $('#rejected span').text(`Rejected ${tabCounts.Rejected}`);
          }
          if (tabCounts.Canceled !== undefined) {
              $('#canceled span').text(`Canceled ${tabCounts.Canceled}`);
          }

        }
          function updateOrderTable(orderItemsData, tbodyData) {

              const orderListContainer = $(tbodyData);
              orderListContainer.empty();
           if (orderItemsData && Array.isArray(orderItemsData) && orderItemsData.length > 0) {

            if(tbodyData === '#confirmedOrdersListBody' || tbodyData === '#inShipmentListBody' || tbodyData === '#deliveredListBody' || tbodyData === '#rejectedListBody' || tbodyData === '#canceledListBody'){
              orderItemsData.forEach(item => {
                    function formatDate(isoDate) {
                       if (!isoDate) return "N/A"; // Handle null or undefined input
                       const date = new Date(isoDate); // Parse the ISO date string
                       const day = String(date.getDate()).padStart(2, '0'); // Get day with leading zero
                       const month = String(date.getMonth() + 1).padStart(2, '0'); // Get month (0-based index)
                       const year = date.getFullYear(); // Get full year
                       return `${day}/${month}/${year}`; // Format as dd/mm/yyyy
                    }

                const orderDate = formatDate(item.created_at); // Format the date

            const orderId = item.order.order_id ? item.order.order_id : "N/A";
            const price = item.individual_trade_price_supplier ? parseFloat(item.individual_trade_price_supplier) : 0;
            const shippingCost = item.order_shipping ? parseFloat(item.order_shipping) : 0;
            const importDuty = item.import_duty ? parseFloat(item.import_duty) : 0;

            const totalOrderCost = price + shippingCost + importDuty;

            // Change text based on tbodyData
            let shippingText = '';
            let showShippingButton = true;

            // Determine which button to show based on the tbodyData ID
            if (tbodyData === '#confirmedOrdersListBody') {
            shippingText = "Add shipping details";
            } else if (tbodyData === '#rejectedListBody' || tbodyData === '#canceledListBody') {
            showShippingButton = false; // Hide both buttons for rejected and canceled orders
            } else {
            shippingText = "Courier details";
            }

            orderListContainer.append(`
              <tr>
                ${
                tbodyData === '#deliveredListBody' || tbodyData === '#canceledListBody' 
                ? `<td> 
                      <div class="materialcheck-box"> 
                          <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                      </div>
                  </td>
                  <td class="productorder-name">${orderId}</td>`
                : `<td> 
                      <div class="materialcheck-box"> 
                          <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault"> 
                          <h6>${orderId}</h6>
                      </div>
                  </td>`
                }  
                <td>${orderDate}</td>
                <td>£${totalOrderCost}</td>

                 <td>
                   <div class="shi-vehcicle">
                    <img src="{{ asset('img/frontend/file-text-pdf.svg')}}" class="img-fluid" alt="delivery">
                  </div>
                </td>

                <td>
                  <div class="shi-vehcicle">
                    ${showShippingButton
                    ? (shippingText === "Add shipping details"
                    ? `<a href="{{ route('frontend.supplier.shippingCost') }}?id=${orderId}">
                      <h6>${shippingText}</h6>
                    </a>`
                    : `<a href="javascript:void(0)" class="showCourierDetails" data-order-id="${item.order_id}">
                      <h6>${shippingText}</h6>
                    </a>`)
                    : ''}

                    ${showShippingButton
                    ? (shippingText === "Add shipping details"
                    ? `<a href="{{ route('frontend.supplier.shippingCost') }}?id=${orderId}">
                      <img src="{{ asset('img/frontend/truck-delivery.svg')}}" class="img-fluid" alt="delivery">
                    </a>`
                    : `<a href="javascript:void(0)" class="showCourierDetails" data-order-id="${item.id}">
                      <img src="{{ asset('img/frontend/truck-delivery.svg')}}" class="img-fluid" alt="delivery">
                    </a>`)
                    : ''}
                  </div>
                </td>

                <td>
                    <a href="{{ route('frontend.supplier.orderDetails') }}?id=${item.order.order_id}">
                  <div class="track-vehcicle1 confirm-order-golden">
                  <h6>Order details</h6>
                    <img src="{{ asset('img/frontend/circle-arrow-right.svg')}}" class="img-fluid" alt="delivery">
                </div></a></td>
            </tr>
            `);
        });

            }else{
               orderItemsData.forEach(item => {
                    function formatDate(isoDate) {
                       if (!isoDate) return "N/A"; // Handle null or undefined input
                       const date = new Date(isoDate); // Parse the ISO date string
                       const day = String(date.getDate()).padStart(2, '0'); // Get day with leading zero
                       const month = String(date.getMonth() + 1).padStart(2, '0'); // Get month (0-based index)
                       const year = date.getFullYear(); // Get full year
                       return `${day}/${month}/${year}`; // Format as dd/mm/yyyy
                    }

                const orderDate = formatDate(item.created_at); // Format the date

            const orderId = item.order.order_id ? item.order.order_id : "N/A";
            const price = item.individual_trade_price_supplier ? `£${item.individual_trade_price_supplier}` : "£0.00";
            orderListContainer.append(`
                <tr>
                   <td>
                     <div class="materialcheck-box"> <input class="form-check-input" type="checkbox" value=""
                         id="flexCheckDefault"> </div>
                   </td>
                   <td class="productorder-name">
                     ${orderId}
                   </td>
                   <td>${orderDate}</td>
                   <td>${price}</td>

                   <td>
                     <div class="confirm-order">

                        <a href="{{ route('frontend.supplier.ConfirmOrder') }}?id=${item.order.order_id}">
                       <h6>Confirm Order</h6>
                       </a>
                       <a href="{{ route('frontend.supplier.ConfirmOrder') }}?id=${item.order.order_id}">
                       <img src="{{ asset('img/frontend/circle-arrow-right.svg')}}" class="img-fluid" alt="delivery">
                      </a>
                     </div>
                   </td>
                 </tr>
            `);
        });
      }
    } else {
        orderListContainer.append('<tr><td colspan="6">No orders available</td></tr>');
    }
}


$(document).on("click", ".showCourierDetails", function (e) {
    e.preventDefault();

    let orderId = $(this).data("order-id");

    // Fetch courier details (Replace this with your actual AJAX call)
    $.ajax({
    url: "{{ route('frontend.supplier.getShippingDetails') }}",
    type: "GET",
    data: { order_id: orderId },
    success: function (response) {
        let courierDetailsContainer = $("#courierDetailsContainer");
        courierDetailsContainer.empty(); // Clear previous content

        if (response.shipping_details.length > 0) {
            response.shipping_details.forEach(function (group) {
                let addressHTML = ``;
                group.couriers.forEach(function (courier) {
                    addressHTML += `
                        <div class="product-skucode">
                            <p><strong>Courier Name:</strong> ${courier.courier_name}</p>
                            <p><strong>Tracking Number:</strong> ${courier.tracking_number}</p>
                            <p><strong>Est. Delivery Date:</strong> ${courier.estimated_delivery}</p>
                            <hr>
                        </div>`;
                });
                courierDetailsContainer.append(addressHTML);
            });
        } else {
            courierDetailsContainer.html("<p>No courier details available.</p>");
        }

        // Show the modal
        $("#courierDetailsModal").modal("show");
    },
    error: function () {
        alert("Failed to fetch courier details.");
    }
});

});



function createPagination(paginationData) {
    // Get the pagination container
    const paginationLinks = document.getElementById("paginationLinks");
    const previousButton = document.getElementById("priviousButton");
    const nextButton = document.getElementById("nextButton");

      if (!paginationData || paginationData.total_pages <= 1) {
          $('.pabenation-nexting').css('display', 'none');
              return;
      }else{
          $('.pabenation-nexting').css('display', 'flex');
      }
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