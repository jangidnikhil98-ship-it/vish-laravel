@php
$terms = \App\Models\StaticPage::where('slug', 'terms-and-conditions')->first();
$privacy = \App\Models\StaticPage::where('slug', 'privacy-policy')->first();
@endphp
<section class="footer">
    <div class="container">
      <div class="row">
        <div class="col-md-12 col-lg-6 mb-4 mb-lg-0">
          <div class="fotter-logo">
            <div class="f-logo">
              <img src="{{ asset('img/frontend/f-logo.svg')}}" class="img-fluid" alt="logo">
            </div>
            <div class="f-socialicon">
              <ul>
                <li><a href="https://www.facebook.com/AMBIOcircularsource" target="_blank"><i class="fa-brands fa-facebook-f"></i></a></li>
                <li><a href="https://x.com/ambio_n" target="_blank"><i class="fa-brands fa-x-twitter" ></i></a></li>
                <li><a href="https://www.youtube.com/@procurecircular" target="_blank"><i class="fa-brands fa-youtube"></i></a></li>
                <li><a href="https://www.instagram.com/ambio_n_procurecircular/" target="_blank"><i class="fa-brands fa-instagram"></i></a></li>
                <li><a href="https://www.linkedin.com/company/ambio-n/" target="_blank"><i class="fa-brands fa-linkedin"></i></a></li>
              </ul>
            </div>
          </div>
        </div>
        <div class="col-md-12 col-lg-6">
          <div class="f-socialicon-menu">
            <ul>
              @if($currentSegment = request()->segment(1) == 'supplier')
              <li><a href="{{ route('frontend.page.supplierContactUs') }}">CONTACT US</a></li>
              @elseif($currentSegment = request()->segment(1) == 'buyer')
              <li><a href="{{ route('frontend.page.buyerContactUs') }}">CONTACT US</a></li>
              @endif
              <li><a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#termsModal" data-bs-dismiss="modal">TERMS OF USE</a></li>
              <li><a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#privacyModal" data-bs-dismiss="modal">PRIVACY POLICY</a></li>
              <li><a href="javascript:void(0)">© {{ date('Y')}} PROCURE<span>CIRCULAR.</span></a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>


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