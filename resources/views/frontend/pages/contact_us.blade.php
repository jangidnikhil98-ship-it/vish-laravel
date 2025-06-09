@extends('frontend.layouts.app')
@section('content')
<div class="container contact-wrapper">
  <div class="row g-5">
    <!-- Info Boxes -->
    <div class="col-lg-6">
      <div class="row g-4">
        <div class="col-6">
          <div class="box">
            <div class="icon-circle"><i class="fas fa-map-marker-alt"></i></div>
            <h4>Office Address</h4>
            <p>25/B Milford Elm Drive Road,<br>New York, USA</p>
          </div>
        </div>
        <div class="col-6">
          <div class="box">
            <div class="icon-circle"><i class="fas fa-headset"></i></div>
            <h4>Call Us</h4>
            <p>+2 123 4565 788<br>+2 123 4565 789</p>
          </div>
        </div>
        <div class="col-6">
          <div class="box">
            <div class="icon-circle"><i class="fas fa-envelope"></i></div>
            <h4>Email Us</h4>
            <p>info@example.com<br>support</p>
          </div>
        </div>
        <div class="col-6">
          <div class="box">
            <div class="icon-circle"><i class="fas fa-clock"></i></div>
            <h4>Open Time</h4>
            <p>Mon - Sat (10AM - 05PM)<br>Sunday - <span class="closed">Closed</span></p>
          </div>
        </div>
      </div>
    </div>
    <!-- Contact Form -->
    <div class="col-lg-6 contact-form">
      <h2>Get In Touch</h2>
      <p>It is a long established fact that a reader will be distracted by the readable content of a page...</p>
      <form>
        <div class="row mb-3">
          <div class="col-md-6">
            <input type="text" class="form-control" placeholder="Your Name">
          </div>
          <div class="col-md-6">
            <input type="email" class="form-control" placeholder="Your Email">
          </div>
        </div>
        <div class="mb-3">
          <input type="text" class="form-control" placeholder="Your Subject">
        </div>
        <div class="mb-3">
          <textarea class="form-control" rows="5" placeholder="Write Your Message"></textarea>
        </div>
        <button type="submit" class="submit-btn">Send Message <i class="fas fa-paper-plane"></i></button>
      </form>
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





<script src="https://maps.googleapis.com/maps/api/js?key=<?php echo env('GOOGLE_MAP_API_KEY') ?>" defer></script>
<script>
  $(document).ready(function () {
    $('.accordion-header').on('click', function () {
        const parentItem = $(this).closest('.accordion-item');

        // If the clicked item already has the class, remove it
        if (parentItem.hasClass('active-line')) {
            parentItem.removeClass('active-line');
        } else {
            // Otherwise, remove the class from all items and add it to the clicked one
            $('.accordion-item').removeClass('active-line');
            parentItem.addClass('active-line');
        }
    });
});




  document.querySelectorAll('.accordion-header').forEach(button => {
    button.addEventListener('click', () => {
        const accordionContent = button.nextElementSibling;

        button.classList.toggle('active');

        if (button.classList.contains('active')) {
            accordionContent.style.maxHeight = accordionContent.scrollHeight + "px";
        } else {
            accordionContent.style.maxHeight = 0;
        }
    });
});
</script>



<script>
  // Trigger file input when paperclip is clicked
function triggerFileInput() {
    document.getElementById('fileInput').click();
}

// Handle file input change
document.getElementById('fileInput').addEventListener('change', function (event) {
    const file = event.target.files[0]; // Get the selected file

    if (file) {
        // Display file name
        document.getElementById('fileName').textContent = `Selected File: ${file.name}`;

        // Display image preview if the file is an image
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function (e) {
                const imagePreview = document.getElementById('imagePreview');
                imagePreview.src = e.target.result;
                imagePreview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            document.getElementById('imagePreview').style.display = 'none';
        }
    } else {
        // Clear preview if no file is selected
        document.getElementById('fileName').textContent = '';
        document.getElementById('imagePreview').style.display = 'none';
    }
});


  $("#contactForm").validate({
    rules: {
        first_name: {
            required: true,
            minlength: 2
        },
        last_name: {
            required: true,
            minlength: 2
        },
        email: {
            required: true,
            email: true
        },
        phone: {
            required: false,
            minlength: 8,
            maxlength: 16,
            digits: true
        },
        reason_for_contact: {
            required: true
        },
        message: {
            required: true,
            minlength: 10
        },
        image: {
          required: false,
          extension: "jpg|jpeg|png|pdf", // Allowed file extensions
          filesize: 5 * 1024 * 1024 // Max file size: 5MB
        }
    },
    messages: {
        first_name: {
            required: "Please enter your first name.",
            minlength: "Your first name must be at least 2 characters long."
        },
        last_name: {
            required: "Please enter your last name.",
            minlength: "Your last name must be at least 2 characters long."
        },
        email: {
            required: "Please enter your email address.",
            email: "Please enter a valid email address."
        },
        phone: {
            minlength: "The phone number must be at least 8 digits long.",
            maxlength: "The phone number cannot exceed 16 digits.",
            digits: "Please enter only numeric values."
        },
        reason_for_contact: {
            required: "Please select a reason for contact."
        },
        message: {
            required: "Please enter your message.",
            minlength: "Your message must be at least 10 characters long."
        },
        image: {
            extension: "Only JPG, PNG, or PDF files are allowed.",
            filesize: "File size must be less than 5MB."
        }
    },
    submitHandler: function (form) {
        // Form is valid, perform AJAX submission
        const formData = new FormData(form);
        $("button[type='submit']").prop("disabled", true);
        $.ajax({
            url: "{{ route('frontend.page.submitEnquiry') }}",
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
             $(".loderClass").show();
            },
            success: function (response) {
                if (response.success) {
                    // Show success message
                    $(".response-message").html(`
                        <div class="alert alert-success">
                            Your enquiry has been submitted successfully!
                        </div>
                    `);

                    // Clear form fields after successful submission
                    $(form)[0].reset();

                    // Clear the image preview
                    document.getElementById('fileName').textContent = '';
                    const imagePreview = document.getElementById('imagePreview');
                    imagePreview.src = '';
                    imagePreview.style.display = 'none';

                    // Close modal after delay
                    setTimeout(function () {
                        $('#contactModal').modal('hide');
                        $(".response-message").html("");

                    }, 3000);
                } else {
                    $(".response-message").html(`
                        <div class="alert alert-danger">
                            Failed to submit enquiry. Please try again.
                        </div>
                    `);

                }
            },
            error: function () {
                $(".response-message").html(`
                    <div class="alert alert-danger">
                        An error occurred while submitting the enquiry. Please try again later.
                    </div>
                `);
            },
            complete: function () {
                $("button[type='submit']").prop("disabled", false);
                $(".loderClass").hide();
            }
        });
    }
});

$(document).ready(function(){
    let location =@json($addLatLong);
    let address =@json($address);

    initMap(location);

    function initMap(location) {
    const mapOptions = {
        center: { lat: location.lat, lng: location.lng },
        zoom: 10,
        styles: [
            {
                "elementType": "geometry",
                "stylers": [{ "color": "#f5f5f5" }]
            },
            {
                "elementType": "labels.icon",
                "stylers": [{ "visibility": "off" }]
            },
            {
                "elementType": "labels.text.fill",
                "stylers": [{ "color": "#616161" }]
            },
            {
                "elementType": "labels.text.stroke",
                "stylers": [{ "color": "#f5f5f5" }]
            },
            {
                "featureType": "road",
                "elementType": "geometry",
                "stylers": [{ "color": "#ffffff" }]
            },
            {
                "featureType": "road.local",
                "elementType": "labels.text.fill",
                "stylers": [{ "color": "#9e9e9e" }]
            },
        ],
    };

    const map = new google.maps.Map(document.getElementById("map"), mapOptions);
    let ReCenterIcon = "{{ asset('img/frontend/recenter-map.svg') }}";

    const centerControlDiv = document.createElement("div");

        const centerControl = document.createElement("button");
        centerControl.innerHTML = '<img src="'+ReCenterIcon+'"" width="50px">';
        centerControl.style.backgroundColor = "#fff";
        centerControl.style.border = "2px solid #ccc";
        centerControl.style.borderRadius = "3px";
        centerControl.style.margin = "10px";
        centerControl.style.padding = "15px";
        centerControl.style.cursor = "pointer";
        centerControl.style.boxShadow = "0 2px 6px rgba(0,0,0,0.3)";
        centerControl.title = "Click to recenter the map";

        centerControlDiv.appendChild(centerControl);

        map.controls[google.maps.ControlPosition.BOTTOM_LEFT].push(centerControlDiv);

        centerControl.addEventListener("click", () => {
            map.setCenter({ lat: location.lat, lng: location.lng });
            map.setZoom(12);
        });

    let MarkerIcon = "{{ asset('img/frontend/map-marker.svg') }}";
    const marker = new google.maps.Marker({
        position: { lat: location.lat, lng: location.lng },
        map: map,
        title: location.title,
        icon: {
            url: MarkerIcon,
            scaledSize: new google.maps.Size(100, 100),
        },
    });
    const infoWindowContent = `
        <div class="info-window-marker">
            <div class="info-window-section">
                <p class="info-window-value">${address}</p>
            </div>
        </div>
    `;

    const infoWindow = new google.maps.InfoWindow({
        content: infoWindowContent,
    });

    marker.addListener("click", () => {
        infoWindow.open(map, marker);
    });
}



})


</script>


@endsection