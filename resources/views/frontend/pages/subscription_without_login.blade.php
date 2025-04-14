@extends('frontend.layouts.outer')
@section('content')
<section class="addednew-plans pricing-plan-data">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="new-plan">
          <h6>Pricing</h6>
          <p>Find the right plan to unlock the potential of circular materials. Whether you're a Buyer or Supplier, we
            have tailored
            solutions to meet your needs. Choose between a free plan to explore or an advanced plan for scaling your
            impact.</p>
        </div>
      </div>
      <div class="toggle-container">
        <span>I’m am a</span>
        <div class="toggle">
          <button id="buyerBtn" class="active">BUYER</button>
          <button id="supplierBtn" class="inactive">SUPPLIER</button>
        </div>
      </div>


    </div>
  </div>
</section>

<section class="pricing-plan-cricular" id="buyerSection">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-12">
        <div class="annual-weekdata supplierpln-subscrption">
          <div class="supplier">
            <div class="form-check form-switch">
              <label class="form-check-label" for="flexSwitchCheckDefault">Monthly</label>
              <input class="form-check-input" type="checkbox" role="switch" id="buyertoggleButton" checked=""
                onchange="togglePricing()">
              <label class="form-check-label" for="flexSwitchCheckDefault">Annually</label>
            </div>
          </div>
        </div>
        <div class="pricing-table">

          <div class="pricing-plan free-plan">
            <div class="watch-icon">
              <img src="{{ asset('img/frontend/telegram.svg')}}" alt="watch-icon" class="img-fluid">
              <h2>CIRCULAR FREE</h2>
            </div>
            <p>Access to the world's first B2B procurement platform <br>for circularc materials.</p>
            <a href="javascript:void(0)" class="subscribeBtnall" data-bs-toggle="modal"
              data-bs-target="#exampleModalToggle">SUBSCRIBE</a>
            <div class="price-new">
              <h2> £0<span>/month</span> </h2>
            </div>
            <ul>
              <li>Dashboard for purchase activities</li>
              <li>1 user per company account</li>
              <li>Full access to the secondary marketplace</li>
              <li>Inspiration page</li>
              <li>Access to CS Support 1 hour per month</li>
            </ul>

          </div>

          <div class="pricing-plan">
            <div class="watch-icon">
              <img src="{{ asset('img/frontend/watch-icon.svg')}}" alt="watch-icon" class="img-fluid">
              <h2>CIRCULAR ACCELERATOR</h2>
            </div>
            <p>Access to the world's first B2B procurement platform <br>for circular materials.</p>
            <a href="javascript:void(0)" class="subscribeBtnall" data-bs-toggle="modal"
              data-bs-target="#exampleModalToggle">SUBSCRIBE</a>
            <div class="price-new" id="monthlyPrice">
              @if(isset($prices['buyerPlanStarterMonthly']))
              <h2> £{{ $prices['buyerPlanStarterMonthly']['amount'] }}<span>/month</span> </h2>
              @endif
            </div>


            <div class="price-new" id="annualPrice">
              <div class="special-offer">
                <div class="limited-time">
                  @if(isset($prices['buyerPlanStarterYearly']))
                  <h2>£{{ $prices['buyerPlanStarterYearly']['amount'] / 12 }}</h2>
                  @endif
                </div>
                <div class="limited-time">
                  <span>10% 0ff</span>
                  @if(isset($prices['buyerPlanStarterYearly']))
                  <p>user/month annually £{{ ceil($prices['buyerPlanStarterYearly']['amount']) }}</p>
                  @endif
                </div>
              </div>
            </div>

            <ul>
              <li>Dashboard for purchase activities</li>
              <li>Up to 3 users per company account</li>
              <li>Full access to the secondary marketplace</li>
              <li>Inspiration page</li>
              <li>Unlimited access to CS Support</li>
              <li><b>Request management feature</b></li>
              <li><b>Environmental LCA impact data</b></li>
              <li>Accounts Payable function</li>
            </ul>

          </div>
          <div class="pricing-plan">
            <div class="watch-icon">
              <img src="{{ asset('img/frontend/cricular-transfrom.svg')}}" alt="watch-icon" class="img-fluid">
              <h2>Circular Transformation</h2>
            </div>
            <p>Services to achieve circularity across your supply chain with measuarable impact for ESG position.</p>
            <a href="{{route('frontend.page.contactUs')}}" class="subscribeBtnall">Contact us</a>
            <div class="price-new">
              <h2 class="on-request"> On Request </h2>
            </div>
            <ul>
              <li>Accelerator program</li>
              <li>Unlimited users per company account</li>
              <li>Measure my impact</li>
              <li>ESG management module</li>
              <li>Unlimited access to CS Support</li>
            </ul>
          </div>


        </div>
        <div class="payfurther-plan">
          <p>Pay on an annual basis for a further 10% off, for both standard prices and early bird packages.</p>
        </div>
      </div>

    </div>

  </div>
</section>



<section class="pricing-plan-cricular" id="supplierSection">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-12">
        <div class="annual-weekdata supplierpln-subscrption">
          <div class="supplier">
            <div class="form-check form-switch">
              <label class="form-check-label" for="flexSwitchCheckDefault">Monthly</label>
              <input class="form-check-input" type="checkbox" role="switch" id="suppliertoggleButton" checked=""
                onchange="togglePlanPricing()">
              <label class="form-check-label" for="flexSwitchCheckDefault">Annually</label>
            </div>
          </div>
        </div>
        <div class="pricing-table">
          <div class="pricing-plan free-plan">
            <div class="watch-icon">
              <img src="{{ asset('img/frontend/cricular-starter.svg')}}" alt="watch-icon" class="img-fluid">
              <h2>Circular Starter</h2>
            </div>
            <p>Get started and list your dead inventory and materials and let PC find a Buyer.</p>
            <a href="javascript:void(0)" class="subscribeBtnall" data-bs-toggle="modal"
              data-bs-target="#exampleModalToggle">SUBSCRIBE</a>
            <div class="price-new" id="starterPrice">
              <h2> £0<span>/month</span> </h2>
            </div>
            <ul>
              <li>Dashboard for purchase activities</li>
              <li>1 user per company account</li>
              <li>Full access to the secondary marketplace</li>
              <li>Inspiration page</li>
              <li>Access to CS Support 1 hour per month</li>
            </ul>
          </div>

          <div class="pricing-plan free-plan tyhuij">
            <div class="data-save">
              <img src="{{ asset('img/frontend/save-data.svg')}}" class="img-fluid" alt="save">
            </div>
            <div class="accelator-new">
              <div class="watch-icon">
                <img src="{{ asset('img/frontend/watch-icon.svg')}}" alt="watch-icon" class="img-fluid">
                <h2>CIRCULAR ACCELERATOR</h2>
              </div>
              <p>Best for Brands and Manufacturers to 'source at scale' and achieve 'significant environmental impact'.
              </p>
              <a href="javascript:void(0)" class="cric-btn subscribeBtnall" data-bs-toggle="modal"
                data-bs-target="#exampleModalToggle">SUBSCRIBE</a>
              <div class="price-new" id="acceleratorPrice">
                <h2> £0<span>/month</span> </h2>
              </div>
              <ul>
                <li>Dashboard for sales activities & LCA data tracking</li>
                <li>Up to 3 users per company account</li>
                <li>Stock list management</li>
                <li>Buyer & supplier view in secondary marketplace</li>
                <li>Sample management</li>
                <li>Higher ranking in product search</li>
                <li>Access to CS Support 3 hours per month</li>
                <li><b>Request management feature</b></li>
                <li><b>Environmental LCA impact data</b></li>
                <li>Accounts Payable function</li>
              </ul>
            </div>
          </div>

          <div class="pricing-plan">
            <div class="watch-icon">
              <img src="{{ asset('img/frontend/cricular-transfrom.svg')}}" alt="watch-icon" class="img-fluid">
              <h2>Circular Transformation</h2>
            </div>
            <p>Access to the world's first B2B procurement platform <br>for circular materials. </p>
            <a href="{{route('frontend.page.contactUs')}}" class="subscribeBtnall">Contact us</a>
            <div class="price-new">
              <h2 class="on-request"> On Request </h2>
            </div>
            <ul class="earlybirder-offer">
              <li>Dashboard for purchase activities</li>
              <li>Up to 3 users per company account</li>
              <li>Full access to the secondary marketplace</li>
              <li>Inspiration page</li>
              <li>Unlimited access to CS Support</li>
              <li>Request management feature</li>
              <li>Environmental LCA impact calculations</li>
              <li>Accounts Payable function</li>
            </ul>
          </div>


        </div>
        <div class="payfurther-plan">
          <p>Pay on an annual basis for a further 10% off, for both standard prices and early bird packages.</p>
        </div>
      </div>

    </div>

  </div>
</section>

<section class="pr-makerequest annual-basics">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="feature-cricular">
          <div class="feature">
            <h6>Feature</h6>
          </div>
          <div class="feature fgg">
            <h6>Circular Free</h6>
          </div>
          <div class="feature fgg">
            <h6>Circular Accelerator</h6>
          </div>
          <div class="feature fgg">
            <h6>Circular Transformation</h6>
          </div>
        </div>
        <div class="secondary-sucess">
          <h2>Secondary marketplace access</h2>
        </div>
        <div class="feature-cricular">
          <div class="feature">
            <p class="ac-acess">Product search​ </p>
          </div>
          <div class="feature fgg">
            <i class="fa-solid fa-check"></i>
          </div>
          <div class="feature fgg">
            <i class="fa-solid fa-check"></i>
          </div>

          <div class="feature fgg">
            <i class="fa-solid fa-check"></i>
          </div>
        </div>

        <div class="feature-cricular">
          <div class="feature">
            <p class="ac-acess">Advanced filter</p>
          </div>
          <div class="feature fgg">
            <i class="fa-solid fa-check"></i>
          </div>
          <div class="feature fgg">
            <i class="fa-solid fa-check"></i>
          </div>
          <div class="feature fgg">
            <i class="fa-solid fa-check"></i>
          </div>
        </div>

        <div class="feature-cricular">
          <div class="feature">
            <p class="ac-acess">Inspiration page</p>
          </div>
          <div class="feature fgg">
            <i class="fa-solid fa-check"></i>
          </div>
          <div class="feature fgg">
            <i class="fa-solid fa-check"></i>
          </div>
          <div class="feature fgg">
            <i class="fa-solid fa-check"></i>
          </div>
        </div>

        <div class="feature-cricular">
          <div class="feature">
            <p class="ac-acess">Account access</p>
          </div>
          <div class="feature fgg">
            <p>£35 per additional logins, 3 logins at maximum​</p>
          </div>
          <div class="feature fgg">
            <p>up to 3 users​</p>
          </div>
          <div class="feature fgg">
            <p>up to 3 users​</p>
          </div>
        </div>
        <div class="secondary-sucess">
          <h2>SCALE YOUR PURCHASE</h2>
        </div>
        <div class="feature-cricular">
          <div class="feature">
            <p class="ac-acess">Sample ordering</p>
          </div>
          <div class="feature fgg">
            <i class="fa-solid fa-check"></i>
          </div>
          <div class="feature fgg">
            <i class="fa-solid fa-check"></i>
          </div>
          <div class="feature fgg">
            <i class="fa-solid fa-check"></i>
          </div>
        </div>
        <div class="feature-cricular">
          <div class="feature">
            <p class="ac-acess">Order management</p>
          </div>
          <div class="feature fgg">
            <i class="fa-solid fa-check"></i>
          </div>
          <div class="feature fgg">
            <i class="fa-solid fa-check"></i>
          </div>
          <div class="feature fgg">
            <i class="fa-solid fa-check"></i>
          </div>
        </div>
        <div class="feature-cricular">
          <div class="feature">
            <p class="ac-acess">Bookmark supplier</p>
          </div>
          <div class="feature fgg">
            <i class="fa-solid fa-check"></i>
          </div>
          <div class="feature fgg">
            <i class="fa-solid fa-check"></i>
          </div>
          <div class="feature fgg">
            <i class="fa-solid fa-check"></i>
          </div>
        </div>
        <div class="feature-cricular">
          <div class="feature">
            <p class="ac-acess">Make request for quotation (RFQ)</p>
          </div>
          <div class="feature fgg">

          </div>
          <div class="feature fgg">
            <i class="fa-solid fa-check"></i>
          </div>
          <div class="feature fgg">
            <i class="fa-solid fa-check"></i>
          </div>
        </div>
        <div class="secondary-sucess">
          <h2>ANALYZE YOUR IMPACT</h2>
        </div>
        <div class="feature-cricular">
          <div class="feature">
            <p class="ac-acess">Dashboard for purchasing activities</p>
          </div>
          <div class="feature fgg">
            <i class="fa-solid fa-check"></i>
          </div>
          <div class="feature fgg">
            <i class="fa-solid fa-check"></i>
          </div>
          <div class="feature fgg">
            <i class="fa-solid fa-check"></i>
          </div>
        </div>
        <div class="feature-cricular">
          <div class="feature">
            <p class="ac-acess">Dashboard for LCA data</p>
          </div>
          <div class="feature fgg">

          </div>
          <div class="feature fgg">
            <i class="fa-solid fa-check"></i>
          </div>
          <div class="feature fgg">
            <i class="fa-solid fa-check"></i>
          </div>
        </div>
        <div class="feature-cricular">
          <div class="feature">
            <p class="ac-acess">Commercial analysis report</p>
          </div>
          <div class="feature fgg">
            <p>Coming Soon</p>
          </div>
          <div class="feature fgg">
            <p>Coming Soon</p>
          </div>
          <div class="feature fgg">
            <p>Coming Soon</p>
          </div>
        </div>

        <div class="feature-cricular">
          <div class="feature">
            <p>Finalcial report</p>
          </div>
          <div class="feature fgg">
            <p>Coming Soon</p>
          </div>
          <div class="feature fgg">
            <p>Coming Soon</p>
          </div>
          <div class="feature fgg">
            <p>Coming Soon</p>
          </div>
        </div>

        <div class="secondary-sucess">
          <h2>Consultancy</h2>
        </div>
        <div class="feature-cricular">
          <div class="feature">
            <p>Measure my impact</p>
          </div>
          <div class="feature fgg">
          </div>
          <div class="feature fgg">
          </div>
          <div class="feature fgg">
            <i class="fa-solid fa-check"></i>
          </div>
        </div>

        <div class="feature-cricular">
          <div class="feature">
            <p>ESG/GHS reporting</p>
          </div>
          <div class="feature fgg">

          </div>
          <div class="feature fgg">

          </div>
          <div class="feature fgg">
            <i class="fa-solid fa-check"></i>
          </div>
        </div>


        <div class="secondary-sucess">
          <h2>SERVICE & SUPPORT</h2>
        </div>
        <div class="feature-cricular">
          <div class="feature">
            <p class="ac-acess">PC customer service support</p>
          </div>
          <div class="feature fgg">
            <p>1 hour/month​</p>
          </div>
          <div class="feature fgg">
            <p>3 hours/month​</p>
          </div>
          <div class="feature fgg">
            <p>3 hours/month​</p>
          </div>
        </div>


      </div>
      <div class="multipulepayment-option">
        <h6>PAYMENT METHODS</h6>
        <img src="{{ asset('img/frontend/multi-payment.png')}}" class="img-fluid" alt="multi">
      </div>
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
@endsection

<script>
  document.addEventListener('DOMContentLoaded', function() {
      const buyerBtn = document.getElementById('buyerBtn');
      const supplierBtn = document.getElementById('supplierBtn');
      const buyerSection = document.getElementById('buyerSection');
      const supplierSection = document.getElementById('supplierSection');

      // Set buyer section as visible and supplier section as hidden by default
      buyerSection.style.display = 'block';
      supplierSection.style.display = 'none';

      buyerBtn.addEventListener('click', function() {
          buyerSection.style.display = 'block';
          supplierSection.style.display = 'none';
          buyerBtn.classList.add('active');
          buyerBtn.classList.remove('inactive');
          supplierBtn.classList.add('inactive');
          supplierBtn.classList.remove('active');
      });

      supplierBtn.addEventListener('click', function() {
          buyerSection.style.display = 'none';
          supplierSection.style.display = 'block';
          supplierBtn.classList.add('active');
          supplierBtn.classList.remove('inactive');
          buyerBtn.classList.add('inactive');
          buyerBtn.classList.remove('active');
      });
  });

  // Function to toggle pricing
  function togglePricing() {
    const toggleSwitch = document.getElementById('buyertoggleButton');
    const monthlyPrice = document.getElementById('monthlyPrice');
    const annualPrice = document.getElementById('annualPrice');

    if (toggleSwitch.checked) {
      // Show monthly price, hide annual price
      monthlyPrice.style.display = 'block';
      annualPrice.style.display = 'none';
    } else {
      // Show annual price, hide monthly price
      monthlyPrice.style.display = 'none';
      annualPrice.style.display = 'block';
    }
  }

  function togglePlanPricing() {
    const toggleSwitch = document.getElementById('suppliertoggleButton');
    const starterPrice = document.getElementById('starterPrice');
    const acceleratorPrice = document.getElementById('acceleratorPrice');
    var prices = @json($prices);
    if (toggleSwitch.checked) {
    // Monthly pricing
    if (prices.supplierStarterMonthly) {
      let supplierStartMonthly = prices.supplierStarterMonthly.amount;
      let supplierAcceleratorMonthly = prices.supplierAcceleratorMonthly.amount;
      starterPrice.innerHTML = `<h2>£${supplierStartMonthly}<span>/month</span></h2>`; // Fixed variable name
      acceleratorPrice.innerHTML = `<h2>£${supplierAcceleratorMonthly}<span>/month</span></h2>`;
    }

  } else {
    // Annual pricing with detailed offer for starter plan
    starterPrice.innerHTML = `
      <div class='special-offer'>
        <div class='limited-time'>
          <h2>£${Math.ceil(prices.supplierStarterYearly.amount / 12)}</h2>
        </div>
        <div class='limited-time'>
          <span>10% off</span>
          <p>user/month annually £${prices.supplierStarterYearly.amount}</p>
        </div>
      </div>`;
    acceleratorPrice.innerHTML = `
      <div class='special-offer'>
        <div class='limited-time'>
          <h2>£${prices.supplierAcceleratorYearly.amount / 12}</h2>
        </div>
        <div class='limited-time'>
          <span>15% off</span>
          <p>user/month annually £${prices.supplierAcceleratorYearly.amount}</p>
        </div>
      </div>`;
  }
}

  // Initialize with monthly pricing and toggle pricing as default
  window.onload = function () {
    togglePricing();
    togglePlanPricing();
  };
</script>