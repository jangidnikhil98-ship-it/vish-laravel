@extends('frontend.layouts.app')
@section('content')

@php
$fabricTypes = \App\Models\Products::pluck('fabric_type');
@endphp

<section class="dashboard dashboardpage">
  <div class="container-fluid px-3 px-xl-4">
    <div class="product-searchpage">
      @include('frontend.includes.sidebar')
      <div class="right-products pt-4 pt-xl-5">
        <div class="user-selectid byu">
          <div class="row">
            <div class="col-md-6">
              <div class="request-market">
                <h2>Marketplace requests</h2>
                <span>
                  <h6> Filter </h6><img src="{{ asset('img/frontend/setup-preferences-filter.svg')}}" class="img-fluid" alt="filter">
                </span>
              </div>
              <div class="table-responsive">
                <table>
                  <thead>
                    <tr>
                      <th>Name</th>
                      <th>#</th>
                      <th>Material</th>
                      <th>Requested</th>
                      <th>Status</th>

                    </tr>
                  </thead>
                  <tbody id='requestTable'>



                  </tbody>
                </table>
              </div>
            </div>

            <div class="col-md-6">
              <!--<div class="cr-mapbuyer">
                <img src="{{ asset('img/frontend/product-map.png')}}" class="img-fluid" alt="map">
                <div class="search-materail-supplyer">
                  <div class="search-filter-supplyer">
                    <div class="categry-locationdata">
                      <img src="{{ asset('img/frontend/search-lg-solid.svg')}}" class="img-fluid" alt="search">
                      <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp"
                        placeholder="Search material by name, category, location">
                    </div>
                    <div class="spd-boatmice">
                      <img src="{{ asset('img/frontend/setup-preferences-filter.svg')}}" class="img-fluid" alt="filter">
                      <img src="{{ asset('img/frontend/setup-preferences-filter.svg')}}" class="img-fluid" alt="filter">
                    </div>
                  </div>
                  <div class="filter-mapsupplyer">
                    <span>
                      <h6> Filter </h6> <img src="{{ asset('img/frontend/setup-preferences-filter.svg')}}" class="img-fluid" alt="filter">
                    </span>
                  </div>
                </div>
              </div>-->
              <div class="map-product">
                <div id="map" style="height: 100vh; width: 100%;"></div>
              </div>
            </div>
          </div>

            <div class="pabenation-nexting order-pagenation pagination">
            <div class="previous-page">
                <ul id="priviousButton">
                </ul>
            </div>
            <div class="previous-page list-user-data">
                <ul id="paginationLinks">
                </ul>
            </div>
            <div class="previous-page">
                <ul id="nextButton">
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
</section>

<script>

    $(document).ready(async function() {
        const urlParams = new URLSearchParams(window.location.search);
        let page = urlParams.get('page') || 1;
        loadRequest(page);
        initMap([]);

         // Handle pagination click
        $(document).on('click', '.pagination a', function (event) {
            event.preventDefault();

            const newPage = $(this).attr('href').split('page=')[1];
            window.history.pushState(null, null, `?page=${newPage}`);
            loadRequest(newPage);
        });

        $(document).on('click', '.requestDetail', function (event) {
            let requestId = $(this).attr('data-id');

            let routeUrl = "{{ route('frontend.supplier.marketplaceRequestDetail') }}?request_id=" + requestId;
            window.location.href = routeUrl;

        });

        function loadRequest(page) {
            $.ajax({
                url: '{{ route("frontend.supplier.marketplaceRequestsData") }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    page: page
                },
                beforeSend: function() {
                    $(".loderClass").show();
                },
                complete: function() {
                    $(".loderClass").hide();
                },
                success: function(response) {
                    $('#requestTable').html('');
                    if (response.status) {
                        $('.pagination').show();
                        requestTable(response.requests);

                        if (response.pagination) {
                            createPagination(response.pagination);
                        }
                    } else {
                        $('.pagination').hide();
                        toastr.error('No request found.');
                        $('#requestTable').append('<tr><td class="name" colspan="5">No request found.</td></tr>');
                        $(".loderClass").hide();
                    }
                },
                error: function(xhr) {
                    console.error("Error:", xhr.responseText);
                    toastr.error("Failed to load orders.");
                }
            });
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



        function requestTable(request) {
            var storageBaseUrl = "{{ asset('storage/requests') }}";
            let tableRow = '';
            let productMap = [];

            if (request.length === 0) {
                document.getElementById('requestTable').innerHTML = '<tr><td class="name">No request found.</td></tr>';
                return;
            }

            for (const item of request) {
                let imageSrc = item.image ? `${storageBaseUrl}/${item.image}` : '/img/frontend/parod-1.png';

                let status = item.request_offers.length > 0 ? item.request_offers[0].status : item.status;

                if (item.region_latlng) {
                    try {
                        let cityLocation = JSON.parse(item.region_latlng);
                        if (cityLocation.lat && cityLocation.lng) {
                            productMap.push({
                                lat: cityLocation.lat,
                                lng: cityLocation.lng,
                                title: item.material_stage,
                                type: item.material_type,
                                qty: 200,
                            });
                        }
                    } catch (e) {
                        console.error("Invalid JSON in region_latlng:", e);
                    }
                }

                tableRow += `
                <tr data-id="${item.id}" class="requestDetail">
                    <td class="name">
                        <div class="branded">
                            <img src="${imageSrc}" class="img-fluid" alt="${item.material_type}">
                            <h6>${item.material_type}</h6>
                        </div>
                    </td>
                    <td>#${item.id}</td>
                    <td>${item.material_stage}</td>
                    <td>${item.weight} Kg</td>
                    <td style="color: rgba(4, 85, 68, 1);">${status}</td>
                </tr>`;
            }

            document.getElementById('requestTable').innerHTML = tableRow;

            if (productMap.length > 0) {
                initMap(productMap);
            }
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
                    map.setZoom(10);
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
                            <p class="info-window-value">${location.qty} kg</p>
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

        function fetchLatLong(region) {
            return new Promise((resolve, reject) => {
                $.ajax({
                    url: "/get-latlong",
                    method: "GET",
                    data: { country: region },
                    beforeSend: function() {
                        $(".loderClass").show();
                    },
                    complete: function() {
                        $(".loderClass").hide();
                    },
                    success: function(response) {
                        resolve(response); // Resolve the Promise with the response data
                    },
                    error: function(error) {
                        console.error("Error fetching lat/long:", error);
                        reject(error); // Reject the Promise in case of an error
                    }
                });
            });
        }

    });


</script>

@endsection

