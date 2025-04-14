@extends('frontend.layouts.outer')
@section('content')
  <section class="slider">

    <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
      <!-- <div class="carousel-indicators">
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
      </div> -->
      <div class="carousel-inner">
        <div class="carousel-item active">
          <!-- <img src=" {{ asset('img/outer_img/slider-1.png')}}" class="img-fluid" alt="slider"> -->
          <video autoplay loop muted playsinline class="bg-video">
              <source src="{{ asset('img/outer_img/index-video.mp4')}}" type="video/mp4">
              Your browser does not support the video tag.
          </video>
          <div class="carousel-caption d-none d-md-block">
            <h5><span>Source Low Impact material</span> to improve the sustainability footprint of end-products.</h5>
          </div>
        </div>
        <!-- <div class="carousel-item">
          <img src=" {{ asset('img/outer_img/slider-1.png')}}" class="img-fluid" alt="slider">
          <div class="carousel-caption d-none d-md-block">
            <h5><span>Source Low Impact material</span> to improve the sustainability footprint of end-products.</h5>

          </div>
        </div>
        <div class="carousel-item">
          <img src=" {{ asset('img/outer_img/slider-1.png')}}" class="img-fluid" alt="slider">
          <div class="carousel-caption d-none d-md-block">
            <h5><span>Source Low Impact material</span> to improve the sustainability footprint of end-products.</h5>

          </div>
        </div>
        <div class="carousel-item">
          <img src=" {{ asset('img/outer_img/slider-1.png')}}" class="img-fluid" alt="slider">
          <div class="carousel-caption d-none d-md-block">
            <h5><span>Source Low Impact material</span> to improve the sustainability footprint of end-products.</h5>

          </div>
        </div>
        <div class="carousel-item">
          <img src=" {{ asset('img/outer_img/slider-1.png')}}" class="img-fluid" alt="slider">
          <div class="carousel-caption d-none d-md-block">
            <h5><span>Source Low Impact material</span> to improve the sustainability footprint of end-products.</h5>

          </div>
        </div> -->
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


  <section class="book-demobox">
    <div class="container ">
      <div class="row">
        <div class="enter-prc-demo">
          <div class="dot-repeat">
            <div class="enter-prc-b">
              <a href="{{route('frontend.demo.index')}}">Book A demo</a>

            </div>
          </div>

          <div class="enter-prc">
            <p>Enter the world of ProcureCircular and explore the extensive range of materials of the future and
              environmental impact that can be achieved via the platform. Join us in becoming the change we need to
              see in the world, today! </p>

          </div>

        </div>

      </div>

    </div>
  </section>

  <section class="search-explore">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-xxl-3 col-lg-3 col-md-5 col-10 serch-ex">
          <div class="unlock-protect">
            <img src=" {{ asset('img/outer_img/map-search.svg')}}" class="img-fluid" alt="search">
            <h6>Search and Explore</h6>
            <p>Search from hundreds of suppliers and find low-impact fabrics with ease.</p>
          </div>
        </div>

        <div class="col-xxl-3 col-lg-3 col-md-5 col-10 serch-ex">
          <div class="unlock-protect">
            <img src=" {{ asset('img/outer_img/leaf.svg')}}" class="img-fluid" alt="search">
            <h6>RFQ’s to Circular Market</h6>
            <p>Send, receive and compare price quotations for materials. Fulfil MOQs.</p>
          </div>
        </div>

        <div class="col-xxl-3 col-lg-3 col-md-5 col-10 digital-passport">
          <div class="unlock-protect">
            <img src=" {{ asset('img/outer_img/lock.svg')}}" class="img-fluid" alt="search">
            <h6>Unlock Environmental Impact data</h6>
            <p>Unlock environmental data for unlimited materials via our Circular Accelerator.</p>
          </div>
        </div>

        <div class="col-xxl-3 col-lg-3 col-md-5 col-10">
          <div class="unlock-protect">
            <img src=" {{ asset('img/outer_img/map-search.svg')}}" class="img-fluid" alt="search">
            <h6>Create Digital Product Passports </h6>
            <p>Start to gather the information and data you need and create DPPs with PC. </p>
          </div>
        </div>
      </div>

    </div>
  </section>


  <section class="waste-deliverd pb-0">
    <div class="container">
      <div class="row align-items-start">
        <div class="col-xxl-4 col-lg-4 col-md-6">

          <div class="owl-carousel owl-theme">

           <div class="what-cando">
              <div class="item">
                <div class="what-canprocure-mobile">
                <div class="waste-kilo-tab">
                  <img src=" {{ asset('img/outer_img/delivery-vehicle.svg')}}"  alt="delivery-vechile">
                </div>
                <div class="deliver-vehicle">

                  <p>What can you do on ProcureCircular </p>
                </div>
                </div>
                <div class="new-slider-left">
                  <div class="waste-kilo">
                    <img src=" {{ asset('img/outer_img/delivery-vehicle.svg')}}"  alt="delivery-vechile">
                  </div>
                  <div class="wht-deliverd">
                    <span>Kilo of waste diverted
                      from landfill</span>
                    <h2>25,525</h2>
                  </div>
                </div>
              </div>
            </div>

            <div class="what-cando">
              <div class="item">
                <div class="what-canprocure-mobile">
                <div class="waste-kilo-tab">
                  <img src=" {{ asset('img/outer_img/delivery-vehicle-1.svg')}}"  alt="delivery-vechile">
                </div>
                <div class="deliver-vehicle">

                  <p>What can you do on ProcureCircular  </p>
                </div>
                </div>
                <div class="new-slider-left">
                  <div class="waste-kilo">
                    <img src=" {{ asset('img/outer_img/delivery-vehicle-1.svg')}}"  alt="delivery-vechile">
                  </div>
                  <div class="wht-deliverd">
                    <span>Megajoules of CARBON 
                      saved per kilo of fibre</span>
                    <h2>1,403,875</h2>
                  </div>
                </div>
              </div>
            </div>

           <div class="what-cando">
              <div class="item">
                <div class="what-canprocure-mobile">
                <div class="waste-kilo-tab">
                  <img src=" {{ asset('img/outer_img/delivery-vehicle-2.svg')}}" alt="delivery-vechile">
                </div>
                <div class="deliver-vehicle">

                  <p>What can you do on ProcureCircular </p>
                </div>
                </div>
                <div class="new-slider-left">
                  <div class="waste-kilo">
                    <img src=" {{ asset('img/outer_img/delivery-vehicle-2.svg')}}" alt="delivery-vechile">
                  </div>
                  <div class="wht-deliverd">
                    <span>Megajoules of CARBON 
                      saved per kilo of fibre</span>
                    <h2>178,675,000</h2>
                  </div>
                </div>
              </div>
            </div>

           <div class="what-cando">
              <div class="item">
                <div class="what-canprocure-mobile">
                <div class="waste-kilo-tab">
                  <img src=" {{ asset('img/outer_img/delivery-vehicle-3.svg')}}"  alt="delivery-vechile">
                </div>
                <div class="deliver-vehicle">

                  <p>What can you do on ProcureCircular </p>
                </div>
                </div>
                <div class="new-slider-left">
                  <div class="waste-kilo">
                    <img src=" {{ asset('img/outer_img/delivery-vehicle-3.svg')}}"  alt="delivery-vechile">
                  </div>
                  <div class="wht-deliverd">
                    <span>Manufacturers committed</span>
                    <h2>11</h2>
                  </div>
                </div>
              </div>
            </div>

             <div class="what-cando">
              <div class="item">
                <div class="what-canprocure-mobile">
                <div class="waste-kilo-tab">
                  <img src=" {{ asset('img/outer_img/delivery-vehicle-4.svg')}}" alt="delivery-vechile">
                </div>
                <div class="deliver-vehicle">

                  <p>What can you do on ProcureCircular </p>
                </div>
                </div>
                <div class="new-slider-left">
                  <div class="waste-kilo">
                    <img src=" {{ asset('img/outer_img/delivery-vehicle-4.svg')}}" alt="delivery-vechile">
                  </div>
                  <div class="wht-deliverd">
                    <span>Revenue generated</span>
                    <h2>$182,000+</h2>
                  </div>
                </div>
              </div>
            </div>


            <!-- <div class="what-cando">
              <div class="item">
                <div class="what-canprocure-mobile">
                <div class="waste-kilo-tab">
                  <img src=" {{ asset('img/outer_img/delivery-vehicle.svg')}}" class="img-fluid" alt="delivery-vechile">
                </div>
                <div class="deliver-vehicle">

                  <p>What can you do on ProcureCircular </p>
                </div>
                </div>
                <div class="new-slider-left">
                  <div class="waste-kilo">
                    <img src=" {{ asset('img/outer_img/delivery-vehicle.svg')}}" class="img-fluid" alt="delivery-vechile">
                  </div>
                  <div class="wht-deliverd">
                    <span>Kilo of waste diverted
                      from landfill</span>
                    <h2>25,525</h2>
                  </div>
                </div>
              </div>
            </div> -->

          </div>
        </div>

        <div class="col-xxl-8 col-lg-8 col-md-6 bdr-lft">
          <div class="parcel-descrption flex-column">
            <p class="mb-4">
              Play your part in reducing the environmental impact in your end-products, and report on your
              progress.
            </p>
            <p>
              ProcureCircular is a data-driven B2B SaaS procurement platform connecting buyers with accredited
              suppliers
              of sustainable and circular materials for their supply- chains. Material which improve the
              traceability and
              ‘sustainable’ / ‘circular’ footprint of end-consumer products.
            </p>
            <div class="read-more">
              <a href=""> <img src=" {{ asset('img/outer_img/arrow.svg')}}" class="img-fluid" alt="arrow"> READ MORE</a>
            </div>
          </div>
        </div>


      </div>
    </div>

    </div>

  </section>

  <section class="location-access">
    <div class="container-fluid p-0">
      <div class="row g-0">
        <div class="col-xl-6 col-lg-6 col-md-12" style="position:relative;">
          <div class="map-frame">
            <img src=" {{ asset('img/outer_img/map-frame.png')}}" class="img-fluid" alt="map">
          </div>
          <div class="loactionwith-map">
            <img src=" {{ asset('img/outer_img/search-tab.png')}}" class="img-fluid search-tab" alt="map">
          </div>
        </div>
        <div class="col-xl-6 col-lg-6 col-md-12 d-block d-lg-none">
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
                      Our intuitive search feature helps you quickly locate <br> the right materials, suppliers, or
                      orders
                      with ease.</h2>
                  </div>
                  <div class="advaced-suggestions">
                    <div class="advanced-search-feature">
                      <div class="search-img">
                        <img src=" {{ asset('img/outer_img/search.svg')}}" class="img-fluid" alt="search">
                      </div>
                      <div class="search-content">
                        <h6>Advanced Searching</h6>
                        <p>Hundreds of suppliers, across multiple territories across the globe.</p>
                      </div>
                    </div>

                    <div class="advanced-search-feature">
                      <div class="search-img">
                        <img src=" {{ asset('img/outer_img/cpu.svg')}}" class="img-fluid" alt="search">
                      </div>
                      <div class="search-content">
                        <h6>Real-Time Suggestions</h6>
                        <p>Our AI-powered search suggests relevant results as you type, helping you discover options
                          faster and more efficiently.</p>
                      </div>
                    </div>

                    <div class="advanced-search-feature">
                      <div class="search-img">
                        <img src=" {{ asset('img/outer_img/airplay.svg')}}" class="img-fluid" alt="search">
                      </div>
                      <div class="search-content">
                        <h6>Seamless Navigation</h6>
                        <p>Easily browse through search results with smart categorization and quick-access links. Spend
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
                      Our intuitive search feature helps you quickly locate <br> the right materials, suppliers, or
                      orders
                      with ease.</h2>
                  </div>
                  <div class="advaced-suggestions">
                    <div class="advanced-search-feature">
                      <div class="search-img">
                        <img src=" {{ asset('img/outer_img/search.svg')}}" class="img-fluid" alt="search">
                      </div>
                      <div class="search-content">
                        <h6>Advanced Searching</h6>
                        <p>Hundreds of suppliers, across multiple territories across the globe.</p>
                      </div>
                    </div>

                    <div class="advanced-search-feature">
                      <div class="search-img">
                        <img src=" {{ asset('img/outer_img/cpu.svg')}}" class="img-fluid" alt="search">
                      </div>
                      <div class="search-content">
                        <h6>Real-Time Suggestions</h6>
                        <p>Our AI-powered search suggests relevant results as you type, helping you discover options
                          faster and more efficiently.</p>
                      </div>
                    </div>

                    <div class="advanced-search-feature">
                      <div class="search-img">
                        <img src=" {{ asset('img/outer_img/airplay.svg')}}" class="img-fluid" alt="search">
                      </div>
                      <div class="search-content">
                        <h6>Seamless Navigation</h6>
                        <p>Easily browse through search results with smart categorization and quick-access links. Spend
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
                      Our intuitive search feature helps you quickly locate <br> the right materials, suppliers, or
                      orders
                      with ease.</h2>
                  </div>
                  <div class="advaced-suggestions">
                    <div class="advanced-search-feature">
                      <div class="search-img">
                        <img src=" {{ asset('img/outer_img/search.svg')}}" class="img-fluid" alt="search">
                      </div>
                      <div class="search-content">
                        <h6>Advanced Searching</h6>
                        <p>Hundreds of suppliers, across multiple territories across the globe.</p>
                      </div>
                    </div>

                    <div class="advanced-search-feature">
                      <div class="search-img">
                        <img src=" {{ asset('img/outer_img/cpu.svg')}}" class="img-fluid" alt="search">
                      </div>
                      <div class="search-content">
                        <h6>Real-Time Suggestions</h6>
                        <p>Our AI-powered search suggests relevant results as you type, helping you discover options
                          faster and more efficiently.</p>
                      </div>
                    </div>

                    <div class="advanced-search-feature">
                      <div class="search-img">
                        <img src=" {{ asset('img/outer_img/airplay.svg')}}" class="img-fluid" alt="search">
                      </div>
                      <div class="search-content">
                        <h6>Seamless Navigation</h6>
                        <p>Easily browse through search results with smart categorization and quick-access links. Spend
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
        <div class="col-xl-6 col-lg-6 col-md-12 d-none d-lg-block">
          <div class="loactionwith-realtime ">
            <h2><span>Find What You Need Instantly </span> with Smart Search <br>
              Our intuitive search feature helps you quickly locate <br> the right materials, suppliers, or orders with
              ease.
            </h2>
            <div class="advanced-search-feature">
              <div class="search-img">
                <img src=" {{ asset('img/outer_img/search.svg')}}" class="img-fluid" alt="search">
              </div>
              <div class="search-content">
                <h6>Advanced Searching</h6>
                <p>Hundreds of suppliers, across multiple territories across the globe.</p>
              </div>
            </div>

            <div class="advanced-search-feature">
              <div class="search-img">
                <img src=" {{ asset('img/outer_img/cpu.svg')}}" class="img-fluid" alt="search">
              </div>
              <div class="search-content">
                <h6>Real-Time Suggestions</h6>
                <p>Our AI-powered search suggests relevant results as you type, helping you <br> discover options faster
                  and
                  more efficiently.</p>
              </div>
            </div>

            <div class="advanced-search-feature">
              <div class="search-img">
                <img src=" {{ asset('img/outer_img/airplay.svg')}}" class="img-fluid" alt="search">
              </div>
              <div class="search-content">
                <h6>Seamless Navigation</h6>
                <p>Easily browse through search results with smart categorization and quick-access <br> links. Spend
                  less
                  time searching and more time sourcing.</p>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>







    </div>

  </section>



  <section class="ourfeatures-platfrom">
    <div class="pr-heading">
      <img src=" {{ asset('img/outer_img/pr-image.svg')}}" class="img-fluid" alt="image">
      <h2> <span class="blk-color"> FEATURES OF OUR  <span> &nbsp; procurement  </span> &nbsp; PLATFORM </span></h2>
    </div>
    <div class="container">
      <div class="row">
        <div class="col-xxl-4 xol-xl-4 col-lg-4 col-md-6 col-12">
          <div class="brokrage-platfrom">
            <div class="brokrage-platfrom-img">
              <img src=" {{ asset('img/outer_img/product-images.png')}}" class="img-fluid" alt="product">
              <!-- <img src=" {{ asset('img/outer_img/product-images-tab.png')}}" class="img-fluid d-block d-lg-none" alt="product"> -->
            </div>
            <div class="request-content-platfrom">
              <h6>Our Circular Brokerage Platform </h6>
              <p>Start to simply use ProcureCircular’s brokerage platform and quickly learn how the software can work
                for your business. Join in recirculating materials across your supply chain and our supplier network.
              </p>
              <a href="{{route('frontend.page.circulermarketplacee')}}">Access here</a>
            </div>
          </div>
        </div>

        <div class="col-xxl-4 xol-xl-4 col-lg-4 col-md-6 col-12">
          <div class="brokrage-platfrom">
            <div class="brokrage-platfrom-img">
              <img src=" {{ asset('img/outer_img/login-image.png')}}" class="img-fluid" alt="product">
            </div>
            <div class="request-content-platfrom sing-sas-supp">
              <h6>Sign-up as a Supplier </h6>
              <p>Sign-up today as a Supplier and take ownership of your international marketplace on ProcureCircular.
                Sell to an international audience of Brands, each one dedicated to improving sustainability credentials
                of their product.</p>
              <a href="{{route('frontend.page.joinSupplier') }}">Access here</a>
            </div>
          </div>
        </div>

        <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-12">
          <div class="brokrage-platfrom">
            <div class="brokrage-platfrom-img">
              <img src=" {{ asset('img/outer_img/order-mangement.png')}}" class="img-fluid" alt="product">
            </div>
            <div class="request-content-platfrom">
              <h6>Manage your Account as a Buyer or a Supplier, or both</h6>
              <p>Manage your Account, as a Buyer, Supplier or as both via your PC Dashboard. Unlock additional features
                to improve the sustainability position of your supply chain. Report on Revenue, and procurement spend in
                parallel to environmental impact. </p>
              <a href="{{route('frontend.auth.registration') }}">Access here</a>
            </div>
          </div>
        </div>

        <div class="col-xxl-4 xol-xl-4 col-lg-4 col-md-6 col-12">
          <div class="brokrage-platfrom">
            <div class="brokrage-platfrom-img">

              <img src=" {{ asset('img/outer_img/request.png')}}" class="img-fluid" alt="product">
            </div>
            <div class="request-content-platfrom">
              <h6>Order Management system </h6>
              <p>Manage all your Orders as a Buyer or Supplier. Ensure proper tracking and approval of every purchase
                order while capturing all the information your AP team needs. Add or download corresponding invoices, as
                required. </p>
              <a href="{{route('frontend.page.joinSupplier') }}">Access here</a>
            </div>
          </div>
        </div>



        <div class="col-xxl-4 xol-xl-4 col-lg-4 col-md-6 col-12">
          <div class="brokrage-platfrom">
            <div class="brokrage-platfrom-img">
              <img src=" {{ asset('img/outer_img/dashboard.png')}}" class="img-fluid" alt="product">
            </div>
            <div class="request-content-platfrom">
              <h6>Request management feature </h6>
              <p>Generate RFQs as a Buyer, and Respond in real time as a Supplier. Fulfil MOQs of circular material and
                negotiate a market price. Standardize and streamline the purchasing process from request to payment.
              </p>
              <a href="{{route('frontend.page.plansDetails') }}">Access here</a>
            </div>
          </div>
        </div>

        <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-12">
          <div class="brokrage-platfrom ttgyy">
            <div class="brokrage-platfrom-img">
              <img src=" {{ asset('img/outer_img/lca-features.png')}}" class="img-fluid" alt="product">
            </div>
            <div class="request-content-platfrom">
              <h6>Environmental LCA feature </h6>
              <p>Generate LCA data and reports for your Materials via ProcureCircular. Procure material with this
                environmental data, as a Buyer. Start to Measure, Track and Report the environmental impact achieved.
              </p>
              <a href="{{route('frontend.page.plansDetails') }}">Access here</a>
            </div>
          </div>
        </div>


      </div>

    </div>

  </section>

  <section class="join-procure">
    <div class="pr-heading">
      <img src=" {{ asset('img/outer_img/pr-image.svg')}}" class="img-fluid" alt="image">
      <h2 style="display: inline-flex;">   <span class="start-join">  Join </span> &nbsp; <span> procure <span class="crtu">circular </span>  </span></h2>
      


      <div class="container">
      <p class="start-achivement-fordesktop">Start to achieve Results via ProcureCircular for your company’s sustainability journey. We work with any
        organisation
        involved in the value chain of creating end-product. Enquire into how ProcureCircular can support your journey
        today!</p>
         <p class="start-achivement-formob">Pick the right membership Lorem ipsum dolor sit amet, consectetuer adipiscing el sed diam nonummy nibh euismod tinci  Lorem ipsum dolor.</p>
         </div>
    </div>
    <div class="container">
      <div class="row">
        <div class="col-md-6 try-manupacu">
          <div class="brand">
            <div class="enquire-management">
              <h6>Brand</h6>
              <p class="start-your-journey-desktop"> Start your journey with PC today, to source material for your end-product and calculate the
                environmental impact of doing so. Select a subscription or start by booking a sourcing project with
                ProcureCircular. </p>
                <p class="start-your-journey-tab">Amet, consectetuer adipiscing el sed diam nonummy nibh euismod tinci Lorem ipsum dolor. sit amet, consectetuer adipiscing el sed diam nonummy nibh euismod tinci Lorem ipsum dolor. sit amet. </p>

              <a href="{{route('frontend.page.contactUs')}}">Enquire</a>
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <div class="brand">
            <div class="enquire-management">
              <h6>Manufacturer</h6>
              <p class="start-your-journey-desktop">Join the PC ecosystem of manufacturers and Brands all involved in the traceability of inputs across the
                supply chain. Connect your organisation to the companies involved in making a difference. </p>
                 <p class="start-your-journey-tab">Book a sourcing project with ProcureCircular.
                  prices vary depending on the size of your organisation. </p>
              <a href="{{route('frontend.auth.registration')}}">register</a>
            </div>
          </div>

        </div>
      </div>

    </div>
  </section>


  <section class="resources for-tab-carousl">
    <div class="pr-heading">
      <h2 class="testing-tab"> Procure<span class="d-inline-flex"><span class="start-dcty">circular </span> &nbsp; <span class="forthdisy"> Resources </span> </span> </h2>
       <h2 class="testing-mob"> Procure<span class="start-dcty">circular </span> &nbsp; <span class="forthdisy"> Resources </span> </span> </h2>

      <h5>See All</h5>
    </div>

   <div class="container for-tabing-column">
      <div class="row">

        <div class="col-md-6">
          <div class="access-marketplace">
            <img src=" {{ asset('img/outer_img/procument.png')}}" class="img-fluid" alt="market">
            <h6>Circular Procurement</h6>
            <p>September 15, 2023</p>
            <a href="">View more</a>
          </div>
        </div>

        <div class="col-md-6">
          <div class="access-marketplace">
            <img src=" {{ asset('img/outer_img/fair-bank.png')}}" class="img-fluid" alt="market">
            <h6>CREATING A CIRCULAR PRODUCT WITH FAIRBANK TEXTILES</h6>
            <p>September 15, 2023</p>
            <a href="">View more</a>
          </div>
        </div>


        <div class="col-md-6">
          <div class="access-marketplace">
            <img src=" {{ asset('img/outer_img/gap-anay.png')}}" class="img-fluid" alt="market">
            <h6>THE CIRCULARITY GAP REPORT - AN ANALYSIS OF THE CIRCULAR </h6>
            <p>September 15, 2023</p>
            <a href="">View more</a>
          </div>
        </div>
        <div class="col-md-6">
          <div class="access-marketplace">
            <img src=" {{ asset('img/outer_img/access-market.png')}}" class="img-fluid" alt="market">
            <h6>CREATING A CIRCULAR PRODUCT WITH FAIRBANK TEXTILES</h6>
            <p>September 15, 2023</p>
            <a href="">View more</a>
          </div>
        </div>
        

        




      </div>
    </div>
  </section>


  <section class="resources for-desktop-carousl">
    <div class="pr-heading">
      <h2>  Procure<span class="start-dcty d-inline-flex">circular </span> <span class="creating-resou d-inline-flex">Resources </span> </h2>
      <h5>See All</h5>
    </div>
    <div class="container">
      <div class="row">
        <div class="owl-carousel owl-theme owl-carousel3">
          <div class="item">
            <div class="access-marketplace">
              <img src=" {{ asset('img/outer_img/access-market.png')}}" class="img-fluid" alt="market">
              <h6>Access your Marketplace</h6>
              <p>September 15, 2023</p>
              <a href="">View more</a>
            </div>
          </div>
          <div class="item">
            <div class="access-marketplace">
              <img src=" {{ asset('img/outer_img/procument.png')}}" class="img-fluid" alt="market">
              <h6>Circular Procurement</h6>
              <p>September 15, 2023</p>
              <a href="">View more</a>
            </div>
          </div>
          <div class="item">
            <div class="access-marketplace">
              <img src=" {{ asset('img/outer_img/fair-bank.png')}}" class="img-fluid" alt="market">
              <h6>CREATING A CIRCULAR PRODUCT WITH FAIRBANK TEXTILES</h6>
              <p>September 15, 2023</p>
              <a href="">View more</a>
            </div>
          </div>
          <div class="item">
            <div class="access-marketplace">
              <img src=" {{ asset('img/outer_img/gap-anay.png')}}" class="img-fluid" alt="market">
              <h6>THE CIRCULARITY GAP REPORT - AN ANALYSIS OF THE CIRCULAR </h6>
              <p>September 15, 2023</p>
              <a href="">View more</a>
            </div>
          </div>

          <div class="item">
            <div class="access-marketplace">
              <img src=" {{ asset('img/outer_img/access-market.png')}}" class="img-fluid" alt="market">
              <h6>Access your Marketplace</h6>
              <p>September 15, 2023</p>
              <a href="">View more</a>
            </div>
          </div>
          <div class="item">
            <div class="access-marketplace">
              <img src=" {{ asset('img/outer_img/procument.png')}}" class="img-fluid" alt="market">
              <h6>Circular Procurement</h6>
              <p>September 15, 2023</p>
              <a href="">View more</a>
            </div>
          </div>
          <div class="item">
            <div class="access-marketplace">
              <img src=" {{ asset('img/outer_img/fair-bank.png')}}" class="img-fluid" alt="market">
              <h6>CREATING A CIRCULAR PRODUCT WITH FAIRBANK TEXTILES</h6>
              <p>September 15, 2023</p>
              <a href="">View more</a>
            </div>
          </div>
          <div class="item">
            <div class="access-marketplace">
              <img src=" {{ asset('img/outer_img/gap-anay.png')}}" class="img-fluid" alt="market">
              <h6>THE CIRCULARITY GAP REPORT - AN ANALYSIS OF THE CIRCULAR </h6>
              <p>September 15, 2023</p>
              <a href="">View more</a>
            </div>
          </div>





        </div>
      </div>
    </div>
  </section>


  <section class="joinnow-circular-service">
    <div class="container">
      <div class="join-btnupdate">
        <h2>Join &nbsp; <span> <span>procure</span><span class="creating-cric">circular. </span> </span></h2>
        <div class="enter-prc-b">
          <a href="{{route('frontend.auth.registration')}}">Join now!</a>

        </div>
      </div>

    </div>
  </section>

  <section class="social-goverance">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-xxl-7 col-lg-7 col-md-9">
          <div class="more-esgreport">
            <div class="governance-social">
              <img src=" {{ asset('img/outer_img/pr-image.svg')}}" class="img-fluid mb-4" alt="image ">
            </div>
            <h2>Environmental, Social and Governance</h2>
            <p>Let ProcureCircular improve the ESG rating for your supply chain. Source Low Impact material with the team.
            </p>
            <button class="esg-about-desktop"><img src=" {{ asset('img/outer_img/arrow.svg')}}" class="img-fluid" alt="arrow"> <span> LEARN MORE ABOUT ESG REPORTING </span>
              </button>
               <button class="esg-about-tab"><img src=" {{ asset('img/outer_img/arrow.svg')}}" class="img-fluid" alt="arrow"> <span> LEARN MORE ABOUT ESG </span>
              </button>
          </div>
        </div>
      </div>

    </div>
  </section>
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
    $('.owl-carousel3').owlCarousel({
      loop: true,
      margin: 10,
      nav: true,
      responsive: {
        0: {
          items: 1
        },
        600: {
          items: 3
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
        0: {
          items: 1
        },
        600: {
          items: 1
        },
        1000: {
          items: 1
        }
      }
    })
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