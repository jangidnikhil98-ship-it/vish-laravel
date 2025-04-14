@extends('frontend.layouts.app')
@section('content')

<section class="dashboard">
  <div class="container-fluid px-3 px-xl-4">
    <div class="product-searchpage">
      @include('frontend.includes.sidebar')
      <div class="right-products pt-0">
        <section class="basket-steps pt-4 pt-md-5 new-request-steps">
          <div class="container">
            <div class="row justify-content-center">
              <div class="col-lg-5">
                <div class="request-label">
                  <h2>Create new request</h2>
                </div>
                <div class="steps">
                  <progress id="progress" value=0 max=100></progress>
                  <div class="step-item active" id="stepMaterialSpecification">
                    <button class="step-button text-center" type="button" data-bs-toggle="collapse"
                      data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">

                    </button>
                    <div class="step-title">
                      Material <br>Specification
                    </div>
                  </div>
                  <div class="step-item" id="stepPricingLocation">
                    <button class="step-button text-center collapsed" type="button" data-bs-toggle="collapse"
                      data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">

                    </button>
                    <div class="step-title">
                      Location <br>Preferences
                    </div>
                  </div>
                  <div class="step-item" id="stepBillingInformation">
                    <button class="step-button text-center collapsed" type="button" data-bs-toggle="collapse"
                      data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">

                    </button>
                    <div class="step-title">
                      Delivery and Billing <br> Information
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>


        <section class="create-newrequest">
          <div class="container">
            <div class="row justify-content-center">
              <div class="col-xxl-7 col-xl-8 col-lg-10">



                {{-- Material Specification Tab --}}
                <div class="userprofile-fixdata" id="materialSpecification">
                  <div class="userpersonal-detailfrom">
                    <h2>Main information</h2>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="produc-type">
                          <label for="material_type" class="form-label">Material type</label>
                          <div class="appearnc-arrow">
                            <select class="form-select" aria-label="Default select example" name="material_type" id="material_type">
                              <option selected="">Select</option>
                              @foreach(config('constant.MaterialType') as $key => $type)
                              <option value="{{ $type }}">{{ $type }}</option>
                              @endforeach
                            </select>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="produc-type">
                          <label for="weight" class="form-label">Weight(kg)</label>
                          <input type="number" class="form-control" id="weight" name="weight"
                            placeholder="Write an requesting Amount">
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-md-6">
                        <div class="produc-type">
                          <label for="material_stage" class="form-label">Material stage (optional)</label>
                          <div class="appearnc-arrow">
                            <select class="form-select" aria-label="Default select example" id="material_stage" name="material_stage">
                              <option selected="">Select</option>
                              <option value="Fabric">Fabric</option>
                              <option value="Yarn">Yarn</option>
                            </select>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="produc-type">
                          <label for="dying_condition" class="form-label">Dying condition (optional)</label>
                          <div class="appearnc-arrow">
                            <select class="form-select" aria-label="Default select example" id="dying_condition" name="dying_condition">
                              <option selected="">Select</option>
                              @foreach(config('constant.Dyed') as $key => $type)
                              <option value="{{ $type }}">{{ $type }}</option>
                              @endforeach
                            </select>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="produc-type">
                      <label for="additional_requirements" class="form-label">Additional requirements </label>
                      <textarea class="form-control" id="additional_requirements" rows="3" name="additional_requirements"
                        placeholder="Provide any other requirements, such as packaging or handling instructionsto provide additional context. "></textarea>
                    </div>

                    <div class="attach-file">
                      <div class="me-lb upload-jpgimage">
                        <div class="dropzone dropzone-single">
                          <div class="dz-default dz-message">
                            <a href="javascript:void(0)"><img src="{{ asset('img/frontend/circle-plus.svg')}}"
                                alt="plus" class="img-fluid">Attach file (4mb)</a>
                            <input type="file" class="form-control" id="request_image" name="request_image">

                            <!-- Preview Image Container -->
                            <div id="imagePreviewContainer" style="display: none; margin-top: 10px;">
                              <img id="imagePreview" src="" alt="Image Preview"
                                style="max-width: 200px; max-height: 200px; border: 1px solid #ddd; padding: 5px;">
                            </div>

                          </div>


                        </div>
                        <p class="request-image-error"></p>
                      </div>
                    </div>
                  </div>
                  <div class="attach-nextdtep">
                    <div class="me-lb">
                      <div class="dropzone dropzone-single  dz-clickable" data-toggle="dropzone"
                        data-dropzone-url="http://">
                        <div class="dz-default dz-message">
                          <a href="javascript:void(0)" id="nextBtnMaterialSpecification"
                            class="nextBtnMaterialSpecification">NEXT STEP <img
                              src="{{ asset('img/frontend/circle-plus.svg')}}" alt="plus" class="img-fluid"></a>

                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                {{-- Pricing Location Tab --}}
                <div class="userprofile-fixdata" id="pricingLocation" style="display: none">
                  <div class="userpersonal-detailfrom mb-3">
                    <h2>Preferred Offer Locations</h2>
                    <p>Select the regions or countries from which you would like to receive offers. You can choose one
                      or multiple areas
                      based on your interests. </p>
                    <div class="row">
                      <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                        <div class="produc-type">
                          <label for="preferredCountry" class="form-label">Country Selection</label>
                          <div class="appearnc-arrow">
                            {{ html()->select('preferredCountry', ['' => 'Select Country'] + $countryList)
                            ->id('preferredCountry')
                            ->class('form-select')
                            ->attribute('maxlength', 191) }}
                          </div>
                        </div>
                      </div>

                      <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                        <div class="produc-type">
                          <label for="region" class="form-label">Refine by Region</label>
                          <div class="appearnc-arrow">
                            <select class="form-select" aria-label="Default select example" id="region" name="region">
                              <option value="">Refine by Region</option>
                            </select>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="userpersonal-detailfrom mb-3">
                    <h2>Material Origin</h2>
                    <p>Indicate the country or region where the material or product originates. This information is
                      important for
                      compliance with trade regulations and customs declarations. </p>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="produc-type">
                          <label for="material_origin" class="form-label">Country of Origin</label>
                          <div class="appearnc-arrow">
                            {{ html()->select('material_origin', ['' => 'Select Country'] + $countryList)
                            ->id('material_origin')
                            ->class('form-select')
                            ->attribute('maxlength', 191) }}

                          </div>
                        </div>
                      </div>
                    </div>
                  </div>


                  <div class="userpersonal-detailfrom mb-3">
                    <h2>Price Recommendation</h2>
                    <p>Please provide your expected price for the requested materials. </p>
                    <div class="row">
                      <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="produc-type">
                          <label for="price_recommendation" class="form-label">Set Unit Price per kg/meter</label>
                          <input type="text" class="form-control" id="price_recommendation" name="price_recommendation" placeholder="e.g., £25">
                        </div>
                      </div>

                      <!--<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                        <div class="produc-type">
                          <label for="exampleInputEmail1" class="form-label">Price range for this type of
                            material</label>
                          <div class="price-rangefixabout">
                            <h6>£0,45 - £0,55</h6>
                          </div>
                        </div>
                      </div>-->
                    </div>
                  </div>

                  <div class="attach-nextdtep">
                    <div class="me-lb">
                      <div class="dropzone dropzone-single  dz-clickable" data-toggle="dropzone"
                        data-dropzone-url="http://">
                        <div class="dz-default dz-message">
                          <a href="javascript:void(0)" id="nextBtnPricingLocation">NEXT STEP <img
                              src="{{ asset('img/frontend/circle-plus.svg')}}" alt="plus" class="img-fluid"></a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                {{-- Delivery Information Tab --}}

                <div class="userprofile-fixdata" id="deliveryInformation" style="display: none">
                <div>
                  <div class="userpersonal-changepassword mt-3">
                    <div class="ship-detailsuser sameaddress">
                      <h2 class="ml-2">Shipping details</h2>
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="1" id="setAsDefault" name="setAsDefault" {{
                          isset($defaultShippingAddress) && $defaultShippingAddress->is_primary ? 'checked' : '' }}>
                        <label class="pl-2">Default company delivery address.</label>
                      </div>
                    </div>

                    <div class="col-md-12">
                      <div class="produc-type">
                        <label for="companyName" class="form-label">Company Name</label>
                        <input type="text" class="form-control" id="companyName" name="companyName"
                          value="{{ old('companyName', $defaultShippingAddress->company_name ?? '') }}"
                          placeholder="Write the name of the company">
                      </div>
                    </div>

                    <div class="col-md-12">
                      <div class="produc-type">
                        <label for="addressLine1" class="form-label">Address</label>
                        <input type="text" class="form-control" id="addressLine1" name="addressLine1"
                          value="{{ old('addressLine1', $defaultShippingAddress->address_line_1 ?? '') }}"
                          placeholder="House or Building Number and Street Name">
                        <input type="text" class="form-control" id="addressLine2" name="addressLine2"
                          value="{{ old('addressLine2', $defaultShippingAddress->address_line_2 ?? '') }}"
                          placeholder="Address information">
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                        <div class="produc-type">
                          <label for="city" class="form-label">City</label>
                          <input type="text" class="form-control" id="city" name="city"
                            value="{{ old('city', $defaultShippingAddress->city ?? '') }}" placeholder="Name of the city">
                        </div>
                      </div>

                      <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                        <div class="produc-type">
                          <label for="postalCode" class="form-label">Postal Code</label>
                          <input type="text" class="form-control" id="postalCode" name="postalCode"
                            value="{{ old('postalCode', $defaultShippingAddress->postal_code ?? '') }}" placeholder="XXX XXX">
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-xl-7 col-lg-7 col-md-7 col-sm-7 col-12">
                        <div class="produc-type">
                          <label for="country" class="form-label">Country</label>
                          <div class="appearnc-arrow">
                            <select class="form-select" id="country" name="country" required>
                                <option value="">Select your country</option>
                                @foreach ($countryList as $item)
                                    <option value="{{ $item }}" {{ isset($defaultShippingAddress->country) && $defaultShippingAddress->country == $item ? 'selected' : '' }}>
                                        {{ $item }}
                                    </option>
                                @endforeach

                            </select>
                          </div>
                        </div>
                      </div>

                      <div class="col-xl-5 col-lg-5 col-md-5 col-sm-6 col-12 shipingcountrydiv">
                        <div class="produc-type shipingcountry">
                          <label for="phone">Phone Number</label>
                          <input id="shippingPhone" type="tel" class="form-control phoneClass" name="phone"
                            value="{{ old('phone', $defaultShippingAddress->phone_number ?? '') }}" placeholder="000 0000 000"
                            autocomplete="phone" autofocus maxlength="15" inputmode="numeric" pattern="[0-9]*">

                          <!-- Hidden input for country code -->
                          <input type="hidden" id="countryCode" name="countryCode"
                            value="{{ old('countryCode', $defaultShippingAddress->country_code ?? '44') }}">
                        </div>
                      </div>
                    </div>

                   <!-- <div class="me-lb">
                        <input type='hidden' id='shippingDetailsID' name='shippingDetailsID' value="{{-- optional($defaultShippingAddress)->id }}" />
                         @if(isset($defaultShippingAddress->id) && $defaultShippingAddress->id !='')
                                <div class="dropzone dropzone-single dz-clickable" data-toggle="dropzone" data-dropzone-url="http://">
                            <div class="dz-default dz-message" id='openModalShiping'>
                            <a href="javascript:void(0)">Add next delivery location
                                <img src="/img/frontend/circle-plus.svg" alt="plus" class="img-fluid img-next-btn">
                            </a>
                            </div>
                        </div>
                        @endif --}}

                    </div>-->
                  </div>
                </div>

                <div class="userprofile-fixdata">
                  <div class="userpersonal-changepassword mt-3">
                    <div class="ship-detailsuser sameaddress">
                      <h2 class="ml-2">Invoice Information</h2>
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="1" id="billingCheckbox" name="billingCheckbox" {{
                          isset($defaultBillingAddress) && $defaultBillingAddress->is_primary ? '' : '' }}>
                        <label class="pl-2">Same address as delivery address.</label>
                      </div>
                    </div>

                    <div class="col-md-12">
                      <div class="produc-type">
                        <label for="taxVatId" class="form-label">Company’s Tax or VAT number</label>
                        <input type="text" class="form-control" id="taxVatId" name="taxVatId"
                          value="{{ old('taxVatId', $defaultBillingAddress->tax_vat_id ?? '') }}" placeholder="Company’s Tax or VAT number">
                      </div>
                    </div>

                    <div class="col-md-12">
                      <div class="produc-type">
                        <label for="billingCompanyName" class="form-label">Name of the company</label>
                        <input type="text" class="form-control" id="billingCompanyName" name="companyName"
                          value="{{ old('companyName', $defaultBillingAddress->company_name ?? '') }}"
                          placeholder="Write a name of the company">
                      </div>
                    </div>

                    <div class="col-md-12">
                      <div class="produc-type">
                        <label for="billingAddressLine1" class="form-label">Company address</label>
                        <input type="text" class="form-control mb-1" id="billingAddressLine1" name="addressLine1"
                          value="{{ old('addressLine1', $defaultBillingAddress->address_line_1 ?? '') }}"
                          placeholder="House or Building Number and Street Name">
                        <input type="text" class="form-control" id="billingAddressLine2" name="addressLine2"
                          value="{{ old('addressLine2', $defaultBillingAddress->address_line_2 ?? '') }}" placeholder="Address information">
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                        <div class="produc-type">
                          <label for="billingCity" class="form-label">City</label>
                          <input type="text" class="form-control" id="billingCity" name="city"
                            value="{{ old('city', $defaultBillingAddress->city ?? '') }}" placeholder="City">
                        </div>
                      </div>

                      <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                        <div class="produc-type">
                          <label for="billingPostalCode" class="form-label">Postal Code</label>
                          <input type="text" class="form-control" id="billingPostalCode" name="postalCode"
                            value="{{ old('postalCode', $defaultBillingAddress->postal_code ?? '') }}" placeholder="XXX XXX">
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-xl-7 col-lg-7 col-md-7 col-sm-7 col-12">
                        <div class="produc-type">
                          <label for="country" class="form-label">Country</label>
                          <div class="appearnc-arrow">
                            {{-- html()->select('billingCountry', $countryList,old('country', $defaultBillingAddress->country ?? null))
                                            ->id('billingCountry')
                                            ->class('form-select')
                                            ->placeholder(__('Select your country'))
                                            ->attribute('maxlength', 191) --}}
                            <select class="form-select" id="billingCountry" name="billingCountry" required>
                                <option value="">Select your country</option>
                                @foreach ($countryList as $item)
                                    <option value="{{ $item }}" {{ isset($defaultBillingAddress) && $defaultBillingAddress->country == $item ? 'selected' :
                                      '' }}>
                                        {{ $item }}
                                    </option>
                                @endforeach
                            </select>
                          </div>
                        </div>
                      </div>

                      <div class="col-xl-5 col-lg-5 col-md-5 col-sm-6 col-12 billingcountrydiv">
                        <div class="produc-type billingcountry">
                          <label for="phone">Phone Number</label>
                          <input id="billingPhone" type="tel" class="form-control phoneClass" name="phone"
                            value="{{ old('phone', $defaultBillingAddress->phone_number ?? '') }}" placeholder="000 0000 000"
                            autocomplete="phone" autofocus maxlength="15" inputmode="numeric" pattern="[0-9]*">

                          <!-- Hidden input for country code -->
                          <input type="hidden" id="countryCodeBilling" name="countryCodeBilling"
                            value="{{ old('countryCodeBilling', $defaultBillingAddress->country_code ?? '44') }}">
                        </div>
                      </div>
                      <input type='hidden' id='billingDetailsID' name='billingDetailsID' value="{{ optional($defaultBillingAddress)->id }}" />

                    </div>
                  </div>

                  <div class="attach-nextdtep">
                    <div class="me-lb">
                      <div class="dropzone dropzone-single dz-clickable" data-toggle="dropzone" data-dropzone-url="http://">
                        <div class="dz-default dz-message">
                          <a href="javascript:void(0)" id="nextBtnSummary">SUMMARY</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

        {{-- Summary Tab --}}

        <section class="order-information" id="orderSummary" style="display: none">
          <div class="container">
            <div class="row">
              <div class="col-xl-8 col-lg-8 col-md-6 col-sm-12 col-12">
                <div class="mtd-summary mb-2">
                  <div class="pricing-locationsummary" id="summaryMaterialDetails">
                    <div class="pricing-change">
                      <h2>Material Details</h2>
                      <p id="materialTab">CHANGE</p>
                    </div>
                    <div class="urgency-level">
                      <ul>
                        <li><strong>Material type: </strong><span id="matType"></span></li>
                        <li><strong>Material stage: </strong><span id="matStage"></span></li>
                        <li><strong>Dying condition: </strong><span id="dyingCond"></span></li>
                        <li><strong>Requested weight: </strong><span id="reqWeight"></span></li>
                        <li><strong>Set Unit Price per kg/meter: </strong><span id="matPrice"></span></li>
                        <li><strong>Additional Requirements: - </strong><span id="matAdd"></span></li>
                        <!--<li><strong>Urgency Level: - </strong></li>-->
                      </ul>
                    </div>
                  </div>
                </div>

                <div class="mtd-summary mb-2">
                  <div class="pricing-locationsummary" id="summaryPricingLocation">
                    <div class="pricing-change">
                      <h2>Location Preferences</h2>
                      <p id="pricingTab">CHANGE</p>
                    </div>
                    <div class="urgency-level">
                      <ul>
                        <li><strong>Preferred Offer Locations: </strong><span id="preLocation"></span></li>
                        <li><strong>Material Origin: </strong><span id="matOrigin"></span></li>
                      </ul>
                    </div>
                  </div>
                </div>

                <div class="mtd-summary">
                  <div class="pricing-locationsummary" id="summaryShippingAddress">
                    <div class="pricing-change">
                      <h2>Shipping address</h2>
                      <p id="addressTab">CHANGE</p>
                    </div>
                    <div class="urgency-level">
                      <ul>
                        <li><strong>Street: </strong><span id="shippingAdd"></span></li>
                        <li><strong>City: </strong><span id="shippingCity"></span></li>
                        <li><strong>Phone number:</strong><span id="shippingPhone"></span></li>
                        <li><strong>Zip code: </strong><span id="shippingPostal"></span></li>
                        <!--<li><strong>Country: </strong> calling code:&nbsp;&nbsp;</li>-->
                        <li><strong>Country: </strong><span id="shippingCountry"></span></li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12 mt-0">
                <div class="shp-shopping request-summary">
                  <div class="sh-bg">
                    <div class="sumy-productvalue">
                      <h6>Summary</h6>
                      <ul>
                        <li>Products value</li>
                        <li>£<span class='sumPrice'></span></li>
                      </ul>
                      <ul>
                        <li>Shipment</li>
                        <li><span class='sumWeight'></span> kg</li>
                      </ul>
                    </div>
                    <div class="basket-box">
                      <div class="qun-total">
                        <div class="qunaty-total">
                          <p>Ammount: </p>
                          <p><span class='sumWeight'></span> kg </p>
                        </div>

                        <hr>
                        <div class="total-price">
                          <h2>Summary:</h2>
                          <h2>£<span class='sumPrice'></span></h2>
                        </div>
                      </div>
                      <div class="go-basket">
                        <a href="#" id="createRequestBtn">CREATE REQUEST</a>
                      </div>
                      <input type="hidden" name="address_id" id="shipping_address_id" value="{{ optional($defaultShippingAddress)->id }}">
                      <input type="hidden" name="billing_address_id" id="billing_address_id" value="{{ optional($defaultBillingAddress)->id }}">
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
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

<!---Modals--------->

<section class="addshiping-popup">
    <div class="modal fade" id="addShippingAddressModal" aria-hidden="true" aria-labelledby="exampleModalToggleLabel"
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
            <form id="addShippingAddressForm">
              <div class="modal-body">
                <div class="setdeafult-checkbox">
                  <div class="accept-condition">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" value="1" id="setAsAddDefault" name="setAsAddDefault">
                      <label for="setAsDefault">Set this as default</label>
                    </div>
                  </div>
                </div>
                <div class="produc-type">
                  <label for="contactAddPerson" class="form-label">Name</label>
                  <input type="text" class="form-control" id="contactAddPerson" name="contactAddPerson"
                    placeholder="Name of contact person">
                </div>
                <div class="produc-type">
                  <label for="companyName" class="form-label">Company Name</label>
                  <input type="text" class="form-control" id="companyAddName" name="companyAddName"
                    placeholder="Write name of shipping company">
                </div>
                <div class="produc-type">
                  <label for="addressAddLine1" class="form-label">Address</label>
                  <input type="text" class="form-control" id="addressAddLine1" name="addressAddLine1"
                    placeholder="House or Building Number and Street Name">
                  <input type="text" class="form-control" id="addressAddLine2" name="addressAddLine2"
                    placeholder="Area">
                </div>
                <div class="row">
                  <div class="col-md-6">
                    <div class="produc-type">
                      <label for="cityAdd" class="form-label">City</label>
                      <input type="text" class="form-control" id="cityAdd" name="cityAdd" placeholder="Name of the city">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="produc-type">
                      <label for="postalAddCode" class="form-label">Postal code</label>
                      <input type="text" class="form-control" id="postalAddCode" name="postalAddCode" placeholder="XXX XXX">
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                    <div class="produc-type">
                      <label for="country" class="form-label">Country</label>
                      <div class="appearnc-arrow">
                        {{-- html()->select('sipping_add_country', $countryList)
                            ->id('sipping_add_country')
                            ->class('form-select')
                            ->placeholder(__('Select your country'))
                            ->attribute('maxlength', 191) --}}
                            <select class="form-select" id="sipping_add_country" name="sipping_add_country" required>
                                <option value="">Select your country</option>
                                @foreach ($countryList as $item)
                                    <option value="{{ $item }}">{{ $item }}</option>
                                @endforeach
                            </select>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <label for="">Phone</label>
                    <input id="phone1111" type="tel" class="form-control @error('phone') is-invalid @enderror"
                      name="phone" value="" placeholder="000 0000 000" autocomplete="phone" autofocus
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


<script>

  $(document).ready(function () {

    $('#pricingLocation').hide();
    $('#deliveryInformation').hide();
    $('#orderSummary').hide();

    $('#preferredCountry').on('change', function() {
      let countryId = $(this).val();

        $(this).parent().siblings('.error-message').hide();
        $('#region').parent().siblings('.error-message').hide();

        $('#region').removeClass('error').attr('aria-invalid', 'false');
        $('#region-error').hide();

        if (countryId) {
            // Make AJAX request to fetch regions for selected country
            $.ajax({

                url: '/regions-by-country/' + countryId,
                method: 'GET',
                beforeSend: function() {
                    $(".loderClass").show();
                },
                complete: function() {
                    $(".loderClass").hide();
                },
                success: function(response) {
                    $('#region').empty();
                    $('#region').append('<option value="">Refine by Region</option>');
                    $.each(response, function(id, name) {
                        $('#region').append('<option value="' + id + '">' + name.name + '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    alert('Sorry, there was an error fetching regions.');
                }
            });
        } else {
            $('#region').empty().append('<option value="">Refine by Region</option>');
        }
    });

    $('#region').on('change', function() {
      let region = $(this).val();

      if(region ==''){
        $(this).parent().siblings('.error-message').text('Region selection is required.').show();
      }else{
        $(this).parent().siblings('.error-message').hide();
      }
    });

    $('#material_origin').on('change', function() {
      let material_origin = $(this).val();

      if(material_origin ==''){
        $(this).parent().siblings('.error-message').text('Material origin is required.').show();
      }else{
        $(this).parent().siblings('.error-message').hide();
      }
    });

    $('#price_recommendation').on('input', function() {
     this.value = this.value.replace(/[^0-9]/g, ''); // Allow only numbers
    });

    $('#price_recommendation').on('blur',function(){
        if($(this).val() ==''){
            $(this).parent().siblings('.error-message').text('Valid price is required.').show();
        }else{
            $(this).parent().siblings('.error-message').text('').hide();
        }
    });

    document.querySelectorAll('.phoneClass').forEach(function(input) {
            input.addEventListener('input', function(e) {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
    });


    /******Shipping Phone************/
    var telShippingPhone = document.querySelector("#shippingPhone");

    var itiShipping= window.intlTelInput(telShippingPhone,({
        initialCountry: "gb", // Set default country
        separateDialCode: true,
        containerClass:"phoneClass",
        loadUtilsOnInit: true,
    }));

    $('#shippingPhone').on('countrychange', function() {
        let countryCode = itiShipping.getSelectedCountryData().dialCode;
        $('#countryCode').val(countryCode);
    });

    let companyCountryCodes = "{{ optional($defaultShippingAddress)->country_code}}";
    document.querySelectorAll('.iti__country').forEach(function(country) {
        let dialCode = country.getAttribute("data-dial-code");
        let countryCodeName = country.getAttribute("data-country-code");

        if (dialCode === companyCountryCodes) {
            itiShipping.setCountry(countryCodeName);
        }
    });

    /*********Shipping Phone end */

    /*****Billing phone **********/

    var telBillingPhone = document.querySelector("#billingPhone");

    var itiBilling= window.intlTelInput(telBillingPhone,({
        initialCountry: "gb", // Set default country
        separateDialCode: true,
        containerClass:"phoneClass",
        loadUtilsOnInit: true,
    }));

    $('#billingPhone').on('countrychange', function() {
        let countryCode1 = itiBilling.getSelectedCountryData().dialCode;
        $('#countryCodeBilling').val(countryCode1);
    });

    let companyBillingCountryCodes = "{{optional($defaultBillingAddress)->country_code}}";
    document.querySelectorAll('.iti__country').forEach(function(country) {
        let dialCode = country.getAttribute("data-dial-code");
        let countryCodeName = country.getAttribute("data-country-code");

        if (dialCode === companyBillingCountryCodes) {
            itiBilling.setCountry(countryCodeName);
        }
    });
     /*****Billing phone end **********/

      /********Billing add Phone modal********/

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

    //request image upload

    $("#request_image").on("change", function (event) {
    let file = event.target.files[0]; // Get selected file
    $('.request-image-error').text(''); // Clear previous error
    
    if (file) {
        // Check file type
        const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        if (!validTypes.includes(file.type.toLowerCase())) {
            $('.request-image-error').text('Only JPG and PNG images are allowed.');
            $("#request_image").val(""); // Clear the file input
            $("#imagePreviewContainer").hide(); // Hide preview
            return;
        }

        // Check file size
        let fileSize = file.size / 1024 / 1024; // Convert to MB
        if (fileSize > 4) {
            $('.request-image-error').text('File size must be 4MB or less.');
            $("#request_image").val(""); // Clear the file input
            $("#imagePreviewContainer").hide(); // Hide preview
            return;
        }

        // Show preview for valid images
        let reader = new FileReader();
        reader.onload = function (e) {
            $("#imagePreview").attr("src", e.target.result);
            $("#imagePreviewContainer").show(); // Show preview container
        };
        reader.readAsDataURL(file);
    } else {
        $("#imagePreviewContainer").hide(); // Hide preview if no file selected
    }
});

    //main information button
    $("#nextBtnMaterialSpecification").on("click", function (e) {
        e.preventDefault();

        let isValid = true;

        // Clear previous error messages
        $(".error-message").remove();

        const imageInput = $("#request_image")[0];
        const previewVisible = $("#imagePreviewContainer").is(":visible");

        if (imageInput.files.length === 0 && !previewVisible) {
            isValid = false;
            $(".request-image-error").text("Image is required.").css("color", "red");
        } else if (imageInput.files.length > 0) {
            const file = imageInput.files[0];
            const maxSize = 4 * 1024 * 1024; // 4MB in bytes

            // Check file size
            if (file.size > maxSize) {
                isValid = false;
                $(".request-image-error").text("File size exceeds 4MB limit.").css("color", "red");
            }

            // Check file type (optional)
            const validTypes = ["image/jpeg", "image/png"];
            if (!validTypes.includes(file.type)) {
                isValid = false;
                $(".request-image-error").text("Only JPG, PNG images are allowed.").css("color", "red");
            }
        }

        // Validate Material Type (Required)
        if ($("#material_type").val() === "Select") {
          isValid = false;
          $("#material_type").closest(".appearnc-arrow").after('<span class="error-message" style="color:red;">Image is required.</span>');
        }

        // Validate Weight (Required)
        if ($("#weight").val().trim() === "") {
          isValid = false;
          $("#weight").after('<span class="error-message" style="color:red;">Weight is required.</span>');
        }

        // If validation passes, proceed to the next step
        if (isValid) {
          $("#materialSpecification").hide();
        $("#pricingLocation").show();
        $("#deliveryInformation").hide();
        $("#orderSummary").hide();

        $("#stepMaterialSpecification").addClass("active");
        $("#stepPricingLocation").addClass("active");
        $("#stepBillingInformation").removeClass("active");
          // Update URL parameter
        //   const currentUrl = new URL(window.location.href);
        //   currentUrl.searchParams.set("tab", "pricing-and-location");
        //   history.pushState(null, "", currentUrl.toString());
        }
    });

    //pricing and location preference button
    $("#nextBtnPricingLocation").on("click", function (e) {
        e.preventDefault();

        let isValid = true;

        // Clear previous error messages
        $(".error-message").remove();

         // // Validate Country Selection
        if ($("#preferredCountry").val() == "") {
          isValid = false;
          $("#preferredCountry").closest(".appearnc-arrow").after('<span class="error-message" style="color:red;">Country selection is required.</span>');
        }
        if ($("#region").val() == "") {
          isValid = false;
          $("#region").closest(".appearnc-arrow").after('<span class="error-message" style="color:red;">Region selection is required.</span>');
        }

        // // Validate Country Selection
        // if ($("#country").val() === "Choose Locations") {
        //   isValid = false;
        //   $("#country").closest(".appearnc-arrow").after('<span class="error-message" style="color:red;">Country selection is required.</span>');
        // }

        // Validate Region Selection
        // if ($("#region").val() === "Refine by Region") {
        //   isValid = false;
        //   $("#region").closest(".appearnc-arrow").after('<span class="error-message" style="color:red;">Region selection is required.</span>');
        // }

        // Validate Material Origin
        if ($("#material_origin").val() == "") {
          isValid = false;
          $("#material_origin").closest(".appearnc-arrow").after('<span class="error-message" style="color:red;">Material origin is required.</span>');
        }

        // Validate Price Recommendation (Required & Numeric)
        let price = $("#price_recommendation").val().trim();
        if (price === "" || isNaN(price)) {
          isValid = false;
          $("#price_recommendation").closest(".produc-type").after('<span class="error-message" style="color:red;">Valid price is required.</span>');
        }

        // If validation passes, proceed to next step
        if (isValid) {
          $("#materialSpecification").hide();
          $("#pricingLocation").hide();
          $("#deliveryInformation").show();
          $("#orderSummary").hide();

          $("#stepMaterialSpecification").addClass("active");
          $("#stepPricingLocation").addClass("active");
          $("#stepBillingInformation").addClass("active");

        //   // Update URL parameter
        //   const currentUrl = new URL(window.location.href);
        //   currentUrl.searchParams.set("tab", "billing-information");
        //   history.pushState(null, "", currentUrl.toString());
        }
    });

    // Event listeners for the "Next Step" buttons
    $("#stepMaterialSpecification , #materialTab").on("click", function () {
      if ($(this).attr("id") === "stepPricingLocation" && !$(this).hasClass("active")) {
        return;
      }

      $("#materialSpecification").show();
      $("#pricingLocation").hide();
      $("#deliveryInformation").hide();
      $("#orderSummary").hide();

      $("#stepPricingLocation").removeClass("active");
      $("#stepBillingInformation").removeClass("active");

        //   // Update the URL to include the "tab=shipping-information" parameter
        //   const currentUrl = new URL(window.location.href);
        //   currentUrl.searchParams.set("tab", "material-specification");
        //   history.pushState(null, "", currentUrl.toString());
    });

    // Event listeners for the "Next Step" buttons
    $("#stepBillingInformation, #addressTab").on("click", function () {
      if ($(this).attr("id") === "stepBillingInformation" && !$(this).hasClass("active")) {
        return;
      }

      $("#materialSpecification").hide();
      $("#pricingLocation").hide();
      $("#deliveryInformation").show();
      $("#orderSummary").hide();

      $("#stepMaterialSpecification").addClass("active");
      $("#stepPricingLocation").addClass("active");
      $("#stepBillingInformation").addClass("active");

        //   // Update the URL to include the "tab=shipping-information" parameter
        //   const currentUrl = new URL(window.location.href);
        //   currentUrl.searchParams.set("tab", "billing-information");
        //   history.pushState(null, "", currentUrl.toString());
    });

    $("#stepPricingLocation, #pricingTab").on("click", function () {
      if ($(this).attr("id") === "stepPricingLocation" && !$(this).hasClass("active")) {
        return;
      }

      $("#materialSpecification").hide();
      $("#pricingLocation").show();
      $("#deliveryInformation").hide();
      $("#orderSummary").hide();


      $("#stepMaterialSpecification").addClass("active");
      $("#stepPricingLocation").addClass("active");
      $("#stepBillingInformation").removeClass("active");

        // // Update the URL to include the "tab=shipping-information" parameter
        // const currentUrl = new URL(window.location.href);
        // currentUrl.searchParams.set("tab", "material-specification");
        // history.pushState(null, "", currentUrl.toString());
    });

    $("#nextBtnSummary").on("click", function () {
        let isValidBilling = true;

        // List of fields to validate with their respective error messages
        let fieldsToValidate = [
            { id: "#companyName", message: "Company Name is required." },
            { id: "#addressLine1", message: "House number is required." },
            { id: "#addressLine2", message: "Address information is required." },
            { id: "#city", message: "City is required." },
            { id: "#postalCode", message: "Postal code is required." },
            { id: "#country", message: "Country is required." },
            { id: "#shippingPhone", message: "Phone is required." },
            { id: "#taxVatId", message: "Tax/VAT ID is required." },
            { id: "#billingCompanyName", message: "Billing company name is required." },
            { id: "#billingAddressLine1", message: "House number is required." },
            { id: "#billingAddressLine2", message: "Address is required." },
            { id: "#billingCity", message: "City is required." },
            { id: "#billingPostalCode", message: "Postal code is required." },
            { id: "#billingCountry", message: "Country is required." },
            { id: "#billingPhone", message: "Phone number is required." }
        ];


        fieldsToValidate.forEach(field => {
            let $input = $(field.id);
            let value = $input.val().trim();

            if (value === "") {
                isValidBilling = false;

                if (!$input.next(".error-message").length) {
                    $input.after(`<span class='error-message text-danger'>${field.message}</span>`);
                }
            } else {
                $input.next(".error-message").remove();
            }
        });

        if ($('#shippingPhone').val().length < 8 || $('#shippingPhone').val().length > 16 ) {
            isValidBilling = false;
            $('.shipingcountrydiv .error-message').remove(); // Remove any existing error messages
            $('.shipingcountry').after(`<span class='error-message text-danger'>Phone number not valid.</span>`);
        }else{
            $('.shipingcountrydiv .error-message').remove();
        }

        if ($('#billingPhone').val().length < 8 || $('#billingPhone').val().length > 16) {
            isValidBilling = false;
            $('.billingcountrydiv .error-message').remove();
            $('.billingcountry').after(`<span class='error-message text-danger'>Phone number not valid.</span>`);
        }else{
            $('.billingcountrydiv .error-message').remove();
        }



        if (!isValidBilling) {
            return false;
        }

        $('#matType').text($('#material_type').val());
        $('#reqWeight').text($('#weight').val());
        $('#matStage').text($('#material_stage').val());
        $('#dyingCond').text($('#dying_condition').val());
        $('#matPrice').text($('#price_recommendation').val());
        $('#matAdd').text($('#additional_requirements').val());

        var preferredCountryVal = $('#preferredCountry').val();
        var preCountryName = "";

        $('#preferredCountry option').each(function () {
            if ($(this).val() === preferredCountryVal) {
                preCountryName = $(this).text();
                return false;
            }
        });

        var preRegionVal = $('#region').val();
        var preRgion = "";

        $('#region option').each(function () {
            if ($(this).val() === preRegionVal) {
                preRgion = $(this).text();
                return false;
            }
        });


        var preOriginVal = $('#material_origin').val();
        var preOrigin = "";

        $('#material_origin option').each(function () {
            if ($(this).val() === preOriginVal) {
                preOrigin = $(this).text();
                return false;
            }
        });

        var shippingCouval = $('#country').val();
        var shippingCou = "";

        $('#country option').each(function () {
            if ($(this).val() === shippingCouval) {
                shippingCou = $(this).text();
                return false;
            }
        });

        $('#preLocation').text(preCountryName+ ','+preRgion);
        $('#matOrigin').text(preOrigin);

        $('#shippingAdd').text($('#addressLine1').val()+' '+$('#addressLine2').val());
        $('#shippingCity').text($('#city').val());
        $('#shippingPhone').text($('#countryCode').val()+' '+ $('#shippingPhone').val());
        $('#shippingPostal').text($('#postalCode').val());
        $('#shippingCountry').text(shippingCou);


        //$('.sumWeight').text($('#weight').val());
        $('.sumWeight').text(Number($('#weight').val()).toLocaleString());
        $('.sumPrice').text((Number($('#weight').val() * $('#price_recommendation').val())).toLocaleString());

        if(($('#shippingDetailsID').val() =='') && ($('#billingDetailsID').val() =='') ){

            let defaulSet =false;
            if ($('#setAsDefault').prop('checked')) {
                defaulSet =true;
            }

            let formData = new FormData();

            formData.append("shippingCompanyName", $('#companyName').val());
            formData.append("shippingAddOne", $('#addressLine1').val());
            formData.append("shippingAddTwo", $('#addressLine2').val());
            formData.append("shippingCity", $('#city').val());
            formData.append("shippingPostal", $('#postalCode').val());
            formData.append("shippingCountry", $('#country').val());
            formData.append("shippingPhone", $('#shippingPhone').val());
            formData.append("shippingCountryCode", $('#countryCode').val());
            formData.append("setAsDefault",defaulSet);

            formData.append('taxVatId',$('#taxVatId').val());
            formData.append("billilingCompanyName", $('#billingCompanyName').val());
            formData.append("billilingAddOne", $('#billingAddressLine1').val());
            formData.append("billilingAddTwo", $('#billingAddressLine2').val());
            formData.append("billilingCity", $('#billingCity').val());
            formData.append("billilingPostal", $('#billingPostalCode').val());
            formData.append("billilingCountry", $('#billingCountry').val());
            formData.append("billilingPhone", $('#billingPhone').val());
            formData.append("billilingCountryCode", $('#countryCodeBilling').val());

            formData.append("_token", $('meta[name="csrf-token"]').attr("content"));

            for (var pair of formData.entries()) {
                console.log(pair[0]+ ', ' + pair[1]);
            }

            $.ajax({
                url: "{{ route('frontend.buyer.shippingBillingAddress') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function () {
                    $(".loderClass").show();
                },
                complete: function() {
                    $(".loderClass").hide();
                },
                success: function (response) {

                    if(response.success==true){
                        $('#shippingDetailsID').val(response.shippingID);
                        $('#billingDetailsID').val(response.billingID);

                        $('#shipping_address_id').val(response.shippingID);
                        $('#billing_address_id').val(response.billingID);

                        $("#materialSpecification").hide();
                        $("#pricingLocation").hide();
                        $("#deliveryInformation").hide();
                        $("#orderSummary").show();

                        $("#stepMaterialSpecification").addClass("active");
                        $("#stepPricingLocation").addClass("active");
                        $("#stepBillingInformation").addClass("active");
                    }else{
                        toastr.error(response.message);
                    }
                },
                error: function (xhr, status, error) {
                    alert("Error: " + error);
                }
            });


        }else if($('#shippingDetailsID').val() ==''){

            let defaulSet =false;

            if ($('#setAsDefault').prop('checked')) {
                defaulSet =true;
            }

            let formData = new FormData();

            formData.append("shippingCompanyName", $('#companyName').val());
            formData.append("shippingAddOne", $('#addressLine1').val());
            formData.append("shippingAddTwo", $('#addressLine2').val());
            formData.append("shippingCity", $('#city').val());
            formData.append("shippingPostal", $('#postalCode').val());
            formData.append("shippingCountry", $('#country').val());
            formData.append("shippingPhone", $('#shippingPhone').val());
            formData.append("shippingCountryCode", $('#countryCode').val());
            formData.append("setAsDefault",defaulSet);

            formData.append("_token", $('meta[name="csrf-token"]').attr("content"));

            for (var pair of formData.entries()) {
                console.log(pair[0]+ ', ' + pair[1]);
            }

            $.ajax({
                url: "{{ route('frontend.buyer.shippingAddress') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function () {
                    $(".loderClass").show();
                },
                complete: function() {
                    $(".loderClass").hide();
                },
                success: function (response) {

                    if(response.success==true){
                        $('#shippingDetailsID').val(response.shippingID);
                        $('#shipping_address_id').val(response.shippingID);
                        $("#materialSpecification").hide();
                        $("#pricingLocation").hide();
                        $("#deliveryInformation").hide();
                        $("#orderSummary").show();

                        $("#stepMaterialSpecification").addClass("active");
                        $("#stepPricingLocation").addClass("active");
                        $("#stepBillingInformation").addClass("active");
                    }else{
                        toastr.error(response.message);
                    }
                },
                error: function (xhr, status, error) {
                    alert("Error: " + error);
                }
            });

        }else if($('#billingDetailsID').val() ==''){

            let formData = new FormData();

            formData.append('taxVatId',$('#taxVatId').val());
            formData.append("billilingCompanyName", $('#billingCompanyName').val());
            formData.append("billilingAddOne", $('#billingAddressLine1').val());
            formData.append("billilingAddTwo", $('#billingAddressLine2').val());
            formData.append("billilingCity", $('#billingCity').val());
            formData.append("billilingPostal", $('#billingPostalCode').val());
            formData.append("billilingCountry", $('#billingCountry').val());
            formData.append("billilingPhone", $('#billingPhone').val());
            formData.append("billilingCountryCode", $('#countryCodeBilling').val());

            formData.append("_token", $('meta[name="csrf-token"]').attr("content"));

            for (var pair of formData.entries()) {
                console.log(pair[0]+ ', ' + pair[1]);
            }

            $.ajax({
                url: "{{ route('frontend.buyer.billingAddress') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function () {
                    $(".loderClass").show();
                },
                complete: function() {
                    $(".loderClass").hide();
                },
                success: function (response) {

                    if(response.success==true){
                        $('#billingDetailsID').val(response.billingID);
                        $('#billing_address_id').val(response.billingID);
                        $("#materialSpecification").hide();
                        $("#pricingLocation").hide();
                        $("#deliveryInformation").hide();
                        $("#orderSummary").show();

                        $("#stepMaterialSpecification").addClass("active");
                        $("#stepPricingLocation").addClass("active");
                        $("#stepBillingInformation").addClass("active");
                    }else{
                        toastr.error(response.message);
                    }
                },
                error: function (xhr, status, error) {
                    alert("Error: " + error);
                }
            });

        }
        else{
             // Proceed to the next section if all fields are valid
            $("#materialSpecification").hide();
            $("#pricingLocation").hide();
            $("#deliveryInformation").hide();
            $("#orderSummary").show();

            $("#stepMaterialSpecification").addClass("active");
            $("#stepPricingLocation").addClass("active");
            $("#stepBillingInformation").addClass("active");
        }



    });

     // Attach individual event listeners for each field
     $("#companyName").on("input", function () {
        $(this).removeClass("is-invalid");
        $("#companyName").next(".error-message").remove();
    });

    $("#addressLine1").on("input", function () {
        $(this).removeClass("is-invalid");
        $("#addressLine1").next(".error-message").remove();
    });
    $("#addressLine2").on("input", function () {
        $(this).removeClass("is-invalid");
        $("#addressLine2").next(".error-message").remove();
    });

    $("#city").on("input", function () {
        $(this).removeClass("is-invalid");
        $("#city").next(".error-message").remove();
    });

    $("#postalCode").on("input", function () {
        $(this).removeClass("is-invalid");
        $("#postalCode").next(".error-message").remove();
    });

    $("#country").on("change", function () {
        $(this).removeClass("is-invalid");
        $("#country").next(".error-message").remove();
    });

    $("#shippingPhone").on("input", function () {
        $(this).removeClass("is-invalid");
        $("#shippingPhone").next(".error-message").remove();
    });

    $("#countryCode").on("input", function () {
        $(this).removeClass("is-invalid");
        $("#countryCode").next(".error-message").remove();
    });

    $("#taxVatId").on("input", function () {
        $(this).removeClass("is-invalid");
        $("#taxVatId").next(".error-message").remove();
    });

    $("#billingCompanyName").on("input", function () {
        $(this).removeClass("is-invalid");
        $("#billingCompanyName").next(".error-message").remove();
    });

    $("#billingAddressLine1").on("input", function () {
        $(this).removeClass("is-invalid");
        $("#billingAddressLine1").next(".error-message").remove();
    });
    $("#billingAddressLine2").on("input", function () {
        $(this).removeClass("is-invalid");
        $("#billingAddressLine2").next(".error-message").remove();
    });

    $("#billingCity").on("input", function () {
        $(this).removeClass("is-invalid");
        $("#billingCity").next(".error-message").remove();
    });

    $("#billingPostalCode").on("input", function () {
        $(this).removeClass("is-invalid");
        $("#billingPostalCode").next(".error-message").remove();
    });

    $("#billingCountry").on("change", function () {
        $(this).removeClass("is-invalid");
        $("#billingCountry").next(".error-message").remove();
    });

    $("#billingPhone").on("input", function () {
        $(this).removeClass("is-invalid");
        $("#billingPhone").next(".error-message").remove();
    });


    /******billing address same to shipping address ********/

    $('#billingCheckbox').on('change', function () {
        if ($(this).is(':checked')) {
            // Get values from shipping address form
            let shippingCompany = $('#companyName').val();
            let shippingAddressLine1 = $('#addressLine1').val();
            let shippingAddressLine2 = $('#addressLine2').val();
            let shippingCity = $('#city').val();
            let shippingPostalCode = $('#postalCode').val();
            let shippingCountry = $('#country').val();
            let shippingPhone = $('#shippingPhone').val();
            let shippingCountryCode =$('#countryCode').val();

            // Set values in billing address form
            $('#billingCompanyName').val(shippingCompany);
            $('#billingAddressLine1').val(shippingAddressLine1);
            $('#billingAddressLine2').val(shippingAddressLine2);
            $('#billingCity').val(shippingCity);
            $('#billingPostalCode').val(shippingPostalCode);
            $('#billingPhone').val(shippingPhone);
            $('#countryCodeBilling').val(shippingCountryCode);

            // Set selected country in billing dropdown
            $('#billingCountry').val(shippingCountry);

            document.querySelectorAll('.iti__country').forEach(function(country) {
                let dialCode = country.getAttribute("data-dial-code");
                let countryCodeName = country.getAttribute("data-country-code");

                if (dialCode === shippingCountryCode) {
                    itiBilling.setCountry(countryCodeName);
                }
             });
        }
    });


    /***** billing address same to shipping address *******/


    /********create request*****************/

    $("#createRequestBtn").on("click", function (e) {
        e.preventDefault(); // Prevent default link behavior

        let formData = new FormData();
        formData.append("product_value", $('.total-price .sumPrice').text());
        formData.append("shipment", $('.qunaty-total .sumWeight').text());
        formData.append("amount", $('.total-price .sumPrice').text());
        formData.append("summary_total", $('.total-price .sumPrice').text());
        formData.append("material_type", $("#material_type").val());
        formData.append("weight", $("#weight").val());
        formData.append("material_stage", $("#material_stage").val());
        formData.append("dying_condition", $("#dying_condition").val());
        formData.append("additional_requirements", $("#additional_requirements").val());
        formData.append("country", $("#preferredCountry option:selected").text());
        formData.append("region", $("#region option:selected").text());
        formData.append("material_origin", $("#material_origin option:selected").text());
        formData.append("price_recommendation", $("#price_recommendation").val());
        formData.append("address_id", $("#shipping_address_id").val());
        formData.append("billing_address_id", $("#billing_address_id").val());
        formData.append("_token", $('meta[name="csrf-token"]').attr("content")); // CSRF token



        // Attach image file if selected
        let imageFile = $("#request_image")[0].files[0];
        if (imageFile) {
            let fileSize = imageFile.size / 1024 / 1024; // Convert to MB
            if (fileSize > 4) {
                alert("File size must be 4MB or less.");
                return;
            }
            formData.append("request_image", imageFile);
        }


        $.ajax({
           url: "{{ route('frontend.buyer.storeRequest') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function () {
                $(".loderClass").show();
            },
            complete: function() {
                $(".loderClass").hide();
            },
            success: function (response) {
                toastr.success('Request successfully created!');
                setTimeout(function () {
                    window.location.href = "{{ route('frontend.buyer.requestManagement') }}"; // Redirect after delay
                }, 2000);
            },
            error: function (xhr, status, error) {
                alert("Error: " + error);
                $(".go-basket a").text("CREATE REQUEST");
            }
        });
    });

    /*************SHiping Modal****************/

    $('#openModalShiping').click(function(){
        $('#addShippingAddressModal').modal('show');

    });

    $("#addShippingAddressForm").validate({
        rules: {
            contactAddPerson: { required: true, minlength: 3 },
            companyAddName: { required: true, minlength: 2 },
            addressAddLine1: { required: true },
            addressAddLine2: { required: true },
            cityAdd: { required: true },
            postalAddCode: { required: true, minlength: 5, maxlength: 10 },
            sipping_add_country: { required: true },
            phone: { required: true, minlength: 8, maxlength: 16, digits: true },
        },
        messages: {
            contactAddPerson: { required: "Please enter the contact person name.", minlength: "At least 3 characters." },
            companyAddName:{ required: "Please enter the company name.", minlength: "At least 2 characters." },
            addressAddLine1:{ required: "Please enter the house number."},
            addressAddLine2:{ required: "Please enter the address information."},
            cityAdd:{ required: "Please enter the city name."},
            postalAddCode:{ required: "Please enter the city name.", minlength: "At least 5 characters.",maxlength:"Max character 10."},
            sipping_add_country:{ required: "Please enter the countyr name."},
            phone: { required: "Enter phone number.", digits: "Only numbers allowed." }
        },
        submitHandler: function (form) {
            const formData = new FormData(form);
            $("button[type='submit']").prop("disabled", true);

            $.ajax({
                url: "{{ route('frontend.buyer.addShippingAddress') }}",
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function () { $(".loderClass").show(); },
                complete: function () {
                    $(".loderClass").hide();
                    $("button[type='submit']").prop("disabled", false);
                },
                success: function (response) {
                    if (response.success) {
                        $('#addShippingAddressModal').modal('hide');
                        toastr.success("The address has been added successfully!");
                        if(response.is_primary){

                            $("#setAsDefault").prop("checked", true);
                            $('#companyName').val(response.data.company_name);
                            $('#addressLine1').val(response.data.address_line_1);
                            $('#addressLine2').val(response.data.address_line_2);
                            $('#city').val(response.data.city);
                            $('#postalCode').val(response.data.postal_code);
                            $('#shippingPhone').val(response.data.phone_number);
                            $('#country').val(response.data.country);

                            let CountryCodes = response.data.country_code;
                            $('#countryCode').val(CountryCodes);

                            document.querySelectorAll('.iti__country').forEach(function(country) {
                                let dialCode = country.getAttribute("data-dial-code");
                                let countryCodeName = country.getAttribute("data-country-code");

                                if (dialCode === CountryCodes) {
                                    itiShipping.setCountry(countryCodeName);
                                }
                            });
                            $('#shippingDetailsID').val(response.data.id);
                            $('#shipping_address_id').val(response.data.id);
                        }
                        $("#addShippingAddressForm").trigger("reset");


                    } else {
                        toastr.error("Something went wrong.");
                    }
                },
                error: function (xhr) {
                    console.log("AJAX Error:", xhr.responseText);
                    $(".response-message").html(`
                        <div class="alert alert-danger">An error occurred. Try again later.</div>
                    `);
                }
            });
        }
    });

    function handleTabChange() {
      const currentUrl = new URL(window.location.href);
      let tab = currentUrl.searchParams.get("tab");

      // If no tab parameter exists, set the default to "material-specification"
      if (!tab) {
        tab = "material-specification";  // Default to material-specification
        currentUrl.searchParams.set("tab", tab);  // Add the "tab" parameter to the URL
        history.replaceState(null, "", currentUrl.toString());  // Update the URL without reloading the page
      }

      if(tab === 'material-specification'){

        $("#materialSpecification").show();
        $("#pricingLocation").hide();
        $("#deliveryInformation").hide();
        $("#orderSummary").hide();

        $("#stepPricingLocation").removeClass("active");
        $("#stepBillingInformation").removeClass("active");

      }else if (tab === "pricing-and-location") {

        $("#materialSpecification").hide();
        $("#pricingLocation").show();
        $("#deliveryInformation").hide();
        $("#orderSummary").hide();


        $("#stepMaterialSpecification").addClass("active");
        $("#stepPricingLocation").addClass("active");
        $("#stepBillingInformation").removeClass("active");


      } else if (tab === "billing-information") {

        $("#materialSpecification").hide();
        $("#pricingLocation").hide();
        $("#deliveryInformation").show();
        $("#orderSummary").hide();

        $("#stepMaterialSpecification").addClass("active");
        $("#stepPricingLocation").addClass("active");
        $("#stepBillingInformation").addClass("active");
      }

      else if (tab === "request-summary") {

        $("#materialSpecification").hide();
        $("#pricingLocation").hide();
        $("#deliveryInformation").hide();
        $("#orderSummary").show();

        $("#stepMaterialSpecification").addClass("active");
        $("#stepPricingLocation").addClass("active");
        $("#stepBillingInformation").addClass("active");
      }
    }

    //handleTabChange();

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
            tab = "material-specification"; // Default tab
            updateUrl(tab);
        }

        // Activate the correct tab based on the URL
        switch (tab) {
            case "material-specification":
                $("#basketDetails").click();
                break;
            case "pricing-and-location":
                $("#shippingInformation").click();
                break;
            case "billing-information":
                $("#paymentInformation").click();
                break;
            case "request-summary":
                $("#nextBtnSummary").click();
                break;
        }
    }

  });
</script>
<script>
   document.getElementById('weight').addEventListener('keydown', function (e)
{ if (e.key === 'e' || e.key === 'E' || e.key === '+' || e.key === '-') { e.preventDefault(); } });
</script>
@endsection
