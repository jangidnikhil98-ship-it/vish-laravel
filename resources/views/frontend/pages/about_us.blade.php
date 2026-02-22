@extends('frontend.layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-12 col-xl-12">

            <!-- Page Header -->
            <div class="text-center mb-5">
                <h1 class="display-5 fw-bold theme-title mb-2">About Us</h1>
                <p class="lead text-muted">
                    “Every Gift is a Story Waiting to be Told!”
                </p>
            </div>

            <!-- Main Card -->
            <div class="card border-0 shadow-lg policy-wrapper">
                <div class="card-body p-5">

                    <p class="fs-5 mb-4">
                        Welcome to <strong>Vishwakarma Gifts</strong>, where every present is crafted to leave a lasting impression!
                        Our mission is to provide personalized gifts that celebrate life’s special milestones and create meaningful connections.
                    </p>

                    <div class="about-section">
                        <h2>Why Choose Vishwakarma Gifts?</h2>
                        <p>
                            At Vishwakarma Gifts, we recognize that no two relationships are the same.
                            That’s why we offer thoughtfully designed gifts tailored for every celebration.
                            From birthdays and anniversaries to weddings and baby showers, our artisans
                            create items that are visually stunning and emotionally impactful.
                        </p>
                    </div>

                    <div class="about-section">
                        <h2>Gifts as Unique as Your Loved Ones</h2>
                        <p>
                            Looking for a meaningful way to express love, appreciation, or gratitude?
                            We offer handcrafted items including engraved keepsakes, wooden photo frames,
                            and personalized décor — each designed to become a cherished memory.
                        </p>
                    </div>

                    <div class="about-section">
                        <h2>Unmatched Quality & Craftsmanship</h2>
                        <p>
                            Quality is the cornerstone of everything we do.
                            Using premium materials and advanced engraving techniques,
                            we ensure every product reflects elegance, durability, and fine craftsmanship.
                        </p>
                    </div>

                    <div class="about-section">
                        <h2>Reliable Delivery, Every Time</h2>
                        <p>
                            We understand how important timely delivery is.
                            Whether planned in advance or ordered last-minute,
                            we ensure fast and dependable shipping so your gifts arrive on time.
                        </p>
                    </div>

                    <div class="about-section">
                        <h2>Memories That Last a Lifetime</h2>
                        <p>
                            Personalized gifts create unforgettable moments.
                            At Vishwakarma Gifts, we’re honored to be part of your celebrations
                            and help turn special occasions into lifelong memories.
                        </p>
                    </div>

                    <!-- Closing -->
                    <div class="theme-alert mt-4">
                        <p class="mb-0">
                            Explore our unique collection today and experience the joy of giving with
                            <strong>Vishwakarma Gifts</strong>.
                        </p>
                    </div>

                    <!-- Contact -->
                    <div class="contact-box text-center mt-5 p-4 rounded">
                        <h4>Contact Us</h4>
                        <p class="mb-1">
                            Email:
                            <a href="mailto:giftsvishwakarma@gmail.com">
                                giftsvishwakarma@gmail.com
                            </a>
                        </p>
                        <p class="mb-1">
                            Phone:
                            <a href="tel:+918824942813">+91 8824942813</a>
                        </p>
                        <p class="mt-2 fw-semibold">
                            Vishwakarma Gifts — Crafted to Celebrate Life’s Precious Moments 🎁
                        </p>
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
.about-section {
    margin-bottom: 2.5rem;
}

.about-section h2 {
    color: var(--wood);
    font-weight: 700;
    margin-bottom: 0.8rem;
}

/* Alert */
.theme-alert {
    background: #fff6ec;
    border-left: 5px solid var(--wood);
    padding: 1.3rem;
    border-radius: 8px;
}

/* Contact Box */
.contact-box {
    background: #ffffff;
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

/* Text */
p {
    line-height: 1.7;
}
</style>
@endsection
