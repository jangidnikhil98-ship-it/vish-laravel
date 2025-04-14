@extends('frontend.layouts.outer')
@section('content')
<section class="login pt-0">

    <div class="login-inner">
        <div class="container">
            <div class="row py-5 justify-content-center">
                <div class="col-lg-6 loginpl-100 col-md-10 mb-5 mb-lg-0 log-text">
                    <div class="sign-content">
                        <div class="sign-in">
                            <h2>Sign Up</h2>
                            <p>I have an account, I want to <a href="{{route('frontend.auth.loginForm')}}"> Sign in </a></p>
                        </div>
                        <div class="welcome">
                            <h1>Begin Your Journey</h1>
                        </div>
                        <div class="log-access">
                            <p>Start your journey on the premium circular economy platform, dedicated to advancing
                                sustainability in the apparel
                                sector. For more information, a personalised demo or to chat with our sustainability
                                experts, please <a href="{{route('frontend.page.contactUs')}}"> contact us</a>.
                            </p>
                            <p class="need">If you’d like to chat with our team directly, <br>
                                please contact us on <span>+44 (0) 20 8064 0327</span></p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-10 mb-3 mb-lg-0 d-flex justify-content-center">
                    <div class="sign-content-from signupform">
                        <div class="inner-login-from">
                            <h3 class="mb-3">
                                <span>I’m a </span>
                                <a href="javascript:void(0)" class="toggle-active active">buyer</a>
                                <a href="javascript:void(0)" class="toggle-active">Supplier</a>
                                <a href="javascript:void(0)" class="toggle-active">BOTH</a>
                            </h3>
                            <form id="formValidation">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">First Name</label>
                                            <input id="firstName" type="text"
                                                class="form-control @error('firstName') is-invalid @enderror"
                                                name="firstName" value="{{ old('firstName') }}"
                                                placeholder="Write your name" autocomplete="firstName" autofocus>
                                            @error('firstName')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Surname</label>
                                            <input id="lastName" type="text"
                                                class="form-control @error('lastName') is-invalid @enderror"
                                                name="lastName" value="{{ old('lastName') }}"
                                                placeholder="Write your surname" autocomplete="lastName" autofocus>
                                            @error('lastName')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Job title</label>
                                            <input id="jobTitle" type="text"
                                                class="form-control @error('jobTitle') is-invalid @enderror"
                                                name="jobTitle" value="{{ old('jobTitle') }}"
                                                placeholder="Your job title" autocomplete="jobTitle" autofocus>
                                            @error('jobTitle')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Company Name</label>
                                            {{
                                            html()->text('companyName')->id('companyName')->class('form-control')->placeholder(__('Your company name'))->attribute('maxlength',
                                            191) }}
                                            @error('companyName')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Work email</label>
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
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Phone</label>
                                            <input id="phone" type="tel"
                                                class="form-control @error('phone') is-invalid @enderror" name="phone"
                                                value="{{ old('phone') }}" placeholder="000 0000 000"
                                                autocomplete="phone" autofocus maxlength="15" inputmode="numeric"
                                                pattern="[0-9]*">
                                            <!-- Hidden input to store the country code -->
                                            <input type="hidden" id="countryCode" name="countryCode"
                                                value="{{ old('countryCode') ?: '44' }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group pos-rel">
                                            <label for="countryId">Country</label>
                                            <div class="register-eye-icon"><img src="{{ asset('img/frontend/Vector.svg')}}" alt="icon"></div>
                                            {{ html()->select('countryId', $countryList)
                                                ->id('countryId')
                                                ->class('form-select select2')
                                                ->placeholder(__('Select Country'))
                                                ->attribute('maxlength', 191) }}
                                            @if ($errors->has('country'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('country') }}</strong>
                                            </span>
                                            @endif
                                        </div>
                                    </div>
                                     <div class="col-md-6">
                                        <div class="form-group pos-rel">
                                            <label for="city">City</label>
                                            <div class="register-eye-icon"><img src="{{ asset('img/frontend/Vector.svg') }}" alt="icon"></div>
                                            <select id="city" name="city" class="form-select select2-city">  <!-- Added select2-city class -->
                                                <option value="">Select City</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group pos-rel">
                                            <label for="exampleInputPassword1">Password</label>
                                            <div class="register-eye-icon" id="toggle-password"><img
                                                    src="{{ asset('img/frontend/eye-icon.svg')}}" alt="icon"></div>
                                            <input id="password" type="password"
                                                class="form-control @error('password') is-invalid @enderror"
                                                name="password" autocomplete="current-password" placeholder="*******">
                                            @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group pos-rel">
                                            <label for="exampleInputPassword1">Confirm password</label>
                                            <div class="register-eye-icon" id="confirm-password"><img
                                                    src="{{ asset('img/frontend/eye-icon.svg')}}" alt="icon"></div>
                                            <input id="confirmPassword" type="password"
                                                class="form-control @error('confirmPassword') is-invalid @enderror"
                                                name="confirmPassword" autocomplete="current-confirmPassword"
                                                placeholder="*******">
                                            @error('confirmPassword')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>


                                </div>

                                <div class="accept-condition">
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" value="" id="agreedToTerms"
                                            name="agreedToTerms">


                                        <label class="form-check-label" for="flexCheckDefault">
                                            By clicking you agree to our <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#termsModal" data-bs-dismiss="modal">Terms and
                                                Conditions</a> and <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#privacyModal" data-bs-dismiss="modal">Privacy Policy</a>
                                        </label>
                                        @if ($errors->has('agreedToTerms'))
                                        <span class="invalid-feedback" role="alert"><strong>{{
                                                $errors->first('agreedToTerms') }}
                                            </strong></span>
                                        @endif
                                    </div>
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" value="" id="agreedToMarketing"
                                            name="agreedToMarketing">
                                        <label class="form-check-label" for="flexCheck2">
                                            By clicking you agree to receiving marketing activity from ProcureCircular.
                                            (Optional)
                                        </label>
                                    </div>
                                </div>

                                <div class="login-btn">
                                    <div class="login-detailbtn">
                                        <button type="submit">Get Started</button>
                                    </div>
                                    <div class="forgot-reset">
                                        <p>Forgot Password? <a
                                                href="{{route('frontend.auth.showLinkRequestForm')}}">Reset here </a>
                                        </p>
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

<section class="addshiping-popup">
    <div class="modal fade" id="termsModal" aria-hidden="true" aria-labelledby="exampleModalToggleLabel"
        tabindex="-1">

        <div class="modal-dialog modal-dialog-centered">
            <div class="product-modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="refund-heading">
                            <h2>Terms and Conditions </h2>
                        </div>

                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                            <img src="{{ asset('img/frontend/close-cross.svg')}}" alt="">
                        </button>
                    </div>
                                    
                    <div class="modal-body outer-content-register">
                       {!! $terms['content'] ?? 'Content not available' !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="addshiping-popup">
    <div class="modal fade" id="privacyModal" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">

        <div class="modal-dialog modal-dialog-centered">
            <div class="product-modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="refund-heading">
                            <h2>Privacy Policy </h2>
                        </div>

                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                            <img src="{{ asset('img/frontend/close-cross.svg')}}" alt="">
                        </button>
                    </div>

                    <div class="modal-body outer-content-register">
                        {!! $privacy['content'] ?? 'Content not available' !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
$(document).ready(function() {
    $('.select2').select2({
        placeholder: "Select Country",
        allowClear: true,
        width: '100%'
    }).on('select2:open', function() {
        // Auto-focus the search field when dropdown opens
        setTimeout(() => {
            document.querySelector('.select2-search__field').focus();
        }, 0);
    });
});
</script>
<script>
    $(document).ready(function() {
        // Add click event to elements with 'toggle-active' class
        $('.toggle-active').click(function() {
            $('.toggle-active').removeClass('active');
            $(this).addClass('active');
            $("#formValidation")[0].reset();
            $("#formValidation").validate().resetForm();
        });
    });
</script>
<script>
    $(document).ready(function() {
        // Replace any non-numeric character
        document.getElementById('phone').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        var telPhone = document.querySelector("#phone");
        var iti=  window.intlTelInput(telPhone,({
            initialCountry: "gb", // Set default country
            separateDialCode: true,
            containerClass:"phoneClass",
            loadUtilsOnInit: true,
        }));

        $('#phone').on('countrychange', function() {
            let countryCode = iti.getSelectedCountryData().dialCode;
            $('#countryCode').val(countryCode);
        });

        // country change get cities list

        $(document).ready(function() {
    // Initialize Select2 for City dropdown
    $('.select2-city').select2({
        placeholder: "Select City",
        allowClear: true,
        width: '100%'
    }).on('select2:open', function() {
        setTimeout(() => {
            document.querySelector('.select2-search__field').focus();
        }, 0);
    });

    // Country change event (with Select2 support)
    $('#countryId').on('change', function() {
        let countryId = $(this).val();
        $('#city').removeClass('error');
        $('#city').attr('aria-invalid', 'false');
        $('#city-error').hide();

        if (countryId) {
            $.ajax({
                url: '/cities-by-country/' + countryId,
                method: 'GET',
                beforeSend: function() {
                    $(".loderClass").show();
                },
                complete: function() {
                    $(".loderClass").hide();
                },
                success: function(response) {
                    $('#city').empty().append('<option value="">Select City</option>');
                    response.forEach(function(city) {
                        $('#city').append('<option value="' + city.id + '">' + city.name + '</option>');
                    });
                    $('#city').trigger('change'); // Refresh Select2 dropdown
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching cities:', error);
                    alert('Failed to load cities. Please try again.');
                }
            });
        } else {
            $('#city').empty().append('<option value="">Select City</option>').trigger('change');
        }
        });
        });




        // Handle password visibility toggle
        $('#toggle-password').click(function() {
            var passwordInput = $('#password');
            if (passwordInput.attr('type') === 'password') {
                passwordInput.attr('type', 'text');
            } else {
                passwordInput.attr('type', 'password');
            }
        });

        $('#confirm-password').click(function() {
            var passwordInput = $('#confirmPassword');
            if (passwordInput.attr('type') === 'password') {
                passwordInput.attr('type', 'text');
            } else {
                passwordInput.attr('type', 'password');
            }
        });

        // Custom email validation method
        jQuery.validator.addMethod("validate_email", function (value, element) {
            if (/^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/.test(value)) {
                return true;
            } else {
                return false;
            }
        });

        // Custom method for phone validation using intl-tel-input
        $.validator.addMethod("phoneValid", function(value, element) {
            return iti.isValidNumber();
        }, "Please enter a valid phone number");

        jQuery.validator.addMethod("lettersonly", function (value, element) {
            return this.optional(element) || /^[a-zA-Z\s]+$/.test(value);
        });
        $.validator.addMethod("noSpaces", function(value, element) {
            return this.optional(element) || !/\s/.test(value);
        }, "Spaces are not allowed in the password");

        $.validator.addMethod("alphanumeric", function(value, element) {
        return this.optional(element) || /^[a-zA-Z0-9]+$/.test(value);
        }, "Only letters and numbers are allowed.");


        // Initialize form validation
        $("#formValidation").validate({
            rules: {
                firstName: { required: true,alphanumeric: true },
                lastName: { required: true,alphanumeric: true },
                email: {
                    required: true,
                    validate_email:true
                },
                password: {
                    required: true,
                    noSpaces: true,
                    minlength: 8
                    
                },
                confirmPassword: {
                    required: true,
                    noSpaces: true,
                    minlength: 8,
                    equalTo: "#password"
                },
                countryId: {
                    required: true
                },
                city: {
                    required: true,
                },
                phone: {
                    required: true,
                    minlength: 8,
                    maxlength: 16,
                    digits: true,
                },
                companyName: {
                    required: true,
                    lettersonly: true
                },
                jobTitle: {
                    required: true,
                    lettersonly: true
                },
                agreedToTerms: {
                    required: true
                },
            },
            messages: {
                firstName: {
                    required: "This field can’t be empty",
                    lettersonly: "This field can only contain letters"
                },
                lastName: {
                    required: "This field can’t be empty",
                    lettersonly: "This field can only contain letters"
                },
                companyName: {
                    required: "This field can’t be empty",
                    lettersonly: "This field can only contain letters"
                },
                jobTitle: {
                    required: "This field can’t be empty",
                    lettersonly: "This field can only contain letters"
                },
                city: {
                    required: "This field can’t be empty",
                },
                phone: {
                    required: "This field can’t be empty",
                    minlength: "The phone number must be at least 8 digits long",
                    maxlength: "The phone number cannot be more than 16 digits long",
                    digits: "Please enter only digits",
                },
                countryId: "Please select a country",
                agreedToTerms: "Please agree to the terms and conditions to proceed",


                email: {
                    required: "Please enter an email",
                    validate_email:"Please enter a valid email address."
                },
                password: {
                    required: "Please enter a password",
                    minlength: "Your password must be at least 8 characters long",
                    noSpaces: "Spaces are not allowed in the password"
                },
                confirmPassword: {
                    required: "Please confirm your password",
                    equalTo: "Passwords do not match",
                    noSpaces: "Spaces are not allowed in the password"
                }
            },
            errorPlacement: function(error, element) {
                if (element.attr("name") == "agreedToTerms") {
                    error.insertAfter(element.next("label"));
                } else if (element.attr("name") == "phone") {
                    error.insertAfter("#countryCode");
                } else {
                    error.insertAfter(element);
                }
            }
        });
        // Handle form submission
        $('#countryId').on('change', function() {
            $(this).valid(); // Manually trigger validation
        });
        $('#city').on('change', function() {
            $(this).valid();
        });
        $("#formValidation").submit(function(event) {
            event.preventDefault();
            if ($(this).valid()) {
                var agreedToTerms = $('#agreedToTerms').is(':checked');
                var agreedToMarketing = $('#agreedToMarketing').is(':checked');
                var userType = $('.toggle-active.active').text().toLowerCase();
                $.ajax({
                    url: "{{ route('frontend.auth.create') }}",
                    type: "POST",
                    data: $(this).serialize() +
                    '&agreedToTerms=' + agreedToTerms +
                    '&agreedToMarketing=' + agreedToMarketing +
                    '&userType=' + userType,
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
                        if (response.status === 'success') {
                            if (response.redirect) {
                                window.location.href = response.redirect;
                            } else if (response.message) {
                                toastr.success(response.message, 'Success');
                            }
                        } else {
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
                        } else {
                            toastr.error('An error occurred.');
                            console.error('An error occurred:', xhr);
                        }
                    }
                });
            }
        });
    });
</script>
@endsection