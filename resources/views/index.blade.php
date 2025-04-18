<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mishti Gifts - Thoughtful Personalized Gifts</title>
    <style>
        /* Reset and base styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            color: #333;
            line-height: 1.6;
        }
        
        a {
            text-decoration: none;
            color: inherit;
        }
        
        ul {
            list-style: none;
        }
        
        /* Header styles */
        header {
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 5%;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .logo img {
            height: 40px;
        }
        
        nav ul {
            display: flex;
            gap: 25px;
        }
        
        nav ul li a {
            font-weight: 500;
            font-size: 15px;
            transition: color 0.3s;
        }
        
        nav ul li a:hover {
            color: #ff6b6b;
        }
        
        .header-icons {
            display: flex;
            gap: 20px;
        }
        
        .header-icons a {
            font-size: 20px;
        }
        
        /* Hero section */
        .hero {
            position: relative;
            height: 80vh;
            background-color: #f9f9f9;
            display: flex;
            align-items: center;
            overflow: hidden;
        }
        
        .hero-image {
            position: absolute;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
            padding: 0 5%;
            max-width: 1400px;
            margin: 0 auto;
            color: #fff;
            width: 100%;
        }
        
        .hero-content h1 {
            font-size: 48px;
            margin-bottom: 20px;
            font-weight: 700;
        }
        
        .hero-content p {
            font-size: 18px;
            margin-bottom: 30px;
            max-width: 600px;
        }
        
        .hero-button {
            display: inline-block;
            background-color: #ff6b6b;
            color: white;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .hero-button:hover {
            background-color: #ff5252;
            transform: translateY(-2px);
        }
        
        /* Categories section */
        .categories {
            padding: 80px 5%;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .section-title h2 {
            font-size: 32px;
            font-weight: 700;
            color: #333;
        }
        
        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 30px;
        }
        
        .category-card {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .category-card:hover {
            transform: translateY(-10px);
        }
        
        .category-image {
            height: 200px;
            width: 100%;
            object-fit: cover;
        }
        
        .category-info {
            padding: 20px;
            text-align: center;
        }
        
        .category-info h3 {
            font-size: 18px;
            margin-bottom: 10px;
        }
        
        /* Featured products */
        .featured {
            padding: 80px 5%;
            background-color: #f9f9f9;
        }
        
        .featured-container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
        }
        
        .product-card {
            background-color: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }
        
        .product-card:hover {
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            transform: translateY(-5px);
        }
        
        .product-image {
            height: 250px;
            width: 100%;
            object-fit: cover;
        }
        
        .product-info {
            padding: 20px;
        }
        
        .product-title {
            font-size: 16px;
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .product-price {
            color: #ff6b6b;
            font-weight: 700;
            font-size: 18px;
        }
        
        /* Testimonials */
        .testimonials {
            padding: 80px 5%;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .testimonial-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
        }
        
        .testimonial-card {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .testimonial-text {
            font-style: italic;
            margin-bottom: 20px;
        }
        
        .testimonial-author {
            font-weight: 600;
        }
        
        /* Newsletter */
        .newsletter {
            padding: 80px 5%;
            background-color: #ff6b6b;
            color: white;
            text-align: center;
        }
        
        .newsletter-container {
            max-width: 600px;
            margin: 0 auto;
        }
        
        .newsletter h2 {
            font-size: 32px;
            margin-bottom: 20px;
        }
        
        .newsletter p {
            margin-bottom: 30px;
        }
        
        .newsletter-form {
            display: flex;
            max-width: 500px;
            margin: 0 auto;
        }
        
        .newsletter-form input {
            flex: 1;
            padding: 15px;
            border: none;
            border-radius: 30px 0 0 30px;
            font-size: 16px;
        }
        
        .newsletter-form button {
            background-color: #333;
            color: white;
            border: none;
            padding: 0 25px;
            border-radius: 0 30px 30px 0;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .newsletter-form button:hover {
            background-color: #222;
        }
        
        /* Footer */
        footer {
            background-color: #333;
            color: #fff;
            padding: 60px 5% 30px;
        }
        
        .footer-container {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
        }
        
        .footer-column h3 {
            font-size: 18px;
            margin-bottom: 20px;
            font-weight: 600;
        }
        
        .footer-column ul li {
            margin-bottom: 10px;
        }
        
        .footer-column ul li a {
            opacity: 0.8;
            transition: opacity 0.3s;
        }
        
        .footer-column ul li a:hover {
            opacity: 1;
        }
        
        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .social-icons a {
            font-size: 20px;
            opacity: 0.8;
            transition: opacity 0.3s;
        }
        
        .social-icons a:hover {
            opacity: 1;
        }
        
        .copyright {
            text-align: center;
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            opacity: 0.7;
            font-size: 14px;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                gap: 15px;
            }
            
            nav ul {
                gap: 15px;
            }
            
            .hero-content h1 {
                font-size: 36px;
            }
            
            .hero-content p {
                font-size: 16px;
            }
            
            .newsletter-form {
                flex-direction: column;
            }
            
            .newsletter-form input,
            .newsletter-form button {
                width: 100%;
                border-radius: 30px;
            }
            
            .newsletter-form button {
                margin-top: 10px;
                padding: 15px;
            }
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <div class="header-container">
            <div class="logo">
                <a href="/"><img src="https://mishtigifts.com/cdn/shop/files/logo_200x.png" alt="Mishti Gifts"></a>
            </div>
            <nav>
                <ul>
                    <li><a href="/collections/all">Shop All</a></li>
                    <li><a href="/collections/best-sellers">Best Sellers</a></li>
                    <li><a href="/collections/personalized-gifts">Personalized Gifts</a></li>
                    <li><a href="/collections/by-occasion">By Occasion</a></li>
                    <li><a href="/pages/about-us">About Us</a></li>
                </ul>
            </nav>
            <div class="header-icons">
                <a href="/account"><i class="fas fa-user"></i></a>
                <a href="/search"><i class="fas fa-search"></i></a>
                <a href="/cart"><i class="fas fa-shopping-bag"></i></a>
            </div>
        </div>
    </header>

    <section class="hero">
        <img src="https://mishtigifts.com/cdn/shop/files/homepage-banner_2000x.jpg" alt="Personalized Gifts" class="hero-image">
        <div class="hero-content">
            <h1>Thoughtful Personalized Gifts</h1>
            <p>Create lasting memories with our unique, handcrafted gifts that your loved ones will cherish forever.</p>
            <a href="/collections/all" class="hero-button">Shop Now</a>
        </div>
    </section>

    <section class="categories">
        <div class="section-title">
            <h2>Shop By Category</h2>
        </div>
        <div class="category-grid">
            <div class="category-card">
                <img src="https://mishtigifts.com/cdn/shop/collections/for-her_300x.jpg" alt="For Her" class="category-image">
                <div class="category-info">
                    <h3>For Her</h3>
                    <a href="/collections/for-her">Shop Now</a>
                </div>
            </div>
            <div class="category-card">
                <img src="https://mishtigifts.com/cdn/shop/collections/for-him_300x.jpg" alt="For Him" class="category-image">
                <div class="category-info">
                    <h3>For Him</h3>
                    <a href="/collections/for-him">Shop Now</a>
                </div>
            </div>
            <div class="category-card">
                <img src="https://mishtigifts.com/cdn/shop/collections/for-kids_300x.jpg" alt="For Kids" class="category-image">
                <div class="category-info">
                    <h3>For Kids</h3>
                    <a href="/collections/for-kids">Shop Now</a>
                </div>
            </div>
            <div class="category-card">
                <img src="https://mishtigifts.com/cdn/shop/collections/wedding-gifts_300x.jpg" alt="Wedding Gifts" class="category-image">
                <div class="category-info">
                    <h3>Wedding Gifts</h3>
                    <a href="/collections/wedding-gifts">Shop Now</a>
                </div>
            </div>
        </div>
    </section>

    <section class="featured">
        <div class="featured-container">
            <div class="section-title">
                <h2>Featured Products</h2>
            </div>
            <div class="product-grid">
                <div class="product-card">
                    <img src="https://mishtigifts.com/cdn/shop/products/personalized-map-print_300x.jpg" alt="Personalized Map Print" class="product-image">
                    <div class="product-info">
                        <h3 class="product-title">Personalized Map Print</h3>
                        <div class="product-price">$39.99</div>
                    </div>
                </div>
                <div class="product-card">
                    <img src="https://mishtigifts.com/cdn/shop/products/custom-name-necklace_300x.jpg" alt="Custom Name Necklace" class="product-image">
                    <div class="product-info">
                        <h3 class="product-title">Custom Name Necklace</h3>
                        <div class="product-price">$49.99</div>
                    </div>
                </div>
                <div class="product-card">
                    <img src="https://mishtigifts.com/cdn/shop/products/engraved-watch_300x.jpg" alt="Engraved Watch" class="product-image">
                    <div class="product-info">
                        <h3 class="product-title">Engraved Watch</h3>
                        <div class="product-price">$59.99</div>
                    </div>
                </div>
                <div class="product-card">
                    <img src="https://mishtigifts.com/cdn/shop/products/birthstone-bracelet_300x.jpg" alt="Birthstone Bracelet" class="product-image">
                    <div class="product-info">
                        <h3 class="product-title">Birthstone Bracelet</h3>
                        <div class="product-price">$34.99</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="testimonials">
        <div class="section-title">
            <h2>What Our Customers Say</h2>
        </div>
        <div class="testimonial-grid">
            <div class="testimonial-card">
                <p class="testimonial-text">"The personalized necklace I ordered was even more beautiful in person. My wife loved it for our anniversary!"</p>
                <p class="testimonial-author">- Michael R.</p>
            </div>
            <div class="testimonial-card">
                <p class="testimonial-text">"Excellent quality and fast delivery. The engraving on the watch was perfect. Will definitely order again."</p>
                <p class="testimonial-author">- Sarah K.</p>
            </div>
            <div class="testimonial-card">
                <p class="testimonial-text">"Such a thoughtful gift idea. The map print with our special locations brought tears to my friend's eyes."</p>
                <p class="testimonial-author">- Jessica T.</p>
            </div>
        </div>
    </section>

    <section class="newsletter">
        <div class="newsletter-container">
            <h2>Join Our Newsletter</h2>
            <p>Subscribe to get exclusive offers, gift ideas, and early access to new products.</p>
            <form class="newsletter-form">
                <input type="email" placeholder="Your email address">
                <button type="submit">Subscribe</button>
            </form>
        </div>
    </section>

    <footer>
        <div class="footer-container">
            <div class="footer-column">
                <h3>Shop</h3>
                <ul>
                    <li><a href="/collections/all">All Products</a></li>
                    <li><a href="/collections/best-sellers">Best Sellers</a></li>
                    <li><a href="/collections/new-arrivals">New Arrivals</a></li>
                    <li><a href="/collections/sale">Sale</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>About</h3>
                <ul>
                    <li><a href="/pages/about-us">Our Story</a></li>
                    <li><a href="/pages/faq">FAQ</a></li>
                    <li><a href="/pages/blog">Blog</a></li>
                    <li><a href="/pages/contact-us">Contact Us</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Customer Service</h3>
                <ul>
                    <li><a href="/pages/shipping-returns">Shipping & Returns</a></li>
                    <li><a href="/pages/privacy-policy">Privacy Policy</a></li>
                    <li><a href="/pages/terms-conditions">Terms & Conditions</a></li>
                    <li><a href="/pages/order-tracking">Track Order</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Connect With Us</h3>
                <p>Follow us on social media for the latest updates and gift ideas.</p>
                <div class="social-icons">
                    <a href="https://facebook.com/mishtigifts"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://instagram.com/mishtigifts"><i class="fab fa-instagram"></i></a>
                    <a href="https://pinterest.com/mishtigifts"><i class="fab fa-pinterest-p"></i></a>
                    <a href="https://twitter.com/mishtigifts"><i class="fab fa-twitter"></i></a>
                </div>
            </div>
        </div>
        <div class="copyright">
            <p>&copy; 2023 Mishti Gifts. All Rights Reserved.</p>
        </div>
    </footer>
</body>
</html>