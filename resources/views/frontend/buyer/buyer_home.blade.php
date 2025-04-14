@extends('frontend.layouts.app')
@section('content')
@php
$user = Auth::user();
$hasStripeCustomerId = !is_null($user->stripe_customer_id);
$hasAddress = \App\Models\Address::where('user_id', $user->id)->exists();
$highlightCompanyProfile = $hasStripeCustomerId && $hasAddress;
// If highlightCompanyProfile is true, remove class; else add it.
$companyProfileClass = $highlightCompanyProfile ? '' : 'highlighted';
@endphp
<section class="dashboard dashboardpage">
    <div class="container-fluid px-3 px-xl-4">
        <div class="product-searchpage">
            @include('frontend.includes.sidebar')
            <div class="right-products pt-4 pt-xl-5">

                @if(!$highlightCompanyProfile)
                <div class="profile-banner">
                    <span class="banner-text">
                        <strong>GET FULL ACCESS – COMPLETE YOUR PROFILE! 🚀</strong>
                        Add your company, payment, and personal details to unlock all platform features.
                    </span>
                    <a href="{{ route('frontend.buyer.profile') }}" class="complete-btn">COMPLETE NOW <img
                            src="{{ asset('img/frontend/image_arrow-right.png')}}" class="img-fluid complete-img" alt="f-img"></a>
                </div>
                @endif



                <div class="buyer-banner">
                    <div class="welcme-procurebanner">
                        <h1>Revolutionize your sourcing journey with ProcureCircular</h1>
                        <h6>save time, reduce waste, and elevate your
                            sustainability impact.</h6>
                        <p>At ProcureCircular, we empower buyers to source affordable, high quality and sustainable materials. Join a trusted
                            network of brands and suppliers to build a smarter, greener supply chain with our intuitive, data-driven platform.</p>
                    </div>
                </div>
                <div class="features-list">
                    <h2>The features</h2>
                </div>
                <div class="fet-list">
                    <div class="row">

                        <div class="col-md-6 ps-3">
                            <div class="platform-proc">
                                <div class="brokrage-platfrom">
                                    <img src="{{ asset('img/frontend/image_account.png')}}" class="img-fluid" alt="image_account">
                                </div>
                                <div class="brokrage-platfrom-content">
                                    <h2>Manage your Account as a Buyer or a Supplier, or both.</h2>
                                    <p>Understand your net commercial and environmental position via the ProcureCircular
                                        Dashboard. View additional features to help improve your organisation’s
                                        sustainability position.</p>
                                    <a href="{{route('frontend.buyer.orderManagement')}}"> View more</a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 pe-3">
                            <div class="platform-proc">
                                <div class="brokrage-platfrom">
                                    <img src="{{ asset('img/frontend/f-img.png')}}" class="img-fluid" alt="f-img">
                                </div>
                                <div class="brokrage-platfrom-content">
                                    <h2>Our Circular Brokerage Platform </h2>
                                    <p>Learn how ProcureCircular’s brokerage platform can work for your business,
                                        recirculating materials across your supply chain and supplier network.</p>
                                    <a href="{{route('frontend.buyer.circularMarketPlace')}}"> View more</a>
                                </div>
                            </div>
                        </div>

                        
                    </div>
                </div>


                <div class="buyer-introduce">
                    <div class="int-button">
                        <button>BUYER</button>
                        <h2>Introduce Circularity and Sustainability into your End-Product.</h2>
                        <h6>As a buyer via ProcureCircular understand the environmental impact that can be achieved and
                            cost savings from sourcing ReUse.</h6>
                    </div>
                </div>


                <div class="expoler-list">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="expoler-list-lp">
                                <div class="brokrage-platfromlp-content">
                                    <img src="{{ asset('img/frontend/exploer-1.png')}}" class="img-fluid" alt="f-img">
                                </div>
                                <div class="brokrage-platfromlp-content-content">
                                    <div>
                                        <h2>Search and explore </h2>
                                        <p>The brokerage marketplace offers a variety of materials to search through to
                                            reduce the environmental footprint of your end product.</p>
                                    </div>
                                    <a href="#"> View more</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="expoler-list-lp">
                                <div class="brokrage-platfromlp-content">
                                    <img src="{{ asset('img/frontend/exploer-2.png')}}" class="img-fluid" alt="f-img">
                                </div>
                                <div class="brokrage-platfromlp-content-content">
                                    <div>
                                        <h2>Request for material</h2>
                                        <p>The unique feature allows Buyers to put a request to market to understand if
                                            there is the value of secondary feedstocks in the market to fulfil a minimum
                                            order of a product range.</p>
                                    </div>
                                    <a href="{{route('frontend.buyer.requestManagement')}}"> View more</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="expoler-list-lp">
                                <div class="brokrage-platfromlp-content">
                                    <img src="{{ asset('img/frontend/exploer-3.png')}}" class="img-fluid" alt="f-img">
                                </div>
                                <div class="brokrage-platfromlp-content-content">
                                    <div>
                                        <h2>Manage your account</h2>
                                        <p>Manage your account: A list of your orders, with a 360-degree analysis of
                                            spend, with the contributing environmental data unlocked.</p>
                                    </div>
                                    <a href="{{route('frontend.buyer.dashboard')}}"> View more</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection