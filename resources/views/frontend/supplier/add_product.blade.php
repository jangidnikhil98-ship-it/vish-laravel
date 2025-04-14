@extends('frontend.layouts.app')
@section('content')
@php
$currencies = \App\Models\Currency::all(['code', 'symbol']);
@endphp
<section class="dashboard dashboardpage">
  <div class="container-fluid px-3 px-xl-4">
    <div class="product-searchpage">
      @include('frontend.includes.sidebar')
      <div class="right-products pt-4 pt-xl-5">

        <div class="back-skulist">
          <div class="backlist-icon" onclick="redirectToUrl('{{ route('frontend.supplier.manageStocklist') }}')">
            <img src="{{ asset('img/frontend/arrow-left.svg')}}" class="img-fluid" alt="arrow">
          </div>
          <div class="backlist-content">
            <h6>Back to sku list</h6>
            <h2>Add new material</h2>
          </div>
        </div>

        <div class="product-form add-product-from-buyer-end">
          <form id="addProduct">
            <div class="row">
            <div class="col-xl-6">

                <div class="product-heeading">
                  <h6>Product</h6>
                </div>
                <div class="product-information">
                  <div class="pr-inf">
                    <div class="produc-type">
                      <label for="product_type" class="form-label">Select product type</label>
                      <div class="appearnc-arrow">
                        <select class="form-select" aria-label="Default select example" name="product_type" id="product_type">
                          <option value="">Open this select menu</option>
                          <option value="Fabric">Fabric</option>
                          <option value="Yarn">Yarn</option>
                        </select>
                      </div>
                    </div>


                    <div class="produc-type">
                      <label for="pc_id" class="form-label">PC ID </label>
                      <input type="text" class="form-control" id="pc_id" name="pc_id"
                        placeholder="PC-###-####-##-####">
                    </div>
                  </div>
                </div>

                <div class="product-heeading">
                  <h6>General information</h6>
                </div>
                <div class="product-information">
                  <div class="pr-inf fw">
                    <div class="produc-type">
                      <label for="fabric_name" class="form-label">Fabric name </label>
                      <input type="text" class="form-control" id="fabric_name" name="fabric_name"
                        placeholder="Enter the name of the fabric (e.g., Cotton Twill, Silk Satin)">
                    </div>


                    <div class="produc-type">
                      <label for="description" class="form-label">Product short description </label>
                      <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>

                    <div class="produc-type">
                      <label for="sku" class="form-label">Customer product SKU # (optional) </label>
                      <input type="text" class="form-control" id="sku" name="sku"
                        placeholder="Input your internal product ID if applicable.">
                    </div>
                  </div>
                </div>


                <div class="product-heeading">
                  <h6>Product Property</h6>
                </div>
                <div class="product-information">
                  <div class="pr-inf fw">
                    <div class="produc-type">
                      <label for="material_type" class="form-label">Material type</label>
                      <div class="appearnc-arrow">
                        <select class="form-select" aria-label="Default select example" id="material_type" name="material_type">
                            <option value="">Specify the type of material (e.g., Natural, Synthetic, Blend).</option>
                            @foreach(config('constant.MaterialType') as $key => $type)
                                <option value="{{ $type }}">{{ $type }}</option>
                            @endforeach
                        </select>
                      </div>
                    </div>


                    <div class="produc-type">
                      <label for="fabric_type" class="form-label">Fabric type</label>
                      <div class="appearnc-arrow">
                        <select class="form-select" aria-label="Default select example" id="fabric_type" name="fabric_type">
                          <option value="">Select the type of fabric from the dropdown list.</option>
                            @foreach(config('constant.FabricType') as $key => $type)
                                <option value="{{ $type }}">{{ $type }}</option>
                            @endforeach
                        </select>
                      </div>
                    </div>

                    <div class="produc-type fabric-type fiber-section" id="fiber-container">
                        <div class="mb-2">
                        <label class="form-label" for="fiber_1">Fibre 1</label>
                        <div class="appearnc-arrow">
                            <select class="form-select" id='fiber_1' name="fiber_1" aria-label="Default select example">
                            <option value="">Select the type of fabric from the dropdown list.</option>
                            @foreach(config('constant.Fibers') as $key => $type)
                            <option value="{{ $type }}">{{ $type }}</option>
                            @endforeach
                            </select>
                        </div>
                        </div>

                        <div class="data-fabric-percntage">
                            <label>Fabric percentage</label>
                          </div>
                        <div class="fab-slider-percn">

                        <div class="slider-container">
                        <div class="slider-wrapper">
                            <span class="slider-value" style="left: calc(40% - 2px);">40%</span>
                            <input type="range" name="fabric_percentage_1" id='fabric_percentage' class="fabric_per" min="0" max="100" value="40"
                            style="background: linear-gradient(to right, rgb(67 56 202) 40%, #E7E5E4 40%);"
                            >
                            <span class="slider-min">0%</span>
                            <span class="slider-max">100%</span>

                        </div>
                        </div>
                        <div class="fabric-valueprint">
                          <input type="text" class="fabric-input">
                        </div>
                        </div>
                    </div>
                    <div class="fabric-increase-btn">
                    <button id="add-fiber-btn" type="button">
                    Add Fabric Type
                    <img src="{{ asset('img/frontend/squre-plus.svg')}}" id='fiber_image' id='fiber_image' class="img-fluid" alt="squre">
                    </button>

                    </div>

                    <div class="produc-type">
                      <label for="fabric_formation" class="form-label">Fabric formation</label>
                      <div class="appearnc-arrow">
                        <select class="form-select" aria-label="Default select example" id="fabric_formation" name="fabric_formation">
                          <option value="">Choose the method of fabric formation (e.g., Woven, Knitted).</option>
                            @foreach(config('constant.FabricFormation') as $key => $type)
                                <option value="{{ $type }}">{{ $type }}</option>
                            @endforeach
                        </select>
                      </div>
                    </div>

                    <div class="produc-type">
                      <label for="fabric_pattern" class="form-label">Fabric pattern</label>
                      <div class="appearnc-arrow">
                        <select class="form-select" aria-label="Default select example" id="fabric_pattern" name="fabric_pattern">
                          <option value="">Select the pattern of the fabric (e.g., Plain, Striped).</option>
                          @foreach(config('constant.FabricPattern') as $key => $type)
                            <option value="{{ $type }}">{{ $type }}</option>
                          @endforeach
                        </select>
                      </div>
                    </div>

                    <div class="pr-inf">
                      <div class=" produc-type">
                        <label for="weight" class="form-label">Weight (g/m²) </label>
                        <input type="text" class="form-control" id="weight" name="weight"
                          placeholder="Enter fabric weight in g/m²">
                      </div>

                      <div class=" produc-type">
                        <label for="width" class="form-label">Width (cm) </label>
                        <input type="text" class="form-control" id="width" name="width"
                          placeholder="Enter fabric width in cm">
                      </div>
                    </div>

                    <div class="produc-type">
                      <label for="stretch" class="form-label">Stretch</label>
                      <div class="appearnc-arrow">
                        <select class="form-select" aria-label="Default select example" id="stretch" name="stretch">
                          <option value="">Indicate the level of stretch in the fabric (e.g., None, Slight, High)</option>
                          <option value="Yes">Yes</option>
                          <option value="No">No</option>
                        </select>
                      </div>
                    </div>

                    <div class="produc-type">
                      <label for="colour" class="form-label">Colour</label>
                      <div class="appearnc-arrow">
                        <select class="form-select" aria-label="Default select example" id="colour" name="colour">
                          <option value="">Select the colour of the fabric from the list</option>
                            @foreach(config('constant.Colours') as $key => $type)
                          <option value="{{ $type }}">{{ $type }}</option>
                          @endforeach
                        </select>
                      </div>
                    </div>

                    <div class="produc-type">
                      <label for="dyed" class="form-label">Dyed/Non-dyed</label>
                      <div class="appearnc-arrow">
                        <select class="form-select" aria-label="Default select example" id="dyed" name="dyed">
                          <option value="">Specify whether the fabric is dyed or non-dyed</option>
                            @foreach(config('constant.Dyed') as $key => $type)
                                <option value="{{ $type }}">{{ $type }}</option>
                            @endforeach
                        </select>
                      </div>
                    </div>

                    <div class="produc-type">
                      <label for="country_of_origin" class="form-label">Country of origin</label>
                      <div class="appearnc-arrow">

                        <select class="form-select" id="country_of_origin" name="country_of_origin" required>
                          <option value="" selected>Select your country</option>
                          @foreach ($countryList as $item)
                          <option value="{{ $item }}">
                            {{ $item }}
                          </option>
                          @endforeach
                        </select>

                      </div>
                    </div>

                    <div class="produc-type">
                      <label for="use_of_fabrics" class="form-label">Use of fabrics</label>
                      <div class="appearnc-arrow">
                        <select class="form-select" aria-label="Default select example" id="use_of_fabrics" name="use_of_fabrics">
                          <option value="">Select composition</option>
                          @foreach(config('constant.UseOfFabrics') as $key => $type)
                            <option value="{{ $type }}">{{ $type }}</option>
                          @endforeach
                        </select>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="product-heeading">
                  <h6>PURCHASE INFORMATION</h6>
                </div>
                <div class="product-information">
                  <div class="pr-inf">
                    <div class="produc-type">
                      <label for="minimum_order_quantity" class="form-label">Minimum Order Quantity (meters) </label>
                      <input type="text" class="form-control" id="minimum_order_quantity" name="minimum_order_quantity"
                        placeholder="Min order in meters">
                    </div>


                    <div class="produc-type">
                      <label for="stock_quantity" class="form-label">Stock Quantity (meters) </label>
                      <input type="text" class="form-control" id="stock_quantity" name="stock_quantity"
                        placeholder="Available stock in meters">
                    </div>
                  </div>


                  <div class="pr-inf">
                    <div class="produc-type cuur">
                      <label for="currency" class="form-label">Currency</label>
                      <div class="appearnc-arrow">
                        <select class="form-select" id='currency'  name='currency' aria-label="Default select example">
                          <option value="">Select currency</option>
                          @foreach($currencies as $currency)
                          <option value="{{ $currency->code }}">
                            {{ $currency->code }} ({{ $currency->symbol }})
                          </option>
                          @endforeach
                        </select>
                      </div>
                    </div>


                    <div class="produc-type price-curr">
                      <label for="price" class="form-label">Price (currency per meter) </label>
                      <input type="text" class="form-control" id="price" placeholder="Price per meter" name="price">
                    </div>


                    <div class="produc-type discount">
                      <label for="discount" class="form-label">Discount (%)</label>
                      <div class="appearnc-arrow">
                        <select class="form-select" aria-label="Default select example" name="discount" id="discount">
                          <option value="">0</option>
                          @for ($i = 1; $i <= 100; $i++)
                          <option value="{{ $i }}">{{ $i }}</option>
                          @endfor
                        </select>
                      </div>
                    </div>
                  </div>
                </div>


                <div class="product-heeading">
                  <h6>Material location</h6>
                </div>
                <div class="product-information">
                  <div class="pr-inf">
                    <div class="produc-type">
                      <label for="specify_county" class="form-label" >Specify country</label>
                      <div class="appearnc-arrow">
                        <select class="form-select" id="specify_county" name="specify_county" required>
                          <option value="" selected>Select your country</option>
                          @foreach ($countryList as $item)
                          <option value="{{ $item }}">
                            {{ $item }}
                          </option>
                          @endforeach
                        </select>
                      </div>
                    </div>

                    <div class="produc-type">
                      <label for="city" class="form-label">City/Region </label>
                      <input type="text" class="form-control" id="city" name="city"
                        placeholder="Write in here city or region">
                    </div>
                  </div>
                </div>

                <div class="product-heeading">
                  <h6>Product Care</h6>
                </div>
                <div class="product-information">
                  <div class="pr-inf fw">
                    <div class="produc-type">
                      <label for="wash_dry_clean" class="form-label">Wash/Dry Clean</label>
                      <div class="appearnc-arrow">
                        <select class="form-select" aria-label="Default select example" id="wash_dry_clean" name="wash_dry_clean">
                          <option value="">Select washing or dry cleaning care</option>
                          @foreach(config('constant.WashDryClean') as $key => $type)
                            <option value="{{ $type }}">{{ $type }}</option>
                          @endforeach
                        </select>
                      </div>
                    </div>
                    <div class="produc-type">
                      <label for="tumble_dry" class="form-label">Tumble Dry</label>
                      <div class="appearnc-arrow">
                        <select class="form-select" aria-label="Default select example" id="tumble_dry" name="tumble_dry">
                          <option value="">Choose tumble dry options</option>
                          <option value="1">Yes</option>
                          <option value="0">No</option>
                        </select>
                      </div>
                    </div>

                    <div class="produc-type">
                      <label for="iron_temperature" class="form-label">Iron Temperature</label>
                      <div class="appearnc-arrow">
                        <select class="form-select" aria-label="Default select example" id="iron_temperature" name="iron_temperature">
                          <option value="">Select ironing temperature (e.g., Low, Medium, High)</option>
                          @foreach(config('constant.IronTemperature') as $key => $type)
                          <option value="{{ $type }}">{{ $type }}</option>
                          @endforeach
                        </select>
                      </div>
                    </div>

                    <div class="produc-type">
                      <label for="bleaching" class="form-label">Bleaching</label>
                      <div class="appearnc-arrow">
                        <select class="form-select" aria-label="Default select example" id="bleaching" name="bleaching">
                          <option value="">Specify if bleaching is allowed</option>
                          <option value="Yes">Yes</option>
                          <option value="No">No</option>
                        </select>
                      </div>
                    </div>

                    <div class="produc-type">
                      <label for="additional_cleaning_instructions" class="form-label">Additional Cleaning Instructions</label>
                        <input type="text" class="form-control" id="additional_cleaning_instructions" placeholder="Enter any additional care instructions" name="additional_cleaning_instructions">
                    </div>
                  </div>
                </div>


            </div>
            <div class="col-xl-6">
              <div class="product-heeading">
                <h6>Product images and VIdeo</h6>
              </div>
              <div class="product-information">
                <div class="upld-file">
                  <div class="dropzone dropzone-single  dz-clickable" data-toggle="dropzone" data-dropzone-url="http://">
                    <div class="dz-default dz-message">
                      <div class="image-doc">
                        <img src="{{ asset('img/frontend/image_photo.svg')}}" name='product_image_video' id='product_image_video' class="img-fluid" alt="image">
                        <div class="csv-file">
                          <p>Drag and drop a file or </p>
                          <a href="#">click to upload</a>

                          <span>File size should not exceed 2MB</span>
                        </div>
                      </div>

                      <input type="file" class="form-control" id="upload_file" name="upload_file[]" multiple accept=".jpeg,.jpg,.png,.mp4">


                    </div>
                  </div>
                </div>
                <div class="image-preview-container" id="image-preview-container"></div>
              </div>

              <div class="product-heeading">
                <div class="material-certificate">
                  <h6>Material Certification</h6><span class="material-limit error"></span>
                  <a href="javascript:void(0);" id="add-certificate-btn">
                    <span> Add Certificate </span>
                    <img src="{{ asset('img/frontend/squre-plus.svg')}}" class="img-fluid" alt="squre">
                  </a>
                </div>
              </div>

              <div class="product-information" id="certificate-container">
                <!-- Default Material Certification 1 -->
                <div class="certi-upload" id="certification-1">
                  <div class="upld-file">
                    <div class="dropzone dropzone-single dz-clickable" data-toggle="dropzone" data-dropzone-url="http://">
                      <div class="dz-default dz-message">
                        <div class="image-doc certificate_img">
                          <img src="{{ asset('img/frontend/image_photo.svg')}}" class="img-fluid" alt="image">
                        </div>
                        <input type="file" class="form-control certificateFile" id="certificate_file_1" name="certificate_file_1">
                      </div>
                    </div>
                  </div>

                  <div class="produc-type">
                    <label for="certificate_name_1" class="form-label">Material certification 1*</label>
                    <div class="appearnc-arrow">
                      <select class="form-select" aria-label="Default select example" id="certificate_name_1" name="certificate_name_1" required>
                        <option value="">Select composition</option>
                        @foreach(config('constant.MaterialCertification') as $key => $type)
                            <option value="{{ $type }}">{{ $type }}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                </div>
              </div>

              <div class="addmaterial-cancel">
                <a href="javascript:void(0)" id='formReset' role="button">Cancel</a>
                <button type="submit" class="material">Add Material</button>

              </div>

            </div>
           </div>
          </form>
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



<script>
  $(document).ready(function(){

    let fiberCount = 1;
    const maxFibers = 5;

    let certificationCount = 1;
    const maxCertifications = 3;

    $(document).on('input', '.fabric_per', function(){
        rangeSlider(this);
    });
    rangeSlider(".fabric_per");

    let imageCount = 0;
    let videoCount = 0;
    const maxImages = 3;
    const maxVideos = 1;

    $("#upload_file").on("change", function (event) {
    let files = event.target.files;
    let previewContainer = $("#image-preview-container");
    let hasShownImageLimitError = false;
    let hasShownVideoLimitError = false;
    
    // Track which files we're actually adding
    let filesToAdd = [];
    
    for (let i = 0; i < files.length; i++) {
        let file = files[i];
        let fileAccepted = false;
        
        // Check if file is an image
        if (file.type.match('image.*')) {
            if (imageCount >= maxImages) {
                if (!hasShownImageLimitError) {
                    toastr.error(`You can upload maximum ${maxImages} images.`);
                    hasShownImageLimitError = true;
                }
                continue;
            }
            
            if (!["image/jpeg", "image/jpg", "image/png"].includes(file.type)) {
                toastr.error("Only JPEG, JPG, and PNG files are allowed for images.");
                continue;
            }

            if (file.size > 20 * 1024 * 1024) {
                toastr.error("Image size should not exceed 20MB.");
                continue;
            }
            
            imageCount++;
            fileAccepted = true;
        } 
        // Check if file is a video
        else if (file.type.match('video.*')) {
            if (videoCount >= maxVideos) {
                if (!hasShownVideoLimitError) {
                    toastr.error(`You can upload maximum ${maxVideos} video.`);
                    hasShownVideoLimitError = true;
                }
                continue;
            }
            
            if (!["video/mp4", "video/quicktime", "video/x-msvideo"].includes(file.type)) {
                toastr.error("Only MP4, MOV, and AVI files are allowed for videos.");
                continue;
            }

            if (file.size > 50 * 1024 * 1024) {
                toastr.error("Video size should not exceed 50MB.");
                continue;
            }
            
            videoCount++;
            fileAccepted = true;
        } else {
            toastr.error("Only image and video files are allowed.");
            continue;
        }

        if (fileAccepted) {
            filesToAdd.push(file);
        }
    }
    filesToAdd.forEach(file => {
        let reader = new FileReader();
        reader.onload = function (e) {
            let previewElement;
            
            if (file.type.match('image.*')) {
                previewElement = `
                    <div class="image-preview">
                        <img src="${e.target.result}" alt="Preview">
                        <button class="remove-btn" data-type="image">X</button>
                    </div>
                `;
            } else {
                previewElement = `
                    <div class="video-preview">
                        <video controls>
                            <source src="${e.target.result}" type="${file.type}">
                            Your browser does not support the video tag.
                        </video>
                        <button class="remove-btn" data-type="video">X</button>
                    </div>
                `;
            }
            
            previewContainer.append(previewElement);
        };
        reader.readAsDataURL(file);
    });

    // Only reset if no files were accepted at all
    if (filesToAdd.length === 0) {
        $(this).val('');
    }
    // Don't clear the input if files were accepted - remove the else block
});
    // Handle remove button clicks
    $(document).on('click', '.remove-btn', function() {
    let type = $(this).data('type');
    if (type === 'image') {
        imageCount = Math.max(0, imageCount - 1);
    } else if (type === 'video') {
        videoCount = Math.max(0, videoCount - 1);
    }
    $(this).parent().remove();
});
    $(document).on("click", ".remove-btn", function () {
        $(this).parent().remove();
    });

    $(document).on('change', '.certificateFile', function (e) {
        let file = e.target.files[0];
        let reader = new FileReader();
        if (file) {
            reader.onload = function (event) {
                var imageUrl = event.target.result;
                $(e.target).closest('.dz-message').find('.certificate_img img').attr('src', imageUrl);
            };
            reader.readAsDataURL(file);
        }
    });

    $("#addProduct").validate({
        rules: {
            product_type: { required: true },
            pc_id: {
                required: true,
               // pattern: /^[A-Z]{2}-\d{3}-\d{4}-\d{2}-\d{4}$/
            },
            fabric_name: { required: true },
            // fiber_1: { required: true },
            fabric_percentage_1: { required: true, min: 1 },
            description: { required: true },
            material_type: { required: true },
            fabric_type: { required: true },
            fabric_formation: { required: true },
            fabric_pattern: { required: true },
            upload_file:{required:true},
            certificate_name_1:{required:true},
            weight: {
                required: true,
                number: true
            },
            width: {
                required: true,
                number: true
            },
            stretch: { required: true },
            colour: { required: true },
            dyed: { required: true },
            specify_county: { required: true },
            use_of_fabrics: { required: true },
            currency: { required: true },
            minimum_order_quantity: {
                required: true,
                number: true
            },
            stock_quantity: {
                required: true,
                number: true
            },
            price: {
                required: true,
                number: true
            },
            wash_dry_clean: { required: true },
            tumble_dry: { required: true },
            iron_temperature: { required: true },
            bleaching: { required: true }
        },
        messages: {
            product_type: { required: "Please select product type." },
            pc_id: {
                required: "Please enter PC ID.",
            },
            fabric_name: { required: "Please enter fabric name." },
            description: { required: "Please enter product description." },
            material_type: { required: "Please select material type." },
            fabric_type: { required: "Please select fabric type." },
            //fiber_1: { required: "Please select a fabric type." },
            fabric_percentage_1: { required: "Percentage is required.", min: "Percentage must be greater than 0%" },
            fabric_formation: { required: "Please select fabric formation." },
            fabric_pattern: { required: "Please select fabric pattern." },
            currency:{ required: "Please select currency." },
            upload_file:{required:'Please upload product image'},
            certificate_name_1:{required:'Please select material certificate'},
            weight: {
                required: "Please enter weight.",
                number: "Please enter a valid number for weight."
            },
            width: {
                required: "Please enter width.",
                number: "Please enter a valid number for width."
            },
            stretch: { required: "Please select stretch option." },
            colour: { required: "Please select colour." },
            dyed: { required: "Please select dyed/non-dyed option." },
            specify_county: { required: "Please select country of origin." },
            use_of_fabrics: { required: "Please select use of fabrics." },
            minimum_order_quantity: {
                required: "Please enter minimum order quantity.",
                number: "Please enter a valid number for minimum order quantity."
            },
            stock_quantity: {
                required: "Please enter stock quantity.",
                number: "Please enter a valid number for stock quantity."
            },
            price: {
                required: "Please enter price.",
                number: "Please enter a valid number for price."
            },
            wash_dry_clean: { required: "Please select wash/dry clean option." },
            tumble_dry: { required: "Please select tumble dry option." },
            iron_temperature: { required: "Please select iron temperature." },
            bleaching: { required: "Please select bleaching option." }
        },
        errorPlacement: function(error, element) {
            var closestWrapper = element.closest(".appearnc-arrow");
            if (closestWrapper.length) {
                error.insertAfter(closestWrapper);
            } else {
                error.insertAfter(element);
            }
        }
    });

    // Handle form submission via AJAX
    $("#addProduct").on("submit", function (e) {
        e.preventDefault();
        if ($(this).valid()) {
            var produvtData = new FormData(this);

            $.ajax({
                    url: "{{ route('frontend.supplier.storeProduct') }}",
                    type: "POST",
                    data: produvtData,
                    contentType: false,
                    processData: false,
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
                        if (response.success === true || response.success === "true") {
                            toastr.success(response.message,'Success');
                            $('#addProduct').trigger('reset');
                            $('#image-preview-container').empty();
                            $(".fiber-section").not(":first").remove();
                            $('.certi-upload').not(":first").remove();
                            $("#add-fiber-btn").show();
                            fiberCount = 1;
                            certificationCount=1;
                        } else {
                            toastr.error(response.message);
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

    $('#formReset').click(function(){
        $('#addProduct').trigger('reset');
        $('#image-preview-container').empty();
        $(".fiber-section").not(":first").remove();
        $('.certi-upload').not(":first").remove();
        $("#add-fiber-btn").show();
        fiberCount = 1;
        certificationCount=1;
    });


    // Add fiber functionality
    $("#add-fiber-btn").on("click", function () {
        if (fiberCount >= maxFibers) {
            alert("You can only add up to 5 fibers.");
            return;
        }

        fiberCount++;

        let fiberContainer = $("#fiber-container");
        let newFiber = $(`
        <div class="produc-type fiber-section">
            <div class="mb-2">
                <label class="form-label">Fibre ${fiberCount}</label>
                <div class="remove-btn-class">
                <div class="appearnc-arrow">
                    <select class="form-select" name="fiber_${fiberCount}" id="fiber_${fiberCount}" aria-label="Default select example">
                        <option value="">Select composition</option>
                        @foreach(config('constant.Fibers') as $key => $type)
                        <option value="{{ $type }}">{{ $type }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="button" class="remove-fiber-btn">
                    <img src="/img/frontend/image-trah-x.svg" class="img-fluid" alt="trash">
                </button>
                </div>
            </div>

            <div class="mb-2">
                <div class="data-fabric-percntage">
                  <label>Fabric percentage</label>
                </div>
                <div class="fab-slider-percn">
                  <div class="slider-container">
                    <div class="slider-wrapper">
                      <span class="slider-value" style="left: calc(40% - 2px);">40%</span>
                      <input type="range" min="0" max="100" value="40" name="fabric_percentage_${fiberCount}"
                        id="fabric_percentage_${fiberCount}"
                        style="background: linear-gradient(to right, rgb(67, 56, 202) 40%, rgb(231, 229, 228) 40%);" class="fabric_per">
                      <span class="slider-min">0%</span>
                      <span class="slider-max">100%</span>

                    </div>
                  </div>
                  <div class="fabric-valueprint"><input type="text" class="fabric-input"></div>
                </div>
            </div>
        </div>
        `);

        fiberContainer.append(newFiber);

        //$(`#fiber_${fiberCount}`).rules("add", { required: true, messages: { required: "Please select a fabric type." } });
        //$(`#fabric_percentage_${fiberCount}`).rules("add", { required: true, min: 1, messages: { required: "Percentage is required.", min: "Percentage must be greater than 0%" } });

        if(fiberCount==5){
            $(this).hide();
        }
    });


    $(document).on("input", ".fabric_per", function () {
        let percentage = $(this).val() + "%";

        let sliderWrapper = $(this).closest(".slider-wrapper"); // Get the closest slider wrapper
        let inputBox = sliderWrapper.closest(".fab-slider-percn").find(".fabric-valueprint input"); // Find the relevant input

        // Update both the floating percentage label and the input box
        sliderWrapper.find(".slider-value").text(percentage);
        inputBox.val(percentage);

        // Update slider background gradient
        $(this).css("background", `linear-gradient(to right, rgb(67, 56, 202) ${$(this).val()}%, rgb(231, 229, 228) ${$(this).val()}%)`);
    });

    // Remove fiber functionality
    $(document).on("click", ".remove-fiber-btn", function () {
        $(this).closest(".fiber-section").remove();
        $("#add-fiber-btn").show();
        fiberCount--;
    });


    // Event listener for adding certifications
    $("#add-certificate-btn").on("click", function () {
        if (certificationCount >= maxCertifications) {
            $('.material-limit').text('You can only add up to 3 certifications.');
            return;
        }
        certificationCount++;

        const certificateContainer = $("#certificate-container");
        const newCertificate = $(`
            <div class="certi-upload" id="certification-${certificationCount}">
                <div class="upld-file">
                    <div class="dropzone dropzone-single dz-clickable" data-toggle="dropzone" data-dropzone-url="http://">
                        <div class="dz-default dz-message">
                            <div class="image-doc certificate_img">
                                <img src="{{ asset('img/frontend/image_photo.svg')}}" class="img-fluid" alt="image">
                            </div>
                            <input type="file" class="form-control certificateFile" placeholder="John Doe" id="certificate_file_${certificationCount}" name="certificate_file_${certificationCount}">
                        </div>
                    </div>
                </div>

                <div class="produc-type">
                    <label class="form-label">Material certification ${certificationCount} (optional)</label>
                    <div class="optio-sec">
                        <div class="appearnc-arrow w-100">
                            <select class="form-select" aria-label="Default select example" id="certificate_name_${certificationCount}" name="certificate_name_${certificationCount}">
                                <option value="">Select composition</option>
                                @foreach(config('constant.MaterialCertification') as $key => $type)
                                <option value="{{ $type }}">{{ $type }}</option>
                                @endforeach
                            </select>
                        </div>
                        <img src="{{ asset('img/frontend/image-trah-x.svg')}}" class="img-fluid remove-certification-btn" alt="trash">
                    </div>
                </div>
            </div>
        `);

        certificateContainer.append(newCertificate);
        //$(`#certificate_name_${certificationCount}`).rules("add", { required: true, messages: { required: `Please select a material ${certificationCount} certification.` } });
    });

    // Remove certification functionality
    $(document).on("click", ".remove-certification-btn", function () {


        $(this).closest(".certi-upload").remove();
        certificationCount--;

       if(certificationCount < 3){
        $('.material-limit').text('');
       }

        // Optional: Renumber certifications after removal
        $("#certificate-container .certi-upload").each(function (index) {
            $(this).find(".form-label").text(`Material certification ${index + 1}${index > 0 ? " (optional)" : "*"}`);
        });
    });


    function rangeSlider(slider) {
        let percentage = $(slider).val();
        let tooltip = $(slider).prev('.slider-value');

        tooltip.text(percentage + "%");
        let newLeft = (percentage / 100) * $(slider).width() - (tooltip.width() / 2);
        tooltip.css("left", `${newLeft}px`);
        $(slider).css("background", `linear-gradient(to right, rgb(67 56 202) ${percentage}%, #E7E5E4 ${percentage}%)`);
    }

});
</script>


@endsection
