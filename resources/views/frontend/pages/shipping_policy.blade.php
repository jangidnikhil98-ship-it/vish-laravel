@extends('frontend.layouts.app')
@section('content')
<div class="terms-section mb-5">
    <h2 class="text-primary mb-4 d-flex align-items-center">
        <span class="badge bg-primary me-3">9</span>
        Shipping Policy
    </h2>
    
    <div class="ps-5">
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="h-100 p-4 border rounded bg-light">
                    <h4 class="text-dark mb-3 d-flex align-items-center">
                        <i class="fas fa-truck text-primary me-2"></i>
                        Domestic Shipping (India)
                    </h4>
                    <ul class="mb-0">
                        <li>Shipped via registered domestic couriers</li>
                        <li>Delivered through India speed post</li>
                        <li>Covering all pin codes across India</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="policy-point mb-4">
            <h4 class="text-dark">Processing Time</h4>
            <ul>
                <li>Orders typically ship within 2-4 business days</li>
                <li>May vary based on product customization needs</li>
                <li>Subject to delivery date confirmed during order processing</li>
            </ul>
        </div>
        
        <div class="policy-point mb-4">
            <h4 class="text-dark">Delivery Timeline</h4>
            <ul>
                <li>We guarantee to hand over to courier within 2-4 days</li>
                <li>Actual delivery time depends on courier/postal service</li>
                <li>Not responsible for delays by shipping carriers</li>
            </ul>
        </div>
        
        <div class="alert alert-warning">
            <h5 class="alert-heading">Important Notes</h5>
            <ul class="mb-0">
                <li>All shipments go to the address provided during checkout</li>
                <li>Delivery confirmations sent to your registered email</li>
                <li>For any shipping issues, contact:
                    <ul>
                        <li>Phone: <a href="tel:+8824942813">+91 8824942813</a></li>
                        <li>Email: <a href="mailto:giftsvishwakarma@gmail.com">giftsvishwakarma@gmail.com</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection