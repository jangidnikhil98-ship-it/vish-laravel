@extends('frontend.layouts.app')
@section('content')
<section class="login-section">
  <div class="login-container">
    <h1>Login</h1>
    <form id="formValidation" action="#" method="post">
      @csrf
      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" placeholder="Enter your email">
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter your password">
        <span class="password-toggle" id="toggle-password">
          <i id="toggleIcon" class="fas fa-eye"></i>
        </span>
      </div>
      <button type="submit" class="login-btn">Login</button>
      <div class="forgot-password">
        <a href="{{route('frontend.auth.showLinkRequestForm')}}">Forgot Password?</a>
        <a href="{{route('frontend.auth.registration')}}">Sign up</a>
      </div>
    </form>
  </div>
  <script>
    $(document).ready(function() {
      // Toggle password visibility
      document.getElementById('toggle-password').addEventListener('click', function() {
        var passwordInput = document.getElementById('password');
        var toggleIcon = document.getElementById('toggleIcon');
        if (passwordInput.type === 'password') {
          passwordInput.type = 'text';
          toggleIcon.classList.remove('fa-eye');
          toggleIcon.classList.add('fa-eye-slash');
        } else {
          passwordInput.type = 'password';
          toggleIcon.classList.remove('fa-eye-slash');
          toggleIcon.classList.add('fa-eye');
        }
      });

      // Custom email validation
      $.validator.addMethod("validate_email", function(value, element) {
        return this.optional(element) || /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(value);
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
            validate_email: "Please enter a valid email address"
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
                  window.location.href = response.redirect;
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
              } else if (xhr.status === 403) {
                toastr.error('Your account is not verified yet. Please verify your email.');
              } else if (xhr.status === 404) {
                toastr.error('Your account is inactive. Please contact support.');
              } else {
                toastr.error('The provided credentials do not match our records.');
                console.error('An error occurred:', xhr);
              }
            }
          });
        }
      });
    });
  </script>
</section>
@endsection
