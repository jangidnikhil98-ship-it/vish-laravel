@php
$totalproducts = \App\Models\Products::count();

    //Price Rahnge filter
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

    //Material Type filter
    $materialTypes = config('constant.MaterialType');
    $totalMaterialType = count($materialTypes);
    $materialTypesCounts = [];

    foreach ($materialTypes as $label => $type) {
        $materialTypesCounts[$label] = \App\Models\Products::where('material_type', $type)->count();
    }

    //Sample Offering filter
    $yesCount = \App\Models\Products::where('sample_offering', 1)->count();
    $noCount = \App\Models\Products::where('sample_offering', 0)->count();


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

    //=====Fabric Type Filter
    $fabricTypes = config('constant.FabricType');
    $totalFabricType = count($fabricTypes);

    $fabricTypesCounts = [];
    foreach ($fabricTypes as $label => $type) {
        $fabricTypesCounts[$label] = \App\Models\Products::where('fabric_type', $type)->count();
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

      //=====Fabric Formation Filter
    $fabricFormation = config('constant.FabricFormation');
    $totalFabricFormation = count($materialTypes);

    $fabricFormationCounts = [];
    foreach ($fabricFormation as $label => $type) {
        $fabricFormationCounts[$label] = \App\Models\Products::where('fabric_formation', $type)->count();
    }

    //=====Dyed Filter
    $dyedFilter = config('constant.Dyed');
    $totalDyedFilter = count($dyedFilter);

    $dyedFilterCounts = [];
    foreach ($dyedFilter as $label => $type) {
        $dyedFilterCounts[$label] = \App\Models\Products::where('dyed', $type)->count();
    }

    //=====Stretch filter Filter
    $stretchFilter = config('constant.Stretch');
    $totalStretchFilter = count($stretchFilter);

    $stretchFilterCounts = [];
    foreach ($stretchFilter as $label => $type) {
    $stretchFilterCounts[$label] = \App\Models\Products::where('stretch', $type)->count();
    }





@endphp
<section class="search-header searchpage" style="display:none;">
  <div class="arrow-close">
    <a href="javascript:void(0)"><i class="fa-solid fa-xmark"></i></a>
  </div>
  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-3 mb-3 mb-lg-0">
        <div class="s-logo">
          <img src="{{ asset('img/frontend/main-logo.svg')}}" class="img-fluid" alt="logo">
        </div>
      </div>
      <div class="col-lg-9">
        <div class="search-bar">
          <div class="s-logo d-none d-xl-block">
            <img src="{{ asset('img/frontend/h-dot.svg')}}" class="img-fluid" alt="logo">
          </div>
          <div class="searching-data">
            <div class="d-flex w-100 align-items-center">
              <div class="s-location">
                <img src="{{ asset('img/frontend/search-p.svg')}}" class="img-fluid" alt="search">
              </div>
              <div class="search-location">
                <input type="text" class="form-control" id="searchInputBox"
                  placeholder="Search by Material type, location, end-use">
                <img src="{{ asset('img/frontend/loc.svg')}}" class="img-fluid countryMapShow" alt="loc">
              </div>

              {{-- <div id="suggestionsContainer2" style="display: none;"></div>               --}}
            </div>
            <div class="search-btn">
              <button id="searchBtn">Search</button>
            </div>
          </div>

          <div class="fr-logo d-none d-xl-block">
            <img src="{{ asset('img/frontend/h-dot.svg ')}}" class="img-fluid" alt="logo">
          </div>


        </div>
      </div>

    </div>

  </div>
  <div id="searchError" class="searchError" style="display: none">
    <p></p>
  </div>
  </div>

</section>

<section class="choose-fabric searchpage" style="display:none;">
    <div class="look-fabric">
        <div id="fabricCarousel" class="carousel slide" data-bs-ride="carousel">
        <!-- Indicators (Dots) -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#fabricCarousel" data-bs-slide-to="0" class="active" aria-current="true"
            aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#fabricCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#fabricCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>

        <!-- Slides -->
        <div class="carousel-inner">
            <div class="carousel-item active">
            <div class="hgtyghy">
                <div class="fabric-box">
                <span>Tip 1:</span>
                <h2>Choose Certified Fabrics</h2>
                <h6>Look for fabrics with certifications like GOTS or OEKO-TEX to ensure they meet high environmental and
                    ethical standards.</h6>
                </div>
            </div>
            </div>
            <div class="carousel-item">
            <div class="hgtyghy">
                <div class="fabric-box">
                <span>Tip 2:</span>
                <h2>Opt for Natural Materials</h2>
                <h6>Natural fibers like organic cotton and linen are more sustainable compared to synthetic ones.</h6>
                </div>
            </div>
            </div>
            <div class="carousel-item">
            <div class="hgtyghy">
                <div class="fabric-box">
                <span>Tip 3:</span>
                <h2>Reduce Fabric Waste</h2>
                <h6>Repurpose old clothes or use fabric scraps for DIY projects to minimize waste.</h6>
                </div>
            </div>
            </div>
        </div>
        </div>

        <div class="recent-history">
        <div class="recent-clear">
            <h2>Recent Searches</h2>
            <a href="javascript:void(0)" id="clearSearchHistory">Clear all</a>
        </div>
        <div class="rh-scroll" id="searchHistoryContainer">
            <!-- Dynamic search history will be prepended here -->
        </div>
        </div>

        <div class="recent-history">
        <div class="recent-clear">
            <h2>popular searches</h2>
            {{-- <a href="javascript:void(0)" id="clearSearchHistory">Clear all</a> --}}
        </div>
        <div class="rh-scroll" id="popularSearchesContainer">
        </div>
        </div>
    </div>

    <div class="more-filters sample">

        <div id="selected-filters-heading-search" class="sort-by"></div>

        <div class="filter-h" style="display:none">
        <div class="search-suggestionlist outer-content-register" id="suggestionsContainer">
        </div>
        </div>

        <div class='map-country' style="display: none">
            <div id="mapBox" style="width:100%; height:calc(100vh-10px);"></div>
        </div>

        <div class="filter-range showMap" style="display: none">

        
            <div class="filter-price-range" style="display:none;">
                <h6>fILTER  rESULTS</h6> <p id='clearFilterSearch'>Clear All Filters</p>
            </div>

            <div class="price">
                <div class="lession-accrdin">
                    <div class="accordion" id="accordionPrice">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading000One">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse000One" aria-expanded="false" aria-controls="collapse000One">
                                    <h5><span>Price</span></h5>
                                </button>
                            </h2>
                            <div id="collapse000One" class="accordion-collapse collapse" aria-labelledby="heading000One"
                                data-bs-parent="#accordionPrice">
                                <div class="accordion-body">
                                    @foreach($priceCounts as $label => $count)
                                    <div class="avila-mcq">
                                        <label class="radio-label">
                                            <input type="radio" name="price" class="hidden-radio" value="{{ $label }}">
                                            <span class="radio-button price_radio"></span>
                                            <h6> {{ $label }} per metre </h6>
                                        </label>
                                        <h6>{{ number_format($count) }}</h6>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="price">
                <div class="lession-accrdin">
                    <div class="accordion" id="accordionMaterial">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading1One">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse1One" aria-expanded="false" aria-controls="collapse1One">
                                    <h5><span>Material type</span></h5>
                                </button>
                            </h2>
                            <div id="collapse1One" class="accordion-collapse collapse" aria-labelledby="heading1One"
                                data-bs-parent="#accordionMaterial">
                                <div class="accordion-body materialItems">
                                    <div class="mte-search mb-2">
                                        <img src="{{ asset('img/frontend/yellow-search-icon.svg')}}" alt="Icon">
                                        <input type="text" placeholder="Search" class="mateSearch">
                                    </div>

                                    @foreach($materialTypes as $key => $type)
                                    <div class="search-select material-type material-selet-box more-item-show">
                                        <div class="form-check">
                                            <input class="form-check-input search_material_type" type="checkbox" value="{{$type}}" id="search_material_type{{$key}}">
                                            <label class="form-check-label" for="search_material_type{{$key}}">
                                                {{ $type }}
                                            </label>
                                        </div>
                                        <h6>{{ number_format($materialTypesCounts[$key]) }}</h6>
                                    </div>
                                    @endforeach

                                    @if(count($materialTypes) > 10)
                                    <div class="moreCountry" style="display: none">
                                        <a href="#" class="show-more">Show More</a>
                                        <a href="#" class="show-less" style="display: none;">Show Less</a>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="price">
                <div class="lession-accrdin">
                    <div class="accordion" id="accordionMOQ">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading0One">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse0One" aria-expanded="false" aria-controls="collapse0One">
                                    <h5><span>Availability by MOQ</span></h5>
                                </button>
                            </h2>
                            <div id="collapse0One" class="accordion-collapse collapse" aria-labelledby="heading0One"
                                data-bs-parent="#accordionMOQ">
                                <div class="accordion-body">
                                    @foreach($moqCounts as $label => $count)
                                    <div class="avila-mcq">
                                        <label class="radio-label">
                                            <input type="radio" id="moq-{{ Str::slug($label) }}" name="searchMoq" value="{{ $label }}" class="hidden-radio">
                                            <span class="radio-button"></span>
                                            <h6 for="moq-{{ Str::slug($label) }}">{{ $label }}</h6>
                                        </label>
                                        <h6>{{ $count }}</h6>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="price">
                <div class="lession-accrdin">
                    <div class="accordion" id="accordionSample">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading00One">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse00One" aria-expanded="false" aria-controls="collapse00One">
                                    <h5><span>Sample Offering</span></h5>
                                </button>
                            </h2>
                            <div id="collapse00One" class="accordion-collapse collapse" aria-labelledby="heading00One"
                                data-bs-parent="#accordionSample">
                                <div class="accordion-body">
                                    <div class="avila-mcq">
                                        <label class="radio-label">
                                            <input type="radio" name="sampleOffering" class="hidden-radio" value="Yes">
                                            <span class="radio-button"></span>
                                            <h6> Yes</h6>
                                        </label>
                                        <h6>{{ number_format($yesCount) }}</h6>
                                    </div>
                                    <div class="avila-mcq">
                                        <label class="radio-label">
                                            <input type="radio" name="sampleOffering" class="hidden-radio" value="No">
                                            <span class="radio-button"></span>
                                            <h6> No </h6>
                                        </label>
                                        <h6>{{ number_format($noCount) }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="price allFiterShow" style="display: none">
                <div class="lession-accrdin">
                <div class="accordion" id="accordionFebric">
                    <div class="accordion-item">
                    <h2 class="accordion-header" id="accordingHeading">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFebric"
                        aria-expanded="false" aria-controls="collapseFebric">
                        <h5><span>Fabric Type</span>
                        </button>
                    </h2>
                    <div id="collapseFebric" class="accordion-collapse collapse" aria-labelledby="accordingHeadingFebric"
                        data-bs-parent="#accordionFebric">                        
                            <div class="accordion-body febricItems">
                                <div class="mte-search mb-2">
                                <img src="{{ asset('img/frontend//yellow-search-icon.svg')}}" alt="Icon">
                                <input type="text" placeholder="Search" class="febricSearchText">
                                </div>

                                @foreach($fabricTypes as $key => $type)
                                <div class="search-select fabric-item more-item-show">
                                    <div class="form-check">
                                        <input class="form-check-input search_fabric_type" type="checkbox" value="{{$type}}"
                                            id="search_fabric_type{{$key}}">
                                        <label class="form-check-label" for="search_fabric_type{{$key}}">
                                            {{ $type }}
                                        </label>
                                    </div>
                                    <h6>{{ number_format($fabricTypesCounts[$key]) }}</h6>
                                </div>
                                @endforeach
                                @if(count($fabricTypes) > 10)
                                        <div class="moreCountry" style="display: none">
                                            <a href="#" class="show-more">Show More</a>
                                            <a href="#" class="show-less" style="display: none;">Show Less</a>
                                        </div>
                                    @endif
                            </div>                        
                    </div>
                    </div>
                </div>
                </div>
            </div>

            <div class="price allFiterShow" style="display: none">
                <div class="lession-accrdin">
                <div class="accordion" id="accordionWidth">
                    <div class="accordion-item">
                    <h2 class="accordion-header" id="accordingHeading">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseWidth"
                        aria-expanded="false" aria-controls="collapseWidth">
                        <h5><span>Width</span>
                        </button>
                    </h2>
                    <div id="collapseWidth" class="accordion-collapse collapse" aria-labelledby="accordingHeadingWidth"
                        data-bs-parent="#accordionWidth">
                            <div class="accordion-body widthtems">
                                <div class="width-typedata">
                                    <div class="custom-widthproduct">
                                        <input type="number" name="width_from"  class="form-control-plaintext  search_width_from"
                                            id="width_from_search" placeholder="from">
                                    </div>
                                    <div class="width-addcolumn"><span> - </span></div>
                                    <div class="custom-widthproduct">
                                        <input type="number" name="width_to" class="form-control-plaintext search_width_to"
                                            id="width_to_search" placeholder="to">
                                    </div>
                                </div>
                            </div>
                    </div>
                    </div>
                </div>
                </div>
            </div>

            <div class="price allFiterShow" style="display: none">
                <div class="lession-accrdin">
                <div class="accordion" id="accordionColor">
                    <div class="accordion-item">
                    <h2 class="accordion-header" id="accordingHeading">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseColor"
                        aria-expanded="false" aria-controls="collapseWidth">
                        <h5><span>Color</span>
                        </button>
                    </h2>
                    <div id="collapseColor" class="accordion-collapse collapse" aria-labelledby="accordingHeadingColor"
                        data-bs-parent="#accordionColor">
                                <div class="accordion-body colorItems">
                                    <div class="mte-search mb-2">
                                    <img src="{{ asset('img/frontend//yellow-search-icon.svg')}}" alt="Icon">
                                    <input type="text" placeholder="Search" class="colorSearchText">
                                    </div>

                                    @foreach($colours as $key => $type)
                                    <div class="search-select color-type more-item-show">
                                    <div class="form-check">
                                        <input class="form-check-input search_color_type" type="checkbox" value="{{$type}}" id="search_color_type{{$key}}">
                                        <label class="form-check-label" for="search_color_type{{$key}}">
                                        {{ $type }}
                                        </label>
                                        
                                    </div>
                                    <h6>{{ number_format($coloursCounts[$key]) }}</h6>
                                    </div>
                                    @endforeach
                                        @if(count($colours) > 10)
                                            <div class="moreCountry" style="display: none">
                                                <a href="#" class="show-more">Show More</a>
                                                <a href="#" class="show-less" style="display: none;">Show Less</a>
                                            </div>
                                        @endif
                            </div>
                    </div>
                    </div>
                </div>
                </div>
            </div>

            <div class="price allFiterShow" style="display: none">
                <div class="lession-accrdin">
                <div class="accordion" id="accordionFabricPattern">
                    <div class="accordion-item">
                    <h2 class="accordion-header" id="accordingHeading">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFabricPattern"
                        aria-expanded="false" aria-controls="collapseWidth">
                        <h5><span>Fabric Pattern</span>
                        </button>
                    </h2>
                    <div id="collapseFabricPattern" class="accordion-collapse collapse" aria-labelledby="accordingHeadingFabricPattern"
                        data-bs-parent="#accordionFabricPattern">
                                <div class="accordion-body fabricPatternItems">
                                    <div class="mte-search mb-2">
                                    <img src="{{ asset('img/frontend//yellow-search-icon.svg')}}" alt="Icon">
                                    <input type="text" placeholder="Search" class="fabricPatternSearchText">
                                    </div>

                                    @foreach($fabricPattern as $key => $type)
                                    <div class="search-select fabric-pattern-type more-item-show">
                                    <div class="form-check">
                                        <input class="form-check-input search_fabric-pattern_type" type="checkbox" value="{{$type}}" id="search_fabric-pattern_type{{$key}}">
                                        <label class="form-check-label" for="search_fabric-pattern_type{{$key}}">
                                        {{ $type }}
                                        </label>                                        
                                    </div>
                                    <h6>{{ number_format($fabricPatternCounts[$key]) }}</h6>
                                    </div>
                                    @endforeach
                                    @if(count($fabricPatternCounts) > 10)
                                        <div class="moreCountry" style="display: none">
                                            <a href="#" class="show-more">Show More</a>
                                            <a href="#" class="show-less" style="display: none;">Show Less</a>
                                        </div>
                                    @endif
                            </div>
                       
                    </div>
                    </div>
                </div>
                </div>
            </div>

            <div class="price allFiterShow" style="display: none">
                <div class="lession-accrdin">
                <div class="accordion" id="accordionFabricFormation">
                    <div class="accordion-item">
                    <h2 class="accordion-header" id="accordingHeading">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFabricFormation"
                        aria-expanded="false" aria-controls="collapseWidth">
                        <h5><span>Fabric Formation</span>
                        </button>
                    </h2>
                    <div id="collapseFabricFormation" class="accordion-collapse collapse" aria-labelledby="accordingHeadingFabricFormation"
                        data-bs-parent="#accordionFabricFormation">                        
                                <div class="accordion-body fabricFormationItems">
                                    <div class="mte-search mb-2">
                                    <img src="{{ asset('img/frontend//yellow-search-icon.svg')}}" alt="Icon">
                                    <input type="text" placeholder="Search" class="fabricFormationSearchText">
                                    </div>

                                    @foreach($fabricFormation as $key => $type)
                                    <div class="search-select fabric-formation-type more-item-show">
                                    <div class="form-check">
                                        <input class="form-check-input search_fabric-formation_type" type="checkbox" value="{{$type}}" id="search_fabric-formation_type{{$key}}">
                                        <label class="form-check-label" for="search_fabric-formation_type{{$key}}">
                                        {{ $type }}
                                        </label>                                        
                                    </div>
                                    <h6>{{ number_format($fabricFormationCounts[$key]) }}</h6>
                                    </div>
                                    @endforeach
                                    @if(count($fabricFormationCounts) > 10)
                                        <div class="moreCountry" style="display: none">
                                            <a href="#" class="show-more">Show More</a>
                                            <a href="#" class="show-less" style="display: none;">Show Less</a>
                                        </div>
                                    @endif
                            </div>                      
                    </div>
                    </div>
                </div>
                </div>
            </div>

            <div class="price allFiterShow" style="display: none">
                <div class="lession-accrdin">
                <div class="accordion" id="accordionStretch">
                    <div class="accordion-item">
                    <h2 class="accordion-header" id="accordingHeading">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseStretch"
                        aria-expanded="false" aria-controls="collapseWidth">
                        <h5><span>Stretch</span>
                        </button>
                    </h2>
                    <div id="collapseStretch" class="accordion-collapse collapse" aria-labelledby="accordingHeadingStretch"
                        data-bs-parent="#accordionStretch">
                                <div class="accordion-body stretchItems">
                                    <div class="mte-search mb-2">
                                    <img src="{{ asset('img/frontend//yellow-search-icon.svg')}}" alt="Icon">
                                    <input type="text" placeholder="Search" class="strecthSearchText">
                                    </div>

                                    @foreach( $stretchFilter as $key => $type)
                                    <div class="search-select stretch-type more-item-show">
                                    <div class="form-check">
                                        <input class="form-check-input search_stretch_type" type="checkbox" value="{{$type}}" id="search_stretch_type{{$key}}">
                                        <label class="form-check-label" for="search_stretch_type{{$key}}">
                                        {{ $type }}
                                        </label>                                        
                                    </div>
                                    <h6>{{ number_format($stretchFilterCounts[$key]) }}</h6>
                                    </div>
                                    @endforeach
                                    @if(count($stretchFilterCounts) > 10)
                                        <div class="moreCountry" style="display: none">
                                            <a href="#" class="show-more">Show More</a>
                                            <a href="#" class="show-less" style="display: none;">Show Less</a>
                                        </div>
                                    @endif
                            </div>
                    </div>
                    </div>
                </div>
                </div>
            </div>

            <div class="price allFiterShow" style="display: none">
                <div class="lession-accrdin">
                <div class="accordion" id="accordionDyed">
                    <div class="accordion-item">
                    <h2 class="accordion-header" id="accordingHeading">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDyed"
                        aria-expanded="false" aria-controls="collapseWidth">
                        <h5><span>Dyed/Non-dyed</span>
                        </button>
                    </h2>
                    <div id="collapseDyed" class="accordion-collapse collapse" aria-labelledby="accordingHeadingDyed"
                        data-bs-parent="#accordionDyed">
                                <div class="accordion-body dyedItems">
                                    <div class="mte-search mb-2">
                                    <img src="{{ asset('img/frontend//yellow-search-icon.svg')}}" alt="Icon">
                                    <input type="text" placeholder="Search" class="dyedSearchText">
                                    </div>

                                    @foreach( $dyedFilter as $key => $type)
                                    <div class="search-select dyed-type more-item-show">
                                    <div class="form-check">
                                        <input class="form-check-input search_dyed_type" type="checkbox" value="{{$type}}" id="search_dyed_type{{$key}}">
                                        <label class="form-check-label" for="search_dyed_type{{$key}}">
                                        {{ $type }}
                                        </label>                                        
                                    </div>
                                    <h6>{{ number_format($dyedFilterCounts[$key]) }}</h6>
                                    </div>
                                    @endforeach
                                    @if(count($dyedFilterCounts) > 10)
                                        <div class="moreCountry" style="display: none">
                                            <a href="#" class="show-more">Show More</a>
                                            <a href="#" class="show-less" style="display: none;">Show Less</a>
                                        </div>
                                    @endif
                            </div>
                    </div>
                    </div>
                </div>
                </div>
            </div>

            <div class="price allFiterShow countrySelectBox" style="display: none">
                <div class="lession-accrdin">
                <div class="accordion" id="accordionCountry">
                    <div class="accordion-item">
                    <h2 class="accordion-header" id="accordingHeadingCountry">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCountry"
                        aria-expanded="false" aria-controls="collapseCountry">
                        <h5><span>Country</span>
                        </button>
                    </h2>
                    <div id="collapseCountry" class="accordion-collapse collapse" aria-labelledby="accordingHeadingCountry"
                        data-bs-parent="#accordionCountry">
                            <div class="accordion-body countryItems">
                                <div class="mte-search mb-2">
                                <img src="{{ asset('img/frontend//yellow-search-icon.svg')}}" alt="Icon">
                                <input type="text" placeholder="Search" class="countrySearchText">
                                </div>

                                @foreach($countries as $key => $type)
                                <div class="search-select country-type more-item-show">
                                <div class="form-check">
                                    <input class="form-check-input search_country_type" type="checkbox" value="{{$type}}" id="search_country_type{{$key}}">
                                    <label class="form-check-label" for="search_country_type{{$key}}">
                                    {{ $type }}
                                    </label>
                                </div>
                                <h6>{{ number_format($locationFilterCounts[$key]) }}</h6>
                                </div>
                                @endforeach
                                    @if(count($countries) > 10)
                                        <div class="moreCountry" style="display: none">
                                            <a href="#" class="show-more">Show More</a>
                                            <a href="#" class="show-less" style="display: none;">Show Less</a>
                                        </div>
                                    @endif
                            </div>
                    </div>
                    </div>
                </div>
                </div>
            </div>
            <div class="price-filters"><a href="javascript:void(0)">More filters</a></div>
      
    </div>


    <div class="loaded loderClass" style="display:none">
        <div id="loader-wrapper" style="visibility: visible;">
        <div id="loader"></div>
        <div class="loader-section section-left"></div>
        <div class="loader-section section-right"></div>
        </div>
    </div>

</section>

<style>
    .showMap {
        display: flex !important;
    }
    #mapBox {
        width: 100%;
        height: 700px;
        position: relative;
        overflow: hidden;
    }
    .allRangeView .price {
        max-width: 600px;
    }

</style>
<script src="https://maps.googleapis.com/maps/api/js?key=<?php echo env('GOOGLE_MAP_API_KEY') ?>&libraries=geometry"   defer ></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Turf.js/6.5.0/turf.min.js"></script>

<script>
$(document).ready(function () {

    let isRequestInProgress = false;
    let urlParamsSearch = new URLSearchParams(window.location.search);
    let pageSearch = urlParamsSearch.get('page') || 1; // Get the page number from URL, default to 1
    let viewSearch = urlParamsSearch.get('view') || 'list';
    let sortBySearch = urlParamsSearch.get('sort') || 'materials-az';
    let encodedMaterialTypesStringSearch = urlParamsSearch.get('material_type') || '';
    let encodedCountryTypesStringSearch = urlParamsSearch.get('country_type') || '';
    let encodedFabricTypesStringSearch = urlParamsSearch.get('fabric_type') || '';
    let encodedFabricPatternTypesStringSearch = urlParamsSearch.get('fabric_pattern') || '';
    let encodedColoursStringSearch = urlParamsSearch.get('colour') || '';
    let encodedFabricFormationStringSearch = urlParamsSearch.get('fabric_formation') || '';
    let stretchStringSearch = urlParamsSearch.get('stretch') || '';
    let dyedStringSearch = urlParamsSearch.get('dyed') || '';
    let sampleStringSearch = urlParamsSearch.get('sample_offering') || '';
    let moqStringSearch = urlParamsSearch.get('moq') || '';
    let widthFromValueSearch = urlParamsSearch.get('width_from') || '';
    let widthToValueSearch = urlParamsSearch.get('width_to') || '';
    let priceFromSearch = urlParamsSearch.get('price_from') || '';
    let priceToSearch = urlParamsSearch.get('price_to') || '';
    let searchTermSearch = urlParamsSearch.get('search_term') || '';
    var searchKeywords='';
    var newUrlSearch ='';

    function updateUrl() {
        return new Promise((resolve) => {
            // Perform the variable updates
            urlParamsSearch = new URLSearchParams(window.location.search);
            pageSearch = urlParamsSearch.get('page') || 1;
            viewSearch = urlParamsSearch.get('view') || 'list';
            sortBySearch = urlParamsSearch.get('sort') || 'materials-az';
            encodedMaterialTypesStringSearch = urlParamsSearch.get('material_type') || '';
            encodedFabricPatternTypesStringSearch = urlParamsSearch.get('fabric_pattern') || '';
            encodedCountryTypesStringSearch = urlParamsSearch.get('country_type') || '';
            encodedFabricTypesStringSearch = urlParamsSearch.get('fabric_type') || '';
            encodedColoursStringSearch = urlParamsSearch.get('colour') || '';
            encodedFabricFormationStringSearch = urlParamsSearch.get('fabric_formation') || '';
            stretchStringSearch = urlParamsSearch.get('stretch') || '';
            dyedStringSearch = urlParamsSearch.get('dyed') || '';
            sampleStringSearch = urlParamsSearch.get('sample_offering') || '';
            moqStringSearch = urlParamsSearch.get('moq') || '';
            widthFromValueSearch = urlParamsSearch.get('width_from') || '';
            widthToValueSearch = urlParamsSearch.get('width_to') || '';
            priceFromSearch = urlParamsSearch.get('price_from') || '';
            priceToSearch = urlParamsSearch.get('price_to') || '';
            searchTermSearch = urlParamsSearch.get('search_term') || '';
            searchKeywords = '';
            newUrlSearch = '';

            // Resolve the promise after the updates
            resolve();
        });
    }

    $('#searchBtn').click(function () {
        let searchKeywords = $('#searchInputBox').val().trim();
        const urlParams = new URLSearchParams(window.location.search);

        if (!urlParams.has('page') && searchKeywords === '') {
            $('.searchError').css('display', 'block');
            $('.searchError').html('<img src="{{ asset('img/frontend/image_exclamation-circle.svg') }}" alt="Error Icon" style="width: 20px; height: 20px; margin-right: 5px;"> Please enter your material keywords before starting your search.');
            return; // Stop execution if validation fails
        }

        updateUrl().then(() => {
            newUrlSearch =
                `${window.location.origin}/buyer/circular-market-place?page=${pageSearch}&view=${viewSearch}&sort=${sortBySearch}&material_type=${encodedMaterialTypesStringSearch}&fabric_type=${encodedFabricTypesStringSearch}&colour=${encodedColoursStringSearch}&fabric_formation=${encodedFabricFormationStringSearch}&stretch=${stretchStringSearch}&sample_offering=${sampleStringSearch}&moq=${moqStringSearch}&width_from=${widthFromValueSearch}&width_to=${widthToValueSearch}&price_from=${priceFromSearch}&price_to=${priceToSearch}&search_term=${searchKeywords}&fabric_pattern=${encodedFabricPatternTypesStringSearch}&dyed=${dyedStringSearch}&country_type=${encodedCountryTypesStringSearch}`;

            window.history.pushState(null, null, newUrlSearch);
            window.location.href = newUrlSearch;
        });

        let priceSearch = $("input[name='price']:checked").closest('.avila-mcq').find('h6').first().text().trim();
        var materialTypesSearch = [];
        var countryTypesSearch = [];

        $("input.search_material_type:checked").each(function () {
            materialTypesSearch.push($(this).next('label').text().trim());
        });

        $("input.search_country_type:checked").each(function () {
            countryTypesSearch.push($(this).next('label').text().trim());
        });

        let availabilityByMOQSearch = $("input[name='availabilityByMoq']:checked").closest('.avila-mcq').find('h6').text().trim();
        let sampleOfferingSearch = $("input[name='sampleOffering']:checked").closest('.avila-mcq').find('h6').first().text().trim();


        if (searchKeywords !== '') {
            $.ajax({
                url: '{{ route("frontend.user.searchHistory") }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    keyword: searchKeywords,
                    price: priceSearch,
                    material_types: materialTypesSearch,
                    availability_by_moq: availabilityByMOQSearch,
                    sample_offering: sampleOfferingSearch,
                    country_type: countryTypesSearch
                },
                beforeSend: function () {
                    $(".loderClass").show();
                },
                complete: function () {
                    $(".loderClass").hide();
                },
                success: function (response) {
                    if (response.success) {
                        var newKeywordHtml = `
                            <div class="search-text">
                                <i class="fa-solid fa-magnifying-glass"></i>
                                <span>${searchKeywords}</span>
                            </div>`;

                        $('#searchInputBox').val('');
                        $('#noSearchHistory, .without-productsearch').hide();
                        $('.clear-search').show();
                        $('#searchHistoryContainer').show().prepend(newKeywordHtml);
                        $('.searchpage').hide();
                        $('.dashboardpage').show();
                        $('.headerpage').show();
                        $('.footer').show();
                    } else {
                        alert('Failed to save the search keyword.');
                    }
                },
                error: function () {
                    alert('An error occurred while saving the search keyword.');
                }
            });
        }

    });


    $('#clearSearchHistory').click(function() {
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

    // Sample Offering filter
    $(document).on('click', 'input[name="sampleOffering"]', function () {

        let sampleStrings = $(this).val();

        // Call updateUrl and wait for it to finish
        updateUrl().then(() => {
            // Then run the history update
            window.history.pushState(null, null,
            `?page=${pageSearch}&view=${viewSearch}&sort=${sortBySearch}&material_type=${encodedMaterialTypesStringSearch}&fabric_type=${encodedFabricTypesStringSearch}&colour=${encodedColoursStringSearch}&fabric_formation=${encodedFabricFormationStringSearch}&stretch=${stretchStringSearch}&sample_offering=${sampleStrings}&moq=${moqStringSearch}&width_from=${widthFromValueSearch}&width_to=${widthToValueSearch}&price_from=${priceFromSearch}&price_to=${priceToSearch}&search_term=${searchTermSearch}&fabric_pattern=${encodedFabricPatternTypesStringSearch}&dyed=${dyedStringSearch}&country_type=${encodedCountryTypesStringSearch}`);


            if (window.location.pathname === "/buyer/dashboard") {
                updateHeadingWithFiltersDashbord();
            }else{
                updateHeadingWithFilters();
            }
        });

        filterOrders(pageSearch, viewSearch,sortBySearch, encodedMaterialTypesStringSearch,encodedCountryTypesStringSearch,encodedFabricTypesStringSearch,encodedColoursStringSearch,encodedFabricFormationStringSearch,stretchStringSearch,sampleStrings,moqStringSearch,widthFromValueSearch,widthToValueSearch,priceFromSearch,priceToSearch,searchTermSearch,encodedFabricPatternTypesStringSearch,dyedStringSearch);

    });

    // MOQ  filter
    $(document).on('click', 'input[name="searchMoq"]', function () {

        let moqStrings = $(this).val();
        updateUrl().then(() => {
            window.history.pushState(null, null,
            `?page=${pageSearch}&view=${viewSearch}&sort=${sortBySearch}&material_type=${encodedMaterialTypesStringSearch}&fabric_type=${encodedFabricTypesStringSearch}&colour=${encodedColoursStringSearch}&fabric_formation=${encodedFabricFormationStringSearch}&stretch=${stretchStringSearch}&sample_offering=${sampleStringSearch}&moq=${moqStrings}&width_from=${widthFromValueSearch}&width_to=${widthToValueSearch}&price_from=${priceFromSearch}&price_to=${priceToSearch}&search_term=${searchTermSearch}&fabric_pattern=${encodedFabricPatternTypesStringSearch}&dyed=${dyedStringSearch}&country_type=${encodedCountryTypesStringSearch}`);
            if (window.location.pathname === "/buyer/dashboard") {
                updateHeadingWithFiltersDashbord();
            }else{
                updateHeadingWithFilters();
            }
        });
        filterOrders(pageSearch, viewSearch,sortBySearch, encodedMaterialTypesStringSearch,encodedCountryTypesStringSearch,encodedFabricTypesStringSearch,encodedColoursStringSearch,encodedFabricFormationStringSearch,stretchStringSearch,sampleStringSearch,moqStrings,widthFromValueSearch,widthToValueSearch,priceFromSearch,priceToSearch,searchTermSearch,encodedFabricPatternTypesStringSearch,dyedStringSearch);
    });

    const priceRanges = {
        'Under £5': [0, 5],
        'Under £10': [5, 10],
        'Under £20': [10, 20],
        'Under £25': [20, 25],
        'Under £50': [25, 50]
    };

    // Price Filter
    $(document).on('click', 'input[name="price"]', function () {

        let selectedPriceLabel = $(this).val();
        let [priceFromSearch, priceToSearch] = priceRanges[selectedPriceLabel] || [0, 10000]; // Default range if not found

        updateUrl().then(() => {
            window.history.pushState(null, null,
            `?page=${pageSearch}&view=${viewSearch}&sort=${sortBySearch}&material_type=${encodedMaterialTypesStringSearch}&fabric_type=${encodedFabricTypesStringSearch}&colour=${encodedColoursStringSearch}&fabric_formation=${encodedFabricFormationStringSearch}&stretch=${stretchStringSearch}&sample_offering=${sampleStringSearch}&moq=${moqStringSearch}&width_from=${widthFromValueSearch}&width_to=${widthToValueSearch}&price_from=${priceFromSearch}&price_to=${priceToSearch}&search_term=${searchTermSearch}&fabric_pattern=${encodedFabricPatternTypesStringSearch}&dyed=${dyedStringSearch}&country_type=${encodedCountryTypesStringSearch}`);
            if (window.location.pathname === "/buyer/dashboard") {
                updateHeadingWithFiltersDashbord();
            }else{
                updateHeadingWithFilters();
            }
        });
        filterOrders(pageSearch, viewSearch,sortBySearch, encodedMaterialTypesStringSearch,encodedCountryTypesStringSearch,encodedFabricTypesStringSearch,encodedColoursStringSearch,encodedFabricFormationStringSearch,stretchStringSearch,sampleStringSearch,moqStrings,widthFromValueSearch,widthToValueSearch,priceFromSearch,priceToSearch,searchTermSearch,encodedFabricPatternTypesStringSearch,dyedStringSearch);
    });

    // Material Type filter
    $(document).on('click', '.search_material_type', function () {
        let materialTypes = [];
        $('.search_material_type:checked').each(function () {
            materialTypes.push($(this).val());
        });

        const materialTypesString = materialTypes.join(',');

        let encodedMaterialTypesStrings = encodeURIComponent(materialTypesString);
        updateUrl().then(() => {
        window.history.pushState(null, null,
        `?page=${pageSearch}&view=${viewSearch}&sort=${sortBySearch}&material_type=${encodedMaterialTypesStrings}&fabric_type=${encodedFabricTypesStringSearch}&colour=${encodedColoursStringSearch}&fabric_formation=${encodedFabricFormationStringSearch}&stretch=${stretchStringSearch}&sample_offering=${sampleStringSearch}&moq=${moqStringSearch}&width_from=${widthFromValueSearch}&width_to=${widthToValueSearch}&price_from=${priceFromSearch}&price_to=${priceToSearch}&search_term=${searchTermSearch}&fabric_pattern=${encodedFabricPatternTypesStringSearch}&dyed=${dyedStringSearch}&country_type=${encodedCountryTypesStringSearch}`);

        if (window.location.pathname === "/buyer/dashboard") {
                updateHeadingWithFiltersDashbord();
            }else{
                updateHeadingWithFilters();
            }
        });

        filterOrders(pageSearch, viewSearch,sortBySearch, encodedMaterialTypesStrings,encodedCountryTypesStringSearch,encodedFabricTypesStringSearch,encodedColoursStringSearch,encodedFabricFormationStringSearch,stretchStringSearch,sampleStringSearch,moqStringSearch,widthFromValueSearch,widthToValueSearch,priceFromSearch,priceToSearch,searchTermSearch,encodedFabricPatternTypesStringSearch,dyedStringSearch);
    });

    // Febric Type filter
    $(document).on('click', '.search_fabric_type', function () {
        let febricTypes = [];
        $('.search_fabric_type:checked').each(function () {
            febricTypes.push($(this).val());
        });

        const febricTypesString = febricTypes.join(',');

        let encodedFebricTypesString = encodeURIComponent(febricTypesString);
        updateUrl().then(() => {
        window.history.pushState(null, null,
        `?page=${pageSearch}&view=${viewSearch}&sort=${sortBySearch}&material_type=${encodedMaterialTypesStringSearch}&fabric_type=${encodedFebricTypesString}&colour=${encodedColoursStringSearch}&fabric_formation=${encodedFabricFormationStringSearch}&stretch=${stretchStringSearch}&sample_offering=${sampleStringSearch}&moq=${moqStringSearch}&width_from=${widthFromValueSearch}&width_to=${widthToValueSearch}&price_from=${priceFromSearch}&price_to=${priceToSearch}&search_term=${searchTermSearch}&fabric_pattern=${encodedFabricPatternTypesStringSearch}&dyed=${dyedStringSearch}&country_type=${encodedCountryTypesStringSearch}`);

        if (window.location.pathname === "/buyer/dashboard") {
                updateHeadingWithFiltersDashbord();
            }else{
                updateHeadingWithFilters();
            }
        });

        filterOrders(pageSearch, viewSearch,sortBySearch, encodedMaterialTypesStringSearch,encodedCountryTypesStringSearch,encodedFebricTypesString,encodedColoursStringSearch,encodedFabricFormationStringSearch,stretchStringSearch,sampleStringSearch,moqStringSearch,widthFromValueSearch,widthToValueSearch,priceFromSearch,priceToSearch,searchTermSearch,encodedFabricPatternTypesStringSearch,dyedStringSearch);
    });

    // color Type filter
    $(document).on('click', '.search_color_type', function () {
        let colorTypes = [];
        $('.search_color_type:checked').each(function () {
            colorTypes.push($(this).val());
        });

        const colorTypesString = colorTypes.join(',');

        let encodedColorTypesString = encodeURIComponent(colorTypesString);
        updateUrl().then(() => {
        window.history.pushState(null, null,
        `?page=${pageSearch}&view=${viewSearch}&sort=${sortBySearch}&material_type=${encodedMaterialTypesStringSearch}&fabric_type=${encodedFabricTypesStringSearch}&colour=${encodedColorTypesString}&fabric_formation=${encodedFabricFormationStringSearch}&stretch=${stretchStringSearch}&sample_offering=${sampleStringSearch}&moq=${moqStringSearch}&width_from=${widthFromValueSearch}&width_to=${widthToValueSearch}&price_from=${priceFromSearch}&price_to=${priceToSearch}&search_term=${searchTermSearch}&fabric_pattern=${encodedFabricPatternTypesStringSearch}&fabric_pattern=${encodedFabricPatternTypesStringSearch}&country_type=${encodedCountryTypesStringSearch}`);

        if (window.location.pathname === "/buyer/dashboard") {
                updateHeadingWithFiltersDashbord();
            }else{
                updateHeadingWithFilters();
            }
        });

        filterOrders(pageSearch, viewSearch,sortBySearch, encodedMaterialTypesStringSearch,encodedCountryTypesStringSearch,encodedFabricTypesStringSearch,encodedColorTypesString,encodedFabricFormationStringSearch,stretchStringSearch,sampleStringSearch,moqStringSearch,widthFromValueSearch,widthToValueSearch,priceFromSearch,priceToSearch,searchTermSearch,encodedFabricPatternTypesStringSearch,dyedStringSearch);
    });

    // fabric pattern Type filter
    $(document).on('click', '.search_fabric-pattern_type', function () {
        let fabricPatternTypes = [];
        $('.search_fabric-pattern_type:checked').each(function () {
            fabricPatternTypes.push($(this).val());
        });

        const fabricPatternTypesString = fabricPatternTypes.join(',');

        let encodedfabricPatternTypesString = encodeURIComponent(fabricPatternTypesString);
        updateUrl().then(() => {
        window.history.pushState(null, null,
        `?page=${pageSearch}&view=${viewSearch}&sort=${sortBySearch}&material_type=${encodedMaterialTypesStringSearch}&fabric_type=${encodedFabricTypesStringSearch}&colour=${encodedColoursStringSearch}&fabric_formation=${encodedFabricFormationStringSearch}&stretch=${stretchStringSearch}&sample_offering=${sampleStringSearch}&moq=${moqStringSearch}&width_from=${widthFromValueSearch}&width_to=${widthToValueSearch}&price_from=${priceFromSearch}&price_to=${priceToSearch}&search_term=${searchTermSearch}&fabric_pattern=${encodedfabricPatternTypesString}&dyed=${dyedStringSearch}&country_type=${encodedCountryTypesStringSearch}`);

        if (window.location.pathname === "/buyer/dashboard") {
                updateHeadingWithFiltersDashbord();
            }else{
                updateHeadingWithFilters();
            }
        });

        filterOrders(pageSearch, viewSearch,sortBySearch, encodedMaterialTypesStringSearch,encodedCountryTypesStringSearch,encodedFabricTypesStringSearch,encodedColoursStringSearch,encodedFabricFormationStringSearch,stretchStringSearch,sampleStringSearch,moqStringSearch,widthFromValueSearch,widthToValueSearch,priceFromSearch,priceToSearch,searchTermSearch,encodedfabricPatternTypesString,dyedStringSearch);
    });

    // fabric formation Type filter
    $(document).on('click', '.search_fabric-formation_type', function () {
        let fabricFormationTypes = [];
        $('.search_fabric-formation_type:checked').each(function () {
            fabricFormationTypes.push($(this).val());
        });

        const fabricFormationTypesString = fabricFormationTypes.join(',');

        let encodedfabricFormationTypesString = encodeURIComponent(fabricFormationTypesString);
        updateUrl().then(() => {
        window.history.pushState(null, null,
        `?page=${pageSearch}&view=${viewSearch}&sort=${sortBySearch}&material_type=${encodedMaterialTypesStringSearch}&fabric_type=${encodedFabricTypesStringSearch}&colour=${encodedColoursStringSearch}&fabric_formation=${encodedfabricFormationTypesString}&stretch=${stretchStringSearch}&sample_offering=${sampleStringSearch}&moq=${moqStringSearch}&width_from=${widthFromValueSearch}&width_to=${widthToValueSearch}&price_from=${priceFromSearch}&price_to=${priceToSearch}&search_term=${searchTermSearch}&fabric_pattern=${encodedFabricPatternTypesStringSearch}&dyed=${dyedStringSearch}&country_type=${encodedCountryTypesStringSearch}`);

        if (window.location.pathname === "/buyer/dashboard") {
                updateHeadingWithFiltersDashbord();
            }else{
                updateHeadingWithFilters();
            }
        });

        filterOrders(pageSearch, viewSearch,sortBySearch, encodedMaterialTypesStringSearch,encodedCountryTypesStringSearch,encodedFabricTypesStringSearch,encodedColoursStringSearch,encodedfabricFormationTypesString,stretchStringSearch,sampleStringSearch,moqStringSearch,widthFromValueSearch,widthToValueSearch,priceFromSearch,priceToSearch,searchTermSearch,encodedFabricPatternTypesStringSearch,dyedStringSearch);
    });

    // strecth Type filter
    $(document).on('click', '.search_stretch_type', function () {
        let strecthTypes = [];
        $('.search_stretch_type:checked').each(function () {
            strecthTypes.push($(this).val());
        });

        const strecthTypesString = strecthTypes.join(',');

        let encodedstretchTypesString = encodeURIComponent(strecthTypesString);
        updateUrl().then(() => {
        window.history.pushState(null, null,
        `?page=${pageSearch}&view=${viewSearch}&sort=${sortBySearch}&material_type=${encodedMaterialTypesStringSearch}&fabric_type=${encodedFabricTypesStringSearch}&colour=${encodedColoursStringSearch}&fabric_formation=${encodedFabricFormationStringSearch}&stretch=${encodedstretchTypesString}&sample_offering=${sampleStringSearch}&moq=${moqStringSearch}&width_from=${widthFromValueSearch}&width_to=${widthToValueSearch}&price_from=${priceFromSearch}&price_to=${priceToSearch}&search_term=${searchTermSearch}&fabric_pattern=${encodedFabricPatternTypesStringSearch}&dyed=${dyedStringSearch}&country_type=${encodedCountryTypesStringSearch}`);

        if (window.location.pathname === "/buyer/dashboard") {
                updateHeadingWithFiltersDashbord();
            }else{
                updateHeadingWithFilters();
            }
        });

        filterOrders(pageSearch, viewSearch,sortBySearch, encodedMaterialTypesStringSearch,encodedCountryTypesStringSearch,encodedFabricTypesStringSearch,encodedColoursStringSearch,encodedFabricFormationStringSearch,stretchStringSearch,encodedstretchTypesString,moqStringSearch,widthFromValueSearch,widthToValueSearch,priceFromSearch,priceToSearch,searchTermSearch,encodedFabricPatternTypesStringSearch,dyedStringSearch);
    });

    // dyed Type filter
    $(document).on('click', '.search_dyed_type', function () {
        let dyedTypes = [];
        $('.search_dyed_type:checked').each(function () {
            dyedTypes.push($(this).val());
        });

        const dyedTypesString = dyedTypes.join(',');

        let encodeddyedTypesString = encodeURIComponent(dyedTypesString);
        updateUrl().then(() => {
        window.history.pushState(null, null,
        `?page=${pageSearch}&view=${viewSearch}&sort=${sortBySearch}&material_type=${encodedMaterialTypesStringSearch}&fabric_type=${encodedFabricTypesStringSearch}&colour=${encodedColoursStringSearch}&fabric_formation=${encodedFabricFormationStringSearch}&stretch=${stretchStringSearch}&sample_offering=${sampleStringSearch}&moq=${moqStringSearch}&width_from=${widthFromValueSearch}&width_to=${widthToValueSearch}&price_from=${priceFromSearch}&price_to=${priceToSearch}&search_term=${searchTermSearch}&fabric_pattern=${encodedFabricPatternTypesStringSearch}&dyed=${encodeddyedTypesString}&country_type=${encodedCountryTypesStringSearch}`);

        if (window.location.pathname === "/buyer/dashboard") {
                updateHeadingWithFiltersDashbord();
            }else{
                updateHeadingWithFilters();
            }
        });

        filterOrders(pageSearch, viewSearch,sortBySearch, encodedMaterialTypesStringSearch,encodedCountryTypesStringSearch,encodedFabricTypesStringSearch,encodedColoursStringSearch,encodedFabricFormationStringSearch,stretchStringSearch,moqStringSearch,widthFromValueSearch,widthToValueSearch,priceFromSearch,priceToSearch,searchTermSearch,encodedFabricPatternTypesStringSearch,dyedStringSearch);
    });

    //  Width filter
    $(document).on('blur', '#width_from_search, #width_to_search', function () {
      let  widthFromValueSearchVal = $('#width_from_search').val();
      let  widthToValueSearchVal = $('#width_to_search').val();

         updateUrl().then(() => {
        window.history.pushState(null, null,
        `?page=${pageSearch}&view=${viewSearch}&sort=${sortBySearch}&material_type=${encodedMaterialTypesStringSearch}&fabric_type=${encodedFabricTypesStringSearch}&colour=${encodedColoursStringSearch}&fabric_formation=${encodedFabricFormationStringSearch}&stretch=${stretchStringSearch}&sample_offering=${sampleStringSearch}&moq=${moqStringSearch}&width_from=${widthFromValueSearchVal}&width_to=${widthToValueSearchVal}&price_from=${priceFromSearch}&price_to=${priceToSearch}&search_term=${searchTermSearch}&fabric_pattern=${encodedFabricPatternTypesStringSearch}&dyed=${dyedStringSearch}&country_type=${encodedCountryTypesStringSearch}`);

        if (window.location.pathname === "/buyer/dashboard") {
                updateHeadingWithFiltersDashbord();
            }else{
                updateHeadingWithFilters();
            }
        });

        filterOrders(pageSearch, viewSearch,sortBySearch, encodedMaterialTypesStringSearch,encodedCountryTypesStringSearch,encodedFabricTypesStringSearch,encodedColoursStringSearch,encodedFabricFormationStringSearch,stretchStringSearch,moqStringSearch,widthFromValueSearchVal,widthToValueSearchVal,priceFromSearch,priceToSearch,searchTermSearch,encodedFabricPatternTypesStringSearch,dyedStringSearch);
    });

    // Function to get URL parameters
    function getUrlParameter(name) {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get(name);
    }

    // function getUrlParams(url) {
    //     const params = new URLSearchParams(url.split('?')[1]);
    //     const filters = {};

    //     for (const [key, value] of params) {
    //         if (value) {
    //             try {
    //                 let decodedValue = decodeURIComponent(value); // Decode the value

    //                 // Handle comma-separated values as an array
    //                 filters[key] = decodedValue.includes(',')
    //                     ? decodedValue.split(',').map(item => item.trim())
    //                     : decodedValue;
    //             } catch (e) {
    //                 console.warn(`Error decoding ${value}: ${e.message}`);
    //                 filters[key] = value; // Use the raw value if decoding fails
    //             }
    //         }
    //     }

    //     return filters;
    // }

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
            $(`input[name="price"][value="${selectedLabel}"]`).prop('checked', true);
        }
    }

    // Call this function when the page loads
    checkSelectedPriceFilter();

    $(document).on('click', '.search_country_type', function () {

        let countryTypes = [];
        $('.search_country_type:checked').each(function () {
            countryTypes.push($(this).val());
        });
        let countryTypesString = countryTypes.join(',');
           let encodedCountryTypesStrings = encodeURIComponent(countryTypesString);
        updateUrl().then(() => {
        window.history.pushState(null, null,
        `?page=${pageSearch}&view=${viewSearch}&sort=${sortBySearch}&material_type=${encodedMaterialTypesStringSearch}&fabric_type=${encodedFabricTypesStringSearch}&colour=${encodedColoursStringSearch}&fabric_formation=${encodedFabricFormationStringSearch}&stretch=${stretchStringSearch}&sample_offering=${sampleStringSearch}&moq=${moqStringSearch}&width_from=${widthFromValueSearch}&width_to=${widthToValueSearch}&price_from=${priceFromSearch}&price_to=${priceToSearch}&search_term=${searchTermSearch}&fabric_pattern=${encodedFabricPatternTypesStringSearch}&country_type=${encodedCountryTypesStrings}`);

            if(window.location.pathname === "/buyer/dashboard"){
                updateHeadingWithFiltersDashbord();
            }else{
                updateHeadingWithFilters();
            }
        });
        filterOrders(pageSearch, viewSearch,sortBySearch, encodedMaterialTypesStringSearch,encodedCountryTypesStrings,encodedFabricTypesStringSearch,encodedColoursStringSearch,encodedFabricFormationStringSearch,stretchStringSearch,sampleStringSearch,moqStringSearch,widthFromValueSearch,widthToValueSearch,priceFromSearch,priceToSearch,searchTermSearch,encodedFabricPatternTypesStringSearch,'');

    });

    $(document).on('click', '#favoriteProduct', function(e) {
        e.preventDefault();
        var productId = $(this).attr('productId');
        var icon = $(this).find('i');
        $.ajax({
            url: '{{ route("frontend.user.favoriteProduct") }}',
            method: 'POST',
            data: {
            _token: '{{ csrf_token() }}',
            product_id: productId
            },
            beforeSend: function() {
                $(".loderClass").show();
            },
            complete: function() {
                $(".loderClass").hide();
            },
            success: function(response) {
            if(response.success) {
                    if(response.action === 'add') {
                        icon.removeClass('fa-regular fa-heart')
                            .addClass('fa-solid fa-heart')
                            .css('color', '#ff8787');

                    } else if(response.action === 'remove') {
                        icon.removeClass('fa-solid fa-heart')
                            .addClass('fa-regular fa-heart')
                            .css('color', '');

                    }
                } else {
                    alert('Failed to update favorite status.');
                }
            },
            error: function() {
            alert('An error occurred while clearing the search history.');
            }
        });
    });

    // Trigger live search suggestions when user types in the search box
    $('#searchInputBox').on('input', function() {
        var searchBoxKeyword = $(this).val().trim(); // Get the input value
        if(searchBoxKeyword){
            $('.searchError').css('display', 'none');
        }

        if (searchBoxKeyword.length >= 3) {  // Only start searching after 3 characters
            $.ajax({
                url: '{{ route("frontend.user.searchSuggestions") }}',  // Create this route in your backend
                method: 'GET',
                data: {
                _token: '{{ csrf_token() }}',
                keyword: searchBoxKeyword
                },
                beforeSend: function() {
                $(".loderClass").show();
                },
                complete: function() {
                $(".loderClass").hide();
                },
                success: function(response) {
                if (response.success) {
                    $('.filter-h').css('display', 'block');
                    var suggestionsHtml = '';
                    if (response.suggestions && response.suggestions.length > 0) {
                    response.suggestions.forEach(function(suggestion) {
                        suggestionsHtml += `<div class="searchmaterial-list" data-suggestion="${suggestion}">
                            <img src="{{ asset('img/frontend/search-list.svg')}}" class="search" alt="search">
                            <span>${suggestion}</span>
                        </div>`
                        ;
                    });
                    } else {
                    suggestionsHtml = `<div class="no-suggestions">
                                    <img src="{{ asset('img/frontend/noproduct.svg')}}" class="no-search" alt="search">
                                    <p>Sorry we don’t currently have any materials that match your searching criteria.</p>
                                        </div>`;
                    }
                    $('#suggestionsContainer').html(suggestionsHtml).show();
                } else {
                    alert('Failed to load search suggestions.');
                }
                },
                error: function() {
                alert('An error occurred while fetching search suggestions.');
                }
            });
        } else {
        $('#suggestionsContainer').hide();  // Hide suggestions if input is less than 3 characters
        }
    });

    // Handle suggestion click
    $(document).on('click', '.searchmaterial-list', function () {
        var selectedSuggestion = $(this).data('suggestion');
        $.ajax({
            url: '{{ route("frontend.user.searchHistory") }}',
            method: 'POST',
            data: {
            _token: '{{ csrf_token() }}',
            keyword: selectedSuggestion,
            },
            beforeSend: function () {
            $(".loderClass").show();
            },
            complete: function () {
            $(".loderClass").hide();
            },
            success: function (response) {
            if (response.success) {
                var newKeywordHtml = `
                <div class="search-text">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <span>${searchKeywords}</span>
                </div>`;

                $('#searchInputBox').val('');
                $('#noSearchHistory, .without-productsearch').hide();
                $('.clear-search').show();
                $('#searchHistoryContainer').show().prepend(newKeywordHtml);
                $('.searchpage').hide();
                $('.dashboardpage').show();
                $('.headerpage').show();
                $('.footer').show();
            } else {
                alert('Failed to save the search keyword.');
            }
            },
            error: function () {
            alert('An error occurred while saving the search keyword.');
            }
        });

        const newUrlMat =
            `${window.location.origin}/buyer/circular-market-place?page=${pageSearch}&view=${viewSearch}&sort=${sortBySearch}&material_type=${encodedMaterialTypesStringSearch}&fabric_type=${encodedFabricTypesStringSearch}&colour=${encodedColoursStringSearch}&fabric_formation=${encodedFabricFormationStringSearch}&stretch=${stretchStringSearch}&sample_offering=${sampleStringSearch}&moq=${moqStringSearch}&width_from=${widthFromValueSearch}&width_to=${widthToValueSearch}&price_from=${priceFromSearch}&price_to=${priceToSearch}&search_term=${selectedSuggestion}&country_type=${encodedCountryTypesStringSearch}`;

        // Update the browser history and redirect to the new URL
        window.history.pushState(null, null, newUrlMat);
        window.location.href = newUrlMat;
    });

    // Handle the click event on a suggestion
    $(document).on('click', '.suggestion-item', function() {
        var selectedSuggestion = $(this).data('suggestion');
        $('#searchInputBox').val(selectedSuggestion);

    });

    // Hide suggestions when user clicks outside the input box or suggestions container
    $(document).on('click', function(event) {
        if (!$(event.target).closest('#searchInputBox').length && !$(event.target).closest('#suggestionsContainer').length) {
        //$('#suggestionsContainer').hide();
        }
    });

    $('.showSearchPage').on('click', function () {

        const params = getUrlParams();
        const selectedMaterialTypes = params['material_type'] ? params['material_type'].split(',') : [];
        const selectedFebricTypes = params['fabric_type'] ? params['fabric_type'].split(',') : [];
        const selectedCountryTypes = params['country_type'] ? params['country_type'].split(',') : [];
        const selectedColorTypes = params['colour'] ? params['colour'].split(',') : [];
        const selectedFabricPatternTypes = params['fabric_pattern'] ? params['fabric_pattern'].split(',') : [];
        const selectedFabricFormationTypes = params['fabric_formation'] ? params['fabric_formation'].split(',') : [];
        const selectedStretchTypes = params['stretch'] ? params['stretch'].split(',') : [];
        const selectedDyedTypes = params['dyed'] ? params['dyed'].split(',') : [];
        const selectedMoq = params['moq'] || '';
        const selectedSampleOffering = params['sample_offering'] || '';
        const selectedPriceRange = params['price_from'] || '';
        const selectedWidthFrom = params['width_from'] || '';
        const selectedWidthTo = params['width_to'] || '';

        $('.search_material_type').prop('checked', false);
        // Check the checkboxes based on the selected material types
        $('.search_material_type').each(function () {
            const checkboxValue = $(this).val();
            if (selectedMaterialTypes.includes(checkboxValue)) {
                $(this).prop('checked', true);
            }
        });

        $('.search_fabric_type').prop('checked', false);
        $('.search_fabric_type').each(function () {
            const checkboxFebricValue = $(this).val();
            if (selectedFebricTypes.includes(checkboxFebricValue)) {
                $(this).prop('checked', true);
            }
        });

        $('.search_color_type').prop('checked', false);
        $('.search_color_type').each(function () {
            const checkboxColorValue = $(this).val();
            if (selectedColorTypes.includes(checkboxColorValue)) {
                $(this).prop('checked', true);
            }
        });

        $('.search_fabric-pattern_type').prop('checked', false);
        $('.search_fabric-pattern_type').each(function () {
            const checkboxFabricPatternValue = $(this).val();
            if (selectedFabricPatternTypes.includes(checkboxFabricPatternValue)) {
                $(this).prop('checked', true);
            }
        });

        $('.search_fabric-formation_type').prop('checked', false);
        $('.search_fabric-formation_type').each(function () {
            const checkboxFabricFormationValue = $(this).val();
            if (selectedFabricFormationTypes.includes(checkboxFabricFormationValue)) {
                $(this).prop('checked', true);
            }
        });

        $('search_stretch_type').prop('checked', false);
        $('.search_stretch_type').each(function () {
            const checkboxStretchValue = $(this).val();
            if (selectedStretchTypes.includes(checkboxStretchValue)) {
                $(this).prop('checked', true);
            }
        });

        $('search_dyed_type').prop('checked', false);
        $('.search_dyed_type').each(function () {
            const checkboxDyedValue = $(this).val();
            if (selectedDyedTypes.includes(checkboxDyedValue)) {
                $(this).prop('checked', true);
            }
        });


        $('.search_country_type').prop('checked', false);
        // Check the checkboxes based on the selected country types
        $('.search_country_type').each(function () {
            const checkboxCountryValue = $(this).val();
            if (selectedCountryTypes.includes(checkboxCountryValue)) {
                $(this).prop('checked', true);
            }
        });

        if (selectedMoq) {
            $(`input[name="searchMoq"][value="${selectedMoq}"]`).prop('checked', true);
        }

        if (selectedPriceRange) {
            $(`input[name="price"][value="${selectedPriceRange}"]`).prop('checked', true);
        }


        if (selectedSampleOffering) {
            $(`input[name="sampleOffering"][value="${selectedSampleOffering}"]`).prop('checked', true); // Select the appropriate radio button
        }

        $('#width_from_search').val(selectedWidthFrom);
        $('#width_to_search').val(selectedWidthTo);


        if (selectedMaterialTypes.length > 0) {
            $('#collapse1One').addClass('show');
            $('#collapse1One').closest('.accordion-item').find('.accordion-button').removeClass('collapsed');
        }

        if (selectedPriceRange.length > 0) {
            $('#collapse000One').addClass('show');
            $('#collapse000One').closest('.accordion-item').find('.accordion-button').removeClass('collapsed');
        }

        if (selectedMoq.length > 0) {
            $('#collapse0One').addClass('show');
            $('#collapse0One').closest('.accordion-item').find('.accordion-button').removeClass('collapsed');
        }


        if (selectedSampleOffering.length > 0) {
            $('#collapse00One').addClass('show');
            $('#collapse00One').closest('.accordion-item').find('.accordion-button').removeClass('collapsed');
        }

        if(selectedFebricTypes.length > 0){
            $('#collapseFebric').addClass('show');
            $('#collapseFebric').closest('.accordion-item').find('.accordion-button').removeClass('collapsed');
        }

        if(selectedColorTypes.length > 0){
            $('#collapseColor').addClass('show');
            $('#collapseColor').closest('.accordion-item').find('.accordion-button').removeClass('collapsed');
        }

        if(selectedFabricPatternTypes.length > 0){
            $('#collapseFabricPattern').addClass('show');
            $('#collapseFabricPattern').closest('.accordion-item').find('.accordion-button').removeClass('collapsed');
        }

        if(selectedFabricFormationTypes.length > 0){
            $('#collapseFabricFormation').addClass('show');
            $('#collapseFabricFormation').closest('.accordion-item').find('.accordion-button').removeClass('collapsed');
        }

        if(selectedDyedTypes.length > 0){
            $('#collapseDyed').addClass('show');
            $('#collapseDyed').closest('.accordion-item').find('.accordion-button').removeClass('collapsed');
        }
        if(selectedStretchTypes.length > 0){
            $('#collapseStretch').addClass('show');
            $('#collapseStretch').closest('.accordion-item').find('.accordion-button').removeClass('collapsed');
        }

        if(selectedWidthTo != '' || selectedWidthFrom != '' ){
            $('#collapseWidth').addClass('show');
            $('#collapseWidth').closest('.accordion-item').find('.accordion-button').removeClass('collapsed');
        }

        $('.searchpage').show();
        $('.dashboardpage').hide();
        $('.headerpage').hide();
        $('.footer').hide();

        filterOrders(pageSearch, viewSearch,sortBySearch, encodedMaterialTypesStringSearch,encodedCountryTypesStringSearch,encodedFabricTypesStringSearch,encodedColoursStringSearch,encodedFabricFormationStringSearch,stretchStringSearch,sampleStringSearch,moqStringSearch,widthFromValueSearch,widthToValueSearch,priceFromSearch,priceToSearch,searchTermSearch,encodedFabricPatternTypesStringSearch,dyedStringSearch);

        if (window.location.pathname === "/buyer/dashboard") {
            updateHeadingWithFiltersDashbord();
        }

    });

    $('.arrow-close a').on('click', function () {
        $('.searchpage').hide();
        $('.dashboardpage').show();
        $('.headerpage').show();
        $('.footer').show();
        location.reload();
    });

    $('#clearFilterSearch').click(function(){
        window.location.href = `${window.location.origin}/buyer/circular-market-place`;

    });

    function getUrlParams() {
        const params = new URLSearchParams(window.location.search);
        const result = {};
        for (const [key, value] of params.entries()) {
            result[key] = value;
        }
        return result;
    }

    $('.countryMapShow').click(function() {
        if ($('.filter-range').hasClass('showMap')) {
            $('.filter-range').removeClass('showMap');
            $('.map-country').addClass('showMap');
        } else {
            $('.filter-range').addClass('showMap');
            $('.map-country').removeClass('showMap');
        }
    });

    $('.price-filters a').click(function(e) {
        e.preventDefault();

        $('.filter-range').addClass('allRangeView');
        $('.allFiterShow').css('display', 'block');
        $('.price-filters').hide();

        $('.filter-range').css({
            'display': 'flex',
            'flex-direction': 'column',            
        });

        $('.filter-price-range').show();

        $('.filter-range > *').css({
            'width': '100%'
        });
    });

    let mapCountry;
    const itemsPerBatch = 10;
    let currentCountryIndex = 0;
    let currentMaterialIndex = 0;

    $('.country-type').hide();
    $('.material-selet-box').hide();
    $('.more-item-show').hide();


    $('.moreCountry a').on('click', function (e) {
        e.preventDefault();
        const $btn = $(this);
        const $container = $btn.closest('.materialItems,.countryItems, .febricItems, .colorItems, .fabricPatternItems, .fabricFormationItems, .stretchItems, .dyedItems');
        const hiddenItems = $container.find('.more-item-show:hidden');

        if ($btn.hasClass('show-more')) {
            hiddenItems.slice(0, itemsPerBatch).fadeIn();
            if ($container.find('.more-item-show:hidden').length === 0) {
                $btn.hide();
                $container.find('.show-less').show();
            }
        } else if ($btn.hasClass('show-less')) {
            $container.find('.more-item-show').slice(itemsPerBatch).fadeOut();
            $btn.hide();
            $container.find('.show-more').show();
        }
    });

    $('.countrySearchText').on('keyup', function () {
        const searchCountryValue = $(this).val().toLowerCase();

        $('.country-type').each(function () {
            const countryName = $(this).find('label').text().toLowerCase();
            if (countryName.includes(searchCountryValue)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });

        const visibleCountryItems = $('.country-type:visible').length;
        if (visibleCountryItems > 10) {
            $('.country-type:visible').slice(10).hide();
            $('.moreCountry').show();
        } else {
            $('.moreCountry').hide();
        }
    });

    $('.mateSearch').on('keyup', function () {
        const searchMatValue = $(this).val().toLowerCase();

        $('.material-selet-box').each(function () {
            const countryName = $(this).find('label').text().toLowerCase();
            if (countryName.includes(searchMatValue)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });

        const visibleCountryItems = $('.material-selet-box:visible').length;
        if (visibleCountryItems > 10) {
            $('.material-selet-box:visible').slice(10).hide();
            $('.mateShow').show();
        } else {
            $('.mateShow').hide();
        }
    });


    $('.febricSearchText').on('keyup', function () {
        const searchFebricValue = $(this).val().toLowerCase();

        $('.fabric-item').each(function () {
            const febricName = $(this).find('label').text().toLowerCase();
            if (febricName.includes(searchFebricValue)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });

        $('.febricItems').each(function () {
            const visibleItems = $(this).find('.fabric-item:visible');

            if (visibleItems.length > 10) {
                visibleItems.slice(10).hide();
                $(this).find('.moreCountry').show();
            } else {
                $(this).find('.moreCountry').hide();
            }
        });
    });

    $('.colorSearchText').on('keyup', function () {
        const searchColorValue = $(this).val().toLowerCase();

        $('.color-type').each(function () {
            const colorName = $(this).find('label').text().toLowerCase();
            if (colorName.includes(searchColorValue)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });

        $('.colorItems').each(function () {
            const visibleItems = $(this).find('.color-type:visible');

            if (visibleItems.length > 10) {
                visibleItems.slice(10).hide();
                $(this).find('.moreCountry').show();
            } else {
                $(this).find('.moreCountry').hide();
            }
        });
    });

    $('.fabricPatternSearchText').on('keyup', function () {
        const searchFebricPatternValue = $(this).val().toLowerCase();

        $('.fabric-pattern-type').each(function () {
            const fabPattName = $(this).find('label').text().toLowerCase();
            if (fabPattName.includes(searchFebricPatternValue)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });

        $('.fabricPatternItems').each(function () {
            const visibleItems = $(this).find('.fabric-pattern-type:visible');

            if (visibleItems.length > 10) {
                visibleItems.slice(10).hide();
                $(this).find('.moreCountry').show();
            } else {
                $(this).find('.moreCountry').hide();
            }
        });
    });

    $('.fabricFormationSearchText').on('keyup', function () {
        const searchFebricFormationValue = $(this).val().toLowerCase();

        $('.fabric-formation-type').each(function () {
            const fabForName = $(this).find('label').text().toLowerCase();
            if (fabForName.includes(searchFebricFormationValue)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });

        $('.fabricFormationItems').each(function () {
            const visibleItems = $(this).find('.fabric-formation-type:visible');

            if (visibleItems.length > 10) {
                visibleItems.slice(10).hide();
                $(this).find('.moreCountry').show();
            } else {
                $(this).find('.moreCountry').hide();
            }
        });
    });

    $('.strecthSearchText').on('keyup', function () {
        const searchStretchValue = $(this).val().toLowerCase();

        $('.stretch-type').each(function () {
            const fabForName = $(this).find('label').text().toLowerCase();
            if (fabForName.includes(searchStretchValue)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });

        $('.stretchItems').each(function () {
            const visibleItems = $(this).find('.stretch-type:visible');

            if (visibleItems.length > 10) {
                visibleItems.slice(10).hide();
                $(this).find('.moreCountry').show();
            } else {
                $(this).find('.moreCountry').hide();
            }
        });
    });

    $('.dyedSearchText').on('keyup', function () {
        const searchDyedValue = $(this).val().toLowerCase();

        $('.dyed-type').each(function () {
            const dyedName = $(this).find('label').text().toLowerCase();
            if (dyedName.includes(searchDyedValue)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });

        $('.dyedItems').each(function () {
            const visibleItems = $(this).find('.dyed-type:visible');

            if (visibleItems.length > 10) {
                visibleItems.slice(10).hide();
                $(this).find('.moreCountry').show();
            } else {
                $(this).find('.moreCountry').hide();
            }
        });
    });

    showNextCountry();
    //showNextMaterial();
    let markers = [];
    initCountryMap();

    if(encodedCountryTypesStringSearch !=''){
        const countriesArray = encodedCountryTypesStringSearch.split(",").map(item => item.trim()); // Trim to remove extra spaces
        //loadGeoJSON(countriesArray,[]);
        //filterOrders(pageSearch, viewSearch,sortBySearch, encodedMaterialTypesStringSearch,encodedCountryTypesStringSearch,encodedFabricTypesStringSearch,encodedColoursStringSearch,encodedFabricFormationStringSearch,stretchStringSearch,sampleStringSearch,moqStringSearch,widthFromValueSearch,widthToValueSearch,priceFromSearch,priceToSearch,searchTermSearch,'','');
    }



    function initCountryMap() {

        mapCountry = new google.maps.Map(document.getElementById("mapBox"), {
            center: { lat: 20, lng: 0 },
            zoom: 2.1,
            disableDefaultUI: true,
            styles: [
                {
                    elementType: "labels",
                    stylers: [{ visibility: "off" }]
                },
                {
                    featureType: "administrative",
                    stylers: [{ visibility: "off" }]
                },
                {
                    featureType: "landscape",
                    stylers: [{ color: "#355538" }]
                },
                {
                    featureType: "water",
                    stylers: [{ color: "#1e302c" }]
                },
                {
                    featureType: "road",
                    stylers: [{ visibility: "off" }]
                }
            ],
            restriction: {
                latLngBounds: {
                    north: 85,
                    south: -85,
                    east: 180,
                    west: -180
                },
                strictBounds: false,
            },
            minZoom: 2.1,
            maxZoom: 5,
        });
    }

    function showNextCountry() {
        $('.materialItems,.countryItems, .febricItems, .colorItems,.fabricPatternItems,.fabricFormationItems,.stretchItems,.dyedItems').each(function() {
                const $container = $(this);
                const $items = $container.find('.more-item-show');

            // Hide all items initially and then show only the first batch
                $items.hide();
                $items.slice(0, itemsPerBatch).show();

             // Show the "Show more" button if there are more items than the batch size
            if ($items.length > itemsPerBatch) {
            $container.find('.moreCountry').show();
            }
         });
    }


    function loadGeoJSON(countryNames = [], locations = []) {
        const geoJsonUrl = 'https://raw.githubusercontent.com/datasets/geo-boundaries-world-110m/master/countries.geojson';

        // Clear previous markers
        clearMarkers();

        const bounds = new google.maps.LatLngBounds();

        // Normalize country names
        countryNames = countryNames.map(name =>
            name === "United States" ? "United States of America" : name
        );

        // If no country names, show only location markers
        if (!countryNames || countryNames.length === 0) {
            console.warn("No country names provided, only showing location markers.");

            locations.forEach((location, index) => {
                if (!location || !isValidLatLng(location.lat, location.lng)) {
                    console.error(`Invalid location coordinates:`, location);
                    return;
                }

                addMarker(
                    { lat: location.lat, lng: location.lng },
                    location.title,
                    location.type,
                    location.qyt,
                    index,
                    false // Default: Outside country
                );
                bounds.extend({ lat: location.lat, lng: location.lng });
            });

            if (!bounds.isEmpty()) {
                mapCountry.fitBounds(bounds);
            }
            return;
        }

        // Fetch GeoJSON data
        fetch(geoJsonUrl)
            .then((response) => response.json())
            .then((data) => {
                const filteredFeatures = data.features.filter((feature) =>
                    countryNames.some(name => feature.properties.admin === name)
                );
                if (filteredFeatures.length > 0) {
                    mapCountry.data.forEach((feature) => {
                        mapCountry.data.remove(feature);
                    });

                    mapCountry.data.addGeoJson({
                        type: "FeatureCollection",
                        features: filteredFeatures,
                    });

                    mapCountry.data.setStyle({
                        fillColor: "#CBAE5B",
                        strokeColor: "#CBAE5B",
                        strokeWeight: 3,
                        fillOpacity: 1,
                    });

                    let countryPolygons = [];

                    filteredFeatures.forEach((feature) => {
                        if (feature.geometry.type === "Polygon") {
                            let polygon = turf.polygon([feature.geometry.coordinates[0]]);
                            countryPolygons.push(polygon);
                        } else if (feature.geometry.type === "MultiPolygon") {
                            feature.geometry.coordinates.forEach((polygon) => {
                                if (polygon[0].length < 4) {
                                    console.warn(`Skipping invalid polygon for ${feature.properties.admin}`, polygon);
                                    return;
                                }
                                let multiPoly = turf.polygon([polygon[0]]);
                                countryPolygons.push(multiPoly);
                            });
                        }

                        const countryBounds = new google.maps.LatLngBounds();

                        feature.geometry.coordinates.forEach((polygon) => {
                            polygon.forEach((coord) => {
                                if (!isValidLatLng(coord[1], coord[0])) return;
                                let latLng = new google.maps.LatLng(coord[1], coord[0]);
                                countryBounds.extend(latLng);
                            });
                        });

                        bounds.union(countryBounds);
                    });

                    // Add location markers and check if they are inside a country
                    locations.forEach((location, index) => {
                        if (!location || !isValidLatLng(location.lat, location.lng)) {
                            console.error(`Invalid location coordinates:`, location);
                            return;
                        }

                        const point = turf.point([location.lng, location.lat]);

                        let isInside = countryPolygons.some((polygon) => {
                            let inside = turf.booleanPointInPolygon(point, polygon);
                            return inside;
                        });

                        addMarker(
                            { lat: location.lat, lng: location.lng },
                            location.title,
                            location.type,
                            location.qyt,
                            index,
                            isInside
                        );
                        bounds.extend({ lat: location.lat, lng: location.lng });
                    });

                    if (!bounds.isEmpty()) {
                        mapCountry.fitBounds(bounds);
                    }
                } else {
                    console.log("Countries not found in GeoJSON file.");
                }
            })
            .catch((error) => {
                console.error("Error loading GeoJSON:", error);
            });
    }

    // Function to validate latitude and longitude
    function isValidLatLng(lat, lng) {
        return Number.isFinite(lat) && Number.isFinite(lng) && lat >= -90 && lat <= 90 && lng >= -180 && lng <= 180;
    }

    // Function to add marker
    function addMarker(position, title, type, quantity, index, isInsideCountry) {

        let MarkerIcon = isInsideCountry ? "/img/frontend/map-marker.svg" : "/img/frontend/search-map-marker2.svg";
        //let MarkerIcon = "/img/frontend/search-map-marker2.svg";

        // Set default size
        let defaultSize = 80; // Adjust base size as needed

        const marker = new google.maps.Marker({
            position: position,
            map: mapCountry,
            title: title,
            icon: {
                url: MarkerIcon,
                scaledSize: new google.maps.Size(defaultSize, defaultSize * 1.6), // Adjust ratio
            },
        });

        const infoWindowContent = `
            <div class="info-window-marker">
                <div class="info-window-section">
                    <p class="info-window-label">Material Type</p>
                    <p class="info-window-value">${type}</p>
                </div>
                <div class="info-window-section">
                    <p class="info-window-label">QTY</p>
                    <p class="info-window-value">${quantity} m</p>
                </div>
            </div>
        `;

        const infoWindow = new google.maps.InfoWindow({ content: infoWindowContent });

        marker.addListener("click", () => {
            infoWindow.open(mapCountry, marker);
        });

        markers.push(marker);

        // Function to update marker size based on zoom
        function updateMarkerSize() {
            let zoomLevel = mapCountry.getZoom(); // Get current zoom level
            let newSize = defaultSize * (zoomLevel / 10); // Adjust scaling factor

            marker.setIcon({
                url: MarkerIcon,
                scaledSize: new google.maps.Size(newSize, newSize * 1.6),
            });
        }

        // Listen for zoom changes
          google.maps.event.addListener(mapCountry, "zoom_changed", updateMarkerSize);

          // Initialize correct size
          updateMarkerSize();
    }

    // Function to clear previous markers
    function clearMarkers() {
        markers.forEach(marker => marker.setMap(null));
        markers = [];
    }


    // Function to load orders based on page and view
    function filterOrders(page, view,sortBy, encodedMaterialTypesString,encodedCountryTypesString,encodedFabricTypesString,encodedColoursString,encodedFabricFormationString,stretchString,sampleString,moqString,widthFromValue,widthToValue,priceFrom,priceTo,searchTerm,encodedFabricPatternString,dyed) {

        let countryNames = []; // Empty array

        if (encodedCountryTypesString && encodedCountryTypesString.trim() !== '') {
            countryNames = decodeURIComponent(encodedCountryTypesString).split(",");
        }

        $.ajax({
            url: "{{ route('frontend.buyer.circularMarketPlaceDataMap') }}",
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

               if(response.products.length > 0){
                    let productMap =[];
                    response.products.forEach((item) => {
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
                    });
                    loadGeoJSON(countryNames, productMap);
               }else{
                loadGeoJSON(countryNames, []);
               }

            },
            error: function (xhr) {
                console.error("Error:", xhr.responseText);
                toastr.error("Failed to load orders.");
            }
        });
    }


    function updateHeadingWithFiltersDashbord() {
        const url = window.location.href;
        const filters = getUrlParams(url);
        const heading_filter = document.getElementById('selected-filters-heading-search');
        let filterText = '';

        const filterLabels = {
            'material_type': 'Material Type',
            'country_type': 'Country Type',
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

        if (filters['price_from'] && filters['price_to']) {
            filterText += `<div class="filter-by">
                <p>Price Range</p>
                <button onclick="removeDashFilter('price_from', true)">
                    Price Range: ${filters['price_from']} - ${filters['price_to']}
                    <img src="/img/frontend/cross.svg" class="img-fluid" alt="cross">
                </button>
            </div>`;
        }

        if (filters['width_from'] && filters['width_to']) {
            filterText += `<div class="filter-by">
                <p>Width Range</p>
                <button onclick="removeDashFilter('width_from', true)">
                    Width Range: ${filters['width_from']} - ${filters['width_to']}
                    <img src="/img/frontend/cross.svg" class="img-fluid" alt="cross">
                </button>
            </div>`;
        }

        for (const [key, value] of Object.entries(filters)) {
            if (filterLabels[key] && key !== 'price_from' && key !== 'price_to' && key !== 'width_from' && key !== 'width_to' && value) {
                filterText += `<div class="filter-by">
                    <p>${filterLabels[key]}</p>
                    <button onclick="removeDashFilter('${key}', true)">
                        ${value}
                        <img src="/img/frontend/cross.svg" class="img-fluid" alt="cross">
                    </button>
                </div>`;
            }
        }

        heading_filter.innerHTML = filterText || '';
    }

    // Ensure function is globally accessible
    window.removeDashFilter = function(filterKey, shouldUpdate = false) {
        const url = new URL(window.location.href);
        const params = new URLSearchParams(url.search);

        params.delete(filterKey);
        if (filterKey === 'price_from') params.delete('price_to');
        if (filterKey === 'price_to') params.delete('price_from');
        if (filterKey === 'width_from') params.delete('width_to');
        if (filterKey === 'width_to') params.delete('width_from');

        history.pushState(null, '', `${url.pathname}?${params.toString()}`);

        if (shouldUpdate) {
            updateHeadingWithFiltersDashbord(); // Only update when called via button click
            location.reload();
        }
    };


});

</script>
