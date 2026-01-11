@extends('frontend.layouts.app')
@section('content')
<style>
  /* Fix autofill & prefilled input text visibility */
  .checkout-container input,
  .checkout-container select,
  .checkout-container textarea {
    color: #000 !important;
    /* visible text */
    background-color: #fff;
  }
</style>
<div class="container checkout-container">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <a href="{{ route('frontend.auth.loginForm') }}" class="donate-btn">Login</a>
  </div>

  <div class="row">
    <!-- Left Column -->
    <div class="col-lg-7">
      <div class="p-4 bg-white border rounded mb-4">
        <h5>Contact</h5>
        <form method="POST" action="{{ route('frontend.payment.create') }}" id="checkout-form">
          @csrf

          <div class="from-typedrt">
            <input type="email" name="email"
              value="{{ old('email', $lastShipping->email ?? '') }}"
              class="form-control mb-0"
              placeholder="Email"
              required>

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
                <input type="text" name="first_name"
                  value="{{ old('first_name', $lastShipping->first_name ?? '') }}"
                  class="form-control"
                  placeholder="First name"
                  required>
              </div>
              <div class="col-md-6">
                <input type="text" name="last_name"
                  value="{{ old('last_name', $lastShipping->last_name ?? '') }}"
                  class="form-control"
                  placeholder="Last name"
                  required>
              </div>
            </div>
            <input type="text" name="address" class="form-control mb-3" placeholder="Address" value="{{ old('address', $lastShipping->address ?? '') }}" required />
            <input type="text" name="apartment" class="form-control mb-3"
              placeholder="Apartment, suite, etc. (optional)" value="{{ old('apartment', $lastShipping->apartment ?? '') }}" />
            <div class="row mb-3">
              <div class="col-md-6">
                <input type="text" name="city" class="form-control" placeholder="City" required value="{{ old('city', $lastShipping->city ?? '') }}" />
              </div>
              <div class="col-md-4">
                <select class="form-select" name="state" required>
                  @foreach($indianStates as $state)
                  <option value="{{ $state }}"
                    {{ old('state', $lastShipping->state ?? '') == $state ? 'selected' : '' }}>
                    {{ $state }}
                  </option>
                  @endforeach
                </select>


              </div>
              <div class="col-md-2">

                <input type="text" name="pincode" id="pincode" class="form-control" placeholder="PIN code" maxlength="6" value="{{ old('pincode', $lastShipping->pincode ?? '') }}"
                  required />
                <small id="pincode-error" class="text-danger d-none">Invalid PIN code</small>

              </div>
            </div>
            <input type="text" name="phone" class="form-control mb-1" placeholder="Phone" value="{{ old('phone', $lastShipping->phone ?? '') }}" required />
            <div class="form-check mb-0">
              <input
                class="form-check-input"
                type="checkbox"
                id="saveInfo"
                name="is_save"
                value="1"
                {{ ($lastShipping && $lastShipping->is_save) ? 'checked' : '' }}>

              <label class="form-check-label" for="saveInfo">
                Save this information for next time
              </label>
            </div>

          </div>
          <div class="payment-cardmethod">
            <h2>Shipping method</h2>
            <p class="text-muted">Enter your shipping address to view available shipping methods.</p>

            <h5>Payment</h5>
          </div>
          <div class="payment-box ">
            <p><strong>Razorpay Payment Gateway</strong> (UPI, Cards & NetBanking)</p>
            <div class="d-flex justify-content-start gap-2 mb-2">
              <img src="https://img.icons8.com/color/48/visa.png" height="24" alt="Visa" />
              <img src="https://img.icons8.com/color/48/mastercard-logo.png" height="24" alt="MasterCard" />
              <img src="https://img.icons8.com/color/48/000000/rupay.png" height="24" alt="RuPay" />
            </div>
            <p class="small text-muted">
              After clicking "Pay now", you will be redirected to Payment Gateway to complete your purchase
              securely.
            </p>
          </div>
          <div class="billing-address-stipe mb-3">
            {{-- <div class="form-check mb-0">
              <input class="form-check-input" type="radio" name="billing" id="sameBilling" checked />
              <label class="form-check-label" for="sameBilling">Same as shipping address</label>
            </div> --}}
            {{-- <div class="form-check mb-0">
              <input class="form-check-input" type="radio" name="billing" id="diffBilling" />
              <label class="form-check-label" for="diffBilling">Use a different billing address</label>
            </div> --}}
          </div>

          <button class="pay-button" id="rzp-button">Pay now</button>
        </form>
      </div>
    </div>

    <!-- Right Column: Order Summary -->
    <div class="col-lg-5">
      <div class="card order-summary">
        <h6>Your Order</h6>
        <ul>
          @php $subtotal = 0; @endphp
          @if ($basketData->count() > 0)
          @foreach ($basketData as $item)
          @php
          $itemPrice = $item->price ?? 0; // Replace with correct field if different
          $itemTotal = $itemPrice * $item->quantity;
          $subtotal += $itemTotal;
          @endphp
          <li>
            <div class="prt-list-data">
              <div class="review-product-img-container">
                <img src="{{ asset('img/frontend/gift-image.jpg') }}" class="review-product-img me-3" alt="Product" />
              </div>
              <div class="personalized-wooden-slice">
                <strong>{{ $item->productsItems->product_name }}</strong>
                <p>
                  <strong>Size:</strong> {{ $item->product_size }} Inches,<br>
                </p>
                <p class="mb-0 small">Qty: {{ $item->quantity }}</p>
              </div>
              <div class="product-cont-money">₹{{ number_format($itemTotal, 2) }}</div>
            </div>
          </li>
          @endforeach
          @endif
        </ul>

        <hr />
        <div class="totlal-amountdata">
          <span>Subtotal</span>
          <strong>₹{{ number_format($subtotal, 2) }}</strong>
        </div>
        <div class="d-flex justify-content-between">
          <span>Shipping</span>
          <span>—</span> {{-- You can dynamically calculate shipping if needed --}}
        </div>
        <hr />
        <div class="allprice-data">
          <span><strong>Total</strong></span>
          <span><strong>₹{{ number_format($subtotal, 2) }}</strong></span>
        </div>
      </div>
    </div>
  </div>
</div>


<div id="billing-address-fields" class="mt-3 d-none">
  <h5>Billing Address</h5>
  <input type="text" name="billing_address" class="form-control mb-2" placeholder="Address" />
  <input type="text" name="billing_apartment" class="form-control mb-2"
    placeholder="Apartment, suite, etc. (optional)" />
  <div class="row mb-2">
    <div class="col-md-6">
      <input type="text" name="billing_city" class="form-control" placeholder="City" />
    </div>
    <div class="col-md-4">
      <select name="billing_state" class="form-select">
        @foreach($indianStates as $state)
        <option value="{{ $state }}">{{ $state }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-md-2">
      <input type="text" name="billing_pincode" class="form-control" placeholder="PIN" maxlength="6" />
    </div>
  </div>
  <input type="text" name="billing_phone" class="form-control mb-2" placeholder="Phone" />
</div>





<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.min.js"></script>

<script>
  $('#pincode').on('keyup', function() {
    const pincode = $(this).val();

    if (pincode.length === 6 && $.isNumeric(pincode)) {
      $.ajax({
        url: `https://api.postalpincode.in/pincode/${pincode}`,
        method: 'GET',
        success: function(response) {
          if (
            response[0].Status === 'Success' &&
            response[0].PostOffice &&
            response[0].PostOffice.length > 0
          ) {
            $('#pincode-error').addClass('d-none');
            $('#pincode').removeClass('is-invalid').addClass('is-valid');
          } else {
            $('#pincode-error').text('Invalid PIN code').removeClass('d-none');
            $('#pincode').removeClass('is-valid').addClass('is-invalid');
          }
        },
        error: function() {
          $('#pincode-error').text('Error validating PIN code').removeClass('d-none');
          $('#pincode').removeClass('is-valid').addClass('is-invalid');
        }
      });
    } else {
      $('#pincode-error').addClass('d-none');
      $('#pincode').removeClass('is-valid is-invalid');
    }
  });
</script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.min.js"></script>

<script>
  $(document).ready(function() {
    // Billing address toggle
    $('#diffBilling').on('change', function() {
      $('#billing-address-fields').removeClass('d-none');
    });

    $('#sameBilling').on('change', function() {
      $('#billing-address-fields').addClass('d-none');
    });

    // Form validation
    $('#checkout-form').validate({
      rules: {
        email: {
          required: true,
          email: true
        },
        first_name: {
          required: true,
          minlength: 2
        },
        last_name: {
          required: true,
          minlength: 2
        },
        address: {
          required: true,
          minlength: 5
        },
        city: {
          required: true
        },
        state: {
          required: true
        },
        pincode: {
          required: true,
          digits: true,
          minlength: 6,
          maxlength: 6
        },
        phone: {
          required: true,
          digits: true,
          minlength: 10,
          maxlength: 15
        }
      },
      messages: {
        email: "Please enter a valid email address",
        first_name: "Please enter your first name",
        last_name: "Please enter your last name",
        address: "Please enter your address",
        city: "Please enter your city",
        state: "Please select a state",
        pincode: {
          required: "Please enter your PIN code",
          minlength: "PIN code must be 6 digits",
          maxlength: "PIN code must be 6 digits",
          digits: "PIN code must be numeric"
        },
        phone: {
          required: "Please enter your phone number",
          minlength: "Phone number too short",
          digits: "Only numbers allowed"
        }
      },
      errorElement: 'small',
      errorClass: 'text-danger',
      highlight: function(element) {
        $(element).addClass('is-invalid');
      },
      unhighlight: function(element) {
        $(element).removeClass('is-invalid');
      },
      submitHandler: function(form) {
        // This will be called when form is valid
        return false; // We'll handle submission manually
      }
    });

    // PIN code validation
    $('#pincode').on('keyup', function() {
      const pincode = $(this).val();

      if (pincode.length === 6 && $.isNumeric(pincode)) {
        $.ajax({
          url: `https://api.postalpincode.in/pincode/${pincode}`,
          method: 'GET',
          success: function(response) {
            if (
              response[0].Status === 'Success' &&
              response[0].PostOffice &&
              response[0].PostOffice.length > 0
            ) {
              $('#pincode-error').addClass('d-none');
              $('#pincode').removeClass('is-invalid').addClass('is-valid');
            } else {
              $('#pincode-error').text('Invalid PIN code').removeClass('d-none');
              $('#pincode').removeClass('is-valid').addClass('is-invalid');
            }
          },
          error: function() {
            $('#pincode-error').text('Error validating PIN code').removeClass('d-none');
            $('#pincode').removeClass('is-valid').addClass('is-invalid');
          }
        });
      } else {
        $('#pincode-error').addClass('d-none');
        $('#pincode').removeClass('is-valid is-invalid');
      }
    });

    // Razorpay payment integration
    $('#rzp-button').on('click', function(e) {
      e.preventDefault();

      // Validate form first
      if (!$('#checkout-form').valid()) {
        return false;
      }

      // Show loading state
      $(this).prop('disabled', true).html('Processing...');

      // Get form data
      // Ensure is_save is sent even via AJAX
      if ($('#saveInfo').is(':checked')) {
        if (!$('input[name="is_save"]').length) {
          $('<input>').attr({
            type: 'hidden',
            name: 'is_save',
            value: '1'
          }).appendTo('#checkout-form');
        }
      } else {
        $('input[name="is_save"]').remove();
      }

      const formData = $('#checkout-form').serialize();


      // Make AJAX call to create order
      $.ajax({
        url: "{{ route('frontend.payment.create') }}",
        type: "POST",
        data: formData,
        success: function(response) {
          if (response.success) {
            // Razorpay options
            var options = {
              "key": "{{ env('RAZORPAY_KEY') }}",
              "amount": response.amount,
              "currency": "INR",
              "name": "Your Company Name",
              "description": "Order Payment",
              "image": "{{ asset('path/to/your/logo.png') }}",
              "order_id": response.order_id,
              "handler": function(response) {
                window.location.href =
                  "{{ route('frontend.payment.success') }}" +
                  "?payment_id=" + response.razorpay_payment_id +
                  "&order_id=" + response.razorpay_order_id;
              },

              "prefill": {
                "name": $('#checkout-form input[name="first_name"]').val() + ' ' + $('#checkout-form input[name="last_name"]').val(),
                "email": $('#checkout-form input[name="email"]').val(),
                "contact": $('#checkout-form input[name="phone"]').val()
              },
              "notes": {
                "address": $('#checkout-form input[name="address"]').val()
              },
              "theme": {
                "color": "#F37254"
              }
            };

            var rzp1 = new Razorpay(options);
            rzp1.open();

            // Re-enable button if user closes payment modal
            rzp1.on('payment.failed', function(response) {
              $('#rzp-button').prop('disabled', false).html('Pay now');
            });
          } else {
            alert(response.message);
            $('#rzp-button').prop('disabled', false).html('Pay now');
          }
        },
        error: function(xhr) {
          alert('Error processing payment. Please try again.');
          $('#rzp-button').prop('disabled', false).html('Pay now');
        }
      });
    });
  });
</script>

@endsection