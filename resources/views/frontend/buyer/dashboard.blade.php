@extends('frontend.layouts.app')
@section('content')
<section class="dashboard dashboardpage">
  <div class="container-fluid px-3 px-xl-4">
    <div class="product-searchpage">
      @include('frontend.includes.sidebar')
      <div class="right-products pt-4 pt-xl-5">
        <div class="avarage-profit">
          <div class="rating-esg">
            <div class="wce-box">
              <div class="welcome-criculam dotsrepeat">
                <div class="welcome-criculam-content">
                  <p>Welcome to your circularity dashboard to track your sustainability score and purchase more
                    sustainable and circular materials.</p>
                </div>
              </div>
              <div class="costss">
                <div class="cost-saving dotsrepeat">
                  <div class="cost-saving-content">
                    <h2>YOUR PROFIT</h2>
                    <div class="cost-icon">
                      <img src="{{ asset('img/frontend/cost-sve.svg')}}" alt="cost" class="img-fluid">
                      <span>Cost savings</span>
                    </div>
                    {{-- <h1><span>£</span>568</h1> --}}
                    <h1><span></span>N/A</h1>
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
            <div class="your-suns">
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

        <div class="recent-search">
          @if($searchHistory->count() > 0)
          <div class="clear-search searchHistoryContainer">
            <h2>YOUR RECENT SEARCHES</h2>
            <a class="clearsearch" id="clearSearchHistory">Clear all searches</a>
          </div>
          @endif
          @if($searchHistory->count() > 0)
          <div class="search-dashboard" id="searchHistoryContainer">
            @foreach ($searchHistory as $keyword)
            <div class="search-text">
              <i class="fa-solid fa-magnifying-glass"></i>
              <a href="{{ url('/buyer/circular-market-place?page=1&view=list&sort=materials-az') }}&search_term={{ urlencode($keyword->query) }}"
                class="search-link">
                <span>{{ $keyword->query }}</span>
              </a>
            </div>
            @endforeach
          </div>
          @else

          <div class="without-productsearch">
            <h2>YOUR RECENT SEARCHES</h2>
          </div>
          <div class="row justify-content-center">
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

        </div>


        <div class="cric-market">
          <div class="cricualr-menu market-filter">
            <div class="cric">
              <div class="d-flex align-items-center mb-2">
                <h3 class="mb-0 ms-2">Latest Requests</h3>
              </div>
            </div>
            <div class="head-button-line">
              <a href="javascript:void(0)" class="white-btn py-1 for-modalFilters " data-bs-toggle="modal"
                data-bs-target="#filtersModal">All requests</a>
              <div class="cric-icon">
                <a href="javascript:void(0)"><img src="{{ asset('img/frontend/upd.svg')}}"
                    class="img-fluid brdr-link me-0" alt="upd"></a>
                <a href="javascript:void(0)" id="gridViewButton"><img src="{{ asset('img/frontend/menu-1.svg')}}"
                    class="img-fluid" alt="upd"></a>
                <a href="javascript:void(0)" id="listViewButton"><img src="{{ asset('img/frontend/dash-s.svg')}}"
                    class="img-fluid" alt="upd"></a>
                <a href="javascript:void(0)"><img src="{{ asset('img/frontend/location.svg')}}" class="img-fluid"
                    alt="upd"></a>
              </div>
            </div>
          </div>
        </div>

        <div class="clear-filter">
          <div class="filter-products">
            <div class="product-box d-productbox">

              <div class="lising-product" id="letestRequestlist">
                @if ($requestProduct->count() > 0)
                @foreach ($requestProduct as $requestProductData)
                <div class="lp-col listview">
                  <div class="prod-img">
                    <a href="{{ route('frontend.buyer.buyerProductDetails', ['id' => $requestProductData->id]) }}"> <img src="{{ $requestProductData->image != '' ? asset('storage/requests/'.$requestProductData->image) : asset('img/frontend/parod-1.png') }}" class="img-fluid" alt="product"></a>
                    <span><i class="fa-regular fa-heart"></i></span>
                  </div>
                  <div class="product-content">
                    <h2><a
                        href="{{ route('frontend.buyer.buyerProductDetails', ['id' => $requestProductData->id]) }}">{{$requestProductData->material_type}}</a>
                    </h2>
                  </div>
                  <div class="product-price">
                    <div class="roduct-price-kg">
                      <span>PRICE </span>
                      <h6>£{{$requestProductData->price_recommendation}} /kg</h6>
                    </div>
                    <div class="roduct-price-kg">
                      <span>Available </span>
                      <h6>{{$requestProductData->weight}} kg</h6>
                    </div>
                  </div>
                  <div class="color-picker">
                  </div>
                </div>

                <div class="col-md-12 col-lg-12 col-xl-6 mb-2 gridView" style="display:none">
                  <div class="gridview-product">
                    <div class="gridview-product-img">
                      <i class="fa-regular fa-heart"></i>
                      <a href="{{ route('frontend.buyer.buyerProductDetails', ['id' => $requestProductData->id]) }}"><img src="{{ $requestProductData->image != '' ? asset('storage/requests/'.$requestProductData->image) : asset('img/frontend/parod-1.png') }}" class="img-fluid" alt="product"></a>
                    </div>
                    <div class="gvp-text">
                      <div class="gridview-product-content">
                        <a href="{{ route('frontend.buyer.buyerProductDetails', ['id' => $requestProductData->id]) }}">
                        <h2>{{ $requestProductData->name}}</h2>
                      </a>
                      </div>
                      <div class="color-picker">
                      </div>
                      <div class="product-price">
                        <div class="roduct-price-kg">
                          <a href="{{ route('frontend.buyer.buyerProductDetails', ['id' => $requestProductData->id]) }}">
                          <span>PRICE </span>
                          <h6>£{{$requestProductData->price_recommendation}} /kg</h6>
                          </a>
                        </div>
                        <a href="{{ route('frontend.buyer.buyerProductDetails', ['id' => $requestProductData->id]) }}">
                        <div class="roduct-price-kg">
                          <span>Available </span>
                          <h6>{{$requestProductData->weight}} m</h6>
                        </a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                @endforeach

                @else
                <div class="w-100 justify-content-center d-flex">
                  <div class="ccw-80">
                    <div class="withoutProductMessage">
                      <div class="mobile-blankimg">
                        <img src="{{ asset('img/frontend/empty-box-mobile.png')}}" class="img-fluid" alt="upd">
                      </div>
                      <div class="without-message mb-4 mb-md-0">
                        <h3>It looks like you haven't made any requests yet.</h3>
                        <p>Let's change that! <span>

                          @if(auth()->user()->hasActiveSubscription(config('constant.BuyerPlan.accelerator')) ||
                          auth()->user()->hasActiveSubscription(config('constant.SupplierPlan.accelerator')))
                          <a href="{{route('frontend.buyer.requestManagement')}}" style="color: inherit; text-decoration: none;">Go to Request</a>
                          @else
                          <a href="{{ route('frontend.buyer.paymentPage', ['plan_name' => 'buyer_accelerator']) }}" style="color: inherit; text-decoration: none;">Go to Request</a>
                          @endif  
                        
                        </span> and create your first material request and
                          start tailoring your procurement to your needs.</p>
                      </div>

                      {{-- <div class="col-md-6">

                      </div> --}}
                    </div>
                  </div>
                </div>
                @endif
              </div>











              <div class="cric-market">
                <div class="cricualr-menu market-filter">
                  <div class="cric">
                    <div class="d-flex align-items-center mb-2">
                      <h3 class="mb-0 ms-2">Recent Orders</h3>
                    </div>

                  </div>
                  <div class="head-button-line">
                    <a href="javascript:void(0)" class="white-btn py-1 for-modalFilters " data-bs-toggle="modal"
                      data-bs-target="#filtersModal">All Orders</a>

                    <div class="cric-icon">
                      <a href="javascript:void(0)"><img src="{{ asset('img/frontend/upd.svg')}}"
                          class="img-fluid brdr-link me-0" alt="upd"></a>
                      <a href="javascript:void(0)" id="gridViewButtonRecentOrder"><img
                          src="{{ asset('img/frontend/menu-1.svg')}}" class="img-fluid" alt="upd"></a>
                      <a href="javascript:void(0)" id="listViewButtonRecentOrder"><img
                          src="{{ asset('img/frontend/dash-s.svg')}}" class="img-fluid" alt="upd"></a>
                      <a href="javascript:void(0)" id="recentOrderMap"><img src="{{ asset('img/frontend/location.svg')}}" class="img-fluid"
                          alt="upd" ></a>
                    </div>
                  </div>

                </div>

                <div class="lising-product" id="letestRecentOrderlist">
                  @if ($resentOrderData->count() > 0)
                  @foreach ($resentOrderData as $resentOrder)

                  <div class="lp-col listviewRecentOrder">
                    <div class="prod-img">
                      <a href="{{ route('frontend.buyer.buyerProductDetails', ['id' => $resentOrder->orderItems->products->id ?? '']) }}">



                        @if(!empty($resentOrder->orderItems->products) && $resentOrder->orderItems->products->productImage->count() > 0)
                        <img src="{{ asset('storage/productMediaLibrary/'.$resentOrder->orderItems->products->productImage[0]['image_url']) }}"
                          class="img-fluid" alt="product">
                        @else
                        <img src="{{ asset('img/frontend/parod-1.png')}}" class="img-fluid"
                          alt="{{ $resentOrder->orderItems->products->product_name ?? 'Product Name Not Available' }}">
                        @endif



                      </a>
                      <a href="#" class="favoriteProduct"
                        productId="{{ $resentOrder->orderItems ? $resentOrder->orderItems->product_id : '' }}"><span>
                          @if($resentOrder->orderItems ? $resentOrder->orderItems->favouriteProduct : '')<i
                            class="fa-solid fa-heart" style="color: #ff8787;"></i>@else <i
                            class="fa-regular fa-heart"></i>@endif</span></a>

                    </div>

                    @if($resentOrder->orderItems && $resentOrder->orderItems->products)
                    <div class="product-content">
                      <h2><a href="{{ route('frontend.buyer.buyerProductDetails', ['id' => $resentOrder->orderItems->products->id]) }}">{{
                          $resentOrder->orderItems->products->product_name }}</a></h2>
                    </div>

                    <div class="product-price">
                      <div class="roduct-price-kg">
                        <span>PRICE </span>
                        <h6>{{ get_currency_symbol($resentOrder->orderItems->products->currency ?? '') }} {{ $resentOrder->orderItems->products->price ?? ''}} /m</h6>
                      </div>
                      <div class="roduct-price-kg">
                        <span>Available </span>
                        <h6>{{ $resentOrder->orderItems->products->stock_quantity ?? ''}} m</h6>
                      </div>
                    </div>
                    <div class="color-picker" style="background-color: {{$resentOrder->orderItems->products->colour ?? '#ffffff'}}">

                    </div>
                    @else
                    <p>Product details not available.</p>
                    @endif
                  </div>

                  <div class="col-md-12 col-lg-12 col-xl-6 mb-2 gridViewRecentOrder" style="display: none">
                    <div class="gridview-product">
                      <div class="gridview-product-img">
                       <a href="#" class="favoriteProduct"
                        productId="{{ $resentOrder->orderItems ? $resentOrder->orderItems->product_id : '' }}"><span>
                          @if($resentOrder->orderItems ? $resentOrder->orderItems->favouriteProduct : '')<i class="fa-solid fa-heart"
                            style="color: #ff8787;"></i>@else <i class="fa-regular fa-heart"></i>@endif</span></a>
                            <a href="{{ route('frontend.buyer.buyerProductDetails', ['id' => $resentOrder->orderItems->products->id ?? '']) }}">
                            @if(!empty($resentOrder->orderItems->products) && $resentOrder->orderItems->products->productImage->count() > 0)
                            <img src="{{ asset('storage/productMediaLibrary/'.$resentOrder->orderItems->products->productImage[0]['image_url']) }}"
                              class="img-fluid" alt="product">
                            @else
                            <img src="{{ asset('img/frontend/parod-1.png')}}" class="img-fluid"
                              alt="{{ $resentOrder->orderItems->products->product_name ?? 'Product Name Not Available' }}">
                            @endif
                            </a>
                      </div>
                      <div class="gvp-text">
                        <a href="{{ route('frontend.buyer.buyerProductDetails', ['id' => $resentOrder->orderItems->products->id ?? '']) }}">
                        <div class="gridview-product-content">
                          <h2>{{ $resentOrder->orderItems->products->product_name ?? ''}}</h2>
                        </div>
                        </a>
                        <div class="color-picker" style="background-color: {{$resentOrder->orderItems->products->colour ?? '#ffffff'}}">
                        </div>
                        <div class="product-price">
                          <div class="roduct-price-kg">
                            <a href="{{ route('frontend.buyer.buyerProductDetails', ['id' => $resentOrder->orderItems->products->id ?? '']) }}">
                            <span>PRICE </span>
                            <h6>{{ get_currency_symbol($resentOrder?->orderItems?->products?->currency) ?? '' }} {{ $resentOrder?->orderItems?->products?->price ?? '' }}</h6>
                            </a>
                          </div>
                          <div class="roduct-price-kg">
                            <a href="{{ route('frontend.buyer.buyerProductDetails', ['id' => $resentOrder->orderItems->products->id ?? '']) }}">
                            <span>Available </span>
                            <h6>{{ $resentOrder->orderItems->products->stock_quantity ?? ''}} m</h6>
                            </a>
                          </div>

                        </div>
                      </div>
                    </div>
                  </div>
                  @endforeach
                  @else
                  <div class="w-100 justify-content-center d-flex">
                    <div class="ccw-80">
                      <div class="withoutProductMessageOpen">
                        <div class="mobile-blankimg">
                          <img src="{{ asset('img/frontend/empty-open-mobile.png')}}" class="img-fluid" alt="upd">
                        </div>
                        <div class="without-message mb-4 mb-md-0">
                          <h3>It looks like you haven't placed any orders yet.</h3>
                          <p>Let's change that! <span><a href="{{route('frontend.buyer.circularMarketPlace')}}" style="color: inherit; text-decoration: none;"> Explore the Circular Marketplace</a></span> and find the materials
                            you
                            need. Once you place an order, you'll see it listed here.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                  @endif
                </div>


                <div id="latestRequestlistMap" style="display: none;">
                    <div class="row g-3 mb-5">
                      <div class="col-md-7 order-md-1 order-sm-2">
                        <div class="row g-3 new-row-gap mb-0">

                          @if ($resentOrderData->count()>0)
                          @php
                            $locations = [];
                         @endphp
                          @foreach ($resentOrderData as $resentOrder)
                          <div class="col-lg-12 col-xl-4 fty-lp">
                            <div class="lp-col mb-0">
                              <div class="prod-img">
                                @if(!empty($resentOrder->orderItems->products) && $resentOrder->orderItems->products->productImage->count() > 0)
                                <a href="{{ route('frontend.buyer.buyerProductDetails', ['id' => $resentOrder->orderItems->product_id ?? '']) }}"><img src="{{ asset('storage/productMediaLibrary/'.$resentOrder->orderItems->products->productImage[0]['image_url']) }}"
                                  class="img-fluid" alt="product"></a>
                                @else
                                <a href="{{ route('frontend.buyer.buyerProductDetails', ['id' => $resentOrder->orderItems->product_id ?? '']) }}"><img src="{{ asset('img/frontend/parod-1.png')}}" class="img-fluid"
                                  alt="{{ $resentOrder->orderItems->products->product_name ?? 'Product Name Not Available' }}"></a>
                                @endif
                                <span><a href="#" class="favoriteProduct"
                                  productId="{{ $resentOrder->orderItems ? $resentOrder->orderItems->product_id : '' }}"><span>
                                    @if($resentOrder->orderItems ? $resentOrder->orderItems->favouriteProduct : '')<i class="fa-solid fa-heart"
                                      style="color: #ff8787;"></i>@else <i class="fa-regular fa-heart"></i>@endif</span></a></span>
                              </div>
                              <div class="product-content">
                                <h2>
                                  <a href="{{ route('frontend.buyer.buyerProductDetails', ['id' => $resentOrder?->orderItems?->product_id]) }}">
                                      {{ $resentOrder?->orderItems?->products?->product_name ?? 'Unnamed Product' }}
                                  </a>
                              </h2>

                              </div>
                              <div class="product-price">
                                <div class="roduct-price-kg">
                                  <span>PRICE </span>
                                  <h6>{{ get_currency_symbol($resentOrder->orderItems->products->currency ?? '') }} {{ $resentOrder->orderItems->products->price ?? ''}}
                                  /m</h6>
                                </div>
                                <div class="roduct-price-kg">
                                  <span>Available </span>
                                  <h6>{{ $resentOrder->orderItems->products->stock_quantity ?? ''}} m</h6>
                                </div>
                              </div>

                              <div class="color-picker" style="background-color: {{$resentOrder->orderItems->products->colour ?? '#ffffff'}}">
                               @php
                                $locations[]= $resentOrder->orderItems->products->location_countrylatlag ?? '';
                                @endphp
                              </div>
                            </div>
                          </div>
                          @endforeach
                          @endif

                            @php
                                $jsonLocations = !empty($locations) ? json_encode($locations) : json_encode([]);
                            @endphp

                        </div>
                      </div>
                      <div class="col-md-5 order-md-2 order-sm-1">
                        <div class="map-product h-100">
                          <div id="map" style="height: 100%; width: 100%;"></div>
                        </div>
                      </div>
                    </div>
                  </div>


                <div class="row">
                  <div class="col-md-6 mb-5">
                    <div class="cric-market">
                      <div class="cricualr-menu market-filter">
                        <div class="cric">
                          <div class="d-flex align-items-center mb-2">
                            <h3 class="mb-0">Inspirations</h3>
                            <a href="javascript:void(0)" class="white-btn me-2 py-1 for-modalFilters "
                              data-bs-toggle="modal" data-bs-target="#filtersModal">ALL INSPIRATIONS</a>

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
                          <a href="javascript:void(0)">Read more</a>
                        </div>
                      </div>
                      @endforeach
                      @endif
                    </div>
                  </div>

                  <div class="col-md-6 mb-5">
                    <div class="cric-market">
                      <div class="cricualr-menu market-filter">
                        <div class="cric">
                          <div class="d-flex align-items-center mb-2">
                            <h3 class="mb-0">News</h3>
                            <a href="javascript:void(0)" class="white-btn me-2 py-1 for-modalFilters "
                              data-bs-toggle="modal" data-bs-target="#filtersModal">ALL NEWS</a>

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
  $(document).ready(function() {
      $('#gridViewButton').on('click', function () {
        $('.listview').hide();
        $('.gridView').show();
        $('#letestRequestlist').removeClass('lising-product').addClass('row');
        $('#gridViewButton').css('filter', 'invert(40%) sepia(100%) saturate(300%) hue-rotate(-20deg) brightness(90%)');
        $('#listViewButton').css('filter', 'invert(84%) sepia(8%) saturate(5%) hue-rotate(5deg) brightness(90%) contrast(90%)');
      });
      $('#listViewButton').on('click', function () {
        $('.listview').show();
        $('.gridView').hide();
        $('#letestRequestlist').removeClass('row').addClass('lising-product');
        $('#gridViewButton').css('filter', '');
        $('#listViewButton').css('filter', '');
      });

      $('#gridViewButtonRecentOrder').on('click', function () {
        $('.listviewRecentOrder').hide();
        $('.gridViewRecentOrder').show();
        $('#letestRecentOrderlist').show();
        $('#latestRequestlistMap').hide();
        $('#letestRecentOrderlist').removeClass('lising-product').addClass('row');
        $('#gridViewButtonRecentOrder').css('filter', 'invert(40%) sepia(100%) saturate(300%) hue-rotate(-20deg) brightness(90%)');
        $('#listViewButtonRecentOrder').css('filter', 'invert(84%) sepia(8%) saturate(5%) hue-rotate(5deg) brightness(90%) contrast(90%)');
        $('#recentOrderMap').css('filter', '');
      });
      $('#listViewButtonRecentOrder').on('click', function () {
        $('.listviewRecentOrder').show();
        $('.gridViewRecentOrder').hide();
        $('#letestRecentOrderlist').show();
        $('#latestRequestlistMap').hide();
        $('#letestRecentOrderlist').removeClass('row').addClass('lising-product');
        $('#gridViewButtonRecentOrder').css('filter', '');
        $('#listViewButtonRecentOrder').css('filter', '');
        $('#recentOrderMap').css('filter', '');
      });

      $('#recentOrderMap').on('click', function () {
        $('#letestRecentOrderlist').hide();
        $('#latestRequestlistMap').show();
        $('#recentOrderMap').css('filter', 'invert(40%) sepia(100%) saturate(300%) hue-rotate(-20deg) brightness(90%)');
        $('#gridViewButtonRecentOrder').css('filter', '');
        $('#listViewButtonRecentOrder').css('filter', 'invert(84%) sepia(8%) saturate(5%) hue-rotate(5deg) brightness(90%) contrast(90%)');
        $('#listViewButtonRecentOrder').css('filter', 'invert(84%) sepia(8%) saturate(5%) hue-rotate(5deg) brightness(90%)            contrast(90%)');
      });

      $(document).on('click', '#clearSearchHistory', function (e) {
        e.preventDefault();
      $.ajax({
        url: '{{ route("frontend.user.clearSearchHistory") }}',
        method: 'POST',
        data: {
          _token: '{{ csrf_token() }}'
        },
        beforeSend: function() {
            $(".loderClass").show();
        },
        complete: function() {
            $(".loderClass").hide();
        },
        success: function(response) {
          if(response.success) {
            $('#searchHistoryContainer').empty();
            $('.clear-search').hide();
            $('.search-text').hide();

            var newKeywordHtml = `<div class="without-productsearch">
            <h2>YOUR RECENT SEARCHES</h2>
          </div>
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
          </div>`;
          $('.recent-search').prepend(newKeywordHtml);
          } else {
            alert('Failed to clear the search history.');
          }
        },
        error: function() {
          alert('An error occurred while clearing the search history.');
        }
      });
    });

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

    if ($("#map").length > 0) {
      var locations = {!! json_encode($locations ?? [], JSON_UNESCAPED_UNICODE) !!};
    //   locations = locations.map(loc => typeof loc === "string" ? JSON.parse(loc) : loc);
    //   initMap(locations);
        locations = locations
            .filter(loc => loc.trim() !== "")
            .map(loc => {
                try {
                    return JSON.parse(loc);
                } catch (error) {
                    console.error("Invalid JSON:", loc, error);
                    return null;
                }
            })
            .filter(loc => loc !== null);
        initMap(locations);
    }

  });




</script>
@endsection
