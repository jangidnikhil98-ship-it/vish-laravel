@extends('frontend.layouts.outer')
@section('content')
<section class="login pt-0">
    <div class="login-inner">
        <div class="container">
            <div class="row py-5 py-md-0 justify-content-center">
                <div class="col-lg-6 loginpl-100 col-md-10 mb-5 mb-lg-0 log-text">
                    <div class="sign-content">
                        <div class="sign-in">
                            <h2>Sign in</h2>
                            <p>I don’t have an account, I want to <a href="{{route('frontend.auth.registration')}}"> Sign up </a></p>
                        </div>
                        <div class="welcome">
                            <h1>Welcome Back</h1>
                        </div>
                        <div class="log-access">
                            <p>Log in to access your dedicated portal for sustainable procurement. Start or continue
                                your circular journey today!
                            </p>
                            <p class="need">Need assistance? <a href="{{route('frontend.page.contactUs')}}">Contact us</a> for help with your account.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-10 mb-3 mb-lg-0 d-flex justify-content-center">
                    <div class="sign-content-from">
                        <div class="inner-login-from">
                            <h6>Please enter your details to log in</h6>
                            <form id="formValidation" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Email address</label>
                                    <input id="email" type="email"
                                        class="form-control @error('email') is-invalid @enderror" name="email"
                                        value="{{ old('email') }}" placeholder="name@companyname.com"
                                        autocomplete="email" autofocus>
                                    @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                                <div class="form-group pos-rel">
                                    <label for="exampleInputPassword1">Password</label>
                                    <div class="register-eye-icon" id="toggle-password"><img
                                            src="{{ asset('img/frontend/eye-icon.svg')}}" alt="icon"></div>
                                    <input id="password" type="password"
                                        class="form-control @error('password') is-invalid @enderror" name="password"
                                        autocomplete="current-password" placeholder="*******">
                                    @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                                <div class="create-account">
                                    <p>You don’t have an account? <a href="{{route('frontend.auth.registration')}}">Create one </a></p>
                                </div>

                                <div class="login-btn">
                                    <div class="login-detailbtn">
                                        <button>Log In</button>
                                    </div>
                                    <div class="forgot-reset">
                                        <p>Forgot Password? <a href="{{route('frontend.auth.showLinkRequestForm')}}">Reset here </a></p>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
    <div class="loaded loderClass" style="display:none">
        <div id="loader-wrapper" style="visibility: visible;">
            <div id="loader"></div>
            <div class="loader-section section-left"></div>
            <div class="loader-section section-right"></div>
        </div>
    </div>
</section>
<script>
    $(document).ready(function() {

            document.getElementById('toggle-password').addEventListener('click', function () {
        var passwordInput = document.getElementById('password');
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
        } else {
            passwordInput.type = 'password';
        }
    });
        // Custom email validation method
        $.validator.addMethod("validate_email", function(value, element) {
            return this.optional(element) || /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(
                value);
        }, "Please enter a valid email address.");

        // Initialize form validation
        $("#formValidation").validate({
            ignore: '.ignore, .ignore :input, :hidden :input',
            rules: {
                email: {
                    required: true,
                    validate_email: true,
                },
                password: {
                    required: true,
                    minlength: 8,
                },
            },
            messages: {
                email: {
                    required: "Please enter an email",
                    validate_email:"Please enter a valid email address"

                },
                password: {
                    required: "Please enter a password",
                    minlength: "Your password must be at least 8 characters long"
                }
            }
        });

        // Handle form submission
        $("#formValidation").submit(function(event) {
            event.preventDefault();
            if ($(this).valid()) {
                $.ajax({
                    url: "{{ route('frontend.auth.loginCheck') }}",
                    type: "POST",
                    data: $(this).serialize(),
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function() {
                        $(".loderClass").show();
                    },
                    complete: function() {
                        $(".loderClass").hide();
                    },
                    success: function(response) {
                        if (response.success) {
                            if (response.redirect) {
                                window.location.href = response
                                    .redirect; // Redirect if needed
                            } else if (response.message) {
                                toastr.success(response.message, 'Success');
                            }
                        } else {
                            if (response.redirect) {
                                window.location.href = response.redirect;
                            }
                            if (response.message) {
                                toastr.error(response.message);
                            }
                            if (response.errors) {
                                $.each(response.errors, function(key, value) {
                                    toastr.error(value);
                                });
                            }
                        }
                    },
                    error: function(xhr) {
                    if (xhr.status === 419) {
                        toastr.error('Session expired. Please log in again.');
                        location.reload();
                    } else if(xhr.status === 403){
                        toastr.error('Your account is not verified yet. Please verify your email.');
                    }else if(xhr.status === 404){
                        toastr.error('Your account is inactive. Please contact support.');
                    } else {
                        toastr.error('The provided credentials do not match our records.');
                        console.error('An error occurred:', xhr);
                    }
                }
                });
            }
        });
        @if (session('signUpMessage'))
            toastr.success("{{ session('signUpMessage') }}");
        @endif
    });
</script>
@endsection