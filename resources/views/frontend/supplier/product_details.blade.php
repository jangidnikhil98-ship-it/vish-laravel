@extends('frontend.layouts.app')
@section('content')
<section class="dashboard pt-0 detailspage ">
  <div class="container-fluid px-4">
    <div class="product-self">
      @include('frontend.includes.sidebar')
      <div class="prodetail-right pt-4 pt-xl-5">
        <div class="row">
          <div class="col-sm-12 col-lg-5 col-xl-6 mb-4 mb-lg-0">
            <div class="prdt-img" id="zoom-container">
              @if($images->count() > 0)
                @php
                  $firstImage = $images->first();
                  $firstExtension = pathinfo($firstImage->image_url, PATHINFO_EXTENSION);
                @endphp
                
                @if(strtolower($firstExtension) === 'mp4')
                  <video id="main-image" controls class="img-fluid">
                    <source src="{{ asset('storage/productMediaLibrary/'.$firstImage->image_url) }}" type="video/mp4">
                    Your browser does not support the video tag.
                  </video>
                @else
                  <img id="main-image" src="{{ asset('storage/productMediaLibrary/'.$firstImage->image_url) }}" 
                       alt="Product" class="img-fluid">
                @endif
              @else
                <img id="main-image" src="{{ asset('img/frontend/parod-1.png') }}" alt="Product" class="img-fluid">
              @endif
            </div>

            <div class="deat-tb">
              @foreach($images as $image)
              <div class="thumbnail">
                  @php
                      $extension = pathinfo($image->image_url, PATHINFO_EXTENSION);
                  @endphp
                  
                  @if(strtolower($extension) === 'mp4')
                      <video width="320" height="240" class="img-fluid img-thumbnail">
                          <source src="{{ asset('storage/productMediaLibrary/'.$image->image_url) }}" type="video/mp4">
                      </video>
                  @else
                      <img src="{{ asset('storage/productMediaLibrary/'.$image->image_url) }}" 
                           class="img-fluid img-thumbnail"
                           alt="Thumbnail {{ $loop->index + 1 }}">
                  @endif
              </div>
              @endforeach
          </div>
          </div>


          <div class="col-md-12 col-lg-7 col-xl-6 pe-2 pe-lg-4 pe-xxl-5">
            <div class="cricular-market">
              <p>Circular Marketplace / Reused Materials - Deadstock</p>
              <h6>{{$productDetail->product_name}}</h6>
              <span>PC ID <em>#{{$productDetail->pc_id}}</em></span>

            </div>

            <div class="av-price">
              <h2>{{get_currency_symbol($productDetail->currency)}} {{ number_format($productDetail->trade_price -
                ($productDetail->trade_price
                * $productDetail->discount / 100), 2) }}</h2>
              <h6>
                <span> {{get_currency_symbol($productDetail->currency)}} {{$productDetail->trade_price}} </span>
                <br><strong>/metre</strong>
              </h6>

              @if($productDetail->discount > 0)
              <p>{{$productDetail->discount}}% off</p>
              @else
              <p>No discount available</p>
              @endif

            </div>


            <div class="color-tabing">
              <h5>Color: {{$productDetail->colour}}</h5>
              <div class="color-teal">
                <div class="dtgty">
                  <div class="product-colour" style="background-color: {{$productDetail->colour}};">
                    <!-- The color will be shown here as a background -->
                  </div>
                </div>
              </div>
            </div>

            <div class="meter-required">
              <h5>Meters required</h5>
              <div class="mcq-tab">
                <h6><span>MOQ:</span> {{$productDetail->minimum_order_quantity}} metres </h6>
                <h6><span>Available quantity: </span> {{$productDetail->stock_quantity}} metres</h6>
              </div>
            </div>

            <div class="material-data">
              <h5>Material LCA data</h5>
              <div class="lca-data">
                <img src="{{ asset('img/frontend/lca-img.png')}}" class="lca" alt="lca">
              </div>
            </div>

          </div>
        </div>
        <section class="prodcut-difrenttype">
          <div class="row">
            <div class="col-lg-7 mb-4 mb-lg-0">
              <div class="row">
                <div class="col-md-6">
                  <div class="fabric">
                    <h6>Product Details </h6>
                    <div class="brdr-rt brdr-rt-none">
                      <div class="compostion">
                        <ul>
                          <li>Fabric type</li>
                          <li class="cotton">{{$productDetail->fabric_type}} </li>
                        </ul>
                      </div>

                      <div class="compostion">
                        <ul>
                          <li>Composition</li>
                          <li class="cotton">
                            {{ !empty($productDetail->fibre_1_percentage) ? $productDetail->fibre_1_percentage . '%' : '' }} {{
                            $productDetail->fibre_name_1 ?? '' }}<br>
                            {{ !empty($productDetail->fibre_2_percentage) ? $productDetail->fibre_2_percentage . '%' : '' }} {{
                            $productDetail->fibre_name_2 ?? '' }}<br>
                            {{ !empty($productDetail->fibre_3_percentage) ? $productDetail->fibre_3_percentage . '%' : '' }} {{
                            $productDetail->fibre_name_3 ?? '' }}
                          </li>
                        </ul>
                      </div>

                      <div class="compostion">
                        <ul>
                          <li>Fibre pattern</li>
                          <li class="cotton">{{$productDetail->fabric_pattern}} </li>
                        </ul>
                      </div>


                      <div class="compostion">
                        <ul>
                          <li>Weight (g/cm2)</li>
                          <li class="cotton">{{$productDetail->weight}} </li>
                        </ul>
                      </div>

                      <div class="compostion">
                        <ul>
                          <li>Width (cm)</li>
                          <li class="cotton">{{$productDetail->width}} </li>
                        </ul>
                      </div>

                      <div class="compostion">
                        <ul>
                          <li>Stretch</li>
                          <li class="cotton">{{$productDetail->stretch}} </li>
                        </ul>
                      </div>

                      <div class="compostion">
                        <ul>
                          <li>Country of origin</li>
                          <li class="cotton">{{$productDetail->location_country}} </li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>


                <div class="col-md-6">
                  <div class="fabric">
                    <h6 style="visibility: hidden;">Product Details </h6>
                    <div class="compostion">
                      <ul>
                        <li>Dyed or Non-Dyed </li>
                        <li class="cotton">{{$productDetail->dyed}} </li>
                      </ul>
                    </div>

                    <div class="compostion">
                      <ul>
                        <li>Colour</li>
                        <li class="cotton">
                          {{$productDetail->colour}}</li>
                      </ul>
                    </div>

                    <div class="compostion">
                      <ul>
                        <li>Wash/Dry clean</li>
                        <li class="cotton">{{$productDetail->wash_dry_clean}} </li>
                      </ul>
                    </div>


                    <div class="compostion">
                      <ul>
                        <li>Tumble dry</li>
                        <li class="cotton">{{$productDetail->tumble_dry == 1 ? 'Yes' : 'No' }} </li>
                      </ul>
                    </div>

                    <div class="compostion">
                      <ul>
                        <li>Iron temperature</li>
                        <li class="cotton">{{$productDetail->iron_temperature}} </li>
                      </ul>
                    </div>

                    <div class="compostion">
                      <ul>
                        <li>Bleaching</li>
                        <li class="cotton">{{$productDetail->bleaching}} </li>
                      </ul>
                    </div>

                    <div class="compostion">
                      <ul>
                        <li>Additional care instruction</li>
                        <li class="cotton">{{$productDetail->additional_cleaning_instructions}} </li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>


            <div class="col-lg-5">
              <div class="fabric supplierproduct">
                <h6>Showroom </h6>
                <div class="compostion-sh">
                  <p><strong> In Showroom: </strong> {{ $productDetail->sample_in_showroom ? 'Yes' : 'No' }}</p>
                  <p><strong> Location: </strong> Linen Hall, 162-168 Regent St., London W1B 5TB</p>
                </div>

                <div class="compostion-head">
                  <h6>Description</h6>
                  <p>{{$productDetail->description}}</p>
                </div>

                <div class="compostion-infor">
                  <h6>Logistical Information</h6>
                  <p><strong> Location: </strong> {{$productDetail->location_city_region}},
                    {{$productDetail->location_country}}
                  </p>
                  <p><strong> Lead Time: </strong> This product should be delivered to you in <span> 7-14 working
                      days.</span>
                  </p>
                </div>
              </div>
            </div>
          </div>
        </section>


        @php
        $certifications = [
        'GOTS' => 'img/frontend/gots.png',
        'Fair Trade' => 'img/frontend/fair-trade.png',
        'Better Cotton Initiative' => 'img/frontend/better-cotton.png',
        'FSC' => 'img/frontend/fsc.jpg',
        'Cotton Made in Africa' => 'img/frontend/cotton-africa.jpg',
        'OEKO-TEX' => 'img/frontend/oeko.png',
        'WRAP' => 'img/frontend/wrap.png',
        'Organic Content Standard' => 'img/frontend/organic.png',
        'Responsible Wool Standard' => 'img/frontend/responsible-wool-standard.png',
        'Sedex' => 'img/frontend/sedex.jpg',
        ];
        
        // Fetch material certifications from the database
        $materialCertifications = array_filter([
        $productDetail->material_certification_1 ?? null,
        $productDetail->material_certification_2 ?? null,
        $productDetail->material_certification_3 ?? null
        ]);
        
        $validCertifications = array_filter($materialCertifications, function($cert) use ($certifications) {
        return isset($certifications[$cert]);
        });
        @endphp






        <section class="certification">
          <div class="row">
            <div class="col-md-12">
              <h2>Certifications</h2>
              @if(count($validCertifications) > 0)
              <div class="certification-img">
                @foreach($validCertifications as $certification)
                <div class="certification-img-got">
                  <img src="{{ asset($certifications[$certification]) }}" alt="{{ $certification }}" class="img-fluid">
                  <h6>{{ $certification }}</h6>
                </div>
                @endforeach
              </div>
              @else
              <p>No certifications available.</p> <!-- You can remove this if you just want to hide it -->
              @endif
            </div>
          </div>
        </section>
      </div>
    </div>
</section>
<input type="hidden" id="weight" value="{{$productDetail->weight}}">
<input type="hidden" id="discounted_price"
  value="{{ number_format($productDetail->trade_price - ($productDetail->trade_price * $productDetail->discount / 100), 2) }}">
<script>
  document.getElementById('zoom-container').addEventListener('mousemove', function (e) {
    const container = e.currentTarget;
    const image = container.querySelector('img');
    
    // Get container dimensions
    const containerRect = container.getBoundingClientRect();
    const x = e.clientX - containerRect.left; // X-coordinate relative to container
    const y = e.clientY - containerRect.top; // Y-coordinate relative to container
    
    // Calculate transform origin percentages
    const xPercent = (x / containerRect.width) * 100;
    const yPercent = (y / containerRect.height) * 100;
    
    // Update the transform origin to follow the cursor
    image.style.transformOrigin = `${xPercent}% ${yPercent}%`;
  });
  $(document).ready(function () {
          var weight = $('#weight').val();
          $('.total_weight').html(weight);
          var discounted_price = $('#discounted_price').val();

              $('.minus').click(function () {
                  var $input = $(this).siblings('input');
                  var count = parseInt($input.val(), 10) - 1;
                  count = Math.max(count, 1);
                  $input.val(count).change();
              });
      

              $('.plus').click(function () {
                  var $input = $(this).siblings('input');
                  var count = parseInt($input.val(), 10) + 1;
                  $input.val(count).change();
              });
              
              $('#mtr_quantity').on('change', function () {
                  var value = $(this).val();
                  var weight = $('#weight').val();

                var totalWeight = value*weight;
                totalWeight = totalWeight.toFixed(2);

                $('.total_weight').text(totalWeight);
                $('.total_meters').text(value);

                var totalPrice = discounted_price*value;
                $('.total_amount').text(totalPrice.toFixed(2) + ' ');
               });
          });

          document.querySelectorAll('.thumbnail img, .thumbnail video').forEach(thumbnail => {
  thumbnail.addEventListener('click', function() {
    const mainContainer = document.getElementById('zoom-container');
    const mainMedia = document.getElementById('main-image');
    const src = this.src || this.querySelector('source').src;
    
    // Check if clicked thumbnail is a video
    if (this.tagName === 'VIDEO' || this.parentElement.tagName === 'VIDEO') {
      // Create new video element
      const newVideo = document.createElement('video');
      newVideo.id = 'main-image';
      newVideo.controls = true;
      newVideo.className = 'img-fluid';
      
      const source = document.createElement('source');
      source.src = src;
      source.type = 'video/mp4';
      newVideo.appendChild(source);
      
      // Replace current media with video
      mainContainer.innerHTML = '';
      mainContainer.appendChild(newVideo);
    } else {
      // Create new image element
      const newImg = document.createElement('img');
      newImg.id = 'main-image';
      newImg.src = src;
      newImg.alt = 'Product';
      newImg.className = 'img-fluid';
      
      // Replace current media with image
      mainContainer.innerHTML = '';
      mainContainer.appendChild(newImg);
    }
    
    // Update active thumbnail
    document.querySelectorAll('.thumbnail img, .thumbnail video').forEach(media => {
      media.classList.remove('active');
    });
    this.classList.add('active');
  });
});

  document.querySelectorAll('.thumbnail img').forEach(thumbnail => {
          thumbnail.addEventListener('click', function() {
          document.getElementById('main-image').src = this.src;
          document.querySelectorAll('.thumbnail img').forEach(img => img.classList.remove('active'));
          this.classList.add('active');
          });
          });
</script>
@endsection