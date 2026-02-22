@extends('frontend.layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-12 col-xl-12">

            <!-- Page Header -->
            <div class="text-center mb-5">
                <h1 class="display-5 fw-bold theme-title mb-2">Privacy Policy</h1>
                <p class="text-muted">Your privacy is important to us</p>
            </div>

            <!-- Main Card -->
            <div class="card border-0 shadow-lg policy-wrapper">
                <div class="card-body p-5">

                    <div class="theme-alert mb-5">
                        <p class="mb-0 fs-6">
                            This Privacy Policy outlines how My Loving Crafts collects, uses, and protects your personal information when you use our website.
                        </p>
                    </div>

                    <!-- Information Collection -->
                    <div class="policy-section">
                        <h2>
                            <span class="badge theme-badge me-3">1</span>
                            Information Collection
                        </h2>
                        <p>
                            We automatically log technical information such as IP address, browser type, and operating system to improve our services. No personal information is collected without your consent.
                        </p>
                    </div>

                    <!-- Cookies -->
                    <div class="policy-section">
                        <h2>
                            <span class="badge theme-badge me-3">2</span>
                            Cookies Usage
                        </h2>
                        <p>
                            Our website uses cookies to enhance your shopping experience and maintain session information. You may disable cookies in your browser, though this may affect certain site features.
                        </p>
                    </div>

                    <!-- Communications -->
                    <div class="policy-section">
                        <h2>
                            <span class="badge theme-badge me-3">3</span>
                            Communications
                        </h2>
                        <p>
                            When you place an order, you will receive order and shipping updates via email or SMS. Promotional emails may be sent occasionally, and you may unsubscribe at any time. We never share your contact details with third parties.
                        </p>
                    </div>

                    <!-- Member Data -->
                    <div class="policy-section">
                        <h2>
                            <span class="badge theme-badge me-3">4</span>
                            Member Data Protection
                        </h2>
                        <p>
                            Your personal information including name, address, and contact details are kept confidential and are never sold, rented, or shared with marketing agencies.
                        </p>
                    </div>

                    <!-- Security -->
                    <div class="policy-section">
                        <h2>
                            <span class="badge theme-badge me-3">5</span>
                            Security Measures
                        </h2>
                        <p>
                            We use industry-standard security measures to protect your data. However, no online transmission or storage system can be guaranteed to be 100% secure.
                        </p>
                    </div>

                    <!-- External Links -->
                    <div class="policy-section">
                        <h2>
                            <span class="badge theme-badge me-3">6</span>
                            External Links
                        </h2>
                        <p>
                            Our website may contain links to third-party websites. We are not responsible for their privacy practices or content and recommend reviewing their policies separately.
                        </p>
                    </div>

                    <!-- Updates -->
                    <div class="policy-section">
                        <h2>
                            <span class="badge theme-badge me-3">7</span>
                            Policy Updates
                        </h2>
                        <p>
                            This Privacy Policy may be updated periodically. Any changes take effect immediately upon posting. We encourage you to review this page regularly.
                        </p>
                    </div>

                    <!-- Footer -->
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
    margin-bottom: 2.8rem;
    padding-bottom: 2rem;
    border-bottom: 1px dashed #d8c4b2;
}

.policy-section h2 {
    color: var(--wood);
    font-weight: 700;
    display: flex;
    align-items: center;
    margin-bottom: 1rem;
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

/* Alert */
.theme-alert {
    background: #fff6ec;
    border-left: 5px solid var(--wood);
    padding: 1.3rem;
    border-radius: 8px;
}

/* Text */
p {
    font-size: 1rem;
    line-height: 1.7;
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
</style>
@endsection
