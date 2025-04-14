@extends('frontend.layouts.app')
@section('content')
<section class="dashboard dashboardpage">
  <div class="container-fluid px-3 px-xl-4">
    <div class="product-searchpage">
      @include('frontend.includes.sidebar')
      <div class="right-products pt-4 pt-xl-5">
        <div class="cric-market">
          <div class="cricualr-menu">
            <div class="cric">
              <div class="d-flex align-items-center mb-2">
                <h3 class="mb-2">CONTACT US</h3>
              </div>
              <p>We’re here to help! Whether you have questions, need assistance, or want to learn more about our sustainable
                <br> products, reach out to us through any of the options below. </p>
            </div>

          </div>

        </div>

        <div class="row">
          <div class="col-md-7 order-2 order-md-1 order-sm-2">
            <div class="contactus-getintouch">
              <h1>How would you like to <span>get in touch</span> with us?</h1>
            </div>
            <div class="contat-form">
              <div class="callto-us">
                <h6>Call Us </h6>
                <p>Speak to us directly. Click the button below to copy our number to your clipboard or start a call.</p>
                <a href="tel:+1234567890">Call Us</a>
              </div>
              <div class="callto-us">
                <h6>Contact form </h6>
                <p>Fill out our contact form and we'll get back to you shortly. Click the button below to start.</p>
                <a data-bs-toggle="modal" href="#contactModal">Contact Us</a>
              </div>
            </div>

            <div class="contat-form">
              <div class="callto-us">
                <h6>Email Us </h6>
                <p>Reach out to us via email. Click the button below to open your email client with our address pre-filled.
                </p>
                <a href="mailto:jordannamarshall@gmail.com?subject=Inquiry&body=Hello, I would like to inquire about..." >Email</a>
              </div>
              <div class="callto-us">
                <h6>Live chat </h6>
                <p>Chat with our support team for immediate assistance. Click the button below to start a live chat.</p>
                <a href="#">Start Chat</a>
              </div>
            </div>


            <div class="contat-form ">
              <div class="callto-us faq-contact">
                <h6>FAQ </h6>
                <p>Have questions? Our FAQ section is here to help! </p>
                <a data-bs-toggle="modal" href="#faqModal">Explore FAQs</a>
              </div>
              <div class="callto-us venturs-count">
                <h6>Address </h6>
                <p id='addressLat'>Sustainable Ventures, County Hall, Belvedere Road, London.SE1 7PB</p>
                <div class="world-tllfree sust-contactdata">
                  <p>Office phone number:</p>
                  <a href="tel:+1234567890">+44 (0) 20 80 64 0327</a>
                  <p>Mon-Sat 9:00AM to 5:30PM (BST)</p>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-5 order-1 order-md-1 order-sm-1">
            <div class="map-product mt-5">
              <div id="map" style="height: 100vh; width: 100%;"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

</section>

<section class="contact-popup">
  <div class="modal fade" id="contactModal" aria-hidden="true" aria-labelledby="exampleModalToggleLabel"
    tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="product-modal">
        <div class="modal-content">
          <div class="modal-header">
            <div class="refund-heading">
              <h2>Contact form</h2>
            </div>

            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><img
                src="/img/frontend/close-cross.svg" alt=""></button>
          </div>
          <div class="response-message"></div>
          <form id="contactForm" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-body">
              <div class="how-canassist">
                <h6>How can we assist you today?</h6>
                <p>Have questions or need help? Fill out the form below with your details and a brief message. <br>Our
                  team will get back to you shortly.</p>
              </div>
              <div class="pty-details">
                <div class="row">
                  <div class="col-md-6">
                    <div class=" produc-type">
                      <label for="exampleInputPassword1" class="form-label">Name</label>
                      <input type="text" name="first_name" class="form-control" id="firstName" placeholder="John">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class=" produc-type">
                      <label for="exampleInputPassword1" class="form-label">Surname </label>
                      <input type="text" name="last_name" class="form-control" id="lastName" placeholder="Wilson">
                    </div>
                  </div>
                </div>


                <div class="row">
                  <div class="col-md-8">
                    <div class=" produc-type">
                      <label for="exampleInputPassword1" class="form-label">Email address</label>
                      <input type="text" name="email" class="form-control" id="email" placeholder="Email address">
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class=" produc-type">
                      <label for="exampleInputPassword1" class="form-label">Phone no. (optional) </label>
                      <input type="text" name="phone" class="form-control" id="phone" placeholder="Phone no. (optional)">
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-12">
                    <div class="produc-type appearnc-arrow">
                      <label for="exampleInputEmail1" class="form-label">Reason for contact</label>
                      <select name="reason_for_contact" class="form-select" id="reasonForContact">
                        <option value="" selected disabled>Reason for contact</option>
                        @foreach(config('constant.EnquiryReason') as $key => $type)
                        <option value="{{ $type }}">{{ $type }}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="produc-type">
                    <label for="exampleInputPassword1" class="form-label">Message </label>
                    <textarea name="message" class="form-control" id="message" rows="3" placeholder="Write your message"></textarea>
                  </div>
                </div>

                <!-- Hidden File Input -->
                <input type="file" id="fileInput" name="image" style="display: none;" />

                <div class="contact-image-preview">
                  <div class="paperclip" onclick="triggerFileInput()">
                    <img src="{{ asset('img/frontend/paperclip.svg')}}" class="img-fluid" alt="paperclip">
                  </div>

                  <div id="filePreview" style="margin-top: 10px;">
                    <p id="fileName" style="font-weight: bold;"></p>
                    <img id="imagePreview" src="#" alt="Preview" style="display: none; max-width: 100px; max-height: 100px;" />
                  </div>
                </div>
              </div>
            </div>

            <div class="modal-footer">
              <a href="#" class="cancel" data-bs-dismiss="modal">Cancel</a>
              <button type="submit" class="stck-ftr">Send message</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>


<section class="contact-popup faq">
  <div class="modal fade" id="faqModal" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="product-modal">
        <div class="modal-content">
          <div class="modal-header">
            <div class="refund-heading">
              <h2>FAQ</h2>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><img
                src="/img/frontend/close-cross.svg" alt=""></button>
          </div>
          <div class="modal-body">
            <div class="how-canassist">
              <p>Find answers to common questions about ProcureCircular. Click on a question below to see the answer. If
                you need more help, reach out through our other contact options.</p>
            </div>
            <div class="pty-details">
              <div class="accordion">
                @foreach($faqs as $key=>$faq)
                <div class="accordion-item" id="accordion-item-{{$key}}">
                  <input type="checkbox" id="item-{{$key}}">
                  <label class="accordion-header" for="item-{{$key}}">
                    <span class="arrow"></span>
                    {{$faq->question}}

                  </label>
                  <div class="accordion-content" style="max-height: 0px;">
                    <p>{!!$faq->answer!!}</p>
                  </div>
                </div>
                @endforeach
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="loaded loderClass" style="display:none">
    <div id="loader-wrapper" style="visibility: visible;">
      <div id="loader"></div>
      <div class="loader-section section-left"></div>
      <div class="loader-section section-right"></div>
    </div>
  </div>





<script src="https://maps.googleapis.com/maps/api/js?key=<?php echo env('GOOGLE_MAP_API_KEY') ?>" defer ></script>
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
