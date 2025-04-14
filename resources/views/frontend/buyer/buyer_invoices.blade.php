@extends('frontend.layouts.app')
@section('content')
<section class="dashboard dashboardpage uique-page-h">
  <div class="container-fluid px-3 px-xl-4">
    <div class="product-searchpage">
      @include('frontend.includes.sidebar')
      <div class="right-products pt-4 pt-xl-5">


        <div class="invoice-billing">
          <h2>Invoices</h2>
          <div class="invoice-xls">
            <img src="{{ asset('img/frontend/down-all.svg')}}" class="img-fluid" alt="download">
            <h6>Download all</h6>

          </div>
          <div class="invoice-xls">
            <img src="{{ asset('img/frontend/filexls-buyer.svg')}}" class="img-fluid" alt="download">
            <h6>Download all</h6>

          </div>
          <div class="invoice-xls">
            <img src="{{ asset('img/frontend/filexls-buyer.svg')}}" class="img-fluid" alt="download">
            <h6>Download Selected</h6>

          </div>
        </div>
        <div class="product-search">

          <input type="text" class="form-control" id="invoiceSearchInput" placeholder="Search your specific order here">
        </div>
        <div class="user-selectid undeliverd thnb-rmbe">
          <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
              <div class="table-responsive">
                <table>
                  <thead>
                    <tr>
                      <th></th>
                      <th>Invoice no.</th>
                      <th>Order ID </th>
                      <th>Invoice date</th>
                      <th>Total price</th>
                      <th>Status</th>


                    </tr>
                  </thead>
                  <tbody id="invoiceDataa">
                   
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

<script>
  $(document).ready(function () {
        let isRequestInProgress = false;
        let debounceTimeout;
        const urlParams = new URLSearchParams(window.location.search);
        const page = urlParams.get('page') || 1;
        let orderId = urlParams.get('id') || '';
        if (orderId) $('#invoiceSearchInput').val(orderId);

        window.history.replaceState(null, null, `?page=${page}${orderId ? `&id=${orderId}` : ''}`);
        loadOrders(page, orderId);
        $('#invoiceSearchInput').on('input', function () {
          clearTimeout(debounceTimeout);
          orderId = $(this).val().trim();
          const page = 1;
          debounceTimeout = setTimeout(() => {
              window.history.pushState(null, null, `?page=${page}${orderId ? `&id=${orderId}` : ''}`);
              updateContent(page, orderId);
          }, 300);
        });

        // Handle pagination clicks
        $(document).on('click', '.pagination a', function (event) {
          event.preventDefault();
          if (isRequestInProgress) return;
          const newPage = $(this).attr('href').split('page=')[1];
          window.history.pushState(null, null, `?page=${newPage}${orderId ? `&id=${orderId}` : ''}`);
          updateContent(newPage, orderId);
          });


        function updateContent(page, orderId) {
          loadOrders(page, orderId);
        }
        function loadOrders(page ,orderId) {
            $.ajax({
                url: "{{ route('frontend.buyer.invoiceData') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    page: page,
                    orderId: orderId,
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
                    updateOrderTable(response.invoiceDaata);
                    createPagination(response.pagination);
                },
                error: function (xhr) {
                    console.error("Error:", xhr.responseText);
                    toastr.error("Failed to load orders.");
                }
            });
        }

            function updateOrderTable(orderItemsData) {
                $('#invoiceDataa').empty();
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
              const totalOrderCost = item.total_price;
              const baseDownloadUrl = "{{ url('buyer/download-invoice') }}";
              const downloadurl = `${baseDownloadUrl}/${item.invoice_no}`;
              const formattedDate = new Intl.DateTimeFormat('en-GB').format(new Date(item.created_at));
              $('#invoiceDataa').append(`

              <tr>
                      <td>
                        <div class="materialcheck-box"> <input class="form-check-input" type="checkbox" value=""
                            id="flexCheckDefault"> </div>
                      </td>

                      <td>
                        <div class="username-details invoice-status">
                          <h5>${item.invoice_no}</h5>
                        </div>
                      </td>
                      <td>${item.order_id}</td>
                      <td>${formattedDate}</td>
                      <td>£ ${totalOrderCost}</td>

                      <td>
                        <div class="status-product">
                          <a href="#">Paid</a>
                        </div>
                      </td>

                      <td>
                         <a href="${downloadurl}">
                          <div class="invoice-download-pdf">
                            <img src="{{ asset('img/frontend/file-text-pdf.svg')}}" class="img-fluid" alt="delivery">
                          </div>
                        </a>
                        
                      </td>
                    </tr>
              `);
          });
            } else {
                $('#invoiceDataa').append('<tr><td colspan="6">No invoices available</td></tr>');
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
</script>
@endsection