@extends('frontend.layouts.outer')
@section('content')
<section class="cricular-slider p-0">
    <div class="container h-100">
      <div class="row h-100">
        <div class="col-md-6 col-xl-5 offset-xl-1 industry-proc">
          <div class="generate-life-product-starter ps-5">
            <h6>Circular Starter</h6>
            <h2>Join the Circular Ecosystem transforming the industry.</h2>
            <p>Connect your business today to the ProcureCircular network pulling together leaders in sustainability.
              Build your network and raise the standard of how business in done in Textiles today.</p>
  
            <div class="welcome-dashboard">
              <div class="enter-prc-b">
                <button style="color: rgba(22, 42, 38, 1);" id="plans-page">Join now!</button>
              </div>
            </div>
            <div class="light-cricle">
              <img src="{{ asset('img/outer_img/light-cricle.svg')}}" class="img-fluid" alt="light">
            </div>
  
  
  
          </div>
  
          <div class="esg-rating-data">
            <img src="{{ asset('img/outer_img/slider-phone.png')}}">
          </div>
  
          <div class="esg-rating-data for-mobile">
            <img src="{{ asset('img/outer_img/hero-mobile.png')}}">
          </div>
        </div>
  
        <div class="col-md-6 col-xl-5 offset-xl-1 Dashboard-img for-tab">
          <img src="{{ asset('img/outer_img/save-cost.png')}}" alt="" class="save-cost-tab">
          <img src="{{ asset('img/outer_img/save-cost-mob.png')}}" alt="" class="save-cost-mobile">
        </div>
  
  
      </div>
    </div>
  </section>
  
  <!-- 
      <section class="login">
  
        <section class="header">
        <nav class="navbar bg-body-tertiary">
          <div class="d-flex">
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
  
        <a class="" href="#">
          <div class="logo">
            <img src="{{ asset('img/outer_img/image_logo.svg')}}" alt="logo" class="img-fluid">
          </div>
        </a>
        </div>
      
      <div class="header-links">
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav">
            <li class="nav-item dropdown">
                      <a class="nav-link dropdown-toggle" href="#" id="platformDropdown" role="button">
                          PLATFORM
                      </a>
                      <ul class="dropdown-menu" aria-labelledby="platformDropdown">
                          <li><a class="dropdown-item" href="#">PLATFORM</a></li>
                          <li><a class="dropdown-item" href="#">PLATFORM</a></li>
  
                          <li><a class="dropdown-item" href="#">PLATFORM</a></li>
                      </ul>
                  </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="platformDropdown" role="button">Why ProcureCircular</a>
  
               <ul class="dropdown-menu" aria-labelledby="platformDropdown">
                          <li><a class="dropdown-item" href="#">PLATFORM</a></li>
                          <li><a class="dropdown-item" href="#">PLATFORM</a></li>
  
                          <li><a class="dropdown-item" href="#">PLATFORM</a></li>
                      </ul>
            </li>
  
            <li class="nav-item dropdown">
              <a class="nav-link" href="#">Resources
              </a>
               <ul class="dropdown-menu" aria-labelledby="platformDropdown">
                          <li><a class="dropdown-item" href="#">PLATFORM</a></li>
                          <li><a class="dropdown-item" href="#">PLATFORM</a></li>
  
                          <li><a class="dropdown-item" href="#">PLATFORM</a></li>
                      </ul>
            </li>
  
            <li class="nav-item">
              <a class="nav-link" href="#">about us</a>
            </li>
  
              <li class="nav-item">
              <a class="nav-link" href="#">Plans</a>
            </li>
  
            <li class="nav-item">
              <a class="nav-link" href="#">ESG</a>
            </li>
      
        
          </ul>
      
        </div>
  
      </div>
  
      <div class="book-demo-log">
  
        <div >
          <ul class="navbar-nav login-signup">
            <li class="nav-item">
              <button >Login</button>
            </li>
            <li class="nav-item">
                <button class="active">Sign up</button>      
            </li>
      
        
          </ul>
      
        </div>
  
        <div>
          <ul class="navbar-nav bdr-remove">
           
            <li class="nav-item bk-demo">
              <button class="bookDemo">Book A demo  </button>
            </li>
      
        
          </ul>
      
        </div>
  
        </div>
  
  
  
  
    </div>
  </nav>
      </section>
     
      </section> -->
  
  <section class="what-candocricular">
    <div class="container">
  
      <div class="needs-enivemrnt">
        <h2>What you can do on <span> ProcureCircular</span></h2>
      </div>
  
      <div class="step-productlisting">
  
        <div class="step-product-purchase">
          <div class="data-collection">
            <img src="{{ asset('img/outer_img/sell-deak.svg')}}" class="img-fluid" alt="search">
  
            <p>Sell deadstock material and catalogue of low impact
              materials. Generate Revenue.</p>
          </div>
        </div>
  
        <div class="step-product-purchase">
          <div class="data-collection">
            <img src="{{ asset('img/outer_img/engage.svg')}}" class="img-fluid" alt="search">
  
            <p>Engage and connect seamlessy with buyers via easy-to-use procure-to-pay software.</p>
          </div>
        </div>
  
        <div class="step-product-purchase">
          <div class="data-collection">
            <img src="{{ asset('img/outer_img/rfq.svg')}}" class="img-fluid" alt="search">
  
            <p>Respond to RFQs for circular materials.</p>
          </div>
        </div>
  
        <div class="step-product-purchase">
          <div class="data-collection">
            <img src="{{ asset('img/outer_img/time.svg')}}" class="img-fluid" alt="search">
  
            <p>Contribute to reduced lead times, and facilitate orders.</p>
          </div>
        </div>
  
        <div class="step-product-purchase">
          <div class="data-collection">
            <img src="{{ asset('img/outer_img/calculate.svg')}}" class="img-fluid" alt="search">
            <p>Calculate and measure the environmental impact of selling via PC.</p>
          </div>
        </div>
  
  
      </div>
  
    </div>
  </section>
  
  
  <section class="find-mediaproduct">
    <div class="container">
      <div class="row g-0">
        <div class="col-md-6 fd-loimp-rgt">
          <div class="flow-impcat">
            <h6 class="mb-0">Circular STARTER</h6>
            <h2>Manage your pc marketplace</h2>
            <ul>
              <li>Access the world’s largest B2B sourcing platform for apparel, fabric, trims, yarns and home textiles
                sourcing.</li>
              <li>Save time, effort, and costs by finding new business partners online without traveling.</li>
              <li>Explore verified company and user profiles with trusted information and directly get in touch.</li>
              <li>Bookmark and send connection requests to potential business partners and leads.</li>
            </ul>
          </div>
        </div>
  
        <div class="col-md-6">
          <div class="sourec-platfrom">
            <img src="{{ asset('img/outer_img/manage-pc.png')}}" alt="source">
          </div>
        </div>
  
      </div>
  
    </div>
  
  </section>
  
  
  
  <section class="buyer-dedicate">
    <div class="container">
      <div class="row">
        <div class="col-md-6">
          <div class="listyour-product">
            <h2>Join us as supplier today</h2>
            <p>CONNECT WITH aN EXTENSIVE NETWORK OF BUYERS WHO ARE DEDICATED ToIMPROVING THE ENVIRONMENTAL FOOTPRINT OF
              PRODUCTS.</p>
          </div>
        </div>
  
        <div class="col-md-6">
          <div class="join-today-supplyer">
            <div class="enter-prc-b">
              <button id="plans-page">Access Now!</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  
  
  
  <section class="order-everydetails">
    <div class="container">
      <div class="row">
        <div class="col-md-5 offset-md-1">
          <div class="exploer-global">
            <h6 class="global-proc-desktop">GLOBAL procurement</h6>
            <h6 class="global-proc-tab">International PROCUREMENT</h6>
            <h2>Visibility and control <br> over every ORDER</h2>
            <p>ProcureCircular empowers businesses to effectively <br> respond to every order and take control of
              pricing and <br>
              delivery of goods. From request to payment and receipt, <br> ensuring more compliant and effective
              procurement.
            </p>
            <div class="success-stories">
              <button id="bookDemo">Explore procurement software <i class="fa-solid fa-arrow-right"></i> </button>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="list-dash">
            <img src="{{ asset('img/outer_img/iphone.svg')}}" class="img-fluid" alt="phone">
          </div>
  
          <div class="list-dash for-tab">
            <img src="{{ asset('img/outer_img/International PROCUREMENT.png')}}" class="img-fluid" alt="phone">
          </div>
  
  
        </div>
      </div>
    </div>
  
    </div>
    </div>
  </section>
  
  
  
  
  
  
  
  
  <section class="purchase-management real-timereporting">
    <div class="container">
      <div class="row">
        <div class="col-md-4 mb-2">
          <div class="approval-shipping">
            <h6>Purchase Requests</h6>
            <p>Standardize and streamline the purchasing process from request to payment.</p>
          </div>
        </div>
  
        <div class="col-md-4 mb-2">
          <div class="approval-shipping">
            <h6>Expenses</h6>
            <p>Easily create and submit standardized expense requests from desktop or mobile. Accelerate reimbursement
              and streamline the reconciliation process.</p>
          </div>
        </div>
  
        <div class="col-md-4 mb-2">
          <div class="approval-shipping">
            <h6>Approvals </h6>
            <p>Shorten cycle times between requesters and approvers by routing requests to the right teams for
              approvals.</p>
          </div>
        </div>
  
        <div class="col-md-4 mb-2">
          <div class="approval-shipping">
            <h6>Purchase Order <br> Management </h6>
            <p>Ensure proper tracking and approval of every purchase order while capturing all the information your AP
              team needs. </p>
          </div>
        </div>
  
        <div class="col-md-4 mb-2">
          <div class="approval-shipping">
            <h6>Contract Repository </h6>
            <p>Conveniently store contracts in a centralized repository and easily track current spend against total
              contract value.</p>
          </div>
        </div>
  
        <div class="col-md-4 mb-2">
          <div class="approval-shipping">
            <h6>BUYER MANAGEMENT </h6>
            <p>Effective management of negotiations and confirmation of orders with Buyers.</p>
          </div>
        </div>
  
        <div class="col-md-4 mb-2">
          <div class="approval-shipping">
            <h6>Receiving </h6>
            <p>Streamline the receiving process and easily verify the delivery of goods and services.</p>
          </div>
        </div>
  
        <div class="col-md-4 mb-2">
          <div class="approval-shipping">
            <h6>LCA DATA CALCULATED </h6>
            <p>Work with the PC team, to generate accurate LCA data for your materials. Generate LCA Reports for your
              catalogue.</p>
          </div>
        </div>
  
        <div class="col-md-4 mb-2">
          <div class="approval-shipping">
            <h6>Real-Time Reporting </h6>
            <p>Generate real-time reports to support data-driven decisions in your daily operations.</p>
          </div>
        </div>
  
  
  
      </div>
    </div>
  </section>
  
  
  
  <section class="cricular-starters-cricular-Accelerator">
    <section class="find-materials cricular-starter ">
      <div class="container">
        <div class="row g-0">
          <div class="col-md-6 fd-loimp-rgt">
            <div class="flow-impcat">
              <h6 class="mb-0 cricular-data-shi">Circular STARTER</h6>
              <h2>Respond to purchase ORDERS </h2>
              <ul>
                <li>Unlock value in dead inventory and generate additional revenue for your business.</li>
                <li>Efficiently managing Purchase Orders, and submitting response to Buyers.</li>
                <li>Receive and respond in timely manner to purchase orders. </li>
                <li>Manage shipment that works for your business.</li>
                <li>Manage invoices and timely receipt of payments.</li>
              </ul>
            </div>
          </div>
  
          <div class="col-md-6">
            <div class="sourec-platfrom">
              <img src="{{ asset('img/outer_img/purchase-order.png')}}" class="img-fluid" alt="source">
            </div>
          </div>
        </div>
  
      </div>
  
    </section>
  
  
    <section class="cricular-Accelerator market-questions" id="requestManagement">
      <div class="container">
        <div class="row g-5">
  
  
          <div class="col-md-6">
            <div class="sourec-platfrom">
              <img src="{{ asset('img/outer_img/supp-map.png')}}" class="img-fluid" alt="source">
            </div>
          </div>
  
  
          <div class="col-md-6 fd-loimp">
            <div class="flow-impcat rfq-impact">
              <h6 class="mb-0 cr-datamarket">Circular Accelerator</h6>
              <h2>REQUEST MANAGEMENT (RFQ) </h2>
              <ul>
                <li>View hundreds of market requests from Vendors and Brands, looking for circular material.</li>
                <li>Time to respond to Requests, with proposed price and quantity of stock available.</li>
                <li>Standardize and streamline the purchasing process from request to payment. </li>
                <li>Manage shipping of goods, via own distribution channels.</li>
  
              </ul>
            </div>
          </div>
  
  
        </div>
  
      </div>
    </section>
  </section>
  
  
  <section class="source-supplyer">
    <div class="search-leading">
      <h6>Work with our hundreds of suppliers</h6>
      <h2><span class="leading-network"> Join our leading network today!</span> </h2>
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
  
  
  
  
  <section class="find-materials cricular-starter">
    <div class="container">
      <div class="row g-5">
        <div class="col-md-6 fd-loimp-rgt">
          <div class="flow-impcat">
            <h6 class="mb-0">Circular Accelerator</h6>
            <h2>Environmental Impact data </h2>
            <ul>
              <li>Work with PC consultancy to generate LCA data for up to hundreds and thousands of fabrics.</li>
              <li>Individual LCA Reports for fabrics can be generated.</li>
              <li>Calculate total environmental impact of selling material via ProcureCircular, and include in Scope 3
                Reporting.</li>
            </ul>
          </div>
        </div>
        <div class="col-md-6">
          <div class="sourec-platfrom lca-material">
            <img src="{{ asset('img/outer_img/lca-data.png')}}" class="img-fluid" alt="source">
          </div>
        </div>
      </div>
    </div>
  </section>
  
  
  
  
  <!-- 
    <section class="resources" style="background: #fff;">
      <div class="pr-heading pt-2 mt-0">
  
        <h2>Join in creating content with procurecircular</h2>
  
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
    </section> -->
  
  
  
  <section class="resources for-desktop-carousl">
    <div class="pr-heading pt-2 mt-4 mb-3">
  
      <h2>Join in creating content with procurecircular</h2>
  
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
  
  
  
  <section class="resources for-tab-carousl pt-0">
    <div class="pr-heading mb-3">
  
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

    document.addEventListener("DOMContentLoaded", function () {
        if (window.location.hash) {
            let element = document.querySelector(window.location.hash);
            if (element) {
                element.scrollIntoView({ behavior: "smooth", block: "start" });
            }
        }
    });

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
                slidesToShow: 7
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
            items: 2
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

  <script>
    document.getElementById('loginButton').addEventListener('click', function() {
              window.location.href = '/login';
          });
         
    
          document.querySelectorAll('#registrationButton').forEach(button => {
              button.addEventListener('click', function() {
                  window.location.href = '/registration';
              });
          });
  
          document.querySelectorAll('#plans-page').forEach(button => {
              button.addEventListener('click', function() {
                  window.location.href = '/plans-details';
              });
          });

          document.querySelectorAll('#bookDemo').forEach(button => {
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
@endsection