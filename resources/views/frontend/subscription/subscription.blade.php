@extends('frontend.layouts.app')
@section('content')
@php
$SubscriptionHistoryData = \App\Models\SubscriptionHistory::where('user_id', Auth::user()->id)->where('expire_date', '>', now())->orderByDesc('expire_date')->first();

$planName = request()->query('plan_name');

@endphp
<section class="dashboard dashboardpage">
    <div class="container-fluid px-3 px-xl-4">
        <div class="product-searchpage">
            @include('frontend.includes.sidebar')
            <div class="right-products pt-4 pt-xl-5 addednew-plans pricing-plan-cricular">
                <div class="container-fluid">
                    <div class="row">
                        <div class="new-plan">
                            <h6>Plans</h6>
                            <p>Find the right plan to unlock the potential of circular materials. Whether you're a
                                Buyer or Supplier, we have tailored <br>solutions to meet your needs. Choose between
                                a free plan to explore or an advanced plan for scaling your impact.</p>
                        </div>

                        <div class="toggle-container">
                            <span>I’m a</span>
                            <div class="toggle">
                                @if(Auth::user()->role === 'buyer')
                                    <button class="active buyerbutton">BUYER</button>
                                @elseif(Auth::user()->role === 'supplier')
                                    <button class="active supplierbutton">SUPPLIER</button>
                                @elseif(Auth::user()->role === 'both')
                                <button id="buyerButton" class="active buyerbutton" data-btn='buyer'>BUYER</button>
                                <button id="supplierButton" class="inactive supplierbutton" data-btn='supplier'>SUPPLIER</button>

                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @php
                $currentPlan = Auth::user()->hasActiveSubscription();
                @endphp
               @if(Auth::user()->role === 'buyer')
                <div class="buyerSubscroption">
                    <div class="container">
                        <div class="row justify-content-center mb-5">
                            <div class="col-md-12">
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

                                <div class="pricing-table" id="monthlySubsciption">
                                    <div class="pricing-plan free-plan tyhuij">                                
                                   
                                    @if(!$currentPlan)
                                    <div class="data-save">
                                        <img src="{{ asset('img/frontend/save-data.svg')}}" class="img-fluid" alt="save">
                                    </div>
                                    @endif

                                    @if(!$currentPlan)
                                    <div class="accelator-new">
                                        @else
                                        <div class="accelator-new-again">
                                        @endif
                                    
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
                                    </div>
                                    

                                   
                                    <div class='pricing-plan free-plan tyhuij'> 
                                        @if(($planName == 'buyer_accelerator' ) || ($currentPlan && Auth::user()->role === 'buyer' && Auth::user()->subscription_type === 'month' && Auth::user()->subscription_name === config('constant.BuyerPlan.accelerator')))
                                        <div class="data-save">
                                            <img src="{{ asset('img/frontend/save-data.svg')}}" class="img-fluid" alt="save">
                                        </div>
                                        @endif

                                       @if(($planName == 'buyer_accelerator' ) || ($currentPlan && Auth::user()->role === 'buyer' && Auth::user()->subscription_type === 'month' &&
                                        Auth::user()->subscription_name === config('constant.BuyerPlan.accelerator')))

                                        <div class='accelator-new'>
                                        @else
                                        <div class='accelator-new-again'>
                                         @endif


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
                                        {{-- @if(Auth::user()->role === 'buyer' && Auth::user()->subscription_type === 'month') --}}
                                        @else
                                        <form role="form" method="POST" id="payment-form"
                                            action="{{ route('frontend.buyer.makepayment') }}">
                                            @csrf
                                            <a href="javascript:void(0)" class="subscribeButton subscribeBtnNew" data-plan="buyerMonthlyPlan"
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
                                    </div>

                                   

                                    @if($planName === 'buyer_transformation')
                                    <div class="pricing-plan free-plan tyhuij">

                                        <div class="data-save">
                                            <img src="{{ asset('img/frontend/save-data.svg')}}" class="img-fluid" alt="save">
                                        </div>
                                        <div class="accelator-new">
                                        <div class="watch-icon">
                                            <img src="{{ asset('img/frontend/cricular-transfrom.svg')}}" alt="watch-icon" class="img-fluid">
                                            <h2>Circular Transformation</h2>
                                        </div>
                                        <p>Services to achieve circularity across your supply chain with measuarable impact for ESG position.
                                        </p>
                                        <a href="{{ route('frontend.page.buyerContactUs') }}" class="subscribeBtnNew">Contact us</a>
                                        <div class="price-new">
                                            <h2 class="on-request"> On Request </h2>
                                        </div>
                                        <ul class="earlybirder-offer">
                                            <li>Accelerator program</li>
                                            <li>Unlimited users per company account</li>
                                            <li>Measure my impact</li>
                                            <li>ESG management module</li>
                                            <li>Unlimited access to CS Support</li>
                                        </ul>
                                        {{-- <p>Early bird offers available for the first <strong> 300 early
                                                adopters,</strong>
                                            reduction of the standard package <strong>by 50% </strong> for the first 6
                                            months.
                                        </p> --}}
                                    </div>
                                    </div>
                                    @else
                                    <div class="pricing-plan">
                                        <div class="watch-icon">
                                            <img src="{{ asset('img/frontend/cricular-transfrom.svg')}}" alt="watch-icon" class="img-fluid">
                                            <h2>Circular Transformation</h2>
                                        </div>
                                        <p>Services to achieve circularity across your supply chain with measuarable impact for ESG position.
                                        </p>
                                        <a href="{{ route('frontend.page.buyerContactUs') }}" class="subscribeBtnNew">Contact us</a>
                                        <div class="price-new">
                                            <h2 class="on-request"> On Request </h2>
                                        </div>
                                        <ul class="earlybirder-offer">
                                            <li>Accelerator program</li>
                                            <li>Unlimited users per company account</li>
                                            <li>Measure my impact</li>
                                            <li>ESG management module</li>
                                            <li>Unlimited access to CS Support</li>
                                        </ul>
                                        {{-- <p>Early bird offers available for the first <strong> 300 early
                                                adopters,</strong>
                                            reduction of the standard package <strong>by 50% </strong> for the first 6
                                            months.
                                        </p> --}}
                                    </div>
                                    @endif 
                                </div>





                                <div class="pricing-table" id="yearlySubscription">                                   

                                   <div class="pricing-plan free-plan tyhuij">
                                
                                    @if(!$currentPlan)
                                    <div class="data-save">
                                        <img src="{{ asset('img/frontend/save-data.svg')}}" class="img-fluid" alt="save">
                                    </div>
                                    @endif
                                
                                    @if(!$currentPlan)
                                    <div class="accelator-new">
                                        @else
                                        <div class="accelator-new-again">
                                            @endif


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
                                    </div>

                                    <div class="pricing-plan free-plan tyhuij">

                                        @if(($planName == 'buyer_accelerator' ) || ($currentPlan && Auth::user()->role === 'buyer' && Auth::user()->subscription_type === 'year' && Auth::user()->subscription_name === config('constant.BuyerPlan.accelerator')))
                                        <div class="data-save">
                                            <img src="{{ asset('img/frontend/save-data.svg')}}" class="img-fluid" alt="save">
                                        </div>
                                        @endif


                                        @if(($planName == 'buyer_accelerator' ) || ($currentPlan && Auth::user()->role === 'buyer' && Auth::user()->subscription_type === 'year' &&
                                        Auth::user()->subscription_name === config('constant.BuyerPlan.accelerator')))
                                        <div class="accelator-new tyhuij">
                                        
                                        @else
                                        <div class="accelator-new-again">
                                        @endif


                                        <div class="watch-icon">
                                            <img src="{{ asset('img/frontend/watch-icon.svg')}}" alt="watch-icon"
                                                class="img-fluid">
                                            <h2>CIRCULAR ACCELERATOR</h2>
                                        </div>
                                        <p>Access to the world's first B2B procurement platform <br>for circular
                                            materials. </p>
                                        @if($currentPlan && Auth::user()->role === 'buyer' && Auth::user()->subscription_type === 'year')
                                        <a href="javascript:void(0)" class="currentplan">Current plan</a>
                                        @else
                                        <form role="form" method="POST" id="payment-form"
                                            action="{{ route('frontend.buyer.makepayment') }}">
                                            @csrf
                                            <a href="javascript:void(0)" class="subscribeButton subscribeBtnNew" data-plan="buyerYearlyPlan"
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
                                            <li><b>Environmental LCA impact calculations</b></li>
                                            <li>Accounts Payable function</li>
                                        </ul>

                                        </div>
                                    </div>


                                    @if($planName === 'buyer_transformation')

                                    <div class="pricing-plan free-plan tyhuij">
                                    
                                        <div class="data-save">
                                            <img src="{{ asset('img/frontend/save-data.svg')}}" class="img-fluid" alt="save">
                                        </div>
                                        <div class="accelator-new">
                                        <div class="watch-icon">
                                            <img src="{{ asset('img/frontend/cricular-transfrom.svg')}}" alt="watch-icon" class="img-fluid">
                                            <h2>Circular Transformation</h2>
                                        </div>
                                        <p>Services to achieve circularity across your supply chain with measuarable impact for ESG position.
                                        </p>
                                        <a href="{{ route('frontend.page.buyerContactUs') }}" class="subscribeBtnNew">Contact us</a>
                                        <div class="price-new">
                                            <h2 class="on-request"> On Request </h2>
                                        </div>
                                        <ul class="earlybirder-offer">
                                            <li>Accelerator program</li>
                                            <li>Unlimited users per company account</li>
                                            <li>Measure my impact</li>
                                            <li>ESG management module</li>
                                            <li>Unlimited access to CS Support</li>
                                        </ul>
                                        {{-- <p>Early bird offers available for the first <strong> 300 early
                                                adopters,</strong>
                                            reduction of the standard package <strong>by 50% </strong> for the first 6
                                            months.
                                        </p> --}}
                                    </div>
                                    </div>

                                    @else
                                    <div class="pricing-plan">
                                        <div class="watch-icon">
                                            <img src="{{ asset('img/frontend/cricular-transfrom.svg')}}"
                                                alt="watch-icon" class="img-fluid">
                                            <h2>Circular Transformation</h2>
                                        </div>
                                        <p>Services to achieve circularity across your supply chain with measuarable impact for ESG position.
                                        </p>
                                        <a href="{{ route('frontend.page.buyerContactUs') }}" class="subscribeBtnNew">Contact us</a>
                                        <div class="price-new">
                                            <h2 class="on-request"> On Request </h2>
                                        </div>
                                        <ul class="earlybirder-offer">
                                            <li>Accelerator program</li>
                                            <li>Unlimited users per company account</li>
                                            <li>Measure my impact</li>
                                            <li>ESG management module</li>
                                            <li>Unlimited access to CS Support</li>
                                        </ul>
                                        {{-- <p>Early bird offers available for the first <strong> 300 early
                                                adopters,</strong>
                                            reduction of the standard package <strong>by 50% </strong> for the first 6
                                            months.
                                        </p> --}}
                                    </div>
                                    @endif




                                </div>



                                <div class="payfurther-plan">
                                    <p>Pay on an annual basis for a further 10% off, for both standard prices and early
                                        bird packages.
                                    </p>
                                </div>
                            </div>

                        </div>

                    </div>
                    <section class="pr-makerequest">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="feature-cricular fut-pr">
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
                                            <p class="ac-acess">Financial report</p>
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
                                        <h2>CONSULTANCY</h2>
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
                                    <img src="{{ asset('img/frontend/multi-payment.png')}}" class="img-fluid"
                                        alt="multi">
                                </div>
                            </div>

                        </div>
                    </section>
                </div>


                @elseif(Auth::user()->role === 'supplier')
                <div class="supplierSubscroption">
                    <div class="container">
                        <div class="row justify-content-center mb-5">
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

                                {{-- <div class="{{ $currentPlan ? 'pricing-plan accelator-new' : 'pricing-plan' }}">
                                
                                    @if($currentPlan)
                                    <div class="data-save">
                                        <img src="{{ asset('img/frontend/save-data.svg')}}" class="img-fluid" alt="save">
                                    </div>
                                    @endif --}}



                                <div class="pricing-table" id="monthlySubsciptionSupplier">

                                    <div class="pricing-plan free-plan tyhuij">
                                    
                                        @if($currentPlan && (Auth::user()->role === 'supplier' || Auth::user()->role === 'both') &&
                                        Auth::user()->subscription_type === 'month' && Auth::user()->subscription_name ===
                                        config('constant.SupplierPlan.starter'))
                                        <div class="data-save">
                                            <img src="{{ asset('img/frontend/save-data.svg')}}" class="img-fluid" alt="save">
                                        </div>
                                        @endif

                                        @if($currentPlan && (Auth::user()->role === 'supplier' || Auth::user()->role === 'both') &&
                                        Auth::user()->subscription_type === 'month' && Auth::user()->subscription_name ===
                                        config('constant.SupplierPlan.starter'))
                                        <div class="accelator-new">
                                        @else
                                        <div class="accelator-new-again">
                                        @endif
                                        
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
                                        <a href="javascript:void(0)" class="subscribeBtnall subscribeBtnNew">SUBSCRIBE</a>

                                        @elseif($currentPlan && (Auth::user()->role === 'supplier' || Auth::user()->role === 'both') && Auth::user()->subscription_type === 'year' && Auth::user()->subscription_name === config('constant.SupplierPlan.starter'))
                                        <a href="javascript:void(0)" class="subscribeBtstarter ">SUBSCRIBE</a>
                                        @else
                                        <form role="form" method="POST" id="payment-form"
                                            action="{{ route('frontend.supplier.makepayment') }}">
                                            @csrf
                                            <a href="javascript:void(0)" class="subscribeButton subscribeBtnNew" data-plan="supplerMonthlyStarterPlan"
                                                data-plan-name="Circular Starter">SUBSCRIBE</a>
                                        </form>
                                        @endif
                                        <div class="price-new">
                                            <h2> £{{$prices['supplierStarterMonthly']['amount']}}<span>user/month</span> </h2>
                                        </div>

                                        <ul>
                                            <li>Dashboard for sales activities</li>
                                            <li>1 user per company account</li>
                                            <li>Stock list management</li>
                                            <li>Buyer & supplier view in secondary marketplace</li>
                                            <li>Sample management</li>
                                            <li>Access to CS Support 1 hour per month</li>
                                        </ul>
                                        </div>
                                    </div>

                                    <div class="pricing-plan free-plan tyhuij">
                                        
                                        @if(($planName == 'supplier_accelerator' ) || ($currentPlan && (Auth::user()->role === 'supplier' || Auth::user()->role === 'both') &&
                                        Auth::user()->subscription_type === 'month' && Auth::user()->subscription_name ===
                                        config('constant.SupplierPlan.accelerator')))
                                        <div class="data-save">
                                            <img src="{{ asset('img/frontend/save-data.svg')}}" class="img-fluid" alt="save">
                                        </div>
                                        @endif

                                        @if( ($planName == 'supplier_accelerator' ) || ($currentPlan && (Auth::user()->role === 'supplier' || Auth::user()->role === 'both') &&
                                        Auth::user()->subscription_type === 'month' && Auth::user()->subscription_name ===
                                        config('constant.SupplierPlan.accelerator')))
                                        <div class="accelator-new">

                                        @else
                                        <div class="accelator-new-again">
                                        @endif  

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
                                                <a href="javascript:void(0)" class="subscribeBtnmonth subscribeBtnNew">SUBSCRIBE</a>
                                                @else

                                            <form role="form" method="POST" id="payment-form"
                                                action="{{ route('frontend.supplier.makepayment') }}">
                                                @csrf
                                                <a href="javascript:void(0)" class="subscribeButton
                                                subscribeBtnNew"
                                                    data-plan="supplercircularAcceleratorMonthlyPlan"
                                                    data-plan-name="CIRCULAR ACCELERATOR">SUBSCRIBE</a>
                                            </form>
                                            @endif
                                            <div class="price-new">
                                                <h2> £{{$prices['supplierAcceleratorMonthly']['amount']}}<span>user/month</span> </h2>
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



                                    @if($planName === 'supplier_transformation')
                                    <div class="pricing-plan free-plan tyhuij">
                                    
                                        <div class="data-save">
                                            <img src="{{ asset('img/frontend/save-data.svg')}}" class="img-fluid" alt="save">
                                        </div>
                                        <div class="accelator-new">
                                        <div class="watch-icon">
                                            <img src="{{ asset('img/frontend/cricular-transfrom.svg')}}" alt="watch-icon" class="img-fluid">
                                            <h2>Circular Transformation</h2>
                                        </div>
                                        <p>Services to achieve circularity across your supply chain with measuarable impact for ESG position.
                                        </p>
                                        <a href="{{ route('frontend.page.supplierContactUs') }}" class="subscribeBtnNew">Contact us</a>
                                        <div class="price-new">
                                            <h2 class="on-request"> On Request </h2>
                                        </div>
                                        <ul class="earlybirder-offer">
                                            <li>Accelerator program</li>
                                            <li>Unlimited users per company account</li>
                                            <li>Waste management module</li>
                                            <li>ESG management module</li>
                                            <li>Unlimited access to CS Support</li>
                                        </ul>
                                        {{-- <p>Early bird offers available for the first <strong> 300 early
                                                adopters,</strong>
                                            reduction of the standard package <strong>by 50% </strong> for the first 6
                                            months.
                                        </p> --}}
                                    </div>
                                    </div>
                                    @else
                                    <div class="pricing-plan">
                                        <div class="watch-icon">
                                            <img src="{{ asset('img/frontend/cricular-transfrom.svg')}}" alt="watch-icon" class="img-fluid">
                                            <h2>Circular Transformation</h2>
                                        </div>
                                        <p>Services to achieve circularity across your supply chain with measuarable impact for ESG position.
                                        </p>
                                        <a href="{{ route('frontend.page.supplierContactUs') }}" class="subscribeBtnNew">Contact us</a>
                                        <div class="price-new">
                                            <h2 class="on-request"> On Request </h2>
                                        </div>
                                        <ul class="earlybirder-offer">
                                            <li>Accelerator program</li>
                                            <li>Unlimited users per company account</li>
                                            <li>Waste management module</li>
                                            <li>ESG management module</li>
                                            <li>Unlimited access to CS Support</li>
                                        </ul>
                                        {{-- <p>Early bird offers available for the first <strong> 300 early
                                                adopters,</strong>
                                            reduction of the standard package <strong>by 50% </strong> for the first 6
                                            months.
                                        </p> --}}
                                    </div>
                                    @endif 

                                </div>

                                <div class="pricing-table" id="yearlySubscriptionSupplier">
                                    <div class="pricing-plan free-plan tyhuij">                                    
                                        @if($currentPlan && (Auth::user()->role === 'supplier' || Auth::user()->role === 'both') &&
                                        Auth::user()->subscription_type === 'year' && Auth::user()->subscription_name ===
                                        config('constant.SupplierPlan.starter'))
                                        <div class="data-save">
                                            <img src="{{ asset('img/frontend/save-data.svg')}}" class="img-fluid" alt="save">
                                        </div>
                                        @endif
                                    
                                        @if($currentPlan && (Auth::user()->role === 'supplier' || Auth::user()->role === 'both') &&
                                        Auth::user()->subscription_type === 'year' && Auth::user()->subscription_name ===
                                        config('constant.SupplierPlan.starter'))
                                        <div class="accelator-new">
                                        @else
                                        <div class="accelator-new-again">
                                        @endif                                      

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
                                            <a href="javascript:void(0)" class="subscribeBtnall subscribeBtnNew">SUBSCRIBE</a>
                                            @else
                                        <form role="form" method="POST" id="payment-form"
                                            action="{{ route('frontend.supplier.makepayment') }}">
                                            @csrf
                                            <a href="javascript:void(0)" class="subscribeButton subscribeBtnNew" data-plan="supplerYearlyStarterPlan"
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
                                            <li>Dashboard for sales activities</li>
                                            <li>1 user per company account</li>
                                            <li>Stock list management</li>
                                            <li>Buyer & supplier view in secondary marketplace</li>
                                            <li>Sample management</li>
                                            <li>Access to CS Support 1 hour per month</li>
                                        </ul>

                                        </div>
                                    </div>

                                    <div class="pricing-plan free-plan tyhuij">

                                        @if(($planName == 'supplier_accelerator' ) || ($currentPlan && (Auth::user()->role === 'supplier' || Auth::user()->role === 'both') &&
                                        Auth::user()->subscription_type === 'year' && Auth::user()->subscription_name ===
                                        config('constant.SupplierPlan.accelerator')))
                                        <div class="data-save">
                                            <img src="{{ asset('img/frontend/save-data.svg')}}" class="img-fluid"
                                                alt="save">
                                        </div>
                                        @endif

                                        @if(($planName == 'supplier_accelerator' ) || ($currentPlan && (Auth::user()->role === 'supplier' || Auth::user()->role === 'both') &&
                                        Auth::user()->subscription_type === 'year' && Auth::user()->subscription_name ===
                                        config('constant.SupplierPlan.accelerator')))
                                        <div class="accelator-new">
                                        @else
                                        <div class="accelator-new-again">
                                        @endif
                                        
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
                                                <a href="javascript:void(0)" class="subscribeButton subscribeBtnNew"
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

                                    @if($planName === 'supplier_transformation')
                                    <div class="pricing-plan free-plan tyhuij">
                                    
                                        <div class="data-save">
                                            <img src="{{ asset('img/frontend/save-data.svg')}}" class="img-fluid" alt="save">
                                        </div>
                                        <div class="accelator-new">                                       
                                                <div class="watch-icon">
                                                    <img src="{{ asset('img/frontend/cricular-transfrom.svg')}}" alt="watch-icon" class="img-fluid">
                                                    <h2>Circular Transformation</h2>
                                                </div>
                                                <p>Services to achieve circularity across your supply chain with measuarable impact for ESG position.
                                                </p>
                                                <a href="{{ route('frontend.page.supplierContactUs') }}" class="subscribeBtnNew">Contact us</a>
                                                <div class="price-new">
                                                    <h2 class="on-request"> On Request </h2>
                                                </div>
                                                <ul class="earlybirder-offer">
                                                    <li>Accelerator program</li>
                                                    <li>Unlimited users per company account</li>
                                                    <li>Waste management module</li>
                                                    <li>ESG management module</li>
                                                    <li>Unlimited access to CS Support</li>
                                                </ul>
                                                {{-- <p>Early bird offers available for the first <strong> 300 early
                                                        adopters,</strong>
                                                    reduction of the standard package <strong>by 50% </strong> for the first 6
                                                    months.
                                                </p> --}}
                                            </div>
                                            </div>
                                    @else
                                    <div class="pricing-plan">
                                        <div class="watch-icon">
                                            <img src="{{ asset('img/frontend/cricular-transfrom.svg')}}" alt="watch-icon" class="img-fluid">
                                            <h2>Circular Transformation</h2>
                                        </div>
                                        <p>Services to achieve circularity across your supply chain with measuarable impact for ESG position.
                                        </p>
                                        <a href="{{ route('frontend.page.supplierContactUs') }}" class="subscribeBtnNew">Contact us</a>
                                        <div class="price-new">
                                            <h2 class="on-request"> On Request </h2>
                                        </div>
                                        <ul class="earlybirder-offer">
                                            <li>Accelerator program</li>
                                            <li>Unlimited users per company account</li>
                                            <li>Waste management module</li>
                                            <li>ESG management module</li>
                                            <li>Unlimited access to CS Support</li>
                                        </ul>
                                        {{-- <p>Early bird offers available for the first <strong> 300 early
                                                adopters,</strong>
                                            reduction of the standard package <strong>by 50% </strong> for the first 6
                                            months.
                                        </p> --}}
                                    </div>
                                    @endif  
                                </div>

                                <div class="payfurther-plan">
                                    <p>Pay on an annual basis for a further 10% off, for both standard prices and early
                                        bird packages.
                                    </p>
                                </div>
                            </div>

                        </div>

                    </div>
                    <section class="pr-makerequest">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="feature-cricular fut-pr">
                                        <div class="feature">
                                            <h6>Feature</h6>
                                        </div>
                                        <div class="feature fgg">
                                            <h6>Circular Starter</h6>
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
                                        <h2>CONSULTANCY</h2>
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
                </div>


                @elseif(Auth::user()->role === 'both')
                    <div class="buyerSubscroption bothbuyer">
                        <div class="container">
                            <div class="row justify-content-center mb-5">
                                <div class="col-md-12">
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

                                    <div class="pricing-table" id="monthlySubsciption">                                        
                                        <div class="pricing-plan free-plan tyhuij">
                                            @if(!$currentPlan)
                                            <div class="data-save">
                                                <img src="{{ asset('img/frontend/save-data.svg')}}" class="img-fluid" alt="save">
                                            </div>
                                            @endif
                                            
                                            @if(!$currentPlan)
                                            <div class="accelator-new">
                                                @else
                                                <div class="accelator-new-again">
                                                    @endif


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
                                        </div>


                                        @if( ($planName == 'buyer_accelerator' ) || ($currentPlan && (Auth::user()->role === 'buyer' || Auth::user()->role ===
                                        'both') &&
                                        Auth::user()->subscription_type === 'year'))
                                        <div class="pricing-plan free-plan tyhuij">

                                        @else
                                        <div class="pricing-plan">
                                        @endif




                                            @if($currentPlan && (Auth::user()->role === 'buyer') && Auth::user()->subscription_type === 'month')
                                            <a href="javascript:void(0)" class="currentplan">Current plan</a>
                                            @elseif( ($planName == 'buyer_accelerator' ) || ($currentPlan && (Auth::user()->role === 'buyer' || Auth::user()->role === 'both') &&
                                            Auth::user()->subscription_type === 'year'))
                                            <div class="data-save">
                                                <img src="{{ asset('img/frontend/save-data.svg')}}" class="img-fluid" alt="save">
                                            </div>
                                            @endif


                                            @if($currentPlan && Auth::user()->role === 'buyer' && Auth::user()->subscription_type === 'month')
                                            <a href="javascript:void(0)" class="currentplan">Current plan</a>
                                            @elseif( ($planName == 'buyer_accelerator' ) || ($currentPlan && (Auth::user()->role === 'buyer' || Auth::user()->role === 'both') &&
                                            Auth::user()->subscription_type === 'year'))
                                            <div class="accelator-new">
                                            @else
                                            <div class="">
                                            @endif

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
                                            {{-- @if(Auth::user()->role === 'buyer' && Auth::user()->subscription_type === 'month') --}}
                                            @else
                                            <form role="form" method="POST" id="payment-form"
                                                action="{{ route('frontend.buyer.makepayment') }}">
                                                @csrf
                                                <a href="javascript:void(0)" class="subscribeButton subscribeBtnNew" data-plan="buyerMonthlyPlan"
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
                                        </div>



                                        @if($planName === 'buyer_transformation')
                                        <div class="pricing-plan free-plan tyhuij">
                                        
                                            <div class="data-save">
                                                <img src="{{ asset('img/frontend/save-data.svg')}}" class="img-fluid" alt="save">
                                            </div>
                                            <div class="accelator-new">
                                            <div class="watch-icon">
                                                <img src="{{ asset('img/frontend/cricular-transfrom.svg')}}" alt="watch-icon" class="img-fluid">
                                                <h2>Circular Transformation</h2>
                                            </div>
                                            <p>Services to achieve circularity across your supply chain with measuarable impact for ESG position.
                                            </p>
                                            <a href="{{ route('frontend.page.buyerContactUs') }}" class="subscribeBtnNew">Contact us</a>
                                            <div class="price-new">
                                                <h2 class="on-request"> On Request </h2>
                                            </div>
                                            <ul class="earlybirder-offer">
                                                <li>Accelerator program</li>
                                                <li>Unlimited users per company account</li>
                                                <li>Measure my impact</li>
                                                <li>ESG management module</li>
                                                <li>Unlimited access to CS Support</li>
                                            </ul>
                                            {{-- <p>Early bird offers available for the first <strong> 300 early
                                                    adopters,</strong>
                                                reduction of the standard package <strong>by 50% </strong> for the first 6
                                                months.
                                            </p> --}}
                                        </div>
                                        </div>

                                        @else
                                        <div class="pricing-plan">
                                            <div class="watch-icon">
                                                <img src="{{ asset('img/frontend/cricular-transfrom.svg')}}"
                                                    alt="watch-icon" class="img-fluid">
                                                <h2>Circular Transformation</h2>
                                            </div>
                                            <p>Services to achieve circularity across your supply chain with measuarable impact for ESG position.
                                            </p>
                                            <a href="{{ route('frontend.page.buyerContactUs') }}" class="subscribeBtnNew">Contact us</a>
                                            <div class="price-new">
                                                <h2 class="on-request"> On Request </h2>
                                            </div>
                                            <ul class="earlybirder-offer">
                                                <li>Accelerator program</li>
                                                <li>Unlimited users per company account</li>
                                                <li>Measure my impact</li>
                                                <li>ESG management module</li>
                                                <li>Unlimited access to CS Support</li>
                                            </ul>
                                            {{-- <p>Early bird offers available for the first <strong> 300 early
                                                    adopters,</strong>
                                                reduction of the standard package <strong>by 50% </strong> for the first 6
                                                months.
                                            </p> --}}
                                        </div>
                                        @endif
                                    </div>

                                    <div class="pricing-table" id="yearlySubscription">

                                        <div class="pricing-plan free-plan tyhuij">

                                            @if(!$currentPlan)
                                            <div class="data-save">
                                                <img src="{{ asset('img/frontend/save-data.svg')}}" class="img-fluid" alt="save">
                                            </div>
                                            @endif
                                            
                                            @if(!$currentPlan)
                                            <div class="accelator-new">
                                                @else
                                                <div class="accelator-new-again">
                                                    @endif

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
                                        </div>

                                        @if( ($planName == 'buyer_accelerator' ) || ($currentPlan && (Auth::user()->role === 'buyer' || Auth::user()->role ===
                                        'both') &&
                                        Auth::user()->subscription_type === 'year'))
                                        <div class="pricing-plan free-plan tyhuij">
                                        
                                            @else
                                            <div class="pricing-plan">
                                                @endif
                                        
                                        
                                        
                                        
                                                @if($currentPlan && (Auth::user()->role === 'buyer') && Auth::user()->subscription_type === 'month')
                                                <a href="javascript:void(0)" class="currentplan">Current plan</a>
                                                @elseif( ($planName == 'buyer_accelerator' ) || ($currentPlan && (Auth::user()->role === 'buyer' ||
                                                Auth::user()->role === 'both') &&
                                                Auth::user()->subscription_type === 'year'))
                                                <div class="data-save">
                                                    <img src="{{ asset('img/frontend/save-data.svg')}}" class="img-fluid" alt="save">
                                                </div>
                                                @endif
                                        
                                        
                                                @if($currentPlan && Auth::user()->role === 'buyer' && Auth::user()->subscription_type === 'month')
                                                <a href="javascript:void(0)" class="currentplan">Current plan</a>
                                                @elseif( ($planName == 'buyer_accelerator' ) || ($currentPlan && (Auth::user()->role === 'buyer' ||
                                                Auth::user()->role === 'both') &&
                                                Auth::user()->subscription_type === 'year'))
                                                <div class="accelator-new">
                                                    @else
                                                    <div class="">
                                                        @endif



                                            <div class="watch-icon">
                                                <img src="{{ asset('img/frontend/watch-icon.svg')}}" alt="watch-icon"
                                                    class="img-fluid">
                                                <h2>CIRCULAR ACCELERATOR</h2>
                                            </div>
                                            <p>Access to the world's first B2B procurement platform <br>for circular
                                                materials. </p>
                                            @if($currentPlan && Auth::user()->role === 'buyer' && Auth::user()->subscription_type === 'year')
                                                <a href="javascript:void(0)" class="currentplan">Current plan</a>
                                            @elseif(($planName == 'buyer_accelerator' ) || ($currentPlan && Auth::user()->role === 'both' && (Auth::user()->subscription_type === 'year' || Auth::user()->subscription_type === 'month' ) && Auth::user()->subscription_name =='CIRCULAR ACCELERATOR'))
                                                <a href="javascript:void(0)" class="buyerAcc">SUBSCRIBE</a>
                                            @else
                                            <form role="form" method="POST" id="payment-form"
                                                action="{{ route('frontend.buyer.makepayment') }}">
                                                @csrf
                                                <a href="javascript:void(0)" class="subscribeButton subscribeBtnNew" data-plan="buyerYearlyPlan"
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
                                        </div>

                                        @if($planName === 'buyer_transformation')
                                        <div class="pricing-plan free-plan tyhuij">
                                        
                                            <div class="data-save">
                                                <img src="{{ asset('img/frontend/save-data.svg')}}" class="img-fluid" alt="save">
                                            </div>
                                            <div class="accelator-new">
                                            <div class="watch-icon">
                                                <img src="{{ asset('img/frontend/cricular-transfrom.svg')}}" alt="watch-icon" class="img-fluid">
                                                <h2>Circular Transformation</h2>
                                            </div>
                                            <p>Services to achieve circularity across your supply chain with measuarable impact for ESG position.
                                            </p>
                                            <a href="{{ route('frontend.page.buyerContactUs') }}" class="subscribeBtnNew">Contact us</a>
                                            <div class="price-new">
                                                <h2 class="on-request"> On Request </h2>
                                            </div>
                                            <ul class="earlybirder-offer">
                                                <li>Accelerator program</li>
                                                <li>Unlimited users per company account</li>
                                                <li>Measure my impact</li>
                                                <li>ESG management module</li>
                                                <li>Unlimited access to CS Support</li>
                                            </ul>
                                            {{-- <p>Early bird offers available for the first <strong> 300 early
                                                    adopters,</strong>
                                                reduction of the standard package <strong>by 50% </strong> for the first 6
                                                months.
                                            </p> --}}
                                        </div>
                                        </div>


                                        @else
                                        <div class="pricing-plan">
                                            <div class="watch-icon">
                                                <img src="{{ asset('img/frontend/cricular-transfrom.svg')}}"
                                                    alt="watch-icon" class="img-fluid">
                                                <h2>Circular Transformation</h2>
                                            </div>
                                            <p>Services to achieve circularity across your supply chain with measuarable impact for ESG position.
                                            </p>
                                            <a href="{{ route('frontend.page.buyerContactUs') }}" class="subscribeBtnNew">Contact us</a>
                                            <div class="price-new">
                                                <h2 class="on-request"> On Request </h2>
                                            </div>
                                            <ul class="earlybirder-offer">
                                                <li>Accelerator program</li>
                                                <li>Unlimited users per company account</li>
                                                <li>Measure my impact</li>
                                                <li>ESG management module</li>
                                                <li>Unlimited access to CS Support</li>
                                            </ul>
                                            {{-- <p>Early bird offers available for the first <strong> 300 early
                                                    adopters,</strong>
                                                reduction of the standard package <strong>by 50% </strong> for the first 6
                                                months.
                                            </p> --}}
                                        </div>
                                        @endif



                                    </div>



                                    <div class="payfurther-plan">
                                        <p>Pay on an annual basis for a further 10% off, for both standard prices and early
                                            bird packages.
                                        </p>
                                    </div>
                                </div>

                            </div>

                        </div>
                        <section class="pr-makerequest">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="feature-cricular fut-pr">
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
                                        <img src="{{ asset('img/frontend/multi-payment.png')}}" class="img-fluid"
                                            alt="multi">
                                    </div>
                                </div>

                            </div>
                        </section>
                    </div>





                    <div class="supplierSubscroption bothsuplier">
                        <div class="container">
                            <div class="row justify-content-center mb-5">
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

                                        <div class="pricing-plan free-plan tyhuij">

                                            @if($currentPlan && (Auth::user()->role === 'supplier' || Auth::user()->role === 'both') &&
                                            Auth::user()->subscription_type === 'month' && Auth::user()->subscription_name ===
                                            config('constant.SupplierPlan.starter'))
                                            <div class="data-save">
                                                <img src="{{ asset('img/frontend/save-data.svg')}}" class="img-fluid" alt="save">
                                            </div>
                                            @endif

                                            @if($currentPlan && (Auth::user()->role === 'supplier' || Auth::user()->role === 'both') &&
                                            Auth::user()->subscription_type === 'month' && Auth::user()->subscription_name ===
                                            config('constant.SupplierPlan.starter'))
                                            <div class="accelator-new">
                                            @else
                                            <div class="accelator-new-again">
                                            @endif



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
                                            <a href="javascript:void(0)" class="subscribeBtnall subscribeBtnNew">SUBSCRIBE</a>

                                            @elseif($currentPlan && (Auth::user()->role === 'supplier' || Auth::user()->role === 'both') && Auth::user()->subscription_type === 'year' && Auth::user()->subscription_name === config('constant.SupplierPlan.starter'))
                                            <a href="javascript:void(0)" class="subscribeBtstarter subscribeBtnNew">SUBSCRIBE</a>
                                            @else
                                            <form role="form" method="POST" id="payment-form"
                                                action="{{ route('frontend.supplier.makepayment') }}">
                                                @csrf
                                                <a href="javascript:void(0)" class="subscribeButton subscribeBtnNew" data-plan="supplerMonthlyStarterPlan"
                                                    data-plan-name="Circular Starter">SUBSCRIBE</a>
                                            </form>
                                            @endif
                                            <div class="price-new">
                                                <h2> £{{$prices['supplierStarterMonthly']['amount']}}<span>user/month</span> </h2>
                                            </div>

                                            <ul>
                                                <li>Dashboard for sales activities</li>
                                                <li>1 user per company account</li>
                                                <li>Stock list management</li>
                                                <li>Buyer & supplier view in secondary marketplace</li>
                                                <li>Sample management</li>
                                                <li>Access to CS Support 1 hour per month</li>
                                            </ul>

                                            </div>
                                        </div>

                                        <div class="pricing-plan free-plan tyhuij">

                                            @if( ($planName == 'supplier_accelerator' ) || ($currentPlan && (Auth::user()->role === 'supplier' || Auth::user()->role === 'both') &&
                                            Auth::user()->subscription_type === 'month' && Auth::user()->subscription_name ===
                                            config('constant.SupplierPlan.accelerator')))
                                            <div class="data-save">
                                                <img src="{{ asset('img/frontend/save-data.svg')}}" class="img-fluid"
                                                    alt="save">
                                            </div>
                                            @endif


                                            @if( ($planName == 'supplier_accelerator' ) || ($currentPlan && (Auth::user()->role === 'supplier' || Auth::user()->role === 'both') &&
                                            Auth::user()->subscription_type === 'month' && Auth::user()->subscription_name ===
                                            config('constant.SupplierPlan.accelerator')))
                                            <div class="accelator-new">
                                                @else
                                                <div class="accelator-new-again">
                                                @endif 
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
                                                    <a href="javascript:void(0)" class="subscribeBtnmonth subscribeBtnNew">SUBSCRIBE</a>
                                                    @else

                                                    <form role="form" method="POST" id="payment-form"
                                                        action="{{ route('frontend.supplier.makepayment') }}">
                                                        @csrf
                                                        <a href="javascript:void(0)" class="subscribeButton subscribeBtnNew"
                                                            data-plan="supplercircularAcceleratorMonthlyPlan"
                                                            data-plan-name="CIRCULAR ACCELERATOR">SUBSCRIBE</a>
                                                    </form>
                                                    @endif
                                                <div class="price-new">
                                                    <h2> £{{$prices['supplierAcceleratorMonthly']['amount']}}<span>user/month</span> </h2>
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


                                       
                                        @if($planName === 'supplier_transformation')
                                        <div class="pricing-plan free-plan tyhuij">

                                            <div class="data-save">
                                                <img src="{{ asset('img/frontend/save-data.svg')}}" class="img-fluid" alt="save">
                                            </div>
                                            <div class="accelator-new">
                                            <div class="watch-icon">
                                                <img src="{{ asset('img/frontend/cricular-transfrom.svg')}}"
                                                    alt="watch-icon" class="img-fluid">
                                                <h2>Circular Transformation</h2>
                                            </div>
                                            <p>Services to achieve circularity across your supply chain with measuarable impact for ESG position.
                                            </p>
                                            <a href="{{ route('frontend.page.buyerContactUs') }}" class="subscribeBtnNew">Contact us</a>
                                            <div class="price-new">
                                                <h2 class="on-request"> On Request </h2>
                                            </div>
                                            <ul class="earlybirder-offer">
                                                <li>Accelerator program</li>
                                                <li>Unlimited users per company account</li>
                                                <li>Waste management module</li>
                                                <li>ESG management module</li>
                                                <li>Unlimited access to CS Support</li>
                                            </ul>
                                            {{-- <p>Early bird offers available for the first <strong> 300 early
                                                    adopters,</strong>
                                                reduction of the standard package <strong>by 50% </strong> for the first 6
                                                months.
                                            </p> --}}
                                        </div>
                                        </div>
                                        @else

                                        <div class="pricing-plan">
                                            <div class="watch-icon">
                                                <img src="{{ asset('img/frontend/cricular-transfrom.svg')}}" alt="watch-icon" class="img-fluid">
                                                <h2>Circular Transformation</h2>
                                            </div>
                                            <p>Services to achieve circularity across your supply chain with measuarable impact for ESG position.
                                            </p>
                                            <a href="{{ route('frontend.page.buyerContactUs') }}" class="subscribeBtnNew">Contact us</a>
                                            <div class="price-new">
                                                <h2 class="on-request"> On Request </h2>
                                            </div>
                                            <ul class="earlybirder-offer">
                                                <li>Accelerator program</li>
                                                <li>Unlimited users per company account</li>
                                                <li>Waste management module</li>
                                                <li>ESG management module</li>
                                                <li>Unlimited access to CS Support</li>
                                            </ul>
                                            {{-- <p>Early bird offers available for the first <strong> 300 early
                                                    adopters,</strong>
                                                reduction of the standard package <strong>by 50% </strong> for the first 6
                                                months.
                                            </p> --}}
                                        </div>

                                        @endif





                                    </div>

                                    <div class="pricing-table" id="yearlySubscriptionSupplier">

                                        <div class="pricing-plan free-plan">

                                           @if($currentPlan && (Auth::user()->role === 'supplier' || Auth::user()->role === 'both') &&
                                            Auth::user()->subscription_type === 'year' && Auth::user()->subscription_name ===
                                            config('constant.SupplierPlan.starter'))
                                            <div class="data-save">
                                                <img src="{{ asset('img/frontend/save-data.svg')}}" class="img-fluid" alt="save">
                                            </div>
                                            @endif
                                            
                                            @if($currentPlan && (Auth::user()->role === 'supplier' || Auth::user()->role === 'both') &&
                                            Auth::user()->subscription_type === 'year' && Auth::user()->subscription_name ===
                                            config('constant.SupplierPlan.starter'))
                                            <div class="accelator-new">
                                                @else
                                                <div class="">
                                                    @endif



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
                                                <a href="javascript:void(0)" class="subscribeBtnall subscribeBtnNew">SUBSCRIBE</a>
                                                @else
                                            <form role="form" method="POST" id="payment-form"
                                                action="{{ route('frontend.supplier.makepayment') }}">
                                                @csrf
                                                <a href="javascript:void(0)" class="subscribeButton subscribeBtnNew" data-plan="supplerYearlyStarterPlan"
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
                                                <li>Dashboard for sales activities</li>
                                                <li>1 user per company account</li>
                                                <li>Stock list management</li>
                                                <li>Buyer & supplier view in secondary marketplace</li>
                                                <li>Sample management</li>
                                                <li>Access to CS Support 1 hour per month</li>
                                            </ul>

                                            </div>
                                        </div>

                                        <div class="pricing-plan free-plan tyhuij">

                                            @if(($planName == 'supplier_accelerator' ) || ($currentPlan && (Auth::user()->role === 'supplier' || Auth::user()->role === 'both') &&
                                            Auth::user()->subscription_type === 'year' && Auth::user()->subscription_name ===
                                            config('constant.SupplierPlan.accelerator')))
                                            <div class="data-save">
                                                <img src="{{ asset('img/frontend/save-data.svg')}}" class="img-fluid"
                                                    alt="save">
                                            </div>
                                            @endif

                                            @if(($planName == 'supplier_accelerator' ) || ($currentPlan && (Auth::user()->role === 'supplier' || Auth::user()->role === 'both') &&
                                            Auth::user()->subscription_type === 'year' && Auth::user()->subscription_name ===
                                            config('constant.SupplierPlan.accelerator')))
                                            <div class="accelator-new">
                                            @else
                                            <div class="accelator-new-again">
                                            @endif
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
                                                    <a href="javascript:void(0)" class="subscribeButton subscribeBtnNew"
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


                                        @if($planName === 'supplier_transformation')
                                        <div class="pricing-plan free-plan tyhuij">
                                        
                                            <div class="data-save">
                                                <img src="{{ asset('img/frontend/save-data.svg')}}" class="img-fluid" alt="save">
                                            </div>
                                            <div class="accelator-new">
                                            <div class="watch-icon">
                                                <img src="{{ asset('img/frontend/cricular-transfrom.svg')}}"
                                                    alt="watch-icon" class="img-fluid">
                                                <h2>Circular Transformation</h2>
                                            </div>
                                            <p>Services to achieve circularity across your supply chain with measuarable impact for ESG position.
                                            </p>
                                            <a href="{{ route('frontend.page.buyerContactUs') }}" class="subscribeBtnNew">Contact us</a>
                                            <div class="price-new">
                                                <h2 class="on-request"> On Request </h2>
                                            </div>
                                            <ul class="earlybirder-offer">
                                                <li>Accelerator program</li>
                                                <li>Unlimited users per company account</li>
                                                <li>Waste management module</li>
                                                <li>ESG management module</li>
                                                <li>Unlimited access to CS Support</li>
                                            </ul>
                                            {{-- <p>Early bird offers available for the first <strong> 300 early
                                                    adopters,</strong>
                                                reduction of the standard package <strong>by 50% </strong> for the first 6
                                                months.
                                            </p> --}}
                                        </div>
                                        </div>
                                        @else
                                        <div class="pricing-plan">
                                            <div class="watch-icon">
                                                <img src="{{ asset('img/frontend/cricular-transfrom.svg')}}" alt="watch-icon" class="img-fluid">
                                                <h2>Circular Transformation</h2>
                                            </div>
                                            <p>Services to achieve circularity across your supply chain with measuarable impact for ESG position.
                                            </p>
                                            <a href="{{ route('frontend.page.buyerContactUs') }}" class="subscribeBtnNew">Contact us</a>
                                            <div class="price-new">
                                                <h2 class="on-request"> On Request </h2>
                                            </div>
                                            <ul class="earlybirder-offer">
                                                <li>Accelerator program</li>
                                                <li>Unlimited users per company account</li>
                                                <li>Waste management module</li>
                                                <li>ESG management module</li>
                                                <li>Unlimited access to CS Support</li>
                                            </ul>
                                            {{-- <p>Early bird offers available for the first <strong> 300 early
                                                    adopters,</strong>
                                                reduction of the standard package <strong>by 50% </strong> for the first 6
                                                months.
                                            </p> --}}
                                        </div>
                                        @endif


                                    </div>




                                    <div class="payfurther-plan">
                                        <p>Pay on an annual basis for a further 10% off, for both standard prices and early
                                            bird packages.
                                        </p>
                                    </div>
                                </div>

                            </div>

                        </div>
                        <section class="pr-makerequest">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="feature-cricular fut-pr">
                                            <div class="feature">
                                                <h6>Feature</h6>
                                            </div>
                                            <div class="feature fgg">
                                                <h6>Circular Starter</h6>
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
                                            <h2>CONSULTANCY</h2>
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
                    </div>
                @endif


            </div>
            <div class="loaded loderClass" style="display:none">
                <div id="loader-wrapper" style="visibility: visible;">
                    <div id="loader"></div>
                    <div class="loader-section section-left"></div>
                    <div class="loader-section section-right"></div>
                </div>
            </div>
</section>

<script>

    $(document).ready(function(){

        const buyerDiv = $(".buyerSubscroption");
        const supplierDiv = $(".supplierSubscroption");
        const roleId = "{{ Auth::user()->role }}";

        var currentPath = window.location.pathname;

        // Default behavior based on role
            if (roleId === "buyer") {
                buyerDiv.show();
                supplierDiv.hide();
            } else if (roleId === "supplier") {
                buyerDiv.hide();
                supplierDiv.show();
            } else if (roleId === "both") {

                if (currentPath === "/supplier/subscription") {
                    buyerDiv.hide();
                    supplierDiv.show();
                    $('.supplierbutton').removeClass('inactive').addClass("active");
                    $('.buyerbutton').removeClass('active').addClass('inactive');
                    $('#monthlySubsciptionSupplier').show();
                    $('#yearlySubscriptionSupplier').hide();
                }else{
                    supplierDiv.hide();
                    buyerDiv.show();
                    $('.buyerbutton').removeClass('inactive').addClass('active');
                    $('.supplierbutton').removeClass('active').addClass("inactive");
                    $('#yearlySubscription').hide();
                    $('#monthlySubsciption').show();
                }

            }

            $(".toggle button").click(function () {
                $(".toggle button").removeClass("active").addClass("inactive");
                $(this).addClass("active").removeClass("inactive");

                let target = $(this).data("btn") === "buyer" ? ".bothbuyer" : ".bothsuplier";
                $(".bothbuyer, .bothsuplier").hide();
                $(target).show();
                if(target =='.bothbuyer'){
                    $("#monthlySubsciptionSupplier").hide();
                    $("#yearlySubscriptionSupplier").hide();
                    $('#yearlySubscription').hide();
                    $('#monthlySubsciption').show();
                    $("#flexSwitchCheckSubscrption").prop("checked", true).trigger("change");
                }else{
                    $("#monthlySubsciptionSupplier").show();
                    $("#yearlySubscriptionSupplier").hide();
                    $('#yearlySubscription').hide();
                    $('#monthlySubsciption').hide();
                }
            });

            $("#switchSupplierSubscription").change(function () {
                if ($(this).is(":checked")) {
                    $("#monthlySubsciptionSupplier").show();
                    $("#yearlySubscriptionSupplier").hide();
                } else {
                    $("#monthlySubsciptionSupplier").hide();
                    $("#yearlySubscriptionSupplier").show();
                }

            }).trigger("change");

            $("#flexSwitchCheckSubscrption").change(function () {
                if ($(this).is(":checked")) {
                    $("#monthlySubsciption").show();
                    $("#yearlySubscription").hide();
                } else {
                    $("#monthlySubsciption").hide();
                    $("#yearlySubscription").show();
                }

            }).trigger("change");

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
</script>

@endsection
