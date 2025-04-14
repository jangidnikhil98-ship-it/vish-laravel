@extends('frontend.layouts.app')
@section('content')
<section class="basket-steps pt-4 pt-md-5 dashboardpage">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="steps">
          <progress id="progress" value=0 max=100></progress>
          <div class="step-item active" id="basketDetails">
            <button class="step-button text-center" type="button" data-bs-toggle="collapse"
              data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
            </button>
            <div class="step-title">
              Basket <br>DETAILS
            </div>
          </div>
          <div class="step-item" id="shippingInformation">
            <button class="step-button text-center collapsed" type="button" data-bs-toggle="collapse"
              data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
            </button>
            <div class="step-title">
              Shipping <br>Information
            </div>
          </div>
          <div class="step-item" id="paymentInformation">
            <button class="step-button text-center collapsed" type="button" data-bs-toggle="collapse"
              data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
            </button>
            <div class="step-title">
              Payment <br> Information
            </div>
          </div>
          <div class="step-item" id="orderReview">
            <button class="step-button text-center collapsed" type="button" data-bs-toggle="collapse"
              data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
            </button>
            <div class="step-title">
              Order <br>Review
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="order-information dashboardpage">
  <div class="container">
    <div class="row">
      <div class="col-lg-8 gx-lg-2 gx-xl-4" id="basketDetailFirst">
        @if(!empty($basketDetail) && count($basketDetail) > 0)
        @foreach($basketDetail as $key=>$value)
        <div class="basketorder-list ov-hover">
          <div class="orderlist-view m-0">
            <div class="ov-lists">
              <div class="accept-condition">
                <div class="form-check mb-3">
                  <input class="form-check-input" type="checkbox" value="" id="agreedToTerms" name="agreedToTerms">
                </div>
              </div>
              <div class="product-image">
                @if(!empty($value->productsItems) && $value->productsItems->productImage->count() > 0)
                    <img src="{{ asset('storage/productMediaLibrary/'.$value->productsItems->productImage[0]['image_url']) }}"
                        class="img-fluid" alt="product">
                @else
                    <img src="{{ asset('img/frontend/parod-1.png')}}" class="img-fluid"
                        alt="{{ $value->productsItems->product_name ?? 'Product Name Not Available' }}">
                @endif
                <h6>{{$value->productsItems->product_name ?? ''}} </h6>
              </div>
            </div>
            <div class="ov-pr-lists">
              <div class="practice-plus-minus">
                <button id="" class="minus" data-basket-id="{{ $value->id }}">-</button>
                <input type="text" id="quantity-{{ $value->id }}" value="{{ $value->quantity }}" readonly=""
                  class="quantity valid" aria-invalid="false">
                <button id="" class="plus" data-basket-id="{{ $value->id }}">+</button>
                <button class="Metres">Metres</button>
              </div>
              <div class="pr-price">
                @php
                $unitPrice = 0; // Default value in case productsItems is null
                if (!empty($value->productsItems)) {
                    $unitPrice = number_format(
                        $value->productsItems->price - ($value->productsItems->price * $value->productsItems->discount / 100),
                        2
                    );
                }
                @endphp
                <h2 id="price-{{ $value->id }}" data-unit-price="{{ $unitPrice}}">
                  {{ get_currency_symbol($value->productsItems->currency ?? '') }}
                  <span class="amount">{{ $value->amount }}</span>
                </h2>
                <a href="javascript:void(0)" class="ov-trash" data-basket-id="{{ $value->id }}">
                  <img src="{{ asset('img/frontend/dlt-product.svg') }}" class="img-fluid" alt="delete">
                </a>
              </div>
            </div>
          </div>
          <div class="priceper-miter">
            <div class="value-permiter">
              <h6>Price per Meter:</h6>
              <h6 class="mob-price">{{get_currency_symbol($value->productsItems->currency ?? '')}} {{$value->amount /
                $value->quantity }}/m (originally {{get_currency_symbol($value->productsItems->currency ?? '')}}
                {{$value->productsItems->price ?? ''}}/m)
              </h6>
            </div>
            @if(!empty($value->productsItems->discount))
            <div class="value-permiter">
              <h6>Discount: </h6>
              <h6>{{$value->productsItems->discount}}% off</h6>
            </div>
            @endif
          </div>
        </div>
        @endforeach
        @else
        <div class="basket-container">
          <p>Your cart is empty!</p>
        </div>
        @endif
        <div class="basket-container-success" style="display: none">
          <p>Your cart is empty!</p>
        </div>
      </div>
      <div class="col-lg-8 gx-lg-2 gx-xl-4 address-container" style="display:none" id="basketDetailShopingInfo">
        @if(!empty($userMultipleAddress) && count($userMultipleAddress) > 0)
        @foreach($userMultipleAddress as $key=>$singleAddress)
        @if(!empty($singleAddress->basket))
        <div class="gallery-box addnew-address addressValue" data-id="{{ $singleAddress->id }}">
          <div class="orderplace-list">
            <div class="orderplace-heading">
              <h2>Shipping to</h2>
              <div class="usershiping-details" style="border-bottom: none;">
                <p class="addressName"><strong>Name:</strong> {{ $singleAddress->contact_person }}</p>
                <p class="addressStreet"><strong>Street:</strong> {{ $singleAddress->address_line_1 }}</p>
                <p class="addressCity"><strong>City: </strong>{{ $singleAddress->city }}</p>
                <p class="addressPhone"><strong>Phone number: </strong>{{ $singleAddress->country_code }} {{
                  $singleAddress->phone_number }}</p>
                <p class="addressZip"><strong>Zip code: </strong>{{ $singleAddress->postal_code }}</p>
                <p class="addressCountry"><strong>Country: </strong>{{$singleAddress->country }} </p>
              </div>

              <h3 class="img-fluid edit-address change-address" alt="edit"
                  data-id="{{ $singleAddress->id }}" data-name="{{ $singleAddress->contact_person }}"
                  data-company-name="{{ $singleAddress->company_name }}"
                  data-address_line_1="{{ $singleAddress->address_line_1 }}"
                  data-address_line_2="{{ $singleAddress->address_line_2 }}" data-city="{{ $singleAddress->city }}"
                  data-zipcode="{{ $singleAddress->postal_code }}" data-country="{{ $singleAddress->country }}"
                  data-country-code="{{ $singleAddress->country_code }}" data-phone="{{ $singleAddress->phone_number }}"
                  data-table="address">
                <img src="{{ asset('img/frontend/adress-book-2.svg') }}" >
                Change Address
              </h3>
            </div>
            <div class="confirm-orderlist summary-box">
              <img src="{{ asset('img/frontend/delivery-icon.svg') }}" class="img-fluid" alt="delivery">
              <div class="trap-vehicle">
                <h6>Courier Name:<span></span></h6>
              </div>
              <div class="trap-vehicle">
                <h6>Shipping cost:<span></span></h6>
              </div>
              <div class="trap-vehicle">
                <h6>Delivery Date:<span></span></h6>
              </div>
            </div>
            @if(!empty($singleAddress->basket) && count($singleAddress->basket) > 0)
            @foreach($singleAddress->basket as $key => $value)
            @php
            $unitPrice = number_format($value->productsItems->price -
            ($value->productsItems->price
            * $value->productsItems->discount / 100), 2);
            @endphp
            <div class="add-lpty shiping-costdata">
              <div class="menuicon-tab">
                <img src="{{ asset('img/frontend/menu-icon.svg') }}" class="img-fluid" alt="menu">
              </div>
              <div class="confirm-orderlist chrloc-brand product" draggable="true" data-product-id="{{ $value->id }}">
                <div class="brand-name">
                  @if($value->productsItems->productImage->count() > 0)
                  <img
                    src="{{ asset('storage/productMediaLibrary/' . $value->productsItems->productImage[0]['image_url']) }}"
                    class="img-fluid" alt="product">
                  @else
                  <img src="{{ asset('img/frontend/parod-1.png') }}" class="img-fluid"
                    alt="{{ $value->productsItems->product_name }}">
                  @endif
                  <h6>{{ $value->productsItems->product_name }}</h6>
                </div>
                <div class="cn-product">
                  <div class="pr-cotton d-none d-md-block">
                    <p>{{ $value->productsItems->fabric_type }}</p>
                  </div>
                  <div class="pr-cotton">
                    <span>QTY</span>
                    <p id="qty-{{ $value->id }}">{{ $value->quantity }} m</p>
                  </div>
                  <div class="pr-cotton">
                    <span>Price per unit </span>
                    <p> {{ get_currency_symbol($value->productsItems->currency) }} {{ $unitPrice }}/m </p>
                  </div>
                  <div class="pr-cotton">
                    <span>Total price</span>
                    <h6 id="price11-{{ $value->id }}" data-unit-price11="{{ $unitPrice }}">
                      {{ get_currency_symbol($value->productsItems->currency) }} {{ number_format($value->amount, 2) }}
                    </h6>
                  </div>
                </div>
              </div>
            </div>
            @endforeach
            <div class="add-lpty">
              <div class="confirm-orderlist chrloc-brand dashed-border dropzone"
                data-address-id="{{ $singleAddress->id }}">
                <span>Move Product In Here</span>
              </div>
            </div>
            @else
            <div class="add-lpty">
              <div class="confirm-orderlist chrloc-brand dashed-border dropzone"
                data-address-id="{{ $singleAddress->id }}">
                <span>Move Product In Here</span>
              </div>
            </div>
            @endif
          </div>
        </div>
        @else
        <div class="gallery-box addnew-address">
          <div class="orderplace-list">
            <div class="orderplace-heading">
              <h2>Shipping to </h2>
              <div class="usershiping-details" style="border-bottom: none;">
                <p><strong>Name:</strong> {{$singleAddress->contact_person}}</p>
                <p><strong>Street:</strong> {{$singleAddress->address_line_1}}</p>
                <p><strong>City: </strong>{{$singleAddress->city}}</p>
                <p><strong>Phone number: </strong>{{$singleAddress->country_code}} {{$singleAddress->phone_number}}</p>
                <p><strong>Zip code: </strong>{{$singleAddress->postal_code}}</p>
                <p> <strong> Country: </strong>{{$singleAddress->country}}</p>
              </div>
              <h3> <img src="{{ asset('img/frontend/adress-book-2.svg')}}" class="img-fluid" alt="adress">Change Address
              </h3>
            </div>
            <div class="confirm-orderlist summary-box">
              <img src="{{ asset('img/frontend/delivery-icon.svg')}}" class="img-fluid" alt="delivery">
              <div class="trap-vehicle">
                <h6>Courier Name:<span></span></h6>
              </div>
              <div class="trap-vehicle">
                <h6>Shipping cost:<span></span></h6>
              </div>
              <div class="trap-vehicle">
                <h6>Delivery Date:<span></span></h6>
              </div>
            </div>
          </div>
        </div>
        @endif
        @endforeach
        @else
        <h3>
          No Shpping address found!
        </h3>
        @endif
        @if(!empty($userMultipleAddress) && count($userMultipleAddress) > 0)
        <div class="add-new-address " id="addnewaddress">
          <a data-bs-toggle="modal" href="#nextAddressModal"><img src="{{ asset('img/frontend/adress-book-2.svg')}}" class="img-fluid" alt="adress"> &nbsp;  Add Another address</a>
        </div>
        @else
        <div class="add-new-address" id="addnewaddress">
          <a data-bs-toggle="modal" href="#addAddressModal"><img src="{{ asset('img/frontend/adress-book-2.svg')}}" class="img-fluid" alt="adress">&nbsp; Add Another address</a>
        </div>
        @endif
      </div>
      <div class="col-lg-8 gx-lg-2 gx-xl-4" style="display:none" id="basketDetailPaymentInfo">
        <div class="gallery-box addnew-address pay">
          <div class="orderplace-list">
            <div class="orderplace-heading">
              <h2>Billing Information</h2>
              @if(!empty($userDefaultBillingAddress))
              <div class="usershiping-details usershiping-details-billing" style="border-bottom: none;">
                <p><strong>Company's Tax or VAT number:</strong> {{$userDefaultBillingAddress->tax_vat_id ?? ''}}</p>
                <p><strong>Name of the company:</strong> {{$userDefaultBillingAddress->company_name ?? ''}}</p>
                <p><strong>Street:</strong> {{$userDefaultBillingAddress->address_line_1 ?? ''}}</p>
                <p><strong>City: </strong>{{$userDefaultBillingAddress->city ?? ''}}</p>
                <p><strong>Phone number: </strong>{{$userDefaultBillingAddress->country_code ??
                  ''}}{{$userDefaultBillingAddress->phone_number ?? ''}}
                </p>
                <p><strong>Zip code: </strong>{{$userDefaultBillingAddress->postal_code ?? ''}}</p>
                <p> <strong> Country: </strong>{{$userDefaultBillingAddress->country ?? ''}}</p>
              </div>
              @else
              <div class="usershiping-details usershiping-details-billing" style="border-bottom: none;">
                No billing address found
              </div>
              @endif
              <div class="remove-address">

                <a id="billingAddressTrigger" data-bs-toggle="modal"
                  href="{{ !empty($userDefaultBillingAddress) ? '#billingAddressModal' : '#addBillingAddressModal' }}">
                  <h3>
                    <img src="{{ asset('img/frontend/adress-book-2.svg')}}" class="img-fluid" alt="address">
                    Add / Edit Billing Address
                  </h3>
                </a>


              </div>
            </div>
          </div>
        </div>





        <div class="money-transfare nav" id="nav-tab" role="tablist">
          <div class="addeed-card active" id="nav-Card-tab" data-bs-toggle="tab" data-bs-target="#nav-Card"
            type="button" role="tab" aria-controls="nav-Card" aria-selected="true">
            <div class="debit-card ">
              <img src="{{ asset('img/frontend/card.svg')}}" class="img-fluid" alt="card">
              <h6>CARD</h6>
            </div>
          </div>
          {{-- <div class="addeed-card" id="nav-Transfer-tab" data-bs-toggle="tab" data-bs-target="#nav-Transfer"
            type="button" role="tab" aria-controls="nav-Transfer" aria-selected="false">
            <div class="debit-card">
              <img src="{{ asset('img/frontend/bank.svg')}}" class="img-fluid" alt="card">
              <h6>TRANSFER</h6>
            </div>
          </div> --}}
        </div>
        <div class="tab-content" id="nav-tabContent">
          <div class="tab-pane fade show active addcarddetails" id="nav-Card" role="tabpanel"
            aria-labelledby="nav-Card-tab" tabindex="0">
            <div id="cardContainer">
              @foreach ($cardDetails as $cardEntry)
              @php
              $card = $cardEntry; // No need to re-assign to $cardEntry['card'] if it's already an array.
              @endphp
              <div class="ghtyu-gu @if($card['is_default']) active @endif" onclick="selectCard('{{ $card['id'] }}')"
                data-card-id="{{ $card['id'] }}">
                <div class="payment-onwardlist">
                  <div class="paymentcard-image">
                    @if ($card['brand'] === 'visa')
                    <img src="{{ asset('img/frontend/visa.png') }}" class="img-fluid" alt="payment-card">
                    @elseif ($card['brand'] === 'amex')
                    <img src="{{ asset('img/frontend/payment-card.png') }}" class="img-fluid" alt="payment-card">
                    @elseif ($card['brand'] === 'mastercard')
                    <img src="{{ asset('img/frontend/master.png') }}" class="img-fluid" alt="payment-card">
                    @else
                    {{ $card['brand'] }}
                    @endif
                    <h6>XXXX XXXX XXXX {{ $card['last4'] }}</h6>
                  </div>
                  <div class="card-expiredate">
                    <h6>Expires: <span>{{ $card['exp_month'] }}/{{ substr($card['exp_year'], -2) }}</span></h6>
                  </div>
                  <a href="javascript:void(0)" class="card-expiredate" onclick="deleteCard(event, '{{ $card['id']}}')">
                    <i class="fa-solid fa-trash"></i>
                    <h5>Delete</h5>
                  </a>
                  <div class="card-details" style="display: none;">
                    <!-- Show additional details when toggled -->
                    <p>Card Type: {{ $card['brand'] }}</p>
                    <p>Expiry Date: {{ $card['exp_month'] }}/{{ $card['exp_year'] }}</p>
                  </div>
                </div>
              </div>
              @endforeach
              <div class="addnext-address">
                <a data-bs-toggle="modal" href="#cardDetailsModal">ADD NEW</a>
              </div>
            </div>
          </div>
          {{-- <div class="tab-pane fade" id="nav-Transfer" role="tabpanel" aria-labelledby="nav-Transfer-tab" tabindex="0">
            <div class="ghtyu-gu">
              <div class="payment-onwardlist">
                <div class="card-expiredate">
                  <h6>Name on Account:<span> ING </span></h6>
                </div>
                <div class="card-expiredate">
                  <h6>Account Number/IBAN:<span> GB8*** </span></h6>
                </div>
                <a href="javascript:void(0)" class="card-expiredate">
                  <i class="fa-solid fa-eye"></i>
                  <h5>Show details</h5>
                </a>
                <a href="javascript:void(0)" class="card-expiredate">
                  <img src="{{ asset('img/frontend/edit-tab.svg')}}" class="img-fluid" alt="edit">
                  <h5>Edit</h5>
                </a>
              </div>
            </div>
            <div class="addnext-address">
              <a data-bs-toggle="modal" href="#exampleModalToggle">ADD NEW Bank Account</a>
            </div>
          </div> --}}
        </div>
      </div>
      <div class="col-lg-8 gx-lg-2 gx-xl-4" style="display:none" id="basketDetailOrderReview">
        <div class="gallery-box addnew-address flex-column">
          @if(!empty($userMultipleAddress) && count($userMultipleAddress) > 0)
          @foreach($userMultipleAddress as $key=>$singleAddress)
          @if(!empty($singleAddress->basket) && count($singleAddress->basket) > 0)
          <div class="orderplace-list">
            <div class="orderplace-heading">
              @if($key == 0)
              <h2 class="ordr-review-head">Order Summary:</h2>
              @endif
              <div class="usershiping-details pe-0 pb-0" style="border-bottom: none;">
                <h2>Shipping to</h2>
                <p><strong>Name:</strong> {{ $singleAddress->contact_person }}</p>
                <p><strong>Street:</strong> {{ $singleAddress->address_line_1 }}</p>
                <p><strong>City: </strong>{{ $singleAddress->city }}</p>
                <p><strong>Phone number: </strong>{{ $singleAddress->country_code }} {{ $singleAddress->phone_number }}
                </p>
                <p><strong>Zip code: </strong>{{ $singleAddress->postal_code }}</p>
                <p> <strong> Country: </strong>{{ $singleAddress->country }}</p>
              </div>
            </div>
            <div class="confirm-orderlist summary-box">
              <img src="{{ asset('img/frontend/delivery-icon.svg')}}" class="img-fluid" alt="delivery">
              <div class="trap-vehicle">
                <h6>Courier name:<span></span></h6>
              </div>
              <div class="trap-vehicle">
                <h6>Shipping cost:<span></span></h6>
              </div>
              <div class="trap-vehicle">
                <h6>Delivery Date:<span></span></h6>
              </div>
            </div>
            @foreach($singleAddress->basket as $key => $basketProduct)
            @php
            $unitPrice = number_format($basketProduct->productsItems->price -
            ($basketProduct->productsItems->price
            * $basketProduct->productsItems->discount / 100), 2);
            @endphp
            <div class="add-lpty">
              <div class="confirm-orderlist chrloc-brand">
                <div class="brand-name">
                  @if($basketProduct->productsItems->productImage->count() > 0)
                  <img
                    src="{{ asset('storage/productMediaLibrary/' . $basketProduct->productsItems->productImage[0]['image_url']) }}"
                    class="img-fluid" alt="product">
                  @else
                  <img src="{{ asset('img/frontend/parod-1.png') }}" class="img-fluid"
                    alt="{{ $basketProduct->productsItems->product_name }}">
                  @endif
                  <h6>{{ $basketProduct->productsItems->product_name }}</h6>
                </div>
                <div class="cn-product">
                  <!--  <div class="pr-cotton">
                              <p>SKU#: 2544221563</p>
                              </div> -->
                  <div class="pr-cotton d-none d-md-block">
                    <p>{{ $basketProduct->productsItems->fabric_type }}</p>
                  </div>
                  <div class="pr-cotton">
                    <span>Price per unit </span>
                    <p> {{ get_currency_symbol($basketProduct->productsItems->currency) }} {{ $unitPrice }}/m </p>
                  </div>
                  <div class="pr-cotton">
                    <span>QTY</span>
                    <p id="qty-{{ $basketProduct->id }}">{{ $basketProduct->quantity }} m</p>
                  </div>
                  <div class="pr-cotton">
                    <span>Total price</span>
                    <h6>{{ get_currency_symbol($basketProduct->productsItems->currency) }} {{
                      number_format($basketProduct->amount, 2) }}
                    </h6>
                  </div>
                </div>
              </div>
            </div>
            @endforeach
          </div>
          @endif
          @endforeach
          @endif
        </div>
        <div class="gallery-box addnew-address flex-column">
          <div class="orderplace-list">
            <div class="orderplace-heading">
              <div class="usershiping-details pe-0 pb-0" style="border-bottom: none;">
                <h2>Billing Information:</h2>
                <p><strong>Company’s Tax or VAT number:</strong> {{$primaryBillingAddress->tax_vat_id ?? ''}}</p>
                <p><strong>Name of the company:</strong> {{$primaryBillingAddress->company_name ?? ''}}</p>
                <p><strong>Street: </strong>{{$primaryBillingAddress->address_line_1 ?? ''}}</p>
                <p><strong>City: </strong> {{$primaryBillingAddress->city ?? ''}}</p>
                <p><strong>Phone number: </strong>{{$primaryBillingAddress->country_code ?? ''}}
                  {{$primaryBillingAddress->phone_number ?? ''}}
                </p>
                <p> <strong> Zip code: </strong>{{$primaryBillingAddress->postal_code ?? ''}}</p>
                <p> <strong> Country: </strong>{{$primaryBillingAddress->country ?? ''}}</p>
              </div>
            </div>
            <h2 class="py-method mt-3 mb-3">Payment Method:</h2>
            <div class="ghtyu-gu confirm-orderlist">
              @if (!empty($defaltCard))
              <div class="payment-onwardlist white-bg py-2" data-card-id="{{ $defaltCard['id'] ?? '' }}"
                id="defalutCardId">
                <div class="paymentcard-image">
                  @if ($defaltCard['brand'] === 'visa')
                  <img src="{{ asset('img/frontend/visa.png') }}" class="img-fluid" alt="payment-card">
                  @elseif ($defaltCard['brand'] === 'amex')
                  <img src="{{ asset('img/frontend/payment-card.png') }}" class="img-fluid" alt="payment-card">
                  @elseif ($defaltCard['brand'] === 'mastercard')
                  <img src="{{ asset('img/frontend/master.png') }}" class="img-fluid" alt="payment-card">
                  @else
                  {{ $defaltCard['brand'] }}
                  @endif
                  <h6>{{ 'XXXX XXXX XXXX ' . $defaltCard['last4'] }}</h6>
                </div>
                <div class="card-expiredate">
                  <h6>Expires: <span>{{ str_pad($defaltCard['exp_month'], 2, '0', STR_PAD_LEFT) . '/' . substr($defaltCard['exp_year'], -2) }}</span></h6>
                </div>
              </div>
              @else
              <p>No card available.</p>
              @endif
            </div>

          </div>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="shp-shopping">
          <div class="sh-bg">
            <div class="basket-box">
              <div class="qun-total">
                <div class="qunaty-total">
                  <p>Quantity: </p>
                  <p>{{$totalQuantity}} m </p>
                </div>

                @php

                $totalAmountWithoutVat = $totalAmount - ($totalAmount * 0.20);
                $vatAmount = $totalAmount - $totalAmountWithoutVat;

                @endphp
                
                <div class="qunaty-total qunaty-sub-total">
                  <p>Subtotal: </p>
                  <p>£ {{number_format($totalAmountWithoutVat,2)}} </p>
                </div>
                <div class="qunaty-total">
                  <p>Tax (VAT 20%) </p>
                  <p>£ {{number_format($vatAmount,2)}}</p>
                </div>
               @php
                $routeValue = Route::currentRouteName();
                  $productMode = match ($routeValue) {
                  'frontend.basket.basketDetailBuyNow' => 'buy_now',
                  'frontend.basket.basketDetailSampleOrderNow' => 'sample',
                  default => 'basket',
                  };
              @endphp

              <input type="hidden" name="product_mode" id="product_mode" value="{{ $productMode }}">
                <hr>
                <div class="total-price">
                  <h2>Total:</h2>
                  <h2 id="totalPaymentAmount">£ {{number_format($totalAmount,2)}}</h2>
                  <input type="hidden" id="totalTradeAmount" value="{{$totalTradeAmount}}">
                </div>
              </div>
              <div class="go-basket">
                <a href="{{route('frontend.buyer.circularMarketPlace')}}" class="gobasket" id="goShoppingButton">Go back
                  to shopping</a>
                <a href="javascript:void(0);" id="continueBtnBasketDetails">Continue</a>
                <a href="javascript:void(0);" id="continueBtnShoppingInfo" style="display: none">Continue</a>
                <a href="javascript:void(0);" id="continueBtnPaymentInfo"
                  data-has-billing-address="{{ !empty($userDefaultBillingAddress) ? 'true' : 'false' }}"
                  style="display: none">Continue</a>
                <a href="javascript:void(0);" id="continueBtnOrderReview" style="display: none">Continue</a>
                {{-- {{$tab = request('tab');}}
                {{dd($tab);}}
                @if($tab = request('tab') === 'shipping')
                <a href="javascript:void(0);" id="continueButton">Continue</a>
                @else
                <a href="javascript:void(0);" id="continueButton">Continue</a>
                @else --}}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="loaded loderClass" style="display:none">
    <div id="loader-wrapper" style="visibility: visible;">
      <div id="loader"></div>
      <div class="loader-section section-left"></div>
      <div class="loader-section section-right"></div>
    </div>
  </div>
</section>
<section class="add-addresspopu dashboardpage">
  <div class="modal fade" id="nextAddressModal" aria-hidden="true" aria-labelledby="exampleModalToggleLabel"
    tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="product-modal">
        <div class="modal-content">
          <div class="modal-header">
            <div class="refund-heading">
              <img src="{{ asset('img/frontend/delivery-icon.svg')}}" class="img-fluid" alt="delivery">
              <h2 style="text-transform: capitalize;">Address Book</h2>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
              <img src="/img/frontend/close-cross.svg" alt="">
            </button>
          </div>
          <div class="response-message-address"></div>
          <div class="modal-body">
            <div class="addressbook-drtyu" id="editAddressPopup">
              @if(!empty($userMultipleAddress) && count($userMultipleAddress) > 0)
              @foreach($userMultipleAddress as $key=>$address)
              <div class="product-deliveryaddresspopup adddress-book" data-id={{$address->id}}>
                <div class="usershiping-details">
                  <p><strong>Name:</strong><span id='address-name-{{$address->id}}'>{{$address->contact_person}}</span></p>
                  <p><strong>Street:</strong><span id='address-street-{{$address->id}}'>{{$address->address_line_1}}</p>
                  <p><strong>City: </strong><span id='address-city-{{$address->id}}'>{{$address->city}}</p>
                  <p><strong>Phone number: </strong><span id='address-phone-{{$address->id}}'>{{$address->country_code}} {{$address->phone_number}}</p>
                  <p><strong>Zip code: </strong><span id='address-zip-{{$address->id}}'>{{$address->postal_code}}</p>
                  <p><strong>Country: </strong><span id='address-country-{{$address->id}}'>{{$address->country}}</p>
                </div>
                <div class="delet-addressedit">
                  <div class="edit-tab">
                    <img src="{{ asset('img/frontend/edit-tab.svg') }}" class="img-fluid edit-address change-address" alt="edit"
                      data-id="{{ $address->id }}" data-name="{{ $address->contact_person }}"
                      data-company-name="{{ $address->company_name }}"
                      data-address_line_1="{{ $address->address_line_1 }}"
                      data-address_line_2="{{ $address->address_line_2 }}" data-city="{{ $address->city }}"
                      data-zipcode="{{ $address->postal_code }}" data-country="{{ $address->country }}"
                      data-country-code="{{ $address->country_code }}" data-phone="{{ $address->phone_number }}">
                    <h6>Edit</h6>
                  </div>
                  <div class="edit-tab">
                    <img src="{{ asset('img/frontend/trash-icon.svg') }}" class="img-fluid delete-address" alt="delete"
                      data-id="{{ $address->id }}" data-is_primary="{{ $address->is_primary == 1 ? 'true' : 'false' }}">
                    <h6>Delete address</h6>
                  </div>
                </div>
              </div>
              @endforeach
              @endif
            </div>
            <div class="addnext-address">
              <a data-bs-toggle="modal" data-bs-target="#addAddressModal" data-bs-dismiss="modal">Add new address</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
{{-- Billing Addres List Model --}}
<section class="add-addresspopu dashboardpage">
  <div class="modal fade" id="billingAddressModal" aria-hidden="true" aria-labelledby="exampleModalToggleLabel"
    tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="product-modal">
        <div class="modal-content">
          <div class="modal-header">
            <div class="refund-heading">
              <img src="{{ asset('img/frontend/delivery-icon.svg')}}" class="img-fluid" alt="delivery">
              <h2 style="text-transform: capitalize;">Billing Address Book</h2>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
              <img src="https://procure.24livehost.com/img/frontend/close-cross.svg" alt="">
            </button>
          </div>
          <div class="response-message-address"></div>
          <div class="modal-body">
            <div class="addressbook-drtyu" id="editBillingAddressPopup">
              @if(!empty($userMultipleBillingAddress) && count($userMultipleBillingAddress) > 0)
              @foreach($userMultipleBillingAddress as $key=>$address)
              <div class="product-deliveryaddresspopup addressValue" data-id="{{ $address->id }}">
                <div class="usershiping-details">
                  <p class="addressName"><strong>Name:</strong> {{$address->contact_person}}</p>
                  <p class="addressStreet"><strong>Street:</strong> {{$address->address_line_1}}</p>
                  <p class="addressCity"><strong>City: </strong>{{$address->city}}</p>
                  <p class="addressPhone"><strong>Phone number: </strong>{{$address->country_code}}
                    {{$address->phone_number}}
                  </p>
                  <p class="addressZip"><strong>Zip code: </strong>{{$address->postal_code}}</p>
                  <p class="addressCountry"><strong>Country: </strong>{{$address->country}}</p>
                </div>
                <div class="delet-addressedit">
                  <div class="edit-tab">
                    <div class="edit-billing-address clickable" data-id="{{ $address->id }}"
                      data-name="{{ $address->contact_person }}" data-company-name="{{ $address->company_name }}"
                      data-address_line_1="{{ $address->address_line_1 }}"
                      data-address_line_2="{{ $address->address_line_2 }}" data-city="{{ $address->city }}"
                      data-zipcode="{{ $address->postal_code }}" data-country="{{ $address->country }}"
                      data-country-code="{{ $address->country_code }}" data-phone="{{ $address->phone_number }}"
                      data-table="billing_address" data-is_primary="{{ $address->is_primary == 1 ? 'true' : 'false' }}">
                      <img src="{{ asset('img/frontend/edit-tab.svg') }}" class="img-fluid" alt="edit">
                      <h6>Edit</h6>
                    </div>
                  </div>
                  <div class="edit-tab">
                    <a>
                      <div class="delete-billing-address clickable" data-id="{{ $address->id }}"
                        data-is_primary="{{ $address->is_primary == 1 ? 'true' : 'false' }}">
                        <img src="{{ asset('img/frontend/trash-icon.svg') }}" class="img-fluid" alt="delete">
                        <h6>Delete address</h6>
                      </div>
                    </a>
                  </div>
                </div>
              </div>
              @endforeach
              @else
              No billing address found
              @endif
            </div>
            <div class="addnext-address">
              <a data-bs-toggle="modal" data-bs-target="#addBillingAddressModal" data-bs-dismiss="modal">Add new billing
                address</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="addshiping-popup dashboardpage">
  <div class="modal fade" id="addAddressModal" aria-hidden="true" aria-labelledby="exampleModalToggleLabel"
    tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="product-modal">
        <div class="modal-content">
          <div class="modal-header">
            <div class="refund-heading">
              <img src="{{ asset('img/frontend/delivery-icon.svg')}}" class="img-fluid" alt="delivery">
              <h2>Add shipping address</h2>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
              <img src="{{ asset('img/frontend/close-cross.svg')}}" alt="">
            </button>
          </div>
          <div class="response-message"></div>
          <form id="addAddressForm">
            <div class="modal-body">
              <div class="setdeafult-checkbox">
                <div class="accept-condition">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="1" id="setAsDefault" name="setAsDefault">
                    <label for="setAsDefault">Set this as default</label>
                  </div>
                </div>
              </div>
              <div class="produc-type">
                <label for="contactPerson" class="form-label">Name of contact person</label>
                <input type="text" class="form-control" id="contactPerson" name="contactPerson"
                  placeholder="Name of contact person">
              </div>
              <div class="produc-type">
                <label for="companyName" class="form-label">Name of the company</label>
                <input type="text" class="form-control" id="companyName" name="companyName"
                  placeholder="Write name of shipping company">
              </div>
              <div class="produc-type">
                <label for="addressLine1" class="form-label">Shipping address</label>
                <input type="text" class="form-control" id="addressLine1" name="addressLine1"
                  placeholder="House or Building Number and Street Name">
                <input type="text" class="form-control" id="addressLine2" name="addressLine2"
                  placeholder="Area">
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="produc-type">
                    <label for="city" class="form-label">City</label>
                    <input type="text" class="form-control" id="city" name="city" placeholder="Name of the city">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="produc-type">
                    <label for="postalCode" class="form-label">Postal code</label>
                    <input type="text" class="form-control" id="postalCode" name="postalCode" placeholder="XXX XXX">
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="produc-type">
                    <label for="country" class="form-label">Country</label>
                    <div class="appearnc-arrow">
                      <select class="form-select" id="country" name="country">
                        <option value="" >Select your country</option>
                        @foreach ($countryList as $item)
                            <option value="{{ $item }}">{{ $item }}</option>
                        @endforeach
                        <!--<option value="United States">United States</option>
                        <option value="Canada">Canada</option>
                        <option value="United Kingdom">United Kingdom</option>-->
                      </select>
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <label for="">Phone</label>
                  <input id="phone" type="tel" class="form-control @error('phone') is-invalid @enderror" name="phone"
                    value="{{ old('phone') }}" placeholder="000 0000 000" autocomplete="phone" autofocus maxlength="15"
                    inputmode="numeric" pattern="[0-9]*">
                  <!-- Hidden input to store the country code -->
                  <input type="hidden" id="countryCode" name="countryCode" value="{{ old('countryCode') ?: '44' }}">
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <a href="#" class="cancel" data-bs-dismiss="modal">Cancel</a>
              <button type="submit" class="stck-ftr">ADD ADDRESS</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>


<section class="addshiping-popup dashboardpage">
  <div class="modal fade" id="addBillingAddressModal" aria-hidden="true" aria-labelledby="exampleModalToggleLabel"
    tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="product-modal">
        <div class="modal-content">
          <div class="modal-header">
            <div class="refund-heading">
              <img src="{{ asset('img/frontend/delivery-icon.svg')}}" class="img-fluid" alt="delivery">
              <h2>Add billing address</h2>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
              <img src="{{ asset('img/frontend/close-cross.svg')}}" alt="">
            </button>
          </div>
          <div class="response-message"></div>
          <form id="addBillingAddressForm">
            <div class="modal-body">
              <div class="setdeafult-checkbox post-codesystem">
                <div class="accept-condition">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="1" id="setAsDefault" name="setAsDefault">
                    <label for="setAsDefault">Set this as default</label>
                  </div>

                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="1" id="setAsShipping" name="setAsShipping">
                    <label for="setAsShipping">Same as shipping address</label>
                  </div>

                </div>
              </div>
              <div class="produc-type">
                <label for="contactPerson" class="form-label">Name</label>
                <input type="text" class="form-control" id="contactPerson" name="contactPerson"
                  placeholder="Name of contact person">
              </div>
              <div class="produc-type">
                <label for="companyName" class="form-label">Company Name</label>
                <input type="text" class="form-control" id="companyName" name="companyName"
                  placeholder="Write name of shipping company">
              </div>
              <div class="produc-type">
                <label for="addressLine1" class="form-label">Address</label>
                <input type="text" class="form-control" id="addressLine1" name="addressLine1"
                  placeholder="House or Building Number and Street Name">
                <input type="text" class="form-control" id="addressLine2" name="addressLine2"
                  placeholder="Area">
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="produc-type">
                    <label for="city" class="form-label">City</label>
                    <input type="text" class="form-control" id="city" name="city" placeholder="Name of the city">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="produc-type">
                    <label for="postalCode" class="form-label">Postal code</label>
                    <input type="text" class="form-control" id="postalCode" name="postalCode" placeholder="XXX XXX">
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="produc-type">
                    <label for="country" class="form-label">Country</label>
                    <div class="appearnc-arrow">
                      <select class="form-select" id="country" name="country">
                        <option value="" >Select your country</option>
                        @foreach ($countryList as $item)
                            <option value="{{ $item }}">{{ $item }}</option>
                        @endforeach
                        <!--<option value="United States">United States</option>
                        <option value="Canada">Canada</option>
                        <option value="United Kingdom">United Kingdom</option>-->
                      </select>
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <label for="">Phone</label>
                  <input id="phone1111" type="tel" class="form-control @error('phone') is-invalid @enderror"
                    name="phone" value="{{ old('phone') }}" placeholder="000 0000 000" autocomplete="phone" autofocus
                    maxlength="15" inputmode="numeric" pattern="[0-9]*">
                  <!-- Hidden input to store the country code -->
                  <input type="hidden" id="countryCodeAddBilling" name="countryCodeAddBilling" value="44">
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <a href="#" class="cancel" data-bs-dismiss="modal">Cancel</a>
              <button type="submit" class="stck-ftr">ADD ADDRESS</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="addshiping-popup dashboardpage">
  <div class="modal fade" id="editAddressModal" aria-hidden="true" aria-labelledby="editAddressLabel" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="product-modal">
        <div class="modal-content">
          <div class="modal-header">
            <div class="refund-heading">
              <img src="{{ asset('img/frontend/delivery-icon.svg') }}" class="img-fluid" alt="delivery">
              <h2>Edit Shipping Address</h2>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
              <img src="{{ asset('img/frontend/close-cross.svg') }}" alt="close">
            </button>
          </div>
          <div class="response-message"></div>
          <!-- Edit Address Form -->
          <form id="editAddressForm">
            <div class="modal-body">
              <!-- Hidden input for Address ID -->
              <input type="hidden" id="edit-address-id" name="id">
              <input type="hidden" value="address" name="table">
              <!-- Contact Person -->
              <div class="produc-type">
                <label for="edit-contact-person" class="form-label">Name of Contact Person</label>
                <input type="text" class="form-control" id="edit-contact-person" name="contactPerson"
                  placeholder="Name of contact person" required>
              </div>
              <!-- Company name -->
              <div class="produc-type">
                <label for="edit-company-name" class="form-label">Name of the Company</label>
                <input type="text" class="form-control" id="edit-company-name" name="companyName"
                  placeholder="Name of the company" required>
              </div>
              <!-- Street Address -->
              <div class="produc-type">
                <label for="edit-street-address" class="form-label">Shipping Address</label>
                <input type="text" class="form-control" id="address_line_1" name="address_line_1"
                  placeholder="House or Building Number and Street Name" required>
                <input type="text" class="form-control" id="address_line_2" name="address_line_2"
                  placeholder="Area">
              </div>
              <!-- City and Postal Code -->
              <div class="row">
                <div class="col-md-6">
                  <div class="produc-type">
                    <label for="edit-city" class="form-label">City</label>
                    <input type="text" class="form-control" id="edit-city" name="city" placeholder="Name of the city"
                      required>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="produc-type">
                    <label for="edit-zipcode" class="form-label">Postal Code</label>
                    <input type="text" class="form-control" id="edit-zipcode" name="postal_code" placeholder="XXX XXX"
                      required>
                  </div>
                </div>
              </div>
              <!-- Country and Phone -->
              <div class="row">
                <div class="col-md-6">
                  <div class="produc-type">
                    <label for="edit-country" class="form-label">Country</label>
                    <div class="appearnc-arrow">
                     <select class="form-select" id="edit-country" name="country" required>
                        <option value="">Select your country</option>
                        <!--<option value="United States">United States</option>
                        <option value="Canada">Canada</option>
                        <option value="United Kingdom">United Kingdom</option>-->
                        @foreach ($countryList as $item)
                            <option value="{{ $item }}">{{ $item }}</option>
                        @endforeach
                      </select>

                      {{-- html()->select('country', $countryList)
                                            ->id('edit-country')
                                            ->class('form-select')
                                            ->placeholder(__('Select your country'))
                                            ->attribute('maxlength', 191) --}}
                    </div>
                  </div>
                </div>
                {{--
                <div class="col-md-6">
                  <div class="produc-type">
                    <label for="edit-phone" class="form-label">Phone</label>
                    <input type="tel" class="form-control" id="edit-phone" name="phone" placeholder="000 0000 000"
                      maxlength="15" inputmode="numeric" pattern="[0-9]*" required>
                    <input type="hidden" id="countryCode" name="countryCode" value="{{ old('countryCode') ?: '44' }}">
                  </div>
                </div>
                --}}
                <div class="col-md-6">
                  <label for="">Phone</label>
                  <input id="phone11" type="tel" class="form-control @error('phone') is-invalid @enderror" name="phone"
                    value="{{ old('phone') }}" placeholder="000 0000 000" autocomplete="phone" autofocus maxlength="15"
                    inputmode="numeric" pattern="[0-9]*">
                  <!-- Hidden input to store the country code -->
                  <input type="hidden" id="billingcountryCode" name="countryCode"
                    value="">
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <a href="#" class="cancel" data-bs-dismiss="modal">Cancel</a>
              <button type="submit" class="stck-ftr">Save Changes</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="addshiping-popup dashboardpage">
  <div class="modal fade" id="editBillingAddressModal" aria-hidden="true" aria-labelledby="editAddressLabel"
    tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="product-modal">
        <div class="modal-content">
          <div class="modal-header">
            <div class="refund-heading">
              <img src="{{ asset('img/frontend/delivery-icon.svg') }}" class="img-fluid" alt="delivery">
              <h2>Edit Billing Address</h2>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
              <img src="{{ asset('img/frontend/close-cross.svg') }}" alt="close">
            </button>
          </div>
          <div class="response-message"></div>
          <!-- Edit Address Form -->
          <form id="editBillingAddressForm">
            <div class="modal-body">
              <!-- Hidden input for Address ID -->
              <input type="hidden" id="edit-billing-address-id" name="id">
              <div class="setdeafult-checkbox">
                <div class="accept-condition">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="1" id="setAsDefaultBilling"
                      name="setAsDefault">
                    <label for="setAsDefault">Set this as default</label>
                  </div>
                </div>
              </div>
              <!-- Contact Person -->
              <div class="produc-type">
                <label for="edit-contact-person1" class="form-label">Name</label>
                <input type="text" class="form-control" id="edit-billing-contact-person" name="contactPerson"
                  placeholder="Name of contact person" required>
              </div>
              <!-- Company name -->
              <div class="produc-type">
                <label for="edit-company-name1" class="form-label">Company Name</label>
                <input type="text" class="form-control" id="edit-billing-company-name" name="companyName"
                  placeholder="Name of the company" required>
              </div>
              <!-- Street Address -->
              <div class="produc-type">
                <label for="edit-street-address" class="form-label">Address</label>
                <input type="text" class="form-control" id="billing_address_line_1" name="address_line_1"
                  placeholder="House or Building Number and Street Name" required>
                <input type="text" class="form-control" id="billing_address_line_2" name="address_line_2"
                  placeholder="Area">
              </div>
              <!-- City and Postal Code -->
              <div class="row">
                <div class="col-md-6">
                  <div class="produc-type">
                    <label for="edit-city" class="form-label">City</label>
                    <input type="text" class="form-control" id="edit-billing-city" name="city"
                      placeholder="Name of the city" required>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="produc-type">
                    <label for="edit-zipcode" class="form-label">Postal Code</label>
                    <input type="text" class="form-control" id="edit-billing-zipcode" name="postal_code"
                      placeholder="XXX XXX" required>
                  </div>
                </div>
              </div>
              <!-- Country and Phone -->
              <div class="row">
                <div class="col-md-6">
                  <div class="produc-type">
                    <label for="edit-billing-country" class="form-label">Country</label>
                    <div class="appearnc-arrow">
                      <select class="form-select" id="edit-billing-country" name="country" required>
                        <option value="" >Select your country</option>
                        @foreach ($countryList as $item)
                            <option value="{{ $item }}">{{ $item }}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <label for="">Phone</label>
                  <input id="phone111" type="tel" class="form-control @error('phone') is-invalid @enderror" name="phone"
                    value="{{ old('phone') }}" placeholder="000 0000 000" autocomplete="phone" autofocus maxlength="15"
                    inputmode="numeric" pattern="[0-9]*">
                  <!-- Hidden input to store the country code -->
                  <input type="hidden" id="countryCode1" name="countryCode" value="{{ old('countryCode') ?: '44' }}">
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <a href="#" class="cancel" data-bs-dismiss="modal">Cancel</a>
              <button type="submit" class="stck-ftr">Save Changes</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <div class="loaded loderClass" style="display:none">
    <div id="loader-wrapper" style="visibility: visible;">
      <div id="loader"></div>
      <div class="loader-section section-left"></div>
      <div class="loader-section section-right"></div>
    </div>
  </div>
</section>


{{-- pop up for delete the billing Address --}}
<section class="removal-product dashboardpage">
  <div class="modal fade" id="deleteBillingAddressModal" aria-hidden="true" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-body">
          <h2>Confirm Removal</h2>
          <p>Are you sure you want to remove the Address?</p>
          <p>This action cannot be undone.</p>
          <div class="login-ss">
            <a href="#" class="log confirm-delete" data-id="" data-bs-dismiss="modal">
              <img src="{{ asset('img/frontend/dlt-image.svg')}}" class="img-fluid" alt="delete">Confirm
            </a>
            <a href="#" class="sign" data-bs-dismiss="modal">Cancel</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- Delete Shipping Address Modal -->
{{-- Delete Shipping Address Modal --}}
<section class="removal-product dashboardpage">
  <div class="modal fade" id="deleteShippingAddressModal" aria-hidden="true" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-body">
          <h2>Confirm Removal</h2>
          <p>Are you sure you want to remove this address?</p>
          <p>This action cannot be undone.</p>
          <div class="login-ss">
            <!-- Confirm Delete Button -->
            <a href="#" class="log confirm-delete-shipping" data-id="" data-bs-dismiss="modal">
              <img src="{{ asset('img/frontend/dlt-image.svg') }}" class="img-fluid" alt="delete">Confirm
            </a>
            <!-- Cancel Button -->
            <a href="#" class="sign" data-bs-dismiss="modal">Cancel</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<section class="add-addresspopu dashboardpage">
  <div class="modal fade" id="cardDetailsModal" aria-hidden="true" aria-labelledby="exampleModalToggleLabel"
    tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="product-modal">
        <div class="modal-content">
          <div class="modal-header">
            <div class="refund-heading">
              <h2 style="text-transform: capitalize;">Payment Details</h2>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
              <img src="https://procure.24livehost.com/img/frontend/close-cross.svg" alt="">
            </button>
          </div>
          <div class="response-message-address"></div>
          <div class="modal-body">

            <div class="row justify-content-center">
              <div class="col-md-12">
                <div class="hedddingpop">
                  <h2> <b>Add CARD details</b></h2>
                </div>
                <div class="userpersonal-changepassword mt-3">
                  <div class="payment-heading">
                    <h2>Add payment method</h2>
                  </div>
                  <div class="userpaymentmethoda">
                    <div class="card-image">
                      <div class="samplecard">
                        <img src="{{ asset('img/frontend/credit-card.png')}}" class="img-fluid" alt="card">
                      </div>
                    </div>
                    <form id="card-form">
                      <div class="card-detailsbox">
                        <div class="produc-type">
                          <label for="card-number" class="form-label">Card number </label>
                          <div id="card-number" class="form-control"></div>
                        </div>
                        <div class="cardcv-expire">
                          <div class="produc-type">
                            <label for="card-expiry" class="form-label">Expiry </label>
                            <div id="card-expiry" class="form-control"></div>
                          </div>
                          <div class="produc-type">
                            <label for="card-cvc" class="form-label">CVV </label>
                            <div id="card-cvc" class="form-control"></div>
                          </div>
                        </div>
                      </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="savechanges-userprofile">
              <a href="#" class="cancel">Cancel</a>
              <button type="submit" class="addpayment addcardpop">Add Card</button>
            </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<style>

  .dropHighLight {
    background-color: rgb(22, 42, 38);
    border: 2px dashed #fff;
    color: #fff !important;
    transition: all 0.3s ease-in-out;
    box-shadow: 0 0 15px rgba(255, 255, 255, 0.5);
    animation: pulse 1s infinite alternate;
}

@keyframes pulse {
    0% {
        transform: scale(1);
        box-shadow: 0 0 10px rgba(255, 255, 255, 0.3);
    }
    100% {
        transform: scale(1.05);
        box-shadow: 0 0 20px rgba(255, 255, 255, 0.6);
    }
}
</style>
<script>
$(document).ready(function () {
    $('.shopingIcon').hide();
    let draggedParentId = null;

    $(".product").on("dragstart", function (event) {
        event.originalEvent.dataTransfer.setData("product-id", $(this).data("product-id"));
        let sourceDiv = $(this).closest('.add-lpty');
        draggedParentId = $(this).closest('.gallery-box').data("id");

        if (sourceDiv.length) {
            sourceDiv.find('.menuicon-tab').hide();
        }

        $(this).parents('.addressValue').siblings().find('.dropzone').addClass('dropHighLight');

        $(this).addClass('dragging');
    });

    $(".product").on("dragend", function () {
        let sourceDiv = $(this).closest('.add-lpty');
        if (sourceDiv.length) {
            sourceDiv.find('.menuicon-tab').show(); // Show menuicon-tab back after drag ends
        }
        $('.dropzone').removeClass('dropHighLight');
        // Remove visual dragging effect
        $(this).removeClass('dragging');

    });

    $(".dropzone").on("dragover", function (event) {
        event.preventDefault();

       let dropParentId = $(this).closest('.gallery-box').data("id");

       if (draggedParentId === dropParentId) {
            event.originalEvent.dataTransfer.dropEffect = "none";
            $(this).removeClass("drag-over");
            $(this).closest('.dropzone').removeClass('dropHighLight');

        } else {
            event.originalEvent.dataTransfer.dropEffect = "move";
            $(this).addClass("drag-over");
        }
    });

    $(".dropzone").on("dragleave", function () {
        $(this).removeClass("drag-over");
    });

    $(".dropzone").on("drop", function (event) {
        event.preventDefault();
        $(this).removeClass("drag-over");

        let productId = event.originalEvent.dataTransfer.getData("product-id");
        let addressId = $(this).data("address-id");

        // Move product visually
        let product = $(".product[data-product-id='" + productId + "']");
        $(this).append(product);

        // Hide "Move Product In Here" text
        let moveText = $(this).find('.dropzone-text');
        if (moveText.length) {
            moveText.text(''); // Clear text on successful drop
        }

        // Show menuicon-tab in destination div
        let destinationDiv = $(this).closest('.add-lpty');
        if (destinationDiv.length) {
            destinationDiv.find('.menuicon-tab').show();
        }
        $('.dropzone').removeClass('dropHighLight');

        // Update product address in the database
        updateProductAddress(productId, addressId);
    });

    var telPhone = document.querySelector("#phone");

    var iti= window.intlTelInput(telPhone,({
        initialCountry: "gb", // Set default country
        separateDialCode: true,
        containerClass:"phoneClass",
        loadUtilsOnInit: true,
    }));

    $('#phone').on('countrychange', function() {
        let countryCode = iti.getSelectedCountryData().dialCode;
        $('#countryCode').val(countryCode);
    });


    var telPhone11 = document.querySelector("#phone11");
    var iti11= window.intlTelInput(telPhone11,({
        initialCountry: "gb", // Set default country
        separateDialCode: true,
        containerClass:"phoneClass",
        loadUtilsOnInit: true,
    }));

    $('#phone11').on('countrychange', function() {
        let countryCode = iti11.getSelectedCountryData().dialCode;
        $('#billingcountryCode').val(countryCode);
    });

    var itiBillingEdit;

    var telPhoneEdit = document.querySelector("#phone111");
        itiBillingEdit= window.intlTelInput(telPhoneEdit,({
        initialCountry: "gb", // Set default country
        separateDialCode: true,
        containerClass:"phoneClass",
        loadUtilsOnInit: true,
    }));

    $('#phone111').on('countrychange', function() {
        let countryCode = itiBillingEdit.getSelectedCountryData().dialCode;
        $('#countryCode1').val(countryCode);
    });

    $('#phone1111').on('countrychange', function() {
        let countryCode = iti.getSelectedCountryData().dialCode;
        $('#billingcountryCode').val(countryCode);
    });

    $('#phone1111').on('countrychange', function() {
        let countryCode = iti.getSelectedCountryData().dialCode;
        $('#billingcountryCode').val(countryCode);
    });

    /********Billing add Phone********/

    var telPhoneAddBilling = document.querySelector("#phone1111");

    var itiAddBilling= window.intlTelInput(telPhoneAddBilling,({
        initialCountry: "gb", // Set default country
        separateDialCode: true,
        containerClass:"phoneClass",
        loadUtilsOnInit: true,
    }));

    $('#phone1111').on('countrychange', function() {
        let countryCode = itiAddBilling.getSelectedCountryData().dialCode;
        $('#countryCodeAddBilling').val(countryCode);
    });
    /********Add Biiling Phone End*****/

    $('#addAddressModal').on('hidden.bs.modal', function () {
        $('#addAddressForm')[0].reset();
        $('#addAddressForm').validate().resetForm();
        $('#addAddressForm .form-control').removeClass('is-invalid');
    });

    $('#addBillingAddressModal').on('hidden.bs.modal', function () {
        $('#addBillingAddressForm')[0].reset();
        $('#addBillingAddressForm').validate().resetForm();
        $('#addBillingAddressForm .form-control').removeClass('is-invalid');
    });

    // Initialize jQuery validation
    $("#addAddressForm").validate({
    rules: {
    contactPerson: {
        required: true,
        minlength: 3
    },
    companyName: {
        required: true,
        minlength: 2
    },
    addressLine1: {
        required: true
    },
    city: {
        required: true
    },
    postalCode: {
        required: true,
        minlength: 5,
        maxlength: 10
    },
    country: {
        required: true
    },
    phone: {
        required: true,
        minlength: 8,
        maxlength: 16,
        digits: true,
    },
    },
    messages: {
    contactPerson: {
        required: "Please enter the name of the contact person.",
        minlength: "The name must be at least 3 characters long."
    },
    companyName: {
        required: "Please enter the name of the company.",
        minlength: "The company name must be at least 2 characters long."
    },
    addressLine1: {
        required: "Please enter the shipping address."
    },
    city: {
        required: "Please enter the city name."
    },
    postalCode: {
        required: "Please enter the postal code.",
        minlength: "The postal code must be at least 5 characters.",
        maxlength: "The postal code must not exceed 10 characters."
    },
    country: {
        required: "Please select a country."
    },
    phone: {
        required: "Please enter phone number.",
        minlength: "The phone number must be at least 8 digits long",
        maxlength: "The phone number cannot be more than 16 digits long",
        digits: "Please enter only digits",
    }
    },
    submitHandler: function (form) {
    // Form is valid, perform AJAX submission
    const formData = $(form).serialize(); // Serialize form data
    const baseURL = "{{ url('/') }}";
    $("button[type='submit']").prop("disabled", true);
    $.ajax({
        url: "{{ route('frontend.basket.addAddress') }}",
        type: 'POST',
        data: formData,
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        beforeSend: function () {
            $(".loderClass").show();
        },
        complete: function () {
            //$(".loderClass").hide();
            $("button[type='submit']").prop("disabled", false);
            },
        success: function (response) {
            if (response.success) {
                $('#addAddressModal').modal('hide');
                $(".response-message").html("");
                toastr.success("The address has been added successfully!");

                //$('#addnewaddress').find('a').attr('href','#addAddressModal');

                $(".loader").show();
                setTimeout(() => {
                location.reload();
                }, 1000);

                const newAddressHTML = `
                <div class="gallery-box addnew-address addressValue" data-id = "${response.data.id}">
                <div class="orderplace-list">
                    <div class="orderplace-heading">
                    <h2>Shipping to</h2>
                    <div class="usershiping-details" style="border-bottom: none;">
                        <p class ="addressName"><strong>Name:</strong> ${response.data.contact_person}</p>
                        <p class ="addressStreet"><strong>Street:</strong> ${response.data.address_line_1}</p>
                        <p class ="addressCity"><strong>City: </strong>${response.data.city}</p>
                        <p class ="addressPhone"><strong>Phone number: </strong>${response.data.country_code} ${response.data.phone_number}</p>
                        <p class ="addressZip"><strong>Zip code: </strong>${response.data.postal_code}</p>
                        <p class ="addressCountry"><strong>Country: </strong>${response.data.country}</p>
                    </div>

                    <h3 class="img-fluid edit-address change-address" alt="edit" data-id="${response.data.id}"
                    data-name="${response.data.contact_person}"
                    data-company-name="${response.data.company_name}"
                    data-address_line_1="${response.data.address_line_1}"
                    data-address_line_2="${response.data.address_line_2}"
                    data-city="${response.data.city}"
                    data-zipcode="${response.data.postal_code}"
                    data-country="${response.data.country}"
                    data-country-code="${response.data.country_code}"
                    data-phone="${response.data.phone_number}" data-table="address">
                        <img src="{{ url('img/frontend/adress-book-2.svg') }}"  class="img-fluid" alt="address">
                        Change Address
                    </h3>
                    </div>

                    <div class="confirm-orderlist summary-box">
                    <img src="{{ url('img/frontend/delivery-icon.svg') }}" class="img-fluid" alt="delivery">
                    <div class="trap-vehicle">
                        <h6>Courier Name:<span></span></h6>
                    </div>
                    <div class="trap-vehicle">
                        <h6>Shipping cost:<span></span></h6>
                    </div>
                    <div class="trap-vehicle">
                        <h6>Delivery Date:<span></span></h6>
                    </div>
                    </div>
                </div>
                </div>
            `;

                const newAddressHTMLInPopUp = `
            <div class="product-deliveryaddresspopup adddress-book" data-id='${response.data.id}'>
                <div class="usershiping-details">
                    <p><strong>Name:</strong><span id='address-name-${response.data.id}'>${response.data.contact_person}</span></p>
                    <p><strong>Street:</strong><span id='address-street-${response.data.id}'>${response.data.address_line_1}</p>
                    <p><strong>City: </strong><span id='address-city-${response.data.id}'>${response.data.city}</p>
                    <p><strong>Phone number: </strong><span id='address-phone-${response.data.id}'>${response.data.country_code} ${response.data.phone_number}</p>
                    <p><strong>Zip code: </strong><span id='address-zip-${response.data.id}'>${response.data.postal_code}</p>
                    <p><strong>Country: </strong><span id='address-country-${response.data.id}'>${response.data.country}</p>
                </div>
                <div class="delet-addressedit">
                    <div class="edit-tab">
                        <img src="{{ url('img/frontend/edit-tab.svg') }}"
                            class="img-fluid edit-address change-address"
                            alt="edit"
                            data-id="${response.data.id}"
                            data-name="${response.data.contact_person}"
                            data-company-name="${response.data.company_name}"
                            data-address_line_1="${response.data.address_line_1}"
                            data-address_line_2="${response.data.address_line_2}"
                            data-city="${response.data.city}"
                            data-zipcode="${response.data.postal_code}"
                            data-country="${response.data.country}"
                            data-country-code="${response.data.country_code}"
                            data-is_primary="${response.data.is_primary}"
                            data-phone="${response.data.phone_number}">
                        <h6>Edit</h6>
                    </div>
                    <div class="edit-tab">
                    <img src="{{ asset('img/frontend/trash-icon.svg') }}" class="img-fluid delete-address" alt="delete"
                        data-id="${response.data.id }" data-is_primary="${response.data.is_primary }">
                    <h6>Delete address</h6>
                    </div>
                </div>
                </div>`;
                $("#editAddressPopup").append(newAddressHTMLInPopUp);
            $(".address-container").append(newAddressHTML);
            $("#addnewaddress").appendTo(".address-container");


            // Enable the continue button dynamically if an address is now present
            if ($(".gallery-box.addnew-address.addressValue").length > 0) {
                $("#continueBtnShoppingInfo").prop("disabled", false);
            }

            } else {
                $(".response-message").html(`
                    <div class="alert alert-danger">
                        Failed to add address. Please try again.
                    </div>
                `);
            }
        },
        error: function () {
            $(".response-message").html(`
                <div class="alert alert-danger">
                    An error occurred while adding the address. Please try again later.
                </div>
            `);
        },
    });
    }
    });

    $(document).on("click", ".edit-address", function () {
        // Fetch data from the button

        const addressId = $(this).attr("data-id");
        const name = $(this).attr("data-name");
        const companyName = $(this).attr("data-company-name");
        const address_line_1 = $(this).attr("data-address_line_1");
        const address_line_2 = $(this).attr("data-address_line_2");
        const city = $(this).attr("data-city");
        const zipcode = $(this).attr("data-zipcode");
        const country = $(this).attr("data-country");
        const countryCode = $(this).attr("data-country-code");
        const phone = $(this).attr("data-phone");
        const table = $(this).attr("data-table");

        // Populate the fields
        $("#edit-address-id").val(addressId);
        $("#edit-contact-person").val(name);
        $("#edit-company-name").val(companyName);
        $("#address_line_1").val(address_line_1);
        $("#address_line_2").val(address_line_2);
        $("#edit-city").val(city);
        $("#edit-zipcode").val(zipcode);
        $("#edit-country").val(country);
        $("#edit-country-code").val(countryCode);
        $("#phone11").val(phone);
        $("#billingcountryCode").val(countryCode);

        document.querySelectorAll('.iti__country').forEach(function(country) {
            //alert('test',countryCode);
            let dialCode = country.getAttribute("data-dial-code");
            let countryCodeName = country.getAttribute("data-country-code");
            if (dialCode == countryCode) {
                iti11.setCountry(countryCodeName);
            }
        });

        // Show the modal
        $("#editAddressModal").modal("show");
    });

    function updateProductAddress(productId, addressId) {
     fetch("{{ route('frontend.basket.updateBasketAddress') }}", {
         method: 'POST',
         headers: {
             'Content-Type': 'application/json',
             'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
         },
         body: JSON.stringify({ product_id: productId, address_id: addressId })
     })
         .then(response => response.json())
         .then(data => {
             if (data.success) {
                 //alert('Product address updated successfully!');
             } else {
                 //alert('Failed to update product address.');
             }
         })
         .catch(error => {
             console.error('Error:', error);
             alert('An error occurred while updating the product address.');
         });
    }

     // Disable continue button if no addresses exist
    if ($(".gallery-box.addnew-address.addressValue").length === 0) {
        $("#continueBtnShoppingInfo").prop("disabled", true);
    }

    if ($(".gallery-box.addnew-address.addressValue").length > 0) {
        $("#continueBtnShoppingInfo").prop("disabled", false);
    }

     // Initialize jQuery validation for billing asddress
    $("#addBillingAddressForm").validate({
            rules: {
            contactPerson: {
                required: true,
                minlength: 3
            },
            companyName: {
                required: true,
                minlength: 2
            },
            addressLine1: {
                required: true
            },
            city: {
                required: true
            },
            postalCode: {
                required: true,
                minlength: 5,
                maxlength: 10
            },
            country: {
                required: true
            },
            phone: {
                required: true,
                minlength: 8,
                maxlength: 16,
                digits: true,
            },
            },
            messages: {
            contactPerson: {
                required: "Please enter the name of the contact person.",
                minlength: "The name must be at least 3 characters long."
            },
            companyName: {
                required: "Please enter the name of the company.",
                minlength: "The company name must be at least 2 characters long."
            },
            addressLine1: {
                required: "Please enter the shipping address."
            },
            city: {
                required: "Please enter the city name."
            },
            postalCode: {
                required: "Please enter the postal code.",
                minlength: "The postal code must be at least 5 characters.",
                maxlength: "The postal code must not exceed 10 characters."
            },
            country: {
                required: "Please select a country."
            },
            phone: {
                required: "Please enter phone number.",
                minlength: "The phone number must be at least 8 digits long",
                maxlength: "The phone number cannot be more than 16 digits long",
                digits: "Please enter only digits",
            }
            },
            submitHandler: function (form) {
            // Form is valid, perform AJAX submission
            const formData = $(form).serialize(); // Serialize form data
            const baseURL = "{{ url('/') }}";
            $("button[type='submit']").prop("disabled", true);
            $.ajax({
                url: "{{ route('frontend.basket.addBillingAddress') }}",
                type: 'POST',
                data: formData,
                headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function () {
                    $(".loderClass").show();
                },
                complete: function () {
                    $(".loderClass").hide();
                    $("button[type='submit']").prop("disabled", false);
                    },
                success: function (response) {
                    if (response.success) {
                        $('#addBillingAddressModal').modal('hide');
                        $(".response-message").html("");
                        toastr.success("The address has been added successfully!");


                        const newAddressHTML = `
                            <p><strong>Company's Tax or VAT number:</strong> ${response.data.tax_vat_id ? response.data.tax_vat_id : ""}</p>
                            <p><strong>Name of the company:</strong> ${response.data.company_name}</p>
                            <p><strong>Street:</strong> ${response.data.address_line_1}</p>
                            <p><strong>City: </strong>${response.data.city}</p>
                            <p><strong>Phone number: </strong> ${response.data.country_code} ${response.data.phone_number}</p>
                            <p><strong>Zip code: </strong>${response.data.postal_code}</p>
                            <p> <strong> Country: </strong>${response.data.country}</p>
                        `;

                        const newAddressHTMLInPopUp = `
                            <div class="product-deliveryaddresspopup addressValue" data-id="${response.data.id}">
                                <div class="usershiping-details">
                                    <p class="addressName"><strong>Name:</strong> ${response.data.contact_person}</p>
                                    <p class="addressStreet"><strong>Street:</strong> ${response.data.address_line_1}</p>
                                    <p class="addressCity"><strong>City: </strong>${response.data.city}</p>
                                    <p class="addressPhone"><strong>Phone number: </strong>${response.data.country_code} ${response.data.phone_number}</p>
                                    <p class="addressZip"><strong>Zip code: </strong>${response.data.postal_code}</p>
                                    <p class="addressCountry"><strong>Country: </strong>${response.data.country}</p>

                                </div>
                                <div class="delet-addressedit">
                                    <div class="edit-tab">
                                        <img src="{{ url('img/frontend/edit-tab.svg') }}"
                                            class="img-fluid edit-billing-address"
                                            alt="edit"
                                            data-id="${response.data.id}"
                                            data-name="${response.data.contact_person}"
                                            data-company-name="${response.data.company_name}"
                                            data-address_line_1="${response.data.address_line_1}"
                                            data-address_line_2="${response.data.address_line_2}"
                                            data-city="${response.data.city}"
                                            data-zipcode="${response.data.postal_code}"
                                            data-country="${response.data.country}"
                                            data-country-code="${response.data.country_code}"
                                            data-is_primary="${response.data.is_primary}"
                                            data-phone="${response.data.phone_number}">
                                        <h6>Edit</h6>
                                    </div>
                                    <div class="edit-tab">
                                        <img src="{{ asset('img/frontend/trash-icon.svg') }}" class="img-fluid delete-billing-address" alt="delete"
                                            data-id="${response.data.id}" data-is_primary="${response.data.is_primary}">
                                        <h6>Delete address</h6>
                                    </div>
                                </div>
                            </div>`;

                        // If no address exists, remove the "No billing address found" message
                        if ($("#editBillingAddressPopup").children().length === 0) {
                            $("#editBillingAddressPopup").html(newAddressHTMLInPopUp);
                        } else {
                            $("#editBillingAddressPopup").append(newAddressHTMLInPopUp);
                        }

                        $("#billingAddressTrigger")
                        .attr("href", "#billingAddressModal")
                        .attr("data-bs-toggle", "modal");

                        $("#continueBtnPaymentInfo").data('has-billing-address', true);

                        if (response.data.is_primary === '1' || response.data.is_primary === true) {
                            $(".usershiping-details-billing").html(newAddressHTML);
                        }

                        // Optionally, scroll to the new address
                        $('html, body').animate({
                            scrollTop: $('#editBillingAddressPopup').offset().top
                        }, 500);
                    } else {
                        $(".response-message").html(`
                            <div class="alert alert-danger">
                                Failed to add address. Please try again.
                            </div>
                        `);
                    }
                },
                error: function () {
                    $(".response-message").html(`
                        <div class="alert alert-danger">
                            An error occurred while adding the address. Please try again later.
                        </div>
                    `);
                },
            });
            }
    });

    $(document).on("click", ".edit-billing-address", function () {
     // Fetch data from the button
        const addressId = $(this).data("id");
        const name = $(this).data("name");
        const companyName = $(this).data("company-name");
        const address_line_1 = $(this).data("address_line_1");
        const address_line_2 = $(this).data("address_line_2");
        const city = $(this).data("city");
        const zipcode = $(this).data("zipcode");
        const country = $(this).data("country");
        const countryCode = $(this).data("country-code");
        const phone = $(this).data("phone");
        const table = $(this).data("table");
        const is_primary = $(this).data("is_primary");

        document.querySelectorAll('.iti__country').forEach(function(country) {
            //alert('test',countryCode);
                let dialCode = country.getAttribute("data-dial-code");
                let countryCodeName = country.getAttribute("data-country-code");
                if (dialCode == countryCode) {
                    itiBillingEdit.setCountry(countryCodeName);
                }
        });

        // Populate the fields
        $("#edit-billing-address-id").val(addressId);
        $("#edit-billing-contact-person").val(name);
        $("#edit-billing-company-name").val(companyName);
        $("#billing_address_line_1").val(address_line_1);
        $("#billing_address_line_2").val(address_line_2);
        $("#edit-billing-city").val(city);
        $("#edit-billing-zipcode").val(zipcode);
        $("#edit-billing-country").val(country);
        $("#edit-billing-country-code").val(countryCode);
        $("#phone111").val(phone);
        $("#countryCode1").val(countryCode);

        if (is_primary === 1 || is_primary === '1') {
        $("#setAsDefaultBilling").prop("checked", true);
        } else {
        $("#setAsDefaultBilling").prop("checked", false);
        }

        // Show the modal
        $("#editBillingAddressModal").modal("show");
    });

    $('#editAddressModal').on('hidden.bs.modal', function () {
        $('#editAddressForm')[0].reset();
        $('#editAddressForm').validate().resetForm();
        $('#editAddressForm .form-control').removeClass('is-invalid');
    });

    $('#editBillingAddressModal').on('hidden.bs.modal', function () {
        $('#editBillingAddressForm')[0].reset();
        $('#editBillingAddressForm').validate().resetForm();
        $('#editBillingAddressForm .form-control').removeClass('is-invalid');
    });

    // Open the delete address modal for shipping address
    $(document).on("click", ".delete-address", function (e) {
        const addressId = $(this).data("id"); // Get the address ID
        const isPrimaryAddress = $(this).data("is_primary"); // Check if primary

        // Prevent modal from opening if the address is primary
        if (isPrimaryAddress === '1' || isPrimaryAddress === true) {
            e.preventDefault();
            toastr.error("You cannot delete the primary address.");
            $("#deleteShippingAddressModal").modal("hide"); // Force close modal
            return false;
        }

        // Update the confirm button with the addressId
        $(".confirm-delete-shipping").data("id", addressId);

        // Open the delete confirmation modal
        $("#deleteShippingAddressModal").modal("show");
    });

    // Handle the actual delete request when confirm button is clicked
    $(document).on("click", ".confirm-delete-shipping", function () {
        const addressId = $(this).data("id"); // Get the address ID from the modal button

        $.ajax({
            url: "{{ route('frontend.basket.deleteAddress') }}",
            type: "POST",
            data: {
                id: addressId,
                _token: $('meta[name="csrf-token"]').attr("content"), // CSRF token
            },
            success: function (response) {
                if (response.success) {
                    toastr.success("Address deleted successfully!");

                    // Remove the address element from the DOM
                    $(`.delete-address[data-id="${addressId}"]`)
                        .closest(".product-deliveryaddresspopup")
                        .remove();
                } else {
                    toastr.error("Failed to delete the address. Please try again.");
                }
            },
            error: function () {
                toastr.error("An error occurred. Please try again.");
            },
        });
    });

    $(document).on("click", ".delete-billing-address", function (e) {
      const addressId = $(this).data("id"); // Get the address ID
      const isPrimaryAddress = $(this).data("is_primary"); // Check if primary

      // Prevent modal from opening if the address is primary
      if (isPrimaryAddress === '1' || isPrimaryAddress === true) {
          e.preventDefault();
          toastr.error("You cannot delete the primary address.");
          $("#deleteBillingAddressModal").modal("hide"); // Force close modal
          return false;
      }
      // Update the confirm button with the addressId
      $(".confirm-delete").data("id", addressId);

      // Open the delete confirmation modal
      $("#deleteBillingAddressModal").modal("show");
    });

    $(document).on("click", ".confirm-delete", function () {
        const addressId = $(this).data("id"); // Get the address ID from the modal button

        $.ajax({
        url: "{{ route('frontend.basket.deleteBillingAddress') }}",
        type: "POST",
        data: {
            id: addressId,
            _token: $('meta[name="csrf-token"]').attr("content"), // CSRF token
        },
        success: function (response) {
            if (response.success) {
            toastr.success("Address deleted successfully!");

            // Remove the address element
            $(`.delete-billing-address[data-id="${addressId}"]`)
                .closest(".product-deliveryaddresspopup")
                .remove();
            } else {
            toastr.error("Failed to delete the address. Please try again.");
            }
        },
        error: function () {
            toastr.error("An error occurred. Please try again.");
        },
        });
    });

    // Initialize jQuery validation
    $("#editAddressForm").validate({
        rules: {
        contactPerson: {
            required: true,
            minlength: 3
        },
        companyName: {
            required: true,
            minlength: 2
        },
        address_line_1: {
            required: true
        },
        city: {
            required: true
        },
        postal_code: {
            required: true,
            minlength: 5,
            maxlength: 10
        },
        country: {
            required: true
        },
        phone: {
            required: true,
            minlength: 8,
            maxlength: 16,
            digits: true,
        },
        },
        messages: {
        contactPerson: {
            required: "Please enter the name of the contact person.",
            minlength: "The name must be at least 3 characters long."
        },
        companyName: {
            required: "Please enter the name of the company.",
            minlength: "The company name must be at least 2 characters long."
        },
        address_line_1: {
            required: "Please enter the shipping address."
        },
        city: {
            required: "Please enter the city name."
        },
        postal_code: {
            required: "Please enter the postal code.",
            minlength: "The postal code must be at least 5 characters.",
            maxlength: "The postal code must not exceed 10 characters."
        },
        country: {
            required: "Please select a country."
        },
        phone: {
            required: "Please enter phpne number.",
            minlength: "The phone number must be at least 8 digits long",
            maxlength: "The phone number cannot be more than 16 digits long",
            digits: "Please enter only digits",
        },
        },
        submitHandler: function (form) {
        // Form is valid, perform AJAX submission
        const formData = $(form).serialize(); // Serialize form data
        $("button[type='submit']").prop("disabled", true);
        $.ajax({
            url: "{{ route('frontend.basket.updateAddress') }}",
            type: 'POST',
            data: formData,
            headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                $(".loderClass").show();
            },
            complete: function () {
              $(".loderClass").hide();
                $("button[type='submit']").prop("disabled", false);
                },
            success: function (response) {
                if (response.success) {

                    const addressContainer = $(`.addressValue[data-id="${response.data.id}"]`);
                    $('#nextAddressModal').modal('hide');
                    $('#editAddressModal').modal('hide');
                    $('#editAddressForm').trigger('reset');
                    toastr.success("Address has been updated successfully!");
                    if (addressContainer.length > 0) {

                    addressContainer.find('.addressName').html(`<strong>Name:</strong> ${response.data.contact_person}`);
                    addressContainer.find('.addressStreet').html(`<strong>Street:</strong> ${response.data.address_line_1}`);
                    addressContainer.find('.addressCity').html(`<strong>City:</strong> ${response.data.city}`);
                    addressContainer.find('.addressPhone').html(`<strong>Phone number:</strong> ${response.data.country_code} ${response.data.phone_number}`);
                    addressContainer.find('.addressZip').html(`<strong>Zip code:</strong> ${response.data.postal_code}`);
                    addressContainer.find('.addressCountry').html(`<strong>Country:</strong> ${response.data.country}`);

                    $('.change-address[data-id="' + response.data.id + '"]')
                    .attr('data-id', response.data.id)
                    .attr('data-name', response.data.contact_person)
                    .attr('data-company-name', response.data.company_name)
                    .attr('data-address_line_1', response.data.address_line_1)
                    .attr('data-address_line_2', response.data.address_line_2)
                    .attr('data-zipcode', response.data.postal_code)
                    .attr('data-country', response.data.country)
                    .attr('data-country-code', response.data.country_code)
                    .attr('data-phone', response.data.phone_number);

                    $('#address-name-'+response.data.id).text(response.data.contact_person);
                    $('#address-street-'+response.data.id).text(response.data.address_line_1);
                    $('#address-city-'+response.data.id).text(response.data.city);
                    $('#address-phone-'+response.data.id).text(response.data.country_code+ ' '+response.data.phone_number );
                    $('#address-zip-'+response.data.id).text(response.data.postal_code);
                    $('#address-country-'+response.data.id).text(response.data.country);


                }
                } else {
                    $(".response-message").html(`
                        <div class="alert alert-danger">
                            Failed to add address. Please try again.
                        </div>
                    `);
                }
            },
            error: function () {
                $(".response-message").html(`
                    <div class="alert alert-danger">
                        An error occurred while adding the address. Please try again later.
                    </div>
                `);
            },
        });
        }
    });

    // Initialize jQuery validation
    $("#editBillingAddressForm").validate({
        rules: {
        contactPerson: {
            required: true,
            minlength: 3
        },
        companyName: {
            required: true,
            minlength: 2
        },
        address_line_1: {
            required: true
        },
        city: {
            required: true
        },
        postal_code: {
            required: true,
            minlength: 5,
            maxlength: 10
        },
        country: {
            required: true
        },
        phone: {
            required: true,
            minlength: 8,
            maxlength: 16,
            digits: true,
        },
        },
        messages: {
        contactPerson: {
            required: "Please enter the name of the contact person.",
            minlength: "The name must be at least 3 characters long."
        },
        companyName: {
            required: "Please enter the name of the company.",
            minlength: "The company name must be at least 2 characters long."
        },
        address_line_1: {
            required: "Please enter the shipping address."
        },
        city: {
            required: "Please enter the city name."
        },
        postal_code: {
            required: "Please enter the postal code.",
            minlength: "The postal code must be at least 5 characters.",
            maxlength: "The postal code must not exceed 10 characters."
        },
        country: {
            required: "Please select a country."
        },
        phone: {
            required: "Please enter phpne number.",
            minlength: "The phone number must be at least 8 digits long",
            maxlength: "The phone number cannot be more than 16 digits long",
            digits: "Please enter only digits",
        },
        },
        submitHandler: function (form) {
        // Form is valid, perform AJAX submission
        const formData = $(form).serialize(); // Serialize form data
        $("button[type='submit']").prop("disabled", true);
        $.ajax({
            url: "{{ route('frontend.basket.updateBillingAddress') }}",
            type: 'POST',
            data: formData,
            headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                $(".loderClass").show();
            },
            complete: function () {
                 $(".loderClass").hide();
                $("button[type='submit']").prop("disabled", false);
                },
            success: function (response) {
                if (response.success) {

                    // Update the address in the DOM
                    const addressContainer = $(`.addressValue[data-id="${response.data.id}"]`);
                    const editButton = $(`.edit-billing-address[data-id="${response.data.id}"]`);

                    $('#nextBillingAddressModal').modal('hide');
                    $('#editBillingAddressModal').modal('hide');
                    toastr.success("Address has been updated successfully!");


                const newAddressHTML = `
                    <p><strong>Company's Tax or VAT number:</strong> ${response.data.tax_vat_id ? response.data.tax_vat_id : ""}</p>
                    <p><strong>Name of the company:</strong> ${response.data.company_name}</p>
                    <p><strong>Street:</strong> ${response.data.address_line_1}</p>
                    <p><strong>City: </strong>${response.data.city}</p>
                    <p><strong>Phone number: </strong>${response.data.country_code} ${response.data.phone_number}</p>
                    <p><strong>Zip code: </strong>${response.data.postal_code}</p>
                    <p> <strong> Country: </strong>${response.data.country}</p>
                `;

                if(response.data.is_primary === true){
                    $(".usershiping-details-billing").html(newAddressHTML);
                }

                    if (addressContainer.length > 0) {
                        addressContainer.find('.addressName').html(`<strong>Name:</strong> ${response.data.contact_person}`);
                        addressContainer.find('.addressStreet').html(`<strong>Street:</strong> ${response.data.address_line_1}`);
                        addressContainer.find('.addressCity').html(`<strong>City:</strong> ${response.data.city}`);
                        addressContainer.find('.addressPhone').html(`<strong>Phone number:</strong>${response.data.country_code} ${response.data.phone_number}`);
                        addressContainer.find('.addressZip').html(`<strong>Zip code:</strong> ${response.data.postal_code}`);
                        addressContainer.find('.addressCountry').html(`<strong>Country:</strong> ${response.data.country}`);
                    }

                    // Update the data-* attributes of the corresponding edit button
                    if (editButton.length > 0) {
                        editButton.data("name", response.data.contact_person);
                        editButton.data("company-name", response.data.company_name);
                        editButton.data("address_line_1", response.data.address_line_1);
                        editButton.data("address_line_2", response.data.address_line_2);
                        editButton.data("city", response.data.city);
                        editButton.data("zipcode", response.data.postal_code);
                        editButton.data("country", response.data.country);
                        editButton.data("country-code", response.data.country_code);
                        editButton.data("phone", response.data.phone_number);
                    }

                    // Optionally, update the modal form with the updated data
                    $("#edit-billing-address-id").val(response.data.id);
                    $("#edit-billing-contact-person").val(response.data.contact_person);
                    $("#edit-billing-company-name").val(response.data.company_name);
                    $("#billing_address_line_1").val(response.data.address_line_1);
                    $("#billing_address_line_2").val(response.data.address_line_2);
                    $("#edit-billing-city").val(response.data.city);
                    $("#edit-billing-zipcode").val(response.data.postal_code);
                    $("#edit-billing-country").val(response.data.country);
                    $("#phone111").val(response.data.phone_number);
                    $("#countryCode1").val(response.data.country_code);
                } else {
                    $(".response-message").html(`
                        <div class="alert alert-danger">
                            Failed to update address. Please try again.
                        </div>
                    `);
                }
            },

            error: function () {
                $(".response-message").html(`
                    <div class="alert alert-danger">
                        An error occurred while adding the address. Please try again later.
                    </div>
                `);
            },
        });
        }
    });

    function updateTotals() {
         let totalQuantity = 0;
         let totalAmount = 0;

         // Loop through each remaining basket item to calculate totals
         $(".basketorder-list").each(function () {
             const quantity = parseFloat($(this).find(".quantity").val()) || 0; // Quantity input field
             const amount = parseFloat($(this).find(".amount").text()) || 0; // Amount span

             totalQuantity += quantity;
             totalAmount += amount;
         });

         // Update the summary section dynamically
         $(".qunaty-total p:nth-child(2)").text(totalQuantity + " m");
         $(".qunaty-sub-total p:nth-child(2)").text("£ " + totalAmount.toFixed(2));
         $(".total-price h2:nth-child(2)").text("£ " + totalAmount.toFixed(2));
     }
     $(".plus").on("click", function () {
         const basketId = $(this).data("basket-id");
         const quantityInput = $("#quantity-" + basketId);
         let quantity = parseInt(quantityInput.val());
         quantity++;

         // Update quantity in input field
         quantityInput.val(quantity);

         $("#qty-" + basketId).text(quantity + " m");

         // Calculate new price for this product
         const pricePerUnit = parseFloat($("#price-" + basketId).data("unit-price"));
         const newAmount = pricePerUnit * quantity;
         $("#price-" + basketId + " .amount").text(newAmount.toFixed(2));
         $("#price11-" + basketId).text(newAmount.toFixed(2));

         // Update totals
         updateTotals();
         updateBasket(quantity,newAmount,basketId);
     });


     // Handle minus button click
     $(".minus").on("click", function () {
         const basketId = $(this).data("basket-id");
         const quantityInput = $("#quantity-" + basketId);
         let quantity = parseInt(quantityInput.val());

         if (quantity > 1) {
             quantity--;
             quantityInput.val(quantity);

             $("#qty-" + basketId).text(quantity + " m");
             // Calculate new price for this product
             const pricePerUnit = parseFloat($("#price-" + basketId).data("unit-price"));
             const newAmount = pricePerUnit * quantity;
             $("#price-" + basketId + " .amount").text(newAmount.toFixed(2));
             $("#price11-" + basketId + " .amount").text(newAmount.toFixed(2));


             // Update totals
             updateTotals();
             updateBasket(quantity,newAmount,basketId);
         }
     });

    $(document).on("click", ".ov-trash", function () {
       const basketItem = $(this).closest(".basketorder-list");
       const basketId = basketItem.find(".minus").data("basket-id");

       // Get the item's quantity and amount
       const quantity = parseFloat(basketItem.find(".quantity").val()) || 0;
       const amount = parseFloat(basketItem.find(".amount").text()) || 0;

       // Remove the item from the UI
       basketItem.remove();

       // Update the totals
       updateTotals();

        // Check if the basket is empty
       if ($(".basketorder-list").length === 0) {
           $(".basket-container").css('display','block'); // Customize this message as needed
       }


       // Optionally send an AJAX request to update the database
       $.ajax({
           url: "{{ route('frontend.basket.removeBasketItem') }}", // Replace with your backend route
           type: "POST",
           data: {
               basket_id: basketId,
               _token: $('meta[name="csrf-token"]').attr("content") // Include CSRF token
           },
           beforeSend: function () {
                 $(".loderClass").show();
             },
             complete: function () {
                 $(".loderClass").hide();
             },
           success: function (response) {
             if (response.isEmpty) {
               $(".basket-container-success").css("display", "block");
             }
             if (response.userBasketCount > 0) {
               $(".basketCount").text(response.userBasketCount).show();
             } else {
               $(".basketCount").hide();
             }
           },
           error: function (error) {
               console.error("Error removing item:", error);
           }
       });
    });

    function updateBasket(quantity, newAmount, basketId) {
        // Send an AJAX request to update the quantity and amount in the database
        $.ajax({
            url: "{{ route('frontend.basket.updateBasket') }}", // Replace with your actual route
            type: "POST",
            data: {
                _token: $('meta[name="csrf-token"]').attr("content"), // CSRF protection
                basket_id: basketId,
                quantity: quantity,
                amount: newAmount
            },
            beforeSend: function () {
                $(".loader").show(); // Optional: Show loader
            },
            success: function (response) {
                if (response.success) {
                    toastr.success("Basket updated successfully!");

                    // Update totals or other UI elements if necessary
                    updateTotals(); // Call your existing function to recalculate totals
                } else {
                    toastr.error("Failed to update basket. Please try again.");
                }
            },
            error: function () {
                toastr.error("An error occurred. Please try again.");
            },
            complete: function () {
                $(".loader").hide(); // Optional: Hide loader
            }
        });
    }

    activateTabFromUrl();
    // Function to handle showing the correct div based on the "tab" parameter
    function handleTabChange() {
        const currentUrl = new URL(window.location.href);
        let tab = currentUrl.searchParams.get("tab");

        // If no tab parameter exists, set the default to "basket-details"
        if (!tab) {
        tab = "basket-details";  // Default to basket-details
        currentUrl.searchParams.set("tab", tab);  // Add the "tab" parameter to the URL
        history.replaceState(null, "", currentUrl.toString());  // Update the URL without reloading the page
        }

        if(tab === 'basket-details'){

        $("#basketDetailFirst").show();
        $("#basketDetailShopingInfo").hide();

        $("#continueBtnBasketDetails").show();
        $("#continueBtnShoppingInfo").hide();
        $("#continueBtnPaymentInfo").hide();
        $("#continueBtnOrderReview").hide();
        $("#goShoppingButton").show();
        $("#basketDetailPaymentInfo").hide();

        $("#shippingInformation").addClass("active");
        $("#basketDetails").addClass("done");

        $("#paymentInformation").removeClass("done");
        $("#paymentInformation").removeClass("active");
        $("#shippingInformation").removeClass("done");
        $("#shippingInformation").removeClass("active");
        $("#basketDetails").removeClass("done");

        }else if (tab === "shipping-information") {
        $("#basketDetailFirst").hide();
        $("#basketDetailShopingInfo").show();

        $("#continueBtnBasketDetails").hide();
        $("#continueBtnShoppingInfo").show();
        $("#continueBtnPaymentInfo").hide();
        $("#continueBtnOrderReview").hide();
        $("#goShoppingButton").hide();
        $("#basketDetailPaymentInfo").hide();

        $("#shippingInformation").addClass("active");
        $("#basketDetails").addClass("done");
        $("#paymentInformation").removeClass("done");
        $("#paymentInformation").removeClass("active");
        } else if (tab === "payment-information") {
        $("#continueBtnBasketDetails").hide();
        $("#continueBtnShoppingInfo").hide();
        $("#continueBtnPaymentInfo").show();
        $("#continueBtnOrderReview").hide();
        $("#goShoppingButton").hide();

        $("#basketDetailFirst").hide();
        $("#basketDetailShopingInfo").hide();
        $("#basketDetailPaymentInfo").show();
        $("#basketDetailOrderReview").hide();


        $("#basketDetails").addClass("active");
        $("#basketDetails").addClass("done");
        $("#shippingInformation").addClass("active");
        $("#shippingInformation").addClass("done");
        $("#paymentInformation").addClass("active");
        $("#paymentInformation").removeClass("done");
        $("#orderReview").removeClass("active");
        } else if (tab === "order-review") {
        $("#continueBtnBasketDetails").hide();
        $("#continueBtnShoppingInfo").hide();
        $("#continueBtnOrderReview").show();
        $("#goShoppingButton").hide();

        $("#basketDetailFirst").hide();
        $("#basketDetailShopingInfo").hide();
        $("#basketDetailPaymentInfo").hide();
        $("#basketDetailOrderReview").show();
        $("#continueBtnPaymentInfo").hide();

        $("#basketDETAILS").addClass("active");
        $("#basketDETAILS").addClass("done");
        $("#shippingInformation").addClass("active");
        $("#shippingInformation").addClass("done");
        $("#basketDetails").addClass("done");
        $("#paymentInformation").addClass("active");
        $("#paymentInformation").addClass("done");
        $("#orderReview").addClass("active");
        }
    }

    // Check the URL for the "tab" parameter on page load and set default if missing
    handleTabChange();
    // Function to update the URL without reloading
    function updateUrl(tab) {
        const currentUrl = new URL(window.location.href);
        currentUrl.searchParams.set("tab", tab);
        history.pushState(null, "", currentUrl.toString());
    }

    function activateTabFromUrl() {
        const currentUrl = new URL(window.location.href);
        let tab = currentUrl.searchParams.get("tab");

        if (!tab) {
            tab = "basket-details"; // Default tab
            updateUrl(tab);
        }

        // Activate the correct tab based on the URL
        switch (tab) {
            case "basket-details":
                $("#basketDetails").click();
                break;
            case "shipping-information":
                $("#shippingInformation").click();
                break;
            case "payment-information":
                $("#paymentInformation").click();
                break;
            case "order-review":
                $("#orderReview").click();
                break;
        }
    }


    //Tabbing Event
    $("#basketDetails").on("click", function () {

        // Check if the element has the "active" class
        if (!$(this).hasClass("active")) {
            return; // If not active, do nothing
        }
        updateUrl("basket-details");
        $("#basketDetailFirst").show();
        $("#basketDetailShopingInfo").hide();

        $("#continueBtnBasketDetails").show();
        $("#continueBtnShoppingInfo").hide();
        $("#continueBtnPaymentInfo").hide();
        $("#continueBtnOrderReview").hide();
        $("#goShoppingButton").show();
        $("#basketDetailPaymentInfo").hide();

        $("#shippingInformation").addClass("active");
        $("#basketDetails").addClass("done");

        $("#paymentInformation").removeClass("done");
        $("#paymentInformation").removeClass("active");
        $("#shippingInformation").removeClass("done");
        $("#shippingInformation").removeClass("active");
        $("#basketDetails").removeClass("done");
    });

    $("#shippingInformation").on("click", function () {

        // Check if the element has the "active" class
        if (!$(this).hasClass("active")) {
            return; // If not active, do nothing
        }
        updateUrl("shipping-information");
        $("#basketDetailFirst").hide();
        $("#basketDetailShopingInfo").show();

        $("#continueBtnBasketDetails").hide();
        $("#continueBtnShoppingInfo").show();
        $("#continueBtnPaymentInfo").hide();
        $("#continueBtnOrderReview").hide();
        $("#goShoppingButton").hide();
        $("#basketDetailPaymentInfo").hide();

        $("#shippingInformation").addClass("active");
        $("#basketDetails").addClass("done");
        $("#paymentInformation").removeClass("done");
        $("#paymentInformation").removeClass("active");
    });

    $("#paymentInformation").on("click", function () {
        // Check if the element has the "active" class
        if (!$(this).hasClass("active")) {
            return; // If not active, do nothing
        }
        updateUrl("payment-information");
        $("#continueBtnBasketDetails").hide();
        $("#continueBtnShoppingInfo").hide();
        $("#continueBtnPaymentInfo").show();
        $("#continueBtnOrderReview").hide();
        $("#goShoppingButton").hide();

        $("#basketDetailFirst").hide();
        $("#basketDetailShopingInfo").hide();
        $("#basketDetailPaymentInfo").show();
        $("#basketDetailOrderReview").hide();


        $("#basketDetails").addClass("active");
        $("#basketDetails").addClass("done");
        $("#shippingInformation").addClass("active");
        $("#shippingInformation").addClass("done");
        $("#paymentInformation").addClass("active");
        $("#paymentInformation").removeClass("done");
        $("#orderReview").removeClass("active");
    });

    $("#orderReview").on("click", function () {

        // Check if the element has the "active" class
        if (!$(this).hasClass("active")) {
            return; // If not active, do nothing
        }
        updateUrl("order-review");
        $("#continueBtnBasketDetails").hide();
        $("#continueBtnShoppingInfo").hide();
        $("#continueBtnOrderReview").show();
        $("#goShoppingButton").hide();

        $("#basketDetailFirst").hide();
        $("#basketDetailShopingInfo").hide();
        $("#basketDetailPaymentInfo").hide();
        $("#basketDetailOrderReview").show();
        $("#continueBtnPaymentInfo").hide();

        $("#basketDETAILS").addClass("active");
        $("#basketDETAILS").addClass("done");
        $("#shippingInformation").addClass("active");
        $("#shippingInformation").addClass("done");
        $("#basketDetails").addClass("done");
        $("#paymentInformation").addClass("active");
        $("#paymentInformation").addClass("done");
        $("#orderReview").addClass("active");
    });

    // Event listeners for the "Continue" buttons
    $("#continueBtnBasketDetails").on("click", function () {
            const basketCount = $(".basketorder-list").length; // Count the number of items in the basket

            if (basketCount === 0) {
                toastr.error("Your cart is empty! Please add items to proceed.");
                return; // Stop further execution
            }

            $("#basketDetailFirst").hide();
            $("#basketDetailShopingInfo").show();
            $("#shippingInformation").addClass("active");
            $("#basketDetails").addClass("done");
            $("#continueBtnBasketDetails").hide();
            $("#continueBtnShoppingInfo").show();
            $("#goShoppingButton").hide();

        // Update the URL to include the "tab=shipping-information" parameter
            const currentUrl = new URL(window.location.href);
            currentUrl.searchParams.set("tab", "shipping-information");
            history.pushState(null, "", currentUrl.toString());
    });

    $("#continueBtnShoppingInfo").on("click", function () {

        if ($(".gallery-box.addnew-address.addressValue").length === 0) {
            // Show toaster message
            toastr.error("No shipping address found. Please add a shipping address to continue.");
            return; // Prevent further execution
        }

        $("#basketDetailFirst").hide();
        $("#basketDetailShopingInfo").hide();
        $("#basketDetailPaymentInfo").show();
        $("#continueBtnShoppingInfo").hide();
        $("#continueBtnPaymentInfo").show();
        $("#goShoppingButton").hide();
        $("#paymentInformation").addClass("active");
        $("#shippingInformation").addClass("done");

        // Update the URL to include the "tab=payment-information" parameter
        const currentUrl = new URL(window.location.href);
        currentUrl.searchParams.set("tab", "payment-information");
        history.pushState(null, "", currentUrl.toString());
    });

    $("#continueBtnPaymentInfo").on("click", function () {

        const hasBillingAddress = $("#continueBtnPaymentInfo").data('has-billing-address'); // Use updated data attribute
        if (!hasBillingAddress) {
            toastr.error("No billing address found. Please add a billing address to proceed.");
            return;
        }
        const cardId = $("#defalutCardId").attr("data-card-id");
        if (!cardId) {
            toastr.error("Please add your card to make payment.");
            return;
        }

        // Show the loader
        $(".loderClass").show();
        // Hide and update elements
        $("#basketDetailFirst").hide();
        $("#basketDetailShopingInfo").hide();
        $("#basketDetailPaymentInfo").hide();
        $("#continueBtnPaymentInfo").hide();
        $("#continueBtnOrderReview").show();
        $("#basketDetailOrderReview").show();
        $("#goShoppingButton").hide();
        $("#orderReview").addClass("active");
        $("#paymentInformation").addClass("done");
        $("#shippingInformation").addClass("done");

        // Update the URL to include the "tab=order-review" parameter
        const currentUrl = new URL(window.location.href);
        currentUrl.searchParams.set("tab", "order-review");
        history.pushState(null, "", currentUrl.toString());

        // Reload the page after 1 second
        setTimeout(() => {
            location.reload();
        }, 1000);
    });

    // Handle browser back button using the popstate event
    window.addEventListener("popstate", function () {
        handleTabChange();
    });

    $(document).on("click", "#continueBtnOrderReview", function () {
        const totalAmount = $('#totalPaymentAmount').text().replace(/[^\d.]/g, ''); // Extract numeric value
        const totalTradeAmount = $('#totalTradeAmount').val(); // Extract numeric value

        const currency = "GBP"; // Replace with the actual currency
        const cardId = $("#defalutCardId").data("card-id");
        const productModeValue = $("#product_mode").val();

        $.ajax({
            url: "{{ route('frontend.payment.processPayment') }}", // Your backend route
            method: "POST",
            data: {
                amount: totalAmount,
                trade_amount: totalTradeAmount,
                currency: currency,
                card_id: cardId,
                product_mode: productModeValue,
                _token: $('meta[name="csrf-token"]').attr('content') // Add CSRF token
            },
            beforeSend: function () {
                $(".loderClass").show();
            },
            complete: function () {
                $(".loderClass").hide();
                },
            success: function (response) {
                if (response.success) {
                    // The backend will handle the redirect to Stripe Checkout, so we just need to trigger the redirection
                    window.location.href = response.redirect_url; // Redirect the user to the Stripe Checkout page
                } else {
                    alert("Payment initiation failed: " + response.message);
                }
            },
            error: function (xhr, status, error) {
                alert("An error occurred: " + (xhr.responseText || error));
            },
        });
    });

    $("#setAsShipping").change(function () {
    if ($(this).is(":checked")) {
    $.ajax({
    url: "{{ route('frontend.basket.getShippingAddress') }}", // Replace with your route name
    type: "GET",
    success: function (response) {
    if (response.status === "success") {
    let address = response.address;
    //return false;
    
    // Find the open modal dynamically
    let activeModal = $(".modal.show"); // Get the currently open modal
    let form = activeModal.find("form"); // Get the form inside that modal
    
    // Populate the fields inside the modal only
    form.find("#contactPerson").val(address.contact_person);
    form.find("#companyName").val(address.company_name);
    form.find("#addressLine1").val(address.address_line_1);
    form.find("#addressLine2").val(address.address_line_2);
    form.find("#city").val(address.city);
    form.find("#postalCode").val(address.postal_code);
    form.find("#country").val(address.country).change();
    form.find("#phone1111").val(address.phone_number);
    form.find("#countryCodeAddBilling").val(address.country_code);
    document.querySelectorAll('.iti__country').forEach(function(country) {
    //alert('test',countryCode);
    let dialCode = country.getAttribute("data-dial-code");
    let countryCodeName = country.getAttribute("data-country-code");
    if (dialCode == address.country_code) {
    itiAddBilling.setCountry(countryCodeName);
    }
    });
    } else {
    alert("No shipping address found.");
    }
    },
    error: function () {
    alert("Error fetching shipping address.");
    }
    });
    } else {
    // Clear the fields if unchecked
    $("#contactPerson, #companyName, #addressLine1, #addressLine2, #city, #postalCode, #phone1111").val("");
    $("#country").val("").change();
    $("#countryCodeAddBilling").val("44"); // Reset to default country code
    }
    });
});

</script>
<script src="https://js.stripe.com/v3/"></script>
<script>
  const stripe = Stripe("{{ config('stripe.api_keys.publishable_key') }}");
  const elements = stripe.elements();

    // Create individual card input fields
    const cardNumber = elements.create('cardNumber');
    const cardExpiry = elements.create('cardExpiry');
    const cardCvc = elements.create('cardCvc', {
      placeholder: 'CVV' // Change CVC to CVV
    });

    // Mount them to respective divs
    cardNumber.mount('#card-number');
    cardExpiry.mount('#card-expiry');
    cardCvc.mount('#card-cvc');

    // Function to check if the card is already added
    function isCardAlreadyAdded(last4) {
        const cardList = document.querySelectorAll('.payment-onwardlist h6');
        return Array.from(cardList).some(card => card.textContent.includes(last4));
    }

        // Function to reset form
    function resetStripeForm() {
        cardNumber.clear();  // Clears the card number field
        cardExpiry.clear();  // Clears the expiry date field
        cardCvc.clear();     // Clears the CVC field
    }

  // Handle form submission
  document.getElementById('card-form').addEventListener('submit', async (e) => {
    e.preventDefault();

    const { paymentMethod, error } = await stripe.createPaymentMethod({
      type: 'card',
      card: cardNumber,
    });

    if (error) {
      toastr.error(error.message);
    } else {
            const last4 = paymentMethod.card.last4;
            if (isCardAlreadyAdded(last4)) {
                toastr.warning('This card is already added.');
                return;
            }

            $(".loderClass").show();

            $.ajax({
                url: "{{ route('frontend.addCard') }}",
                type: "POST",
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content') // Secure CSRF Token handling
                },
                data: JSON.stringify({ payment_method_id: paymentMethod.id }),
                contentType: "application/json",
                success: function (result) {
                    $(".loderClass").hide();

                    if (result.success) {
                        $(".ghtyu-gu").removeClass("active");

                        const cardBrandImg = result.card.brand === "visa"
                            ? `<img src="{{ asset('img/frontend/visa.png') }}" class="img-fluid" alt="payment-card">`
                            : result.card.brand === "amex"
                            ? `<img src="{{ asset('img/frontend/payment-card.png') }}" class="img-fluid" alt="payment-card">`
                            : result.card.brand === "mastercard"
                            ? `<img src="{{ asset('img/frontend/master.png') }}" class="img-fluid" alt="payment-card">`
                            : `<span>${result.card.brand}</span>`;

                        const newCardHTML = `
                        <div class="ghtyu-gu active" onclick="selectCard('${result.card.id}')" data-card-id="${result.card.id}" id="defalutCardId">
                            <div class="payment-onwardlist">
                                <div class="paymentcard-image">
                                    ${cardBrandImg}
                                    <h6>XXXX XXXX XXXX ${result.card.last4}</h6>
                                </div>
                                <div class="card-expiredate">
                                    <h6>Expires: <span>${result.card.exp_month}/${String(result.card.exp_year).slice(-2)}</span></h6>
                                </div>
                                <a href="javascript:void(0)" class="card-expiredate" onclick="deleteCard(event, '${result.card.id}')">
                                    <i class="fa-solid fa-trash"></i>
                                    <h5>Delete</h5>
                                </a>
                            </div>
                        </div>`;

                        // Replace the default card element or append the new card
                        const cardContainer = $("#cardContainer");
                        const existingCard = $("#defalutCardId");

                        if (existingCard.length) {
                            existingCard.remove();
                        }

                        cardContainer.prepend(newCardHTML); // Add new card at the beginning

                        resetStripeForm(); // Call function to reset Stripe fields

                        $("#cardDetailsModal").modal("hide");
                        toastr.success("Card added successfully!");
                    } else {
                        toastr.error(result.error);
                    }
                },
                error: function (xhr, status, error) {
                    $(".loderClass").hide();
                    console.error("Error:", error);
                    toastr.error("An error occurred. Please try again.");
                }
            });
        }
    });
    function selectCard(cardId) {
        let cardElement = $(`.ghtyu-gu[data-card-id="${cardId}"]`);
        if (cardElement.hasClass("active")) {
            toastr.error('This card already selected card.');
        }else{

            $.ajax({
                url: "{{ route('frontend.selectCard') }} ",
                method: 'POST',
                headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                },
                data: {
                card_id: cardId,
                },
                beforeSend: function () {
                    $(".loderClass").show();
                    },
                complete: function () {
                    $(".loderClass").hide();
                    },
                success: function (response) {
                if (response.success) {
                    const modalElement = document.getElementById('cardDetailsModal');
                    if (modalElement) {
                        const modal = bootstrap.Modal.getInstance(modalElement);
                        if (modal) {
                            modal.hide();
                            toastr.success('Card added successfully.');
                        }
                    }
                    $(".ghtyu-gu").removeClass("active");
                    $(".ghtyu-gu[data-card-id='" + cardId + "']").addClass("active");
                } else {
                    alert('Failed to select the card. Please try again.');
                }
                },
                error: function (xhr, status, error) {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
                },
            });
        }
    }

    function deleteCard(event, cardId) {
        event.preventDefault();
        event.stopPropagation();
        let cardElement = $(`.ghtyu-gu[data-card-id="${cardId}"]`);

        if (cardElement.length > 0 && cardElement.hasClass("active")) {
            toastr.error('This card is already active and cannot be deleted.');
        }else{
            var data = { card_id: cardId };
            $.ajax({
                url: "{{ route('frontend.basket.deleteCard') }}",
                type: 'POST',
                data: JSON.stringify(data),
                contentType: 'application/json',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function () {
                    $(".loderClass").show();
                    },
                complete: function () {
                    $(".loderClass").hide();
                    },
                success: function(response) {
                    if (response.success) {
                    $('.ghtyu-gu[data-card-id="' + cardId + '"]').remove();
                    } else {
                        alert('Failed to delete card: ' + (response.error || 'Unknown error'));
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.error('Error:', errorThrown);
                }
            });
        }
    }


   

    function handleAjaxSuccess(response) {
    // Extract the country dial code from the response
    const countryDialCode = response; // e.g., "91", "44", etc.
    // Get the iti instance for the input field
    const phoneInput = document.getElementById('phone1111');
    const iti = window.intlTelInputGlobals.getInstance(phoneInput);
    
    if (iti) {
    // Find the country code corresponding to the dial code
    const countryData = iti.getCountryData();
    const country = countryData.find(c => c.dialCode === countryDialCode);
    
    if (country) {
    // Set the country using the iti instance
    iti.setCountry(country.iso2); // iso2 is the country code (e.g., "in", "gb", etc.)
    
    // Optionally, update the input field with the dial code
    phoneInput.value = `+${countryDialCode}`;
    } else {
    console.error('Country not found for dial code:', countryDialCode);
    }
    } else {
    console.error('iti instance not found for the input field');
    }
    }
    
    

</script>
@endsection
