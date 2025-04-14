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
                            <p>I don’t have an account, I want to <a href="{{route('frontend.auth.registration')}}">Sign up</a></p>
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
                            <h6 id="hading">Set new password</h6>
                            <form class="row g-3 needs-validation" id="formValidation" method="POST">
                                @csrf
                                <input type="hidden" value="{{isset($token) ? $token : '' }}" name="token" id="token">

                                <div class="form-group pos-rel" style="display:none;">
                                    <label for="exampleInputPassword1">Password</label>
                                    {{ html()->text('email',$email)
                                    ->class('form-control')
                                    ->attribute('readonly')
                                    ->placeholder(__('email'))
                                    ->attribute('maxlength', 191)
                                    }}
                                </div>

                                <div class="change-password showDiv" style="display: none;">
                                    <div class="sucesss">
                                        <img src="{{ asset('img/frontend/check_circle_outline_24px.svg')}}">
                                    </div>
                                    <div class="your-passwordsucess">
                                        <p>Your Password was successfully changed. Press log in to enter the platform.</p>
                                    </div>
                                </div>

                                <div class="form-group pos-rel hideDiv">
                                    <label for="exampleInputPassword1">Password</label>
                                    <div class="eye-icon" id="toggle-password"><img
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
                                <div class="form-group pos-rel hideDiv">
                                    <label for="exampleInputPassword1">Repeat Password</label>
                                    <div class="eye-icon" id="repeat-password"><img
                                            src="{{ asset('img/frontend/eye-icon.svg')}}" alt="icon"></div>
                                    <input id="repeatPassword" type="password"
                                        class="form-control @error('repeatPassword') is-invalid @enderror"
                                        name="repeatPassword" autocomplete="current-password" placeholder="*******">
                                    @error('repeatPassword')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                                <div class="login-btn">
                                    <div class="login-detailbtn hideDiv">
                                        <button>change Password</button>
                                    </div>
                                    <div class="login-detailbtn showDiv" style="display: none">
                                        <button class="login-button-reset">Login</button>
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
        document.getElementById('repeat-password').addEventListener('click', function () {
        var passwordInput = document.getElementById('repeatPassword');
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
                password: {
                    required: true,
                    minlength: 8,
                },
                repeatPassword: {
                    required: true,
                    minlength: 8,
                    equalTo: "#password"
                },
            },
            messages: {
                password: {
                    required: "Please enter a password",
                    minlength: "Your password must be at least 8 characters long"
                },
                repeatPassword: {
                    required: "Please enter a password",
                    minlength: "Your password must be at least 8 characters long",
                    equalTo: "Passwords do not match"
                }
            }
        });

        // Handle form submission
        $("#formValidation").submit(function(event) {
            event.preventDefault();
            if ($(this).valid()) {
                var token = $('#token').val();
                $.ajax({
                    url: "{{ route('frontend.auth.resetpasswords.post') }}",
                    type: "POST",
                    data: $(this).serialize()+ '&token=' + encodeURIComponent(token),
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
                        $('.hideDiv').hide();
                        $('.showDiv').show();
                        $('#hading').text("Password Changed");
                    },
                    error: function(xhr) {
                    if (xhr.status === 419) {
                        toastr.error('Session expired. Please log in again.');
                        location.reload();
                    } else if(xhr.status === 403){
                        toastr.error('Your account is not verified yet. Please verify your email.');
                    }else {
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

    $(document).ready(function () {
        $(".login-button-reset").click(function (event) {
            event.preventDefault(); // Prevent form submission
            window.location.href = "{{ route('frontend.auth.loginForm') }}"; // Redirect to login page
        });
    });


    document.getElementById('signUpButton').addEventListener('click', function() {
        window.location.href = '/registration';
    });
    document.querySelectorAll('.login-button-reset').forEach(function(button) {
        button.addEventListener('click', function(event) {
            window.location.href = '/login';
        });
    });
</script>
@endsection