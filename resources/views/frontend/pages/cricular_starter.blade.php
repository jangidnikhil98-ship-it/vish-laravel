@extends('frontend.layouts.outer')
@section('content')
<section class="lca-slider lca-slider-buyer">
    <div class="container">
      <div class="row">
        <div class="col-xl-5 col-lg-5 col-md-6 offset-md-1">
          <div class="generate-life-product">
            <h6> CIRCULAR FREEMIUM</h6>
            <h2>Reduce lead times,<br> create environmental <br> impact, save cost. </h2>
            <p><strong>Join the largest network</strong> to date of circular activists and take <br> the next step
              towards
              efficient and successful sourcing with our <br> user-centric order placement system! </p>
  
            <p><strong>Circular sourcing just became a lot easier!</strong></p>
  
            <div class="enter-prc-b">
              <button id="joinNow">Join now!</button>
            </div>
  
          </div>
        </div>
        <div class="col-xl-5 col-lg-5 col-md-12">
          <div class="generate-life-product-mob">
            <img src="{{ asset('img/outer_img/save-cost-mob.png')}}" class="img-fluid" alt="">
          </div>
        </div>
  
      </div>
    </div>
  </section>
  
  
  <section class="what-candocricular">
    <div class="container">
  
      <div class="needs-enivemrnt">
        <h2>What you can do on <span> ProcureCircular.</span></h2>
      </div>
  
      <div class="step-productlisting">
        <div class="step-productlisting-atb">
          <div class="step-product-purchase">
            <div class="data-collection">
              <img src="{{ asset('img/outer_img/low-material.svg')}}" class="img-fluid" alt="search">
  
              <p>Find low impact materials.</p>
            </div>
          </div>
  
          <div class="step-product-purchase">
            <div class="data-collection">
              <img src="{{ asset('img/outer_img/system-pc.svg')}}" class="img-fluid" alt="search">
  
              <p>Take control of a complete and easy-to-use procure-to-pay software.</p>
            </div>
          </div>
  
          <div class="step-product-purchase">
            <div class="data-collection">
              <img src="{{ asset('img/outer_img/request.svg')}}" class="img-fluid" alt="search">
  
              <p>Request quotations for circular materials.</p>
            </div>
          </div>
        </div>
        <div class="cricular-materials-tab">
          <div class="step-product-purchase">
            <div class="data-collection">
              <img src="{{ asset('img/outer_img/reduce.svg')}}" class="img-fluid" alt="search">
  
              <p>Reduce lead times, place orders.</p>
            </div>
          </div>
  
          <div class="step-product-purchase">
            <div class="data-collection">
              <img src="{{ asset('img/outer_img/measure.svg')}}" class="img-fluid" alt="search">
              <p>Measure the environmental impact of your procurement spend.</p>
            </div>
          </div>
        </div>
  
  
      </div>
  
    </div>
  </section>
  
  
  <section class="find-materials">
    <div class="container">
      <div class="row">
        <div class="col-md-6">
          <div class="sourec-platfrom">
            <img src="{{ asset('img/outer_img/source.png')}}" class="img-fluid" alt="source">
          </div>
        </div>
        <div class="col-md-6 fd-loimp">
          <div class="flow-impcat">
            <h2>Find Low-Impact Materials’</h2>
            <ul>
              <li>Access the world’s largest B2B sourcing platform for apparel, fabric, trims, yarns and home textiles
                sourcing.</li>
              <li>Save time, effort, and costs by finding new business partners online without traveling.</li>
              <li>Explore verified company and user profiles with trusted information and directly get in touch.</li>
              <li>Bookmark and send connection requests to potential business partners and leads.</li>
            </ul>
          </div>
        </div>
      </div>
  
    </div>
  
  </section>
  
  
  
  <section class="purchase-product">
    <div class="container">
      <div class="row">
        <div class="col-xl-5 col-lg-5 col-md-6">
  
          <div class="exploer-software">
            <h6>International PROCUREMENT</h6>
            <h2>Visibility and control <br> over every purchase</h2>
            <p><strong>ProcureCircular</strong> empowers businesses to track and <br> control every purchase from
              request to payment, whilst <br> achieving environmental impact. </p>
            <div class="success-stories">
              <button id="bookDemo">Explore procurement software <i class="fa-solid fa-arrow-right"></i> </button>
            </div>
          </div>
        </div>
  
        <div class="col-xl-6 col-lg-6 col-md-6 fghty-lap">
  
          <div class="list-dash">
            <img src="{{ asset('img/outer_img/iphone.svg')}}" class="img-fluid" alt="phone">
          </div>
  
          <div class="list-dash-mob">
            <img src="{{ asset('img/outer_img/control-purchase-mob.png')}}" class="img-fluid" alt="phone">
          </div>
  
        </div>
      </div>
    </div>
  
  
  
  </section>
  
  
  <section class="purchase-management">
    <div class="container">
      <div class="row">
        <div class="col-xl-4 col-lg-4 col-md-6 mb-2">
          <div class="approval-shipping">
            <h6>Search and Explore</h6>
            <p>Search features facilitates speedy and efficient searching in the PC marketplace. PC acts as an industry
              filter for qualifying materials for circularity.</p>
          </div>
        </div>
        <div class="col-xl-4 col-lg-4 col-md-6 mb-2">
          <div class="approval-shipping">
            <h6>Purchase Order Management</h6>
            <p>Ensure proper tracking and approval of every purchase order while capturing all the information your AP
              team needs.</p>
          </div>
        </div>
        <div class="col-xl-4 col-lg-4 col-md-6 mb-2">
          <div class="approval-shipping">
            <h6>Approvals and Shipping </h6>
            <p>Shorten cycle times between requesters and approvers by routing requests to the right teams for
              approvals.</p>
          </div>
        </div>
        <div class="col-xl-4 col-lg-4 col-md-6 mb-2">
          <div class="approval-shipping">
            <h6>Invoice management </h6>
            <p>Manage and download your invoices in one centralised Finance feature in the platform. </p>
          </div>
        </div>
        <div class="col-xl-4 col-lg-4 col-md-6 mb-2">
          <div class="approval-shipping">
            <h6>RFQs to global audience </h6>
            <p>Requests can be raised and submitted to a global audience. Suppliers can respond in real time with
              quantities and prices negotiated.</p>
          </div>
        </div>
        <div class="col-xl-4 col-lg-4 col-md-6 mb-2">
          <div class="approval-shipping">
            <h6>Purchase management </h6>
            <p>Give the right people category-level budget visibility across all organizational spend.</p>
          </div>
        </div>
        <div class="col-xl-4 col-lg-4 col-md-6 mb-2">
          <div class="approval-shipping">
            <h6>Contract Management </h6>
            <p>Conveniently store contracts in a centralized repository and easily track current spend against total
              contract value.</p>
          </div>
        </div>
        <div class="col-xl-4 col-lg-4 col-md-6 mb-2">
          <div class="approval-shipping">
            <h6>Environmental (LCA & ESG Data) impact </h6>
            <p>Evironmental data can be unlocked via the Circular Accelerator package and tracking and measuring of
              impact in end-garments can be achieved.</p>
          </div>
        </div>
        <div class="col-xl-4 col-lg-4 col-md-12 mb-2">
          <div class="approval-shipping">
            <h6>Real-Time Reporting </h6>
            <p>Generate real-time reports to support data-driven decisions in your daily operations.</p>
          </div>
        </div>
      </div>
    </div>
  </section>
  
  <div class="dfsdf">
    <section class="find-materials cricular-starter">
      <div class="container">
        <div class="row">
          <div class="col-xl-6 col-lg-6 col-md-12">
            <div class="sourec-platfrom">
              <img src="{{ asset('img/outer_img/cricular-starter.png')}}" class="img-fluid" alt="source">
            </div>
          </div>
          <div class="col-xl-6 col-lg-6 col-md-12 fd-loimp">
            <div class="flow-impcat red-mang-rfq">
              <h6 class="mb-0">Circular STARTER</h6>
              <h2>purchase ORDER (PO) MANAGEMENT </h2>
              <ul>
                <li>Find materials and place an order for required quantity.</li>
                <li>Purchase order is shared with Supplier for additional information and approval.</li>
                <li>Shipping cost and duties can be confirmed before payment is made.</li>
                <li>Purchase order and invoice management for all purchases tracked and stored in the PC platform</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>
  
    <section class="cricular-Accelerator" id="requestManagementBuyer">
      <div class="container">
        <div class="row">
          <div class="col-xl-6 col-lg-6 col-md-12 fd-loimp-rgt">
            <div class="flow-impcat">
              <h6 class="mb-0">Circular Accelerator</h6>
              <h2>REQUEST MANAGEMENT (RFQ) </h2>
              <ul>
                <li>Submit a RFQ to an international market to search for respective material quantity.</li>
                <li>Discover quantity and price available, from multiple suppliers before confirming order.</li>
                <li>Gather and review multiple RFQs for a MOQ of one input. </li>
                <li>Track progress and receive daily updates on RFQ.</li>
                <li>Purchase order and invoice management allow for effective budget control.</li>
              </ul>
            </div>
          </div>
          <div class="col-xl-6 col-lg-6 col-md-12">
            <div class="sourec-platfrom">
              <img src="{{ asset('img/outer_img/request-m.png')}}" class="img-fluid" alt="source">
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
  <div class="dfsdf rv">
    <section class="find-materials cricular-starter">
      <div class="container">
        <div class="row">
          <div class="col-xl-6 col-lg-6 col-md-12">
            <div class="sourec-platfrom">
              <img src="{{ asset('img/outer_img/unlock.png')}}" class="img-fluid" alt="source">
            </div>
          </div>
          <div class="col-xl-6 col-lg-6 col-md-12 fd-loimp red-mang-rfq">
            <div class="flow-impcat">
              <h6 class="mb-0">Circular Accelerator</h6>
              <h2>Unlock LCA data, and calculate <br> environmental impact.</h2>
              <ul>
                <li>Unlock environmental data with your fabrics and start your sustainability journey today.</li>
                <li>Begin your journey for organising Digital Product Passports for your garment collections.</li>
                <li>Measure your environmental impact of sourcing low-impact material.</li>
                <li>Communicate environmental impact as part of your broader organisational ESG agenda.</li>
              </ul>
            </div>
          </div>
        </div>
  
      </div>
  
    </section>
  
  
    <section class="cricular-Accelerator">
      <div class="container">
        <div class="row">
          <div class="col-xl-6 col-lg-6 col-md-12 fd-loimp-rgt">
            <div class="flow-impcat">
              <h6 class="mb-0">Circular Transformation</h6>
              <h2>Regulation and Policy. <br> ESG module. </h2>
              <ul>
                <li>Begin your company's Sustainability journey today, and unlock our ESG module.</li>
                <li>Spend just 3 months to create a GHG Environmental Report for your business.</li>
                <li>Report on the Carbon Footprint of your business and start your journey to NetZero. </li>
                <li>Action points for how to reduce your company's carbon footprint can be discovered at ProcureCircular.
                </li>
              </ul>
            </div>
          </div>
          <div class="col-xl-6 col-lg-6 col-md-12">
            <div class="sourec-platfrom">
              <img src="{{ asset('img/outer_img/rating-esg.png')}}" class="img-fluid" alt="source">
            </div>
          </div>
        </div>
      </div>
    </section>
  
  </div>
  
  
  
  
  
  
  
  <section class="resources for-tab-carousl">
    <div class="pr-heading pt-2">
  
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
    <div class="pr-heading pt-2 mt-4">
  
      <h2>How our solution can help you</h2>
  
    </div>
    <div class="container mb-4">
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
    document.querySelectorAll('#joinNow').forEach(button => {
              button.addEventListener('click', function() {
                  window.location.href = '/plans-details';
              });
          }); 
    document.querySelectorAll('#bookDemo').forEach(button => {
              button.addEventListener('click', function() {
                  window.location.href = '/book-demo';
              });
          }); 
  </script>

  <script>
    $('.owl-carousel5').owlCarousel({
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