@extends('frontend.layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-12 col-xl-12">

            <!-- Page Header -->
            <div class="text-center mb-5">
                <h1 class="display-5 fw-bold theme-title mb-2">Refund Policy</h1>
                <p class="text-muted">Our policies for cancellations and refunds</p>
            </div>

            <!-- Main Card -->
            <div class="card border-0 shadow-lg policy-wrapper">
                <div class="card-body p-5">

                    <div class="theme-alert mb-5">
                        <p class="mb-0">
                            Please read this policy carefully before placing your order. This document outlines our cancellation and refund procedures.
                        </p>
                    </div>

                    <!-- Cancellation Policy -->
                    <div class="policy-section">
                        <h2>
                            <span class="badge theme-badge me-3">1</span>
                            Cancellation Policy
                        </h2>

                        <div class="policy-point">
                            <h4>Cancellation by Vishwakarma Gifts</h4>
                            <p>We reserve the right to cancel orders under certain circumstances, including:</p>
                            <ul>
                                <li>Product quantity limitations</li>
                                <li>Errors in product or pricing information</li>
                                <li>Credit department limitations</li>
                            </ul>
                            <p class="mt-2">
                                For perishable items, delivery is attempted only once. No refunds are possible if delivery fails due to incorrect address or recipient unavailability.
                            </p>
                        </div>

                        <div class="policy-point">
                            <h4>Cancellation by Customer</h4>
                            <ul>
                                <li>3% processing fee will be deducted from refunded amount</li>
                                <li>Refunds are processed within 7–10 working days</li>
                                <li>No refunds after production has started or order is dispatched</li>
                            </ul>
                            <p class="mt-2">
                                To cancel an order, email us at
                                <a href="mailto:giftsvishwakarma@gmail.com">giftsvishwakarma@gmail.com</a>
                            </p>

                            <div class="theme-alert mt-3">
                                <strong>Note:</strong> As all products are personalized, production begins shortly after order confirmation.
                            </div>
                        </div>
                    </div>

                    <!-- Terms & Conditions -->
                    <div class="policy-section">
                        <h2>
                            <span class="badge theme-badge me-3">2</span>
                            Terms & Conditions
                        </h2>

                        <div class="policy-point">
                            <h4>Customer Responsibilities</h4>
                            <ul>
                                <li>Extra delivery charges apply for returns due to incorrect address</li>
                                <li>We verify customer details and may reject incorrect requests</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Product Complaints -->
                    <div class="policy-section">
                        <h2>
                            <span class="badge theme-badge me-3">3</span>
                            Product Complaints
                        </h2>

                        <div class="policy-point">
                            <ul>
                                <li>Unboxing video is mandatory for defective product claims</li>
                                <li>Replacements take 10–15 working days after receiving returned item</li>
                                <li>No returns for used, tampered, or damaged packaging</li>
                            </ul>
                            <p class="mt-2">
                                Please report issues within 24 hours of delivery to
                                <a href="mailto:giftsvishwakarma@gmail.com">giftsvishwakarma@gmail.com</a>
                            </p>
                        </div>
                    </div>

                    <!-- Contact -->
                    <div class="contact-box text-center mt-5 p-4 rounded">
                        <h4>Need Help?</h4>
                        <p class="mb-1">
                            Email:
                            <a href="mailto:giftsvishwakarma@gmail.com">
                                giftsvishwakarma@gmail.com
                            </a>
                        </p>
                    </div>

                    <div class="text-end mt-4">
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<style>
:root {
    --wood: #613A18;
    --wood-dark: #4b2d12;
    --wood-light: #f6eee7;
}

/* Title */
.theme-title {
    color: var(--wood);
}

/* Wrapper */
.policy-wrapper {
    background: #faf7f4;
    border-radius: 18px;
}

/* Sections */
.policy-section {
    margin-bottom: 3rem;
    padding-bottom: 2rem;
    border-bottom: 1px dashed #d8c4b2;
}

.policy-section h2 {
    color: var(--wood);
    font-weight: 700;
    display: flex;
    align-items: center;
}

/* Badge */
.theme-badge {
    background: var(--wood);
    width: 34px;
    height: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Policy Card */
.policy-point {
    background: var(--wood-light);
    border-left: 5px solid var(--wood);
    padding: 1.6rem;
    border-radius: 10px;
    margin-top: 1.5rem;
}

.policy-point h4 {
    color: var(--wood-dark);
    font-weight: 600;
}

/* Alert */
.theme-alert {
    background: #fff6ec;
    border-left: 5px solid var(--wood);
    padding: 1.2rem;
    border-radius: 8px;
}

/* Contact Box */
.contact-box {
    background: #fff;
    border-left: 5px solid var(--wood);
}

.contact-box h4 {
    color: var(--wood);
}

/* Links */
a {
    color: var(--wood);
    font-weight: 500;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

/* Lists */
ul {
    padding-left: 1.2rem;
}

li {
    margin-bottom: 0.5rem;
}
</style>
@endsection
