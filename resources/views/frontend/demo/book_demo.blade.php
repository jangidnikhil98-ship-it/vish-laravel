@extends('frontend.layouts.outer')
@section('content')
<section class="login pt-0">

    <div class="login-inner">
        <div class="container">
            <div class="row py-5 justify-content-center">
                <div class="col-lg-6 loginpl-100 col-md-10 mb-5 mb-lg-0 log-text">
                    <div class="sign-content">
                        <div class="sign-in">
                            <h2>Book a Demo</h2>
                            <p>I have an account, I want to <a href="{{route('frontend.auth.loginForm')}}"> Sign in </a></p>
                        </div>
                        <div class="welcome">
                            <h1>Schedule Your Demo</h1>
                        </div>
                        <div class="log-access">
                            <p>Experience our premium circular economy platform designed to drive sustainability in the apparel sector. Book a personalized demo to explore our features and learn how we can support your sustainability goals.
                            </p>
                            <p>For more information or to connect with our experts, schedule a demo today.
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
                                <span>Schedulae demo</span>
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
                                            <label for="">Last name</label>
                                            <input id="lastName" type="text"
                                                class="form-control @error('lastName') is-invalid @enderror"
                                                name="lastName" value="{{ old('lastName') }}"
                                                placeholder="Write your lastname" autocomplete="lastName" autofocus>
                                            @error('lastName')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Work email</label>
                                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email"
                                                value="{{ old('email') }}" placeholder="name@companyname.com" autocomplete="email" autofocus>
                                            @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>


                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Job title</label>
                                            <input id="jobPosition" type="text"
                                                class="form-control @error('jobPosition') is-invalid @enderror"
                                                name="jobPosition" value="{{ old('jobPosition') }}"
                                                placeholder="Your job title" autocomplete="jobPosition" autofocus>
                                            @error('jobPosition')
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
                                            <label for="">Reason for your request</label>
                                            <div class="register-eye-icon"><img src="{{ asset('img/frontend/Vector.svg')}}" alt="icon"></div>
                                            <select id="request_reason" name="request_reason" class="form-select">
                                                <option selected disabled value="">Choose...</option>
                                                <option value="Obtaining a regulatory compliant GHG assessment" {{
                                                    old('reason')=='Obtaining a regulatory compliant GHG assessment' ? 'selected' : '' }}>Obtaining a regulatory
                                                    compliant GHG assessment</option>
                                                <option value="Performing a Life Cycle Assessment" {{ old('reason')=='Performing a Life Cycle Assessment' ? 'selected'
                                                    : '' }}>Performing a Life Cycle Assessment</option>
                                                <option value="Engaging my suppliers" {{ old('reason')=='Engaging my suppliers' ? 'selected' : '' }}>Engaging my
                                                    suppliers</option>
                                                <option value="CSRD" {{ old('reason')=='CSRD' ? 'selected' : '' }}>CSRD</option>
                                                <option value="Complying with regulatory requirements" {{ old('reason')=='Complying with regulatory requirements'
                                                    ? 'selected' : '' }}>Complying with regulatory requirements</option>
                                                <option value="Getting support for an SBTi application" {{ old('reason')=='Getting support for an SBTi application'
                                                    ? 'selected' : '' }}>Getting support for an SBTi application</option>
                                                <option value="Getting a third-party certification (B Corp, Ecovadis...)" {{
                                                    old('reason')=='Getting a third-party certification (B Corp, Ecovadis...)' ? 'selected' : '' }}>Getting a
                                                    third-party certification (B Corp, Ecovadis...)</option>
                                                <option value="Create a partnership" {{ old('reason')=='Create a partnership' ? 'selected' : '' }}>Create a partnership
                                                </option>
                                            </select>
                                            @error('request_reason')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror

                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="demo_date">Select Demo Date</label>
                                            <input type="text" class="form-control date-picker demo_date" id="demo_date" name="demo_date"
                                                placeholder="Select date" value="">                                           
                                            @error('demo_date')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>                                    
                                    
                                    <div class="col-md-6">
                                        <div class="form-group pos-rel">
                                            <label for="">Choose your time</label>
                                            <div class="register-eye-icon"><img src="{{ asset('img/frontend/Vector.svg')}}" alt="icon"></div>
                                            <select id="demo_time" name="demo_time" class="form-control" required>
                                                <option value="" selected disabled>Select a time</option>
                                                <option value="3:00 PM">3:00 PM</option>
                                                <option value="3:15 PM">3:15 PM</option>
                                                <option value="5:15 PM">5:15 PM</option>
                                                <option value="5:30 PM">5:30 PM</option>
                                                <option value="5:45 PM">5:45 PM</option>
                                                <option value="6:00 PM">6:00 PM</option>
                                                <option value="7:30 PM">7:30 PM</option>
                                                <option value="7:45 PM">7:45 PM</option>
                                                <option value="8:00 PM">8:00 PM</option>
                                                <option value="8:15 PM">8:15 PM</option>
                                                <option value="8:30 PM">8:30 PM</option>
                                                <option value="8:45 PM">8:45 PM</option>
                                                <option value="9:00 PM">9:00 PM</option>
                                                <option value="9:15 PM">9:15 PM</option>
                                                <option value="9:30 PM">9:30 PM</option>
                                                <option value="9:45 PM">9:45 PM</option>
                                                <option value="10:00 PM">10:00 PM</option>
                                                <option value="10:15 PM">10:15 PM</option>
                                                <option value="10:30 PM">10:30 PM</option>
                                                <option value="10:45 PM">10:45 PM</option>
                                                <option value="11:00 PM">11:00 PM</option>
                                            </select>
                                            @error('demo_time')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>
                                    </div>


                                </div>

                                {{-- <div class="accept-condition">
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
                                    
                                </div> --}}

                                <div class="login-btn">
                                    <div class="login-detailbtn">
                                        <button type="submit">Book Now</button>
                                    </div>
                                    <div class="forgot-reset">
                                    <p>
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


<!-- Flatpickr CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<!-- Flatpickr JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
      // Initialize Flatpickr
      flatpickr(".date-picker", {
          dateFormat: "Y-m-d",
          minDate: "today",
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
                jobPosition: {
                    required: true,
                    lettersonly: true
                },
                demo_date: {
                    required: true
                },
                demo_time: {
                    required: true
                },
                request_reason: {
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
                jobPosition: {
                    required: "This field can’t be empty",
                    lettersonly: "This field can only contain letters"
                },
                demo_date: {
                    required: "This field can’t be empty",
                },
                demo_time: {
                    required: "This field can’t be empty",
                },
                phone: {
                    required: "This field can’t be empty",
                    minlength: "The phone number must be at least 8 digits long",
                    maxlength: "The phone number cannot be more than 16 digits long",
                    digits: "Please enter only digits",
                },
                email: {
                    required: "Please enter an email",
                    validate_email:"Please enter a valid email address."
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
        $("#formValidation").submit(function(event) {
            event.preventDefault();
            if ($(this).valid()) { 
                $.ajax({
                    url: "{{ route('frontend.demo.createDemo') }}",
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
                        if (response.status === 'success') {
                            $("#formValidation")[0].reset(); // Reset the form after success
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