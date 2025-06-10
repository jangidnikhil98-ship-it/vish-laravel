@extends('frontend.layouts.app')
@section('content')
<section class="hero">
    <div class="container">
        <div class="row">
            <div class="col-md-5">
                <div class="best-shop" data-aos="fade-up" data-aos-duration="500" data-aos-easing="ease-in-sine">
                    <h6>Best Gift Shop</h6><br>
                    <span class="typewriter-text"></span>
                    <p>
                        There are many variations of passages orem psum available but the majority
                        have suffered.
                    </p>
                    <button>Shop Now</button>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="category-section py-5">
    <div class="container">
        <div class="row text-center justify-content-center g-4">
            <div class="col-6 col-sm-4 col-md-3 col-lg-3" data-aos="fade-up" data-aos-duration="500">
                <div class="category-item">
                    <img src="{{ asset('img/frontend/gift-image.jpg')}}" alt="Birthday" class="img-fluid mb-2" />
                    <p>Birthday</p>
                </div>
            </div>
            <div class="col-6 col-sm-4 col-md-3 col-lg-3" data-aos="fade-up" data-aos-duration="600">
                <div class="category-item">
                    <img src="{{ asset('img/frontend/gift-image.jpg')}}" alt="Miniature Frame" class="img-fluid mb-2" />
                    <p>Miniature Frame</p>
                </div>
            </div>
            <div class="col-6 col-sm-4 col-md-3 col-lg-3" data-aos="fade-up" data-aos-duration="700">
                <div class="category-item">
                    <img src="{{ asset('img/frontend/gift-image.jpg')}}" alt="Wedding & Anniversary"
                        class="img-fluid mb-2" />
                    <p>Wedding & Anniversary</p>
                </div>
            </div>
            <div class="col-6 col-sm-4 col-md-3 col-lg-3" data-aos="fade-up" data-aos-duration="800">
                <div class="category-item">
                    <img src="{{ asset('img/frontend/gift-image.jpg')}}" alt="Mother's Day" class="img-fluid mb-2" />
                    <p>Mother's Day</p>
                </div>
            </div>

        </div>
    </div>
</section>


<section class="best-service">
    <div class="container">
        <div class="row" data-aos="fade-up" data-aos-duration="1000">
            <div class="col-md-3">
                <div class="free-delivery">
                    <div class="delivery-icon">
                        <i class="fa-solid fa-truck"></i>
                    </div>
                    <div class="delvery-content">
                        <h6>Free Delivery</h6>
                        <p>Orders Over $120</p>
                    </div>
                </div>
            </div>


            <div class="col-md-3">
                <div class="free-delivery">
                    <div class="delivery-icon">
                        <i class="fa-solid fa-arrows-rotate"></i>
                    </div>
                    <div class="delvery-content">
                        <h6>Get Refund</h6>
                        <p>Within 30 Days Returns</p>
                    </div>
                </div>
            </div>


            <div class="col-md-3">
                <div class="free-delivery">
                    <div class="delivery-icon">
                        <i class="fa-solid fa-credit-card"></i>
                    </div>
                    <div class="delvery-content">
                        <h6>Safe Payment</h6>
                        <p>100% Secure Payment</p>
                    </div>
                </div>
            </div>


            <div class="col-md-3">
                <div class="free-delivery">
                    <div class="delivery-icon">
                        <i class="fa-solid fa-headset"></i>
                    </div>
                    <div class="delvery-content">
                        <h6>24/7 Support</h6>
                        <p>Feel Free To Call Us</p>
                    </div>
                </div>
            </div>




        </div>
    </div>
</section>



<section class="why-chooseus">
    <div class="container">
        <div class="row">
            <div class="col-md-5" data-aos="fade-up" data-aos-duration="500">
                <div class="proud-premium">
                    <h6>Why Choose Us</h6>
                    <h2>We Provide Premium Quality Gifts For You</h2>
                </div>
            </div>

            <div class="col-md-7" data-aos="fade-up" data-aos-duration="600">
                <div class="there-many">
                    <div class="gift-items">
                        <img src="{{ asset('img/frontend/many.jpg')}}" class="img-fluid" alt="many">
                    </div>
                    <div class="avilabe-majority">
                        <p>There are many variations of passages available but the majority have suffered you are going
                            to use a passage you need to be sure alteration in some form by injected humour randomised
                            words even slightly believable.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-duration="700">

                <div class="trusted-partner">
                    <div class="trusted-logo">
                        <img src="{{ asset('img/frontend/warranty.svg')}}" class="img-fluid" alt="svg')}}">
                    </div>
                    <div class="trus-content">
                        <h6>Trusted Partner</h6>
                        <p>It is a long established fact that a reader will be distracted by the readable content of a
                            page when looking at its layout.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-duration="800">

                <div class="trusted-partner">
                    <div class="trusted-logo">
                        <img src="{{ asset('img/frontend/price.svg')}}" class="img-fluid" alt="svg')}}">
                    </div>
                    <div class="trus-content">
                        <h6>Affordable Price</h6>
                        <p>It is a long established fact that a reader will be distracted by the readable content of a
                            page when looking at its layout.
                        </p>
                    </div>
                </div>
            </div>



            <div class="col-md-4" data-aos="fade-up" data-aos-duration="900">

                <div class="trusted-partner">
                    <div class="trusted-logo">
                        <img src="{{ asset('img/frontend/delivery.svg')}}" class="img-fluid" alt="svg')}}">
                    </div>
                    <div class="trus-content">
                        <h6>Free Shipping</h6>
                        <p>It is a long established fact that a reader will be distracted by the readable content of a
                            page when looking at its layout.

                        </p>
                    </div>
                </div>
            </div>


        </div>
    </div>
</section>


<section class="oulatestgift">
    <div class="our-latestproduct">
        <h2>Our Latest Product</h2>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-md-3" data-aos="fade-up" data-aos-duration="500">
                <div class="gift-confirm">
                    <div class="image-wrapper">

                        <img src="{{ asset('img/frontend/latest-gift.jpg')}}" class="img-fluid" alt="gift">
                        <div class="overlay"></div>
                    </div>

                </div>
            </div>
            <div class="col-md-3" data-aos="fade-up" data-aos-duration="700">
                <div class="gift-confirm">
                    <div class="image-wrapper">

                        <img src="{{ asset('img/frontend/latest-gift.jpg')}}" class="img-fluid" alt="gift">
                        <div class="overlay"></div>
                    </div>

                </div>
            </div>

            <div class="col-md-3" data-aos="fade-up" data-aos-duration="900">
                <div class="gift-confirm">
                    <div class="image-wrapper">

                        <img src="{{ asset('img/frontend/latest-gift.jpg')}}" class="img-fluid" alt="gift">
                        <div class="overlay"></div>
                    </div>

                </div>
            </div>

            <div class="col-md-3" data-aos="fade-up" data-aos-duration="1100">
                <div class="gift-confirm">
                    <div class="image-wrapper">

                        <img src="{{ asset('img/frontend/latest-gift.jpg')}}" class="img-fluid" alt="gift">
                        <div class="overlay"></div>
                    </div>

                </div>
            </div>




        </div>
    </div>
</section>




<section class="trending-items">
    <div class="container">
        <div class="trending-heading">
            <h2 class="site-title">Trending Items</h2>
            <a href="#">View More</a>
        </div>
        <div class="row" data-aos="fade-up" data-aos-duration="1000">
            <div class="owl-carousel owl-theme owl-carousel5">
                <div class="item">
                    <img src="{{ asset('img/frontend/trend-img.jpg')}}" class="img-fluid" alt="trend">
                </div>

                <div class="item">
                    <img src="{{ asset('img/frontend/trend-img.jpg')}}" class="img-fluid" alt="trend">
                </div>
                <div class="item">
                    <img src="{{ asset('img/frontend/trend-img.jpg')}}" class="img-fluid" alt="trend">
                </div>
                <div class="item">
                    <img src="{{ asset('img/frontend/trend-img.jpg')}}" class="img-fluid" alt="trend">
                </div>
                <div class="item">
                    <img src="{{ asset('img/frontend/trend-img.jpg')}}" class="img-fluid" alt="trend">
                </div>
                <div class="item">
                    <img src="{{ asset('img/frontend/trend-img.jpg')}}" class="img-fluid" alt="trend">
                </div>
                <div class="item">
                    <img src="{{ asset('img/frontend/trend-img.jpg')}}" class="img-fluid" alt="trend">
                </div>
                <div class="item">
                    <img src="{{ asset('img/frontend/trend-img.jpg')}}" class="img-fluid" alt="trend">
                </div>
            </div>
        </div>

    </div>
</section>



<section class="product-section container">
    <div class="trending-heading">

        <h2 class="site-title">All Time Bestsellers</h2>

    </div>

    <div class="row g-4">
        <!-- Product Card -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-duration="1000">
            <div class="product-card">
                <div class="product-image">
                    <span class="sale-badge">Sale</span>
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary.jpg')}}"
                        class="default-img" alt="Wooden Frame">
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary-2.jpg')}}"
                        class="hover-img" alt="Wooden Frame Hover">
                </div>
                <h4>Personalized Wooden Slice Photo Frame – Wedding Anniversary</h4>
                <p class="price">
                    <span class="discounted">Rs. 690.00</span>
                    <span class="original">Rs. 1,380.00</span>
                </p>
            </div>
        </div>
        <!-- Repeat Product Cards -->
        <!-- You can duplicate and change the content as needed -->
        <!-- Example for second product -->

        <div class="col-12 col-sm-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-duration="1200">
            <div class="product-card">
                <div class="product-image">
                    <span class="sale-badge">Sale</span>
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary.jpg')}}"
                        class="default-img" alt="Wooden Frame">
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary-2.jpg')}}"
                        class="hover-img" alt="Wooden Frame Hover">
                </div>
                <h4>Personalized Wooden Slice Photo Frame – Wedding Anniversary</h4>
                <p class="price">
                    <span class="discounted">Rs. 690.00</span>
                    <span class="original">Rs. 1,380.00</span>
                </p>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-duration="1400">
            <div class="product-card">
                <div class="product-image">
                    <span class="sale-badge">Sale</span>
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary.jpg')}}"
                        class="default-img" alt="Wooden Frame">
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary-2.jpg')}}"
                        class="hover-img" alt="Wooden Frame Hover">
                </div>
                <h4>Personalized Wooden Slice Photo Frame – Wedding Anniversary</h4>
                <p class="price">
                    <span class="discounted">Rs. 690.00</span>
                    <span class="original">Rs. 1,380.00</span>
                </p>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-duration="1400">
            <div class="product-card">
                <div class="product-image">
                    <span class="sale-badge">Sale</span>
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary.jpg')}}"
                        class="default-img" alt="Wooden Frame">
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary-2.jpg')}}"
                        class="hover-img" alt="Wooden Frame Hover">
                </div>
                <h4>Personalized Wooden Slice Photo Frame – Wedding Anniversary</h4>
                <p class="price">
                    <span class="discounted">Rs. 690.00</span>
                    <span class="original">Rs. 1,380.00</span>
                </p>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-duration="1600">
            <div class="product-card">
                <div class="product-image">
                    <span class="sale-badge">Sale</span>
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary.jpg')}}"
                        class="default-img" alt="Wooden Frame">
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary-2.jpg')}}"
                        class="hover-img" alt="Wooden Frame Hover">
                </div>
                <h4>Personalized Wooden Slice Photo Frame – Wedding Anniversary</h4>
                <p class="price">
                    <span class="discounted">Rs. 690.00</span>
                    <span class="original">Rs. 1,380.00</span>
                </p>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-duration="1800">
            <div class="product-card">
                <div class="product-image">
                    <span class="sale-badge">Sale</span>
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary.jpg')}}"
                        class="default-img" alt="Wooden Frame">
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary-2.jpg')}}"
                        class="hover-img" alt="Wooden Frame Hover">
                </div>
                <h4>Personalized Wooden Slice Photo Frame – Wedding Anniversary</h4>
                <p class="price">
                    <span class="discounted">Rs. 690.00</span>
                    <span class="original">Rs. 1,380.00</span>
                </p>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-duration="1600">
            <div class="product-card">
                <div class="product-image">
                    <span class="sale-badge">Sale</span>
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary.jpg')}}"
                        class="default-img" alt="Wooden Frame">
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary-2.jpg')}}"
                        class="hover-img" alt="Wooden Frame Hover">
                </div>
                <h4>Personalized Wooden Slice Photo Frame – Wedding Anniversary</h4>
                <p class="price">
                    <span class="discounted">Rs. 690.00</span>
                    <span class="original">Rs. 1,380.00</span>
                </p>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-duration="1700">
            <div class="product-card">
                <div class="product-image">
                    <span class="sale-badge">Sale</span>
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary.jpg')}}"
                        class="default-img" alt="Wooden Frame">
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary-2.jpg')}}"
                        class="hover-img" alt="Wooden Frame Hover">
                </div>
                <h4>Personalized Wooden Slice Photo Frame – Wedding Anniversary</h4>
                <p class="price">
                    <span class="discounted">Rs. 690.00</span>
                    <span class="original">Rs. 1,380.00</span>
                </p>
            </div>
        </div>
        <!-- Continue duplicating for other products... -->
    </div>
    <div class="view-all-wrapper mt-5">
        <button class="view-all-btn">View all</button>
    </div>
</section>












<section class="testimonails secP">
    <div class="premium-domainheading mb-2">
        <h2 style="color: rgba(24, 24, 24, 1);">Testimonials
            <span></span>
        </h2>
        <p style="color: rgba(94, 94, 94, 1);"> Hear from people who made it big</p>
    </div>
    <div class="container">
        <div class="owl-carousel owl-theme owl-carousel2">
            <div class="item">
                <div class="testimonails-slider">
                    <div class="client-images">
                        <img src="{{ asset('img/frontend/01.jpg')}}" class="img-fluid" alt="client">
                    </div>
                    <div class="rating-review">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <p>“Purchasing my Web3 domain was seamless! Now I use my domain as my wallet address, making
                        transactions much easier. The process was quick, and the support team was incredibly helpful."
                    </p>
                    <div class="client-name">
                        <div class="profile-name-t">
                            <h6>Emma T. </h6>
                            <p>– Blockchain Developer</p>
                        </div>
                        <div class="profile-name">
                            <i class="fa-solid fa-thumbs-up"></i>
                            <h6> Testimonails</h6>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="testimonails-slider">
                    <div class="client-images">
                        <img src="{{ asset('img/frontend/01.jpg')}}" class="img-fluid" alt="client">
                    </div>
                    <div class="rating-review">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <p>“Purchasing my Web3 domain was seamless! Now I use my domain as my wallet address, making
                        transactions much easier. The process was quick, and the support team was incredibly helpful."
                    </p>
                    <div class="client-name">
                        <div class="profile-name-t">
                            <h6>Emma T. </h6>
                            <p>– Blockchain Developer</p>
                        </div>
                        <div class="profile-name">
                            <i class="fa-solid fa-thumbs-up"></i>
                            <h6> Testimonails</h6>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="testimonails-slider">
                    <div class="client-images">
                        <img src="{{ asset('img/frontend/01.jpg')}}" class="img-fluid" alt="client">
                    </div>
                    <div class="rating-review">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <p>“Purchasing my Web3 domain was seamless! Now I use my domain as my wallet address, making
                        transactions much easier. The process was quick, and the support team was incredibly helpful."
                    </p>
                    <div class="client-name">
                        <div class="profile-name-t">
                            <h6>Emma T. </h6>
                            <p>– Blockchain Developer</p>
                        </div>
                        <div class="profile-name">
                            <i class="fa-solid fa-thumbs-up"></i>
                            <h6> Testimonails</h6>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="testimonails-slider">
                    <div class="client-images">
                        <img src="{{ asset('img/frontend/01.jpg')}}" class="img-fluid" alt="client">
                    </div>
                    <div class="rating-review">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <p>“Purchasing my Web3 domain was seamless! Now I use my domain as my wallet address, making
                        transactions much easier. The process was quick, and the support team was incredibly helpful."
                    </p>
                    <div class="client-name">
                        <div class="profile-name-t">
                            <h6>Emma T. </h6>
                            <p>– Blockchain Developer</p>
                        </div>
                        <div class="profile-name">
                            <i class="fa-solid fa-thumbs-up"></i>
                            <h6> Testimonails</h6>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="testimonails-slider">
                    <div class="client-images">
                        <img src="{{ asset('img/frontend/01.jpg')}}" class="img-fluid" alt="client">
                    </div>
                    <div class="rating-review">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <p>“Purchasing my Web3 domain was seamless! Now I use my domain as my wallet address, making
                        transactions much easier. The process was quick, and the support team was incredibly helpful."
                    </p>
                    <div class="client-name">
                        <div class="profile-name-t">
                            <h6>Emma T. </h6>
                            <p>– Blockchain Developer</p>
                        </div>
                        <div class="profile-name">
                            <i class="fa-solid fa-thumbs-up"></i>
                            <h6> Testimonails</h6>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="testimonails-slider">
                    <div class="client-images">
                        <img src="{{ asset('img/frontend/01.jpg')}}" class="img-fluid" alt="client">
                    </div>
                    <div class="rating-review">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <p>“Purchasing my Web3 domain was seamless! Now I use my domain as my wallet address, making
                        transactions much easier. The process was quick, and the support team was incredibly helpful."
                    </p>
                    <div class="client-name">
                        <div class="profile-name-t">
                            <h6>Emma T. </h6>
                            <p>– Blockchain Developer</p>
                        </div>
                        <div class="profile-name">
                            <i class="fa-solid fa-thumbs-up"></i>
                            <h6> Testimonails</h6>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="testimonails-slider">
                    <div class="client-images">
                        <img src="{{ asset('img/frontend/01.jpg')}}" class="img-fluid" alt="client">
                    </div>
                    <div class="rating-review">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <p>“Purchasing my Web3 domain was seamless! Now I use my domain as my wallet address, making
                        transactions much easier. The process was quick, and the support team was incredibly helpful."
                    </p>
                    <div class="client-name">
                        <div class="profile-name-t">
                            <h6>Emma T. </h6>
                            <p>– Blockchain Developer</p>
                        </div>
                        <div class="profile-name">
                            <i class="fa-solid fa-thumbs-up"></i>
                            <h6> Testimonails</h6>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="testimonails-slider">
                    <div class="client-images">
                        <img src="{{ asset('img/frontend/01.jpg')}}" class="img-fluid" alt="client">
                    </div>
                    <div class="rating-review">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <p>“Purchasing my Web3 domain was seamless! Now I use my domain as my wallet address, making
                        transactions much easier. The process was quick, and the support team was incredibly helpful."
                    </p>
                    <div class="client-name">
                        <div class="profile-name-t">
                            <h6>Emma T. </h6>
                            <p>– Blockchain Developer</p>
                        </div>
                        <div class="profile-name">
                            <i class="fa-solid fa-thumbs-up"></i>
                            <h6> Testimonails</h6>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="testimonails-slider">
                    <div class="client-images">
                        <img src="{{ asset('img/frontend/01.jpg')}}" class="img-fluid" alt="client">
                    </div>
                    <div class="rating-review">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <p>“Purchasing my Web3 domain was seamless! Now I use my domain as my wallet address, making
                        transactions much easier. The process was quick, and the support team was incredibly helpful."
                    </p>
                    <div class="client-name">
                        <div class="profile-name-t">
                            <h6>Emma T. </h6>
                            <p>– Blockchain Developer</p>
                        </div>
                        <div class="profile-name">
                            <i class="fa-solid fa-thumbs-up"></i>
                            <h6> Testimonails</h6>
                        </div>
                    </div>
                </div>
            </div>



        </div>

    </div>
</section>


<section class="stats-section container">
    <div class="row justify-content-center text-center g-4">
        <div class="col-6 col-sm-4 col-md-3">
            <div class="stat-item">
                <img src="https://cdn-icons-png.flaticon.com/512/2583/2583369.png" alt="Happy Customers" />
                <h3>Free Delivery</h3>
                <p>Across India</p>
            </div>
        </div>
        <div class="col-6 col-sm-4 col-md-3">
            <div class="stat-item">
                <img src="https://cdn-icons-png.flaticon.com/512/684/684908.png" alt="Cities Covered" />
                <h3>Responsive</h3>
                <p>Customer Support</p>
            </div>
        </div>
        <div class="col-6 col-sm-4 col-md-3">
            <div class="stat-item">
                <img src="https://cdn-icons-png.flaticon.com/512/197/197419.png" alt="Made in India" />
                <h3>Data Privacy</h3>
                <p>100% Guaranteed</p>
            </div>
        </div>
        <div class="col-6 col-sm-4 col-md-3">
            <div class="stat-item">
                <img src="https://cdn-icons-png.flaticon.com/512/1048/1048318.png" alt="On-Time Delivery" />
                <h3>Product</h3>
                <p>Personalization</p>
            </div>
        </div>
    </div>
</section>

<section class="product-section container">
    <div class="trending-heading">
        <h2 class="site-title">Anniversary Special</h2>
    </div>
    <div class="row g-4">
        <!-- Product Card -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="product-card">
                <div class="product-image">
                    <span class="sale-badge">Sale</span>
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary.jpg')}}"
                        class="default-img" alt="Wooden Frame">
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary-2.jpg')}}"
                        class="hover-img" alt="Wooden Frame Hover">
                </div>
                <h4>Personalized Wooden Slice Photo Frame – Wedding Anniversary</h4>
                <p class="price">
                    <span class="discounted">Rs. 690.00</span>
                    <span class="original">Rs. 1,380.00</span>
                </p>
            </div>
        </div>
        <!-- Repeat Product Cards -->
        <!-- You can duplicate and change the content as needed -->
        <!-- Example for second product -->

        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="product-card">
                <div class="product-image">
                    <span class="sale-badge">Sale</span>
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary.jpg')}}"
                        class="default-img" alt="Wooden Frame">
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary-2.jpg')}}"
                        class="hover-img" alt="Wooden Frame Hover">
                </div>
                <h4>Personalized Wooden Slice Photo Frame – Wedding Anniversary</h4>
                <p class="price">
                    <span class="discounted">Rs. 690.00</span>
                    <span class="original">Rs. 1,380.00</span>
                </p>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="product-card">
                <div class="product-image">
                    <span class="sale-badge">Sale</span>
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary.jpg')}}"
                        class="default-img" alt="Wooden Frame">
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary-2.jpg')}}"
                        class="hover-img" alt="Wooden Frame Hover">
                </div>
                <h4>Personalized Wooden Slice Photo Frame – Wedding Anniversary</h4>
                <p class="price">
                    <span class="discounted">Rs. 690.00</span>
                    <span class="original">Rs. 1,380.00</span>
                </p>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="product-card">
                <div class="product-image">
                    <span class="sale-badge">Sale</span>
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary.jpg')}}"
                        class="default-img" alt="Wooden Frame">
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary-2.jpg')}}"
                        class="hover-img" alt="Wooden Frame Hover">
                </div>
                <h4>Personalized Wooden Slice Photo Frame – Wedding Anniversary</h4>
                <p class="price">
                    <span class="discounted">Rs. 690.00</span>
                    <span class="original">Rs. 1,380.00</span>
                </p>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="product-card">
                <div class="product-image">
                    <span class="sale-badge">Sale</span>
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary.jpg')}}"
                        class="default-img" alt="Wooden Frame">
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary-2.jpg')}}"
                        class="hover-img" alt="Wooden Frame Hover">
                </div>
                <h4>Personalized Wooden Slice Photo Frame – Wedding Anniversary</h4>
                <p class="price">
                    <span class="discounted">Rs. 690.00</span>
                    <span class="original">Rs. 1,380.00</span>
                </p>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="product-card">
                <div class="product-image">
                    <span class="sale-badge">Sale</span>
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary.jpg')}}"
                        class="default-img" alt="Wooden Frame">
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary-2.jpg')}}"
                        class="hover-img" alt="Wooden Frame Hover">
                </div>
                <h4>Personalized Wooden Slice Photo Frame – Wedding Anniversary</h4>
                <p class="price">
                    <span class="discounted">Rs. 690.00</span>
                    <span class="original">Rs. 1,380.00</span>
                </p>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="product-card">
                <div class="product-image">
                    <span class="sale-badge">Sale</span>
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary.jpg')}}"
                        class="default-img" alt="Wooden Frame">
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary-2.jpg')}}"
                        class="hover-img" alt="Wooden Frame Hover">
                </div>
                <h4>Personalized Wooden Slice Photo Frame – Wedding Anniversary</h4>
                <p class="price">
                    <span class="discounted">Rs. 690.00</span>
                    <span class="original">Rs. 1,380.00</span>
                </p>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="product-card">
                <div class="product-image">
                    <span class="sale-badge">Sale</span>
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary.jpg')}}"
                        class="default-img" alt="Wooden Frame">
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary-2.jpg')}}"
                        class="hover-img" alt="Wooden Frame Hover">
                </div>
                <h4>Personalized Wooden Slice Photo Frame – Wedding Anniversary</h4>
                <p class="price">
                    <span class="discounted">Rs. 690.00</span>
                    <span class="original">Rs. 1,380.00</span>
                </p>
            </div>
        </div>
        <!-- Continue duplicating for other products... -->
    </div>
    <div class="view-all-wrapper mt-5">
        <button class="view-all-btn">View all</button>
    </div>
</section>
<section class="product-section container">
    <h2 class="mb-4">Birthday Special</h2>
    <div class="row g-4">
        <!-- Product Card -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="product-card">
                <div class="product-image">
                    <span class="sale-badge">Sale</span>
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary.jpg')}}"
                        class="default-img" alt="Wooden Frame">
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary-2.jpg')}}"
                        class="hover-img" alt="Wooden Frame Hover">
                </div>
                <h4>Personalized Wooden Slice Photo Frame – Wedding Anniversary</h4>
                <p class="price">
                    <span class="discounted">Rs. 690.00</span>
                    <span class="original">Rs. 1,380.00</span>
                </p>
            </div>
        </div>
        <!-- Repeat Product Cards -->
        <!-- You can duplicate and change the content as needed -->
        <!-- Example for second product -->

        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="product-card">
                <div class="product-image">
                    <span class="sale-badge">Sale</span>
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary.jpg')}}"
                        class="default-img" alt="Wooden Frame">
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary-2.jpg')}}"
                        class="hover-img" alt="Wooden Frame Hover">
                </div>
                <h4>Personalized Wooden Slice Photo Frame – Wedding Anniversary</h4>
                <p class="price">
                    <span class="discounted">Rs. 690.00</span>
                    <span class="original">Rs. 1,380.00</span>
                </p>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="product-card">
                <div class="product-image">
                    <span class="sale-badge">Sale</span>
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary.jpg')}}"
                        class="default-img" alt="Wooden Frame">
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary-2.jpg')}}"
                        class="hover-img" alt="Wooden Frame Hover">
                </div>
                <h4>Personalized Wooden Slice Photo Frame – Wedding Anniversary</h4>
                <p class="price">
                    <span class="discounted">Rs. 690.00</span>
                    <span class="original">Rs. 1,380.00</span>
                </p>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="product-card">
                <div class="product-image">
                    <span class="sale-badge">Sale</span>
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary.jpg')}}"
                        class="default-img" alt="Wooden Frame">
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary-2.jpg')}}"
                        class="hover-img" alt="Wooden Frame Hover">
                </div>
                <h4>Personalized Wooden Slice Photo Frame – Wedding Anniversary</h4>
                <p class="price">
                    <span class="discounted">Rs. 690.00</span>
                    <span class="original">Rs. 1,380.00</span>
                </p>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="product-card">
                <div class="product-image">
                    <span class="sale-badge">Sale</span>
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary.jpg')}}"
                        class="default-img" alt="Wooden Frame">
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary-2.jpg')}}"
                        class="hover-img" alt="Wooden Frame Hover">
                </div>
                <h4>Personalized Wooden Slice Photo Frame – Wedding Anniversary</h4>
                <p class="price">
                    <span class="discounted">Rs. 690.00</span>
                    <span class="original">Rs. 1,380.00</span>
                </p>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="product-card">
                <div class="product-image">
                    <span class="sale-badge">Sale</span>
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary.jpg')}}"
                        class="default-img" alt="Wooden Frame">
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary-2.jpg')}}"
                        class="hover-img" alt="Wooden Frame Hover">
                </div>
                <h4>Personalized Wooden Slice Photo Frame – Wedding Anniversary</h4>
                <p class="price">
                    <span class="discounted">Rs. 690.00</span>
                    <span class="original">Rs. 1,380.00</span>
                </p>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="product-card">
                <div class="product-image">
                    <span class="sale-badge">Sale</span>
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary.jpg')}}"
                        class="default-img" alt="Wooden Frame">
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary-2.jpg')}}"
                        class="hover-img" alt="Wooden Frame Hover">
                </div>
                <h4>Personalized Wooden Slice Photo Frame – Wedding Anniversary</h4>
                <p class="price">
                    <span class="discounted">Rs. 690.00</span>
                    <span class="original">Rs. 1,380.00</span>
                </p>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="product-card">
                <div class="product-image">
                    <span class="sale-badge">Sale</span>
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary.jpg')}}"
                        class="default-img" alt="Wooden Frame">
                    <img src="{{ asset('img/frontend/PersonalizedWoodenSlicePhotoFrame-WeddingAnniversary-2.jpg')}}"
                        class="hover-img" alt="Wooden Frame Hover">
                </div>
                <h4>Personalized Wooden Slice Photo Frame – Wedding Anniversary</h4>
                <p class="price">
                    <span class="discounted">Rs. 690.00</span>
                    <span class="original">Rs. 1,380.00</span>
                </p>
            </div>
        </div>
        <!-- Continue duplicating for other products... -->
    </div>
    <div class="view-all-wrapper mt-5">
        <button class="view-all-btn">View all</button>
    </div>
</section>


<section class="stats-section container py-5">
    <div class="row text-center justify-content-center g-4">
        <div class="col-6 col-sm-4 col-md-3">
            <div class="stat-item mx-auto">
                <img src="https://cdn-icons-png.flaticon.com/512/2583/2583369.png" alt="Happy Customers"
                    class="img-fluid mb-3" />
                <h3>15,000+</h3>
                <p>Happy Customers</p>
            </div>
        </div>
        <div class="col-6 col-sm-4 col-md-3">
            <div class="stat-item mx-auto">
                <img src="https://cdn-icons-png.flaticon.com/512/684/684908.png" alt="Cities Covered"
                    class="img-fluid mb-3" />
                <h3>3,500+</h3>
                <p>Cities Covered</p>
            </div>
        </div>
        <div class="col-6 col-sm-4 col-md-3">
            <div class="stat-item mx-auto">
                <img src="https://cdn-icons-png.flaticon.com/512/197/197419.png" alt="Made in India"
                    class="img-fluid mb-3" />
                <h3>100%</h3>
                <p>Made In India</p>
            </div>
        </div>
        <div class="col-6 col-sm-4 col-md-3">
            <div class="stat-item mx-auto">
                <img src="https://cdn-icons-png.flaticon.com/512/1048/1048318.png" alt="On-Time Delivery"
                    class="img-fluid mb-3" />
                <h3>On-Time Delivery</h3>
                <p>Assurance</p>
            </div>
        </div>
    </div>
</section>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    // Wait for the document to be fully loaded
    $(document).ready(function() {
        AOS.init();
        
        $('.owl-carousel5').owlCarousel({
            loop:true,
            margin:10,
            nav:true,
            responsive:{
                0:{ items:1 },
                600:{ items:3 },
                1000:{ items:4 }
            }
        });
        
        $('.owl-carousel2').owlCarousel({
            loop:true,
            margin:10,
            nav:true,
            responsive:{
                0:{ items:1 },
                600:{ items:3 },
                1000:{ items:3 }
            }
        });
        
        $('.owl-carousel').owlCarousel({
            loop:true,
            margin:10,
            nav:true,
            responsive:{
                0:{ items:1 },
                600:{ items:3 },
                1000:{ items:1 }
            }
        });
        
        // Menu toggle
        document.getElementById('menu-toggle').addEventListener('click', function () {
            document.getElementById('nav').classList.toggle('show');
        });
    });

    // Typewriter effect (can stay outside as it uses DOMContentLoaded)
    const text = "Choose Perfect\nGifts From Us";
    const target = document.querySelector(".typewriter-text");
    let index = 0;
    let isDeleting = false;

    function typeWriter() {
        if (!isDeleting) {
            const char = text.charAt(index);
            target.innerHTML += char === "\n" ? "<br>" : char;
            index++;

            if (index <= text.length) {
                setTimeout(typeWriter, 80);
            } else {
                setTimeout(() => {
                    isDeleting = true;
                    typeWriter();
                }, 1500);
            }
        } else {
            const currentText = target.innerText;
            target.innerHTML = currentText.slice(0, -1).replace("\n", "<br>");
            
            if (index > 0) {
                index--;
                setTimeout(typeWriter, 50);
            } else {
                isDeleting = false;
                setTimeout(typeWriter, 500);
            }
        }
    }

    window.addEventListener('DOMContentLoaded', typeWriter);
</script>
@endsection