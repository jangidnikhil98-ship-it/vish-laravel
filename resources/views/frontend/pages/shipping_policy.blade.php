@extends('frontend.layouts.app')

@section('content')
<style>
    .policy-wrapper {
    background: #faf7f4;
    padding: 50px;
    border-radius: 14px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.06);
}

.policy-title {
    color: #613A18;
    font-weight: 700;
    letter-spacing: 0.5px;
}

.policy-card {
    background: #ffffff;
    border-left: 5px solid #613A18;
    padding: 25px 30px;
    border-radius: 10px;
}

.policy-heading {
    color: #4b2d12;
    font-weight: 600;
    margin-bottom: 12px;
}

.policy-card ul {
    margin-bottom: 0;
    padding-left: 18px;
}

.policy-card li {
    margin-bottom: 6px;
}

.policy-footer {
    margin-top: 40px;
    padding-top: 25px;
    border-top: 1px dashed #c9b6a6;
}

.policy-footer h5 {
    color: #613A18;
    font-weight: 600;
}

.policy-footer a {
    color: #613A18;
    font-weight: 500;
    text-decoration: none;
}

.policy-footer a:hover {
    text-decoration: underline;
}

</style>
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-12 col-xl-12">

            <div class="policy-wrapper">

                <h2 class="text-center mb-5 policy-title">
                    Shipping Policy
                </h2>

                <div class="policy-card mb-4">
                    <h4 class="policy-heading">
                        <i class="fas fa-truck me-2"></i>
                        Domestic Shipping (India)
                    </h4>
                    <ul>
                        <li>Shipped via trusted domestic couriers</li>
                        <li>Delivered through India Speed Post</li>
                        <li>Covering all PIN codes across India</li>
                    </ul>
                </div>

                <div class="policy-card mb-4">
                    <h4 class="policy-heading">Processing Time</h4>
                    <ul>
                        <li>Orders ship within 2–4 business days</li>
                        <li>Custom engraving may take extra time</li>
                        <li>Delivery date confirmed during processing</li>
                    </ul>
                </div>

                <div class="policy-card mb-4">
                    <h4 class="policy-heading">Delivery Timeline</h4>
                    <ul>
                        <li>Handed to courier within 2–4 working days</li>
                        <li>Delivery depends on courier service</li>
                        <li>Courier delays are beyond our control</li>
                    </ul>
                </div>

                <div class="policy-footer text-center">
                    <h5>Important Notes</h5>
                    <p>Orders ship to checkout address only</p>
                    <p>Tracking sent to registered email</p>

                    <p class="mb-1">
                        📞 <a href="tel:+918824942813">+91 8824942813</a>
                    </p>
                    <p>
                        ✉️ <a href="mailto:giftsvishwakarma@gmail.com">
                            giftsvishwakarma@gmail.com
                        </a>
                    </p>
                </div>

            </div>

        </div>
    </div>
</div>
@endsection
