@extends('frontend.layouts.app')
@section('content')
@php

//=====Material Type Filter
$materialTypes = config('constant.MaterialType');
$totalMaterialType = count($materialTypes);

$materialTypesCounts = [];
foreach ($materialTypes as $label => $type) {
    $materialTypesCounts[$label] = \App\Models\Products::where('material_type', $type)->count();
}


//=====Fabric Type Filter
$fabricTypes = config('constant.FabricType');
$totalFabricType = count($fabricTypes);

$fabricTypesCounts = [];
foreach ($fabricTypes as $label => $type) {
  $fabricTypesCounts[$label] = \App\Models\Products::where('fabric_type', $type)->count();
}


// Location Filter
$countries = \App\Models\Products::distinct('location_country')
->orderBy('location_country', 'asc')
->pluck('location_country');

$totalCountryFilter = count($countries);

$locationFilterCounts = [];
foreach ($countries as $label => $type) {
  $locationFilterCounts[$label] = \App\Models\Products::where('location_country', $type)->count();
}


//MOQ filter
  $moqRanges = [
      'Over 1000m' => [1001, PHP_INT_MAX],
      'Over 500m'  => [501, 1000],
      'Over 100m'  => [101, 500],
      'Under 100m' => [51, 100],
      'Under 50m'  => [0, 50],
  ];

  $moqCounts = [];
  foreach ($moqRanges as $label => $range) {
      $moqCounts[$label] = \App\Models\Products::whereBetween('minimum_order_quantity', $range)->count();
  }



  //=====Colours Filter
  $colours = config('constant.Colours');
  $totalColours = count($colours);

  $coloursCounts = [];
  foreach ($colours as $label => $type) {
    $coloursCounts[$label] = \App\Models\Products::where('colour', $type)->count();
  }

    //=====Fabric Pattern Filter
  $fabricPattern = config('constant.FabricPattern');
  $totalFabricPattern = count($fabricPattern);

  $fabricPatternCounts = [];
  foreach ($fabricPattern as $label => $type) {
    $fabricPatternCounts[$label] = \App\Models\Products::where('fabric_pattern', $type)->count();
  }

    //=====Dyed Filter
  $dyedFilter = config('constant.Dyed');
  $totalDyedFilter = count($dyedFilter);

  $dyedFilterCounts = [];
  foreach ($dyedFilter as $label => $type) {
    $dyedFilterCounts[$label] = \App\Models\Products::where('dyed', $type)->count();
  }

  //=====Fabric Formation Filter
  $fabricFormation = config('constant.FabricFormation');
  $totalFabricFormation = count($fabricFormation);

  $fabricFormationCounts = [];
  foreach ($fabricFormation as $label => $type) {
    $fabricFormationCounts[$label] = \App\Models\Products::where('fabric_formation', $type)->count();
  }


  // =============Stretch filter
  //$yesCountStretch = \App\Models\Products::where('stretch', 'Yes')->count();
  //$noCountStretch = \App\Models\Products::where('stretch', 'No')->count();


//=====Stretch filter Filter
    $stretchFilter = config('constant.Stretch');
    $totalStretchFilter = count($stretchFilter);

    $stretchFilterCounts = [];
    foreach ($stretchFilter as $label => $type) {
    $stretchFilterCounts[$label] = \App\Models\Products::where('stretch', $type)->count();
    }




  // =============Sample Offering filter filter
  $yesCountSample = \App\Models\Products::where('sample_offering', '1')->count();
  $noCountSample = \App\Models\Products::where('sample_offering', '0')->count();

// Price range filter
  $priceRanges = [
        'Under £5' => [0, 5],
        'Under £10' => [5, 10],
        'Under £20' => [10, 20],
        'Under £25' => [20, 25],
        'Under £50' => [25, 50],
    ];

    $priceCounts = [];
    foreach ($priceRanges as $label => $range) {
        $priceCounts[$label] = \App\Models\Products::whereBetween('price', $range)->count();
    }

@endphp

<section class="dashboard dashboardpage">
  <div class="container-fluid px-3 px-xl-4">
    <div class="product-searchpage">
      @include('frontend.includes.sidebar')
      <div class="right-products pt-4 pt-xl-5">
        <div class="cric-market">
          <div class="cricualr-menu">
            <div class="cric">
              <div class="d-flex align-items-center mb-2">
                <h3 class="mb-0">Circular marketplace</h3>
                <a href="javascript:void(0)" class="white-btn me-2 py-1 for-modalFilters" data-bs-toggle="modal"
                  data-bs-target="#filtersModal">Filters</a>

              </div>
              <p>Be sustainable by using our premium, verified circular materials, sold at a low-cost.</p>
            </div>

            <div class="cric-icon">
              <a href="javascript:void(0)" id="sortbyTopmenu"><img src="{{ asset('img/frontend/upd.svg')}}"
                  class="img-fluid brdr-link me-0" alt="upd"></a>
              <a href="javascript:void(0)" class="gridview" id="gridViewButton">
                <img src="{{ asset('img/frontend/menu-1.svg') }}" class="img-fluid" alt="upd">
              </a>

              <a href="javascript:void(0)" class="rowview" id="listViewButton"><img
                  src="{{ asset('img/frontend/dash-s.svg')}}" class="img-fluid" alt="upd"></a>
              <a href="javascript:void(0)" class="locationview" id="locationViewButton"><img
                  src="{{ asset('img/frontend/location.svg')}}" class="img-fluid" alt="upd"></a>
              <div class="sortedby-lowtohigh sort-close cirshort">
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
                  <li><a href="javascript:void(0)" class="locationsortBy">Carbon Footprint Lowest to  Highest</a></li>
                </ul>
              </div>
            </div>
          </div>

          <div id="selected-filters-heading" class="sort-by"></div>

        </div>
        <div class="items-perpage">
            <div class="items-per-page">
              <label for="items">Items per page:</label>
            </div>
            <div class="custom-dropdown">
                <select id="items" class="dropdown">
                  <option value="30" selected>30</option>
                  <option value="60" >60</option>
                  <option value="90">90</option>
                  <option value="120">120</option>
                </select>
                <span class="custom-arrow"></span>
            </div>
            <p id='itemCountText'>1–20 of 2007 items</p>
        </div>
        <div class="clear-filter">

          <div class="filter-products claerall-filters-domain">
            <div class="filter-box">
              <div class="clear-filter-data">
                <div class="filter-by">
                  <h2>Filter by</h2>
                  <a href="{{route('frontend.buyer.circularMarketPlace')}}"><p>Clear All Filters</p></a>
                </div>

              {{-- Product Listing --}}
              <div class="lession-accrdin">
                <div class="accordion" id="accordionExample">
                  <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne"
                        aria-expanded="true" aria-controls="collapseOne">
                        <div class="welcome-text">
                          <h6>Material Type</h6>
                        </div>
                      </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                      data-bs-parent="#accordionExample">
                      <div class="accordion-body">
                        @foreach ($materialTypes as $label => $type)
                        <div class="search-select material-type material-item" @if ($loop->index >= 5 && $totalMaterialType > 5) style="display:
                          none;" @endif>
                          <div class="form-check">
                            <input class="form-check-input material_type" name="material_type" type="checkbox" value="{{$type}}" id="material{{ $loop->index }}">
                            <label class="form-check-label" for="material{{ $loop->index }}">
                              {{$type}}
                            </label>
                          </div>
                          <h6>{{ number_format($materialTypesCounts[$label]) }}</h6>
                        </div>
                        @endforeach
                        <div class="more">
                          <a href="#" class="toggle-more-material">Show More</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>


                <div class="lession-accrdin">
                  <div class="accordion" id="accordionExample">
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingOne2">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseOne2" aria-expanded="false" aria-controls="collapseOne2">
                          <div class="welcome-text">
                            <h6>Fabric Type</h6>
                          </div>
                        </button>
                      </h2>
                      <div id="collapseOne2" class="accordion-collapse collapse" aria-labelledby="headingOne2"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          @foreach ($fabricTypes as $label => $type)
                          <div class='search-select material-type @if ($loop->index >= 5 && $totalFabricType > 5) extra @endif' @if ($loop->index >= 5 && $totalFabricType > 5) style="display:
                          none;" @endif>
                            <div class="form-check">
                              <input class="form-check-input fabric_type" type="checkbox" value="{{$type}}" id="fabric{{ $loop->index }}">
                              <label class="form-check-label" for="fabric{{ $loop->index }}">
                                {{$type}}
                              </label>
                            </div>
                            <h6>{{ number_format($fabricTypesCounts[$label]) }}</h6>
                          </div>
                          @endforeach
                          <div class="more">
                            <a href="javascript:void(0)" class="toggle-more-fabric">Show More</a>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="lession-accrdin">
                  <div class="accordion" id="accordionExample">
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingOne3">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseOne3" aria-expanded="true" aria-controls="collapseOne2">
                          <div class="welcome-text">
                            <h6>Width (cm) </h6>
                          </div>
                        </button>
                      </h2>
                      <div id="collapseOne3" class="accordion-collapse collapse " aria-labelledby="headingOne3"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <div class="material-type">
                            <div class="width-type">
                              <input type="number" class="form-control" name="width_from" id="width_from" placeholder="from" min="0">
                            </div>
                            <div>-</div>
                            <div class="width-type">
                              <input type="number" class="form-control" name="width_to" id="width_to" placeholder="to" min="0">
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                {{-- <div class="lession-accrdin">
                  <div class="accordion" id="accordionExample">
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingOne4">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseOne4" aria-expanded="true" aria-controls="collapseOne2">
                          <div class="welcome-text">
                            <h6>Length (M) </h6>
                          </div>
                        </button>
                      </h2>
                      <div id="collapseOne4" class="accordion-collapse collapse " aria-labelledby="headingOne4"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <div class="material-type">
                            <div class="width-type">
                              <input type="number" class="form-control" name="length_from" id="length_from" placeholder="from" min="0">
                            </div>
                            <div>-</div>
                            <div class="width-type">
                              <input type="number" class="form-control" name="length_to" id="length_to" placeholder="to" min="0">
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div> --}}
                <div class="lession-accrdin">
                  <div class="accordion" id="accordionExample">
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingOne5">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseOne5" aria-expanded="true" aria-controls="collapseOne2">
                          <div class="welcome-text">
                            <h6>Availability by MOQ </h6>
                          </div>
                        </button>
                      </h2>
                      <div id="collapseOne5" class="accordion-collapse collapse " aria-labelledby="headingOne4"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          @foreach($moqCounts as $label => $count)
                          <div class="avila-mcq">
                            <label class="radio-label ">
                              <input type="radio" name="moq-radio" class="hidden-radio" id="moq-{{ Str::slug($label) }}" value="{{ $label }}">
                              <span class="radio-button"></span>
                              <h6 for="moq-{{ Str::slug($label) }}"> {{ $label }} </h6>
                            </label>
                            <h6>{{ $count }}</h6>
                          </div>
                          @endforeach
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="lession-accrdin">
                  <div class="accordion" id="accordionExample">
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingOne6">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseOne6" aria-expanded="true" aria-controls="collapseOne2">
                          <div class="welcome-text">
                            <h6>Price </h6>
                          </div>
                        </button>
                      </h2>
                      <div id="collapseOne6" class="accordion-collapse collapse " aria-labelledby="headingOne6"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          @foreach($priceCounts as $label => $count)
                          <div class="avila-mcq">
                            <label class="radio-label ">
                              <input type="radio" name="price-radio" class="hidden-radio" value="{{ $label }}">
                              <span class="radio-button"></span>
                              <h6> {{ $label }} per metre </h6>
                            </label>
                            <h6>{{ number_format($count) }}</h6>
                          </div>
                          @endforeach

                          <div class="material-type">
                            <div class="width-type">
                              <input type="number" class="form-control" id="price_from" name="price_from" placeholder="from" min="0">
                            </div>
                            <div>-</div>
                            <div class="width-type">
                              <input type="number" class="form-control" id="price_to" name="price_to" id="price_to" placeholder="to" min="0">
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="lession-accrdin">
                  <div class="accordion" id="accordionExample">
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingOne8">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseOne8" aria-expanded="false" aria-controls="collapseOne8">
                          <div class="welcome-text">
                            <h6>Colour</h6>
                          </div>
                        </button>
                      </h2>
                      <div id="collapseOne8" class="accordion-collapse collapse" aria-labelledby="headingOne8"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <!-- First 5 items always visible -->

                          @foreach ($colours as $label => $type)
                          <div class='search-select material-type @if ($loop->index >= 5 && $totalColours > 5) extra @endif' @if ($loop->index >= 5 &&
                            $totalColours > 5) style="display:
                            none;" @endif>
                            <div class="form-check">
                              <input class="form-check-input colour_filter" name="colour" type="checkbox" value="{{$type}}" id="colour{{ $loop->index }}">
                              <label class="form-check-label" for="colour{{ $loop->index }}">{{$type}}</label>
                            </div>
                            <h6>{{ number_format($coloursCounts[$label]) }}</h6>
                          </div>
                          @endforeach
                          <div class="more">
                            <a href="javascript:void(0)" class="toggle-more-color">Show More</a>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                {{-- Fabric Pattern --}}
                <div class="lession-accrdin">
                  <div class="accordion" id="accordionExamplePattern">
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingOne811">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseOne811" aria-expanded="false" aria-controls="collapseOne811">
                          <div class="welcome-text">
                            <h6>Fabric Pattern</h6>
                          </div>
                        </button>
                      </h2>
                      <div id="collapseOne811" class="accordion-collapse collapse" aria-labelledby="headingOne811"
                        data-bs-parent="#accordionExamplePattern">
                        <div class="accordion-body">
                          <!-- First 5 items always visible -->

                          @foreach ($fabricPattern as $label => $type)
                          <div class='search-select material-type @if ($loop->index >= 5 && $totalFabricPattern > 5) extra @endif' @if ($loop->index >= 5 &&
                            $totalFabricPattern > 5) style="display:
                            none;" @endif>
                            <div class="form-check">
                              <input class="form-check-input fabric_pattern" name="fabric_pattern" type="checkbox" value="{{$type}}"
                                id="fabric_pattern{{ $loop->index }}">
                              <label class="form-check-label" for="fabric_pattern{{ $loop->index }}">{{$type}}</label>
                            </div>
                            <h6>{{ number_format($fabricPatternCounts[$label]) }}</h6>
                          </div>
                          @endforeach
                          <div class="more">
                            <a href="javascript:void(0)" class="toggle-more-color">Show More</a>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>


                <div class="lession-accrdin">
                  <div class="accordion" id="accordionExample">
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingOne9">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne9"
                          aria-expanded="true" aria-controls="collapseOne9">
                          <div class="welcome-text">
                            <h6>Fabric Formation </h6>
                          </div>
                        </button>
                      </h2>
                      <div id="collapseOne9" class="accordion-collapse collapse" aria-labelledby="headingOne9"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <!-- Always visible items -->
                          @foreach ($fabricFormation as $label => $type)
                          <div class='search-select material-type @if ($loop->index >= 5 && $totalFabricFormation > 5) extra @endif' @if ($loop->index >= 5 &&
                            $totalFabricType > 5) style="display:
                            none;" @endif>
                            <div class="form-check">
                              <input class="form-check-input fabric_formation" name="fabric_formation" type="checkbox" value="{{$type}}" id="formation{{ $loop->index }}">
                              <label class="form-check-label" for="formation{{ $loop->index }}">
                                {{$type}}
                              </label>
                            </div>
                            <h6>{{ number_format($fabricFormationCounts[$label]) }}</h6>
                          </div>
                          @endforeach
                          <!-- "Show More" / "Show Less" button -->
                          <div class="more">
                            <a href="javascript:void(0)" class="toggle-more-formation">Show More</a>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="lession-accrdin">
                  <div class="accordion" id="accordionExample">
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingOne10">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseOne10" aria-expanded="true" aria-controls="collapseOne10">
                          <div class="welcome-text">
                            <h6>Stretch </h6>
                          </div>
                        </button>
                      </h2>
                      <div id="collapseOne10" class="accordion-collapse collapse " aria-labelledby="headingOne10"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">


                          @foreach ($stretchFilter as $label => $type)
                          <div class='search-select material-type @if ($loop->index >= 5 && $totalStretchFilter > 5) extra @endif' @if ($loop->index
                            >= 5 &&
                            $totalStretchFilter > 5) style="display:
                            none;" @endif>
                            <div class="form-check">
                              <input class="form-check-input stretch_filter" name="stretch_filter" type="checkbox" value="{{$type}}"
                                id="stretch_filter{{ $loop->index }}">
                              <label class="form-check-label" for="stretch_filter{{ $loop->index }}">{{$type}}</label>
                            </div>
                            <h6>{{ number_format($stretchFilterCounts[$label]) }}</h6>
                          </div>
                          @endforeach
                        </div>
                      </div>
                    </div>
                  </div>
                </div>



                {{-- Dyed/no Dyed Filter --}}
                <div class="lession-accrdin">
                  <div class="accordion" id="accordionExampleDyed">
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingOne812">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseOne812" aria-expanded="false" aria-controls="collapseOne812">
                          <div class="welcome-text">
                            <h6>Dyed/Non-dyed</h6>
                          </div>
                        </button>
                      </h2>
                      <div id="collapseOne812" class="accordion-collapse collapse" aria-labelledby="headingOne812"
                        data-bs-parent="#accordionExampleDyed">
                        <div class="accordion-body">
                          <!-- First 5 items always visible -->

                          @foreach ($dyedFilter as $label => $type)
                          <div class='search-select material-type @if ($loop->index >= 5 && $totalDyedFilter > 5) extra @endif' @if ($loop->index
                            >= 5 &&
                            $totalDyedFilter > 5) style="display:
                            none;" @endif>
                            <div class="form-check">
                              <input class="form-check-input dyed_filter" name="dyed_filter" type="checkbox" value="{{$type}}"
                                id="dyed_filter{{ $loop->index }}">
                              <label class="form-check-label" for="dyed_filter{{ $loop->index }}">{{$type}}</label>
                            </div>
                            <h6>{{ number_format($dyedFilterCounts[$label]) }}</h6>
                          </div>
                          @endforeach
                          {{-- <div class="more">
                            <a href="javascript:void(0)" class="toggle-more-color">Show More</a>
                          </div> --}}
                        </div>
                      </div>
                    </div>
                  </div>
                </div>


                {{-- Location Filter --}}
                <div class="lession-accrdin">
                  <div class="accordion" id="accordionExampleLocation">
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingOne813">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseOne813" aria-expanded="false" aria-controls="collapseOne813">
                          <div class="welcome-text">
                            <h6>Location</h6>
                          </div>
                        </button>
                      </h2>
                      <div id="collapseOne813" class="accordion-collapse collapse" aria-labelledby="headingOne813"
                        data-bs-parent="#accordionExampleLocation">
                        <div class="accordion-body">
                          <!-- First 5 items always visible -->

                          @foreach ($countries as $label => $type)
                          <div class='search-select material-type @if ($loop->index >= 5 && $totalCountryFilter > 5) extra @endif'
                            @if ($loop->index >= 5 && $totalCountryFilter > 5) style="display: none;" @endif>
                            <div class="form-check">
                              <input class="form-check-input location_filter" name="location_filter" type="checkbox" value="{{$type}}"
                                id="location_filter{{ $loop->index }}">
                              <label class="form-check-label" for="location_filter{{ $loop->index }}">{{$type}}</label>
                            </div>
                            <h6>{{ number_format($locationFilterCounts[$label]) }}</h6>
                          </div>
                          @endforeach
                          {{-- <div class="more">
                            <a href="javascript:void(0)" class="toggle-more-color">Show More</a>
                          </div> --}}
                        </div>
                      </div>
                    </div>
                  </div>
                </div>



                <div class="lession-accrdin">
                  <div class="accordion" id="accordionExampleSameple">
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingOne101">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne101"
                          aria-expanded="true" aria-controls="collapseOne101">
                          <div class="welcome-text">
                            <h6>Sample Offering </h6>
                          </div>
                        </button>
                      </h2>
                      <div id="collapseOne101" class="accordion-collapse collapse " aria-labelledby="headingOne101"
                        data-bs-parent="#accordionExampleSameple">
                        <div class="accordion-body">
                          <div class="avila-mcq">
                            <label class="radio-label ">
                              <input type="radio" name="sample-radio" class="hidden-radio" value="No">
                              <span class="radio-button"></span>
                              <h6> No </h6>
                            </label>
                            <h6>{{$noCountSample}}</h6>
                          </div>

                          <div class="avila-mcq">
                            <label class="radio-label ">
                              <input type="radio" name="sample-radio" class="hidden-radio" value="Yes">
                              <span class="radio-button"></span>
                              <h6> Yes </h6>
                            </label>
                            <h6>{{$yesCountSample}}</h6>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="product-box buyer-circular-marketplace" id="listviewdiv">
              <div class="lising-product">
                @if ($products->count()>0)
                @foreach($products as $product)
                <div class="lp-col" id="orderListContainer">
                  <div class="prod-img">
                    <a href="{{ route('frontend.buyer.buyerProductDetails', $product->id) }}">
                      @if($product->productImage->count() > 0)
                      <img src="{{ asset('storage/productMediaLibrary/' . $product->productImage[0]['image_url']) }}" class="img-fluid"
                        alt="product">
                      @else
                      <img src="{{ asset('img/frontend/parod-1.png') }}" class="img-fluid" alt="{{ $product->product_name }}">
                      @endif
                    </a>
                     <a href="javascript:void(0)" class="favoriteProduct" productId="{{ $product->id }}">
                      <span>
                          @if ($product->favouriteProduct && $product->favouriteProduct->id)
                              <i class="fa-solid fa-heart" style="color: #ff8787;"></i>
                          @else
                              <i class="fa-regular fa-heart"></i>
                          @endif
                      </span>
                  </a>

                  </div>
                  <div class="product-content">
                    <h2><a href="{{ route('frontend.buyer.buyerProductDetails', $product->id) }}">{{ Str::limit($product->product_name, 20, '...')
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



            {{-- Product Listing --}}
            <div class="row mb-4 gridViewdiv inner-gridViewdiv buyerCiculargrid" id="gridViewdiv" style="display: none;">
              @if ($products->count()>0)
              @foreach($products as $product)
              <div class="col-md-12 col-lg-12 col-xl-6 mb-2">
                <div class="gridview-product">
                  <div class="gridview-product-img">
                    <i class="fa-regular fa-heart"></i>
                    @if($product->productImage->count() > 0)
                    <img src="{{ asset('storage/productMediaLibrary/' . $product->productImage[0]['image_url']) }}" class="img-fluid"
                      alt="product">
                    @else
                    <img src="{{ asset('img/frontend/parod-1.png') }}" class="img-fluid" alt="{{ $product->product_name }}">
                    @endif
                  </div>
                  <div class="gvp-text">
                    <div class="gridview-product-content">
                      <h2>{{ Str::limit($product->product_name, 20, '...')}}</h2>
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

            <div class=" pt-0 pt-xl-0 inner-gridViewdiv" id="locationviewdiv" style="display: none;">
              <div class="row g-3">
                <div class="col-xl-6 col-lg-7 col-md-12 order-md-1 order-sm-2">
                  <div class="row g-3 gridlocationView">
                    @if ($products->count()>0)
                    @foreach($products as $product)
                    <div class="col-lg-6 col-xl-3 col-sm-4 col-12 fty-lp">
                      <div class="lp-col mb-0">
                        <div class="prod-img">
                          @if($product->productImage->count() > 0)
                          <img src="{{ asset('storage/productMediaLibrary/' . $product->productImage[0]['image_url']) }}" class="img-fluid"
                            alt="product">
                            <span><i class="fa-regular fa-heart"></i></span>
                          @else
                          <img src="{{ asset('img/frontend/parod-1.png') }}" class="img-fluid" alt="{{ $product->product_name }}">
                          <span><i class="fa-regular fa-heart"></i></span>
                          @endif
                        </div>
                        <div class="product-content">
                          <h2>
                            <h2>{{ Str::limit($product->product_name, 20, '...')}}</h2> &amp;
                          </h2>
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
                        <div class="color-picker">
                        </div>
                      </div>
                    </div>
                    @endforeach
                    @endif
                  </div>
                </div>

                <div class="col-xl-6 col-lg-5 col-md-12 order-md-2 order-sm-1">
                  <div class="map-product">
                    <div id="map" style="height: 100vh; width: 100%;"></div>
                  </div>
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
  <div class="loaded loderClass" style="display:none">
    <div id="loader-wrapper" style="visibility: visible;">
      <div id="loader"></div>
      <div class="loader-section section-left"></div>
      <div class="loader-section section-right"></div>
    </div>
  </div>
</section>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<!--<script src="https://maps.googleapis.com/maps/api/js?key=<?php //echo env('GOOGLE_MAP_API_KEY') ?>" defer ></script>-->




<script>
  $(document).ready(function () {

      const urlParams = new URLSearchParams(window.location.search);
      var  view = urlParams.get('view');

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


      const materialTypes = urlParams.get('material_type');
      const fabricTypes = urlParams.get('fabric_type');
      const colours = urlParams.get('colour');
      const fabricFormations = urlParams.get('fabric_formation');
      const stretch = urlParams.get('stretch');
      const moq = urlParams.get('moq');
      const widthFrom = urlParams.get('width_from');
      const widthTo = urlParams.get('width_to');
      const priceFrom = urlParams.get('price_from');
      const priceTo = urlParams.get('price_to');
      const sampleOffering = urlParams.get('sample_offering');
      const searchTerm = urlParams.get('search_term');
      const fabricPattern = urlParams.get('fabric_pattern');
      const dyed = urlParams.get('dyed');
      const countryTypesString = urlParams.get('country_type') || '';


      if (materialTypes) {
          const selectedMaterialTypes = materialTypes.split(',');
          $('.material_type').each(function () {
              const checkboxValue = $(this).val();

              if (selectedMaterialTypes.includes(checkboxValue)) {
                  $(this).prop('checked', true);
              }
          });
      }

      if (fabricTypes) {
          const selectedFabricTypes = fabricTypes.split(',');
          $('.fabric_type').each(function () {
              const checkboxValue = $(this).val();
              if (selectedFabricTypes.includes(checkboxValue)) {
                  $(this).prop('checked', true);
              }
          });

          $('#collapseOne2').collapse('show');
          $('#headingOne2').removeClass('collapsed');
      }

      if (fabricPattern) {
          const selectedFabricPattern = fabricPattern.split(',');
          $('.fabric_pattern').each(function () {
              const checkboxValue = $(this).val();
              if (selectedFabricPattern.includes(checkboxValue)) {
                  $(this).prop('checked', true);
              }
          });

          $('#collapseOne811').collapse('show');
          $('#headingOne811').removeClass('collapsed');
      }

      if (dyed) {
          const selectedDyed = dyed.split(',');
          $('.dyed_filter').each(function () {
              const checkboxValue = $(this).val();
              if (selectedDyed.includes(checkboxValue)) {
                  $(this).prop('checked', true);
              }
          });

          $('#collapseOne812').collapse('show');
          $('#headingOne812').removeClass('collapsed');
      }

      if (countryTypesString) {
          const selectedLocationCountry = countryTypesString.split(',');
          $('.location_filter').each(function () {
              const checkboxValue = $(this).val();
              if (selectedLocationCountry.includes(checkboxValue)) {
                  $(this).prop('checked', true);
              }
          });

          $('#collapseOne813').collapse('show');
          $('#headingOne813').removeClass('collapsed');
      }

      if (colours) {
          const selectedColours = colours.split(',');
          $('.colour_filter').each(function () {
              const checkboxValue = $(this).val();
              if (selectedColours.includes(checkboxValue)) {
                  $(this).prop('checked', true);
              }
          });

          $('#collapseOne8').collapse('show');
          $('#headingOne8').removeClass('collapsed');
      }

      if (fabricFormations) {
          const selectedFabricFormations = fabricFormations.split(',');
          $('.fabric_formation').each(function () {
              const checkboxValue = $(this).val();
              if (selectedFabricFormations.includes(checkboxValue)) {
                  $(this).prop('checked', true);
              }
          });

          $('#collapseOne9').collapse('show');
          $('#headingOne9').removeClass('collapsed');
      }

      if (stretch) {
          const selectedStretch = stretch.split(',');
          $('.stretch_filter').each(function () {
          const checkboxValue = $(this).val();
          if (selectedStretch.includes(checkboxValue)) {
          $(this).prop('checked', true);
          }
          });

          $('#collapseOne10').collapse('show');
          $('#headingOne10').removeClass('collapsed');

      }

      if (sampleOffering) {
          $(`input[name="sample-radio"][value="${sampleOffering}"]`).prop('checked', true);
          $('#collapseOne101').collapse('show');
          $('#headingOne101').removeClass('collapsed');
      }

      if (moq) {
          $(`input[name="moq-radio"][value="${moq}"]`).prop('checked', true);
          $('#collapseOne5').collapse('show');
          $('#headingOne5').removeClass('collapsed');
      }

      if (widthFrom) {
        $('#width_from').val(widthFrom);
        $('#collapseOne3').collapse('show');
        $('#headingOne3').removeClass('collapsed');
      }

      if (widthTo) {
          $('#width_to').val(widthTo);
          $('#collapseOne3').collapse('show');
          $('#headingOne3').removeClass('collapsed');
      }

      if (priceFrom) {
        $('#price_from').val(priceFrom);
        $('#collapseOne6').collapse('show');
        $('#headingOne6').removeClass('collapsed');
      }

      if (priceTo) {
          $('#price_to').val(priceTo);
          $('#collapseOne6').collapse('show');
          $('#headingOne6').removeClass('collapsed');
      }
  });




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
    let encodedMaterialTypesString = urlParams.get('material_type') || '';
    let encodedCountryTypesString = urlParams.get('country_type') || '';
    let encodedFabricTypesString = urlParams.get('fabric_type') || '';
    let encodedFabricPatternString = urlParams.get('fabric_pattern') || '';
    let encodedColoursString = urlParams.get('colour') || '';
    let encodedFabricFormationString = urlParams.get('fabric_formation') || '';
    let stretchString = urlParams.get('stretch') || '';
    let sampleString = urlParams.get('sample_offering') || '';
    let searchTerm = urlParams.get('search_term') || '';
    let moqString = urlParams.get('moq') || '';
    let widthFromValue = urlParams.get('width_from') || '';
    let widthToValue = urlParams.get('width_to') || '';
    let priceFrom = urlParams.get('price_from') || '';
    let priceTo = urlParams.get('price_to') || '';
    let dyed = urlParams.get('dyed') || '';
    let perPage =30;


    loadOrders(page, view,sortBy, encodedMaterialTypesString,encodedCountryTypesString,encodedFabricTypesString,encodedColoursString,encodedFabricFormationString,stretchString,sampleString,moqString,widthFromValue,widthToValue,priceFrom,priceTo,searchTerm,encodedFabricPatternString,dyed,perPage);

    // Handle grid view button click
    $('.searchButton').on('click', function () {
      $(this).hide();
      $('.searchdiv').show();
    });

    $('#gridViewButton').on('click', function () {
        view = 'grid';
        $(this).css('pointer-events', 'none');
        $('#listViewButton').css('pointer-events', '');
        $('#locationViewButton').css('pointer-events', '');
        $('#locationViewButton').css('filter', '');
        $('#gridViewButton').css('filter', 'invert(40%) sepia(100%) saturate(300%) hue-rotate(-20deg) brightness(90%)');
        $('#listViewButton').css('filter', 'invert(84%) sepia(8%) saturate(5%) hue-rotate(5deg) brightness(90%) contrast(90%)');
        updateContent(page, view,sortBy,encodedMaterialTypesString,encodedCountryTypesString,encodedFabricTypesString,encodedColoursString,encodedFabricFormationString,stretchString,sampleString,moqString,widthFromValue,widthToValue,priceFrom,priceTo,searchTerm,encodedFabricPatternString,dyed);
        updateHeadingWithFilters();
    });

    // Handle list view button click
    $('#listViewButton').on('click', function () {
        view = 'list';
        $(this).css('pointer-events', 'none');
        $(this).css('filter', '');
        $('#gridViewButton').css('pointer-events', '');
        $('#locationViewButton').css('pointer-events', '');
        $('#locationViewButton').css('filter', '');
        $('#listViewButton').css('filter', 'invert(40%) sepia(100%) saturate(300%) hue-rotate(-20deg) brightness(90%)');
        $('#gridViewButton').css('filter', '');
        updateContent(page, view,sortBy,encodedMaterialTypesString,encodedCountryTypesString,encodedFabricTypesString,encodedColoursString,encodedFabricFormationString,stretchString,sampleString,moqString,widthFromValue,widthToValue,priceFrom,priceTo,searchTerm,encodedFabricPatternString,dyed);
        updateHeadingWithFilters();
    });

    // Handle location view button click
    $('#locationViewButton').on('click', function () {
        view = 'location';
        $(this).css('pointer-events', 'none');
        $('#gridViewButton').css('pointer-events', '');
        $('#listViewButton').css('pointer-events', '');
        $('#gridViewButton').css('filter', '');
        $('#locationViewButton').css('filter', 'invert(40%) sepia(100%) saturate(300%) hue-rotate(-20deg) brightness(90%)');
        $('#listViewButton').css('filter', 'invert(84%) sepia(8%) saturate(5%) hue-rotate(5deg) brightness(90%) contrast(90%)');
        updateContent(page, view,sortBy,encodedMaterialTypesString,encodedCountryTypesString,encodedFabricTypesString,encodedColoursString,encodedFabricFormationString,stretchString,sampleString,moqString,widthFromValue,widthToValue,priceFrom,priceTo,searchTerm,encodedFabricPatternString,dyed);
        updateHeadingWithFilters();
    });

    // Material Type filter
    $(document).on('click', '.material_type', function () {
        let materialTypes = [];
        $('.material_type:checked').each(function () {
            materialTypes.push($(this).val());
        });

        const materialTypesString = materialTypes.join(',');
        encodedMaterialTypesString = encodeURIComponent(materialTypesString);
        updateContent(page, view, sortBy,encodedMaterialTypesString,encodedCountryTypesString,encodedFabricTypesString,encodedColoursString,encodedFabricFormationString,stretchString,sampleString,moqString,widthFromValue,widthToValue,priceFrom,priceTo,searchTerm,encodedFabricPatternString,dyed);
        updateHeadingWithFilters();
    });

    // Fabric Type filter
    $(document).on('click', '.fabric_type', function () {
        let fabricTypes = [];
        $('.fabric_type:checked').each(function () {
            fabricTypes.push($(this).val());
        });

        const fabricTypesString = fabricTypes.join(',');
        encodedFabricTypesString = encodeURIComponent(fabricTypesString);
        updateContent(page, view, sortBy,encodedMaterialTypesString,encodedCountryTypesString,encodedFabricTypesString,encodedColoursString,encodedFabricFormationString,stretchString,sampleString,moqString,widthFromValue,widthToValue,priceFrom,priceTo,searchTerm,encodedFabricPatternString,dyed);
        updateHeadingWithFilters();
    });

    // Fabric pattern filter
    $(document).on('click', '.fabric_pattern', function () {
        let fabricPattern = [];
        $('.fabric_pattern:checked').each(function () {
            fabricPattern.push($(this).val());
        });

        const fabricPatternString = fabricPattern.join(',');
        encodedFabricPatternString = encodeURIComponent(fabricPatternString);
        updateContent(page, view, sortBy,encodedMaterialTypesString,encodedCountryTypesString,encodedFabricTypesString,encodedColoursString,encodedFabricFormationString,stretchString,sampleString,moqString,widthFromValue,widthToValue,priceFrom,priceTo,searchTerm,encodedFabricPatternString,dyed);
        updateHeadingWithFilters();
    });

    // Dyed- NonDyed filter
    $(document).on('click', '.dyed_filter', function () {
        let dyedFilter = [];
        $('.dyed_filter:checked').each(function () {
            dyedFilter.push($(this).val());
        });

        const dyedFilterString = dyedFilter.join(',');
        dyed = encodeURIComponent(dyedFilterString);
        updateContent(page, view, sortBy,encodedMaterialTypesString,encodedCountryTypesString,encodedFabricTypesString,encodedColoursString,encodedFabricFormationString,stretchString,sampleString,moqString,widthFromValue,widthToValue,priceFrom,priceTo,searchTerm,encodedFabricPatternString,dyed);
        updateHeadingWithFilters();
    });


    // Location filter
    $(document).on('click', '.location_filter', function () {
        let locationFilter = [];
        $('.location_filter:checked').each(function () {
            locationFilter.push($(this).val());
        });

        const locationFilterString = locationFilter.join(',');
        encodedCountryTypesString = encodeURIComponent(locationFilterString);
        updateContent(page, view, sortBy,encodedMaterialTypesString,encodedCountryTypesString,encodedFabricTypesString,encodedColoursString,encodedFabricFormationString,stretchString,sampleString,moqString,widthFromValue,widthToValue,priceFrom,priceTo,searchTerm,encodedFabricPatternString,dyed);
        updateHeadingWithFilters();
    });


    // Fabric Formation Filter
    $(document).on('click', '.fabric_formation', function () {
      let fabricFormations = [];
      $('.fabric_formation:checked').each(function () {
          fabricFormations.push($(this).val());
      });

      const fabricFormationString = fabricFormations.join(',');
      encodedFabricFormationString = encodeURIComponent(fabricFormationString);
      updateContent(page, view, sortBy, encodedMaterialTypesString,encodedCountryTypesString, encodedFabricTypesString, encodedColoursString, encodedFabricFormationString, stretchString, sampleString, moqString, widthFromValue, widthToValue, priceFrom, priceTo, searchTerm, encodedFabricPatternString,dyed);
      updateHeadingWithFilters();
    });

    // Colour Type filter
    $(document).on('click', '.colour_filter', function () {
        let colours = [];
        $('.colour_filter:checked').each(function () {
            colours.push($(this).val());
        });

        const coloursString = colours.join(',');
        encodedColoursString = encodeURIComponent(coloursString);

        updateContent(page, view, sortBy,encodedMaterialTypesString,encodedCountryTypesString,encodedFabricTypesString,encodedColoursString,encodedFabricFormationString,stretchString,sampleString,moqString,widthFromValue,widthToValue,priceFrom,priceTo,searchTerm, encodedFabricPatternString,dyed);
        updateHeadingWithFilters();
    });


    // Stretch filter
    $(document).on('click', '.stretch_filter', function () {
        let stretchFilter = [];
        $('.stretch_filter:checked').each(function () {
            stretchFilter.push($(this).val());
        });

        const stretchFilterString = stretchFilter.join(',');
        stretchString = encodeURIComponent(stretchFilterString);
        updateContent(page, view, sortBy,encodedMaterialTypesString,encodedCountryTypesString,encodedFabricTypesString,encodedColoursString,encodedFabricFormationString,stretchString,sampleString,moqString,widthFromValue,widthToValue,priceFrom,priceTo,searchTerm,encodedFabricPatternString,dyed);
        updateHeadingWithFilters();
    });

     // Sample Offering filter
    $(document).on('click', 'input[name="sample-radio"]', function () {
        sampleString = $(this).val(); // Get the value of the selected radio button

        updateContent(page, view, sortBy,encodedMaterialTypesString,encodedCountryTypesString,encodedFabricTypesString,encodedColoursString,encodedFabricFormationString,stretchString,sampleString,moqString,widthFromValue,widthToValue,priceFrom,priceTo,searchTerm, encodedFabricPatternString,dyed);
        updateHeadingWithFilters();
    });

    // MOQ filter
    $(document).on('click', 'input[name="moq-radio"]', function () {
        moqString = $(this).val(); // Get the value of the selected radio button
        updateContent(page, view,
        sortBy,encodedMaterialTypesString,encodedCountryTypesString,encodedFabricTypesString,encodedColoursString,encodedFabricFormationString,stretchString,sampleString,moqString,widthFromValue,widthToValue,priceFrom,priceTo,searchTerm, encodedFabricPatternString,dyed);
        updateHeadingWithFilters();
    });

    // Function to get URL parameters
    function getUrlParameter(name) {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get(name);
    }

    // Function to check the correct price radio button
    function checkSelectedPriceFilter() {
        const priceFrom = parseInt(getUrlParameter('price_from')) || 0;
        const priceTo = parseInt(getUrlParameter('price_to')) || 10000;

        let selectedLabel = null;

        // Find the correct label by comparing the range
        Object.keys(priceRanges).forEach(label => {
            const [min, max] = priceRanges[label];
            if (priceFrom === min && priceTo === max) {
                selectedLabel = label;
            }
        });

        // Check the corresponding radio button
        if (selectedLabel) {
            $(`input[name="price-radio"][value="${selectedLabel}"]`).prop('checked', true);
        }
    }

    // Call this function when the page loads
    $(document).ready(function () {
        checkSelectedPriceFilter();
    });

    const priceRanges = {
        'Under £5': [0, 5],
        'Under £10': [5, 10],
        'Under £20': [10, 20],
        'Under £25': [20, 25],
        'Under £50': [25, 50]
    };

    // Price filter
    $(document).on('click', 'input[name="price-radio"]', function () {
        let selectedPriceLabel = $(this).val();
        let [priceFrom, priceTo] = priceRanges[selectedPriceLabel] || [0, 10000]; // Default range if not found

        updateContent(page, view,
        sortBy,encodedMaterialTypesString,encodedCountryTypesString,encodedFabricTypesString,encodedColoursString,encodedFabricFormationString,stretchString,sampleString,moqString,widthFromValue,widthToValue,priceFrom,priceTo,searchTerm, encodedFabricPatternString,dyed);
        updateHeadingWithFilters();
    });


    //  Width filter
    $(document).on('blur', '#width_from, #width_to', function () {
        widthFromValue = $('#width_from').val(); // Get the value of width_from input
        widthToValue = $('#width_to').val(); // Get the value of width_to input

        widthFromValue = widthFromValue ? parseFloat(widthFromValue) : '';
        widthToValue = widthToValue ? parseFloat(widthToValue) : '';

        // Call the updateContent function with all parameters
        updateContent(page,view,sortBy,encodedMaterialTypesString,encodedCountryTypesString,encodedFabricTypesString,encodedColoursString,encodedFabricFormationString,
            stretchString,sampleString,moqString,widthFromValue,widthToValue,priceFrom,priceTo,searchTerm,encodedFabricPatternString,dyed);
            updateHeadingWithFilters();
    });


    //  Price filter
    $(document).on('blur', '#price_from, #price_to', function () {
        priceFrom = $('#price_from').val(); // Get the value of width_from input
        priceTo = $('#price_to').val(); // Get the value of width_to input

        priceFrom = priceFrom ? parseFloat(priceFrom) : '';
        priceTo = priceTo ? parseFloat(priceTo) : '';

        // Call the updateContent function with all parameters
        updateContent(page,view,sortBy,encodedMaterialTypesString,encodedCountryTypesString,encodedFabricTypesString,encodedColoursString,encodedFabricFormationString,
            stretchString,sampleString,moqString,widthFromValue,widthToValue,priceFrom,priceTo,searchTerm, encodedFabricPatternString,dyed);
            updateHeadingWithFilters();
    });

    $('.locationsortBy').on('click', function () {
        $('.locationsortBy').parent().removeClass('active');

        // Add active class to the clicked filter
        $(this).parent().addClass('active');
        const selectedSort = $(this).text().trim().toLowerCase().replace(/\s+/g, '-');
        sortBy = selectedSort;
        updateContent(page, view, sortBy,encodedMaterialTypesString,encodedCountryTypesString,encodedFabricTypesString,encodedColoursString,encodedFabricFormationString,stretchString,sampleString,moqString,widthFromValue,widthToValue,priceFrom,priceTo,searchTerm, encodedFabricPatternString,dyed);
        updateHeadingWithFilters();
    });

    // Handle pagination click
    $(document).on('click', '.pagination a', function (event) {
        event.preventDefault();
        if (isRequestInProgress) return;
        const newPage = $(this).attr('href').split('page=')[1];
        updateContent(newPage, view,
        sortBy,encodedMaterialTypesString,encodedCountryTypesString,encodedFabricTypesString,encodedColoursString,encodedFabricFormationString,stretchString,sampleString,moqString,widthFromValue,widthToValue,priceFrom,priceTo,searchTerm,encodedFabricPatternString,dyed);
    });

    $("#items").on("change", function () {
         perPage = $(this).val();

         loadOrders(page, view,sortBy, encodedMaterialTypesString,encodedCountryTypesString,encodedFabricTypesString,encodedColoursString,encodedFabricFormationString,stretchString,sampleString,moqString,widthFromValue,widthToValue,priceFrom,priceTo,searchTerm,encodedFabricPatternString,dyed,perPage);
         window.history.pushState(null, null, `?page=1&view=${view}&sort=${sortBy}&material_type=${encodedMaterialTypesString}&fabric_type=${encodedFabricTypesString}&colour=${encodedColoursString}&fabric_formation=${encodedFabricFormationString}&stretch=${stretchString}&sample_offering=${sampleString}&moq=${moqString}&width_from=${widthFromValue}&width_to=${widthToValue}&price_from=${priceFrom}&price_to=${priceTo}&search_term=${searchTerm}&fabric_pattern=${encodedFabricPatternString}&dyed=${dyed}&country_type=${encodedCountryTypesString}`);
    });

    // Function to update the content and the URL
    function updateContent(page, view, sortBy,encodedMaterialTypesString,encodedCountryTypesString,encodedFabricTypesString,encodedColoursString,encodedFabricFormationString,stretchString,sampleString,moqString,widthFromValue,widthToValue,priceFrom,priceTo,searchTerm,encodedFabricPatternString,dyed) {

        window.history.pushState(null, null, `?page=${page}&view=${view}&sort=${sortBy}&material_type=${encodedMaterialTypesString}&fabric_type=${encodedFabricTypesString}&colour=${encodedColoursString}&fabric_formation=${encodedFabricFormationString}&stretch=${stretchString}&sample_offering=${sampleString}&moq=${moqString}&width_from=${widthFromValue}&width_to=${widthToValue}&price_from=${priceFrom}&price_to=${priceTo}&search_term=${searchTerm}&fabric_pattern=${encodedFabricPatternString}&dyed=${dyed}&country_type=${encodedCountryTypesString}`);

        loadOrders(page, view, sortBy, encodedMaterialTypesString,encodedCountryTypesString,encodedFabricTypesString,encodedColoursString,encodedFabricFormationString,stretchString,sampleString,moqString,widthFromValue,widthToValue,priceFrom,priceTo,searchTerm,encodedFabricPatternString,dyed,perPage);
    }

    // Function to load orders based on page and view
    function loadOrders(page, view,sortBy, encodedMaterialTypesString,encodedCountryTypesString,encodedFabricTypesString,encodedColoursString,encodedFabricFormationString,stretchString,sampleString,moqString,widthFromValue,widthToValue,priceFrom,priceTo,searchTerm,encodedFabricPatternString,dyed,perPage) {

        if (isRequestInProgress) return;

        $.ajax({
            url: "{{ route('frontend.buyer.circularMarketPlaceData') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                page: page,
                view: view,
                sortBy:sortBy,
                materialType:encodedMaterialTypesString,
                countryType:encodedCountryTypesString,
                fabricType:encodedFabricTypesString,
                fabricPattern:encodedFabricPatternString,
                colour:encodedColoursString,
                fabricFormation:encodedFabricFormationString,
                stretch:stretchString,
                sample:sampleString,
                moq:moqString,
                widthFrom:widthFromValue,
                widthTo:widthToValue,
                priceFrom:priceFrom,
                priceTo:priceTo,
                searchTerm:searchTerm,
                dyed:dyed,
                perPage: perPage,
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

        if (productData && Array.isArray(productData)) {
            productData.forEach((item) => {
                const productName = item.product_name || "N/A";
                const productPrice = item.price ? `£${item.price} /m` : "Price not available";
                const availableQuantity = item.stock_quantity ? `${item.stock_quantity} m` : "Out of stock";

                orderListContainer.append(`
                    <div class="lp-col">
                        <div class="prod-img">
                            <a href="{{ route('frontend.buyer.buyerProductDetails') }}?id=${item.id}">
                            ${item.product_image && item.product_image.length > 0
                            ? `<img src="${baseUrl}/storage/productMediaLibrary/${item.product_image[0].image_url}" class="img-fluid"
                                alt="image">`
                            : `<img src="{{ asset('img/frontend/parod-1.png') }}" class="img-fluid" alt="product">`
                            }
                            </a>
                            <a href="#" class="favoriteProduct" productId="${item.id}">
                            <span>
                                ${item.favourite_product && item.favourite_product.id
                                ? `<i class="fa-solid fa-heart" style="color: #ff8787;"></i>`
                                : `<i class="fa-regular fa-heart"></i>`}
                            </span>
                            </a>
                        </div>
                        <div class="product-content">
                            <h2><a href="{{ route('frontend.buyer.buyerProductDetails') }}?id=${item.id}">${truncateText(productName, 20)}</a></h2>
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
            });

            if (productData.length < 1) {
                orderListContainer.html('<p>No products available</p>');
            }
        } else {
            orderListContainer.html('<p>No products available</p>');
        }
    } else if (view == 'grid') {
        const orderListContainer = $('.gridViewdiv');
        orderListContainer.empty();

        if (productData && Array.isArray(productData)) {
            productData.forEach((item) => {
                const productName = item.product_name || "N/A";
                const productPrice = item.price ? `£${item.price}` : "Price not available";
                const availableQuantity = item.stock_quantity ? `${item.stock_quantity} m` : "Out of stock";

                orderListContainer.append(`
                    <div class="col-md-12 col-lg-12 col-xl-6 mb-2 gridViewC">
                        <div class="gridview-product">
                            <div class="gridview-product-img">
                                <div href="#" class="favoriteProduct" productId="${item.id}">
                                    ${item.favourite_product && item.favourite_product.id
                                    ? `<i class="fa-solid fa-heart" style="color: #ff8787;"></i>`
                                    : `<i class="fa-regular fa-heart"></i>`}
                                </div>
                                <a href="{{ route('frontend.buyer.buyerProductDetails') }}?id=${item.id}">
                                ${item.product_image && item.product_image.length > 0
                                ? `<img src="${baseUrl}/storage/productMediaLibrary/${item.product_image[0].image_url}" class="img-fluid"
                                    alt="image">`
                                : `<img src="{{ asset('img/frontend/parod-1.png') }}" class="img-fluid" alt="product">`
                                }
                                </a>
                            </div>
                            <div class="gvp-text">
                                <div class="gridview-product-content">
                                    <a href="{{ route('frontend.buyer.buyerProductDetails') }}?id=${item.id}"><h2>${truncateText(productName, 20)}</h2></a>
                                </div>
                                <div class="color-picker" style="background-color: ${item.colour};">
                                </div>
                                <div class="product-price">
                                    <div class="roduct-price-kg">
                                        <span>PRICE </span>
                                        <h6>${productPrice} /m</h6>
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
            });

            if (productData.length < 1) {
                orderListContainer.html('<p>No products available</p>');
            }
        } else {
            orderListContainer.html('<p>No products available</p>');
        }
    } else if (view =='location') {
        const orderListContainer = $('.gridlocationView');
        orderListContainer.empty();

        if (productData && Array.isArray(productData)) {
            let productMap = [];
            productData.forEach((item) => {
                const productName = item.product_name || "N/A";
                const productPrice = item.price ? `£${item.price} /m` : "Price not available";
                const availableQuantity = item.stock_quantity ? `${item.stock_quantity} m` : "Out of stock";

                let cityLocation = JSON.parse(item.location_city_regionlatlang);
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
                    <div class="col-lg-6 col-xl-6 col-sm-4 col-12 fty-lp">
                        <div class="lp-col mb-0">
                            <div class="prod-img">
                                <a href="{{ route('frontend.buyer.buyerProductDetails') }}?id=${item.id}">
                                    ${item.product_image && item.product_image.length > 0
                                    ? `<img src="${baseUrl}/storage/productMediaLibrary/${item.product_image[0].image_url}" class="img-fluid"
                                    alt="image">`
                                    : `<img src="{{ asset('img/frontend/parod-1.png') }}" class="img-fluid" alt="product">`
                                    }
                                </a>
                                <a href="#" class="favoriteProduct" productId="${item.id}">
                                    <span>
                                    ${item.favourite_product && item.favourite_product.id
                                    ? `<i class="fa-solid fa-heart" style="color: #ff8787;"></i>`
                                    : `<i class="fa-regular fa-heart"></i>`}
                                    </span>
                                </a>
                            </div>
                            <div class="product-content">
                                <a href="{{ route('frontend.buyer.buyerProductDetails') }}?id=${item.id}">
                                <h2>${truncateText(productName, 20)}</h2>
                                </a>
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
            });

            initMap(productMap);

            if (productData.length < 1) {
                orderListContainer.html('<p>No products available</p>');
            }
        } else {
            orderListContainer.html('<p>No products available</p>');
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
        ? `<li><a href="?page=${current_page + 1}"> <span class="next"> Next </span> <img src="{{ asset('img/frontend/arrow-right.svg')}}" alt="arrow" class="img-fluid"> </a></li>`
        : `<li class="disabled"><a href="javascript:void(0);"> <span class="next"> Next </span> <img src="{{ asset('img/frontend/arrow-right.svg')}}" alt="arrow" class="img-fluid"> </a></li>`;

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

<script>
  $(document).ready(function () {
    // Initially show only the first 5 items
    $('.material-item').slice(0, 5).show();

    // Show More / Show Less functionality
    $('.toggle-more-material').on('click', function (e) {
        e.preventDefault();
        const hiddenItems = $('.material-item:hidden');

        if (hiddenItems.length > 0) {
            hiddenItems.slice(0, 5).slideDown(); // Show 5 more items
            if ($('.material-item:hidden').length === 0) {
                $(this).text('Show Less'); // Update button text
            }
        } else {
            $('.material-item').slice(5).slideUp(); // Hide items after the first 5
            $(this).text('Show More'); // Reset button text
        }
    });
});




$(document).ready(function () {
  // Toggle the extra items visibility and button text
  $('.toggle-more-color, .toggle-more-fabric, .toggle-more-formation').on('click', function () {
    const extraItems = $(this).closest('.accordion-body').find('.extra');
    const isHidden = extraItems.is(':hidden');

    if (isHidden) {
      extraItems.slideDown(); // Show hidden items
      $(this).text('Show Less');
    } else {
      extraItems.slideUp(); // Hide extra items
      $(this).text('Show More');
    }
  });
});

// Function to parse URL parameters
// function getUrlParams(url) {
//     const params = new URLSearchParams(url.split('?')[1]);
//     const filters = {};

//     for (const [key, value] of params) {
//         if (value) {
//             filters[key] = decodeURIComponent(value); // Decode URL encoded values
//         }
//     }

//     return filters;
// }

function getUrlParams(url) {
    const params = new URLSearchParams(url.split('?')[1]);
    const filters = {};

    for (const [key, value] of params) {
        if (value) {
            try {
                let decodedValue = decodeURIComponent(value); // Decode the value

                // Handle comma-separated values as an array
                filters[key] = decodedValue.includes(',')
                    ? decodedValue.split(',').map(item => item.trim())
                    : decodedValue;
            } catch (e) {
                console.warn(`Error decoding ${value}: ${e.message}`);
                filters[key] = value; // Use the raw value if decoding fails
            }
        }
    }

    return filters;
}

// Function to update the heading
function updateHeadingWithFilters() {
  const url = window.location.href; // Get the current URL
  const filters = getUrlParams(url);

  const heading = document.getElementById('selected-filters-heading'); // Replace with your heading element ID
  const heading_filter = document.getElementById('selected-filters-heading-search');
  let filterText = '';

  // Map your parameters to readable labels
  const filterLabels = {
    'material_type': 'Material Type',
    'country_type': 'Country',
    'fabric_type': 'Fabric Type',
    'fabric_pattern': 'Fabric Pattern',
    'fabric_formation': 'Fabric Formation',
    'colour': 'Colour',
    'stretch': 'Stretch',
    'sample_offering': 'Sample Offering',
    'moq': 'MOQ',
    'width_from': 'Width From',
    'width_to': 'Width To',
    'price_from': 'Price From',
    'price_to': 'Price To',
    'search_term': 'Search Term',
    'dyed': 'Dyed'
  };

  // Check if both price_from and price_to are present and combine them as a "Price Range"
  if (filters['price_from'] && filters['price_to']) {
    const priceRange = `Price Range: ${filters['price_from']} - ${filters['price_to']}`;
    filterText += `<div class="filter-by">
      <p>Price Range</p><button onclick="removeFilter('price_from')">${priceRange} <img
          src="{{ asset('img/frontend/cross.svg')}}" class="img-fluid" alt="cross"></button>
    </div>`;
  }

  // Check if both width_from and width_to are present and combine them as a "Width Range"
  if (filters['width_from'] && filters['width_to']) {
    const widthRange = `Width Range: ${filters['width_from']} - ${filters['width_to']}`;
    filterText += `<div class="filter-by">
      <p>Width Range</p><button onclick="removeFilter('width_from')">${widthRange} <img
          src="{{ asset('img/frontend/cross.svg')}}" class="img-fluid" alt="cross"></button>
    </div>`;
  }

  // Iterate over other filters and display them
  for (const [key, value] of Object.entries(filters)) {
    if (filterLabels[key] && key !== 'price_from' && key !== 'price_to' && key !== 'width_from' && key !== 'width_to') {
    filterText += `<div class="filter-by">
      <p>${filterLabels[key]}</p><button onclick="removeFilter('${key}')">
        ${value}
        <img src="{{ asset('img/frontend/cross.svg')}}" class="img-fluid" alt="cross">
      </button>
    </div>`;
    }
  }

  // Update the heading with the selected filters
  heading.innerHTML = filterText || '';
  heading_filter.innerHTML = filterText || '';
}


function removeFilter(filterKey) {

    const url = new URL(window.location.href);
    const params = new URLSearchParams(url.search);

    $(".loader").show();

    // Remove the filter from the URL
    params.delete(filterKey);
    if (filterKey === 'price_from') {
        params.delete('price_to');
    } else if (filterKey === 'price_to') {
        params.delete('price_from');
    }

    if (filterKey === 'width_from') {
        params.delete('width_to');
    } else if (filterKey === 'width_to') {
        params.delete('width_from');
    }

    history.pushState(null, '', `${url.pathname}?${params.toString()}`);
    updateHeadingWithFilters();
    location.reload();
}


function removeFilterSearch(filterKey) {

    const url = new URL(window.location.href);
    const params = new URLSearchParams(url.search);

    // Remove the filter from the URL
    params.delete(filterKey);
    if (filterKey === 'price_from') {
        params.delete('price_to');
    } else if (filterKey === 'price_to') {
        params.delete('price_from');
    }

    if (filterKey === 'width_from') {
        params.delete('width_to');
    } else if (filterKey === 'width_to') {
        params.delete('width_from');
    }

    history.pushState(null, '', `${url.pathname}?${params.toString()}`);
    updateHeadingWithFilters();
}

// Call the function on page load
document.addEventListener('DOMContentLoaded', updateHeadingWithFilters);

document.querySelectorAll('input[name="stretch-radio"]').forEach((radio) => {
    radio.addEventListener('change', function () {
        const url = new URL(window.location.href);
        const params = new URLSearchParams(url.search);

        // Update only the 'stretch' filter in the query string
        if (this.checked) {
            params.set('stretch', this.value); // Set the new stretch value
        }

        // Preserve all other filters
        history.pushState(null, '', `${url.pathname}?${params.toString()}`);

        // Update the heading with the remaining filters
        updateHeadingWithFilters();
    });
});

document.querySelectorAll('input[name="sample-radio"]').forEach((radio) => {
    radio.addEventListener('change', function () {
        const url = new URL(window.location.href);
        const params = new URLSearchParams(url.search);

        // Update only the 'stretch' filter in the query string
        if (this.checked) {
            params.set('sample_offering', this.value); // Set the new stretch value
        }

        // Preserve all other filters
        history.pushState(null, '', `${url.pathname}?${params.toString()}`);

        // Update the heading with the remaining filters
        updateHeadingWithFilters();
    });
});
function truncateText(text, maxLength) {
    return text.length > maxLength ? text.substring(0, maxLength) + "..." : text;
}
</script>
@endsection
