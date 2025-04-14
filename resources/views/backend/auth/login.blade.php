@extends('backend.layouts.login')

@section('content')
<div class="container-fluid p-0">
    <div class="row m-0">
        <div class="col-12 p-0">
            <div class="login-card login-dark">
                <div>
                    <div>
                        <a class="logo" href="/">
                            <img class="img-fluid for-light" src="{{ asset('backend/images/logo/logo.svg')}}" alt="loginpage">
                            <img class="img-fluid for-dark" src="{{ asset('backend/images/logo/logo.svg')}}"
                                    alt="loginpage">
                        </a>
                        </div>
                    <div class="login-main">
                        <form class="theme-form" id="loginForm">
                            <h3>Sign in to account</h3>
                            <p>Enter your email & password to login</p>
                            <div class="form-group">
                                <label class="col-form-label">Email Address</label>
                                <input class="form-control" type="email" id="email" name="email" placeholder="Test@gmail.com">
                            </div>
                            @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                            <div class="form-group">
                                <label class="col-form-label">Password</label>
                                <div class="form-input">
                                    <input class="form-control" type="password" id="password" name="password" placeholder="*********">
                                    <div class="show-hide"><span class="show"></span></div>
                                </div>
                            </div>

                            @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror

                            <div class="form-group mb-0">
                                <div class="checkbox p-0">
                                    <input id="checkbox1" type="checkbox">
                                </div>
                                <a class="link" href="forget-password.html">Forgot password?</a>
                                <div class="text-end mt-3">
                                    <button class="btn btn-primary btn-block w-100" type="submit">Sign in</button>
                                </div>
                            </div>
                        </form>
                        <!-- Success/Error messages -->
                        <div id="loginMessage" class="mt-3"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="{{ asset('backend/js/script.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/jquery.validate.min.js"></script>
<script>
    $(document).ready(function() {
    // Add jQuery Validation Plugin
    $.validator.addMethod("validate_email", function(value, element) {
            return this.optional(element) || /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(
                value);
        }, "Please enter a valid email address.");

    $('#loginForm').validate({
        rules: {
            email: {
                required: true,
                validate_email: true,
            },
            password: {
                required: true,
                minlength: 8
            }
        },
        messages: {
            email: {
                required: "Please enter your email address.",
                validate_email:"Please enter a valid email address."
            },
            password: {
                required: "Please enter your password.",
                minlength: "Password must be at least 6 characters long."
            }
        },
        submitHandler: function(form) {
            // Form submission via AJAX after validation passes
            let email = $('#email').val();
            let password = $('#password').val();

            $.ajax({
                url: "{{ route('admin.auth.login') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    email: email,
                    password: password
                },
                success: function(response) {
                    if(response.success) {
                        window.location.href = "{{ route('admin.dashboard') }}";
                    } else {
                        $('#loginMessage').html('<div class="alert alert-danger">' + response.message + '</div>');
                    }
                },
                error: function(xhr) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessage = '';
                    $.each(errors, function(key, value) {
                        errorMessage += '<div>' + value + '</div>';
                    });
                    $('#loginMessage').html('<div class="alert alert-danger">' + errorMessage + '</div>');
                }
            });
        }
    });
});
</script>
@endsection
