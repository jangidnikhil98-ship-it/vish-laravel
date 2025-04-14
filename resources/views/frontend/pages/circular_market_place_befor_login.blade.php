@extends('frontend.layouts.outer')
@section('content')
<section class="dashboard" id="rowviewselection">
  <div class="container-fluid px-3 px-xl-4">
    <div class="cric-market">
      <div class="cricualr-menu">
        <div class="cric">
          <h3>Circular marketplace</h3>
          <p>Be sustainable by using our premium, verified circular materials, sold at a low-cost.</p>
        </div>
        <div class="cric-icon">
          <a href="javascript:void(0)" class="search-expend searchButton"><img
              src="{{ asset('img/frontend/searchblck.svg')}}" class="img-fluid" alt="upd"> <span>Search</span></a>
          <div class="product-search searchdiv" style="display: none;">

            <input type="text" class="form-control" id="searchInput" placeholder="Search product">
            <div class="input-container search-input-container">
              <img src="{{ asset('img/frontend/search-p.svg')}}" class="search-icon" alt="search" id="search_icon">
            </div>
          </div>

          <div class="fully-doctor">
            <a href="javascript:void(0)" id="sortbyTopmenu"><img src="{{ asset('img/frontend/upd.svg')}}"
                class="img-fluid brdr-link me-0" alt="upd"></a>
            <a href="javascript:void(0)" class="gridview" id="gridViewButton">
              <img src="{{ asset('img/frontend/menu-1.svg') }}" class="img-fluid" alt="upd">
            </a>

            <a href="javascript:void(0)" class="rowview" id="listViewButton"><img
                src="{{ asset('img/frontend/dash-s.svg')}}" class="img-fluid" alt="upd"></a>
            <a href="javascript:void(0)" class="locationview" id="locationViewButton"><img
                src="{{ asset('img/frontend/location.svg')}}" class="img-fluid" alt="upd"></a>
            <div class="sortedby-lowtohigh sort-close">
              <h6>Sort by:</h6>
              <ul>
                <li class="active"><a href="javascript:void(0)" class="locationsortBy">Materials by A-Z</a></li>
                <li><a href="javascript:void(0)" class="locationsortBy">Materials by Z-A</a></li>
                <li><a href="javascript:void(0)" class="locationsortBy">Price Lowest to Highest </a></li>
                <li><a href="javascript:void(0)" class="locationsortBy">Price Highest to Lowest </a></li>
                <li><a href="javascript:void(0)" class="locationsortBy">Most Popular</a></li>
                <li><a href="javascript:void(0)" class="locationsortBy">Oldest to Newest</a></li>
                <li><a href="javascript:void(0)" class="locationsortBy">Newest to Oldest</a></li>
                <li><a href="javascript:void(0)" class="locationsortBy">Carbon Footprint Highest to Lowest</a></li>
                <li><a href="javascript:void(0)" class="locationsortBy">Carbon Footprint Lowest to Highest</a></li>
              </ul>
            </div>
          </div>

        </div>
      </div>
      <div class="items-perpage">
        <div class="items-per-page">
          <label for="items">Items per page:</label>

        </div>
        <div class="custom-dropdown">
          <select id="items" class="dropdown">
            <option value="24" selected>24</option>
            <option value="36">36</option>
            <option value="48">48</option>
            <option value="60">60</option>
          </select>
          <span class="custom-arrow"></span>
        </div>
        <p id='itemCountText'>1–20 of 2007 items</p>
      </div>
    </div>
    <div class="clear-filter" id="listviewdiv">

      <div class="filter-products">


        <div class="product-box pro-box-wLogin outer-circular">
          <div class="lising-product">
            @if ($products->count()>0)
            @foreach($products as $product)
            <div class="lp-col" id="orderListContainer">
              <div class="prod-img">
                <a href="{{ route('frontend.page.productDetailWithoutLogin', $product->id) }}">
                  @if($product->productImage->count() > 0)
                  <img src="{{ asset('storage/productMediaLibrary/' . $product->productImage[0]['image_url']) }}"
                    class="img-fluid" alt="product">
                  @else
                  <img src="{{ asset('img/frontend/parod-1.png') }}" class="img-fluid"
                    alt="{{ $product->product_name }}">
                  @endif
                </a>
                <a href="#" class="favoriteProduct" productId="{{ $product->id }}"><span>
                    <i class="fa-regular fa-heart"></i></span></a>

              </div>
              <div class="product-content">
                <h2><a href="{{ route('frontend.page.productDetailWithoutLogin', $product->id) }}">{{
                      Str::limit($product->product_name, 20, '...')
                    }}</a></h2>
              </div>
              <div class="product-price">
                <div class="roduct-price-kg">
                  <span>PRICE</span>
                  <h6>£{{ $product->price }} /m</h6>
                </div>
                <div class="roduct-price-kg">
                  <span>Available</span>
                  <h6>{{ number_format($product->stock_quantity) }} m</h6>
                </div>
              </div>
              <div class="color-picker" style="background-color:{{$product->colour}};">

              </div>
            </div>
            @endforeach
            @endif
          </div>


        </div>
      </div>
    </div>



    <div class="row mb-4 gridViewdiv" id="gridViewdiv" style="display: none;">
      @if ($products->count()>0)
      @foreach($products as $product)
      <div class="col-md-12 col-lg-12 col-xl-6 mb-2">
        <div class="gridview-product">
          <div class="gridview-product-img">
            <i class="fa-regular fa-heart"></i>
            @if($product->productImage->count() > 0)
            <img src="{{ asset('storage/productMediaLibrary/' . $product->productImage[0]['image_url']) }}"
              class="img-fluid" alt="product">
            @else
            <img src="{{ asset('img/frontend/parod-1.png') }}" class="img-fluid" alt="{{ $product->product_name }}">
            @endif
          </div>
          <div class="gvp-text">
            <div class="gridview-product-content">
              <h2>{{  Str::limit($product->product_name, 20, '...')}}</h2>
            </div>
            <div class="color-picker" style="background-color:{{$product->colour}};">
            </div>
            <div class="product-price">
              <div class="roduct-price-kg">
                <span>PRICE </span>
                <h6>£{{$product->price}} /m</h6>
              </div>
              <div class="roduct-price-kg">
                <span>Available </span>
                <h6>{{ number_format($product->stock_quantity) }} m</h6>
              </div>
            </div>
          </div>
        </div>
      </div>
      @endforeach
      @endif
    </div>





    <div class=" pt-0 pt-xl-0" id="locationviewdiv" style="display: none;">
      <div class="row g-3">
        <div class="col-md-8 order-md-1 order-sm-2">
          <div class="row g-3 gridlocationView">



            @if ($products->count()>0)
            @foreach($products as $product)
            <div class="lp-col" id="orderListContainer">
              <div class="prod-img">
                <a href="{{ route('frontend.buyer.buyerProductDetails', $product->id) }}">
                  @if($product->productImage->count() > 0)
                  <img src="{{ asset('storage/productMediaLibrary/' . $product->productImage[0]['image_url']) }}"
                    class="img-fluid" alt="product">
                  @else
                  <img src="{{ asset('img/frontend/parod-1.png') }}" class="img-fluid" alt="{{ $product->product_name }}">
                  @endif
                </a>
                <a href="#" class="favoriteProduct" productId="{{ $product->id }}"><span></span></a>
              </div>
              <div class="product-content">
                <h2><a href="{{ route('frontend.buyer.buyerProductDetails', $product->id) }}">{{  Str::limit($product->product_name, 20, '...')
                    }}</a></h2>
              </div>
              <div class="product-price">
                <div class="roduct-price-kg">
                  <span>PRICE</span>
                  <h6>£{{ $product->price }} /m</h6>
                </div>
                <div class="roduct-price-kg">
                  <span>Available</span>
                  <h6>{{ number_format($product->stock_quantity) }} m</h6>
                </div>
              </div>
            </div>
            @endforeach
            @endif

          </div>
        </div>

        <div class="col-md-4 order-md-2 order-sm-1">
          <div class="map-product">
            <div id="map" style="height: 100vh; width: 100%;"></div>
          </div>
        </div>
      </div>

    </div>
    <div class="pabenation-nexting order-pagenation pagination">
      <div class="previous-page">
        <ul class="priviousButton">
          <!-- Previous page link will be dynamically added here -->
        </ul>
      </div>
      <div class="previous-page list-user-data">
        <ul class="paginationLinks">
          <!-- Dynamic pagination links will be added here -->
        </ul>
      </div>
      <div class="previous-page">
        <ul class="nextButton">
          <!-- Next page link will be dynamically added here -->
        </ul>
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

<section class="access-login">
  <div class="modal fade" id="exampleModalToggle" aria-hidden="true" aria-labelledby="exampleModalToggleLabel"
    tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="product-modal">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><img
                src="{{ asset('img/frontend/close-cross.svg')}}" alt=""></button>
          </div>
          <div class="modal-body">
            <h2>Access ProcureCircular</h2>
            <p>To enjoy all the features of ProcureCircular, please log in or create an account. Logging in ensures a
              seamless and personalised shopping experience.</p>
            <div class="login-ss">
              <a href="{{route('frontend.auth.loginForm')}}" class="log">Log In</a>
              <a href="{{route('frontend.auth.registration')}}" class="sign">Sign up</a>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</section>


@include('frontend.includes.footer')

<script src="https://maps.googleapis.com/maps/api/js?key=<?php echo env('GOOGLE_MAP_API_KEY') ?>" defer></script>
<script>
  $(document).ready(function () {

  // Toggle filter menu visibility on sortbyTopmenu button click
  $("#sortbyTopmenu").on("click", function (e) {
    e.stopPropagation();
    let sortedDiv = $(".sortedby-lowtohigh");

    if (sortedDiv.hasClass("sort-close")) {
      sortedDiv.removeClass("sort-close").addClass("sort-open");
    } else {
      sortedDiv.removeClass("sort-open").addClass("sort-close");
    }
  });

  // Close the filter menu if clicked outside of the menu
  $(document).on("click", function (e) {
    let sortedDiv = $(".sortedby-lowtohigh");
    if (!sortedDiv.is(e.target) && sortedDiv.has(e.target).length === 0 && !$(e.target).is("#sortbyTopmenu")) {
      sortedDiv.removeClass("sort-open").addClass("sort-close");
    }
  });

  // Close the filter menu when an option is selected
  $(".sortedby-lowtohigh ul li a").on("click", function () {
    let sortedDiv = $(".sortedby-lowtohigh");
    sortedDiv.removeClass("sort-open").addClass("sort-close");
  });

});
</script>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const views = ["listviewdiv", "gridViewdiv", "locationviewdiv"];
    const buttons = {
        listViewButton: "listviewdiv",
        gridViewButton: "gridViewdiv",
        locationViewButton: "locationviewdiv"
    };

    // Get the 'view' parameter from the URL
    const urlParams = new URLSearchParams(window.location.search);
    const view = urlParams.get('view'); // Get 'view' parameter from the URL

    // Determine initial view based on URL or default to 'listviewdiv'
    const initialViewId =
        view === "list"
            ? "listviewdiv"
            : view === "grid"
            ? "gridViewdiv"
            : view === "location"
            ? "locationviewdiv"
            : "listviewdiv"; // Default to 'listviewdiv'

    // Set initial view
    setView(initialViewId);

    // Add event listeners for buttons
    for (const [buttonId, viewId] of Object.entries(buttons)) {
        var button = document.getElementById(buttonId);
        if (button) {
            button.addEventListener("click", () => setView(viewId));
        }
    }

    // Function to show the selected view and hide others
    function setView(showDivId) {
        views.forEach(viewId => {
            const viewElement = document.getElementById(viewId);

            if (viewElement) {
                // Show the selected view and hide others
                viewElement.style.display = (viewId === showDivId) ? "flex" : "none";
            }
        });
    }
});




$(document).ready(function () {
    let isRequestInProgress = false;
    const urlParams = new URLSearchParams(window.location.search);
    let page = urlParams.get('page') || 1; // Get the page number from URL, default to 1
    let view = urlParams.get('view') || 'list';
    let sortBy = urlParams.get('sort') || 'materials-az';
    let searchTerm = urlParams.get('search_term') || '';
    let perPage =24;


    // Default option
      if(view == 'grid'){
        $('#listViewButton').css('pointer-events', '');
        $('#locationViewButton').css('pointer-events', '');
        $('#locationViewButton').css('filter', '');
        $('#gridViewButton').css('filter', 'invert(40%) sepia(100%) saturate(300%) hue-rotate(-20deg) brightness(90%)');
        $('#listViewButton').css('filter', 'invert(84%) sepia(8%) saturate(5%) hue-rotate(5deg) brightness(90%) contrast(90%)');
      }

      if(view == 'list'){
        $('#gridViewButton').css('pointer-events', '');
        $('#locationViewButton').css('pointer-events', '');
        $('#locationViewButton').css('filter', '');
        $('#listViewButton').css('filter', 'invert(40%) sepia(100%) saturate(300%) hue-rotate(-20deg) brightness(90%)');
        $('#gridViewButton').css('filter', '');
      }

      if(view == 'location'){
        $('#gridViewButton').css('pointer-events', '');
        $('#listViewButton').css('pointer-events', '');
        $('#locationViewButton').css('filter', 'invert(40%) sepia(100%) saturate(300%) hue-rotate(-20deg) brightness(90%)');
        $('#listViewButton').css('filter', 'invert(84%) sepia(8%) saturate(5%) hue-rotate(5deg) brightness(90%) contrast(90%)');
      }
    loadOrders(page, view,sortBy,searchTerm,perPage);

    // Handle grid view button click
    if (searchTerm) {
        $('.searchdiv').show();
        $('.searchButton').hide();
        $('#searchInput').val(searchTerm);
    } else {
        // Handle grid view button click
        $('.searchButton').on('click', function () {
            $(this).hide();
            $('.searchdiv').show();
        });
    }

    $('#gridViewButton').on('click', function () {
        searchTerm = $('#searchInput').val().trim() || searchTerm;
        view = 'grid';
        $(this).css('pointer-events', 'none');
        $('#listViewButton').css('pointer-events', '');
        $('#locationViewButton').css('pointer-events', '');
        $('#locationViewButton').css('filter', '');
        $('#gridViewButton').css('filter', 'invert(40%) sepia(100%) saturate(300%) hue-rotate(-20deg) brightness(90%)');
        $('#listViewButton').css('filter', 'invert(84%) sepia(8%) saturate(5%) hue-rotate(5deg) brightness(90%) contrast(90%)');

        updateContent(page, view,sortBy,searchTerm);
    });

    // Handle list view button click
    $('#listViewButton').on('click', function () {
        searchTerm = $('#searchInput').val().trim() || searchTerm;
        view = 'list';

        $(this).css('pointer-events', 'none');
        $(this).css('filter', '');
        $('#gridViewButton').css('pointer-events', '');
        $('#locationViewButton').css('pointer-events', '');
        $('#locationViewButton').css('filter', '');
        $('#listViewButton').css('filter', 'invert(40%) sepia(100%) saturate(300%) hue-rotate(-20deg) brightness(90%)');
        $('#gridViewButton').css('filter', '');

        updateContent(page, view,sortBy,searchTerm);
    });

    // Handle Search Button click
    $('.search-input-container').on('click', function () {
        performSearch();
    });

    // Handle Enter key press in the search input
    $('#searchInput').on('keydown', function (e) {
        if (e.key === 'Enter' || e.keyCode === 13) {
            e.preventDefault(); // Prevent default form submission behavior if the input is inside a form
            performSearch();
        }
    });

    // Function to handle the search logic
    function performSearch() {
        var searchTerm = $('#searchInput').val().trim();
        // Validation
        if (searchTerm === '') {
            updateContent(page, view, sortBy, searchTerm);
            return; // Avoid sending empty searches unnecessarily
        }

        updateContent(page, view, sortBy, searchTerm);
    }

    // Handle location view button click
    $('#locationViewButton').on('click', function () {
        searchTerm = $('#searchInput').val().trim() || searchTerm;
        view = 'location';

        $(this).css('pointer-events', 'none');
        $('#gridViewButton').css('pointer-events', '');
        $('#listViewButton').css('pointer-events', '');
        $('#locationViewButton').css('filter', 'invert(40%) sepia(100%) saturate(300%) hue-rotate(-20deg) brightness(90%)');
        $('#listViewButton').css('filter', 'invert(84%) sepia(8%) saturate(5%) hue-rotate(5deg) brightness(90%) contrast(90%)');
        $('#gridViewButton').css('filter', 'invert(84%) sepia(8%) saturate(5%) hue-rotate(5deg) brightness(90%) contrast(90%)');


        updateContent(page, view,sortBy,searchTerm);
    });

    $('.locationsortBy').on('click', function () {

      $('.locationsortBy').parent().removeClass('active');

    // Add active class to the clicked filter
    $(this).parent().addClass('active');
        const selectedSort = $(this).text().trim().toLowerCase().replace(/\s+/g, '-');
        sortBy = selectedSort;
        updateContent(page, view, sortBy,searchTerm);
    });


    // Handle pagination click
    $(document).on('click', '.pagination a', function (event) {
        event.preventDefault();
        if (isRequestInProgress) return;
        const newPage = $(this).attr('href').split('page=')[1];
        updateContent(newPage, view, sortBy,searchTerm);
    });

    // Function to update the content and the URL
    function updateContent(page, view, sortBy, searchTerm) {
        window.history.pushState(null, null, `?page=${page}&view=${view}&sort=${sortBy}&search_term=${searchTerm}`);
        loadOrders(page, view,sortBy,searchTerm,perPage);

    }


    $("#items").on("change", function () {
         perPage = $(this).val();
        loadOrders(page, view, sortBy, searchTerm, perPage); // Call your function with selected value
        window.history.pushState(null, null, `?page=1&view=${view}&sort=${sortBy}&search_term=${searchTerm}`);
    });

    // Function to load orders based on page and view

    /*
    function loadOrders(page, view,sortBy,searchTerm) {
        if (isRequestInProgress) return;

        $.ajax({
            url: "{{ route('frontend.indexData') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                page: page,
                view: view,
                sortBy:sortBy,
                searchTerm:searchTerm,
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
              $('.pagination').show();
                if (response.products.length === 0) {
                  $('.pagination').hide();
                  toastr.warning('No products found.');
                }
                updateOrderTable(response.products, view);
                createPagination(response.pagination);
            },
            error: function (xhr) {
                console.error("Error:", xhr.responseText);
                toastr.error("Failed to load orders.");
            }
        });
    }

    */

    // Function to load orders based on page, view, sortBy, searchTerm, and perPage
    function loadOrders(page, view, sortBy, searchTerm, perPage=24) {
        if (isRequestInProgress) return;

        $.ajax({
            url: "{{ route('frontend.indexData') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                page: page,
                view: view,
                sortBy: sortBy,
                searchTerm: searchTerm,
                perPage: perPage,  // Added perPage parameter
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
                $('.pagination').show();
                if (response.products.length === 0) {
                    $('.pagination').hide();
                    toastr.warning('No products found.');
                }
               // alert('alr'+response.products.length);
                updateOrderTable(response.products, view);
                createPagination(response.pagination);
                updateShowingItems(response.pagination);
            },
            error: function (xhr) {
                console.error("Error:", xhr.responseText);
                toastr.error("Failed to load orders.");
            }
        });
    }

    // Function to update "showing X–Y of Z items"
    function updateShowingItems(pagination) {
        if (pagination.total_items > 0) {
            let showingText = `${pagination.showing_items}`;
            $("#itemCountText").text(showingText);
        } else {
            $("#showing-items").text("");
        }
    }




    function updateOrderTable(productData, view) {

      var baseUrl = "{{ url('/') }}";
      if(view == 'list'){
        const orderListContainer = $('.lising-product');
        orderListContainer.empty();

        const bannerHTML = `
            <div class="about-banner paradise-case">
                <div class="ab-content">
                    <h1 class="mb-3">Pillowcase Paradise</h1>
                    <p class="mb-3">Don't throw away those old pillowcases...</p>
                    <a href="javascript:void(0)">Learn More</a>
                </div>
                <img src="{{ asset('img/frontend/graphic-banner.png')}}" class="img-fluid d-none d-md-block" alt="product">
            </div>
        `;

        if (productData && Array.isArray(productData)) {
            let productCounter = 0;
            const totalProducts = productData.length;
            let banner =false;
            productData.forEach((item) => {
                const productName = item.product_name || "N/A";
                const productPrice = item.price ? `£${item.price} /m` : "Price not available";
                const availableQuantity = item.stock_quantity ? `${item.stock_quantity} m` : "Out of stock";
                const firstImage = item.product_image && item.product_image.length > 0 ? item.product_image[0].image_url : '';



                orderListContainer.append(`
                    <div class="lp-col">
                        <div class="prod-img">
                            <a href="{{ route('frontend.page.productDetailWithoutLogin') }}?id=${item.id}">
                                ${item.product_image && item.product_image.length > 0
                                ? `<img src="${baseUrl}/storage/productMediaLibrary/${firstImage}" class="img-fluid" alt="product">`
                                : `<img src="{{ asset('img/frontend/parod-1.png') }}" class="img-fluid" alt="product">`
                                }
                            </a>
                            <span><i class="fa-regular fa-heart" data-bs-toggle="modal" href="#exampleModalToggle"></i></span>
                        </div>
                        <div class="product-content">
                            <h2><a href="{{ route('frontend.page.productDetailWithoutLogin') }}?id=${item.id}">${truncateText(productName, 20)}</a></h2>
                        </div>
                        <div class="product-price">
                            <div class="roduct-price-kg">
                                <span>PRICE</span>
                                <h6>${productPrice}</h6>
                            </div>
                            <div class="roduct-price-kg">
                                <span>Available</span>
                                <h6>${availableQuantity}</h6>
                            </div>
                        </div>
                        <div class="color-picker" style="background-color: ${item.colour};">

                        </div>
                    </div>
                `);

                productCounter++;

                if (productCounter % 12 === 0 && productCounter < totalProducts) {
                    if(!banner){
                        orderListContainer.append(bannerHTML);
                        banner =true;
                    }

                }
            });


            if (totalProducts < 10) {
                orderListContainer.append(bannerHTML);
            }
        } else {
            orderListContainer.html('<p>No products available</p>' + bannerHTML);
        }
      }else if(view == 'grid'){

        // alert('sdfsdsdf');
        const orderListContainer = $('.gridViewdiv');
        orderListContainer.empty();

        const bannerHTML = `
            <div class="about-banner paradise-case">
            <div class="ab-content">
                <h1 class="mb-3">Pillowcase Paradise</h1>
                <p class="mb-3">Don't throw away those old pillowcases; turn them into a paradise of possibilities!
                Transform them into reusable grocery
                bags with a touch of sewing magic. These eco-friendly bags are not only durable but also a stylish
                way to reduce single-use plastic and make a positive impact on the environment.</p>
                <a href="javascript:void(0)">Learn More</a>
            </div>
            <img src="{{ asset('img/frontend/graphic-banner.png')}}" class="img-fluid d-none d-md-block" alt="product">
        </div>
        `;

        if (productData && Array.isArray(productData)) {
            let productCounter = 0;
            const totalProducts = productData.length;

            productData.forEach((item) => {
                const productName = item.product_name || "N/A";
                const productPrice = item.price ? `£${item.price} /m` : "Price not available";
                const availableQuantity = item.stock_quantity ? `${item.stock_quantity} m` : "Out of stock";
                const firstImage = item.product_image && item.product_image.length > 0 ? item.product_image[0].image_url : '';
                orderListContainer.append(`
                    <div class="col-md-12 col-lg-12 col-xl-6 mb-2">
                        <div class="gridview-product">
                            <div class="gridview-product-img">
                                <i class="fa-regular fa-heart" data-bs-toggle="modal" href="#exampleModalToggle"></i>
                                ${item.product_image && item.product_image.length > 0
                                ? `<a href="{{ route('frontend.page.productDetailWithoutLogin') }}?id=${item.id}"><img src="${baseUrl}/storage/productMediaLibrary/${firstImage}" class="img-fluid" alt="product"></a>`
                                : `<a href="{{ route('frontend.page.productDetailWithoutLogin') }}?id=${item.id}"><img src="{{ asset('img/frontend/parod-1.png') }}" class="img-fluid" alt="product"></a>`
                                }
                            </div>
                            <div class="gvp-text">
                                <div class="gridview-product-content">
                                    <a href="{{ route('frontend.page.productDetailWithoutLogin') }}?id=${item.id}"><h2>${truncateText(productName, 20)}</h2></a>
                                </div>
                                <div class="color-picker" style="background-color: ${item.colour};">

                                </div>
                                <div class="product-price">
                                    <div class="roduct-price-kg">
                                        <span>PRICE </span>
                                        <h6>${productPrice}</h6>
                                    </div>
                                    <div class="roduct-price-kg">
                                        <span>Available </span>
                                        <h6>${availableQuantity}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `);

                productCounter++;

                if (productCounter % 12 === 0 && productCounter < totalProducts) {
                    orderListContainer.append(bannerHTML);
                }
            });

            if (totalProducts < 10) {
                orderListContainer.append(bannerHTML);
            }
        } else {
            orderListContainer.html('<p>No products available</p>' + bannerHTML);
        }

      }else if(view =='location'){
        const orderListContainer = $('.gridlocationView');
        orderListContainer.empty();

        const bannerHTML = `
            <div class="about-banner paradise-case">
                <div class="ab-content">
                    <h1 class="mb-3">Pillowcase Paradise</h1>
                    <p class="mb-3">Don't throw away those old pillowcases...</p>
                    <a href="javascript:void(0)">Learn More</a>
                </div>
                <img src="{{ asset('img/frontend/graphic-banner.png')}}" class="img-fluid d-none d-md-block" alt="product">
            </div>
        `;

        if (productData && Array.isArray(productData)) {
            let productCounter = 0;
            const totalProducts = productData.length;
            let productMap =[];

            productData.forEach((item) => {
                const productName = item.product_name || "N/A";
                const productPrice = item.price ? `£${item.price} /m` : "Price not available";
                const availableQuantity = item.stock_quantity ? `${item.stock_quantity} m` : "Out of stock";
                const firstImage = item.product_image && item.product_image.length > 0 ? item.product_image[0].image_url : '';

                let cityLocation =JSON.parse(item.location_city_regionlatlang);

               if (cityLocation && Object.keys(cityLocation).length > 0) {
                  productMap.push({
                  lat: cityLocation.lat,
                  lng: cityLocation.lng,
                  title: item.company_name,
                  type: item.material_type,
                  qyt: item.stock_quantity,
                  });
                }




                orderListContainer.append(`
                    <div class="col-lg-4 col-xl-3 col-sm-6 col-12 fty-lp">
              <div class="lp-col mb-0">
                <div class="prod-img">
                  ${item.product_image && item.product_image.length > 0
                  ? `<a href="{{ route('frontend.page.productDetailWithoutLogin') }}?id=${item.id}"><img src="${baseUrl}/storage/productMediaLibrary/${firstImage}" class="img-fluid" alt="product"></a>`
                 : `<a href="{{ route('frontend.page.productDetailWithoutLogin') }}?id=${item.id}"><img src="{{ asset('img/frontend/parod-1.png') }}" class="img-fluid" alt="product"></a>`
                  }
                  <span><i class="fa-regular fa-heart" data-bs-toggle="modal" href="#exampleModalToggle"></i></span>
                </div>
                <div class="product-content">
                  <a href="{{ route('frontend.page.productDetailWithoutLogin') }}?id=${item.id}"><h2>${truncateText(productName, 20)}</h2></a>
                </div>
                <div class="product-price">
                  <div class="roduct-price-kg">
                    <span>PRICE </span>
                    <h6>${productPrice}</h6>
                  </div>
                  <div class="roduct-price-kg">
                    <span>Available </span>
                    <h6>${availableQuantity}</h6>
                  </div>
                </div>

                <div class="color-picker" style="background-color: ${item.colour};">

                </div>


              </div>
            </div>
                `);

                productCounter++;

                if (productCounter % 12 === 0 && productCounter < totalProducts) {
                    orderListContainer.append(bannerHTML);
                }
            });

            initMap(productMap);

            if (totalProducts < 10) {
                orderListContainer.append(bannerHTML);
            }
        } else {
            orderListContainer.html('<p>No products available</p>' + bannerHTML);
        }

      }
    }

    function createPagination(paginationData) {
        const paginationLinks = document.getElementsByClassName("paginationLinks")[0];
        const previousButton = document.getElementsByClassName("priviousButton")[0];
        const nextButton = document.getElementsByClassName("nextButton")[0];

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
            : `<li class="disabled"><a href="javascript:void(0);"><img src="{{ asset('img/frontend/pagenation-arrow.svg')}}" alt="arrow" class="img-fluid"> <span> Previous </span></a></li>`;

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
        ? `<li><a href="?page=${current_page + 1}"><span class="next"> Next </span><img src="{{ asset('img/frontend/arrow-right.svg')}}" alt="arrow" class="img-fluid"> </a></li>`
        : `<li class="disabled"><a href="javascript:void(0);"><span class="next"> Next </span><img src="{{ asset('img/frontend/arrow-right.svg')}}" alt="arrow" class="img-fluid"> </a></li>`;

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
function truncateText(text, maxLength) {
    return text.length > maxLength ? text.substring(0, maxLength) + "..." : text;
}
</script>


@endsection