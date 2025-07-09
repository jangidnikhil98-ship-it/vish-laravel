@extends('frontend.layouts.app')
@section('content')
  <style>
    body {
      background-color: #f8f9fa;
    }
    .checkout-container {
      max-width: 1200px;
      margin: 40px auto;
    }
    .brand-logo {
      max-height: 40px;
    }
    .review-product-img {
      width: 60px;
      height: 60px;
      object-fit: cover;
      border-radius: 5px;
    }
    .payment-box {
      border: 1px solid #dee2e6;
      padding: 15px;
      border-radius: 8px;
      background: #fff;
    }
    .pay-button {
      background-color: #613a18;
      color: #fff;
      border: none;
      padding: 10px;
      font-size: 16px;
      width: 100%;
      border-radius: 6px;
    }
    .pay-button:hover {
      background-color: #4d2e12;
    }
    .card {
      border: 1px solid #dee2e6;
    }
    .order-summary ul {
      list-style-type: square;
      padding-left: 20px;
    }
    .order-summary ul li {
      margin-bottom: 5px;
    }
    h5, h6 {
      color: #613a18;
    }
  </style>

<div class="container checkout-container">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <a href="#" class="donate-btn">Login</a>
  </div>

  <div class="row">
    <!-- Left Column -->
    <div class="col-lg-7">
      <div class="p-4 bg-white border rounded mb-4">
        <h5>Contact</h5>
        <form>
          <input type="email" class="form-control mb-3" placeholder="Email"/>
          <div class="form-check mb-4">
            <input type="checkbox" class="form-check-input" id="newsletter"/>
            <label class="form-check-label" for="newsletter">Email me with news and offers</label>
          </div>

          <h5>Delivery</h5>
          <div class="row">
            <div class="col-md-6 mb-3">
              <select class="form-select">
                <option selected>India</option>
              </select>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-md-6">
              <input type="text" class="form-control" placeholder="First name"/>
            </div>
            <div class="col-md-6">
              <input type="text" class="form-control" placeholder="Last name"/>
            </div>
          </div>
          <input type="text" class="form-control mb-3" placeholder="Address"/>
          <input type="text" class="form-control mb-3" placeholder="Apartment, suite, etc. (optional)"/>
          <div class="row mb-3">
            <div class="col-md-6">
              <input type="text" class="form-control" placeholder="City"/>
            </div>
            <div class="col-md-4">
              <select class="form-select">
                <option selected>Andaman and Nicobar Islands</option>
              </select>
            </div>
            <div class="col-md-2">
              <input type="text" class="form-control" placeholder="PIN code"/>
            </div>
          </div>
          <input type="text" class="form-control mb-3" placeholder="Phone"/>
          <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" id="saveInfo"/>
            <label class="form-check-label" for="saveInfo">Save this information for next time</label>
          </div>

          <h5>Shipping method</h5>
          <p class="text-muted">Enter your shipping address to view available shipping methods.</p>

          <h5 class="mt-4">Payment</h5>
          <div class="payment-box mb-3">
            <p><strong>PhonePe Payment Gateway</strong> (UPI, Cards & NetBanking)</p>
            <div class="d-flex justify-content-start gap-2 mb-2">
              <img src="https://upload.wikimedia.org/wikipedia/commons/6/69/PhonePe_Logo.svg" height="24" alt="PhonePe"/>
              <img src="https://img.icons8.com/color/48/visa.png" height="24" alt="Visa"/>
              <img src="https://img.icons8.com/color/48/mastercard-logo.png" height="24" alt="MasterCard"/>
              <img src="https://img.icons8.com/color/48/000000/rupay.png" height="24" alt="RuPay"/>
            </div>
            <p class="small text-muted">
              After clicking "Pay now", you will be redirected to PhonePe Payment Gateway to complete your purchase securely.
            </p>
          </div>

          <div class="form-check mb-4">
            <input class="form-check-input" type="radio" name="billing" id="sameBilling" checked/>
            <label class="form-check-label" for="sameBilling">Same as shipping address</label>
          </div>
          <div class="form-check mb-4">
            <input class="form-check-input" type="radio" name="billing" id="diffBilling"/>
            <label class="form-check-label" for="diffBilling">Use a different billing address</label>
          </div>

          <button class="pay-button">Pay now</button>
        </form>
      </div>
    </div>

    <!-- Right Column: Order Summary -->
    <div class="col-lg-5">
      <div class="card p-4 order-summary">
        <h6>Your Order</h6>
        <ul>
          <li>
            <div class="d-flex align-items-start mb-3">
              <img src="product.jpg" class="review-product-img me-3" alt="Product"/>
              <div>
                <strong>Personalized Wooden Slice Photo Frame</strong>
                <p class="mb-0 small text-muted">4 to 5 inches | One Side Photo & Message</p>
                <p class="mb-0 small">Qty: 3</p>
              </div>
              <div class="ms-auto">₹2,070.00</div>
            </div>
          </li>
          <li>
            <div class="d-flex align-items-start mb-3">
              <img src="product.jpg" class="review-product-img me-3" alt="Product"/>
              <div>
                <strong>Personalized Wooden Slice Photo Frame</strong>
                <p class="mb-0 small text-muted">4 to 5 inches | One Side Photo & Message</p>
                <p class="mb-0 small">Qty: 4</p>
              </div>
              <div class="ms-auto">₹2,560.00</div>
            </div>
          </li>
        </ul>

        <hr/>
        <div class="d-flex justify-content-between">
          <span>Subtotal</span>
          <strong>₹6,630.00</strong>
        </div>
        <div class="d-flex justify-content-between">
          <span>Shipping</span>
          <span>—</span>
        </div>
        <hr/>
        <div class="d-flex justify-content-between">
          <span><strong>Total</strong></span>
          <span><strong>₹6,630.00</strong></span>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
