@extends('frontend.layouts.app')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="text-center mb-5">
                <h1 class="display-5 fw-bold text-primary mb-3">Privacy Policy</h1>
                <p class="lead text-muted">Your privacy is important to us</p>
            </div>
            
            <div class="card border-0 shadow-lg">
                <div class="card-body p-5">
                    <div class="mb-5">
                        <p class="fs-5">This Privacy Policy outlines how My Loving Crafts collects, uses, and protects your personal information when you use our website.</p>
                    </div>
                    
                    <div class="privacy-section mb-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                                <i class="fas fa-database fs-4 text-primary"></i>
                            </div>
                            <h3 class="mb-0">Information Collection</h3>
                        </div>
                        <p class="ps-5">We automatically log technical information including your IP address, browser type, and operating system to improve our services. No personal information is collected without your consent.</p>
                    </div>
                    
                    <div class="privacy-section mb-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                                <i class="fas fa-cookie-bite fs-4 text-primary"></i>
                            </div>
                            <h3 class="mb-0">Cookies Usage</h3>
                        </div>
                        <p class="ps-5">Our website uses cookies to enhance your shopping experience and maintain your session. While most browsers accept cookies by default, you may disable them, though this may affect website functionality.</p>
                    </div>
                    
                    <div class="privacy-section mb-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                                <i class="fas fa-envelope fs-4 text-primary"></i>
                            </div>
                            <h3 class="mb-0">Communications</h3>
                        </div>
                        <p class="ps-5">When you place an order, we'll send order and shipping updates via email or SMS. You may occasionally receive promotional emails which you can unsubscribe from at any time using the link provided. We never share your contact details with third parties.</p>
                    </div>
                    
                    <div class="privacy-section mb-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                                <i class="fas fa-shield-alt fs-4 text-primary"></i>
                            </div>
                            <h3 class="mb-0">Member Data Protection</h3>
                        </div>
                        <p class="ps-5">We value your privacy. Your personal information including name, address, and contact details are kept confidential and never sold or shared with marketing agencies.</p>
                    </div>
                    
                    <div class="privacy-section mb-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                                <i class="fas fa-lock fs-4 text-primary"></i>
                            </div>
                            <h3 class="mb-0">Security Measures</h3>
                        </div>
                        <p class="ps-5">While we implement industry-standard security practices, please note that no internet transmission or electronic storage method is completely secure. We continuously work to protect your information.</p>
                    </div>
                    
                    <div class="privacy-section mb-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                                <i class="fas fa-external-link-alt fs-4 text-primary"></i>
                            </div>
                            <h3 class="mb-0">External Links</h3>
                        </div>
                        <p class="ps-5">Our website may contain links to third-party sites. We recommend reviewing their privacy policies as we don't control or endorse their content or practices.</p>
                    </div>
                    
                    <div class="privacy-section mb-5">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                                <i class="fas fa-sync-alt fs-4 text-primary"></i>
                            </div>
                            <h3 class="mb-0">Policy Updates</h3>
                        </div>
                        <p class="ps-5">We may periodically update this policy. Changes become effective immediately upon posting. We encourage you to review this page regularly for updates.</p>
                    </div>
                    
                    <div class="contact-section bg-light p-4 rounded">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                                <i class="fas fa-phone-alt fs-4 text-primary"></i>
                            </div>
                            <h3 class="mb-0">Contact Information</h3>
                        </div>
                        <div class="ps-5">
                            <p>For any questions regarding this policy, please contact us at:</p>
                            <address class="bg-white p-3 rounded">
                                <strong>Owner: Nikhil Jangid</strong><br>
                                <strong>Phone:</strong> +91 9057502860<br>
                                <strong>Email:</strong> your@email.com
                            </address>
                        </div>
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
    .privacy-section {
        border-left: 3px solid #0d6efd;
        padding-left: 15px;
    }
    .privacy-section:hover {
        background-color: #f8f9fa;
        transition: background-color 0.3s ease;
    }
    .contact-section {
        border-left: 3px solid #0d6efd;
    }
    h3 {
        color: #2c3e50;
    }
</style>
@endsection