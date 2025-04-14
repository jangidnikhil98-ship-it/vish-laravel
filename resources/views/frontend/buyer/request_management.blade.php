@extends('frontend.layouts.app')
@section('content')

<section class="dashboard">
  <div class="container-fluid px-3 px-xl-4">
    <div class="product-searchpage">
      @include('frontend.includes.sidebar')

      <div class="right-products pt-4 pt-xl-5">
        <div class="cric-market">
          <div class="cricualr-menu market-filter">
            <div class="cric">
              <div class="d-flex align-items-center mkty">
                <h3 class="mb-0 ms-2">Requests to marketplace</h3>

                <a href="{{ route('frontend.buyer.createRequest') }}" class="white-btn me-2 py-1 for-modalFilters">CREATE REQUEST &nbsp; <img src="{{ asset('img/frontend/circle-plus.svg')}}" alt="plus" class="img-fluid"></a>
              </div>
              <p class="pt-4">This area of the platform is where you can create, view, and monitor the progress of all
                your material requests.</p>

            </div>
            <div class="head-button-line">
              <a href="javascript:void(0)" class="white-btn py-1 for-modalFilters " data-bs-toggle="modal"
                data-bs-target="#filtersModal">All requests</a>
              <div class="cric-icon">
                {{-- <a href="javascript:void(0)"><img src="{{ asset('img/frontend/upd.svg')}}" class="img-fluid brdr-link me-0"
                    alt="upd"></a> --}}
                    <a href="javascript:void(0)" class="gridview" id="gridViewButton">
                      <img src="{{ asset('img/frontend/menu-1.svg') }}" class="img-fluid" alt="upd">
                    </a>
  
                    <a href="javascript:void(0)" class="rowview" id="listViewButton"><img
                        src="{{ asset('img/frontend/dash-s.svg')}}" class="img-fluid" alt="upd"></a>
                    <a href="javascript:void(0)" class="locationview" id="locationViewButton"><img
                        src="{{ asset('img/frontend/location.svg')}}" class="img-fluid" alt="upd"></a>
              </div>
            </div>
          </div>
        </div>

        @if(!$requests || count($requests) == 0)

        @else
        <div class="latest-requestmanagement">
          <div class="user-listtabing-request">
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="pending-request" data-bs-toggle="tab" data-bs-target="#pending" type="button"
                    role="tab" aria-controls="pending" aria-selected="true"><span>Pending</span></button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="approved-request" data-bs-toggle="tab" data-bs-target="#approved" type="button"
                    role="tab" aria-controls="approved" aria-selected="false"><span>Approved</span></button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="active-request" data-bs-toggle="tab" data-bs-target="#active" type="button"
                    role="tab" aria-controls="active" aria-selected="false"><span>Active</span></button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="shippement-request" data-bs-toggle="tab" data-bs-target="#shippement" type="button"
                    role="tab" aria-controls="shippement" aria-selected="false"><span>In Shipment</span></button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="shipped-request" data-bs-toggle="tab" data-bs-target="#shipped" type="button"
                    role="tab" aria-controls="shipped" aria-selected="false"><span>Shipped</span></button>
                </li>
              </ul>

          </div>

          <div class="search-yourspecicorder">
            <div class="search-filterbuyer">
              <div class="product-search">
                <input type="text" class="form-control" id="requestSearchInput"
                  placeholder="Search your specific request here">
                <span><img src="{{ asset('img/frontend/searchblck.svg')}}" class="img-fluid" alt="search"></span>
              </div>
            </div>

            {{-- <div class="filt-request">
              <img src="{{ asset('img/frontend/filter-vector.svg')}}" alt="filter" class="img-fluid">
              <span>Filter</span>

            </div>
            <div class="search-filterbuyer-request">
              <div class="product-search">
                <input type="text" class="form-control" id="exampleInputPassword1" placeholder="Request ID"
                  style="padding-left:15px">
              </div>
            </div> --}}
          </div>
        </div>


        <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade show active" id="pending" role="tabpanel" aria-labelledby="pending-request">
              <div class="product-box d-productbox">
                <div class="lising-product" id="pendingRequestBody">
                </div>
              </div>
            </div>

            <div class="tab-pane fade" id="approved" role="tabpanel" aria-labelledby="approved-request">
              <div class="product-box d-productbox">
                <div class="lising-product" id="approvedRequestBody">
                </div>
              </div>
            </div>

            <div class="tab-pane fade" id="active" role="tabpanel" aria-labelledby="active-request">
              <div class="product-box d-productbox">
                <div class="lising-product" id="activeRequestBody">
                </div>
              </div>
            </div>

            <div class="tab-pane fade" id="shippement" role="tabpanel" aria-labelledby="shippement-request">
              <div class="product-box d-productbox">
                <div class="lising-product" id="shippementRequestBody">
                </div>
              </div>
            </div>

            <div class="tab-pane fade" id="shipped" role="tabpanel" aria-labelledby="shipped-request">
              <div class="product-box d-productbox">
                <div class="lising-product" id="shippedRequestBody">
                </div>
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

        @endif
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
    let currentViewMode = urlParams.get('view') || 'list'; // Initialize from URL or default to 'list'
    setActiveViewStyles(currentViewMode);
    let tabId = urlParams.get('tab') || $('.nav-link').first().attr('id');
    const page = urlParams.get('page') || 1;
    let requestId = urlParams.get('request-id') || '';
    
    if (requestId) {
        $('#requestSearchInput').val(requestId);
    }

    // Initialize URL with all parameters including view mode
    if (tabId) {
        window.history.replaceState(null, null, 
            `?tab=${tabId}&page=${page}&view=${currentViewMode}${requestId ? `&request-id=${requestId}` : ''}`);
        $('#' + tabId).tab('show');
    } else {
        tabId = '';
    }

    // Set the initial active view button based on currentViewMode
    $(`#${currentViewMode}ViewButton`).addClass('active').siblings().removeClass('active');

    loadRequests(tabId, page, requestId);

    $('#requestSearchInput').on('input', function() {
        clearTimeout(debounceTimeout);
        requestId = $(this).val().trim();
        const activeTab = $('.nav-link.active').attr('id');
        const page = 1;

        debounceTimeout = setTimeout(() => {
            window.history.pushState(null, null, 
                `?tab=${activeTab}&page=${page}&view=${currentViewMode}${requestId ? `&request-id=${requestId}` : ''}`);
            updateContent(activeTab, page, requestId);
        }, 300);
    });

    $(document).on('click', '.nav-link', function() {
        if (isRequestInProgress) return;
        const newTabId = $(this).attr('id');
        requestId = '';
        $('#requestSearchInput').val(null);
        window.history.pushState(null, null, 
            `?tab=${newTabId}&page=1&view=${currentViewMode}`);
        updateContent(newTabId, 1, requestId);
    });

    $(document).on('click', '.pagination a', function(event) {
        event.preventDefault();
        if (isRequestInProgress) return;

        const newPage = $(this).attr('href').split('page=')[1];
        const activeTab = $('.nav-link.active').attr('id');
        window.history.pushState(null, null, 
            `?tab=${activeTab}&page=${newPage}&view=${currentViewMode}${requestId ? `&request-id=${requestId}` : ''}`);
        updateContent(activeTab, newPage, requestId);
    });

    // View mode buttons
// View mode buttons - modified to use current page from URL
// Function to update view classes for all tabs
function updateViewClasses(viewMode) {
    const tabContainers = [
        'pendingRequestBody',
        'approvedRequestBody', 
        'activeRequestBody',
        'shippementRequestBody',
        'shippedRequestBody'
    ];
    
    tabContainers.forEach(containerId => {
        const $container = $('#' + containerId);
        // Clear all view classes first
        $container.removeClass('lising-product row');
        
        // Add appropriate classes based on view mode
        if (viewMode === 'list') {
            $container.addClass('lising-product');
        } else {
            // For both grid and location views, use row class
            $container.addClass('row');
        }
    });
}
function setActiveViewStyles(viewMode) {
    // Reset all buttons first
    $('#locationViewButton, #listViewButton, #gridViewButton').css('filter', '');
    
    // Apply styles based on current view mode
    switch(viewMode) {
        case 'grid':
            $('#gridViewButton').css('filter', 'invert(40%) sepia(100%) saturate(300%) hue-rotate(-20deg) brightness(90%)');
            $('#listViewButton').css('filter', 'invert(84%) sepia(8%) saturate(5%) hue-rotate(5deg) brightness(90%) contrast(90%)');
            break;
        case 'list':
            $('#listViewButton').css('filter', 'invert(40%) sepia(100%) saturate(300%) hue-rotate(-20deg) brightness(90%)');
            $('#gridViewButton').css('filter', 'invert(84%) sepia(8%) saturate(5%) hue-rotate(5deg) brightness(90%) contrast(90%)');
            break;
        case 'location':
            $('#locationViewButton').css('filter', 'invert(40%) sepia(100%) saturate(300%) hue-rotate(-20deg) brightness(90%)');
            $('#listViewButton').css('filter', 'invert(84%) sepia(8%) saturate(5%) hue-rotate(5deg) brightness(90%) contrast(90%)');
            break;
    }
}

// View mode buttons
$('#gridViewButton').on('click', function() {
    if (currentViewMode !== 'grid') {
        currentViewMode = 'grid';
        $(this).addClass('active').siblings().removeClass('active');
        const activeTab = $('.nav-link.active').attr('id');
        const currentUrlParams = new URLSearchParams(window.location.search);
        const page = currentUrlParams.get('page') || 1;
        setActiveViewStyles('grid');
        
        // Update classes for all tabs
        updateViewClasses('grid');
        
        window.history.pushState(null, null, 
            `?tab=${activeTab}&page=${page}&view=${currentViewMode}${requestId ? `&request-id=${requestId}` : ''}`);
        updateContent(activeTab, page, requestId);
    }
});

$('#listViewButton').on('click', function() {
    if (currentViewMode !== 'list') {
        currentViewMode = 'list';
        $(this).addClass('active').siblings().removeClass('active');
        const activeTab = $('.nav-link.active').attr('id');
        const currentUrlParams = new URLSearchParams(window.location.search);
        const page = currentUrlParams.get('page') || 1;
        setActiveViewStyles('list');
        
        // Update classes for all tabs
        updateViewClasses('list');
        
        window.history.pushState(null, null, 
            `?tab=${activeTab}&page=${page}&view=${currentViewMode}${requestId ? `&request-id=${requestId}` : ''}`);
        updateContent(activeTab, page, requestId);
    }
});

$('#locationViewButton').on('click', function() {
    if (currentViewMode !== 'location') {
        currentViewMode = 'location';
        $(this).addClass('active').siblings().removeClass('active');
        const activeTab = $('.nav-link.active').attr('id');
        const currentUrlParams = new URLSearchParams(window.location.search);
        const page = currentUrlParams.get('page') || 1;
        setActiveViewStyles('location');  
        
        // Update classes for all tabs (using row class same as grid)
        updateViewClasses('location');
        
        window.history.pushState(null, null, 
            `?tab=${activeTab}&page=${page}&view=${currentViewMode}${requestId ? `&request-id=${requestId}` : ''}`);
        updateContent(activeTab, page, requestId);
    }
});

// Also update the initial load to respect the current view mode
function updateContent(tabId, page, requestId) {
    // Update the URL with all parameters including view mode
    window.history.pushState(null, null, 
        `?tab=${tabId}&page=${page}&view=${currentViewMode}${requestId ? `&request-id=${requestId}` : ''}`);
    
    // Ensure correct classes are set for all tabs before loading content
    updateViewClasses(currentViewMode);
    
    loadRequests(tabId, page, requestId);
}

    function updateContent(tabId, page, requestId) {
        // Update the URL with all parameters including view mode
        window.history.pushState(null, null, 
            `?tab=${tabId}&page=${page}&view=${currentViewMode}${requestId ? `&request-id=${requestId}` : ''}`);
        loadRequests(tabId, page, requestId);
    }
 

  function loadRequests(tabId, page ,requestId) {
      $.ajax({
          url: "{{ route('frontend.buyer.marketplaceRequestData') }}",
          type: "POST",
          data: {
              _token: "{{ csrf_token() }}",
              tabId: tabId,
              page: page,
              requestId: requestId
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
            const containerId = tabId.toLowerCase() + 'RequestBody';
              // Update the order list and pagination
              updateRequestData(response.requests,response.tbody);
              createPagination(response.pagination);
              updateTabCounts(response.counts);
              updateViewClasses(currentViewMode);
          },
          error: function (xhr) {
              console.error("Error:", xhr.responseText);
              toastr.error("Failed to load requests.");
          }
      });
  }

  function updateTabCounts(tabCounts) {

    if (!tabCounts) return;

      // Update each tab with the count provided
      if (tabCounts.Pending !== undefined) {
          $('#pending-request span').text(`Pending ${tabCounts.Pending}`);
      }
      if (tabCounts.Approved !== undefined) {
          $('#approved-request span').text(`Approved ${tabCounts.Approved}`);
      }
      if (tabCounts['Active'] !== undefined) {
          $('#active-request span').text(`Active ${tabCounts['Active']}`);
      }
      if (tabCounts.InShippement !== undefined) {
          $('#shippement-request span').text(`In Shipment ${tabCounts.InShippement}`);
      }
      if (tabCounts.Shipped !== undefined) {
          $('#shipped-request span').text(`Shipped ${tabCounts.Shipped}`);
      }

  }
  function updateRequestData(RequestData, tabId) {
    var BaseUrl = "{{ asset('') }}";
    const requestContainer = $(tabId);
    if (!requestContainer.length) {
        console.error('Container not found for:', tabId);
        return;
    }
    requestContainer.empty();
    
    if (RequestData && Array.isArray(RequestData) && RequestData.length > 0) {
        let locationBox =false;
        let productHtml = '';
        let mapHtml='';
        let productMap = [];
        RequestData.forEach(item => {
            let imageSrc = item.image ? `${BaseUrl}storage/requests/${item.image}` : `${BaseUrl}img/frontend/parod-1.png`;
            
           
            
            if (currentViewMode === 'list') {
              locationBox =false;
                productHtml += `
                    <div class="lp-col">
                        <div class="prod-img">
                            <a href="{{ route('frontend.buyer.marketplaceRequestDetail') }}?id=${item.id}">
                            <img src="${ imageSrc}" class="img-fluid" alt="${item.image || 'Default Product'}">
                        </a>
                        </div>
                        <div class="product-content">
                        <h2><a href="{{ route('frontend.buyer.marketplaceRequestDetail') }}?id=${item.id}">${item.material_type}</a></h2>
                    </div>
                        <div class="product-price">
                            <div class="roduct-price-kg">
                                <span>PRICE </span>
                                <h6>£ ${item.price_recommendation}/kg</h6>
                            </div>
                            <div class="roduct-price-kg">
                                <span>Requested </span>
                                <h6>${item.weight} kg</h6>
                            </div>
                        </div>
                    </div>
                `;
            } else if (currentViewMode === 'grid') { 
              locationBox =false;
                productHtml += `
                    <div class="col-md-12 col-lg-12 col-xl-6 mb-2">
                        <div class="gridview-product">
                            <div class="gridview-product-img">
                               <a href="{{ route('frontend.buyer.marketplaceRequestDetail') }}?id=${item.id}">
                            <img src="${ imageSrc}" class="img-fluid" alt="${item.image || 'Default Product'}">
                        </a>
                            </div>
                            <div class="gvp-text">
                                <div class="gridview-product-content">
                                    <a href="{{ route('frontend.buyer.marketplaceRequestDetail') }}?id=${item.id}"><h2>${item.material_type}</h2></a>
                                </div>
                                <div class="product-price">
                                    <div class="roduct-price-kg">
                                        <span>PRICE </span>
                                        <h6>£ ${item.price_recommendation}/kg</h6>
                                    </div>
                                    <div class="roduct-price-kg">
                                        <span>Requested </span>
                                        <h6>${item.weight} kg</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            } else if(currentViewMode === 'location'){
              let cityLocation = JSON.parse(item.region_latlng);
                if (cityLocation && Object.keys(cityLocation).length > 0) {
                    productMap.push({
                        lat: cityLocation.lat,
                        lng: cityLocation.lng,
                        title: item.company_name,
                        type: item.material_type,
                        qyt: item.weight,
                    });
                }
              locationBox =true;
              productHtml += `
                    <div class="col-md-4">
                        <div class="lp-col mb-0">
                            <div class="prod-img">
                               <a href="{{ route('frontend.buyer.marketplaceRequestDetail') }}?id=${item.id}">
                            <img src="${ imageSrc}" class="img-fluid" alt="${item.image || 'Default Product'}">
                            </a>
                            </div>
                            <div class="product-content">
                               <h2><a href="{{ route('frontend.buyer.marketplaceRequestDetail') }}?id=${item.id}">${item.material_type}</a></h2>
                            </div>
                            <div class="product-price">
                                <div class="roduct-price-kg">
                                   <span>PRICE </span>
                                    <h6>£ ${item.price_recommendation}/kg</h6>
                                </div>
                                <div class="roduct-price-kg">
                                    <span>Requested </span>
                                    <h6>${item.weight} kg</h6>
                                </div>
                            </div>
                            <div class="color-picker" style="background-color:red;">
                            </div>
                        </div>
                    </div>
                     `;
            }
           
        });
        if (locationBox) {
        mapHtml = `
            <div class="col-md-6">
              <div class="row">
                ${productHtml}
                </div>
            </div>
            <div class="col-md-6 suri">
                <div class="map-product">
                    <div id="map" style="height: 100vh; width: 100%;"></div>
                </div>
            </div>
        `;
        requestContainer.append(mapHtml);
        initMap(productMap);
    } else {
        requestContainer.append(productHtml);
    }
    } else {
        requestContainer.append('<p>No requests available</p>');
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

  

    function initMap(locations) {
      const mapOptions = {
          center: { lat: 51.5074, lng: -0.1278 },
          zoom: 6,
          styles: [
              {
                  "elementType": "geometry",
                  "stylers": [{ "color": "#f5f5f5" }]
              },
              {
                  "elementType": "labels.icon",
                  "stylers": [{ "visibility": "off" }]
              },
              {
                  "elementType": "labels.text.fill",
                  "stylers": [{ "color": "#616161" }]
              },
              {
                  "elementType": "labels.text.stroke",
                  "stylers": [{ "color": "#f5f5f5" }]
              },
              {
                  "featureType": "road",
                  "elementType": "geometry",
                  "stylers": [{ "color": "#ffffff" }]
              },
              {
                  "featureType": "road.local",
                  "elementType": "labels.text.fill",
                  "stylers": [{ "color": "#9e9e9e" }]
              },
          ],
      };

      const map = new google.maps.Map(document.getElementById("map"), mapOptions);

      let MarkerIcon = "{{ asset('img/frontend/map-marker.svg') }}";
      let ReCenterIcon = "{{ asset('img/frontend/recenter-map.svg') }}";

      const centerControlDiv = document.createElement("div");
        const centerControl = document.createElement("button");
        centerControl.innerHTML = '<img src="'+ReCenterIcon+'"" width="50px">';
        centerControl.style.backgroundColor = "#fff";
        centerControl.style.border = "2px solid #ccc";
        centerControl.style.borderRadius = "3px";
        centerControl.style.margin = "10px";
        centerControl.style.padding = "15px";
        centerControl.style.cursor = "pointer";
        centerControl.style.boxShadow = "0 2px 6px rgba(0,0,0,0.3)";
        centerControl.title = "Click to recenter the map";

        centerControlDiv.appendChild(centerControl);

        map.controls[google.maps.ControlPosition.BOTTOM_LEFT].push(centerControlDiv);

        centerControl.addEventListener("click", () => {
            map.setCenter({ lat: 51.5074, lng: -0.1278 });
            map.setZoom(6);
        });

      locations.forEach((location) => {
          const marker = new google.maps.Marker({
              position: { lat: location.lat, lng: location.lng },
              map: map,
              title: location.title,
              icon: {
                  url: MarkerIcon,
                  scaledSize: new google.maps.Size(100, 100),
              },
          });

        const infoWindowContent = `
            <div class="info-window-marker">
                <div class="info-window-section">
                    <p class="info-window-label">Material Type</p>
                    <p class="info-window-value">${location.type}</p>
                </div>

                <div class="info-window-section">
                    <p class="info-window-label">QTY</p>
                    <p class="info-window-value">${location.qyt} m</p>
                </div>
            </div>
            `;

          const infoWindow = new google.maps.InfoWindow({
              content: infoWindowContent,
          });

          marker.addListener("click", () => {
              infoWindow.open(map, marker);
          });
      });
    }
    });

</script>
@endsection
