@extends('frontend.layouts.app')
@section('content')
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
