@extends('frontend.layouts.app')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="text-center mb-5">
                <h1 class="display-5 fw-bold text-primary mb-3">Refund Policy</h1>
                <p class="lead text-muted">Our policies for cancellations and refunds</p>
            </div>
            
            <div class="card border-0 shadow-lg">
                <div class="card-body p-5">
                    <div class="alert alert-info mb-5">
                        <p class="mb-0">Please read this policy carefully before placing your order. This document outlines our cancellation and refund procedures.</p>
                    </div>
                    
                    <div class="refund-section mb-5">
                        <h2 class="text-primary mb-4">Cancellation Policy</h2>
                        
                        <div class="policy-point mb-4">
                            <h4 class="d-flex align-items-center">
                                <span class="badge bg-primary me-3">1</span>
                                Cancellation by Vishwakarma
                            </h4>
                            <div class="ps-5">
                                <p>We reserve the right to cancel orders under certain circumstances including:</p>
                                <ul>
                                    <li>Product quantity limitations</li>
                                    <li>Errors in product or pricing information</li>
                                    <li>Credit department limitations</li>
                                </ul>
                                <p>For perishable items, delivery is attempted only once. No refunds are possible if delivery fails due to incorrect address or recipient unavailability.</p>
                            </div>
                        </div>
                        
                        <div class="policy-point mb-4">
                            <h4 class="d-flex align-items-center">
                                <span class="badge bg-primary me-3">2</span>
                                Cancellation by Customer
                            </h4>
                            <div class="ps-5">
                                <ul>
                                    <li>Cancelled orders will be refunded after deducting a 3% processing fee</li>
                                    <li>Refunds are processed within 7-10 working days</li>
                                    <li>No refunds possible after work has begun or order is dispatched</li>
                                </ul>
                                <p>To cancel an order, please email us at <a href="mailto:giftsvishwakarma@gmail.com">giftsvishwakarma@gmail.com</a></p>
                                <div class="alert alert-warning mt-3">
                                    <strong>Note:</strong> As all our products are personalized, we begin production shortly after receiving your order.
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="terms-section mb-5">
                        <h2 class="text-primary mb-4">Terms & Conditions</h2>
                        
                        <div class="policy-point">
                            <h4 class="d-flex align-items-center">
                                <span class="badge bg-primary me-3">1</span>
                                Customer Responsibilities
                            </h4>
                            <div class="ps-5">
                                <ul>
                                    <li>Additional delivery charges apply for returned parcels due to incorrect address information</li>
                                    <li>We verify all provided information and may reject requests with incorrect details</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="complaint-section mb-5">
                        <h2 class="text-primary mb-4">Product Complaints</h2>
                        
                        <div class="policy-point">
                            <div class="ps-5">
                                <ul>
                                    <li>Defective products require an unboxing video for verification</li>
                                    <li>Replacements take 10-15 days after receiving the returned product</li>
                                    <li>No returns accepted for used, tampered, or damaged packaging</li>
                                </ul>
                                <p>Please report any issues within 24 hours of delivery to <a href="mailto:giftsvishwakarma@gmail.com">giftsvishwakarma@gmail.com</a></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="contact-box bg-light p-4 rounded text-center">
                        <h4 class="text-primary mb-3">Need Help?</h4>
                        <p class="mb-2">For any questions regarding our refund policy:</p>
                        <p class="mb-0">
                            <strong>Email:</strong> <a href="mailto:giftsvishwakarma@gmail.com">giftsvishwakarma@gmail.com</a>
                        </p>
                    </div>
                    
                    <div class="text-end mt-4">
                        <p class="text-muted"><small>Last updated: {{ date('F j, Y') }}</small></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .refund-section, .terms-section, .complaint-section {
        border-bottom: 1px solid #eee;
        padding-bottom: 2rem;
    }
    .policy-point {
        background-color: #f8f9fa;
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    .policy-point h4 {
        color: #2c3e50;
    }
    .contact-box {
        border-left: 4px solid #0d6efd;
    }
    ul {
        padding-left: 1.5rem;
    }
    li {
        margin-bottom: 0.5rem;
    }
</style>
@endsection