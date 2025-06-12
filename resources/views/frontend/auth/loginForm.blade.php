@extends('frontend.layouts.app')
@section('content')
<section class="login-section">
  <style>
    /* Styling for login section */
    .login-section {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: calc(100vh - 200px);
      background: linear-gradient(to bottom right, #f9f7fc, #ffffff);
      padding: 20px;
    }

    .login-container {
      background: #ffffff;
      padding: 40px 30px;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 400px;
      text-align: center;
    }

    .login-container h1 {
      font-size: 28px;
      margin-bottom: 20px;
      color: #160e4b;
      font-weight: 600;
    }

    .form-group {
      margin-bottom: 20px;
      text-align: left;
      position: relative;
    }

    .form-group label {
      font-size: 14px;
      color: #160e4b;
      font-weight: 500;
      display: block;
      margin-bottom: 8px;
    }

    .form-group input {
      width: 100%;
      padding: 12px 15px;
      border: 1px solid #ddd;
      border-radius: 8px;
      font-size: 16px;
      color: #333;
    }

    .form-group input:focus {
      outline: none;
      border-color: #f82ba9;
      box-shadow: 0 0 6px rgba(248, 43, 169, 0.3);
    }

    .password-toggle {
      position: absolute;
      top: 45px;
      right: 15px;
      cursor: pointer;
      color: #888;
    }

    .password-toggle:hover {
      color: #f82ba9;
    }

    .login-btn {
      background-color: #f82ba9;
      color: #ffffff;
      font-size: 16px;
      padding: 12px 20px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .login-btn:hover {
      background-color: #d81c91;
    }

    .forgot-password {
      font-size: 14px;
      margin-top: 10px;
    }

    .forgot-password a {
      color: #f82ba9;
      text-decoration: none;
    }

    .forgot-password a:hover {
      text-decoration: underline;
    }
  </style>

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
        <a href="#">Forgot Password?</a>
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
