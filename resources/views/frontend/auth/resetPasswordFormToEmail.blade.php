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
                            <p>I don’t have an account, I want to <a href="javascript:void(0)"> Sign up </a></p>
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
                        <div class="inner-login-from resetform">
                            <h6>PASSWORD RESET</h6>
                            <form class="needs-validation" id="formValidation" method="POST">
                                @csrf
                                <div class="form-group" id="emailDiv">
                                    <label for="exampleInputEmail1">Your email</label>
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
                                <div class="change-password" id="successMessage" style="display: none;">
                                    <div class="sucesss">
                                        <img src="{{ asset('img/frontend/check_circle_outline_24px.svg')}}">
                                    </div>
                                    <div class="your-passwordsucess">
                                        <p>A link activating the password change was sent to the email address provided.
                                        </p>
                                    </div>
                                </div>
                                <div class="login-btn pt-0 mt-0 resetbutton">
                                    <div class="login-detailbtn " id="reseButton">
                                        <button>Reset password</button>
                                    </div>
                                    <div class="login-detailbtn" style="display: none" id="loginbuttonDiv">
                                        <button id="loginBu">Login</button>
                                    </div>
                                    <div class="create-account">
                                        <p>I remember my password. <a href="{{route('frontend.auth.loginForm')}}">Log
                                                In</a></p>
                                    </div>
                                    <div class="create-account">
                                        <p>You don’t have an account? <a
                                                href="{{route('frontend.auth.registration')}}">Create one </a></p>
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
            },
            messages: {
                email: {
                    required: "Please enter an email",
                    validate_email:"Please enter a valid email address"

                },
            }
        });

        // Handle form submission
        $("#formValidation").submit(function(event) {
            event.preventDefault();
            if ($(this).valid()) {
                $.ajax({
                    url: "{{ route('frontend.auth.forgetpasswords.post') }}",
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
                                $('#emailDiv').hide();
                                $('#reseButton').hide();
                                $('#successMessage').show();
                                $('#loginbuttonDiv').show();
                        } else {
                            toastr.error(response.message);
                        }
                    },
                    error: function(xhr) {
                        var response = xhr.responseJSON;
                    if (xhr.status === 419) {
                        toastr.error('Session expired. Please log in again.');
                        location.reload();
                    } else if(xhr.status === 403){
                        toastr.error('Your account is not verified yet. Please verify your email.');
                    } else if (xhr.status === 422) {
                        if (response.errors && response.errors.email) {
                            toastr.error(response.errors.email[0]);
                        } else {
                            toastr.error(response.message);
                        }
                    }
                    else {
                        toastr.error('The provided credentials do not match our records.');
                        console.error('An error occurred:', xhr);
                    }
                }
                });
            }
        });
    });
</script>
<script>
    document.getElementById('loginBu').addEventListener('click', function() {
        window.location.href = '/login';
    });
</script>
@endsection