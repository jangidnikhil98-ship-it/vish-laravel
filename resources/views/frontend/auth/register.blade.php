@extends('frontend.layouts.app')
@section('content')
<section class="login-section register-section">
  <div class="login-container">
    <h1>Register</h1>
    <form id="registrationForm" action="#" method="post">
      @csrf
      <div class="register-form">
      <div class="form-group">
        <label for="first_name">First Name</label>
        <input type="text" id="first_name" name="first_name" placeholder="Enter your first name">
      </div>
      <div class="form-group">
        <label for="last_name">Last Name</label>
        <input type="text" id="last_name" name="last_name" placeholder="Enter your last name">
      </div>
      </div>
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
      <button type="submit" class="login-btn">Register</button>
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
      $("#registrationForm").validate({
        rules: {
          first_name: {
            required: true,
          },
          last_name: {
            required: true,
          },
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
          first_name: {
            required: "Please enter your first name",
          },
          last_name: {
            required: "Please enter your last name",
          },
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
      $("#registrationForm").submit(function(event) {
        event.preventDefault();
        if ($(this).valid()) {
          $.ajax({
            url: "{{ route('frontend.auth.create') }}",
            type: "POST",
            data: $(this).serialize(),
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
              if (response.success) {
                toastr.success(response.message, 'Success');
                if (response.redirect) {
                  window.location.href = response.redirect;
                }
              } else {
                toastr.error(response.message || 'Registration failed. Please try again.');
              }
            },
            error: function(xhr) {
              toastr.error('An error occurred during registration. Please try again.');
              console.error('An error occurred:', xhr);
            }
          });
        }
      });
    });
  </script>
</section>
@endsection
