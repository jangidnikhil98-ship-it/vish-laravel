@extends('frontend.layouts.app')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-11 col-xl-10">

            <!-- Page Header -->
            <div class="text-center mb-5">
                <h1 class="display-5 fw-bold theme-title mb-2">Contact Us</h1>
                <p class="text-muted">
                    We’d love to hear from you. Reach out to us anytime.
                </p>
            </div>

            <!-- Main Card -->
            <div class="card border-0 shadow-lg policy-wrapper">
                <div class="card-body p-5">

                    <div class="row g-4">

                        <!-- Contact Info -->
                        <div class="col-md-5">
                            <div class="contact-box mb-4">
                                <i class="fas fa-phone-alt"></i>
                                <h4>Call Us</h4>
                                <p>
                                    <a href="tel:+918824942813">+91 8824942813</a>
                                </p>
                            </div>

                            <div class="contact-box mb-4">
                                <i class="fas fa-envelope"></i>
                                <h4>Email Us</h4>
                                <p>
                                    <a href="mailto:giftsvishwakarma@gmail.com">
                                        giftsvishwakarma@gmail.com
                                    </a>
                                </p>
                            </div>

                            <div class="contact-box">
                                <i class="fab fa-whatsapp"></i>
                                <h4>WhatsApp</h4>
                                <p>
                                    <a href="https://wa.me/918824942813" target="_blank">
                                        +91 8824942813
                                    </a>
                                </p>
                            </div>
                        </div>

                        <!-- Contact Form -->
                        <div class="col-md-7">
                            <h3 class="mb-4 theme-subtitle">Send Us a Message</h3>

                            <form id="contactForm">
                                @csrf

                                <div class="mb-3">
                                    <label class="form-label">Your Name</label>
                                    <input type="text" name="full_name" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Your Email</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">WhatsApp Number</label>
                                    <input type="tel" name="phone" class="form-control" pattern="[0-9]{10}" maxlength="10"
                                        inputmode="numeric" required>
                                    <small class="text-muted">Enter 10 digit WhatsApp number (without country
                                        code)</small>
                                </div>


                                <div class="mb-3">
                                    <label class="form-label">Your Message</label>
                                    <textarea name="message" rows="4" class="form-control" required></textarea>
                                </div>

                                <button type="submit" class="btn theme-btn">
                                    Send Message
                                </button>
                            </form>
                        </div>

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

    /* Contact Box */
    .contact-box {
        background: #ffffff;
        border-left: 5px solid var(--wood);
        padding: 1.5rem;
        border-radius: 10px;
        text-align: center;
    }

    .contact-box i {
        font-size: 28px;
        color: var(--wood);
        margin-bottom: 10px;
    }

    .contact-box h4 {
        color: var(--wood-dark);
        font-weight: 600;
    }

    /* Subtitle */
    .theme-subtitle {
        color: var(--wood);
        font-weight: 700;
    }

    /* Button */
    .theme-btn {
        background: var(--wood);
        color: #fff;
        padding: 10px 25px;
        border-radius: 8px;
        border: none;
    }

    .theme-btn:hover {
        background: var(--wood-dark);
        color: #fff;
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

    /* Form */
    .form-control {
        border-radius: 8px;
    }
</style>
<script>
$(document).ready(function () {

    $('#contactForm').on('submit', function (e) {
        e.preventDefault();

        $.ajax({
            url: "{{ route('frontend.contact.contactusSubmit') }}",
            type: "POST",
            data: $(this).serialize(),
            success: function (response) {
                if (response.status) {
                    toastr.success(response.message);
                    $('#contactForm')[0].reset();
                }
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function (key, value) {
                        toastr.error(value[0]);
                    });
                } else {
                    toastr.error('Something went wrong. Please try again.');
                }
            }
        });
    });

});
</script>


@endsection