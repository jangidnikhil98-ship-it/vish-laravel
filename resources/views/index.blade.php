@extends('frontend.layouts.app')
@section('content')
<section class="hero-banner">
    <div id="carouselExampleCaptions" class="carousel slide">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="{{ asset('img/frontend/banner.png')}}" class="d-block w-100" alt="...">
                <div class="carousel-caption ">
                    <span>Choose the Perfect Personalized Wooden Gifts</span>
                    <h5>Create lasting memories with custom <br> wooden engraved gifts</h5>
                    <p>Shop beautifully handcrafted personalized wooden photo frames, plaques, and unique gifts <br> for birthdays, weddings, anniversaries, and special occasions.</p>
                    <button>Shop Now</button>
                </div>
            </div>
            <div class="carousel-item">
                <img src="{{ asset('img/frontend/banner.png')}}" class="d-block w-100" alt="...">
                <div class="carousel-caption ">
                    <span>Choose the Perfect Personalized Wooden Gifts</span>
                    <h5>Create lasting memories with custom <br> wooden engraved gifts</h5>
                    <p>Shop beautifully handcrafted personalized wooden photo frames, plaques, and unique gifts <br> for birthdays, weddings, anniversaries, and special occasions.</p>
                    <button>Shop Now</button>
                </div>
            </div>
            <div class="carousel-item">
                <img src="{{ asset('img/frontend/banner.png')}}" class="d-block w-100" alt="...">
                <div class="carousel-caption ">
                    <span>Choose the Perfect Personalized Wooden Gifts</span>
                    <h5>Create lasting memories with custom <br> wooden engraved gifts</h5>
                    <p>Shop beautifully handcrafted personalized wooden photo frames, plaques, and unique gifts <br> for birthdays, weddings, anniversaries, and special occasions.</p>
                    <button>Shop Now</button>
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
<a href="https://wa.me/918824942813?text=Hello%20there!"
    target="_blank"
    style="
     position: fixed;
     width: 60px;
     height: 60px;
     bottom: 40px;
     right: 40px;
     background-color: #25D366;
     color: white;
     border-radius: 50%;
     text-align: center;
     font-size: 30px;
     box-shadow: 2px 2px 3px #999;
     z-index: 1000;
     display: flex;
     align-items: center;
     justify-content: center;
     text-decoration: none;
   ">
    <i class="fab fa-whatsapp"></i>


</a>


<div class="shipping-system">
    <section class="shipping-categry">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <div class="safe-payment">
                        <img src="{{ asset('img/frontend/free-shiping.svg')}}" class="img-fluid" alt="free" />
                        <h2>Free Delivery</h2>
                        <p>Orders Over $120</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="safe-payment">
                        <img src="{{ asset('img/frontend/refund.svg')}}" class="img-fluid" alt="free" />
                        <h2>Get Refund</h2>
                        <p>Within 30 Days Returns</p>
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
                    <img src="{{ asset('img/frontend/gift-image.jpg')}}" alt="Wedding & Anniversary" class="img-fluid mb-2" />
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


<!-- <section class="category-section py-5">
  <div class="container">
    <div class="our-catgery-heading">
       <h2>Anniversary Special  <span></span> </h2>
      
    </div>
    <div class="row text-center justify-content-center g-4">
      <div class="col-6 col-sm-4 col-md-3 col-lg-3" data-aos="fade-up" data-aos-duration="500">
        <div class="category-item-annivesary">
          <div class="birthday-item">
          <img src="{{ asset('img/frontend/gift-image.jpg')}}" alt="Birthday" class="img-fluid " />
          </div>
          <div class="artificial-engvraed">
          <p>Artificial Wooden Engraved Plaque with 3D printed bark for Wedding Anniversary</p>
          <div class="product-price">
          <h2>₹390.00</h2>
          <h6>₹730.00</h6>
          </div>
          </div>
        </div>
      </div>
       <div class="col-6 col-sm-4 col-md-3 col-lg-3" data-aos="fade-up" data-aos-duration="500">
        <div class="category-item-annivesary">
          <div class="birthday-item">
          <img src="{{ asset('img/frontend/gift-image.jpg')}}" alt="Birthday" class="img-fluid " />
          </div>
          <div class="artificial-engvraed">
          <p>Artificial Wooden Engraved Plaque with 3D printed bark for Wedding Anniversary</p>
          <div class="product-price">
          <h2>₹390.00</h2>
          <h6>₹730.00</h6>
          </div>
          </div>
        </div>
      </div>

       <div class="col-6 col-sm-4 col-md-3 col-lg-3" data-aos="fade-up" data-aos-duration="500">
        <div class="category-item-annivesary">
          <div class="birthday-item">
          <img src="{{ asset('img/frontend/gift-image.jpg')}}" alt="Birthday" class="img-fluid " />
          </div>
          <div class="artificial-engvraed">
          <p>Artificial Wooden Engraved Plaque with 3D printed bark for Wedding Anniversary</p>
          <div class="product-price">
          <h2>₹390.00</h2>
          <h6>₹730.00</h6>
          </div>
          </div>
        </div>
      </div>


       <div class="col-6 col-sm-4 col-md-3 col-lg-3" data-aos="fade-up" data-aos-duration="500">
        <div class="category-item-annivesary">
          <div class="birthday-item">
          <img src="{{ asset('img/frontend/gift-image.jpg')}}" alt="Birthday" class="img-fluid " />
          </div>
          <div class="artificial-engvraed">
          <p>Artificial Wooden Engraved Plaque with 3D printed bark for Wedding Anniversary</p>
          <div class="product-price">
          <h2>₹390.00</h2>
          <h6>₹730.00</h6>
          </div>
          </div>
        </div>
      </div>
    
    </div>
  </div>
</section> -->

<!-- 
<section class="category-section py-5">
    <div class="container">
        <div class="our-catgery-heading">
            <h2>Birthday And Anniversary Special<span></span> </h2>
            @if($birthdayProducts->count() > 0)
            @foreach ($birthdayProducts as $product)
            @php
            $images = $product->productImage;
            $price = $product->price;
            $discount = $product->discount ?? 0;
            $finalPrice = $price - ($price * $discount / 100);
            @endphp
        </div>
        <div class="row text-center justify-content-center g-4">
            <div class="col-6 col-sm-4 col-md-3 col-lg-3" data-aos="fade-up" data-aos-duration="500">
                <div class="category-item-annivesary">
                    <a href="{{route('frontend.page.productDetails',$product->product_name_slug)}}">
                        <div class="birthday-item">
                            <img src="{{ asset('storage/' .$product->productImage[0]->image_url) }}" class="default-img"
                                alt="{{ $product->name }}">
                        </div>
                    </a>
                     <a href="{{route('frontend.page.productDetails',$product->product_name_slug)}}">
                        <div class="artificial-engvraed">
                            <p>{{ $product->product_name }}</p>
                            <div class="product-price">
                                @if($discount > 0)
                                <h2>₹{{ number_format($finalPrice, 2) }} </h2>
                                <h6>₹{{ number_format($price, 2) }}</h6>
                                @else
                                <h6>₹{{ number_format($price, 2) }}</h6>
                                @endif
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            @endforeach
            @endif
        </div>
    </div>
</section> -->


<section class="why-chooseus">
    <div class="container">
        <div class="row">
            <div class="col-md-6" data-aos="fade-up" data-aos-duration="600">
                <div class="there-many">
                    <img src="{{ asset('img/frontend/about.png')}}" class="img-fluid" alt="many">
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


<section class="category-section py-5">
    <div class="container">
        <div class="our-catgery-heading alltimebest">
            <h2>All Time Bestsellers <span></span> </h2>
            <button>View All</button>
        </div>
        <div class="row text-center justify-content-center g-4">
            @if($bestsellers->isNotEmpty())
            @foreach ($bestsellers as $bestsellersProduct)

            @php
            $images = $bestsellersProduct->productImage ?? collect();
            $mainImage = $images->first();
            $hoverImage = $images->skip(1)->first();
            @endphp
            <div class="col-6 col-sm-4 col-md-3 col-lg-3" data-aos="fade-up" data-aos-duration="500">
                <div class="category-item-annivesary">
                    <a href="{{ route('frontend.page.productDetails', $bestsellersProduct->product_name_slug) }}">
                        <div class="birthday-item">
                            <img src="{{ asset('img/frontend/gift-image.jpg')}}" alt="Birthday" class="img-fluid " />
                        </div>
                    </a>
                    <div class="artificial-engvraed">
                        <a href="{{ route('frontend.page.productDetails', $bestsellersProduct->product_name_slug) }}">
                            <p>{{ $bestsellersProduct->product_name }}</p>
                            <div class="product-price">
                                @if($bestsellersProduct->discount > 0)
                                @php
                                $discountedPrice =
                                $bestsellersProduct->price -
                                ($bestsellersProduct->price * $bestsellersProduct->discount / 100);
                                @endphp

                                <h2>₹{{ number_format($discountedPrice, 2) }}</h2>
                                <h6>₹{{ number_format($bestsellersProduct->price, 2) }}</h6>
                                @else
                                {{ number_format($bestsellersProduct->price, 2) }}
                                @endif
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
            @endif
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
                            <img src="{{ asset('img/frontend/bhanu.png')}}" class="img-fluid" alt="client">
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
                            <img src="{{ asset('img/frontend/krish.png')}}" class="img-fluid" alt="client">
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
                            <img src="{{ asset('img/frontend/abhi.png')}}" class="img-fluid" alt="client">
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
                            <img src="{{ asset('img/frontend/abhi1.png')}}" class="img-fluid" alt="client">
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
                            <img src="{{ asset('img/frontend/ankit.png')}}" class="img-fluid" alt="client">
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
                            <img src="{{ asset('img/frontend/sachin.png')}}" class="img-fluid" alt="client">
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
                            <img src="{{ asset('img/frontend/hema.png')}}" class="img-fluid" alt="client">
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
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    // Wait for the document to be fully loaded
    $(document).ready(function() {
        AOS.init();

        $('.owl-carousel5').owlCarousel({
            loop: true,
            margin: 10,
            nav: true,
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 2
                },
                1000: {
                    items: 4
                }
            }
        });

        $('.owl-carousel2').owlCarousel({
            loop: true,
            margin: 10,
            nav: true,
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 2
                },
                1000: {
                    items: 3
                }
            }
        });

        $('.owl-carousel').owlCarousel({
            loop: true,
            margin: 10,
            nav: true,
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 3
                },
                1000: {
                    items: 1
                }
            }
        });

        // Menu toggle
        document.getElementById('menu-toggle').addEventListener('click', function() {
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