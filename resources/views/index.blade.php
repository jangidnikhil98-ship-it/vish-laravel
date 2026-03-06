@extends('frontend.layouts.app')
@section('content')
<section class="hero-banner">
    <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="{{ asset('img/frontend/banner.webp')}}" class="d-block w-100" alt="Personalized Wooden Gifts" fetchpriority="high">
                <div class="carousel-caption ">
                    <span>Choose the Perfect Personalized Wooden Gifts</span>
                    <h5>Create lasting memories with custom <br> wooden engraved gifts</h5>
                    <p>Shop beautifully handcrafted personalized wooden photo frames, plaques, and unique gifts <br> for birthdays, weddings, anniversaries, and special occasions.</p>
                    <button onclick="redirectToprodct()">Shop Now</button>
                </div>
            </div>
            <div class="carousel-item">
                <img src="{{ asset('img/frontend/banner.webp')}}" class="d-block w-100" alt="Personalized Wooden Gifts">
                <div class="carousel-caption ">
                    <span>Choose the Perfect Personalized Wooden Gifts</span>
                    <h5>Create lasting memories with custom <br> wooden engraved gifts</h5>
                    <p>Shop beautifully handcrafted personalized wooden photo frames, plaques, and unique gifts <br> for birthdays, weddings, anniversaries, and special occasions.</p>
                    <button onclick="redirectToprodct()">Shop Now</button>
                </div>
            </div>
            <div class="carousel-item">
                <img src="{{ asset('img/frontend/banner.webp')}}" class="d-block w-100" alt="Personalized Wooden Gifts">
                <div class="carousel-caption ">
                    <span>Choose the Perfect Personalized Wooden Gifts</span>
                    <h5>Create lasting memories with custom <br> wooden engraved gifts</h5>
                    <p>Shop beautifully handcrafted personalized wooden photo frames, plaques, and unique gifts <br> for birthdays, weddings, anniversaries, and special occasions.</p>
                    <button onclick="redirectToprodct()">Shop Now</button>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</section>

<div class="shipping-system">
    <section class="shipping-categry">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <div class="safe-payment">
                        <img src="{{ asset('img/frontend/free-shiping.svg')}}" class="img-fluid" alt="free" />
                        <h2>Free Delivery</h2>
                        <p>Orders Over 299</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="safe-payment">
                        <img src="{{ asset('img/frontend/refund.svg')}}" class="img-fluid" alt="free" />
                        <h2>Get Refund</h2>
                        <p>Within 7 Days Returns</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="safe-payment">
                        <img src="{{ asset('img/frontend/safe-payment.svg')}}" class="img-fluid" alt="free" />
                        <h2>Safe Payment</h2>
                        <p>100% Secure Payment</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="safe-payment">
                        <img src="{{ asset('img/frontend/support.svg')}}" class="img-fluid" alt="free" />
                        <h2>24/7 Support</h2>
                        <p>Feel Free To Call Us</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>




<section class="category-section py-5">
    <div class="container">
        <div class="our-catgery-heading">
            <h2>Our Category <span></span> </h2>

        </div>
        <div class="row text-center justify-content-center g-4 category-slider">
            <div class="col-12 col-sm-4 col-md-3 col-lg-3" data-aos="fade-up" data-aos-duration="500">
                <div class="category-item">
                    <a href="{{ route('frontend.page.products', ['type' => 'Birthday']) }}">
                    <img src="{{ asset('img/frontend/brithday.webp')}}" alt="Birthday" class="img-fluid mb-2" />
                    <p>Birthday</p>
                    </a>
                </div>
            </div>
            <div class="col-12 col-sm-4 col-md-3 col-lg-3" data-aos="fade-up" data-aos-duration="600">
                <div class="category-item">
                    <a href="{{ route('frontend.page.products', ['type' => 'bestseller']) }}">
                    <img src="{{ asset('img/frontend/manichurimage.webp')}}" alt="Miniature Frame" class="img-fluid mb-2" />
                    <p>Miniature Frame</p>
                    </a>
                </div>
            </div>
            <div class="col-12 col-sm-4 col-md-3 col-lg-3" data-aos="fade-up" data-aos-duration="700">
                <div class="category-item">
                    <a href="{{ route('frontend.page.products', ['type' => 'Wedding']) }}">
                    <img src="{{ asset('img/frontend/anniversyimag.webp')}}" alt="Wedding & Anniversary" class="img-fluid mb-2" />
                    <p>Wedding & Anniversary</p>
                    </a>
                </div>
            </div>
            <div class="col-12 col-sm-4 col-md-3 col-lg-3" data-aos="fade-up" data-aos-duration="800">
                <div class="category-item">
                    <a href="{{ route('frontend.page.products', ['type' => 'MothersDay']) }}">
                    <img src="{{ asset('img/frontend/gift-image.webp')}}" alt="Mother's Day" class="img-fluid mb-2" />
                    <p>Mother's Day</p>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="why-chooseus">
    <div class="container">
        <div class="row">
            <div class="col-md-6" data-aos="fade-up" data-aos-duration="600">
                <div class="there-many">
                    <img src="{{ asset('img/frontend/about.webp')}}" class="img-fluid" alt="many">
                </div>
            </div>
            <div class="col-md-6" data-aos="fade-up" data-aos-duration="500">
                <div class="proud-premium">
                    <h6>About Vishwakarma Gifts</h6>
                    <p>Vishwakarma Gifts is a trusted online destination for personalized wooden engraved gifts in India, crafted with care, creativity, and precision. We specialize in custom wooden photo frames, engraved wooden plaques, name boards, keychains, and unique gifting solutions designed to turn special moments into lifelong memories.</br></br>

                        Each product at Vishwakarma Gifts is handcrafted using premium-quality wood and customized with advanced engraving techniques to ensure fine detailing and long-lasting finish. Whether it’s a birthday, wedding, anniversary, Mother’s Day, or a special occasion, our personalized wooden gifts add a warm and emotional touch to every celebration.</br></br>

                        We believe that gifts should be meaningful, eco-friendly, and timeless. That’s why our wooden engraved products are thoughtfully designed to reflect love, emotions, and individuality. With easy customization, secure online payments, and reliable delivery across India, Vishwakarma Gifts makes personalized gifting simple and special.</br></br>

                        Choose Vishwakarma Gifts to celebrate your moments with beautifully crafted customized wooden gifts that speak from the heart.</p>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="category-section Bestsaller_section py-5">
    <div class="container">
        <div class="our-catgery-heading alltimebest">
            <h2>All Time Bestsellers <span></span></h2>

            <a href="{{ route('frontend.page.products', ['type' => 'bestseller']) }}"
               class="view-all-btn">
                View All Bestsellers
            </a>
        </div>

        <div class="row text-center justify-content-center g-4">

            @forelse ($bestsellers as $product)

            <div class="col-6 col-sm-4 col-md-3 col-lg-3">
                <div class="category-item-annivesary">

                    <a href="{{ route('frontend.page.productDetails', $product->product_name_slug) }}">
                        <div class="birthday-item">

                            <img
                                loading="lazy"
                                src="{{ $product->mainImage 
                                        ? asset('storage/'.$product->mainImage->image_url) 
                                        : asset('img/no-image.png') }}"
                                class="default-img"
                                alt="{{ $product->product_name }}"
                                width="300"
                                height="300"
                            >

                        </div>
                    </a>

                    <div class="artificial-engvraed">
                        <a href="{{ route('frontend.page.productDetails', $product->product_name_slug) }}">
                            
                            <p>{{ $product->product_name }}</p>

                            <div class="product-price">

                                <h2>
                                    ₹{{ number_format($product->defaultSize?->final_price ?? 0, 2) }}
                                </h2>

                                @if(optional($product->defaultSize)->price)
                                    <h6>
                                        ₹{{ number_format($product->defaultSize->price, 2) }}
                                    </h6>
                                @endif

                            </div>
                        </a>
                    </div>

                </div>
            </div>

            @empty

                <p>No products found.</p>

            @endforelse

        </div>
    </div>
</section>





<section class="testimonails secP">
    <div class="container">

        <div class="premium-domainheading mb-2">
            <p>Testimonials
            </p>
            <h2> People’s Say About Our <br>Gifts <span></span>
            </h2>
        </div>
        <div class="owl-carousel owl-theme owl-carousel2">
            <div class="item">
                <div class="testimonails-slider">
                    <div class="bcd-slider">
                        <div class="client-images">
                            <img src="{{ asset('img/frontend/bhanu.webp')}}" class="img-fluid" alt="client">
                        </div>
                        <div class="profile-name-t">
                            <h6>Bhanu Jangid</h6>
                        </div>
                    </div>

                    <p>“I ordered a custom wooden engraved photo frame from Vishwakarma Gifts and the quality exceeded my expectations. The engraving was clean, the wood finish was premium, and delivery was on time. One of the best websites for personalized wooden gifts in India."</p>
                    <div class="client-name">
                        <div class="rating-review">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <div class="profile-name">
                            <img src="{{ asset('img/frontend/quote.svg')}}" class="img-fluid" alt="quote" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="testimonails-slider">
                    <div class="bcd-slider">
                        <div class="client-images">
                            <img src="{{ asset('img/frontend/krish.webp')}}" class="img-fluid" alt="client">
                        </div>
                        <div class="profile-name-t">
                            <h6>Krishan Kumawat </h6>
                        </div>
                    </div>

                    <p>“Vishwakarma Gifts offers beautiful customized wooden engraving gifts. I ordered a name-engraved wooden plaque and it looked elegant and classy. Perfect for gifting on birthdays and special occasions."</p>
                    <div class="client-name">
                        <div class="rating-review">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <div class="profile-name">
                            <img src="{{ asset('img/frontend/quote.svg')}}" class="img-fluid" alt="quote" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="testimonails-slider">
                    <div class="bcd-slider">
                        <div class="client-images">
                            <img src="{{ asset('img/frontend/abhi.webp')}}" class="img-fluid" alt="client">
                        </div>
                        <div class="profile-name-t">
                            <h6>Abhishek</h6>
                        </div>
                    </div>

                    <p>“I surprised my wife with a personalized wooden photo frame from Vishwakarma Gifts. The detailing was outstanding and the product felt premium. Fast delivery and great packaging. Highly recommended!"</p>
                    <div class="client-name">
                        <div class="rating-review">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <div class="profile-name">
                            <img src="{{ asset('img/frontend/quote.svg')}}" class="img-fluid" alt="quote" />
                        </div>
                    </div>
                </div>
            </div>


            <div class="item">
                <div class="testimonails-slider">
                    <div class="bcd-slider">
                        <div class="client-images">
                            <img src="{{ asset('img/frontend/abhi1.webp')}}" class="img-fluid" alt="client">
                        </div>
                        <div class="profile-name-t">
                            <h6>Abhi</h6>
                        </div>
                    </div>

                    <p>“I ordered multiple products including a personalized wooden keychain and photo stand. The craftsmanship was excellent and the engraving was very precise. Vishwakarma Gifts is now my favorite store for custom wooden gifts online."</p>
                    <div class="client-name">
                        <div class="rating-review">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <div class="profile-name">
                            <img src="{{ asset('img/frontend/quote.svg')}}" class="img-fluid" alt="quote" />
                        </div>
                    </div>
                </div>
            </div>

            <div class="item">
                <div class="testimonails-slider">
                    <div class="bcd-slider">
                        <div class="client-images">
                            <img src="{{ asset('img/frontend/ankit.webp')}}" class="img-fluid" alt="client">
                        </div>
                        <div class="profile-name-t">
                            <h6>Ankit</h6>
                        </div>
                    </div>

                    <p>“Searching for a reliable site for custom wooden engraved gifts, I found Vishwakarma Gifts. Easy customization, smooth checkout, and timely delivery across India. Totally satisfied with my purchase."</p>
                    <div class="client-name">
                        <div class="rating-review">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <div class="profile-name">
                            <img src="{{ asset('img/frontend/quote.svg')}}" class="img-fluid" alt="quote" />
                        </div>
                    </div>
                </div>
            </div>

            <div class="item">
                <div class="testimonails-slider">
                    <div class="bcd-slider">
                        <div class="client-images">
                            <img src="{{ asset('img/frontend/sachin.webp')}}" class="img-fluid" alt="client">
                        </div>
                        <div class="profile-name-t">
                            <h6>Chinnu</h6>
                        </div>
                    </div>
                    <p>“The personalized wooden gift from Vishwakarma Gifts was beautifully crafted. The eco-friendly wooden material and neat engraving made it a perfect gift for birthdays and festivals."</p>
                    <div class="client-name">
                        <div class="rating-review">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <div class="profile-name">
                            <img src="{{ asset('img/frontend/quote.svg')}}" class="img-fluid" alt="quote" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="testimonails-slider">
                    <div class="bcd-slider">
                        <div class="client-images">
                            <img src="{{ asset('img/frontend/hema.webp')}}" class="img-fluid" alt="client">
                        </div>
                        <div class="profile-name-t">
                            <h6>Hemant</h6>
                        </div>
                    </div>
                    <p>“Excellent service and premium quality products. The team at Vishwakarma Gifts helped me with customization and delivered exactly what I wanted. Best personalized gift store in India."</p>
                    <div class="client-name">
                        <div class="rating-review">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <div class="profile-name">
                            <img src="{{ asset('img/frontend/quote.svg')}}" class="img-fluid" alt="quote" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js" defer></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js" defer></script>
<script>
$(document).ready(function () {

    AOS.init({
        once: true,
        disable: 'mobile'
    });

    function initCarousel(selector, itemsDesktop) {
        if ($(selector).length) {
            $(selector).owlCarousel({
                loop: true,
                margin: 10,
                nav: true,
                dots: true,
                autoplay: true,
                autoplayTimeout: 3000,
                autoplayHoverPause: true,
                touchDrag: true,
                mouseDrag: true,
                responsive: {
                    0: {
                        items: 1
                    },
                    600: {
                        items: 2
                    },
                    1000: {
                        items: itemsDesktop
                    }
                }
            });
        }
    }

    initCarousel('.owl-carousel5', 4);
    initCarousel('.owl-carousel2', 3);
    initCarousel('.owl-carousel', 1);

    // Mobile menu toggle (safe check)
    const menuToggle = document.getElementById('menu-toggle');
    const nav = document.getElementById('nav');

    if (menuToggle && nav) {
        menuToggle.addEventListener('click', function () {
            nav.classList.toggle('show');
        });
    }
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
    function redirectToprodct() {
        window.location.href = "{{ route('frontend.page.productDetails', 'customizable-engraved-on-wood-photo-frame-round-shape') }}";
    }
</script>
@endsection