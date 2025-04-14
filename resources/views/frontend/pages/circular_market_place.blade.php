@extends('frontend.layouts.outer')
@section('content')

  <section class="slider slider-market-place">
    <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-indicators">
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active"
          aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1"
          aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2"
          aria-label="Slide 3"></button>
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="3"
          aria-label="Slide 4"></button>
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="4"
          aria-label="Slide 5"></button>
      </div>
      <div class="carousel-inner">
        <div class="carousel-item active">
          <div class="acces-cricular-data">
            <div class="dta-mobile-acess">
          <img src="{{ asset('img/outer_img/cricular-market.png')}}" class="img-fluid for-desktop-market" alt="slider">
          <img src="{{ asset('img/outer_img/cricular-market-tab.png')}}" class="img-fluid for-tab-market" alt="slider">
          <img src="{{ asset('img/outer_img/cricular-market-mob.png')}}" class="img-fluid for-mobile-market" alt="slider">
          </div>
          <div class="sku-support-mobile-view">
          <div class="carousel-caption d-none d-md-block">
            <div class="premium-access">
              <h6>Freemium</h6>
              <h2>ACCESS OUR CIRCULAR <br> MARKETPLACE </h2>
              <div class="end-our-producr">
                <div class="end-our-producr-img">
                  <img src="{{ asset('img/outer_img/box.svg')}}" alt="box">
                </div>
                <div class="end-our-producr-content">
                  <p>5,000 SKUS to support the sustainability of <br> your end-product. </p>
                </div>
              </div>
              <div class="end-our-producr">
                <div class="end-our-producr-img">
                  <img src="{{ asset('img/outer_img/avilabel.svg')}}" alt="box">
                </div>
                <div class="end-our-producr-content">
                  <p>Deadstock available, with lifecycle impact <br> reduced by 80%.</p>
                </div>
              </div>
              <div class="end-our-producr">
                <div class="end-our-producr-img">
                  <img src="{{ asset('img/outer_img/price.svg')}}" alt="box">
                </div>
                <div class="end-our-producr-content">
                  <p>Low price – accelerate procurement in <br> volume and create high level of impact. </p>
                </div>
              </div>
              <div class="enter-prc-b">
                <button id="access_now">Access Now!</button>
              </div>
            </div>

          </div>
          </div>
          </div>
        </div>
        <div class="carousel-item">
           <div class="acces-cricular-data">
            <div class="dta-mobile-acess">
           <img src="{{ asset('img/outer_img/cricular-market.png')}}" class="img-fluid for-desktop-market" alt="slider">
          <img src="{{ asset('img/outer_img/cricular-market-tab.png')}}" class="img-fluid for-tab-market" alt="slider">
          <img src="{{ asset('img/outer_img/cricular-market-mob.png')}}" class="img-fluid for-mobile-market" alt="slider">
          </div>
          <div class="sku-support-mobile-view">
          <div class="carousel-caption d-none d-md-block">
            <div class="premium-access">
              <h6>Freemium</h6>
              <h2>ACCESS OUR CIRCULAR <br> MARKETPLACE </h2>
              <div class="end-our-producr">
                <div class="end-our-producr-img">
                  <img src="{{ asset('img/outer_img/box.svg')}}" alt="box">
                </div>
                <div class="end-our-producr-content">
                  <p>5,000 SKUS to support the sustainability of <br> your end-product. </p>
                </div>
              </div>
              <div class="end-our-producr">
                <div class="end-our-producr-img">
                  <img src="{{ asset('img/outer_img/avilabel.svg')}}" alt="box">
                </div>
                <div class="end-our-producr-content">
                  <p>Deadstock available, with lifecycle impact <br> reduced by 80%.</p>
                </div>
              </div>
              <div class="end-our-producr">
                <div class="end-our-producr-img">
                  <img src="{{ asset('img/outer_img/price.svg')}}" alt="box">
                </div>
                <div class="end-our-producr-content">
                  <p>Low price – accelerate procurement in <br> volume and create high level of impact. </p>
                </div>
              </div>
              <div class="enter-prc-b">
                <button id="access_now">Access Now!</button>
              </div>
            </div>

          </div>
          </div>
          </div>

          </div>
        </div>
        <div class="carousel-item">
            <div class="acces-cricular-data">
            <div class="dta-mobile-acess">
          <img src="{{ asset('img/outer_img/cricular-market.png')}}" class="img-fluid for-desktop-market" alt="slider">
          <img src="{{ asset('img/outer_img/cricular-market-tab.png')}}" class="img-fluid for-tab-market" alt="slider">
          <img src="{{ asset('img/outer_img/cricular-market-mob.png')}}" class="img-fluid for-mobile-market" alt="slider">
          </div>
          <div class="sku-support-mobile-view">
          <div class="carousel-caption d-none d-md-block">
            <div class="premium-access">
              <h6>Freemium</h6>
              <h2>ACCESS OUR CIRCULAR <br> MARKETPLACE </h2>
              <div class="end-our-producr">
                <div class="end-our-producr-img">
                  <img src="{{ asset('img/outer_img/box.svg')}}" alt="box">
                </div>
                <div class="end-our-producr-content">
                  <p>5,000 SKUS to support the sustainability of <br> your end-product. </p>
                </div>
              </div>
              <div class="end-our-producr">
                <div class="end-our-producr-img">
                  <img src="{{ asset('img/outer_img/avilabel.svg')}}" alt="box">
                </div>
                <div class="end-our-producr-content">
                  <p>Deadstock available, with lifecycle impact <br> reduced by 80%.</p>
                </div>
              </div>
              <div class="end-our-producr">
                <div class="end-our-producr-img">
                  <img src="{{ asset('img/outer_img/price.svg')}}" alt="box">
                </div>
                <div class="end-our-producr-content">
                  <p>Low price – accelerate procurement in <br> volume and create high level of impact. </p>
                </div>
              </div>
              <div class="enter-prc-b">
                <button id="access_now">Access Now!</button>
              </div>
            </div>

          </div>
          </div>
          </div>
        </div>
        <div class="carousel-item">
           <div class="acces-cricular-data">
            <div class="dta-mobile-acess">
           <img src="{{ asset('img/outer_img/cricular-market.png')}}" class="img-fluid for-desktop-market" alt="slider">
          <img src="{{ asset('img/outer_img/cricular-market-tab.png')}}" class="img-fluid for-tab-market" alt="slider">
          <img src="{{ asset('img/outer_img/cricular-market-mob.png')}}" class="img-fluid for-mobile-market" alt="slider">
          </div>
          <div class="sku-support-mobile-view">
          <div class="carousel-caption d-none d-md-block">
            <div class="premium-access">
              <h6>Freemium</h6>
              <h2>ACCESS OUR CIRCULAR <br> MARKETPLACE </h2>
              <div class="end-our-producr">
                <div class="end-our-producr-img">
                  <img src="{{ asset('img/outer_img/box.svg')}}" alt="box">
                </div>
                <div class="end-our-producr-content">
                  <p>5,000 SKUS to support the sustainability of <br> your end-product. </p>
                </div>
              </div>
              <div class="end-our-producr">
                <div class="end-our-producr-img">
                  <img src="{{ asset('img/outer_img/avilabel.svg')}}" alt="box">
                </div>
                <div class="end-our-producr-content">
                  <p>Deadstock available, with lifecycle impact <br> reduced by 80%.</p>
                </div>
              </div>
              <div class="end-our-producr">
                <div class="end-our-producr-img">
                  <img src="{{ asset('img/outer_img/price.svg')}}" alt="box">
                </div>
                <div class="end-our-producr-content">
                  <p>Low price – accelerate procurement in <br> volume and create high level of impact. </p>
                </div>
              </div>
              <div class="enter-prc-b">
                <button id="access_now">Access Now!</button>
              </div>
            </div>

          </div>
          </div>
          </div>
        </div>
        <div class="carousel-item">
           <div class="acces-cricular-data">
            <div class="dta-mobile-acess">
            <img src="{{ asset('img/outer_img/cricular-market.png')}}" class="img-fluid for-desktop-market" alt="slider">
          <img src="{{ asset('img/outer_img/cricular-market-tab.png')}}" class="img-fluid for-tab-market" alt="slider">
          <img src="{{ asset('img/outer_img/cricular-market-mob.png')}}" class="img-fluid for-mobile-market" alt="slider">
          </div>
          <div class="sku-support-mobile-view">
          <div class="carousel-caption d-none d-md-block">
            <div class="premium-access">
              <h6>Freemium</h6>
              <h2>ACCESS OUR CIRCULAR <br> MARKETPLACE </h2>
              <div class="end-our-producr">
                <div class="end-our-producr-img">
                  <img src="{{ asset('img/outer_img/box.svg')}}" alt="box">
                </div>
                <div class="end-our-producr-content">
                  <p>5,000 SKUS to support the sustainability of <br> your end-product. </p>
                </div>
              </div>
              <div class="end-our-producr">
                <div class="end-our-producr-img">
                  <img src="{{ asset('img/outer_img/avilabel.svg')}}" alt="box">
                </div>
                <div class="end-our-producr-content">
                  <p>Deadstock available, with lifecycle impact <br> reduced by 80%.</p>
                </div>
              </div>
              <div class="end-our-producr">
                <div class="end-our-producr-img">
                  <img src="{{ asset('img/outer_img/price.svg')}}" alt="box">
                </div>
                <div class="end-our-producr-content">
                  <p>Low price – accelerate procurement in <br> volume and create high level of impact. </p>
                </div>
              </div>
              <div class="enter-prc-b">
                <button id="access_now">Access Now!</button>
              </div>
            </div>

          </div>
          </div>
          </div>
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions"
        data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions"
        data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>

  </section>


  <section class="our-leader-partner">
      <div class="container-fluid">
        <div class="row align-items-center">
          <div class="col-xxl-5 col-xl-5 col-lg-5 col-md-12">
            <div class="leading-heading">
              <h2>Search frOM over <span>100 of our leading suppliers</span></h2>
            </div>
          </div>
    
    
          <div class="col-xxl-7 col-xl-7 col-lg-7 col-md-12">
            <div class="our-partner-logo">
              <div class="slick-carousel4">
                <div class="item">
                  <div class="partner-logo">
                    <img src="{{ asset('img/outer_img/Karghewale.svg')}}" class="img-fluid" alt="logo">
                  </div>
                </div>
                <div class="item">
                  <div class="partner-logo">
                    <img src="{{ asset('img/outer_img/hemploom.svg')}}" class="img-fluid" alt="logo">
                  </div>
                </div>
                <div class="item">
                  <div class="partner-logo">
                    <img src="{{ asset('img/outer_img/Infinitdenim.svg')}}" class="img-fluid" alt="logo">
                  </div>
                </div>
                <div class="item">
                  <div class="partner-logo">
                    <img src="{{ asset('img/outer_img/kgenim.svg')}}" class="img-fluid" alt="logo">
                  </div>
                </div>
                <div class="item">
                  <div class="partner-logo">
                    <img src="{{ asset('img/outer_img/logo-occ-horitzontal.svg')}}" class="img-fluid" alt="logo">
                  </div>
                </div>
                <div class="item">
                  <div class="partner-logo">
                    <img src="{{ asset('img/outer_img/mehara-shaw.svg')}}" class="img-fluid" alt="logo">
                  </div>
                </div>
                <div class="item">
                  <div class="partner-logo">
                    <img src="{{ asset('img/outer_img/ocl.svg')}}" class="img-fluid" alt="logo">
                  </div>
                </div>
                <div class="item">
                  <div class="partner-logo">
                    <img src="{{ asset('img/outer_img/seidentraum.svg')}}" class="img-fluid" alt="logo">
                  </div>
                </div>
                <div class="item">
                  <div class="partner-logo">
                    <img src="{{ asset('img/outer_img/usha.svg')}}" class="img-fluid" alt="logo">
                  </div>
                </div>
                <div class="item">
                  <div class="partner-logo">
                    <img src="{{ asset('img/outer_img/vomen.svg')}}" class="img-fluid" alt="logo">
                  </div>
                </div>
                <div class="item">
                  <div class="partner-logo">
                    <img src="{{ asset('img/outer_img/logo-occ-horitzontal.svg')}}" class="img-fluid" alt="logo">
                  </div>
                </div>
    
              </div>
            </div>
          </div>
    
    
    
        </div>
      </div>
    </section>


  <section class="book-sourceproject">

    <div class="book-srcproject">
      <h2>Book a sourcing project today</h2>
      <div class="enter-prc-b">
        <button id="book_demo">Book Now!</button>

      </div>

    </div>
  </section>





  <section class="location-access advance-search-data">
    <div class="container-fluid p-0">
      <div class="row g-0">
        <div class="col-xl-6 col-lg-6 col-md-12" style="position:relative;">
          <div class="loactionwith-map">
            <img src="{{ asset('img/outer_img/search-map.png')}}" class="img-fluid" alt="map">
          </div>

          <div class="map-frame">
            <img src="{{ asset('img/outer_img/map-frame.png')}}" class="img-fluid" alt="map">
          </div>
        </div>
        <div class="col-xl-6 col-lg-6 col-md-12">
          <div class="loactionwith-realtime">


            <div id="carouselExampleIndicators" class="carousel slide">
              <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"
                  aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"
                  aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"
                  aria-label="Slide 3"></button>
              </div>
              <div class="carousel-inner">
                <div class="carousel-item active">
                   <div class="what-canfind-instaaly">
                    <div class="need-instaly">
                  <h2><span>Find What You Need Instantly </span> with Smart Search <br>
                    Our intuitive search feature helps you quickly locate <br> the right materials, suppliers, or orders
                    with
                    ease.</h2>
                  </div>
                  <div class="advaced-suggestions">
                  <div class="advanced-search-feature">
                    <div class="search-img">
                      <img src="{{ asset('img/outer_img/search.svg')}}" class="img-fluid" alt="search">
                    </div>
                    <div class="search-content">
                      <h6>Advanced Searching</h6>
                      <p>Hundreds of suppliers, across multiple territories across the globe.</p>
                    </div>
                  </div>

                  <div class="advanced-search-feature">
                    <div class="search-img">
                      <img src="{{ asset('img/outer_img/cpu.svg')}}" class="img-fluid" alt="search">
                    </div>
                    <div class="search-content">
                      <h6>Real-Time Suggestions</h6>
                      <p>Our AI-powered search suggests relevant results as you <br> type, helping you discover options
                        faster and more efficiently.</p>
                    </div>
                  </div>

                  <div class="advanced-search-feature">
                    <div class="search-img">
                      <img src="{{ asset('img/outer_img/airplay.svg')}}" class="img-fluid" alt="search">
                    </div>
                    <div class="search-content">
                      <h6>Seamless Navigation</h6>
                      <p>Easily browse through search results with smart categorization and quick-access <br> links.
                        Spend
                        less time searching and more time sourcing.</p>
                    </div>
                  </div>
                </div>
                </div>

                </div>
                <div class="carousel-item">
                   <div class="what-canfind-instaaly">
                    <div class="need-instaly">
                  <h2><span>Find What You Need Instantly </span> with Smart Search <br>
                    Our intuitive search feature helps you quickly locate <br> the right materials, suppliers, or orders
                    with
                    ease.</h2>
                  </div>
                  <div class="advaced-suggestions">
                  <div class="advanced-search-feature">
                    <div class="search-img">
                      <img src="{{ asset('img/outer_img/search.svg')}}" class="img-fluid" alt="search">
                    </div>
                    <div class="search-content">
                      <h6>Advanced Searching</h6>
                      <p>Hundreds of suppliers, across multiple territories across the globe.</p>
                    </div>
                  </div>

                  <div class="advanced-search-feature">
                    <div class="search-img">
                      <img src="{{ asset('img/outer_img/cpu.svg')}}" class="img-fluid" alt="search">
                    </div>
                    <div class="search-content">
                      <h6>Real-Time Suggestions</h6>
                      <p>Our AI-powered search suggests relevant results as you <br> type, helping you discover options
                        faster and more efficiently.</p>
                    </div>
                  </div>

                  <div class="advanced-search-feature">
                    <div class="search-img">
                      <img src="{{ asset('img/outer_img/airplay.svg')}}" class="img-fluid" alt="search">
                    </div>
                    <div class="search-content">
                      <h6>Seamless Navigation</h6>
                      <p>Easily browse through search results with smart categorization and quick-access <br> links.
                        Spend
                        less time searching and more time sourcing.</p>
                    </div>
                  </div>
                </div>
                </div>

                </div>
                <div class="carousel-item">
                    <div class="what-canfind-instaaly">
                    <div class="need-instaly">
                  <h2><span>Find What You Need Instantly </span> with Smart Search <br>
                    Our intuitive search feature helps you quickly locate <br> the right materials, suppliers, or orders
                    with
                    ease.</h2>
                  </div>
                  <div class="advaced-suggestions">
                  <div class="advanced-search-feature">
                    <div class="search-img">
                      <img src="{{ asset('img/outer_img/search.svg')}}" class="img-fluid" alt="search">
                    </div>
                    <div class="search-content">
                      <h6>Advanced Searching</h6>
                      <p>Hundreds of suppliers, across multiple territories across the globe.</p>
                    </div>
                  </div>

                  <div class="advanced-search-feature">
                    <div class="search-img">
                      <img src="{{ asset('img/outer_img/cpu.svg')}}" class="img-fluid" alt="search">
                    </div>
                    <div class="search-content">
                      <h6>Real-Time Suggestions</h6>
                      <p>Our AI-powered search suggests relevant results as you <br> type, helping you discover options
                        faster and more efficiently.</p>
                    </div>
                  </div>

                  <div class="advanced-search-feature">
                    <div class="search-img">
                      <img src="{{ asset('img/outer_img/airplay.svg')}}" class="img-fluid" alt="search">
                    </div>
                    <div class="search-content">
                      <h6>Seamless Navigation</h6>
                      <p>Easily browse through search results with smart categorization and quick-access <br> links.
                        Spend
                        less time searching and more time sourcing.</p>
                    </div>
                  </div>
                </div>
                </div>

                </div>
              </div>
              <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
              </button>
              <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
              </button>
            </div>

          </div>
        </div>
      </div>
    </div>


  </section>

  <section class="start-journey">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-11">
          <div class="sustainability-control">
            <img src="{{ asset('img/outer_img/sut-control.png')}}" alt="sut-control" class="sut-control-desktop">
            <img src="{{ asset('img/outer_img/sut-control-tab.png')}}" alt="sut-control" class="sut-control-tab">
            <div class="metrices-today">
              <h6>Start your sustainability journey <br> and take control of your metrics <br> today!</h6>
              <div class="enter-prc-b">
                <button id="lcaPage">Unlock ENVIromental data</button>

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="source-supplyer">
    <div class="search-leading search-leading-desktop">
      <h6>Source from hundreds of suppliers.</h6>
      <h2>Search FROM over <span> 100 of our selected leading suppliers</span> </h2>
    </div>
    <div class="search-leading search-leading-tab">
      <h2>Search FROM over <span> 100 of our leading suppliers</span> </h2>
    </div>
     <div class="search-leading search-leading-mob">
      <h6>Source from hundreds of suppliers.</h6>
      <h2>Search frOM over  <span> 100 of our leading suppliers</span> </h2>
    </div>
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="our-partner-logo">
            <div class="slick-carousel4">
              <div class="item">
                <div class="partner-logo">
                  <img src="{{ asset('img/outer_img/Karghewale.svg')}}" class="img-fluid" alt="logo">
                </div>
              </div>
              <div class="item">
                <div class="partner-logo">
                  <img src="{{ asset('img/outer_img/hemploom.svg')}}" class="img-fluid" alt="logo">
                </div>
              </div>
              <div class="item">
                <div class="partner-logo">
                  <img src="{{ asset('img/outer_img/Infinitdenim.svg')}}" class="img-fluid" alt="logo">
                </div>
              </div>
              <div class="item">
                <div class="partner-logo">
                  <img src="{{ asset('img/outer_img/kgenim.svg')}}" class="img-fluid" alt="logo">
                </div>
              </div>
              <div class="item">
                <div class="partner-logo">
                  <img src="{{ asset('img/outer_img/logo-occ-horitzontal.svg')}}" class="img-fluid" alt="logo">
                </div>
              </div>
              <div class="item">
                <div class="partner-logo">
                  <img src="{{ asset('img/outer_img/mehara-shaw.svg')}}" class="img-fluid" alt="logo">
                </div>
              </div>
              <div class="item">
                <div class="partner-logo">
                  <img src="{{ asset('img/outer_img/ocl.svg')}}" class="img-fluid" alt="logo">
                </div>
              </div>
              <div class="item">
                <div class="partner-logo">
                  <img src="{{ asset('img/outer_img/seidentraum.svg')}}" class="img-fluid" alt="logo">
                </div>
              </div>
              <div class="item">
                <div class="partner-logo">
                  <img src="{{ asset('img/outer_img/usha.svg')}}" class="img-fluid" alt="logo">
                </div>
              </div>
              <div class="item">
                <div class="partner-logo">
                  <img src="{{ asset('img/outer_img/vomen.svg')}}" class="img-fluid" alt="logo">
                </div>
              </div>
              <div class="item">
                <div class="partner-logo">
                  <img src="{{ asset('img/outer_img/logo-occ-horitzontal.svg')}}" class="img-fluid" alt="logo">
                </div>
              </div>

            </div>
          </div>
        </div>
      </div>

    </div>
  </section>


  <section class="join-ussupplyer">
    <div class="container jpspplr">
      <div class="row">
        <div class="col-xxl-8 col-lg-8 col-md-9">
          <div class="listyour-product">
            <h2>Join us as supplier today</h2>
            <p>START TO LIST YOUR MATERIALS IN THE ProcureCircular MARKETPLACE <br>
              TODAY, VIA OUR CIRCULAR STARTER PACK.</p>
          </div>
        </div>

        <div class="col-xxl-4 col-lg-4 col-md-3">
          <div class="join-today-supplyer">
            <div class="enter-prc-b">
              <button id="plans-page">Join today!</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>




  <section class="resources for-desktop-carousl">
    <div class="pr-heading pt-2 mt-4 mb-3">

      <h2>How our solution can help you</h2>

    </div>
    <div class="container">
      <div class="row">
        <div class="owl-carousel owl-theme owl-carousel3">
          <div class="item">
            <div class="access-marketplace">
              <img src="{{ asset('img/outer_img/access-market.png')}}" class="img-fluid" alt="market">
              <h6>Access your Marketplace</h6>
              <p>September 15, 2023</p>
              <a href="">View more</a>
            </div>
          </div>
          <div class="item">
            <div class="access-marketplace">
              <img src="{{ asset('img/outer_img/procument.png')}}" class="img-fluid" alt="market">
              <h6>Circular Procurement</h6>
              <p>September 15, 2023</p>
              <a href="">View more</a>
            </div>
          </div>
          <div class="item">
            <div class="access-marketplace">
              <img src="{{ asset('img/outer_img/fair-bank.png')}}" class="img-fluid" alt="market">
              <h6>CREATING A CIRCULAR PRODUCT WITH FAIRBANK TEXTILES</h6>
              <p>September 15, 2023</p>
              <a href="">View more</a>
            </div>
          </div>
          <div class="item">
            <div class="access-marketplace">
              <img src="{{ asset('img/outer_img/gap-anay.png')}}" class="img-fluid" alt="market">
              <h6>THE CIRCULARITY GAP REPORT - AN ANALYSIS OF THE CIRCULAR </h6>
              <p>September 15, 2023</p>
              <a href="">View more</a>
            </div>
          </div>

          <div class="item">
            <div class="access-marketplace">
              <img src="{{ asset('img/outer_img/access-market.png')}}" class="img-fluid" alt="market">
              <h6>Access your Marketplace</h6>
              <p>September 15, 2023</p>
              <a href="">View more</a>
            </div>
          </div>
          <div class="item">
            <div class="access-marketplace">
              <img src="{{ asset('img/outer_img/procument.png')}}" class="img-fluid" alt="market">
              <h6>Circular Procurement</h6>
              <p>September 15, 2023</p>
              <a href="">View more</a>
            </div>
          </div>
          <div class="item">
            <div class="access-marketplace">
              <img src="{{ asset('img/outer_img/fair-bank.png')}}" class="img-fluid" alt="market">
              <h6>CREATING A CIRCULAR PRODUCT WITH FAIRBANK TEXTILES</h6>
              <p>September 15, 2023</p>
              <a href="">View more</a>
            </div>
          </div>
          <div class="item">
            <div class="access-marketplace">
              <img src="{{ asset('img/outer_img/gap-anay.png')}}" class="img-fluid" alt="market">
              <h6>THE CIRCULARITY GAP REPORT - AN ANALYSIS OF THE CIRCULAR </h6>
              <p>September 15, 2023</p>
              <a href="">View more</a>
            </div>
          </div>





        </div>
      </div>
    </div>
  </section>



    <section class="resources for-tab-carousl">
     <div class="pr-heading pt-2 mt-4 mb-3">

      <h2>How our solution can help you</h2>

    </div>

    <div class="container for-tabing-column">
      <div class="row">

        <div class="col-md-6">
          <div class="access-marketplace">
            <img src="{{ asset('img/outer_img/procument.png')}}" class="img-fluid" alt="market">
            <h6>Circular Procurement</h6>
            <p>September 15, 2023</p>
            <a href="">View more</a>
          </div>
        </div>

        <div class="col-md-6">
          <div class="access-marketplace">
            <img src="{{ asset('img/outer_img/fair-bank.png')}}" class="img-fluid" alt="market">
            <h6>CREATING A CIRCULAR PRODUCT WITH FAIRBANK TEXTILES</h6>
            <p>September 15, 2023</p>
            <a href="">View more</a>
          </div>
        </div>


        <div class="col-md-6">
          <div class="access-marketplace">
            <img src="{{ asset('img/outer_img/gap-anay.png')}}" class="img-fluid" alt="market">
            <h6>THE CIRCULARITY GAP REPORT - AN ANALYSIS OF THE CIRCULAR </h6>
            <p>September 15, 2023</p>
            <a href="">View more</a>
          </div>
        </div>
        <div class="col-md-6">
          <div class="access-marketplace">
            <img src="{{ asset('img/outer_img/access-market.png')}}" class="img-fluid" alt="market">
            <h6>CREATING A CIRCULAR PRODUCT WITH FAIRBANK TEXTILES</h6>
            <p>September 15, 2023</p>
            <a href="">View more</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <script src="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.min.js"></script>



  <script>
    $(document).ready(function () {
      $(".resource-div").hover(
        function () {
          $(this).addClass("hovered-class"); // Add class on hover
        },
        function () {
          $(this).removeClass("hovered-class"); // Remove class when not hovering
        }
      );
    });
  </script>

  <script>
    $(document).ready(function () {
      $(".circular-div").hover(
        function () {
          $(this).addClass("hovered-class"); // Add class on hover
        },
        function () {
          $(this).removeClass("hovered-class"); // Remove class when not hovering
        }
      );
    });
  </script>

  <script>
    $(document).ready(function () {
      $('.slick-carousel4').slick({
        infinite: true, // Enables looping
        slidesToShow: 10, // Number of visible items (adjust per screen)
        slidesToScroll: 1, // Number of slides to scroll
        autoplay: true,
        margin: 10, // Enables autoplay
        autoplaySpeed: 1000, // Controls speed (2 seconds per slide)
        arrows: true, // Show navigation arrows
        responsive: [
          {
            breakpoint: 1000,
            settings: {
              slidesToShow: 10
            }
          },
          {
            breakpoint: 600,
            settings: {
              slidesToShow: 4
            }
          }
        ]
      });
    });
  </script>


  <script>
    $('.owl-carousel4').owlCarousel({
      loop: true,
      margin: 10,
      nav: true,
      responsive: {
        500: {
          items: 5
        },

        700: {
          items: 5
        },
        1000: {
          items: 10
        }
      }
    })
  </script>

  <script>
    $('.owl-carousel3').owlCarousel({
      loop: true,
      margin: 10,
      nav: true,
      responsive: {
       500: {
          items: 5
        },
        600: {
          items: 4
        },
        1000: {
          items: 4
        }
      }
    })
  </script>

  <script>
    $('.owl-carousel').owlCarousel({
      loop: true,
      margin: 10,
      nav: true,
      responsive: {
        500: {
          items: 5
        },

        700: {
          items: 5
        },
        1000: {
          items: 1
        }
      }
    })
  </script>

  <script>
    document.getElementById('loginButton').addEventListener('click', function() {
            window.location.href = '/login';
        });
        document.getElementById('registrationButton').addEventListener('click', function() {
            window.location.href = '/registration';
        });
  
        document.querySelectorAll('#book_demo').forEach(button => {
            button.addEventListener('click', function() {
                window.location.href = '/book-demo';
            });
        });

        document.querySelectorAll('#plans-page').forEach(button => {
            button.addEventListener('click', function() {
                window.location.href = '/plans-details';
            });
        });
  
        document.querySelectorAll('#access_now').forEach(button => {
            button.addEventListener('click', function() {
                window.location.href = '/circular-marketplace';
            });
        });
        document.querySelectorAll('#lcaPage').forEach(button => {
            button.addEventListener('click', function() {
                window.location.href = '/lca';
            });
        });
  </script>


  <script>
  document.addEventListener("DOMContentLoaded", function () {
      // Select the close icon and the navigation container
      const closeIcon = document.querySelector(".cross-icon");
      const navbar = document.getElementById("navbarSupportedContent");
      const body = document.body; // Select body

      // Add click event to hide the navigation when the close icon is clicked
      closeIcon.addEventListener("click", function () {
          navbar.classList.remove("show"); // Bootstrap class to hide the menu
          body.classList.remove("menu-overflow"); // Properly remove class from body
      });
  });
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const menuIcon = document.querySelector(".navbar-toggler-icon"); // Select hamburger menu icon
    const body = document.body; // Select body

    menuIcon.addEventListener("click", function () {
        body.classList.toggle("menu-overflow"); // Toggle class on body
    });
});
</script>
@endsection