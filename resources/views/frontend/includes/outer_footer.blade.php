@php
$terms = \App\Models\StaticPage::where('slug', 'terms-and-conditions')->first();
$privacy = \App\Models\StaticPage::where('slug', 'privacy-policy')->first();
@endphp

<footer class="footer">
  <div class="container">
    <div class="row">
      <div class="col-xxl-6 col-lg-6 col-md-12">
        <div class="footer-logo footer-logo-desktop">
          <img src="{{ asset('img/outer_img/footer-desk-logo.png')}}" class="img-fluid" alt="footer-logo">
        </div>
        <div class="footer-logo footer-logo-tab">
          <img src="{{ asset('img/outer_img/footer-desk-logo.png')}}" class="img-fluid" alt="footer-logo">
        </div>

        <div class="footer-logo footer-logo-mob">
          <img src="{{ asset('img/outer_img/footer-desk-logo.png')}}" class="img-fluid" alt="footer-logo">
        </div>

        <div class="social-media">
          <a href="https://www.facebook.com/AMBIOcircularsource" target="_blank"><i
              class="fa-brands fa-facebook-f"></i></a>
          <a href="https://x.com/ambio_n" target="_blank"><i class="fa-brands fa-x-twitter"></i></a>
          <a href="https://www.youtube.com/@procurecircular" target="_blank"><i class="fa-brands fa-youtube"></i></a>
          <a href="https://www.instagram.com/ambio_n_procurecircular/" target="_blank"><i
              class="fa-brands fa-instagram"></i></a>
          <a href="https://www.linkedin.com/company/ambio-n/" target="_blank"><i
              class="fa-brands fa-linkedin-in"></i></a>
        </div>
        <div class="start-conversation">
          <a href="">Start a conversation</a>
        </div>
      </div>
      <div class="col-xxl-6 col-lg-6 col-md-12">
        <div class="ambion-main-data">
          <div class="industry-connect">
            <h6>Industry connections</h6>
            <ul>
              <li><a href="">Oxford University, Said Business School</a></li>
              <li><a href="">Wrap</a></li>
              <li><a href="">ReLondon</a></li>
              <li><a href="">Materials Recycling World</a></li>
              <li><a href="">Edie.net</a></li>
              <li><a href="">TechNation</a></li>

            </ul>
          </div>
          <div class="useing-terms">
            <ul>
              <li><a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#termsModal" data-bs-dismiss="modal">TERMS OF
                  USE</a></li>
              <li><a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#privacyModal" data-bs-dismiss="modal">PRIVACY
                  POLICY</a></li>
              <li><a href="javascript:void(0)">© {{date('Y')}} Procure <span>Circular.</span></a></li>


            </ul>
          </div>
        </div>
      </div>
    </div>

  </div>

  <section class="addshiping-popup">
    <div class="modal fade" id="termsModal" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">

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
    <div class="modal fade" id="privacyModal" aria-hidden="true" aria-labelledby="exampleModalToggleLabel"
      tabindex="-1">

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
</footer>


<section class="addshiping-popup">
    <div class="modal fade" id="termsModal" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
  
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