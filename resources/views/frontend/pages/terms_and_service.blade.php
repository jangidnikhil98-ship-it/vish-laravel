@extends('frontend.layouts.app')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="text-center mb-5">
                <h1 class="display-5 fw-bold text-primary mb-3">Terms of Service</h1>
                <p class="lead text-muted">Please read these terms carefully before using our services</p>
            </div>
            
            <div class="card border-0 shadow-lg">
                <div class="card-body p-5">
                    <div class="alert alert-info mb-5">
                        <p class="mb-0">By using mishtigifts.com, you agree to comply with and be bound by the following terms and conditions.</p>
                    </div>
                    
                    <!-- 1. Introduction Section -->
                    <div class="terms-section mb-5">
                        <h2 class="text-primary mb-4 d-flex align-items-center">
                            <span class="badge bg-primary me-3">1</span>
                            Introduction
                        </h2>
                        
                        <div class="ps-5">
                            <p>mishtigifts.com is a gifting service provider operating throughout India. We reserve the right to accept or reject any order after verifying contact details.</p>
                            
                            <div class="policy-point mb-4">
                                <h4 class="text-dark">Marketing & Product Variations</h4>
                                <ul>
                                    <li>Client images may be used for marketing unless objected to</li>
                                    <li>Actual products may slightly vary from website images</li>
                                    <li>Product specifications (size, color, etc.) are approximate</li>
                                    <li>We may substitute similar products when necessary</li>
                                </ul>
                            </div>
                            
                            <div class="policy-point mb-4">
                                <h4 class="text-dark">Website Usage</h4>
                                <ul>
                                    <li>All content is for personal, non-commercial use only</li>
                                    <li>Unauthorized reproduction or distribution is prohibited</li>
                                    <li>Prices and product availability may change without notice</li>
                                    <li>We reserve the right to limit sales to resellers</li>
                                </ul>
                            </div>
                            
                            <div class="alert alert-warning">
                                <strong>Note:</strong> Due to the time-sensitive nature of gifts, we cannot provide previews for every order as it may delay delivery.
                            </div>
                        </div>
                    </div>
                    
                    <!-- 2. Refund Policy Section -->
                    <div class="terms-section mb-5">
                        <h2 class="text-primary mb-4 d-flex align-items-center">
                            <span class="badge bg-primary me-3">2</span>
                            Refund Policy
                        </h2>
                        
                        <div class="ps-5">
                            <div class="policy-point mb-4">
                                <h4 class="text-dark">Cancellation by MISHTIGIFTS</h4>
                                <ul>
                                    <li>We may cancel orders due to stock limitations, pricing errors, or credit issues</li>
                                    <li>Perishable items get one delivery attempt only - no refunds for failed deliveries</li>
                                </ul>
                            </div>
                            
                            <div class="policy-point mb-4">
                                <h4 class="text-dark">Cancellation by Customer</h4>
                                <ul>
                                    <li>Cancelled orders incur a 3% processing fee</li>
                                    <li>Refunds processed within 7-10 working days</li>
                                    <li>No refunds after production begins or order is dispatched</li>
                                    <li>Email cancellation requests to <a href="mailto:mishtigifts0104@gmail.com">mishtigifts0104@gmail.com</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <!-- 3. Change Details Section -->
                    <div class="terms-section mb-5">
                        <h2 class="text-primary mb-4 d-flex align-items-center">
                            <span class="badge bg-primary me-3">3</span>
                            Billing/Shipping Details
                        </h2>
                        
                        <div class="ps-5">
                            <ul>
                                <li>Contact us immediately at <a href="mailto:mishtigifts0104@gmail.com">mishtigifts0104@gmail.com</a> or WhatsApp +91 8511784734 for corrections</li>
                                <li>Changes can only be made before dispatch</li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- 4. Media Requirements Section -->
                    <div class="terms-section mb-5">
                        <h2 class="text-primary mb-4 d-flex align-items-center">
                            <span class="badge bg-primary me-3">4</span>
                            Media Requirements
                        </h2>
                        
                        <div class="ps-5">
                            <div class="policy-point mb-4">
                                <h4 class="text-dark">Photos/Images</h4>
                                <ul>
                                    <li>Submit HD quality images only</li>
                                    <li>Follow all product-specific instructions carefully</li>
                                    <li>We're not responsible for output quality with poor source images</li>
                                    <li>Photo collages/mosaics not accepted</li>
                                </ul>
                            </div>
                            
                            <div class="policy-point">
                                <h4 class="text-dark">Messages/Text</h4>
                                <ul>
                                    <li>Not all emojis/symbols can be engraved</li>
                                    <li>Products ship as-is if no message is provided</li>
                                    <li>Double-check messages as they'll be printed exactly as submitted</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <!-- 5. Product Addons Section -->
                    <div class="terms-section mb-5">
                        <h2 class="text-primary mb-4 d-flex align-items-center">
                            <span class="badge bg-primary me-3">5</span>
                            Product Addons
                        </h2>
                        
                        <div class="ps-5">
                            <ul>
                                <li>Final price may differ from website due to processing</li>
                                <li>Add-ons default to 1 quantity per product</li>
                                <li>Damaged add-ons during transit will be replaced/refunded</li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- 6. Legal Terms Section -->
                    <div class="terms-section mb-5">
                        <h2 class="text-primary mb-4 d-flex align-items-center">
                            <span class="badge bg-primary me-3">6</span>
                            Legal Terms
                        </h2>
                        
                        <div class="ps-5">
                            <ul>
                                <li>Mishti Gifts operates from Bhopal, Madhya Pradesh</li>
                                <li>All legal matters subject to Surat jurisdiction only</li>
                                <li>Not responsible for delivery delays by courier services</li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- 7. Customer Responsibilities Section -->
                    <div class="terms-section mb-5">
                        <h2 class="text-primary mb-4 d-flex align-items-center">
                            <span class="badge bg-primary me-3">7</span>
                            Customer Responsibilities
                        </h2>
                        
                        <div class="ps-5">
                            <ul>
                                <li>Provide complete and accurate delivery information</li>
                                <li>Additional charges apply for returns due to incorrect details</li>
                                <li>Record unboxing videos for damage claims (send to WhatsApp +91 8511784734 or email)</li>
                                <li>Report product issues within 24 hours of delivery</li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- 8. Product Complaints Section -->
                    <div class="terms-section">
                        <h2 class="text-primary mb-4 d-flex align-items-center">
                            <span class="badge bg-primary me-3">8</span>
                            Product Complaints
                        </h2>
                        
                        <div class="ps-5">
                            <ul>
                                <li>Require unboxing video for defective product claims</li>
                                <li>Replacements take 10-15 days after receiving returned item</li>
                                <li>No returns for used, tampered, or damaged packaging</li>
                                <li>Contact <a href="mailto:mishtigifts0104@gmail.com">mishtigifts0104@gmail.com</a> within 24 hours of delivery</li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Contact Box -->
                    <div class="contact-box bg-light p-4 rounded text-center mt-5">
                        <h4 class="text-primary mb-3">Need Assistance?</h4>
                        <p class="mb-2">For any questions regarding our terms of service:</p>
                        <p class="mb-1">
                            <strong>Email:</strong> <a href="mailto:mishtigifts0104@gmail.com">mishtigifts0104@gmail.com</a>
                        </p>
                        <p class="mb-0">
                            <strong>WhatsApp:</strong> +91 8511784734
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
    .terms-section {
        border-bottom: 1px solid #eee;
        padding-bottom: 2rem;
        margin-bottom: 2rem;
    }
    .policy-point {
        background-color: #f8f9fa;
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    .policy-point h4 {
        color: #2c3e50;
        margin-bottom: 1rem;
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
    .badge {
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }
</style>
@endsection