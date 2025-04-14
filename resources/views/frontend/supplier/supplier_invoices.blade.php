@extends('frontend.layouts.app')
@section('content')
<section class="dashboard dashboardpage">
  <div class="container-fluid px-3 px-xl-4">
    <div class="product-searchpage">
      @include('frontend.includes.sidebar')
      <div class="right-products pt-4 pt-xl-5">

        <div class="orderlist-tabing mt-3 mt-lg-5">
          <div class="user-listtabing">
            <ul class="nav nav-tabs" id="myTab" role="tablist">
              <li class="nav-item" role="presentation">
                <button class="nav-link active" id="purchase_order-tab" data-bs-toggle="tab" data-bs-target="#purchase_order"
                  type="button" role="tab" aria-controls="purchase_order" aria-selected="true">
                  <span>Purchase Orders</span>
                </button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link" id="invoice-tab" data-bs-toggle="tab" data-bs-target="#invoice" type="button"
                  role="tab" aria-controls="invoice" aria-selected="false" class="invoiceTab">
                  <span>Invoices</span>
                </button>
              </li>
            </ul>
          </div>
        </div>



        <div class="user-selectid undeliverd thnb-rmbe">
          <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade show active" id="purchase_order" role="tabpanel"
              aria-labelledby="purchase_order-tab">

              <div class="invoice-billing">
                <h2>Purchase Orders</h2>
                <div id="downloadAllPOs" class="invoice-xls">
                  <img src="{{ asset('img/frontend/down-all.svg') }}" class="img-fluid" alt="download">
                  <h6>Download All</h6>
                </div>

                <div class="invoice-xls" id="downloadSelectedPO">
                  <img src="{{ asset('img/frontend/down-all.svg')}}" class="img-fluid" alt="download">
                  <h6>Download Selected</h6>
                </div>
              </div>
              <div class="product-search">

                <input type="text" class="form-control" id="invoiceSearchInput"
                  placeholder="Search your specific order here">
              </div>


              <div class="table-responsive">
                <table>
                  <thead>
                    <tr>
                      <th></th>
                      <th>PO #</th>
                      <th>Order ID </th>
                      <th>Order date</th>
                      <th> Total price</th>


                    </tr>
                  </thead>
                  <tbody id="purchaseOrderData">
                  </tbody>
                </table>
              </div>
              <div class="pabenation-nexting order-pagenation POPagination">
                <div class="previous-page">
                  <ul id="poPriviousButton">
                    <!-- Previous page link will be dynamically added here -->
                  </ul>
                </div>
                <div class="previous-page list-user-data">
                  <ul id="poPaginationLinks">
                    <!-- Dynamic pagination links will be added here -->
                  </ul>
                </div>
                <div class="previous-page">
                  <ul id="poNextButton">
                    <!-- Next page link will be dynamically added here -->
                  </ul>
                </div>
              </div>
            </div>


            <div class="tab-pane fade" id="invoice" role="tabpanel" aria-labelledby="invoice-tab">

              <div class="invoice-billing">
                <h2>invoice</h2>
                <div class="invoice-xls">
                  <img src="{{ asset('img/frontend/down-all.svg')}}" class="img-fluid" alt="download">
                  <a href="javascript:void(0)" id="downloadAllInvoice"><h6>Download all</h6></a>
                </div>

                <div class="invoice-xls">
                  <img src="{{ asset('img/frontend/down-all.svg')}}" class="img-fluid" alt="download">
                  <a href="javascript:void(0)" id="downloadSelectedInvoice"><h6>Download Selected</h6></a>
                </div>
              </div>
              <div class="product-search">

                <input type="text" class="form-control" id="invoiceSearchInputinvoic"
                  placeholder="Search your specific order here">
              </div>
              <div class="table-responsive">
                <table>
                  <thead>
                    <tr>
                      <th></th>
                      <th>Invoice no.</th>
                      <th>Order ID </th>
                      <th>Invoice Date </th>
                      <th>Total Price </th>
                      <th>Status</th>
                    </tr>
                  </thead>
                  <tbody id="invoiceData">
                  </tbody>
                </table>
              </div>
              <div class="pabenation-nexting order-pagenation InPagination">
                <div class="previous-page">
                  <ul id="inPriviousButton">
                    <!-- Previous page link will be dynamically added here -->
                  </ul>
                </div>
                <div class="previous-page list-user-data">
                  <ul id="inPaginationLinks">
                    <!-- Dynamic pagination links will be added here -->
                  </ul>
                </div>
                <div class="previous-page">
                  <ul id="inNextButton">
                    <!-- Next page link will be dynamically added here -->
                  </ul>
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

              <input type="hidden" id="modalOrderId">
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
  // Function to reset the URL to the default state
  function resetUrl() {
    const defaultUrl = "http://procure.local/supplier/invoices?page=1";
    window.history.pushState({}, '', defaultUrl);
  }

  // Add event listeners to the tabs
  document.getElementById('purchase_order-tab').addEventListener('click', resetUrl);
  document.getElementById('invoice-tab').addEventListener('click', resetUrl);
</script>
<script>
  $(document).ready(function () {
    let isRequestInProgress = false;
    let debounceTimeout;
    const urlParams = new URLSearchParams(window.location.search);
    const page = urlParams.get('page') || 1;
    let orderId = urlParams.get('id') || '';
    if (orderId) $('#invoiceSearchInput').val(orderId);
    if (orderId) $('#invoiceSearchInputinvoic').val(orderId);

    window.history.replaceState(null, null, `?page=${page}${orderId ? `&id=${orderId}` : ''}`);
    
    // Load both orders and invoices simultaneously
    updateContent(page, orderId);

    $('#invoiceSearchInput').on('input', function () {
        clearTimeout(debounceTimeout);
        orderId = $(this).val().trim();
        const page = 1;
        debounceTimeout = setTimeout(() => {
            window.history.pushState(null, null, `?page=${page}${orderId ? `&id=${orderId}` : ''}`);
            updateContent(page, orderId);
        }, 300);
    });
    $('#invoiceSearchInputinvoic').on('input', function () {
        clearTimeout(debounceTimeout);
        orderId = $(this).val().trim();
        const page = 1;
        debounceTimeout = setTimeout(() => {
            window.history.pushState(null, null, `?page=${page}${orderId ? `&id=${orderId}` : ''}`);
            updateContentinvoice(page, orderId);
        }, 300);
    });

    // Handle pagination clicks
    $(document).on('click', '.POPagination a', function (event) {
        event.preventDefault();
        if (isRequestInProgress) return;
        const newPage = $(this).attr('href').split('page=')[1];
        window.history.pushState(null, null, `?page=${newPage}${orderId ? `&id=${orderId}` : ''}`);
        updateContent(newPage, orderId);
    });
    $(document).on('click', '.InPagination a', function (event) {
        event.preventDefault();
        if (isRequestInProgress) return;
        const newPage = $(this).attr('href').split('page=')[1];
        window.history.pushState(null, null, `?page=${newPage}${orderId ? `&id=${orderId}` : ''}`);
        updateContentinvoice(newPage, orderId);
    });

    function updateContent(page, orderId) {
        loadOrders(page, orderId);
    }
    function updateContentinvoice(page, orderId) {
        loadOrdersInvoice(page, orderId);
    }
    $('#invoice-tab').on('click', function () {
        const orderId = null;
        const page = 1;
        loadOrdersInvoice(page, orderId);
    });


    function loadOrders(page, orderId) {
        $.ajax({
            url: "{{ route('frontend.supplier.poDataSupplier') }}",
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
                updateOrderTable(response.poDaata);
                createPagination(response.pagination);
            },
            error: function (xhr) {
                console.error("Error:", xhr.responseText);
                toastr.error("Failed to load orders.");
            }
        });
    }

    function loadOrdersInvoice(page, orderId) {
        $.ajax({
            url: "{{ route('frontend.supplier.invoiceDataSupplier') }}",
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
                updateOrderTableInvoice(response.invoiceData);
                createPaginationInvoice(response.pagination);
            },
            error: function (xhr) {
                console.error("Error:", xhr.responseText);
                toastr.error("Failed to load orders.");
            }
        });
    }

    function updateOrderTable(orderItemsData) {
        $('#purchaseOrderData').empty();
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
                const baseDownloadUrl = "{{ url('supplier/download-purchase-order') }}";
                const downloadurl = `${baseDownloadUrl}/${item.purchase_order_no}`;
                const formattedDate = new Intl.DateTimeFormat('en-GB').format(new Date(item.created_at));
                $('#purchaseOrderData').append(`
                    <tr>
                        <td>
                            <div class="materialcheck-box"> <input class="form-check-input poCheckbox" type="checkbox" value="" data-id="${item.purchase_order_no}"> </div>
                        </td>
                        <td>
                            <div class="username-details invoice-status">
                                <h5>${item.purchase_order_no}</h5>
                            </div>
                        </td>
                        <td>${item.order_id}</td>
                        <td>${formattedDate}</td>
                        <td>£${totalOrderCost}</td>
                        <td>
                            <div class="status-product">
                                <a href="#">Paid</a>
                            </div>
                        </td>
                        <td>
                            <a href="${downloadurl}" style ="display: block;">
                                <div class="invoice-download-pdf"  style = "pointer-events: none;">
                                    <img src="{{ asset('img/frontend/file-text-pdf.svg')}}" class="img-fluid" alt="delivery">
                                </div>
                            </a>
                        </td>
                    </tr>
                `);
            });
        } else {
            $('#purchaseOrderData').append('<tr><td colspan="6">No purchase orders available</td></tr>');
        }
    }

    function updateOrderTableInvoice(orderItemsData) {
        $('#invoiceData').empty();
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
                //const baseDownloadUrl = "{{ url('supplier/download-purchase-order') }}";
                //const downloadurl = `${baseDownloadUrl}/${item.purchase_order_no}`;
                const formattedDate = new Intl.DateTimeFormat('en-GB').format(new Date(item.created_at));

                const invoiceDownloadUrl = item.invoice_url ? `{{ url('supplier/download-invoice') }}/${item.id}` : '#';
                const invoiceDownloadBtn = item.invoice_url ? `
                <a href="${invoiceDownloadUrl}" download style ="display: block;">
                  <div class="invoice-download-pdf" style = "pointer-events: none;">
                    <img src="{{ asset('img/frontend/file-text-pdf.svg')}}" class="img-fluid" alt="Download Invoice">
                  </div>
                </a>
                ` : `<span>No Invoice</span>`;



                $('#invoiceData').append(`
                    <tr>
                        <td>
                          <div class="materialcheck-box">
                            <input class="form-check-input invoice-checkbox" type="checkbox" value="${item.id}">
                          </div>
                        </td>
                        <td>
                            <div class="username-details invoice-status">
                                <h5>${item.id}</h5>
                            </div>
                        </td>
                        <td>${item.order.order_id}</td>
                        <td>${formattedDate}</td>
                        <td>£${item.order.trade_price}</td>
                        <td>
                            <div class="status-product">
                                <a href="#">Paid</a>
                            </div>
                        </td>
                        <td>
                            ${invoiceDownloadBtn}
                        </td>
                        <td>
                          <a class="attach-invoice" data-bs-toggle="modal" href="#invoiceModal" role="button">
                            <div class="invoice-download-pdf" data-order-id="${item.id}">
                              <img src="{{ asset('img/frontend/image_file-upload.png')}}" class="img-fluid" alt="delivery">Attach invoice
                            </div>
                          </a>
                        </td>
                    </tr>
                `);
            });
        } else {
            $('#invoiceData').append('<tr><td colspan="6">No purchase orders available</td></tr>');
        }
    }

    function createPagination(paginationData) {
        const paginationLinks = document.getElementById("poPaginationLinks");
        const previousButton = document.getElementById("poPriviousButton");
        const nextButton = document.getElementById("poNextButton");

        if (!paginationData || paginationData.total_pages <= 1) {
            $('.pabenation-nexting').css('display', 'none');
            return;
        } else {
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

    $(document).on('click', '.invoice-download-pdf', function(e) {
        e.preventDefault(); // Prevents default action if needed
        let orderId = $(this).attr('data-order-id');
        $('#modalOrderId').val(orderId);       
    });

    function createPaginationInvoice(paginationData) {
        const paginationLinks = document.getElementById("inPaginationLinks");
        const previousButton = document.getElementById("inPriviousButton");
        const nextButton = document.getElementById("inNextButton");

        if (!paginationData || paginationData.total_pages <= 1) {
            $('.pabenation-nexting').css('display', 'none');
            return;
        } else {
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


    //Upload supplier invoice

    $('#invoiceForm').on('submit', function (e) {
        e.preventDefault();

        $('.invoice-error').text('');
        let originalOrderId = $('#modalOrderId').val();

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



    $('#downloadSelectedPO').on('click', function () {
    let selectedPOs = [];

    // Collect all selected purchase order IDs
    $('.poCheckbox:checked').each(function () {
        selectedPOs.push($(this).data('id'));
    });

    if (selectedPOs.length === 0) {
        toastr.error('Please select at least one purchase order to download.');
        return;
    }

    // Trigger download for each selected purchase order
    selectedPOs.forEach(function (poId) {
        downloadPO(poId);
    });
});

function downloadPO(poId) {
    $.ajax({
        url: "{{ route('frontend.supplier.downloadSelectedPOs') }}",
        type: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            selectedPOs: [poId] // Send a single PO ID
        },
        xhrFields: {
            responseType: 'blob' // Handle binary data
        },
        beforeSend: function () {
                $(".loderClass").show();
            },
            complete: function () {
                $(".loderClass").hide();
                },
        success: function (response) {
            // Create a blob for the response
            const blob = new Blob([response], { type: 'application/pdf' });

            // Create a temporary download link
            const link = document.createElement('a');
            link.href = window.URL.createObjectURL(blob);
            link.download = `purchase_order_${poId}.pdf`;

            // Append link to body and trigger download
            document.body.appendChild(link);
            link.click();

            // Clean up
            document.body.removeChild(link);
            let checkbox = $(`.poCheckbox[data-id="${poId}"]`);
            if (checkbox.length) {
                checkbox.prop('checked', false); // Uncheck the checkbox
            } else {
                console.warn(`Checkbox with data-id="${poId}" not found.`);
            }
        },
        error: function (xhr) {
            console.error("Error downloading purchase order:", xhr.responseText);
            alert(`Failed to download purchase order ID: ${poId}`);
        }
    });
}


$('#downloadAllPOs').on('click', function () {
    let allPOs = [];

    // Collect all purchase order IDs (checked or not)
    $('.poCheckbox').each(function () {
        allPOs.push($(this).data('id')); // Assuming `data-id` contains the PO ID
    });

    if (allPOs.length === 0) {
        alert('No purchase orders found to download.');
        return;
    }

    // Function to download POs with a delay
    const downloadWithDelay = (poIds, delay) => {
        poIds.forEach((poId, index) => {
            setTimeout(() => {
                downloadPO(poId); // Reuse the existing `downloadPO` function
            }, index * delay);
        });
    };

    // Set a delay of 2 seconds (2000 milliseconds) between each request
    const delayBetweenRequests = 1000;
    downloadWithDelay(allPOs, delayBetweenRequests);
});


});


document.addEventListener("DOMContentLoaded", function () {
    function downloadInvoices(invoiceIds) {
        if (invoiceIds.length === 0) {
            alert("No invoices selected!");
            return;
        }

        // Send request to fetch download URLs
        fetch("{{ url('supplier/download-multiple-invoices') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content")
            },
            body: JSON.stringify({ invoice_ids: invoiceIds })
        })
        .then(response => response.json())
        .then(data => {
            if (data.downloadUrls) {
                data.downloadUrls.forEach(url => {
                    let link = document.createElement("a");
                    link.href = url;
                    link.setAttribute("download", "");
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                });
                document.querySelectorAll(".invoice-checkbox:checked").forEach(checkbox => {
                checkbox.checked = false;
                });


            } else {
                alert("No valid invoices found!");
            }
        })
        .catch(error => console.error("Error:", error));
    }

    // Download All Invoices
    document.getElementById("downloadAllInvoice").addEventListener("click", function () {
        const allInvoiceIds = Array.from(document.querySelectorAll(".invoice-checkbox")).map(checkbox => checkbox.value);
        downloadInvoices(allInvoiceIds);
    });

    // Download Selected Invoices
    document.getElementById("downloadSelectedInvoice").addEventListener("click", function () {
        const selectedInvoiceIds = Array.from(document.querySelectorAll(".invoice-checkbox:checked")).map(checkbox => checkbox.value);
        downloadInvoices(selectedInvoiceIds);
    });
});




</script>
@endsection