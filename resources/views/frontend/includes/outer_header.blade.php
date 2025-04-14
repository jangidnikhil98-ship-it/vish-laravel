@php 

$currentUrl = request()->segment(1);



$route = request()->route()->getName();

$esgActive = ($route == 'frontend.page.esg') ? 'active' : '';
$planActive = ($route == 'frontend.page.plansDetails') ? 'active' : '';

@endphp
<section class="outerPage header {{ request()->segment(1) == 'join-supplier' ? 'join-ecosysem' : '' }} {{ request()->segment(1) == 'circular-marketplace' ? 'circularOuterr' : '' }}">
  <nav class="navbar bg-body-tertiary">
    <div class="d-flex">
      <button class="navbar-toggler ps-4" type="button" data-bs-toggle="collapse"
        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
        aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <a class="" href="{{route('frontend.index')}}">
        <div class="logo">
          @if($currentUrl === 'join-supplier')
          <img src=" {{ asset('img/outer_img/logo-gold.svg')}}" alt="logo" class="img-fluid">
          @else
          <img src=" {{ asset('img/outer_img/logo_pc-theme_gold.svg')}}" alt="logo" class="img-fluid">
          @endif
        </div>
      </a>
    </div>


    <div class="header-links">
      <div class="collapse navbar-collapse mobile-navbar" id="navbarSupportedContent">
        <!-- Mobile Menu -->

        <div class="d-block d-lg-none">
          <div class="mobile-navbar-head mb-3">
            <div class="mnh">
              <img src=" {{ asset('img/outer_img/menu-bar.svg')}}" alt="menu">
              <span>Menu</span>
            </div>
            <a href="javascript:void(0)" class="cross-icon">
              <img src=" {{ asset('img/outer_img/mobile-menu-cross.svg')}}" alt="menu">
            </a>
          </div>
          <div class="lg-sp mb-3">
            <a href="{{route('frontend.auth.loginForm')}}" class="lg-login ">Login</a>
            <a href="{{route('frontend.index')}}" class="sp-signup">Sign up</a>
          </div>
          <div class="bookdmbtn mb-3">
            <button class="bookDemo" id="bookDemo1">Book A demo </button>
          </div>

          <!-- Mobile Accordion Menu -->
          <div class="accordion" id="mobileMenu">

            <!-- Platform Section -->
            <div class="accordion-item mb-3">
              <h2 class="accordion-header" id="headingPlatform">
                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                  data-bs-target="#collapsePlatform" aria-expanded="true" aria-controls="collapsePlatform">
                  Platform
                </button>
              </h2>
              <div id="collapsePlatform" class="accordion-collapse collapse show" aria-labelledby="headingPlatform"
                data-bs-parent="#mobileMenu">
                <div class="accordion-body pt-0">
                  <!-- Nested Accordion for Platform -->
                  <div class="accordion" id="nestedPlatform">
                    <div class="accordion-item mb-2">
                      <h2 class="accordion-header" id="headingSubPlatform">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseSubPlatform" aria-expanded="false"
                          aria-controls="collapseSubPlatform">
                          Platform
                        </button>
                      </h2>
                      <div id="collapseSubPlatform" class="accordion-collapse collapse"
                        aria-labelledby="headingSubPlatform" data-bs-parent="#nestedPlatform">
                        <div class="accordion-body">
                          <a href="{{ route('frontend.page.circulermarketplacee') }}" class="acc-tagA">
                            <div class="get-started-inner">
                              <div class="icon bg-warning-subtle rounded-3 fs-1">
                                <img src=" {{ asset('img/outer_img/cr-market-i.png')}}" class="img-fluid" alt="book">
                              </div>
                              <div class="text categorization">
                                <h5>Circular marketplace</h5>
                                <p>Instantly access and view thousands of materials..</p>
                              </div>
                            </div>
                          </a>

                          <a href="{{route('frontend.page.circularMarketplace')}}">
                            <div class="get-started-inner">
                              <div class="icon bg-warning-subtle rounded-3 fs-1">
                                <img src=" {{ asset('img/outer_img/image_book.png')}}" class="img-fluid" alt="book">
                              </div>
                              <div class="text categorization">
                                <h5>How it works</h5>
                                <p>Sign-up for a souring project and learn about the marketplace.</p>
                              </div>
                            </div>
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!-- Buyers Section -->
                  <div class="accordion" id="nestedBuyers">
                    <div class="accordion-item mb-2">
                      <h2 class="accordion-header" id="headingBuyers">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseBuyers" aria-expanded="false" aria-controls="collapseBuyers">
                          For Buyers
                        </button>
                      </h2>
                      <div id="collapseBuyers" class="accordion-collapse collapse" aria-labelledby="headingBuyers"
                        data-bs-parent="#nestedBuyers">
                        <div class="accordion-body">
                          <a href="{{ route('frontend.page.circulerFreemium') }}">
                            <div class="get-started-inner">
                              <div class="icon bg-warning-subtle rounded-3">
                                <img src=" {{ asset('img/outer_img/launch.svg')}}" class="img-fluid" alt="book">
                              </div>
                              <div class="text categorization">
                                <h5>Get started today!</h5>
                                <p>Learn the procurement process for a Buyer. </p>
                              </div>
                            </div>
                          </a>

                          <a href="{{route('frontend.page.circulerFreemium') }}#requestManagementBuyer">
                            <div class="get-started-inner">
                              <div class="icon bg-warning-subtle rounded-3 ">
                                <img src=" {{ asset('img/outer_img/lock-check.svg')}}" class="img-fluid" alt="book">
                              </div>
                              <div class="text categorization">
                                <h5>Circular accelerator</h5>
                                <p>Unlock additional features to scale your circular activity. </p>
                              </div>
                            </div>
                          </a>

                          <a href="{{route('frontend.page.lca') }}">
                            <div class="get-started-inner">
                              <div class="icon bg-warning-subtle rounded-3 ">
                                <img src=" {{ asset('img/outer_img/chart-bar.svg')}}" class="img-fluid" alt="book">
                              </div>
                              <div class="text categorization">
                                <h5>Measure my impact</h5>
                                <p>Organise your DPP, with environmental data. </p>
                              </div>
                            </div>
                          </a>

                          <a href="{{route('frontend.page.esg')}}">
                            <div class="get-started-inner">
                              <div class="icon  bg-warning-subtle rounded-3 ">
                                <img src=" {{ asset('img/outer_img/ESG-report.svg')}}" class="img-fluid" alt="book">
                              </div>
                              <div class="text categorization">
                                <h5>esg reporting</h5>
                                <p>Organise Reporting for Scope 1, 2 and 3. </p>
                              </div>
                            </div>
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- Suppliers Section -->
                  <div class="accordion" id="nestedSuppliers">
                    <div class="accordion-item mb-2">
                      <h2 class="accordion-header" id="headingSuppliers">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseSuppliers" aria-expanded="false" aria-controls="collapseSuppliers">
                          For Suppliers
                        </button>
                      </h2>
                      <div id="collapseSuppliers" class="accordion-collapse collapse" aria-labelledby="headingSuppliers"
                        data-bs-parent="#nestedSuppliers">
                        <div class="accordion-body">
                          <a href="{{route('frontend.page.joinSupplier') }}">
                            <div class="get-started-inner">
                              <div class="icon bg-warning-subtle rounded-3 ">
                                <img src=" {{ asset('img/outer_img/bulding.svg')}}" class="img-fluid" alt="book">
                              </div>
                              <div class="text categorization">
                                <h5>Join as a supplier!</h5>
                                <p>Sign-up and manage sales and your procurement via PC today.</p>
                              </div>
                            </div>
                          </a>

                          <a href="{{route('frontend.page.joinSupplier') }}#requestManagement">
                            <div class="get-started-inner">
                              <div class="icon bg-warning-subtle rounded-3 ">
                                <img src=" {{ asset('img/outer_img/lock-check.svg')}}" class="img-fluid" alt="book">
                              </div>
                              <div class="text categorization">
                                <h5>Circular accelerator</h5>
                                <p>Unlock additional features to respond to Buyer circular activity.</p>
                              </div>
                            </div>
                          </a>



                          <a href="{{route('frontend.page.plansDetails') }}">
                            <div class="get-started-inner">
                              <div class="icon bg-warning-subtle rounded-3 ">
                                <img src=" {{ asset('img/outer_img/genrate-lca.svg')}}" class="img-fluid" alt="book">
                              </div>
                              <div class="text categorization">
                                <h5>generate your lca’s</h5>
                                <p>Connect your materials to Brands Traceability projects.</p>
                              </div>
                            </div>
                          </a>


                          <a href="{{route('frontend.page.plansDetails') }}">
                            <div class="get-started-inner">
                              <div class="icon bg-warning-subtle rounded-3 ">
                                <img src=" {{ asset('img/outer_img/list-chec.svg')}}" class="img-fluid" alt="book">
                              </div>
                              <div class="text categorization">
                                <h5>Conduct your waste AUDIT</h5>
                                <p>Enquire and unlock hidden revenue for your business today.</p>
                              </div>
                            </div>
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>

                </div>
              </div>
            </div>

            <!-- Why ProcureCircular -->
            <div class="accordion-item mb-3">
              <h2 class="accordion-header" id="headingWhy">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                  data-bs-target="#collapseWhy" aria-expanded="false" aria-controls="collapseWhy">
                  Why ProcureCircular
                </button>
              </h2>
              <div id="collapseWhy" class="accordion-collapse collapse" aria-labelledby="headingWhy"
                data-bs-parent="#mobileMenu">
                <div class="accordion-body pt-0">
                  <div class="p-3 bg-lights">
                    <a href="#">
                      <div class="get-started-inner">
                        <div class="icon bg-warning-subtle rounded-3 ">
                          <img src=" {{ asset('img/outer_img/story-far.svg')}}" class="img-fluid" alt="book">
                        </div>
                        <div class="text categorization">
                          <h5>The story so far</h5>
                          <p>The latest industry news, updates interesting articles and info</p>
                        </div>
                      </div>
                    </a>
                    <a href="#">
                      <div class="get-started-inner">
                        <div class="icon bg-warning-subtle rounded-3 ">
                          <img src=" {{ asset('img/outer_img/trust-mark.svg')}}" class="img-fluid" alt="book">
                        </div>
                        <div class="text categorization">
                          <h5>Mission and vision</h5>
                          <p>Impact Metrics & Proof Points</p>
                        </div>
                      </div>
                    </a>
                  </div>
                </div>
              </div>
            </div>

            <!-- Resources -->
            <div class="accordion-item mb-3">
              <h2 class="accordion-header" id="headingResources">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                  data-bs-target="#collapseResources" aria-expanded="false" aria-controls="collapseResources">
                  Resources
                </button>
              </h2>
              <div id="collapseResources" class="accordion-collapse collapse" aria-labelledby="headingResources"
                data-bs-parent="#mobileMenu">
                <div class="accordion-body pt-0">
                  <div class="p-3 bg-lights">
                    <a href="#">
                      <div class="get-started-inner">
                        <div class="icon bg-warning-subtle rounded-3 ">
                          <img src=" {{ asset('img/outer_img/image_book.svg')}}" class="img-fluid" alt="book">
                        </div>
                        <div class="text categorization">
                          <h5>Success Stories</h5>
                          <p>How brands are advancing their traceability and sustainability journey with
                            ProcureCircular. </p>
                        </div>
                      </div>
                    </a>


                    <a href="#">
                      <div class="get-started-inner">
                        <div class="icon bg-warning-subtle rounded-3 ">
                          <img src=" {{ asset('img/outer_img/complain-esg.svg')}}" class="img-fluid" alt="book">
                        </div>
                        <div class="text categorization">
                          <h5>Regulations & Compliance</h5>
                          <p>Stay informed on the latest industry trends and crucial updates on current and
                            forthcoming legislation.</p>
                        </div>
                      </div>
                    </a>

                    <a href="#">
                      <div class="get-started-inner">
                        <div class="icon bg-warning-subtle rounded-3 ">
                          <img src=" {{ asset('img/outer_img/white-paper.svg')}}" class="img-fluid" alt="book">
                        </div>
                        <div class="text categorization">
                          <h5>Whitepapers</h5>
                          <p>Access in-depth whitepapers and expert industry relevant reports</p>
                        </div>
                      </div>
                    </a>

                    <a href="#">
                      <div class="get-started-inner">
                        <div class="icon bg-warning-subtle rounded-3 ">
                          <img src=" {{ asset('img/outer_img/events.svg')}}" class="img-fluid" alt="book">
                        </div>
                        <div class="text categorization">
                          <h5>Events & Networking</h5>
                          <p>You can look us up at an event near you</p>
                        </div>
                      </div>
                    </a>
                    <a href="#">
                      <div class="get-started-inner">
                        <div class="icon bg-warning-subtle rounded-3 ">
                          <img src=" {{ asset('img/outer_img/press-media.svg')}}" class="img-fluid" alt="book">
                        </div>
                        <div class="text categorization">
                          <h5>Press & Media</h5>
                          <p>Browse our latest media highlights and press coverage. </p>
                        </div>
                      </div>
                    </a>


                    <a href="#">
                      <div class="get-started-inner">
                        <div class="icon bg-warning-subtle rounded-3 ">
                          <img src=" {{ asset('img/outer_img/image_diamond.svg')}}" class="img-fluid" alt="book">
                        </div>
                        <div class="text categorization">
                          <h5>Exclusive Resources</h5>
                          <p>Unlock premium content, expert insights, and valuable resources to fuel your
                            sustainable sourcing practices.</p>
                        </div>
                      </div>
                    </a>
                  </div>
                </div>
              </div>
            </div>

            <!-- ESG -->
            <div class="accordion-item mb-3 esg-anchor">

              <a class="" href="{{route('frontend.page.esg')}}" type="button">
                ESG
              </a>


            </div>

          </div>
        </div>

        <!-- // Mobile Menu -->

        <!-- Desktop Menu -->
        <ul class="navbar-nav d-none d-lg-flex">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              platform
            </a>
            <div class="dropdown-menu rounded-3 border-0 cat-div">
              <div class="container-fluid exclusive-resource">
                <div class="row">
                  <div class="col-md-12">
                    <div class="row g-3">

                      <div class="col-md-3">
                        <div class="source-low-impact">
                          <div class="heading-cricular-data">
                            <h2>Platform</h2>
                          </div>

                          <a href="{{ route('frontend.page.circulermarketplacee') }}">
                            <div class="get-started-inner">
                              <div class="icon bg-warning-subtle rounded-3 fs-1">
                                <img src=" {{ asset('img/outer_img/cr-market-i.png')}}" class="img-fluid" alt="book">
                              </div>
                              <div class="text categorization">
                                <h5>Circular marketplace</h5>
                                <p>Instantly access and view thousands of materials..</p>
                              </div>
                            </div>
                          </a>

                          <a href="{{route('frontend.page.circularMarketplace')}}">
                            <div class="get-started-inner">
                              <div class="icon bg-warning-subtle rounded-3 fs-1">
                                <img src=" {{ asset('img/outer_img/image_book.png')}}" class="img-fluid" alt="book">
                              </div>
                              <div class="text categorization">
                                <h5>How it works</h5>
                                <p>Sign-up for a souring project and learn about the marketplace.</p>
                              </div>
                            </div>
                          </a>
                        </div>
                      </div>

                      <div class="col-md-3">
                        <div class="source-low-impact">
                          <div class="heading-cricular-supplyers">
                            <h2>For Buyers</h2>
                          </div>
                          <a href="{{ route('frontend.page.circulerFreemium') }}">
                            <div class="get-started-inner">
                              <div class="icon bg-warning-subtle rounded-3">
                                <img src=" {{ asset('img/outer_img/launch.svg')}}" class="img-fluid" alt="book">
                              </div>
                              <div class="text categorization">
                                <h5>Get started today!</h5>
                                <p>Learn the procurement process for a Buyer. </p>
                              </div>
                            </div>
                          </a>

                          <a href="{{route('frontend.page.circulerFreemium') }}#requestManagementBuyer">
                            <div class="get-started-inner">
                              <div class="icon bg-warning-subtle rounded-3 ">
                                <img src=" {{ asset('img/outer_img/lock-check.svg')}}" class="img-fluid" alt="book">
                              </div>
                              <div class="text categorization">
                                <h5>Circular accelerator</h5>
                                <p>Unlock additional features to scale your circular activity. </p>
                              </div>
                            </div>
                          </a>

                          <a href="{{route('frontend.page.lca') }}">
                            <div class="get-started-inner">
                              <div class="icon bg-warning-subtle rounded-3 ">
                                <img src=" {{ asset('img/outer_img/chart-bar.svg')}}" class="img-fluid" alt="book">
                              </div>
                              <div class="text categorization">
                                <h5>Measure my impact</h5>
                                <p>Organise your DPP, with environmental data. </p>
                              </div>
                            </div>
                          </a>

                          <a href="{{route('frontend.page.esg')}}">
                            <div class="get-started-inner">
                              <div class="icon  bg-warning-subtle rounded-3 ">
                                <img src=" {{ asset('img/outer_img/ESG-report.svg')}}" class="img-fluid" alt="book">
                              </div>
                              <div class="text categorization">
                                <h5>esg reporting</h5>
                                <p>Organise Reporting for Scope 1, 2 and 3. </p>
                              </div>
                            </div>
                          </a>
                        </div>
                      </div>
                      <div class="col-md-3">
                        <div class="source-low-impact">
                          <div class="heading-cricular-supplyers">
                            <h2>For Suppliers</h2>
                          </div>
                          <a href="{{route('frontend.page.joinSupplier') }}">
                            <div class="get-started-inner">
                              <div class="icon bg-warning-subtle rounded-3 ">
                                <img src=" {{ asset('img/outer_img/bulding.svg')}}" class="img-fluid" alt="book">
                              </div>
                              <div class="text categorization">
                                <h5>Join as a supplier!</h5>
                                <p>Sign-up and manage sales and your procurement via PC today.</p>
                              </div>
                            </div>
                          </a>

                          <a href="{{route('frontend.page.joinSupplier') }}#requestManagement">
                            <div class="get-started-inner">
                              <div class="icon bg-warning-subtle rounded-3 ">
                                <img src=" {{ asset('img/outer_img/lock-check.svg')}}" class="img-fluid" alt="book">
                              </div>
                              <div class="text categorization">
                                <h5>Circular accelerator</h5>
                                <p>Unlock additional features to respond to Buyer circular activity.</p>
                              </div>
                            </div>
                          </a>



                          <a href="{{route('frontend.page.plansDetails') }}">
                            <div class="get-started-inner">
                              <div class="icon bg-warning-subtle rounded-3 ">
                                <img src=" {{ asset('img/outer_img/genrate-lca.svg')}}" class="img-fluid" alt="book">
                              </div>
                              <div class="text categorization">
                                <h5>generate your lca’s</h5>
                                <p>Connect your materials to Brands Traceability projects.</p>
                              </div>
                            </div>
                          </a>


                          <a href="{{route('frontend.page.plansDetails') }}">
                            <div class="get-started-inner">
                              <div class="icon bg-warning-subtle rounded-3 ">
                                <img src=" {{ asset('img/outer_img/list-chec.svg')}}" class="img-fluid" alt="book">
                              </div>
                              <div class="text categorization">
                                <h5>Conduct your waste AUDIT</h5>
                                <p>Enquire and unlock hidden revenue for your business today.</p>
                              </div>
                            </div>
                          </a>

                        </div>


                      </div>

                      <div class="col-md-3">
                        <div class="source-low-impact">
                          <div class="heading-cricular-supplyers">
                            <h2 style="visibility: hidden;">Platform</h2>
                          </div>
                          <a href="{{route('frontend.page.esg')}}">
                            <div class="get-started-inner">
                              <div class="icon bg-warning-subtle rounded-3 ">
                                <img src=" {{ asset('img/outer_img/esg-char.svg')}}" class="img-fluid" alt="book">
                              </div>
                              <div class="text  categorization">
                                <h5>esg reporting</h5>
                                <p>Organise Reporting for Scope 1, 2 and 3. Comply with Regulation &amp; Policy.</p>
                              </div>
                            </div>
                          </a>
                        </div>
                      </div>


                    </div>
                  </div>
                </div>
              </div>
            </div>
          </li>
          <li class="nav-item dropdown" style="position:relative;">
            <a class="nav-link dropdown-toggle" href="{{route('frontend.page.whyProcure')}}" id="platformDropdown" role="button">Why ProcureCircular</a>
            <div class="dropdown-menu rounded-3 border-0  circular-div">
              <div class="container-fluid exclusive-resource ">
                <div class="row g-3">
                  <div class="col-md-12">
                    <div class="source-low-impact">
                      <div class="heading-cricular-data">
                        <h2>Why ProcureCircular</h2>
                      </div>
                      <a href="#">
                        <div class="get-started-inner">
                          <div class="icon bg-warning-subtle rounded-3 ">
                            <img src=" {{ asset('img/outer_img/story-far.svg')}}" class="img-fluid" alt="book">
                          </div>
                          <div class="text categorization">
                            <h5>The story so far</h5>
                            <p>The latest industry news, updates interesting articles and info</p>
                          </div>
                        </div>
                      </a>



                      <a href="{{route('frontend.page.whyProcure') }}#missionVision">
                        <div class="get-started-inner">
                          <div class="icon bg-warning-subtle rounded-3 ">
                            <img src=" {{ asset('img/outer_img/trust-mark.svg')}}" class="img-fluid" alt="book">
                          </div>
                          <div class="text categorization">
                            <h5>Mission and vision</h5>
                            <p>Impact Metrics & Proof Points</p>
                          </div>
                        </div>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </li>
          <li class="nav-item dropdown" style="position:relative;">
            <a class="nav-link" href="#">Resources
            </a>
            <div class="col-md-12">
              <div class="dropdown-menu rounded-3 border-0 resource-div">
                <div class="container-fluid exclusive-resource">
                  <div class="row g-3">

                    <div class="col-md-6">
                      <div class="source-low-impact">
                        <div class="heading-cricular-data">
                          <h2>Resources</h2>
                        </div>
                        <a href="#">
                          <div class="get-started-inner">
                            <div class="icon bg-warning-subtle rounded-3 ">
                              <img src=" {{ asset('img/outer_img/image_book.svg')}}" class="img-fluid" alt="book">
                            </div>
                            <div class="text categorization">
                              <h5>Success Stories</h5>
                              <p>How brands are advancing their traceability and sustainability journey with
                                ProcureCircular. </p>
                            </div>
                          </div>
                        </a>


                        <a href="#">
                          <div class="get-started-inner">
                            <div class="icon bg-warning-subtle rounded-3 ">
                              <img src=" {{ asset('img/outer_img/complain-esg.svg')}}" class="img-fluid" alt="book">
                            </div>
                            <div class="text categorization">
                              <h5>Regulations & Compliance</h5>
                              <p>Stay informed on the latest industry trends and crucial updates on current and
                                forthcoming legislation.</p>
                            </div>
                          </div>
                        </a>

                        <a href="#">
                          <div class="get-started-inner">
                            <div class="icon bg-warning-subtle rounded-3 ">
                              <img src=" {{ asset('img/outer_img/white-paper.svg')}}" class="img-fluid" alt="book">
                            </div>
                            <div class="text categorization">
                              <h5>Whitepapers</h5>
                              <p>Access in-depth whitepapers and expert industry relevant reports</p>
                            </div>
                          </div>
                        </a>

                        <a href="#">
                          <div class="get-started-inner">
                            <div class="icon bg-warning-subtle rounded-3 ">
                              <img src=" {{ asset('img/outer_img/events.svg')}}" class="img-fluid" alt="book">
                            </div>
                            <div class="text categorization">
                              <h5>Events & Networking</h5>
                              <p>You can look us up at an event near you</p>
                            </div>
                          </div>
                        </a>
                      </div>

                    </div>

                    <div class="col-md-6">
                      <div class="source-low-impact">
                        <div class="heading-cricular-data">
                          <h2 style="visibility:hidden;">Resources</h2>
                        </div>
                        <a href="#">
                          <div class="get-started-inner">
                            <div class="icon bg-warning-subtle rounded-3 ">
                              <img src=" {{ asset('img/outer_img/press-media.svg')}}" class="img-fluid" alt="book">
                            </div>
                            <div class="text categorization">
                              <h5>Press & Media</h5>
                              <p>Browse our latest media highlights and press coverage. </p>
                            </div>
                          </div>
                        </a>


                        <a href="#">
                          <div class="get-started-inner">
                            <div class="icon bg-warning-subtle rounded-3 ">
                              <img src=" {{ asset('img/outer_img/image_diamond.svg')}}" class="img-fluid" alt="book">
                            </div>
                            <div class="text categorization">
                              <h5>Exclusive Resources</h5>
                              <p>Unlock premium content, expert insights, and valuable resources to fuel your
                                sustainable sourcing practices.</p>
                            </div>
                          </div>
                        </a>

                      </div>
                    </div>
                  </div>
                </div>
              </div>
          </li>
          <!--<li class="nav-item">
              <a class="nav-link" href="#">about us</a>
            </li> -->
         <li class="nav-item menu-gap {{ $esgActive }}">
          <a class="nav-link" href="{{ route('frontend.page.esg') }}">ESG</a>
        </li>
        <li class="nav-item menu-gap {{ $planActive }}">
          <a class="nav-link" href="{{ route('frontend.page.plansDetails') }}">Plans</a>
        </li>
        </ul>
        <!-- // Desktop Menu -->

      </div>
      <div class="book-demo-log">

        <div>
          <ul class="navbar-nav login-signup">
            <li class="nav-item">
              <button id="loginButton" class="{{ request()->segment(1) == 'login' ? 'active' : '' }}">Login</button>
            </li>
            <li class="nav-item">
              <button class="{{ request()->segment(1) == 'login' ? '' : 'active' }}" id="registrationButton">Sign
                up</button>
            </li>
          </ul>
        </div>

        <div>
          <ul class="navbar-nav bdr-remove">
            <li class="nav-item bk-demo">
              <button class="bookDemo" id="bookDemo2">Book A demo </button>
            </li>
          </ul>
        </div>
      </div>
    </div>





    </div>
  </nav>
</section>
<script>
  document.getElementById('loginButton').addEventListener('click', function() {
          window.location.href = '/login';
      });
      document.getElementById('registrationButton').addEventListener('click', function() {
          window.location.href = '/registration';
      });

      document.querySelectorAll('#bookDemo1, #bookDemo2').forEach(button => {
          button.addEventListener('click', function() {
              window.location.href = '/book-demo';
          });
      });

      document.querySelectorAll('#access_now').forEach(button => {
          button.addEventListener('click', function() {
              window.location.href = '/circular-marketplace';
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