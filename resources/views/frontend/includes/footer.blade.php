<footer class="footer">
  <div class="container">
    <div class="row footer-content mb-5">
      <div class="col-md-4 footer-section">
        <h4>Important Links</h4>
        <ul>
          <li><a href="{{route('frontend.page.privacyPolicy')}}">Privacy Policy</a></li>
          <li><a href="{{route('frontend.page.returnsPolicy')}}">Returns Policy</a></li>
          <li><a href="{{route('frontend.page.termsAndService')}}">Terms of Service</a></li>
          <li><a href="{{route('frontend.page.shippingPolicy')}}">Shipping Policy</a></li>
        </ul>
      </div>
      <div class="col-md-4 footer-section">
        <h4>Quick Links</h4>
        <ul>
          <li><a href="{{route('frontend.page.aboutUs')}}">About Store</a></li>
          <li><a href="{{route('frontend.page.blogsPage')}}">Blogs</a></li>
          <li><a href="{{route('frontend.page.contactUs')}}">Contact Us</a></li>
        </ul>
      </div>
      <div class="col-md-4 footer-section contact-info">
        <h4>Contact Information</h4>
        <p><strong>Vishwakarma Gifts</strong> specializes in crafting unique, personalized gifts that express your love and make relationships stronger.</p>
        <p><strong>Whatsapp :</strong> <a href="tel:+918511784724">+91 8824942813</a></p>
        <p><strong>Email :</strong> <a href="mailto:giftsvishwakarma@gmail.com">giftsvishwakarma@gmail.com</a></p>
        <p><strong>Jaipur, Rajasthan – 302013</strong></p>
      </div>
    </div>

    <div class="row footer-bottom border-top pt-4 text-center">
           <div class="col-12">
        <p style="color: white">© {{ date('Y') }}, Vishwakarma Gifts All Rights Reserved.</p>
      </div>
    </div>
  </div>
</footer>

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