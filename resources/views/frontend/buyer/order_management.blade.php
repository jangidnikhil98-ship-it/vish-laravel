@extends('frontend.layouts.app')
@section('content')
<section class="dashboard dashboardpage uique-page-h buye-ord-m">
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
                  type="button" role="tab" aria-controls="home" aria-selected="true"><span>Approval
                    update</span></button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link" id="confirmed-orders" data-bs-toggle="tab" data-bs-target="#profile"
                  type="button" role="tab" aria-controls="profile" aria-selected="false"><span>Approval
                    update</span></button>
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
                      <th>Total Price</th>
                      <th>Status </th>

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
                      <th></th>
                      <th>Order ID</th>
                      <th>Order date </th>
                      <th>Total Price</th>
                      <th>Status </th>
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
                      <th></th>
                      <th>Order ID </th>
                      <th>Order date</th>
                      <th>Total Price</th>
                      <th>Status </th>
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
                      <th>Total Price</th>
                      <th>Status </th>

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
                      <th></th>
                      <th>Order ID </th>
                      <th>Order date</th>
                      <th>Totat Price</th>
                      <th>Status </th>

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
                      <th>Total Price</th>
                      <th>Status </th>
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

<section class="removal-product delivery-confirm">
    <div class="modal fade" id="deliverConfirmModal" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div class="refund-heading">
                    <img src="{{asset('/img/frontend/truck-delivery.svg')}}" class="img-fluid" alt="delivery">
                    <h4 style="text-transform: capitalize;">
                        Delivery Confirmation
                    </h4>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">                 
                </button>
            </div>
            <div class="modal-body">
                <h2>Please confirm delivery</h2>
                <div class="deliveryConfirmForm">
                    <div class="d-picker-form">
                        <h6>Delivery Date:</h6> 
                    </div>

                    <div class="input-group cal-order confDate">
                      <input type="text" class="form-control  deliveryDate" id="confDate" placeholder="Select date" value="" />
                      <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                    </div>


                    <div class="d-picker-form">
                        <h6>Recipient name:</h6>
                        <input type="text" class="form-control "
                            id="repName" placeholder="Write a full name of a the person who signed for shipment" value="" />
                    </div>
                </div>
                

            <div class="confirm-delivery">
                <div class="savechanges-userprofile">
                    <a data-bs-dismiss="modal" class="cancel">Cancel</a>
                    <button type="submit" class="addConfirmDate" id='deleveryConSub'>Confirm</button>
                    <input type="hidden" name="oidVal" id ='confOid' value="">
                  </div>
            </div>
        </div>
      </div>
    </div>
  </section>


  <section class="removal-product">
    <div class="modal fade" id="courierDetailsModal" aria-hidden="true" aria-labelledby="courierDetailsModalLabel"
      tabindex="-1">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <!--    <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div> -->
          <div class="modal-body">
            <h2>Courier Details</h2>
           
            <div class="product-skucode">
              <span id="courierName"></span>
              <span id="trackingNumber"></span>
              <span id="estimatedDelivery"></span>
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
  document.addEventListener("DOMContentLoaded", function () {
      // Initialize Flatpickr
      flatpickr(".date-picker", {
          dateFormat: "Y-m-d",
      });
  });

  $(function () {
      $("#fromDate, #toDate").datepicker({
          dateFormat: 'yy-mm-dd', // Format for backend compatibility
          onSelect: function () {
              $(this).trigger('change'); // Trigger change event when a date is selected
          }
      });
  });
</script>
<script>
  document.addEventListener("DOMContentLoaded", function () {
      // Initialize Flatpickr
      flatpickr(".deliveryDate", {
          dateFormat: "Y-m-d",
          //minDate: "today",
      });
  });
</script>
<script>
  $(document).ready(function () {
        let isRequestInProgress = false;
        let debounceTimeout;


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

        window.history.replaceState(null, null, `?tab=${tabId}&page=${page}${orderId ? `&order-id=${orderId}` : ''}${fromDate ?
        `&from_date=${fromDate}` : ''}${toDate ? `&to_date=${toDate}` : ''}`);
        $('#' + tabId).tab('show');


        // Initial data load
        loadOrders(tabId, page, orderId, fromDate, toDate);

        $('#orderSearchInput').on('input', function () {
          clearTimeout(debounceTimeout);

          orderId = $(this).val().trim();
          const activeTab = $('.nav-link.active').attr('id');
          const page = 1;


          debounceTimeout = setTimeout(() => {

              window.history.pushState(null, null, `?tab=${activeTab}&page=${page}${orderId ? `&order-id=${orderId}` : ''}${fromDate ?
              `&from_date=${fromDate}` : ''}${toDate ? `&to_date=${toDate}` : ''}`);
              updateContent(activeTab, page, orderId, fromDate, toDate);
          }, 300);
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

        $(document).on('click','.shipmentStatus',function(){
            if($(this).hasClass('undeliverdProduct')){
                //alert('gfgf'+$(this).attr('data-oid'));
                $('#confOid').val($(this).attr('data-oid'));
                $('#deliverConfirmModal').modal('show');


            }
        });

        $(document).on('click', '#deleveryConSub', function () {
            let confDate = $('#confDate').val();
            let repName = $('#repName').val();

            let errDate = false;
            let errName = false;

            $('#confDate').next('.error').remove();
            $('#repName').next('.error').remove();

            if (confDate == '') {
                $('.confDate').after('<span class="error">Please select a date</span>');
                errDate = true;
            }

            if (repName == '') {
                $('#repName').after('<span class="error">Please enter Recipient name</span>');
                errName = true;
            }

            if (!errDate && !errName) {
                let oID =$('#confOid').val();

                if(oID != ''){
                    // Send AJAX request
        $.ajax({
            url: '{{ route("frontend.buyer.orderManagementStatusUpdate") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                order_id :oID,
                deliveryDate:confDate,
                recipentPerson:repName,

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
                if(response.success){
                    $('#confDate').val('').next('.error').remove();
                    $('#repName').val('').next('.error').remove();
                    toastr.success(response.message);
                    setTimeout(function() {
                        location.reload();
                    }, 1000);

                }else{
                    toastr.error(response.message);
                }
                $('#deliverConfirmModal').modal('hide');
            },
            error: function (xhr) {
                toastr.error(`Error saving details for address ID: ${addressId}: ${xhr.responseJSON.message}`);
            }
        });
                }
            }
        });


        function updateContent(tabId, page, orderId, fromDate, toDate) {
          // Update the URL
          window.history.pushState(null, null, `?tab=${tabId}&page=${page}${orderId ? `&order-id=${orderId}` : ''}${fromDate ? `&from_date=${fromDate}` : ''}${toDate ? `&to_date=${toDate}` : ''}`);
          loadOrders(tabId, page, orderId, fromDate, toDate);
        }
        function loadOrders(tabId, page ,orderId) {
            $.ajax({
                url: "{{ route('frontend.buyer.orderManagementData') }}",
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
                $('#unconfirmed-orders span').text(`Awaiting approval ${tabCounts.Unconfirmed}`);
            }
            if (tabCounts.Confirmed !== undefined) {
                $('#confirmed-orders span').text(`Approval update ${tabCounts.Confirmed}`);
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
                 orderItemsData.forEach(item => {
                      function formatDate(isoDate) {
                         if (!isoDate) return "N/A";
                         const date = new Date(isoDate);
                         const day = String(date.getDate()).padStart(2, '0');
                         const month = String(date.getMonth() + 1).padStart(2, '0');
                         const year = date.getFullYear();
                         return `${day}/${month}/${year}`;
                      }

                  const orderDate = formatDate(item.created_at);


              const orderId = item.order_id ? item.order_id : "N/A";
              const price = item.price ? parseFloat(item.price) : 0;
              const shippingCost = item.order_shipping ? parseFloat(item.order_shipping) : 0;
              const importDuty = item.import_duty ? parseFloat(item.import_duty) : 0;

              const totalOrderCost = price + shippingCost + importDuty;

              let oderItem_id =item.order_id;

              let status ='';
              let spipmentClm ='';

              if(tbodyData =='#confirmedOrdersListBody'){
                status ='<button class= "orderupdate">UPDATED</span>';

              }else if(tbodyData == '#unconfirmedOrdersListBody'){
                  status ='<button class= "orderWatting">WAITING FOR APPROVAL</span>';
              }
              else if(tbodyData == '#deliveredListBody'){
                   status ='<button class= "orderDelivered">DELIVERED</span>';
              }
              else if(tbodyData == '#inShipmentListBody'){
                   status ='<button class= "orderWatting">IN SHIPMENT</span>';

                   if(item.transaction.payment_for === 'total_cost' && item.transaction.payment_status === 'succeeded'){
                   spipmentClm=`<td>
                       <button class='btn ${item.status =='deliverd' ? 'deliverdProduct' : 'undeliverdProduct'} shipmentStatus' data-oid='${item.order_id}'  style="background-color: ${item.status =='deliverd' ? '#31f061c2' : '#FEE2E2'} ;border-radius: 20px; color: ${item.status =='deliverd' ? '#055302' : '#DC2626'} ;" >
                         ${item.status =='deliverd' ? '<i class="fa-solid fa-check"></i> confirmed' : 'Confirm Delivery '}
                       </button>
                     </td>`;
                     }else{
                      spipmentClm = `<td>
                            <button class='btn shipmentStatus disabledButton' style="background-color: ${item.status == 'deliverd' ? '#31f061c2' : '#FEE2E2'}; 
                                             border-radius: 20px; 
                                             color: ${item.status == 'deliverd' ? '#055302' : '#DC2626'};">
                              ${item.status == 'deliverd' ? '<i class="fa-solid fa-check"></i> confirmed' : 'Confirm Delivery '}
                            </button>
                          </td>`;
                     }
              }
              else if(tbodyData == '#rejectedListBody'){
                   status ='<button class= "orderRejected">REJECTED</span>';
              }else{
                status ='<button class= "orderRejected">CANCELED</span>';
              }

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
                     <td>£${totalOrderCost}</td>

                     <td>
                       <div class="shi-vehcicle-test">
                         ${status}
                       </div>
                     </td>

                     <td>
                       <div class="confirm-order">
                         <a href="{{ route('frontend.buyer.orderDetails') }}?id=${oderItem_id}" class="d-flex">
                            <h6>Order Deatils</h6>
                            <img src="{{ asset('img/frontend/circle-arrow-right.svg')}}" class="img-fluid" alt="delivery">
                         </a>
                       </div>
                     </td>
                     ${spipmentClm}
                   </tr>
              `);
          });
            } else {
                orderListContainer.append('<tr><td colspan="6">No orders available</td></tr>');
            }
        }

        function createPagination(paginationData) {

            const paginationLinks = document.getElementById("paginationLinks");
            const previousButton = document.getElementById("priviousButton");
            const nextButton = document.getElementById("nextButton");

                if (!paginationData || paginationData.total_pages <= 1) {
                    $('.pabenation-nexting').css('display', 'none');
                        return;
                }else{
                    $('.pabenation-nexting').css('display', 'flex');
                }

            paginationLinks.innerHTML = '';
            previousButton.innerHTML = '';
            nextButton.innerHTML = '';

            const { current_page, total_pages } = paginationData;


            const maxPagesToShow = 5;
            const pageRange = [];


            if (total_pages <= maxPagesToShow) {

                for (let i = 1; i <= total_pages; i++) {
                    pageRange.push(i);
                }
            } else {

                pageRange.push(1);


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


            previousButton.innerHTML = current_page > 1
                ? `<li><a href="?page=${current_page - 1}"><img src="{{ asset('img/frontend/pagenation-arrow.svg')}}" alt="arrow" class="img-fluid"> <span> Previous </span></a></li>`
                : `<li style="pointer-events: none;opacity: 0.5;"><a href="javascript:void(0);"><img src="{{ asset('img/frontend/pagenation-arrow.svg')}}" alt="arrow" class="img-fluid"> <span> Previous </span></a></li>`;


            pageRange.forEach(page => {
                if (page === '...') {
                    paginationLinks.innerHTML += '<li class="disabled"><span>...</span></li>';
                } else {
                    paginationLinks.innerHTML += page === current_page
                        ? `<li class="active"><a>${page}</a></li>`
                        : `<li><a href="?page=${page}">${page}</a></li>`;
                }
            });


            nextButton.innerHTML = current_page < total_pages
                ? `<li><a href="?page=${current_page + 1}">Next<img src="{{ asset('img/frontend/pagenation-arrow.svg')}}" alt="arrow" class="img-fluid img-next"></a></li>`
                : `<li class="disabled"><a href="javascript:void(0);" style="pointer-events: none;opacity: 0.5;"><span>Next</span><img src="{{ asset('img/frontend/pagenation-arrow.svg')}}" alt="arrow" class="img-fluid img-next"></a></li>`;
        }
    });

    $(document).on('click', '.disabledButton', function (e) {
      toastr.error("Payment required! Please complete the payment to confirm delivery.");
    });

    $('#deliverConfirmModal').on('hidden.bs.modal', function () {
      resetDeliveryForm();
    });

    function resetDeliveryForm() {      
      $('#confDate').val('');
      $('#repName').val('');
      $('.error').remove(); // Remove error messages
    }
</script>

@endsection
