@extends('frontend.layouts.app')
@section('content')
<section class="dashboard dashboardpage">
  <div class="container-fluid px-3 px-xl-4">
    <div class="product-searchpage">
      @include('frontend.includes.sidebar')
      <div class="right-products pt-4 pt-xl-5">
        <div class="cric">
          <div class="d-flex align-items-center mb-2">
            <h3 class="mb-0">Settings</h3>
          </div>
        </div>
        <div class="userpersnaldetails-tabing mt-xl-5 mt-md-0 mt-0">

          <div class="userpersnaldetails-tabing-new">
            <ul class="nav nav-tabs" id="myTab" role="tablist">
              <li class="nav-item" role="presentation">
                <button class="nav-link active setting-link" id="home-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button"
                  role="tab" aria-controls="home" aria-selected="true">Personal Details</button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link setting-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#company" type="button"
                  role="tab" aria-controls="profile" aria-selected="false">Company Details</button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link setting-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#payments" type="button"
                  role="tab" aria-controls="contact" aria-selected="false">Payment Details</button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link setting-link" id="contact-tab4" data-bs-toggle="tab" data-bs-target="#subscription" type="button"
                  role="tab" aria-controls="contact4" aria-selected="false">Subscription</button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link setting-link" id="contact-tab6" data-bs-toggle="tab" data-bs-target="#legals" type="button"
                  role="tab" aria-controls="contact6" aria-selected="false">Legals</button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link setting-link" id="contact-tab7" data-bs-toggle="tab" data-bs-target="#billing" type="button"
                  role="tab" aria-controls="contact6" aria-selected="false">Billing</button>
              </li>
            </ul>

          </div>
        </div>
        <div class="user-selectid undeliverd">
          <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade show active" id="profile" role="tabpanel" aria-labelledby="profile-tab">
              <div class="row justify-content-center">
                <div class="col-xxl-7 col-xl-8 col-lg-10">
                  <div class="userprofile-fixdata">
                    <div class="userpersonal-img">
                      <div class="jwborder">
                        <div class="userupload-img">
                          <!-- <h2>JW</h2> -->
                          @if ($user->profile_img)
                            <img src="{{ asset('storage/profile/' . $user->profile_img) }}" alt="Profile Image" class="img-fluid imgPreview">
                        @else
                            <img src="{{ asset('img/frontend/userprofile-img.png')}}" class="img-fluid imgPreview" alt="img">
                        @endif
                        </div>
                      </div>
                      <div class="userupload-addphoto">
                        <h6>{{$user->first_name}} {{$user->last_name}}</h6>
                        <p>{{$user->email}}</p>
                        <div class="addcamra-user">
                          <div class="replace-ph" id="replacePhoto">
                            <img src="{{ asset('img/frontend/photo_camera.svg') }}" class="img-fluid" alt="camera">
                            <h6>Replace Photo</h6>
                        </div>
                        <input type="file" id="uploadPhoto" style="opacity: 0; position: absolute; z-index: 1;width: 100px;" />
                          <div class="replace-ph">
                            <img src="{{ asset('img/frontend/delete.svg')}}" class="img-fluid" alt="camera">
                            <h6 id='clearImage'>Clear</h6>

                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="userpersonal-detailfrom mb-3">
                        <form id="formProfile">
                            <div class="row">
                                <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                                <div class="produc-type">
                                    <label for="profile_firstName" class="form-label">First Name </label>
                                    <input class="form-control @error('first_name') is-invalid @enderror" type="text" name="first_name"
                                        value="{{$user->first_name}}" placeholder="Jenny" id='profile_firstName'>
                                </div>
                                </div>
                                <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                                <div class="produc-type">
                                    <label for="profile_LastName" class="form-label">Last Name </label>
                                    <input class="form-control @error('last_name') is-invalid @enderror" type="text" name="last_name"
                                        value="{{$user->last_name}}" placeholder="Jenny" id='profile_LastName'>
                                </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                <div class="produc-type">
                                    <label for="profile_email" class="form-label">Work email </label>
                                    <input class="form-control @error('profile_email') is-invalid @enderror" type="email" name="profile_email"
                                        value="{{$user->email}}" placeholder="jwilson@procurenarotaris.com" id='profile_email' readonly>
                                </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                                <div class="produc-type">
                                    <label for="profile_job" class="form-label">Job title </label>
                                    <input type="text" class="form-control" value="{{$user->job_title}}" name="profile_job" id="profile_job" placeholder="CPO">
                                </div>
                                </div>
                                <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                                <div class="produc-type">
                                    <label for="profile_compnay" class="form-label">Company Name </label>
                                    <input type="text" class="form-control" value="{{$user->company_name}}" id="profile_compnay"
                                    placeholder="Wilson Solutions ">
                                </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                                <div class="row g-2">
                                    <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                                    <div class="produc-type">
                                        <label for="exampleInputPassword1" class="form-label">Country</label>
                                        <div class="appearnc-arrow">
                                        {{ html()->select('country', $countryList,old('country', $countryID ?? null))
                                                    ->id('countryId')
                                                    ->class('form-select')
                                                    ->placeholder(__('Select Country'))
                                                    ->attribute('maxlength', 191) }}
                                                    </div>
                                    </div>
                                    </div>
                                    <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                                    <div class="produc-type">
                                        <label for="exampleInputPassword1" class="form-label">City </label>
                                        {{
                                            html()->select(
                                                'city',
                                                $errors->has('city')
                                                    ? [old('city') => $cityList[old('city')] ?? __('Select City')]
                                                    : ['' => __('Select City')] + $cityList,
                                                old('city', $cityID ?? null)
                                            )
                                            ->id('city')
                                            ->class('form-select')
                                            ->attribute('maxlength', 191)
                                        }}
                                        @error('city')
                                            <span class="text-danger error">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    </div>
                                </div>
                                </div>
                                <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                                <div class="produc-type">
                                    <label for="profile_phone" class="form-label">Phone Number </label>
                                    <input type="text" class="form-control phoneBox profileCountry"  value="{{$user->phone}}" name="phone" id="profile_phone"
                                    placeholder="6544XXX90"  maxlength="15">
                                    <input type="hidden" id="countryCode" name="countryCode" class="countryHiddenCode"
                                                        value="{{ $user->country_code ?: '44' }}">
                                </div>
                                </div>
                            </div>

                    </div>
                    <div class="userpersonal-changepassword mb-3">
                      <h2>Password</h2>
                      <h6>Change your password</h6>

                      <div class="col-md-12 mb-2">
                        <div class="password-container">
                          <label for="current-password">Your current password</label>
                          <div class="input-wrapper input-wrapper-current">
                            <input type="password" id="current-password" placeholder="Enter your password">
                            <span class="eye-icon register-eye-icon" id="toggle-password"><img src="{{ asset('img/frontend/eye-icon.svg')}}" alt="icon"></span>
                          </div>
                        </div>
                      </div>

                      <div class="col-md-12 mb-2">
                        <div class="password-container">
                          <label for="new-password">New password</label>
                          <div class="input-wrapper input-wrapper-new">
                            <input type="password" id="new-password" placeholder="Enter your password" />
                            <span class="eye-icon register-eye-icon" id="confirm-password"><img src="{{ asset('img/frontend/eye-icon.svg')}}" alt="icon"></span>
                          </div>
                        </div>
                      </div>

                      <div class="col-md-12">
                        <div class="password-container">
                            <label for="confirm-new-password">Confirm new password</label>
                            <div class="input-wrapper input-wrapper-confirm-new">
                                <input type="password" id="confirm-new-password" placeholder="Enter your password">
                                <span class="eye-icon register-eye-icon" id="confirm-new-password-toggle"><img
                                        src="{{ asset('img/frontend/eye-icon.svg')}}" alt="icon"></span>
                            </div>
                        </div>
                      </div>

                      <div class="chnage-password-user">
                        <a href="javscript:void(0)" id ='updatePassword' > Change Password</a>
                      </div>
                    </div>
                    <div class="savechanges-userprofile">
                        <input type="hidden" name='userID' value="{{$user->id}}" id ='userID'/>
                      <button type="submit" class="savechanges" id='profileChanges'>Save Changes</button>
                    </div>
                </form>
                  </div>
                </div>
              </div>
            </div>

            <div class="tab-pane fade" id="company" role="tabpanel" aria-labelledby="company-tab">
              <div class="row justify-content-center">
                <div class="col-xxl-7 col-xl-8 col-lg-10">
                  <div class="userprofile-fixdata">
                    <form id='formCompany'>
                        <div class="userpersonal-changepassword mt-5">
                        <h2>Company details</h2>

                        <div class="col-md-12">
                            <div class="produc-type">
                            <label for="company_name" class="form-label">Name of the company </label>
                            <input type="text" class="form-control" id="company_name" name='company_name'
                                placeholder="Write name of your company" value="{{optional($user->companyDetails)->company_name}}">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="produc-type">
                            <label for="company_building" class="form-label">Company registered address </label>
                            <input type="text" class="form-control mb-1" id="company_building" name='company_building'
                                placeholder="House or Building Number and Street Name" value="{{optional($user->companyDetails)->street_name}}">
                            <input type="text" class="form-control" id="company_address" name='company_address'
                                placeholder="Adress information" value="{{optional($user->companyDetails)->address_info}}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-xxl-8 col-lg-8 col-md-8 col-sm-8 col-12">
                                <div class="produc-type">
                                    <label for="company_country" class="form-label">Country </label>
                                    <div class="appearnc-arrow">

                                    {{ html()->select('company_country', $countryList,old('country', optional($user->companyDetails)->country ?? null))
                                            ->id('company_country')
                                            ->class('form-select')
                                            ->placeholder(__('Select your country'))
                                            ->attribute('maxlength', 191) }}
                                    </div>
                                </div>

                            </div>
                            <div class="col-xxl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                            <div class="produc-type">
                                <label for="company_postal" class="form-label">Postal code </label>
                                <input type="text" class="form-control" id="company_postal" name='company_postal' placeholder="XXX XXX" value="{{optional($user->companyDetails)->postal_code}}">
                            </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                                <div class="produc-type">
                                    <label for="company_city" class="form-label">City </label>
                                    <input type="text" class="form-control" id="company_city" name='company_city' placeholder="City" value="{{optional($user->companyDetails)->city}}">
                                </div>
                            </div>
                            <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                            <div class="produc-type">
                                <label for="company_phone" class="form-label">Phone number </label>
                                <input type="text" class="form-control phoneBox companyCountry"   name="company_phone" id="company_phone"
                                placeholder="6544XXX90"  maxlength="15" value="{{optional($user->companyDetails)->phone}}">
                                <input type="hidden" id="companyCountryCode" name="companyCountryCode" class="countryHiddenCode"
                                                    value="{{ optional($user->companyDetails)->country_code ?: '44' }}">
                            </div>
                            </div>
                        </div>

                        </div>
                        <div class="userpersonal-changepassword mt-3">
                        <div class="ship-detailsuser">
                            <h2>Shipping details</h2>
                            <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1" {{ optional($user->primaryAddress)->is_primary == 1 ? 'checked' : '' }} id="agreedToTerms"
                                name="agreedToTerms">
                            <input type="hidden" name='addressid' value='{{optional($user->primaryAddress)->id}}' id='addressid' />
                            <label>Set this as default</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="produc-type">
                            <label for="shiping_company_name" class="form-label">Name of the company </label>
                            <input type="text" class="form-control" id="shiping_company_name" name='shiping_company_name'
                                placeholder="Write name of your company" value="{{optional($user->primaryAddress)->company_name}}">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="produc-type">
                            <label for="shiping_building" class="form-label">Shipping address </label>
                            <input type="text" class="form-control mb-1" id="shiping_building" name='shiping_building'
                                placeholder="House or Building Number and Street Name" value="{{optional($user->primaryAddress)->address_line_1}}">
                            <input type="text" class="form-control" id="shiping_address" name='shiping_address'
                                placeholder="Adress information" value="{{optional($user->primaryAddress)->address_line_2}}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-xxl-8 col-lg-8 col-md-8 col-sm-8 col-12">
                                <div class="produc-type">
                                    <label for="shiping_countryId" class="form-label">Country </label>
                                    <div class="appearnc-arrow">
                                        <select class="form-select" id="shiping_countryId" name="shiping_country" required>
                                            <option value="" selected>Select your country</option>
                                            @foreach ($countryList as $item)
                                                <option value="{{ $item }}"
                                                    {{ optional($user->primaryAddress)->country == $item ? 'selected' : '' }}>
                                                    {{ $item }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xxl-4 col-lg-4 col-md-4 col-sm-4 col-12">
                            <div class="produc-type">
                                <label for="shiping_postal" class="form-label">Postal code </label>
                                <input type="text" class="form-control" id="shiping_postal" name='shiping_postal' placeholder="XXX XXX" value="{{optional($user->primaryAddress)->postal_code}}">
                            </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                                <div class="produc-type">
                                    <label for="shiping_city" class="form-label">City </label>
                                    <input type="text" class="form-control mb-1" id="shiping_city" name='shiping_city'
                                        placeholder="City" value="{{optional($user->primaryAddress)->city}}">
                                </div>
                            </div>
                            <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                            <div class="produc-type">
                                <label for="company_phone" class="form-label">Phone number </label>
                                <input type="text" class="form-control phoneBox shipingCountry"  name="shiping_phone" id="shiping_phone" value="{{optional($user->primaryAddress)->phone_number}}"
                                placeholder="6544XXX90"  maxlength="15">
                                <input type="hidden" id="shipingCountryCode" class="countryHiddenCode" name="shipingCountryCode" value="{{ optional($user->primaryAddress)->country_code ?: '44' }}">
                            </div>
                            </div>
                        </div>

                        </div>

                        <div class="savechanges-userprofile">
                        <input type="hidden" name='user-id' value="{{$user->id}}">
                        <button type="submit" class="savechanges" id='comapnyChanges'>Save Changes</button>
                        </div>
                    </form>
                  </div>
                </div>
              </div>

            </div>
            <div class="tab-pane fade" id="payments" role="tabpanel" aria-labelledby="payments-tab">
              <div class="row justify-content-center">
                <div class="col-xxl-7 col-xl-8 col-lg-10">
                  <div class="userprofile-fixdata">
                    <div class="addpayment-detailcard">
                      <div class="addpayment-detailcard-headin">
                        <h2>Payment Details</h2>
                        <p>Update your payment information to ensure smooth transactions.</p>
                      </div>
                      <div class="addpayment-detailcard-headin">
                        <a data-bs-toggle="modal" href="#cardDetailsModal">ADD NEW</a>
                      </div>
                    </div>
                    <div id="cardContainer">
                        @foreach ($cardDetails as $cardEntry)
                        @php
                        $card = $cardEntry;
                        @endphp
                              <div class="paymentremove-cardadd @if($card['is_default']) active @endif" data-card-id="{{ $card['id']}}" onclick="selectCard('{{ $card['id'] }}')">
                                <div class="useredit-carddetails">
                                  <div class="pty-userromevecarddetails">
                                    <h2>{{ $loop->iteration }}.Payment Method</h2>
                                    <div class="remove-delete" onclick="deleteCard(event, '{{ $card['id']}}')">
                                      <img src="{{ asset('img/frontend/delete.svg')}}" class="img-fluid" alt="delet">
                                      <span>Remove </span>
                                    </div>
                                  </div>
                                  <div class="card-showdetails">
                                    <div class="card-showdetails-image">
                                      <img src="{{ asset('img/frontend/card-p.svg')}}" alt="card" class="img-fluid">
                                    </div>
                                    <div class="cardexpire-edit">
                                      <div class="usercard-showdetails">
                                        <h2>XXXX XXXX XXXX {{ $card['last4'] }}</h2>
                                        <span><strong>Expires:</strong> {{ $card['exp_month'] }}/{{ $card['exp_year'] }}</span>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>

                        @endforeach
                      </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="tab-pane fade" id="subscription" role="tabpanel" aria-labelledby="subscription-tab4">

              <section class="addednew-plans">
                <div class="container-fluid">
                  <div class="row">

                    <div class="toggle-container">
                      <span>I’m am a</span>
                      <div class="toggle">
                        @if(Auth::user()->role === 'buyer')
                            <button class="active buyerbutton" data-btn='buyer'>BUYER</button>
                        @elseif(Auth::user()->role === 'supplier')
                        <button class="active supplierbutton" data-btn='supplier'>SUPPLIER</button>
                        @elseif(Auth::user()->role === 'both')
                        <button id="buyerButton" class="active buyerbutton" data-btn='buyer'>BUYER</button>
                        <button id="supplierButton" class="inactive supplierbutton" data-btn='supplier'>SUPPLIER</button>
                        @endif
                      </div>
                    </div>
                  </div>
                </div>
              </section>
              <section class="pricing-plan-cricular paymentuser">
                <div class="container">
                  <div class="row justify-content-center">
                    <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12">
                        <div class="annual-weekdata supplierpln-subscrption">
                            <div class="supplier">
                                <div class="form-check form-switch">
                                    <label class="form-check-label" for="flexSwitchCheckDefault">Monthly</label>
                                    <input class="form-check-input" type="checkbox" role="switch"
                                        id="flexSwitchCheckSubscrption" checked="">
                                    <label class="form-check-label"
                                        for="flexSwitchCheckDefault">Annually</label>
                                </div>
                            </div>
                        </div>
                        @php
                            $currentPlan = Auth::user()->hasActiveSubscription();
                        @endphp
                        <div class="pricing-table" id="monthlySubsciption">

                            <div class="pricing-plan free-plan">
                                <div class="watch-icon">
                                    <img src="{{ asset('img/frontend/telegram.svg')}}" alt="watch-icon"
                                        class="img-fluid">
                                    <h2>CIRCULAR FREE</h2>
                                </div>
                                <p>Access to the world's first B2B procurement platform <br>for circular
                                    materials. </p>
                                        @if(!$currentPlan)
                                                <a href="javascript:void(0)" class="currentplan">Current plan</a>
                                        @endif
                                        <!--<a href="#">SUBSCRIBE</a>-->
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
                                    <img src="{{ asset('img/frontend/watch-icon.svg')}}" alt="watch-icon"
                                        class="img-fluid">
                                    <h2>CIRCULAR ACCELERATOR</h2>
                                </div>
                                <p>Access to the world's first B2B procurement platform <br>for circular
                                    materials. </p>

                                    @if($currentPlan && Auth::user()->role === 'buyer' && Auth::user()->subscription_type === 'month')
                                        <a href="javascript:void(0)" class="currentplan">Current plan</a>
                                    @elseif($currentPlan && (Auth::user()->role === 'buyer' || Auth::user()->role === 'both')  && Auth::user()->subscription_type === 'year')
                                        <a href="javascript:void(0)" class="buyerAcc">SUBSCRIBE</a>
                                    @elseif($currentPlan && (Auth::user()->role === 'both')  && (Auth::user()->subscription_type === 'year' || Auth::user()->subscription_type === 'month'))
                                        <a href="javascript:void(0)" class="buyerAcc">SUBSCRIBE</a>
                                    @else
                                        <form role="form" method="POST" id="payment-form"
                                            action="{{ route('frontend.buyer.makepayment') }}">
                                            @csrf
                                            <a href="javascript:void(0)" class="subscribeButton" data-plan="buyerMonthlyPlan"
                                                data-plan-name="CIRCULAR ACCELERATOR">SUBSCRIBE</a>
                                        </form>
                                    @endif
                                <div class="price-new">
                                    <h2> £{{$prices['buyerPlanStarterMonthly']['amount']}}<span>/month</span> </h2>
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
                                    <img src="{{ asset('img/frontend/cricular-transfrom.svg')}}"
                                        alt="watch-icon" class="img-fluid">
                                    <h2>Circular Transformation</h2>
                                </div>
                                <p>Services to achieve circularity across your supply chain with measuarable impact for ESG position.</p>
                                <a href="{{ route('frontend.page.buyerContactUs') }}">Contact us</a>
                                <div class="price-new">
                                    <h2 class="on-request"> On Request </h2>
                                </div>
                                <ul class="earlybirder-offer">
                                    <li>Accelerator program​</li>
                                    <li>Unlimited users per company account​</li>
                                    <li>Measure my impact</li>
                                    <li>ESG management module​</li>
                                    <li>Unlimited access to CS Support​</li>
                                </ul>                                
                            </div>


                        </div>

                        <div class="pricing-table" id="yearlySubscription" style="display: none">

                            <div class="pricing-plan free-plan">
                                <div class="watch-icon">
                                    <img src="{{ asset('img/frontend/telegram.svg')}}" alt="watch-icon"
                                        class="img-fluid">
                                    <h2>CIRCULAR FREE</h2>
                                </div>
                                <p>Access to the world's first B2B procurement platform <br>for circular
                                    materials. </p>
                                @if(!$currentPlan)
                                    <a href="javascript:void(0)" class="currentplan">Current plan</a>
                                @endif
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
                                    <img src="{{ asset('img/frontend/watch-icon.svg')}}" alt="watch-icon"
                                        class="img-fluid">
                                    <h2>CIRCULAR ACCELERATOR</h2>
                                </div>
                                <p>Access to the world's first B2B procurement platform <br>for circular
                                    materials. </p>

                                    @if($currentPlan && Auth::user()->role === 'buyer' && Auth::user()->subscription_type === 'year')
                                                <a href="javascript:void(0)" class="currentplan">Current plan</a>
                                    @elseif($currentPlan && Auth::user()->role === 'both' && (Auth::user()->subscription_type === 'year' || Auth::user()->subscription_type === 'month' ) && Auth::user()->subscription_name =='CIRCULAR ACCELERATOR')
                                        <a href="javascript:void(0)" class="buyerAcc">SUBSCRIBE</a>
                                    @else
                                    <form role="form" method="POST" id="payment-form"
                                        action="{{ route('frontend.buyer.makepayment') }}">
                                        @csrf
                                        <a href="javascript:void(0)" class="subscribeButton" data-plan="buyerYearlyPlan"
                                            data-plan-name="CIRCULAR ACCELERATOR">SUBSCRIBE</a>
                                    </form>
                                    @endif
                                <div class="special-offer">
                                    <div class="limited-time">
                                        <h2>£{{$prices['buyerPlanStarterYearly']['amount'] / 12}}</h2>
                                    </div>
                                    <div class="limited-time">
                                        <span>10% 0ff</span>
                                        <p>user/month annually £{{$prices['buyerPlanStarterYearly']['amount']}}</p>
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
                                    <img src="{{ asset('img/frontend/cricular-transfrom.svg')}}"
                                        alt="watch-icon" class="img-fluid">
                                    <h2>Circular Transformation</h2>
                                </div>
                                <p>Services to achieve circularity across your supply chain with measuarable impact for ESG position.</p>
                                <a href="{{ route('frontend.page.buyerContactUs') }}">Contact us</a>
                                <div class="price-new">
                                    <h2 class="on-request"> On Request </h2>
                                </div>
                                <ul class="earlybirder-offer">
                                    <li>Accelerator program​</li>
                                    <li>Unlimited users per company account​</li>
                                    <li>Measure my impact</li>
                                    <li>ESG management module​</li>
                                    <li>Unlimited access to CS Support​</li>
                                </ul>                                
                            </div>


                        </div>
                        <div class="payfurther-plan">
                            <p>Pay on an annual basis for a further 10% off, for both standard prices and early bird
                            packages.</p>
                        </div>
                    </div>
                  </div>
                </div>
                <section class="pr-makerequest annual-basics">
                    <div class="container">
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
                                        <p>£35 per additional logins, 3 logins at maximum</p>
                                    </div>
                                    <div class="feature fgg">
                                        <p>up to 3 users</p>
                                    </div>
                                    <div class="feature fgg">
                                        <p>up to 3 users</p>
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
                                        <p>Coming soon</p>
                                    </div>
                                    <div class="feature fgg">
                                        <p>Coming soon</p>
                                    </div>
                                    <div class="feature fgg">
                                        <p>Coming soon</p>
                                    </div>
                                </div>
                                <div class="feature-cricular">
                                    <div class="feature">
                                        <p class="ac-acess">Financial report​</p>
                                    </div>
                                    <div class="feature fgg">
                                        <p>Coming soon</p>
                                    </div>
                                    <div class="feature fgg">
                                        <p>Coming soon</p>
                                    </div>
                                    <div class="feature fgg">
                                        <p>Coming soon</p>
                                    </div>
                                </div>
                                <div class="secondary-sucess">
                                    <h2>Consultancy</h2>
                                </div>
                                <div class="feature-cricular">
                                    <div class="feature">
                                        <p class="ac-acess">Measure my impact</p>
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
                                        <p class="ac-acess">ESG/GHG reporting​</p>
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
                                </div>


                            </div>
                            <div class="multipulepayment-option">
                                <h6>PAYMENT METHODS</h6>
                                <img src="{{ asset('img/frontend/multi-payment.png')}}" class="img-fluid"
                                    alt="multi">
                            </div>
                        </div>

                    </div>
                </section>
              </section>


              <section class="pricing-plan-cricular sub-paymentuser" style="display: none">
              <section class="pricing-plan-cricular sub-paymentuser" style="display: none">
                <div class="container">
                  <div class="row justify-content-center">
                    <div class="col-md-12">
                        <div class="annual-weekdata supplierpln-subscrption">
                            <div class="supplier">
                                <div class="form-check form-switch">
                                    <label class="form-check-label" for="flexSwitchCheckDefault">Monthly</label>
                                    <input class="form-check-input" type="checkbox" role="switch"
                                        id="switchSupplierSubscription" checked="">
                                    <label class="form-check-label"
                                        for="flexSwitchCheckDefault">Annually</label>
                                </div>
                            </div>
                        </div>
                        <div class="pricing-table" id="monthlySubsciptionSupplier">

                            <div class="pricing-plan free-plan">
                                <div class="watch-icon">
                                    <img src="{{ asset('img/frontend/cricular-starter.svg')}}" alt="watch-icon"
                                        class="img-fluid">
                                    <h2>Circular Starter</h2>
                                </div>
                                <p>Get started and list your dead inventory and materials and let <br>PC find a
                                    Buyer. </p>
                                    @if($currentPlan && (Auth::user()->role === 'supplier' || Auth::user()->role === 'both') && Auth::user()->subscription_type === 'month' && Auth::user()->subscription_name === config('constant.SupplierPlan.starter'))
                                        <a href="javascript:void(0)" class="currentplan">Current plan</a>
                                    @elseif($currentPlan && (Auth::user()->role === 'supplier' || Auth::user()->role === 'both') && (Auth::user()->subscription_type === 'month'|| Auth::user()->subscription_type === 'year') && Auth::user()->subscription_name === config('constant.SupplierPlan.accelerator'))
                                        <a href="javascript:void(0)" class="subscribeBtnall">SUBSCRIBE</a>
                                    @elseif($currentPlan && (Auth::user()->role === 'supplier' || Auth::user()->role === 'both') && Auth::user()->subscription_type === 'year' && Auth::user()->subscription_name === config('constant.SupplierPlan.starter'))
                                        <a href="javascript:void(0)" class="subscribeBtstarter">SUBSCRIBE</a>
                                    @else
                                        <form role="form" method="POST" id="payment-form"
                                            action="{{ route('frontend.supplier.makepayment') }}">
                                            @csrf
                                            <a href="javascript:void(0)" class="subscribeButton" data-plan="supplerMonthlyStarterPlan"
                                                data-plan-name="Circular Starter">SUBSCRIBE</a>
                                        </form>
                                    @endif
                                <div class="price-new">
                                    <h2> £{{$prices['supplierStarterMonthly']['amount']}}<span>/month</span> </h2>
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
                                    <img src="{{ asset('img/frontend/save-data.svg')}}" class="img-fluid"
                                        alt="save">
                                </div>
                                <div class="accelator-new">
                                    <div class="watch-icon">
                                        <img src="{{ asset('img/frontend/watch-icon.svg')}}" alt="watch-icon"
                                            class="img-fluid">
                                        <h2>CIRCULAR ACCELERATOR</h2>
                                    </div>
                                    <p>Best for Brands and Manufacturers to 'source at scale' and<br>
                                        achieve 'significant environmental impact'.​</p>
                                        @if($currentPlan && (Auth::user()->role === 'supplier' || Auth::user()->role === 'both') &&
                                            Auth::user()->subscription_type === 'month' && Auth::user()->subscription_name ===
                                            config('constant.SupplierPlan.accelerator'))
                                            <a href="javascript:void(0)" class="currentplan">Current plan</a>
                                        @elseif($currentPlan && (Auth::user()->role === 'supplier' || Auth::user()->role === 'both') && (Auth::user()->subscription_type === 'year') && Auth::user()->subscription_name === config('constant.SupplierPlan.accelerator'))
                                            <a href="javascript:void(0)" class="subscribeBtnmonth">SUBSCRIBE</a>
                                        @else
                                            <form role="form" method="POST" id="payment-form"
                                                action="{{ route('frontend.supplier.makepayment') }}">
                                                @csrf
                                                <a href="javascript:void(0)" class="subscribeButton"
                                                    data-plan="supplercircularAcceleratorMonthlyPlan"
                                                    data-plan-name="CIRCULAR ACCELERATOR">SUBSCRIBE</a>
                                            </form>
                                        @endif
                                    <div class="price-new">
                                        <h2> £{{$prices['supplierAcceleratorMonthly']['amount']}}<span>user/month</span> </h2>
                                    </div>
                                    <ul>
                                        <li>Dashboard for purchase activities</li>
                                        <li>1 user per company account</li>
                                        <li>Full access to the secondary marketplace</li>
                                        <li>Inspiration page</li>
                                        <li>Access to CS Support 1 hour per month</li>
                                    </ul>
                                </div>
                            </div>

                            <div class="pricing-plan">
                                <div class="watch-icon">
                                    <img src="{{ asset('img/frontend/cricular-transfrom.svg')}}"
                                        alt="watch-icon" class="img-fluid">
                                    <h2>Circular Transformation</h2>
                                </div>
                                <p>Services to achieve circularity across your supply chain with measuarable impact for ESG position.</p>
                                <a href="{{ route('frontend.page.buyerContactUs') }}">Contact us</a>
                                <div class="price-new">
                                    <h2 class="on-request"> On Request </h2>
                                </div>
                                <ul class="earlybirder-offer">
                                    <li>Accelerator program​</li>
                                    <li>Unlimited users per company account​</li>
                                    <li>Waste management module​</li>
                                    <li>ESG management module​</li>
                                    <li>Unlimited access to CS Support​</li>
                                </ul>                               
                            </div>


                        </div>

                        <div class="pricing-table" id="yearlySubscriptionSupplier" style="display: none">

                            <div class="pricing-plan free-plan">
                                <div class="watch-icon">
                                    <img src="{{ asset('img/frontend/cricular-starter.svg')}}" alt="watch-icon"
                                        class="img-fluid">
                                    <h2>Circular Starter</h2>
                                </div>
                                <p>Get started and list your dead inventory and materials and let <br>PC find a
                                    Buyer. ​ </p>
                                    @if($currentPlan && (Auth::user()->role === 'supplier' || Auth::user()->role === 'both') &&
                                        Auth::user()->subscription_type === 'year' && Auth::user()->subscription_name ===
                                        config('constant.SupplierPlan.starter'))
                                        <a href="javascript:void(0)" class="currentplan">Current plan</a>
                                    @elseif($currentPlan && (Auth::user()->role === 'supplier' || Auth::user()->role === 'both') && (Auth::user()->subscription_type === 'month'|| Auth::user()->subscription_type === 'year') && Auth::user()->subscription_name === config('constant.SupplierPlan.accelerator'))
                                        <a href="javascript:void(0)" class="subscribeBtnall">SUBSCRIBE</a>
                                    @else
                                        <form role="form" method="POST" id="payment-form"
                                            action="{{ route('frontend.supplier.makepayment') }}">
                                            @csrf
                                            <a href="javascript:void(0)" class="subscribeButton" data-plan="supplerYearlyStarterPlan"
                                                data-plan-name="Circular Starter">SUBSCRIBE</a>
                                        </form>
                                    @endif
                                <div class="special-offer">
                                    <div class="limited-time">
                                        <h2>£{{ceil($prices['supplierStarterYearly']['amount'] / 12)}}</h2>
                                    </div>
                                    <div class="limited-time">
                                        <span>10% 0ff</span>
                                        <p>user/month annually £{{$prices['supplierStarterYearly']['amount']}}</p>
                                    </div>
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
                                    <img src="{{ asset('img/frontend/save-data.svg')}}" class="img-fluid"
                                        alt="save">
                                </div>
                                <div class="accelator-new">
                                    <div class="watch-icon">
                                        <img src="{{ asset('img/frontend/watch-icon.svg')}}" alt="watch-icon"
                                            class="img-fluid">
                                        <h2>CIRCULAR ACCELERATOR</h2>
                                    </div>
                                    <p>Best for Brands and Manufacturers to 'source at scale' and<br>
                                        achieve 'significant environmental impact'.​</p>
                                        @if($currentPlan && (Auth::user()->role === 'supplier' || Auth::user()->role === 'both') &&
                                            Auth::user()->subscription_type === 'year' && Auth::user()->subscription_name ===
                                                config('constant.SupplierPlan.accelerator'))
                                                <a href="javascript:void(0)" class="currentplan">Current plan</a>
                                        @else
                                            <form role="form" method="POST" id="payment-form"
                                                action="{{ route('frontend.supplier.makepayment') }}">
                                                @csrf
                                                <a href="javascript:void(0)" class="subscribeButton"
                                                    data-plan="supplercircularAcceleratorYearlyPlan"
                                                    data-plan-name="CIRCULAR ACCELERATOR">SUBSCRIBE</a>
                                            </form>
                                        @endif
                                    <div class="special-offer">
                                        <div class="limited-time">
                                            <h2>£{{$prices['supplierAcceleratorYearly']['amount'] / 12}}</h2>
                                        </div>
                                        <div class="limited-time">
                                            <span>10% 0ff</span>
                                            <p>user/month annually £{{$prices['supplierAcceleratorYearly']['amount']}}</p>
                                        </div>
                                    </div>
                                    <ul>
                                        <li>Dashboard for purchase activities</li>
                                        <li>1 user per company account</li>
                                        <li>Full access to the secondary marketplace</li>
                                        <li>Inspiration page</li>
                                        <li>Access to CS Support 1 hour per month</li>
                                    </ul>
                                </div>
                            </div>

                            <div class="pricing-plan">
                                <div class="watch-icon">
                                    <img src="{{ asset('img/frontend/cricular-transfrom.svg')}}"
                                        alt="watch-icon" class="img-fluid">
                                    <h2>Circular Transformation</h2>
                                </div>
                                <p>Services to achieve circularity across your supply chain with measuarable impact for ESG position.</p>
                                <a href="{{ route('frontend.page.buyerContactUs') }}">Contact us</a>
                                <div class="price-new">
                                    <h2 class="on-request"> On Request </h2>
                                </div>
                                <ul class="earlybirder-offer">
                                    <li>Accelerator program​</li>
                                    <li>Unlimited users per company account​</li>
                                    <li>Waste management module​</li>
                                    <li>ESG management module​</li>
                                    <li>Unlimited access to CS Support​</li>
                                </ul>                                
                            </div>
                        </div>
                        <div class="payfurther-plan">
                            <p>Pay on an annual basis for a further 10% off, for both standard prices and early bird
                            packages.</p>
                        </div>
                    </div>

                  </div>
                </div>

                <section class="pr-makerequest annual-basics">
                    <div class="container">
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
                                        <p class="ac-acess">Account access</p>
                                    </div>
                                    <div class="feature fgg">
                                        <p>£35 per additional logins, 3 logins at maximum​</p>
                                    </div>
                                    <div class="feature fgg">
                                        <p>up to 3 users​</p>
                                    </div>
                                    <div class="feature fgg">
                                        <p>unlimited</p>
                                    </div>
                                </div>
                                <div class="secondary-sucess">
                                    <h2>SCALE YOUR BUSINESS</h2>
                                </div>
                                <div class="feature-cricular">
                                    <div class="feature">
                                        <p class="ac-acess">Stocklist management</p>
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
                                        <p class="ac-acess">Sample management</p>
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
                                        <p class="ac-acess">Bookmark client</p>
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
                                        <p class="ac-acess">Replies to request for quotation (RFQ)</p>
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
                                        <p class="ac-acess">Dashboard for sales activities</p>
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
                                        <p>Coming soon</p>
                                    </div>
                                    <div class="feature fgg">
                                        <p>Coming soon</p>
                                    </div>
                                    <div class="feature fgg">
                                        <p>Coming soon</p>
                                    </div>
                                </div>
                                <div class="feature-cricular">
                                    <div class="feature">
                                        <p class="ac-acess">Financial report</p>
                                    </div>
                                    <div class="feature fgg">
                                        <p>Coming soon</p>
                                    </div>
                                    <div class="feature fgg">
                                        <p>Coming soon</p>
                                    </div>
                                    <div class="feature fgg">
                                        <p>Coming soon</p>
                                    </div>
                                </div>
                                <div class="secondary-sucess">
                                    <h2>Consultancy</h2>
                                </div>

                                <div class="feature-cricular">
                                    <div class="feature">
                                        <p class="ac-acess">Waste management</p>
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
                                        <p class="ac-acess">ESG/GHG reporting</p>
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
                                        <p>unlimited​​</p>
                                    </div>
                                </div>


                            </div>
                            <div class="multipulepayment-option">
                                <h6>PAYMENT METHODS</h6>
                                <img src="{{ asset('img/frontend/multi-payment.png')}}" class="img-fluid"
                                    alt="multi">
                            </div>
                        </div>
                    </div>
                </section>
              </section>





            </div>
            <div class="tab-pane fade" id="legals" role="tabpanel" aria-labelledby="legals-tab6">
              <div class="row mt-5">
                <div class="col-xxl-2 col-lg-3 col-md-5 col-sm-12">
                  <div class="terms-condtion terms-behavour">
                    <ul class="terms-option">
                      <li class="active">
                        <a href="javacript:void(0)" data-active='Terms'>Terms and Conditions</a>
                      </li>
                      <li>
                        <a href="javacript:void(0)" data-active='Policy'>Privacy policy</a>
                      </li>
                      <li>
                        <a href="javacript:void(0)" data-active='Agreements'>Additional agreements</a>
                      </li>
                    </ul>
                  </div>
                </div>
                <div class="col-xl-10 col-lg-9 col-md-7 col-sm-12">
                  <div class="terms-content terms-condtion">
                    {!! $terms['content'] ?? 'Content not available' !!}
                  </div>

                  <div class="terms-content privacy-policy" style="display: none">
                    {!! $privacy['content'] ?? 'Content not available' !!}
                  </div>

                  <div class="terms-content addition-aggrement" style="display: none">
                    {!! $additionalAgreements['content'] ?? 'Content not available' !!}
                  </div>
                </div>
              </div>

            </div>
            <div class="tab-pane fade" id="billing" role="tabpanel" aria-labelledby="billing-tab7">

              <div class="row justify-content-center">
                <div class="col-xxl-7 col-xl-8 col-lg-10">
                  <div class="userprofile-fixdata">
                    <form id="formBilling">
                        <div class="userpersonal-changepassword mt-3">
                        <div class="ship-detailsuser sameaddress">
                            <h2>Billing details</h2>
                            @if($user->companyDetails)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="1" id="getCompanyDetails"
                                    name="getCompanyDetails">
                                    <label>Same as company address.</label>
                                </div>
                            @endif

                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="defaulSetbilling"
                                name="defaulSetbilling" value="1"
                                {{ optional($user->billingDetails)->is_primary == 1 ? 'checked' : '' }}>
                                <input type="hidden" id="billing_id"
                                name="billing_id" value="{{ optional($user->billingDetails)->id }}"
                                >
                            <label>Set as default.</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="produc-type">
                            <label for="billing_vat" class="form-label">Company’s Tax or VAT number </label>
                            <input type="text" class="form-control" id="billing_vat" name="billing_vat"
                                placeholder="Company’s Tax or VAT number" value='{{optional($user->billingDetails)->tax_vat_id}}'>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="produc-type">
                            <label for="billing_company" class="form-label">Company Name </label>
                            <input type="text" class="form-control" id="billing_company" name="billing_company"
                                placeholder="Name of the company" value='{{optional($user->billingDetails)->company_name}}'>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="produc-type">
                            <label for="billing_street" class="form-label">Company billings address </label>
                            <input type="text" class="form-control mb-1" id="billing_street" name="billing_street"
                                placeholder="House or Building Number and Street Name" value='{{optional($user->billingDetails)->address_line_1}}'>
                            <input type="text" class="form-control" id="billing_address" name="billing_address"
                                placeholder="Area" value='{{optional($user->billingDetails)->address_line_2}}'>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                            <div class="produc-type">
                                <label for="billing_city" class="form-label">City </label>
                                <input type="text" class="form-control"  placeholder="City" id="billing_city" name="billing_city" value='{{optional($user->billingDetails)->city}}'>
                            </div>
                            </div>
                            <div class="col-md-6">
                            <div class="produc-type">
                                <label for="billing_postal" class="form-label">Postal code </label>
                                <input type="text" class="form-control" id="billing_postal" placeholder="XXX XXX" name="billing_postal" value='{{optional($user->billingDetails)->postal_code}}'>
                            </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                            <div class="produc-type">
                                <label for="billing_country" class="form-label">Country </label>
                                <div class="appearnc-arrow">

                                {{-- html()->select('billing_country', $countryList,old('country', optional($user->billingDetails)->country ?? null))
                                            ->id('billing_country')
                                            ->class('form-select')
                                            ->placeholder(__('Select your country'))
                                            ->attribute('maxlength', 191) --}}
                                            <select class="form-select" id="billing_country" name="billing_country" required>
                                                <option value="" selected>Select your country</option>
                                                @foreach ($countryList as $item)
                                                    <option value="{{ $item }}"
                                                        {{ optional($user->billingDetails)->country == $item ? 'selected' : '' }}>
                                                        {{ $item }}
                                                    </option>
                                                @endforeach
                                            </select>
                                </div>
                            </div>
                            </div>
                        </div>
                        </div>
                        <div class="savechanges-userprofile">
                            <input type="hidden" name="user-id" value="{{$user->id}}">
                            <button type="submit" class="savechanges" id="billingChanges">Save Changes</button>
                        </div>
                    </form>
                  </div>
                </div>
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
                <img src="/img/frontend/close-cross.svg" alt="">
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

<script src="{{asset('js/frontend/intlTelInput.min.js') }}"></script>
<script src="https://js.stripe.com/v3/"></script>

<script>
    $(document).ready(function () {
        var userRole = "{{ auth()->check() ? auth()->user()->role : '' }}";


        let page = getQueryParam("page");
        var currentPath = window.location.pathname;
        if (!page) {
            page = 'profile';
            setQueryParam("page", page);
        }
        activateTab(page);

        document.querySelectorAll('.phoneBox').forEach(function(input) {
            input.addEventListener('input', function(e) {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
        });
        $(".setting-link").click(function () {
            let selectedPage = $(this).attr("data-bs-target").replace("#", "");
            setQueryParam("page", selectedPage);
        });

        var profile_phone_input = document.querySelector("#profile_phone");
        let itiProfile = window.intlTelInput(profile_phone_input, {
                initialCountry: 'gb',
                separateDialCode: true,
                containerClass: "phoneClass",
                loadUtilsOnInit: true,
        });
        // Event listener for country change
        profile_phone_input.addEventListener('countrychange', function() {
            let countryCode = itiProfile.getSelectedCountryData().dialCode;
            $('#countryCode').val(countryCode);
        });

        let userCountryCode = "{{ $user->country_code }}";
        document.querySelectorAll('.iti__country').forEach(function(country) {
                let dialCode = country.getAttribute("data-dial-code");
                let countryCodeName = country.getAttribute("data-country-code");
                if (dialCode === userCountryCode) {
                    itiProfile.setCountry(countryCodeName);
                }
        });


        var company_phone_input = document.querySelector("#company_phone");
        let itiCompany = window.intlTelInput(company_phone_input, {
                initialCountry: 'gb',
                separateDialCode: true,
                containerClass: "phoneClass",
                loadUtilsOnInit: true,
        });
        // Event listener for country change
        company_phone_input.addEventListener('countrychange', function() {
            let countryCode = itiCompany.getSelectedCountryData().dialCode;
            $('#companyCountryCode').val(countryCode);
        });

        let companyCountryCodes = "{{ optional($user->companyDetails)->country_code}}";
        document.querySelectorAll('.iti__country').forEach(function(country) {
                let dialCode = country.getAttribute("data-dial-code");
                let countryCodeName = country.getAttribute("data-country-code");

                if (dialCode === companyCountryCodes) {
                    itiCompany.setCountry(countryCodeName);
                }
        });

        var shiping_phone_input = document.querySelector("#shiping_phone");
        let itiShiping = window.intlTelInput(shiping_phone_input, {
                initialCountry: 'gb',
                separateDialCode: true,
                containerClass: "phoneClass",
                loadUtilsOnInit: true,
        });
        // Event listener for country change
        shiping_phone_input.addEventListener('countrychange', function() {
            let countryCode = itiShiping.getSelectedCountryData().dialCode;
            $('#shipingCountryCode').val(countryCode);
        });

        let shipingntryCode = "{{ optional($user->primaryAddress)->country_code}}";
        document.querySelectorAll('.iti__country').forEach(function(country) {
                let dialCode = country.getAttribute("data-dial-code");
                let countryCodeName = country.getAttribute("data-country-code");

                if (dialCode === shipingntryCode) {
                    itiShiping.setCountry(countryCodeName);
                }
        });

        $('#countryId').on('change', function() {
            let countryId = $(this).val();
           $('#city').removeClass('error');
           $('#city').attr('aria-invalid','flase');
           $('#city-error').hide();

            if (countryId) {
                cityListGet(countryId,'city');
            } else {
                $('#city').empty().append('<option value="">Select City</option>');
            }
        });

        $('#uploadPhoto').change(function (event) {
            let file = event.target.files[0];

            if (file) {
                let fileType = file.type;
                let fileSize = file.size;
                let allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
                let maxSize = 5 * 1024 * 1024;


                if (!allowedTypes.includes(fileType)) {
                    alert('Only PNG, JPG, and JPEG formats are allowed.');
                    $(this).val('');
                    return;
                }

                // // Validate file size
                if (fileSize > maxSize) {
                    alert('File size must be less than 5MB.');
                    $(this).val('');
                    return;
                }

                let reader = new FileReader();
                reader.onload = function (e) {
                    $('#clearImage').attr('data-img',$('.imgPreview').attr('src'));
                    $('.imgPreview').attr('src', e.target.result);

                };
                reader.readAsDataURL(file);
            }
        });

        $('#clearImage').click(function(){

            let imgUrl =$(this).attr('data-img');
            if (imgUrl && imgUrl.length > 0) {
                $('#uploadPhoto').val('');
                $('.imgPreview').attr('src', imgUrl);

            }

        });


        $('#replacePhoto').click(function () {
            $('#uploadPhoto').trigger('click');
        });


         // Custom email validation method
         jQuery.validator.addMethod("validate_email", function (value, element) {
            if (/^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/.test(value)) {
                return true;
            } else {
                return false;
            }
        });

        // Custom method for phone validation using intl-tel-input
        $.validator.addMethod("phoneValid", function(value, element) {
            return iti.isValidNumber();
        }, "Please enter a valid phone number");

        jQuery.validator.addMethod("lettersonly", function (value, element) {
            return this.optional(element) || /^[a-zA-Z\s]+$/.test(value);
        });

        $('#getCompanyDetails').on('click', function() {
            $('#billing_company').val($('#company_name').val());
            $('#billing_street').val($('#company_building').val());
            $('#billing_address').val($('#company_address').val());
            $('#billing_country').val($('#company_country').val());
            $('#billing_postal').val($('#company_postal').val());
            $('#billing_city').val($('#company_city').val());
            //alert($('#company_country').val());
        });

        $("#formProfile").validate({
            rules: {
                first_name: { required: true,lettersonly: true },
                last_name: { required: true,lettersonly: true },
                profile_email: {
                    required: true,
                    validate_email:true
                },
                countryId: {
                    required: true
                },
                city: {
                    required: true,
                },
                phone: {
                    required: true,
                    minlength: 8,
                    maxlength: 16,
                    digits: true,
                },
                profile_compnay: {
                    required: true,
                    lettersonly: true
                },
                profile_job: {
                    required: true,
                    lettersonly: true
                }
            },
            messages: {
                first_name: {
                    required: "This field can’t be empty",
                    lettersonly: "This field can only contain letters"
                },
                last_name: {
                    required: "This field can’t be empty",
                    lettersonly: "This field can only contain letters"
                },
                profile_compnay: {
                    required: "This field can’t be empty",
                    lettersonly: "This field can only contain letters"
                },
                profile_job: {
                    required: "This field can’t be empty",
                    lettersonly: "This field can only contain letters"
                },
                city: {
                    required: "This field can’t be empty",
                },
                phone: {
                    required: "This field can’t be empty",
                    minlength: "The phone number must be at least 8 digits long",
                    maxlength: "The phone number cannot be more than 16 digits long",
                    digits: "Please enter only digits",
                },
                countryId: "Please select a country",
                profile_email: {
                    required: "Please enter an email",
                    validate_email:"Please enter a valid email address."
                },
            },
            errorPlacement: function(error, element) {
                if (element.attr("name") == "phone") {
                    error.insertAfter("#countryCode");
                } else {
                    error.insertAfter(element);
                }
            }
        });

        $("#formProfile").submit(function(event) {
            event.preventDefault();

             if ($(this).valid()) {

                let profileData = new FormData();

                profileData.append('first_name', $('#profile_firstName').val());
                profileData.append('last_name', $('#profile_LastName').val());
                profileData.append('profile_job', $('#profile_job').val());
                profileData.append('company_name', $('#profile_compnay').val());
                profileData.append('phone', $('#profile_phone').val());
                profileData.append('countryCode', $('#countryCode').val());
                profileData.append('country', $('#countryId').val());
                profileData.append('city', $('#city').val());
                profileData.append('userID', $('#userID').val());

                let fileInput = $('#uploadPhoto')[0].files[0];
                if (fileInput) {
                    profileData.append('profile_img', fileInput);
                }

                let routeUrl;

                if (userRole === 'buyer') {
                    routeUrl = "{{ route('frontend.buyer.profileUpdate') }}";
                } else {
                    routeUrl = "{{ route('frontend.supplier.profileUpdate') }}";
                }

                $.ajax({
                    url: routeUrl,
                    type: "POST",
                    data: profileData,
                    contentType: false,
                    processData: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function() {
                        $(".loderClass").show();
                    },
                    complete: function() {
                        $(".loderClass").hide();
                    },
                    success: function(response) {
                        if (response.success === true || response.success === "true") {
                            toastr.success(response.message,'success');
                        } else {
                            toastr.error(response.message);
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 419) {
                            toastr.error('Session expired. Please log in again.');
                            location.reload();
                        } else {
                            toastr.error('An error occurred.');
                            console.error('An error occurred:', xhr);
                        }
                    }
                });
             }
        });

        $('#updatePassword').click(function (e) {
            e.preventDefault();

            let currentPass = $('#current-password').val().trim();
            let newPass = $('#new-password').val().trim();
            let confirmNewPass = $('#confirm-new-password').val().trim();
            let user_ID = $('#userID').val();

            let errorCurrent = false;
            let errorNew = false;
            let errorConfirm = false;

            // Remove previous error messages
            $('#current-password').next('.error').remove();
            $('#new-password').next('.error').remove();
            $('#confirm-new-password').next('.error').remove();
            $('.input-wrapper-current').next('label.error').remove();
            $('.input-wrapper-new').next('label.error').remove();
            $('.input-wrapper-confirm-new').next('label.error').remove();

            // Validate Current Password
            if (currentPass === '') {
                errorCurrent = true;
                $('<label class="error" for="current-password">Please enter the current password</label>')
                    .insertAfter('.input-wrapper-current');
            } else if (currentPass.length < 8) {
                errorCurrent = true;
                $('<label class="error" for="current-password">Your password must be at least 8 characters long</label>')
                    .insertAfter('.input-wrapper-current');
            }

            // Validate New Password
            if (newPass === '') {
                errorNew = true;
                $('<label class="error" for="new-password">Please enter a new password</label>')
                    .insertAfter('.input-wrapper-new');
            } else if (newPass.length < 8) {
                errorNew = true;
                $('<label class="error" for="new-password">Your password must be at least 8 characters long</label>')
                    .insertAfter('.input-wrapper-new');
            }

            // Validate Confirm New Password
            if (confirmNewPass === '') {
                errorConfirm = true;
                $('<label class="error" for="confirm-new-password">Please enter confirm password</label>')
                    .insertAfter('.input-wrapper-confirm-new');
            } else if (confirmNewPass !== newPass) {
                errorConfirm = true;
                $('<label class="error" for="confirm-new-password">Passwords do not match</label>')
                    .insertAfter('.input-wrapper-confirm-new');
            }

            // If no errors, proceed with AJAX call
            if (!errorCurrent && !errorNew && !errorConfirm) {
                let routeUrl;

                if (userRole === 'buyer') {
                    routeUrl = "{{ route('frontend.buyer.profilePasswordUpdate') }}";
                } else {
                    routeUrl = "{{ route('frontend.supplier.profilePasswordUpdate') }}";
                }
                $.ajax({
                    url: routeUrl,
                    type: "POST",
                    data: {
                        'old_password': currentPass,
                        'new_password': newPass,
                        'userID': user_ID
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function () {
                        $(".loderClass").show();
                    },
                    complete: function () {
                        $(".loderClass").hide();
                    },
                    success: function (response) {
                        if (response.status === true || response.status === "true") {
                            toastr.success(response.message, 'Success');
                        } else {
                            toastr.error(response.message);
                        }

                        // Clear password fields after success
                        $('#current-password').val('');
                        $('#new-password').val('');
                        $('#confirm-new-password').val('');
                    },
                    error: function (xhr) {
                        if (xhr.status === 419) {
                            toastr.error('Session expired. Please log in again.');
                            location.reload();
                        } else {
                            toastr.error('An error occurred.');
                            console.error('An error occurred:', xhr);
                        }
                    }
                });
            }
        });



        $("#formCompany").validate({
            rules: {
                company_name: { required: true,},
                company_building: { required: true},
                company_address: {required: true,},
                company_country: {required: true},
                company_city: {required: true},
                company_postal: {required: true},
                company_phone: {
                    minlength: 8,
                    maxlength: 16,
                    digits: true,

                },
                shiping_company_name: { required: true,},
                shiping_building: { required: true},
                shiping_address: {required: true,},
                shiping_country: {required: true},
                shiping_city: {required: true},
                shiping_postal: { required: true},
                shiping_phone: {
                    minlength: 8,
                    maxlength: 16,
                    digits: true,
                }
            },
            messages: {
                company_name: {
                    required: "This field can’t be empty",
                },
                company_building: {
                    required: "This field can’t be empty",
                },
                company_address: {
                    required: "This field can’t be empty",
                },
                company_city: {
                    required: "This field can’t be empty",
                },
                company_phone: {
                    required: "This field can’t be empty",
                    minlength: "The phone number must be at least 8 digits long",
                    minlength: "The phone number cannot be more than 16 digits long",
                    digits: "Please enter only digits",
                },
                company_country: "Please select a country",
                company_postal: {
                    required: "This field can’t be empty"
                },

                shiping_company_name: {
                    required: "This field can’t be empty",
                },
                shiping_building: {
                    required: "This field can’t be empty",
                },
                shiping_address: {
                    required: "This field can’t be empty",
                },
                shiping_city: {
                    required: "This field can’t be empty",
                },
                shiping_phone: {
                    required: "This field can’t be empty",
                    minlength: "The phone number must be at least 8 digits long",
                    minlength: "The phone number cannot be more than 16 digits long",
                    digits: "Please enter only digits",
                },
                shiping_country: "Please select a country",
                shiping_postal: {
                    required: "This field can’t be empty"
                },
            },
            errorPlacement: function(error, element) {
                if (element.attr("name") == "company_building") {
                    error.insertAfter("#company_building");
                } else if (element.attr("name") == "company_address") {
                    error.insertAfter("#company_address");
                } else {
                    error.insertAfter(element);
                }
            }

        });

        $("#formCompany").submit(function(event) {
            event.preventDefault();

             if ($(this).valid()) {

                let routeUrl;

                if (userRole === 'buyer') {
                    routeUrl = "{{ route('frontend.buyer.companyUpdate') }}";
                } else {
                    routeUrl = "{{ route('frontend.supplier.companyUpdate') }}";
                }


                $.ajax({
                    url: routeUrl,
                    type: "POST",
                    data: $(this).serialize(),
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function() {
                        $(".loderClass").show();
                    },
                    complete: function() {
                        $(".loderClass").hide();
                    },
                    success: function(response) {
                        if (response.success === true || response.success === "true") {
                            toastr.success(response.message,'success');
                        } else {
                            toastr.error(response.message);
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 419) {
                            toastr.error('Session expired. Please log in again.');
                            location.reload();
                        } else {
                            toastr.error('An error occurred.');
                            console.error('An error occurred:', xhr);
                        }
                    }
                });
             }
        });


        $("#formBilling").validate({
            rules: {
                billing_vat:{ required: true},
                billing_company: { required: true},
                billing_street: { required: true},
                billing_address: {required: true,},
                billing_country: {required: true},
                billing_city: {required: true},
                billing_postal: {required: true},
            },
            messages: {
                billing_vat: {required: "This field can’t be empty"},
                billing_company: {required: "This field can’t be empty"},
                billing_street: {required: "This field can’t be empty"},
                billing_address: {required: "This field can’t be empty"},
                billing_city: {required: "This field can’t be empty"},
                billing_country: {required:"Please select a country"},
                billing_postal: {required: "This field can’t be empty"},
            },
            errorPlacement: function(error, element) {
                if (element.attr("name") == "billing_street") {
                    error.insertAfter("#billing_address");
                }else {
                    error.insertAfter(element);
                }
            }
        });

        $("#formBilling").submit(function(event) {
            event.preventDefault();

             if ($(this).valid()) {
                    let routeUrl;

                    if (userRole === 'buyer') {
                        routeUrl = "{{ route('frontend.buyer.billingUpdate') }}";
                    } else {
                        routeUrl = "{{ route('frontend.supplier.billingUpdate') }}";
                    }

                $.ajax({
                    url: routeUrl,
                    type: "POST",
                    data: $(this).serialize(),
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function() {
                        $(".loderClass").show();
                    },
                    complete: function() {
                        $(".loderClass").hide();
                    },
                    success: function(response) {
                        if (response.success === true || response.success === "true") {
                            toastr.success(response.message,'success');
                        } else {
                            toastr.error(response.message);
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 419) {
                            toastr.error('Session expired. Please log in again.');
                            location.reload();
                        } else {
                            toastr.error('An error occurred.');
                            console.error('An error occurred:', xhr);
                        }
                    }
                });
             }
        });



        if (currentPath === "/supplier/profile") {
            $('.paymentuser').hide();
            $('.sub-paymentuser').show();
            $(".toggle button").removeClass("active").addClass("inactive");
            $(".toggle button[data-btn='supplier']").removeClass("inactive").addClass('active');


        }else{
            $('.paymentuser').show();
            $('.sub-paymentuser').hide();
            $(".toggle button").removeClass("active").addClass("inactive");
            $(".toggle button[data-btn='buyer']").removeClass("inactive").addClass('active');
        }

        $(".toggle button").click(function () {
            $(".toggle button").removeClass("active").addClass("inactive");
            $(this).addClass("active").removeClass("inactive");

            let target = $(this).data("btn") === "buyer" ? ".paymentuser" : ".sub-paymentuser";
            $(".paymentuser, .sub-paymentuser").hide();
            $(target).show();
        });

        $("#flexSwitchCheckSubscrption").change(function() {
            if ($(this).is(":checked")) {
                $("#monthlySubsciption").show();
                $("#yearlySubscription").hide();

            } else {
                $("#yearlySubscription").show();
                $("#monthlySubsciption").hide();
            }
        });

        $("#switchSupplierSubscription").change(function() {
            if ($(this).is(":checked")) {
                $("#monthlySubsciptionSupplier").show();
                $("#yearlySubscriptionSupplier").hide();
            } else {

                $("#yearlySubscriptionSupplier").show();
                $("#monthlySubsciptionSupplier").hide();
            }
        });

        $(".buyerAcc").click(function (event) {
            event.preventDefault();
            toastr.error('You already have the Yearly Circular Accelerator plan.');
        });

        $(".subscribeBtnall").click(function (event) {
            event.preventDefault();
            toastr.error('You already have the Circular Accelerator plan.');
        });

        $('.currentplan').click(function(event){

            event.preventDefault();
            let mes =$(this).siblings('.watch-icon').find('h2').text().toLowerCase();
                mes= mes.replace(/\b\w/g, function (char) {
                return char.toUpperCase();
            });
            toastr.success('You already have the '+mes+' plan.');
        });

        $(".subscribeBtnmonth").click(function (event) {
            event.preventDefault();
            toastr.error('You already have the Yearly Circular Accelerator plan.');
        });

        $(".terms-option li").click(function () {
            $(".terms-option li").removeClass("active");
            $(this).addClass("active");

            let selectedOption = $(this).find("a").data("active");
            $('.terms-content').hide();
            if(selectedOption=='Policy'){
                $('.privacy-policy').show();
            }else if(selectedOption=='Terms'){
                $('.terms-condtion').show();
            }else{
                $('.addition-aggrement').show();

            }
        });

        function getQueryParam(param) {
            const urlParams = new URLSearchParams(window.location.search);
            return urlParams.get(param);
        }

        function setQueryParam(param, value) {
            const urlParams = new URLSearchParams(window.location.search);
            urlParams.set(param, value);
            window.history.replaceState({}, '', `${window.location.pathname}?${urlParams.toString()}`);
           // $('.error:visible').text('').hide();
           $('label.error:visible').text('').hide();
        }

        function activateTab(tabID) {
            $(".nav-link").removeClass("active").attr("aria-selected", "false");
            $(".tab-pane").removeClass("show active");

            let selectedTab = $(".nav-link[data-bs-target='#" + tabID + "']");
            let selectedContent = $("#" + tabID);

            if (selectedTab.length && selectedContent.length) {
                selectedTab.addClass("active").attr("aria-selected", "true");
                selectedContent.addClass("show active");
            }
        }

        function cityListGet(countryId,cityID){

            // Make AJAX request to fetch cities for selected country
            $.ajax({
                    url: '/cities-by-country/' + countryId,
                    method: 'GET',
                    beforeSend: function() {
                        $(".loderClass").show();
                    },
                    complete: function() {
                        $(".loderClass").hide();
                    },
                    success: function(response) {
                        $('#'+cityID).empty();
                        $('#'+cityID).append('<option value="">Select City</option>');
                        response.forEach(function(city) {
                            $('#'+cityID).append('<option value="' + city.id + '">' + city.name + '</option>');
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching cities: ' + error);
                        alert('Sorry, there was an error fetching cities.');
                    }
            });

        }

    });

        // Handle password visibility toggle
    $('#toggle-password').click(function() {
        var passwordInput = $('#current-password');
        if (passwordInput.attr('type') === 'password') {
            passwordInput.attr('type', 'text');
        } else {
            passwordInput.attr('type', 'password');
        }
    });

    $('#confirm-password').click(function() {
        var passwordInput = $('#new-password');
        if (passwordInput.attr('type') === 'password') {
            passwordInput.attr('type', 'text');
        } else {
            passwordInput.attr('type', 'password');
        }
    });

    $('#confirm-new-password-toggle').click(function() {
        var passwordInput = $('#confirm-new-password');
        if (passwordInput.attr('type') === 'password') {
            passwordInput.attr('type', 'text');
        } else {
            passwordInput.attr('type', 'password');
        }
    });

    document.querySelectorAll('.subscribeButton').forEach(button => {
        button.addEventListener('click', function (event) {
            event.preventDefault();

            const planType = this.getAttribute('data-plan');
            const planName = this.getAttribute('data-plan-name');

            const form = this.closest('form');
            const url = form.action;
            $('.loderClass').show();
            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ planType: planType, planName: planName }) // Send the plan type dynamically
            })
            .then(response => response.json())
            .then(data => {
                $('.loderClass').hide();
                if (data.status === 'success') {
                    window.location.href = data.redirect_url; // Redirect to Stripe Checkout
                } else {
                    alert(data.message); // Display error message
                }
            })
            .catch(error => {
                console.error('Payment failed:', error);
            });
        });
    });


    /**********Stripe****************/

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

    function resetStripeForm() {
        cardNumber.clear();
        cardExpiry.clear();
        cardCvc.clear();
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
        } else
        {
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
                        $(".paymentremove-cardadd").removeClass("active");

                        const cardBrandImg = result.card.brand === "visa"
                            ? `<img src="{{ asset('img/frontend/visa.png') }}" class="img-fluid" alt="payment-card">`
                            : result.card.brand === "amex"
                            ? `<img src="{{ asset('img/frontend/payment-card.png') }}" class="img-fluid" alt="payment-card">`
                            : result.card.brand === "mastercard"
                            ? `<img src="{{ asset('img/frontend/master.png') }}" class="img-fluid" alt="payment-card">`
                            : `<span>${result.card.brand}</span>`;

                        // const newCardHTML = `
                        // <div class="ghtyu-gu active" onclick="selectCard('${result.card.id}')" data-card-id="${result.card.id}" id="defalutCardId">
                        //     <div class="payment-onwardlist">
                        //         <div class="paymentcard-image">
                        //             ${cardBrandImg}
                        //             <h6>XXXX XXXX XXXX ${result.card.last4}</h6>
                        //         </div>
                        //         <div class="card-expiredate">
                        //             <h6>Expires: <span>${result.card.exp_month}/${String(result.card.exp_year).slice(-2)}</span></h6>
                        //         </div>
                        //         <a href="javascript:void(0)" class="card-expiredate" onclick="deleteCard(event, '${result.card.id}')">
                        //             <i class="fa-solid fa-trash"></i>
                        //             <h5>Delete</h5>
                        //         </a>
                        //     </div>
                        // </div>`;

                        const newCardHTML = `<div class="paymentremove-cardadd active" data-card-id="${result.card.id}" onclick="selectCard('${result.card.id}')">
                                <div class="useredit-carddetails">
                                  <div class="pty-userromevecarddetails">
                                    <h2>1.Payment Method</h2>
                                    <div class="remove-delete" onclick="deleteCard(event, '${result.card.id}')">
                                      <img src="{{ asset('img/frontend/delete.svg')}}" class="img-fluid" alt="delet">
                                      <span>Remove </span>
                                    </div>
                                  </div>
                                  <div class="card-showdetails">
                                    <div class="card-showdetails-image">
                                      <img src="{{ asset('img/frontend/card-p.svg')}}" alt="card" class="img-fluid">
                                    </div>
                                    <div class="cardexpire-edit">
                                      <div class="usercard-showdetails">
                                        <h2>XXXX XXXX XXXX ${result.card.last4}</h2>
                                        <span><strong>Expires:</strong> ${result.card.exp_month}/${result.card.exp_year}</span>
                                      </div>
                                    </div>
                                  </div>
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
        let cardElement = $(`.paymentremove-cardadd[data-card-id="${cardId}"]`);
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
                    $(".paymentremove-cardadd").removeClass("active");
                    $(".paymentremove-cardadd[data-card-id='" + cardId + "']").addClass("active");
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
        let cardElement = $(`.paymentremove-cardadd[data-card-id="${cardId}"]`);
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
                    $('.paymentremove-cardadd[data-card-id="' + cardId + '"]').remove();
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
</script>

@endsection
