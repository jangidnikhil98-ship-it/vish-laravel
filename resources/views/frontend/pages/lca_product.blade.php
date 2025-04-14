@extends('frontend.layouts.outer')
@section('content')


 




  <section class="lca-slider">
    <div class="container">
      <div class="row">
        <div class="col-xl-5 col-lg-5 col-md-5 col-sm-12  mt-4 gdp-life">
          <div class="generate-life-product">
            <h6>Circular enterprise</h6>
            <h2>LCA for End-Products</h2>
            <p>Generate Life Cycle Assessments and Environmental <br> Product Declarations  in days, not months. <br>
              ProcureCircular can create the LCA for end-products <br> across industry. From a single product to range
              of <br>
              products. From end garments to the individual fabric <br> LCAs. Drive sustainability and unlock access to
              new <br>
              customers.</p>

            <div class="enter-prc-b">
              <button id="bookDemo">Book A demo</button>
            </div>
          </div>
        </div>

        <div class="col-xl-7 col-lg-7 col-md-7 col-sm-12">
          <div class="fresh-waterenergy">
            <div class="climate-change">
              <div class="travler-ac">
                <span>
                  Climate change
                </span>
                <h2>8.7 <span>KG CO2 </span></h2>
                <p>89.6 km traveled for one passenger by car</p>
              </div>
              <div class="travler-ac eutrophication">
                <span>
                  Freshwater eutrophication
                </span>
                <h2>0.2 <span>G P eq. </span></h2>
                <p>the impact of the industrial production of 3.3 kg of apples</p>
              </div>
              <div class="travler-ac">
                <span>
                  Fossil Energy use
                </span>
                <h2>122.5 <span>MS </span></h2>
                <p>the impact of the industrial production of 3.3 kg of apples</p>
              </div>
              <div class="product-weather">
                <img src="{{ asset('img/outer_img/cloth.png')}}" class="img-fluid cloth-desktop" alt="cloth">
                <img src="{{ asset('img/outer_img/cloth-mob.png')}}" class="img-fluid cloth-mob" alt="cloth">
              </div>
            </div>
          </div>
          <div class="protocol-logo">
            <img src="{{ asset('img/outer_img/protocol-green.svg')}}" class="img-fluid" alt="pro">
            <img src="{{ asset('img/outer_img/iso.svg')}}" class="img-fluid" alt="pro">
            <img src="{{ asset('img/outer_img/european-commi.svg')}}" class="img-fluid" alt="pro">
          </div>
        </div>


      </div>
    </div>
  </section>


  <section class="baseline-enivorment">
    <div class="container">
      <div class="row">
        <div class="needs-enivemrnt">
          <h6>Needs</h6>
          <h2>BASELINE ENVIRONMENTAL <span> DISCLOSURE.</span></h2>
        </div>
        <div class="col-xl-3 col-lg-3 col-md-6 disc">
          <div class="data-collection">
            <img src="{{ asset('img/outer_img/define.svg')}}" class="img-fluid" alt="search">
            <h6>Define scope </h6>
            <p>Work with the PC team to understand goals and approach for environmental data across supply chain. </p>
          </div>
        </div>
        <div class="col-xl-3 col-lg-3 col-md-6 disc">
          <div class="data-collection">
            <img src="{{ asset('img/outer_img/data-collection.svg')}}" class="img-fluid" alt="search">
            <h6>collect data</h6>
            <p>Using PC’s easy-to-complete spreadsheets, start to collect data across the LCA of an end-product.</p>
          </div>
        </div>
        <div class="col-xl-3 col-lg-3 col-md-6 disc">
          <div class="data-collection">
            <img src="{{ asset('img/outer_img/messures.svg')}}" class="img-fluid" alt="search">

            <h6>MEASURE AND ASSESS</h6>
            <p>ProcureCircular generates results to be reviewed internally, with recommendations and action points.</p>
          </div>
        </div>
        <div class="col-xl-3 col-lg-3 col-md-6 ">
          <div class="data-collection">
            <img src="{{ asset('img/outer_img/report-commun.svg')}}" class="img-fluid" alt="search">
            <h6>REPORT AND COMMUNICATE</h6>
            <p>Report environmental impact and generate DPP to communicate to end-consumer.</p>
          </div>
        </div>
      </div>
    </div>
  </section>



  <section class="making-resoures">
    <div class="container">
      <div class="quitoe-making quote-making-tab"> <img src="{{ asset('img/outer_img/quote.svg')}}" class="quote"> </div>
      <div class="row">
        <div class="col-xl-3 col-lg-3 col-md-4">
          <div class="quitoe">
            <div class="quitoe-making quote-making-desktop"> <img src="{{ asset('img/outer_img/quote.svg')}}" class="quote"> </div>
            <div class="userperfect-review">
              <p>Making jeans requires large amounts of resources, such as pesticides, water, and energy, and the way
                they’re designed and constructed makes jeans difficult to remake and recycle after use.“</p>
            </div>
          </div>
        </div>
        <div class="col-xl-5 col-lg-5 col-md-3">
          <div class="user-pefectimage">
            <img src="{{ asset('img/outer_img/user-images.png')}}" class="img-fluid" alt="image">
          </div>
        </div>
        <div class="col-xl-4 col-lg-4 col-md-5">
          <div class="userperfect-review">
            <h6>"ProcureCircular has completely transformed how we source sustainable materials. Their platform has
              given us access to high-quality, verified suppliers, reducing our procurement costs while improving our
              ESG impact."</h6>
            <h2>Emma Reynolds <span> Head of Procurement, GreenWear Inc.</span></h2>
            <div class="success-stories success-stories-for-desktop">
              <button>Check our success storiess <i class="fa-solid fa-arrow-right"></i> </button>
            </div>
          </div>
        </div>
      </div>

      <div class="success-stories success-stories-for-tab">
        <button>Check our success storiess <i class="fa-solid fa-arrow-right"></i> </button>
      </div>



    </div>
    <div class="hear-sustainability">
      <h2>Hear from those who <br class="d-block d-sm-none"> have embraced <br class="d-block d-sm-none"> sustainability
        with us.</h2>

      <div class="owl-carousel owl-theme owl-carousel5">
        <div class="item">
          <div class="sustainability-client">
            <div class="su-solution">
              <div class="ceo-imagesproduct users">
                <img src="{{ asset('img/outer_img/ceo-profile.svg')}}" class="img-fluid" alt="profile">
              </div>
              <div class="ceo-imagesproduct">
                <h5>Elara Green</h5>
                <span>CEO, EcoGoods</span>
              </div>
            </div>
            <div class="bdr-goal">
              <div class="commetment">
                <p>Procure Circular has transformed our supply chain with sustainable solutions.</p>
              </div>
            </div>
          </div>
        </div>

        <div class="item">
          <div class="sustainability-client">
            <div class="su-solution">
              <div class="ceo-imagesproduct users">
                <img src="{{ asset('img/outer_img/fin-okawad.svg')}}" class="img-fluid" alt="profile">
              </div>
              <div class="ceo-imagesproduct">
                <h5>Finn Oakwood</h5>
                <span>Sustainability Director, GreenTech</span>
              </div>
            </div>
            <div class="bdr-goal">
              <div class="commetment">
                <p>Working with Procure Circular has been a game-changer for our environmental goals.</p>
              </div>
            </div>
          </div>
        </div>




        <div class="item">
          <div class="sustainability-client">
            <div class="su-solution">
              <div class="ceo-imagesproduct users">
                <img src="{{ asset('img/outer_img/ceo-profile-2.svg')}}" class="img-fluid" alt="profile">
              </div>
              <div class="ceo-imagesproduct">
                <h5>Isolde Leaf</h5>
                <span>Founder, RecycleMe</span>
              </div>
            </div>
            <div class="bdr-goal">
              <div class="commetment">
                <p>Their commitment to the circular economy is unmatched.</p>
              </div>
            </div>
          </div>
        </div>

        <div class="item">
          <div class="sustainability-client">
            <div class="su-solution">
              <div class="ceo-imagesproduct users">
                <img src="{{ asset('img/outer_img/ceo-profile-3.svg')}}" class="img-fluid" alt="profile">
              </div>
              <div class="ceo-imagesproduct">
                <h5>Kai Willow</h5>
                <span>Operations Manager, EarthFirst</span>
              </div>
            </div>
            <div class="bdr-goal">
              <div class="commetment">
                <p>Procure Circular's solutions have significantly reduced our waste footprint.</p>
              </div>
            </div>
          </div>
        </div>


      </div>
    </div>

    </div>

    </div>

  </section>


  <section class="access-productating">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-xl-12 col-lg-12 col-md-12">
          <div class="envoriment-footprint">
            <div class="improve-material">
              <h6>accelerating access to <br> materials that improve the <br> environmental footprint <br> of an
                end-product.</h6>

              <p class="improve-material-desktop">Material which improve <br> the traceability and <br> ‘sustainable’
                <br> / ‘circular’ footprint of <br>
                the end-consumer <br>
                products.</p>

              <p class="improve-material-tab">Material which improve the traceability and ‘sustainable’ / ‘circular’
                footprint of the end-consumer products.</p>
            </div>

            <div class="improve-material-img">
              <img src="{{ asset('img/outer_img/access-rating.png')}}" class="img-fluid access-rating-desktop" alt="rating">
              <img src="{{ asset('img/outer_img/access-rating-mob.png')}}" class="img-fluid access-rating-tab" alt="rating">
              <img src="{{ asset('img/outer_img/access-rating-mob.png')}}" class="img-fluid access-rating-mob" alt="rating">
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>




  <section class="start-journey unlock-accer">
    <div class="container">
      <div class="sustainability-control">
        <img src="{{ asset('img/outer_img/circular-acceleter.png')}}" class="img-fluid circular-acceleter-desktop" alt="sut-control">
        <img src="{{ asset('img/outer_img/circular-acceleter-tab.png')}}" class="img-fluid circular-acceleter-tab" alt="sut-control">
        <img src="{{ asset('img/outer_img/circular-acceleter-mob.png')}}" class="img-fluid circular-acceleter-mob" alt="sut-control">
        <div class="metrices-today">
          <h6>Circular ACCELERATOR</h6>
          <div class="enter-prc-b">
            <button id="plans-detail">Unlock Environmental data</button>

          </div>
        </div>
      </div>
    </div>
  </section>



  <section class="how-lcaworks">
    <div class="container">
      <div class="product-delivery-process">
        <h2>How our LCA Works</h2>
      </div>
      <div class="row">
        <div class="col-xl-5 col-lg-5 col-md-12 mb-4 mb-md-0">
          <div class="product-cricle">
            <img src="{{ asset('img/outer_img/lca-image.png')}}" class="img-fluid" alt="lca">
          </div>
        </div>

        <div class="col-xl-6 col-lg-6 col-md-12 pe-3 pe-md-5">
          <div class="product-cricle">
            <h6>Gain full visibility of materials' environmental impact with our streamlined Life Cycle Assessment (LCA)
              process.
              Our advanced analysis helps you measure, compare, and optimize sustainability at every stage.</h6>
            <p> <strong> Optimize Your Supply Chain: </strong> Identify materials with lower carbon footprints.</p>
            <p><strong> Meet ESG Goals: </strong> Comply with sustainability regulations and certifications.</p>
            <p> <strong>Reduce Costs & Waste: </strong> Improve resource efficiency and circularity. </p>
            <p> <strong>Enhance Brand Trust:</strong> Prove sustainability claims with verified data. </p>
          </div>
        </div>
      </div>

    </div>
  </section>







  <section class="resources for-tab-carousl">
    <div class="pr-heading pt-2 mt-4">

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


  <section class="resources for-desktop-carousl">
    <div class="pr-heading pt-2">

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
    $('.owl-carousel5').owlCarousel({
      loop: true,
      margin: 20,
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
        },
        1200: {
          items: 5
        }
      }
    })
  </script>


  <script>
    $('.owl-carousel4').owlCarousel({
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
        0: {
          items: 1
        },
        600: {
          items: 1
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
   
  
        document.querySelectorAll('#bookDemo').forEach(button => {
            button.addEventListener('click', function() {
                window.location.href = '/book-demo';
            });
        });
  
        document.querySelectorAll('#plans-detail').forEach(button => {
            button.addEventListener('click', function() {
                window.location.href = '/plans-details';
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