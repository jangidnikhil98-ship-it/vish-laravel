@extends('frontend.layouts.app')
@section('content')
<style>
    /* Contact Us specific styles */
    .contact-hero {
        background: #feedf7;
        padding: 80px 0;
        text-align: center;
    }

    .contact-hero h1 {
        color: #160e4b;
        font-size: 46px;
        margin-bottom: 15px;
    }

    .contact-hero p {
        color: #757f95;
        font-size: 18px;
        max-width: 700px;
        margin: 0 auto;
    }

    .contact-container {
        display: flex;
        gap: 30px;
        max-width: 1200px;
        margin: 50px auto;
        padding: 0 20px;
    }

    /* Left side contact info */
    .contact-info {
        flex: 1;
    }

    .contact-box {
        background: #fff;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
        text-align: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .contact-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
    }

    .contact-box i {
        font-size: 30px;
        color: #f82ba9;
        margin-bottom: 15px;
    }

    .contact-box h3 {
        font-size: 20px;
        color: #160e4b;
        margin-bottom: 5px;
    }

    .contact-box p {
        color: #757f95;
        font-size: 16px;
    }

    /* Right side contact form */
    .contact-form {
        flex: 2;
        background: #fff;
        border-radius: 10px;
        padding: 30px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .contact-form input, .contact-form textarea {
        width: 100%;
        padding: 15px;
        margin-bottom: 20px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 16px;
        color: #757f95;
    }

    .contact-form textarea {
        resize: none;
        height: 150px;
    }

    .contact-form button {
        background: #f82ba9;
        color: #fff;
        font-size: 16px;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    .contact-form button:hover {
        background: #e22594;
    }

    /* Responsive styles */
    @media (max-width: 768px) {
        .contact-container {
            flex-direction: column;
        }

        .contact-info, .contact-form {
            width: 100%;
        }
    }
</style>

<!-- Contact Hero Section -->
<section class="contact-hero">
    <div class="container">
        <h1>Contact Us</h1>
        <p>We'd love to hear from you. Fill out the form below or reach out to us directly via phone, email, or WhatsApp.</p>
    </div>
</section>

<!-- Contact Content -->
<div class="contact-container">
    <!-- Left Column: Contact Info -->
    <div class="contact-info">
        <div class="contact-box">
            <i class="fas fa-phone-alt"></i>
            <h3>Call Us</h3>
            <p>+1-234-567-890</p>
        </div>
        <div class="contact-box">
            <i class="fas fa-envelope"></i>
            <h3>Email Us</h3>
            <p>contact@company.com</p>
        </div>
        <div class="contact-box">
            <i class="fab fa-whatsapp"></i>
            <h3>WhatsApp</h3>
            <p>+1-987-654-3210</p>
        </div>
    </div>

    <!-- Right Column: Contact Form -->
    <div class="contact-form">
        <form action="/submit-contact-form" method="POST">
            @csrf
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <textarea name="message" placeholder="Your Message" required></textarea>
            <button type="submit">Send Message</button>
        </form>
    </div>
</div>
@endsection
