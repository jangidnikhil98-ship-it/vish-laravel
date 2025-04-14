@extends('frontend.layouts.app')
@section('content')

@php
$fabricTypes = \App\Models\Products::pluck('fabric_type');
@endphp
<style>
  .dropzone-area {
    border: 2px dashed #ccc;
    padding: 20px;
    text-align: center;
    cursor: pointer;
    position: relative;
  }

  .hidden-file-input {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
  }
</style>

<section class="dashboard dashboardpage">
  <div class="container-fluid px-3 px-xl-4">
    <div class="product-searchpage">
      @include('frontend.includes.sidebar')
      <div class="right-products pt-4 pt-xl-5">
        <div class="stocklist-tabing">
          <div class="user-listtabing">
            <ul class="nav nav-tabs" id="myTab" role="tablist">
              <li class="nav-item" role="presentation">
                <button class="nav-link active ignore-request" id="stocklist-guidelines" data-bs-toggle="tab"
                  data-bs-target="#one" type="button" role="tab" aria-controls="one"
                  aria-selected="true"><span>Stocklist Guidelines</span></button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link ignore-request" id="media-library-tab" data-bs-toggle="tab"
                  data-bs-target="#two" type="button" role="tab" aria-controls="two" aria-selected="false"><span>Media
                    library</span></button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link" id="manage-stocklist" data-bs-toggle="tab" data-bs-target="#contact"
                  type="button" role="tab" aria-controls="contact" aria-selected="false"><span>Manage
                    stocklist</span></button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link" id="published-stocklist" data-bs-toggle="tab" data-bs-target="#contact4"
                  type="button" role="tab" aria-controls="contact4" aria-selected="false"><span>Published
                    Stocklist</span></button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link" id="marketplace-preview" data-bs-toggle="tab"
                  data-bs-target="#marketplacePreview" type="button" role="tab" aria-controls="marketplacePreview"
                  aria-selected="false"><span>Marketplace Preview</span></button>
              </li>
            </ul>
          </div>
          <div class="tab-content mb-4" id="myTabContent">
            <div class="tab-pane fade active show" id="one" role="tabpanel" aria-labelledby="stocklist-guidelines">
              <div class="stocklist-guidline-jour">
                <h2>Stocklist GUidlines</h2>
                <p>Easily add materials to your stocklist manually or by uploading a template.</p>
              </div>
              <div class="stocklist-box">

                <div class="row g-4 mb-4">
                  <div class="col-lg-6 col-xl-4">
                    <div class="stocklist-temple">
                      <div class="dow-lp">
                        <h2>Step 1: Download the stocklist Template</h2>
                        <p>Download the stocklist template to get started. This template will help you organize your
                          materials
                          and ensure all required information is included.</p>
                      </div>
                      <div class="info_dropdown_main">
                        <button class="showToggle">Download Template <img
                            src="{{ asset('img/frontend/book-download.svg')}}" class="img-fluid"
                            alt="download"></button>
                        <div class="info_dropdown" style="display: none;">
                          <ul>
                            <li><a href="{{ asset('csv/content management template - fabric.xlsx') }}" download>Fabric
                                Template</a></li>
                            <li><a href="{{ asset('csv/content management template - yarn.xlsx') }}" download>Yarn
                                Template</a></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="col-lg-6 col-xl-4">
                    <div class="stocklist-temple">
                      <div class="dow-lp">
                        <h2>Step 2: Complete the stocklist Template</h2>
                        <p>Open the downloaded template and fill in the details for each material, including SKU,
                          composition,
                          fabric colour, weight, and more. Save your changes before proceeding.</p>
                      </div>

                    </div>
                  </div>


                  <div class="col-lg-6 col-xl-4 stocklistDataDiv">
                    <div class="stocklist-drag">
                      <h2>Step 3: Drag and drop complete stocklist</h2>
                      <p>Once you've filled in the template, upload the file here to add your materials to create a stocklist.</p>

                      <div id="dropzoneArea" class="dropzone-area">
                        <div class="image-doc">
                          <img src="{{ asset('img/frontend/cloud-up.svg') }}" class="img-fluid" alt="upload">
                          <div class="csv-file">
                            <p>Drag & drop your file here or click to select</p>
                            <span>.csv .xlsx</span>
                          </div>
                        </div>
                        <input type="file" id="csvFileInput" name="file" class="hidden-file-input">
                      </div>

                      <button type="button" id="uploadBtn" class="buttonUpload">Upload</button>
                    </div>
                  </div>




                  <div class="col-lg-6 col-xl-4">
                    <div class="stocklist-temple media-n">
                      <div class="dow-lp">
                        <h2>Step 4: Add Pictures for Each SKU</h2>
                        <p>For a complete stocklist, add pictures for each SKU. This will help you and others easily
                          identify
                          the materials. You can start by adding images into a Media Library</p>
                      </div>
                      <button id="media-library-btn">Media Library <img
                          src="{{ asset('img/frontend/media-gallery.svg')}}" class="img-fluid" alt="download"></button>
                    </div>
                  </div>

                  <div class="col-lg-6 col-xl-4">
                    <div class="stocklist-temple mna-stockllist">
                      <div class="dow-lp">
                        <h2>Step 5: Review and manage your stocklist</h2>
                        <p>Review the materials you've added to your stocklist. Ensure all information is correct before
                          publishing.</p>
                      </div>
                      <button id="manage-stocklist-btn">Manage Stocklist <img
                          src="{{ asset('img/frontend/edit-circle.svg')}}" class="img-fluid" alt="download"></button>

                    </div>
                  </div>

                  <div class="col-lg-6 col-xl-4">
                    <div class="stocklist-temple mna-publish">
                      <div class="dow-lp">
                        <h2>Step 6: Publish stocklist </h2>
                        <p>It is important to keep track of our stock levels via the PC platform at all times to update
                          or
                          your
                          company records and vice versa. We need your stocklist and levels updated daily if there are
                          daily
                          movements at your end. </p>
                      </div>
                      <button id="publishStockListBtn">Publish <img src="{{ asset('img/frontend/checkboximg.svg')}}" class="img-fluid"
                          alt="download"></button>

                    </div>
                  </div>


                </div>
                <div class="row g-4">
                  <div class="col-md-12 col-lg-6">
                    <div class="previe-market-track">
                      <div class="track-lp">
                        <h2>Step 7: Preview marketplace </h2>
                        <p>It is important to keep track of our stock levels via the PC platform at all times to update
                          or
                          your
                          company records and vice versa. We need your stocklist and levels updated daily if there are
                          daily
                          movements at your end. </p>
                      </div>
                      <button id="previewMarketplaceBtn">Preview marketplace <img src="{{ asset('img/frontend/eye.svg')}}" class="img-fluid"
                          alt="download"></button>
                    </div>
                  </div>
                  <div class="col-md-12 col-lg-6">
                    <div class="previe-market-track">
                      <div class="track-lp">
                        <h2>Step 8: Maintenance of stock levels </h2>
                        <p>It is important to keep track of our stock levels via the PC platform at all times to update
                          or
                          your
                          company records and vice versa. We need your stocklist and levels updated daily if there are
                          daily
                          movements at your end. &ZeroWidthSpace; </p>
                      </div>
                      <div class="lca-btn">
                        <button class="stck" id="downloadLiveStocklist">Download live Stocklist</button>
                        <button class="lca">Download LCA</button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="tab-pane fade" id="two" role="tabpanel" aria-labelledby="media-library-tab">
              <div class="stocklist-guidline-jour">
                <div class="me-lb">
                  <h2>Media Library</h2>
                  <div class="dropzone dropzone-single dz-clickable" data-toggle="dropzone" data-dropzone-url="http://">
                    <div class="dz-default dz-message">
                      <a href="javascript:void(0)">
                        <img src="{{ asset('img/frontend/circle-plus.svg') }}" alt="plus" class="img-fluid">
                        Add media
                      </a>
                      <input type="file" class="form-control" id="mediaInput" name="images[]" accept="image/*,video/*"
                        multiple>

                    </div>
                  </div>


                </div>
                <p>Be sustainable by using our premium, verified circular materials, sold at a low-cost.</p>
              </div>


              @foreach ($groupedMedia as $date => $mediaItems)
              @if($mediaItems->isNotEmpty())
              <div class="upd-date">
                <p>{{ $date }}</p>
              </div>
              <div class="filtring-dategallery">
                @foreach ($mediaItems as $item)
                @if($item)
                @php
                $fileExtension = pathinfo($item->image, PATHINFO_EXTENSION);
                @endphp

                @if(in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif']))
                <div class="gallery-box gallery-box-subtitle" data-id="{{ $item->id }}">
                  <img src="{{ asset('storage/productMediaLibrary/' . $item->image) }}" class="img-fluid" alt="product">
                  <p class="image_name">{{ substr($item->image_name ?? '', 0, 10) }}</p>
                  <a href="javascript:void(0)" class="delete-media" data-id="{{ $item->id }}"><i class="fa-solid fa-trash"></i></a>
                </div>
                @elseif($fileExtension === 'mp4')
                <div class="gallery-box gallery-box-subtitle" data-id="{{ $item->id }}">
                  <video controls width="100%">
                    <source src="{{ asset('storage/productMediaLibrary/' . $item->image) }}" type="video/mp4">
                    Your browser does not support the video tag.
                  </video>
                  <p class="image_name">{{ substr($item->image_name ?? '', 0, 10) }}</p>
                  <a href="javascript:void(0)" class="delete-media" data-id="{{ $item->id }}"><i class="fa-solid fa-trash"></i></a>
                </div>
                @endif
                @endif
                @endforeach
              </div>
              @endif
              @endforeach
            </div>
            <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="manage-stocklist">
              <div class="upload-stocktemp">
                <div class="stocklist-guidline-jour">
                  <h2>Stocklist GUidlines</h2>
                  <p>Easily add materials to your stocklist manually or by uploading a template.</p>
                </div>
                <div class="publ-stocklist">
                  <div href="javascript:void(0)" class=" down-tem info_dropdown_main">
                    <a class="showToggle down-tem">Download Template <img
                        src="{{ asset('img/frontend/book-download.svg')}}" class="img-fluid" alt="download"></a>
                    <div class="info_dropdown" style="display: none;">
                      <ul>
                        <li><a href="{{ asset('csv/content management template - fabric.xlsx') }}" download>Fabric
                            Template</a></li>
                        <li><a href="{{ asset('csv/content management template - yarn.xlsx') }}" download>Yarn
                            Template</a></li>
                      </ul>
                    </div>
                  </div>
                  <a href="javascript:void(0)" class="pub-stock publishStockListBtnn">Publish Stocklist <img
                      src="{{ asset('img/frontend/book-2.svg')}}" class="img-fluid" alt="book"></a>
                </div>
              </div>
              <div class="filter-funclity-fabric">
                <div class="filter-dataid fabcdt-filter">
                  <img src="{{ asset('img/frontend/filter-vector.svg')}}" class="img-fluid" alt="filter">
                  <h6>Filter</h6>
                </div>
                <div class="produc-type">
                  <input type="text" class="form-control idInput" id="pcId" placeholder="PC ID #" autocomplete="off">
                </div>
                <div class="produc-type">
                  <input type="text" class="form-control idInput" id="skuId" placeholder="SKU #">
                </div>


                <div class="produc-type appearnc-arrow">
                  <select class="form-select" id="fabricType" aria-label="Default select example">
                    <option value="" selected>Fabric type</option>
                    @foreach(config('constant.FabricType') as $fabricType)
                    <option value="{{ $fabricType }}">{{ $fabricType }}</option>
                    @endforeach
                  </select>

                </div>
                <div class="produc-type">
                  <div class="appearnc-arrow">
                    <select class="form-select" id="fabricColor" aria-label="Default select example">
                      <option value="" selected>Fabric colour</option>
                      @foreach(config('constant.Colours') as $fabricColor)
                      <option value="{{ $fabricColor }}">{{ $fabricColor }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
                <div class="produc-type appearnc-arrow">
                  <select class="form-select" id="statusSelect" aria-label="Default select example">
                    <option value="" selected>Status</option>
                    @foreach(config('constant.Status') as $status)
                    <option value="{{ $status }}">{{ $status }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="me-lb">
                  <div class="dropzone dropzone-single  dz-clickable" data-toggle="dropzone"
                    data-dropzone-url="http://">
                    <div class="dz-default dz-message">
                      <a href="{{ route('frontend.supplier.addProduct') }}"><img
                          src="{{ asset('img/frontend/circle-plus.svg')}}" alt="plus" class="img-fluid">Add product</a>

                    </div>
                  </div>
                </div>
              </div>
              <div class="uploaderror-message">
                <!-- <div class="upload-excel">
                                        <div class="upload-eexcelfile">
                                        <div class="lp-excel">
                                            <img src="{{ asset('img/frontend/excel-img.svg')}}" class="excel" alt="excel">
                                        </div>
                                        <div class="mb-error">
                                            <h6>procurecircular_stocklist_template(1).csv</h6>
                                            <p>15 MB</p>
                                        </div>
                                        </div>
                                        <div class="re-uploadstck">
                                        <a href="#">Re-Upload stocklist <img src="{{ asset('img/frontend/img-fileupload.svg')}}" class="img-fluid" alt="file"></a>
                                        </div>
                                    </div> -->
                <div class="mangestocklist-table">
                  <div class="table-responsive d-none d-xl-block">
                    <table>
                      <thead>
                        <tr>
                          <th>
                            <div class="materialcheck-box"> <input class="form-check-input" type="checkbox" value=""
                                id="flexCheckDefault"> </div>
                          </th>
                          <th>Fabric Name</th>
                          <th>SKU #</th>
                          <th>Fabric Type</th>
                          <th>Fabric Colour</th>
                          <th>QTY</th>
                          <th>Unit Price</th>
                          <th>Status</th>
                          <th>PC ID #</th>
                          <th></th>
                        </tr>
                      </thead>
                      <tbody id="manageStocklistTab">
                        @if ($productStocklist->count() > 0)
                        @foreach ($productStocklist as $productStocklistData)
                        <tr>
                          <td>
                            <div class="materialcheck-box"> <input class="form-check-input" type="checkbox" value=""
                                id="flexCheckDefault"> </div>
                          </td>
                          <td>
                            <div class="cluine-bru">
                              <a data-bs-toggle="modal" href="#productImageToggle" role="button"><img
                                  src="{{ asset('img/frontend/image_photo.svg')}}" class="img-fluid" alt="image"></a>
                              <h6>{{$productStocklistData->fabric_name}} </h6>
                            </div>
                          </td>
                          <td>{{$productStocklistData->sku}}</td>
                          <td>{{$productStocklistData->fabric_type}}</td>
                          <td>{{$productStocklistData->colour}}</td>
                          <td>
                            <div class="fabric-typevalue"> <input type="number"
                                class="form-control-plaintext stockQuantityInput"
                                value="{{$productStocklistData->stock_quantity}}"
                                data-product-id="{{$productStocklistData->id}}"> </div>
                          </td>
                          <td>{{get_currency_symbol($productStocklistData->currency)}} {{$productStocklistData->trade_price}}</td>
                          <td>
                            @switch($productStocklistData->status)
                            @case('WAITING FOR APPROVAL')
                            <div class="approval-btn">
                              <button>{{$productStocklistData->status}}</button>
                            </div>
                            @break

                            @case('APPROVED')
                            <div class="adminapproval-btn">
                              <button>{{$productStocklistData->status}}</button>
                            </div>
                            @break

                            @case('DECLINED')
                            <div class="declined-btn">
                              <button>{{$productStocklistData->status}}</button>
                            </div>
                            @break

                            @case('VERIFIED')
                            <div class="Verifed-btn">
                              <button><img src="{{ asset('img/frontend/proc-tag.svg')}}" class="img-fluid" alt="proc-tag"> {{$productStocklistData->status}}</button>
                            </div>
                            @break

                            @default
                            <div class="unknown-status">
                              <button>{{$productStocklistData->status}}</button>
                            </div>
                            @endswitch
                          </td>
                          <td>{{$productStocklistData->pc_id}}</td>
                          <td class="actions-menu">
                            <span><img src="{{ asset('img/frontend/stock-dot.svg')}}" class="img-fluid"
                                alt="stock"></span>
                            <div class="actions-dropdown">
                              <a href="javascript:void(0);"> <img src="{{ asset('img/frontend/qty-edit.svg')}}" class=""
                                  alt="qty"> <span>
                                  Edit QTY </span></a>
                              <a href="javascript:void(0);" class="out-stock-btn"
                                data-product-id="{{$productStocklistData->id}}"> <img
                                  src="{{ asset('img/frontend/out-stock.svg')}}" class="" alt="qty">
                                <span> Out of Stock
                                </span></a>
                              <a href="#productImageUpload" data-bs-toggle="modal" role="button"> <img
                                  src="{{ asset('img/frontend/delete.svg')}}" class="" alt="qty"> <span> Delete SKU
                                </span></a>
                            </div>
                          </td>
                        </tr>
                        @endforeach
                        @endif
                      </tbody>
                    </table>
                  </div>

                  {{-- Mobile responsive View --}}
                  <div class="mangestocklist-tb-div d-block d-xl-none" id="manageStocklistTabMobile">
                      @if ($productStocklist->count() > 0)
                      @foreach ($productStocklist as $productStocklistData)
                      <div class="mltb-div">
                        <div class="mltb-one">
                          <div class="cluine-bru">
                            <a data-bs-toggle="modal" href="#productImageToggle" role="button"><img src="{{ asset('img/frontend/image_photo.svg')}}"
                                class="img-fluid" alt="image"></a>
                            <div class="mltb-content">
                              <h2>{{$productStocklistData->fabric_name}}</h2>
                              <p><strong>SKU #</strong><span>{{$productStocklistData->sku}}</span></p>
                              <p><strong>PC ID #</strong><span>{{$productStocklistData->pc_id}}</span></p>
                            </div>
                          </div>
                          @switch($productStocklistData->status)
                          @case('WAITING FOR APPROVAL')
                          <div class="approval-btn">
                            <button>{{$productStocklistData->status}}</button>
                          </div>
                          @break

                          @case('APPROVED')
                          <div class="adminapproval-btn">
                            <button>{{$productStocklistData->status}}</button>
                          </div>
                          @break

                          @case('DECLINED')
                          <div class="declined-btn">
                            <button>{{$productStocklistData->status}}</button>
                          </div>
                          @break

                          @case('VERIFIED')
                          <div class="Verifed-btn">
                            <button><img src="{{ asset('img/frontend/proc-tag.svg')}}" class="img-fluid" alt="proc-tag">
                              {{$productStocklistData->status}}</button>
                          </div>
                          @break

                          @default
                          <div class="unknown-status">
                            <button>{{$productStocklistData->status}}</button>
                          </div>
                          @endswitch
                        </div>
                        <hr>
                        <div class="mltb-two">
                          <ul>
                            <li>
                              <strong>Fabric type</strong>
                              <span>{{$productStocklistData->fabric_type}}</span>
                            </li>
                            <li>
                              <strong>Fabric colour</strong>
                              <span>{{$productStocklistData->colour}}</span>
                            </li>
                            <li>
                              <strong>Unit price</strong>
                              <span>{{ $productStocklistData->trade_price ? get_currency_symbol($productStocklistData->currency) : '' }}
                              {{ $productStocklistData->trade_price ?? 'N/A' }}</span>
                            </li>
                            <li>
                              <strong>QTY</strong>
                              <span><div class="fabric-typevalue"> <input type="number" class="form-control-plaintext stockQuantityInput"
                                  value="{{$productStocklistData->stock_quantity}}" data-product-id="{{$productStocklistData->id}}"> </div></span>
                            </li>
                          </ul>
                        </div>
                      </div>
                      @endforeach
                      @endif
                    </div>



                  <div class="pabenation-nexting order-pagenation pagination">
                    <div class="previous-page">
                      <ul class="previousButton">
                        <!-- Previous page link will be dynamically added here -->
                      </ul>
                    </div>
                    <div class="previous-page list-user-data">
                      <ul class="paginationLinks">
                        <!-- Dynamic pagination links will be added here -->
                      </ul>
                    </div>
                    <div class="previous-page">
                      <ul class="nextButton">
                        <!-- Next page link will be dynamically added here -->
                      </ul>
                    </div>
                  </div>

                </div>


              </div>
              <div>

              </div>


            </div>
            <div class="tab-pane fade" id="contact4" role="tabpanel" aria-labelledby="published-stocklist">
              <div class="upload-stocktemp">
                <div class="stocklist-guidline-jour">
                  <h2>Published Stocklist</h2>
                  <p>Easily add materials to your stocklist manually or by uploading a template.</p>
                </div>

              </div>

              <div class="filter-funclity-fabric">
                <div class="filter-dataid filter-fabric-suppp">
                  <img src="{{ asset('img/frontend/filter-vector.svg')}}" class="img-fluid" alt="filter">
                  <h6>Filter</h6>
                </div>
                <div class="produc-type">
                  <input type="text" class="form-control idInput" id="pcIdPublished" placeholder="PC ID #"
                    autocomplete="off">
                </div>
                <div class="produc-type">
                  <input type="text" class="form-control idInput" id="skuIdPublished" placeholder="SKU #">
                </div>


                <div class="produc-type appearnc-arrow">
                  <select class="form-select" id="fabricTypePublished" aria-label="Default select example">
                    <option value="" selected>Fabric type</option>
                    @foreach(config('constant.FabricType') as $fabricType)
                    <option value="{{ $fabricType }}">{{ $fabricType }}</option>
                    @endforeach
                  </select>

                </div>
                <div class="produc-type">
                  <div class="appearnc-arrow">
                    <select class="form-select" id="fabricColorPublished" aria-label="Default select example">
                      <option value="" selected>Fabric colour</option>
                      @foreach(config('constant.Colours') as $fabricColor)
                      <option value="{{ $fabricColor }}">{{ $fabricColor }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
                <div class="produc-type appearnc-arrow">
                  <select class="form-select" id="statusSelectPublished" aria-label="Default select example">
                    <option value="" selected>Status</option>
                    @foreach(config('constant.Status') as $status)
                    <option value="{{ $status }}">{{ $status }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="me-lb">
                  <div class="dropzone dropzone-single  dz-clickable" data-toggle="dropzone"
                    data-dropzone-url="http://">
                    <div class="dz-default dz-message">
                      <a href="{{ route('frontend.supplier.addProduct') }}"><img src="{{ asset('img/frontend/circle-plus.svg')}}" alt="plus"
                          class="img-fluid">Add product</a>

                    </div>
                  </div>
                </div>
              </div>
              <div class="uploaderror-message">
                <!-- <div class="upload-excel">
                                        <div class="upload-eexcelfile">
                                        <div class="lp-excel">
                                            <img src="{{ asset('img/frontend/excel-img.svg')}}" class="excel" alt="excel">
                                        </div>
                                        <div class="mb-error">
                                            <h6>procurecircular_stocklist_template(1).csv</h6>
                                            <p>15 MB</p>
                                        </div>
                                        </div>
                                        <div class="re-uploadstck">
                                        <a href="#">Re-Upload stocklist <img src="{{ asset('img/frontend/img-fileupload.svg')}}" class="img-fluid" alt="file"></a>
                                        </div>
                                    </div> -->
                <div class="mangestocklist-table">
                  <div class="table-responsive d-none d-xl-block">
                    <table>
                      <thead>
                        <tr>
                          <th>
                            <div class="materialcheck-box"> <input class="form-check-input" type="checkbox" value=""
                                id="flexCheckDefault"> </div>
                          </th>
                          <th>Fabric Name</th>
                          <th>SKU #</th>
                          <th>Fabric Type</th>
                          <th>Fabric Colour</th>
                          <th>QTY</th>
                          <th>Unit Price</th>
                          <th>Status</th>
                          <th>PC ID #</th>
                          <th></th>
                        </tr>
                      </thead>
                      <tbody id="publishedStocklist">
                        @if ($productStocklist->count() > 0)
                        @foreach ($productStocklist as $productStocklistData)
                        <tr>
                          <td>
                            <div class="materialcheck-box"> <input class="form-check-input" type="checkbox" value=""
                                id="flexCheckDefault"> </div>
                          </td>
                          <td>
                            <div class="cluine-bru">
                              <a data-bs-toggle="modal" href="#productImageToggle" role="button"><img
                                  src="{{ asset('img/frontend/image_photo.svg')}}" class="img-fluid productImageimg" alt="image"></a>
                              <h6>{{$productStocklistData->material_type}} </h6>
                            </div>
                          </td>
                          <td>{{$productStocklistData->sku}}</td>
                          <td>{{$productStocklistData->fabric_type}}</td>
                          <td>{{$productStocklistData->colour}}</td>
                          <td>
                            <div class="fabric-typevalue"> <input type="number" class="form-control-plaintext"
                                readonly="" value="{{$productStocklistData->stock_quantity}}"
                                data-product-id="{{$productStocklistData->id}}"> </div>
                          </td>
                          <td>£{{$productStocklistData->trade_price}}</td>
                          <td>
                            @switch($productStocklistData->status)
                            @case('WAITING FOR APPROVAL')
                            <div class="approval-btn">
                              <button>{{$productStocklistData->status}}</button>
                            </div>
                            @break

                            @case('APPROVED')
                            <div class="adminapproval-btn">
                              <button>{{$productStocklistData->status}}</button>
                            </div>
                            @break

                            @case('DECLINED')
                            <div class="declined-btn">
                              <button>{{$productStocklistData->status}}</button>
                            </div>
                            @break

                            @case('VERIFIED')
                            <div class="Verifed-btn">
                              <button><img src="{{ asset('img/frontend/proc-tag.svg')}}" class="img-fluid" alt="proc-tag"> {{$productStocklistData->status}}</button>
                            </div>
                            @break

                            @default
                            <div class="unknown-status">
                              <button>{{$productStocklistData->status}}</button>
                            </div>
                            @endswitch
                          </td>
                          <td>{{$productStocklistData->pc_id}}</td>
                          <td class="actions-menu">
                            <span><img src="{{ asset('img/frontend/image-scan-eye.svg')}}" class="img-fluid"
                                alt="stock"></span>
                          </td>
                        </tr>
                        @endforeach
                        @endif
                        <!-- Additional rows as needed -->
                      </tbody>
                    </table>
                  </div>


                  {{-- Mobile responsive View --}}
                  <div class="mangestocklist-tb-div d-block d-xl-none" id="publishStocklistTabMobile">
                    @if ($productStocklist->count() > 0)
                    @foreach ($productStocklist as $productStocklistData)
                    <div class="mltb-div">
                      <div class="mltb-one">
                        <div class="cluine-bru">
                          <a data-bs-toggle="modal" href="#productImageToggle" role="button"><img
                              src="{{ asset('img/frontend/image_photo.svg')}}" class="img-fluid" alt="image"></a>
                          <div class="mltb-content">
                            <h2>{{$productStocklistData->fabric_name}}</h2>
                            <p><strong>SKU #</strong><span>{{$productStocklistData->sku}}</span></p>
                            <p><strong>PC ID #</strong><span>{{$productStocklistData->pc_id}}</span></p>
                          </div>
                        </div>
                        @switch($productStocklistData->status)
                        @case('WAITING FOR APPROVAL')
                        <div class="approval-btn">
                          <button>{{$productStocklistData->status}}</button>
                        </div>
                        @break

                        @case('APPROVED')
                        <div class="adminapproval-btn">
                          <button>{{$productStocklistData->status}}</button>
                        </div>
                        @break

                        @case('DECLINED')
                        <div class="declined-btn">
                          <button>{{$productStocklistData->status}}</button>
                        </div>
                        @break

                        @case('VERIFIED')
                        <div class="Verifed-btn">
                          <button><img src="{{ asset('img/frontend/proc-tag.svg')}}" class="img-fluid" alt="proc-tag">
                            {{$productStocklistData->status}}</button>
                        </div>
                        @break

                        @default
                        <div class="unknown-status">
                          <button>{{$productStocklistData->status}}</button>
                        </div>
                        @endswitch
                      </div>
                      <hr>
                      <div class="mltb-two">
                        <ul>
                          <li>
                            <strong>Fabric type</strong>
                            <span>{{$productStocklistData->fabric_type}}</span>
                          </li>
                          <li>
                            <strong>Fabric colour</strong>
                            <span>{{$productStocklistData->colour}}</span>
                          </li>
                          <li>
                            <strong>Unit price</strong>
                            <span>{{ $productStocklistData->trade_price ? get_currency_symbol($productStocklistData->currency) : '' }}
                              {{ $productStocklistData->trade_price ?? 'N/A' }}</span>
                          </li>
                          <li>
                            <strong>QTY</strong>
                            <span>
                              <div class="fabric-typevalue"> <input type="number" class="form-control-plaintext stockQuantityInput"
                                  value="{{$productStocklistData->stock_quantity}}" data-product-id="{{$productStocklistData->id}}">
                              </div>
                            </span>
                          </li>
                        </ul>
                      </div>
                    </div>
                    @endforeach
                    @endif
                  </div>


                  <div class="pabenation-nexting order-pagenation pagination">
                    <div class="previous-page">
                      <ul class="previousButton">
                        <!-- Previous page link will be dynamically added here -->
                      </ul>
                    </div>
                    <div class="previous-page list-user-data">
                      <ul class="paginationLinks">
                        <!-- Dynamic pagination links will be added here -->
                      </ul>
                    </div>
                    <div class="previous-page">
                      <ul class="nextButton">
                        <!-- Next page link will be dynamically added here -->
                      </ul>
                    </div>
                  </div>
                </div>
              </div>

            </div>
            <div class="tab-pane fade" id="marketplacePreview" role="tabpanel" aria-labelledby="marketplace-preview">
              <div class="upload-stocktemp">
                <div class="stocklist-guidline-jour">
                  <h2>Circular marketplace</h2>
                  <p>Be sustainable by using our premium, verified circular materials, sold at a low-cost.</p>
                </div>

                <div class="cric-icon">
                  <a href="javascript:void(0)" id="sortbyTopmenu"><img src="{{ asset('img/frontend/upd.svg')}}"
                      class="img-fluid brdr-link me-0" alt="upd"></a>
                  <a href="javascript:void(0)" class="gridview" id="gridViewButton">
                    <img src="{{ asset('img/frontend/menu-1.svg') }}" class="img-fluid" alt="upd">
                  </a>

                  <a href="javascript:void(0)" class="rowview" id="listViewButton"><img
                      src="{{ asset('img/frontend/dash-s.svg')}}" class="img-fluid" alt="upd"></a>
                  <a href="javascript:void(0)" class="locationview" id="locationViewButton"><img
                      src="{{ asset('img/frontend/location.svg')}}" class="img-fluid" alt="upd"></a>
                  <div class="sortedby-lowtohigh sort-close">
                    <h6>Sort by:</h6>
                    <ul>
                      <li class="active"><a href="javascript:void(0)" class="locationsortBy">Materials by A-Z</a></li>
                      <li><a href="javascript:void(0)" class="locationsortBy">Materials by Z-A</a></li>
                      <li><a href="javascript:void(0)" class="locationsortBy">Price Lowest to Highest </a></li>
                      <li><a href="javascript:void(0)" class="locationsortBy">Price Highest to Lowest </a></li>
                      <li><a href="javascript:void(0)" class="locationsortBy">Most Popular</a></li>
                      <li><a href="javascript:void(0)" class="locationsortBy">Oldest to Newest</a></li>
                      <li><a href="javascript:void(0)" class="locationsortBy">Newest to Oldest</a></li>
                      <li><a href="javascript:void(0)" class="locationsortBy">Carbon Footprint Highest to Lowest</a></li>
                      <li><a href="javascript:void(0)" class="locationsortBy">Carbon Footprint Lowest to  Highest</a></li>
                    </ul>
                  </div>
                </div>

              </div>
              <div class="items-perpage">
                <div class="items-per-page">
                  <label for="items">Items per page:</label>
                </div>
                <div class="custom-dropdown">
                    <select id="items" class="dropdown">
                      <option value="30" selected>30</option>
                      <option value="60" >60</option>
                      <option value="90">90</option>
                      <option value="120">120</option>
                    </select>
                    <span class="custom-arrow"></span>
                </div>
                <p id='itemCountText'>1–20 of 2007 items</p>
            </div>

                <div class=" pt-0 pt-xl-0" id="locationviewdiv" style="display: none;">
                <div class="row g-3">
                  <div class="col-xl-6 col-lg-7 col-md-12 order-md-1 order-sm-2">
                    <div class="row g-3 gridlocationView">
                      @if ($products->count()>0)
                      @foreach($products as $product)
                      <div class="col-lg-6 col-xl-6 col-xxl-4 col-sm-6 col-md-4 col-6 fty-lp">
                        <div class="lp-col mb-0">
                          <div class="prod-img">
                            @if(!empty($product->productImage) && $product->productImage->count() > 0)
                            <a href="{{ route('frontend.supplier.productDetails', $product->id) }}">
                            <img src="{{ asset('storage/productMediaLibrary/'.$product->productImage[0]['image_url']) }}"
                            class="img-fluid" alt="product">
                            </a>
                            @else
                            <img src="{{ asset('img/frontend/parod-1.png')}}" class="img-fluid" alt="{{ $value->productsItems->product_name ?? 'Product Name Not Available' }}">
                            @endif
                          </div>
                          <div class="product-content">
                            <h2>
                              <h2>{{ Str::limit($product->product_name, 20, '...')}}</h2> &amp;
                            </h2>
                          </div>
                          <div class="product-price">
                            <div class="roduct-price-kg">
                              <span>PRICE </span>
                              <h6>£{{$product->trade_price}} /m</h6>
                            </div>
                            <div class="roduct-price-kg">
                              <span>Available </span>
                              <h6>{{ number_format($product->stock_quantity) }} m</h6>
                            </div>
                          </div>
                          <div class="color-picker">
                          </div>
                        </div>
                      </div>
                      @endforeach
                      @else
                        <p>No products available</p>
                      @endif
                    </div>
                  </div>
                  @if ($products->count()>0)
                  <div class="col-xl-6 col-lg-5 col-md-12 order-md-2 order-sm-1">
                    <div class="map-product">
                      <div id="map" style="height: 100vh; width: 100%;"></div>
                    </div>
                  </div>
                  @endif
                </div>
              </div>

              <div class="row mb-4 gridViewdiv" id="gridViewdiv" style="display: none;">
                @if ($products->count()>0)
                @foreach($products as $product)
                <div class="col-md-12 col-lg-12 col-xl-6 mb-2">
                  <div class="gridview-product">
                    <div class="gridview-product-img">
                      @if(!empty($product->productImage) && $product->productImage->count() > 0)
                      <a href="{{ route('frontend.supplier.productDetails', $product->id) }}">
                      <img src="{{ asset('storage/productMediaLibrary/'.$product->productImage[0]['image_url']) }}"
                      class="img-fluid" alt="product">
                      </a>
                      @else
                      <img src="{{ asset('img/frontend/parod-1.png')}}" class="img-fluid" alt="{{ $value->productsItems->product_name ?? 'Product Name Not Available' }}">
                      @endif
                    </div>
                    <div class="gvp-text">
                      <div class="gridview-product-content">
                        <h2>{{ Str::limit($product->product_name, 20, '...')}}</h2>
                      </div>
                      <div class="color-picker">
                      </div>
                      <div class="product-price">
                        <div class="roduct-price-kg">
                          <span>PRICE </span>
                          <h6>£{{$product->trade_price}} /kg</h6>
                        </div>
                        <div class="roduct-price-kg">
                          <span>Requested </span>
                          <h6>{{ number_format($product->stock_quantity) }} m</h6>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                @endforeach
                @else
                <p>No products available</p>
                @endif
              </div>

              <div class="product-box pro-box-wLogin" id="listviewdiv">
                <div class="lising-product supplier-products">
                  @if ($products->count()>0)
                  @foreach($products as $product)

                  <div class="lp-col" id="orderListContainer">
                    <div class="prod-img">
                      @if(!empty($product->productImage) && $product->productImage->count() > 0)
                      <a href="{{ route('frontend.supplier.productDetails', $product->id) }}">
                      <img src="{{ asset('storage/productMediaLibrary/'.$product->productImage[0]['image_url']) }}"
                      class="img-fluid" alt="product">
                      </a>
                      @else
                      <img src="{{ asset('img/frontend/parod-1.png')}}" class="img-fluid" alt="{{ $value->productsItems->product_name ?? 'Product Name Not Available' }}">
                      @endif
                    </div>
                    <div class="product-content">
                      <h2><a href="{{ route('frontend.supplier.productDetails', $product->id) }}">{{ Str::limit($product->product_name, 20, '...')}}</a></h2>
                    </div>
                    <div class="product-price">
                      <div class="roduct-price-kg">
                        <span>PRICE</span>
                        <h6>£{{ $product->trade_price }} /kg</h6>
                      </div>
                      <div class="roduct-price-kg">
                        <span>Available</span>
                        <h6>{{ number_format($product->stock_quantity) }} m</h6>
                      </div>
                    </div>
                  </div>
                  @endforeach
                  @else
                  <p>No products available</p>
                  @endif
                </div>
              </div>
                  <div class="pabenation-nexting order-pagenation pagination">
                    <div class="previous-page">
                      <ul class="previousButton">
                        <!-- Previous page link will be dynamically added here -->
                      </ul>
                    </div>
                    <div class="previous-page list-user-data">
                      <ul class="paginationLinks">
                        <!-- Dynamic pagination links will be added here -->
                      </ul>
                    </div>
                    <div class="previous-page">
                      <ul class="nextButton">
                        <!-- Next page link will be dynamically added here -->
                      </ul>
                    </div>
                  </div>
                </div>
              </div>

            </div>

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


{{-- pop up for delete the product --}}
<section class="removal-product">
  <div class="modal fade" id="productImageUpload" aria-hidden="true" aria-labelledby="productImageUploadLabel"
    tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <!--    <div class="modal-header">
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div> -->
        <div class="modal-body">
          <h2>Confirm Removal</h2>
          <p> Are you sure you want to remove the SKU product from the list? </p>
          <div class="product-skucode">
            <span id="productNameShow"></span><span id="skuIDShow"></span>
          </div>

          <p>This action cannot be undone.</p>
          <div class="login-ss">
            <a href="#" class="log"> <img src="{{ asset('img/frontend/dlt-image.svg')}}" class="img-fluid"
                alt="delet">Confirm</a>
            <a href="#" class="sign" data-bs-dismiss="modal">Cancel</a>

          </div>
        </div>

      </div>
    </div>
  </div>


</section>
{{-- pop up for delete the product --}}
<section class="upload-productimagespopup">
  <div class="modal fade" id="productImageToggle" aria-hidden="true" aria-labelledby="productImageToggleLabel"
    tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h2>Add Media to Product SKU : <span id="skuIDProduct"></span></h2>

          <button type="button" class="btn-close media-modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="selected-media">
            <h6>Selected Media</h6>
            <p>Three product photos and one video clip are allowed</p>
          </div>
          <div class="select-additonal">
           <h6>Main Image <span class="main-image-count">(1/1)</span></h6>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="select-imgbox">
                <div class="select-exstingimg additonalselect-img">
                  <div class="select-exstingimg-data">
                    <img src="{{ asset('img/frontend/image_photo.svg')}}" class="img-fluid main-image" alt="image" data-image-id = "">
                  </div>
                  <div class="select-exstingimg-content">
                    <p>Select image from existing or upload a new one</p>
                    <input type="file" id="main-image-input" style="display: none;" accept="image/*">
                    <img src="{{ asset('img/frontend/image-trash.svg')}}" class="img-fluid delete-image" alt="trash" data-image-id="">
                  </div>

                </div>
              </div>
               <div class="addtional-fecatures">
               <h6>additional IMAGES <span id="addtional-count"></span></h6>
               </div>
              <div class="select-imgbox">
                <div class="select-exstingimg">
                  <div class="select-exstingimg-data">
                    <img src="{{ asset('img/frontend/image_photo.svg')}}" class="img-fluid additional-image"
                      alt="image" data-image-id = "">
                  </div>
                  <div class="select-exstingimg-content">
                    <p>Additional IMAGES (optional)</p>
                    <input type="file" class="additional-image-input" style="display: none;" accept="image/*">
                    <img src="{{ asset('img/frontend/image-trash.svg')}}" class="img-fluid delete-image" alt="trash" data-image-id="">
                  </div>
                </div>
              </div>

              <div class="select-imgbox">
                <div class="select-exstingimg">
                  <div class="select-exstingimg-data">
                    <img src="{{ asset('img/frontend/image_photo.svg')}}" class="img-fluid additional-image"
                      alt="image">
                  </div>
                  <div class="select-exstingimg-content">
                    <p>Select image from existing or upload a new one</p>
                    <input type="file" class="additional-image" style="display: none;" accept="image/*">
                    <img src="{{ asset('img/frontend/image-trash.svg')}}" class="img-fluid delete-image" alt="trash" data-image-id="">
                  </div>
                </div>
              </div>


              <div class="select-imgbox">
                <div class="select-exstingimg">
                  <div class="select-exstingimg-data">
                    <!--<video src="{{--asset('img/frontend/image_video.svg')--}}" class="img-fluid video-thumbnail" alt="image"></video>-->
                    <img src="{{ asset('img/frontend/image_video.svg') }}" class="img-fluid video-hide"
                      alt="image">

                      <video
                        src=""
                        class="img-fluid video-thumbnail video-show"
                        controls
                        style="display: none"
                       >
                        <source src="" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                  </div>
                  <div class="select-exstingimg-content">
                    <p>Select video from existing or upload a new one</p>
                    <input type="file" class="additional-image-input" style="display: none;" accept="video/*" >
                    <img src="{{ asset('img/frontend/image-trash.svg')}}" class="img-fluid delete-image video-delete" alt="trash" data-image-id="">
                  </div>
                </div>
              </div>
            </div>


            <div class="col-md-6">
              <div class="add-stocklistimg-date">
                @foreach ($groupedMedia as $date => $mediaItems)
                @if($mediaItems->isNotEmpty())
                <div class="upd-date">
                  <p>{{ $date }}</p>
                </div>
                <div class="add-stocklistimg">
                  @foreach ($mediaItems as $item)

                  @php
                    $fileExtension = pathinfo($item->image, PATHINFO_EXTENSION);
                  @endphp

                  @if($item && isset($item->image) && (in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif'])))
                  <div class="gallery-box gallery-box-image-name gallery-box-subtitle" data-type="image">
                    <img src="{{ asset('storage/productMediaLibrary/' . $item->image) }}"
                      class="img-fluid selectable-media" alt="product">
                      <p class="image_name">{{ substr($item->image_name ?? 'N/A', 0, 10) }}</p>
                    <i class="fa-solid fa-check selectimageIcon" style="display: none;"></i>
                  </div>
                  @elseif($item && isset($item->image) && $fileExtension === 'mp4')
                  <div class="gallery-box gallery-box-subtitle" data-type="video">
                    <video src="{{ asset('storage/productMediaLibrary/' . $item->image) }}"
                      class="img-fluid selectable-media" alt="product video" controls></video>
                      <i class="fa-solid fa-check selectimageIcon" style="display: none;"></i>
                  </div>
                  @endif
                  @endforeach
                </div>
                @endif
                @endforeach
              </div>
            </div>


          </div>
        </div>
        <div class="modal-footer">
          <a href="#" class="cancel cancel-media" data-bs-dismiss="modal" >Cancel</a>
          <a href="#" class="stck-ftr add-stock-btn">Add stocklist</a>
        </div>
      </div>
    </div>
  </div>
</section>
<script>
  $(document).ready(function() {
    $('#downloadLiveStocklist').on('click', function(event) {
        event.preventDefault();
        // Send AJAX request
        $.ajax({
            url: "{{ route('frontend.supplier.exportProductsExcel') }}",
            method: 'GET',
            xhrFields: {
                responseType: 'blob'
            },

            beforeSend: function() {
                    $(".loderClass").show();
            },
            complete: function() {
                $(".loderClass").hide();
            },
            success: function(data, status, xhr) {
                // Hide loader

                // Extract filename from the response headers
                var filename = '';
                var disposition = xhr.getResponseHeader('Content-Disposition');
                if (disposition && disposition.indexOf('attachment') !== -1) {
                    var filenameRegex = /filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/;
                    var matches = filenameRegex.exec(disposition);
                    if (matches != null && matches[1]) {
                        filename = matches[1].replace(/['"]/g, '');
                    }
                }

                // Create a link element to trigger the download
                var url = window.URL.createObjectURL(data);
                var a = document.createElement('a');
                a.href = url;
                a.download = filename || 'products.xlsx'; // Use the filename from headers or a default name
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                window.URL.revokeObjectURL(url);
            },
            error: function(xhr, status, error) {
                // Hide loader
                $('.loderClass').css('display', 'none');

                // Handle errors
                console.error('Error:', error);
                alert('An error occurred while downloading the file. Please try again.');
            }
        });
    });
});
</script>
<script>
  $(document).ready(function () {


    $("#mediaInput").on("change", async function () {

        var formData = new FormData();
        var files = $(this)[0].files;
        var maxImageSize = 5 * 1024 * 1024; // 5MB
        var maxVideoSize = 20 * 1024 * 1024; // 20MB
        var validImageTypes = ['image/jpeg','image/jpg', 'image/png', 'image/gif'];
        var validVideoTypes = ['video/mp4', 'video/webm', 'video/ogg'];
        var invalidFiles = [];
        var oversizedFiles = [];

        for (var i = 0; i < files.length; i++) {
            let file = files[i];

            if (validImageTypes.includes(file.type)) {
                if (file.size > maxImageSize) {
                    // Compress Image before uploading
                    let compressedImage = await compressImage(file);
                    formData.append("images[]", compressedImage);
                } else {
                    formData.append("images[]", file);
                }
            } else if (validVideoTypes.includes(file.type)) {
                if (file.size > maxVideoSize) {
                    oversizedFiles.push(file.name);

                } else {
                    formData.append("videos[]", file);
                }
            } else {
                invalidFiles.push(file.name);
            }
        }

        if (invalidFiles.length > 0) {
            toastr.error(`Invalid file types: ${invalidFiles.join(", ")}`);
            return;
        }

        if (oversizedFiles.length > 0) {
            toastr.error(`File(s) too large: ${oversizedFiles.join(', ')}`);
            return;
        }

        // AJAX Upload
        $.ajax({
            url: "{{ route('frontend.supplier.productImageupload') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            beforeSend: function() {
                    $(".loderClass").show();
            },
            complete: function() {
                $(".loderClass").hide();
            },
            success: function (response) {
                if (response.success) {
                    toastr.success(response.message);
                    updateGallery(response.media);
                } else {
                    toastr.error(response.message);
                }
            },
            error: function () {
                toastr.error("An error occurred while uploading the files.");
            },
        });
    });

    /** Image Compression using Canvas **/
    async function compressImage(file) {
        return new Promise((resolve) => {
            let reader = new FileReader();
            reader.readAsDataURL(file);
            reader.onload = function (event) {
                let img = new Image();
                img.src = event.target.result;
                img.onload = function () {
                    let canvas = document.createElement("canvas");
                    let ctx = canvas.getContext("2d");
                    let maxWidth = 800; // Resize width
                    let scaleSize = maxWidth / img.width;
                    canvas.width = maxWidth;
                    canvas.height = img.height * scaleSize;
                    ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                    canvas.toBlob(
                        function (blob) {
                            resolve(new File([blob], file.name, { type: file.type }));
                        },
                        file.type,
                        0.7 // Compression Quality
                    );
                };
            };
        });
    }

    // **Function to Compress Video**
    async function compressVideo(ffmpeg, file) {
        const inputName = file.name;
        const outputName = 'compressed_' + inputName.split('.').slice(0, -1).join('.') + '.mp4';

        ffmpeg.FS('writeFile', inputName, await fetchFile(file));

        await ffmpeg.run('-i', inputName, '-vcodec', 'libx264', '-crf', '28', outputName);

        const compressedData = ffmpeg.FS('readFile', outputName);
        return new Blob([compressedData.buffer], { type: 'video/mp4' });
    }

    /** Update Gallery with New Media **/
    function updateGallery(media) {
        let galleryContainer = $(".gallery-container");
        if (galleryContainer.length === 0) {
            $(".tab-pane#two").append('<div class="gallery-container"></div>');
            galleryContainer = $(".gallery-container");
        }

        if (media.length === 0) {
            galleryContainer.html(`<div class="upd-date"><p>No Media Available</p></div>`);
            return;
        }

        media.forEach(function (item) {
            let dateGroup = $(`.upd-date:contains(${item.date})`).next(".filtring-dategallery");
            if (dateGroup.length === 0) {
                galleryContainer.prepend(`
                    <div class="upd-date"><p>${item.date}</p></div>
                    <div class="filtring-dategallery"></div>
                `);
                dateGroup = $(".filtring-dategallery").first();
            }

            let mediaElement =
                item.type === "image"
                    ? `<div class="gallery-box gallery-box-subtitle" data-id="${item.id }"><img src="${item.url}" class="img-fluid"><p class="image_name">${item.image_name}</p>
                      <a href="javascript:void(0)" class="delete-media" data-id="${item.id }"><i class="fa-solid fa-trash"></i></a></div>`
                    : `<div class="gallery-box gallery-box-subtitle" data-id="${item.id }"
                    ><video controls width="100%"><source src="${item.url}" type="video/mp4"></video><p class="image_name">${item.image_name}</p>
                      <a href="javascript:void(0)" class="delete-media" data-id="${item.id }"><i class="fa-solid fa-trash"></i></a>
                      </div>`;

            dateGroup.append(mediaElement);
        });
    }



    $('.showToggle').on('click', function (event) {
        event.stopPropagation();
        $('.info_dropdown').toggle();
    });

    $(document).on('click', function (event) {
        if (!$(event.target).closest('.info_dropdown, .showToggle').length) {
            $('.info_dropdown').hide();
        }
    });

    $('.info_dropdown').on('click', function (event) {
        event.stopPropagation();
    });

    var defaultContent = `
        <div class="stocklist-drag">
            <h2>Step 3: Drag and drop complete stocklist</h2>
            <p>Once you've filled in the template, upload the file here to add your materials to create a
            stocklist.</p>
            <div class="upld-file">
            <div class="dropzone dropzone-single dz-clickable">
                <div class="dz-default dz-message">
                <div class="image-doc">
                    <img src="{{ asset('img/frontend/cloud-up.svg') }}" class="img-fluid" alt="upload">
                    <div class="csv-file">
                    <p>File with up to 10,000 rows works the best</p>
                    <span>.csv .xlsx .jpg</span>
                    </div>
                </div>
                <input type="file" name="file" class="form-control" id="csvFileInput">
                </div>
            </div>
            </div>
            <button type="button" id="uploadBtn" class="buttonUpload">Upload</button>
        </div>
    `;

        // Click event for tabs
        $('.nav-item').on('click', function () {
            $(".stocklistDataDiv").html(defaultContent);
            $('#csvFileInput').val('');
        });
        $(document).on('click', '#uploadBtn', function () {
            var fileInput = $('#csvFileInput')[0].files[0];

            if (!fileInput) {
                toastr.error('Please select a .csv or .xlsx file first');
                return;
            }

            let formData = new FormData();
            formData.append('file', fileInput);

            $.ajax({
                url: '{{ route("frontend.supplier.uploadCsv") }}',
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
                complete: function () {
                    $(".loderClass").hide();
                },
                success: function (response) {
                    if (response.success) {
                        toastr.success(response.message, 'Success');
                        $(".stocklistDataDiv").empty();
                        appendSuccessUpload(fileInput.name,response.fileSize);
                    } else {
                        appendErrorUpload(fileInput.name); // Pass file name here
                        toastr.error(response.message, 'Error');
                    }
                },
                error: function (xhr) {
                    appendErrorUpload(fileInput.name); // Pass file name here in case of error
                    toastr.error('An error occurred while uploading the file.', 'Error');
                }
            });
        });

        function appendErrorUpload(fileName) {
            $('.upld-file .upload-sucessbar.error-upload').remove();
            var errorHtml = `
                <div class="upload-sucessbar error-upload">
                    <div class="xl-file">
                        <img src="{{ asset('img/frontend/csv-icon.svg')}}" class="img-fluid" alt="csv">
                    </div>
                    <div>
                        <div class="xl-filecontent">
                            <h5>${fileName}</h5> <!-- Display file name here -->
                        </div>
                        <div class="sucess-progressbar">
                            <img src="{{ asset('img/frontend/alert-circle.svg')}}" class="img-fluid" alt="alert-circle">
                            <p>Something went wrong. Check your file, and re-upload.</p>
                        </div>
                    </div>
                </div>
            `;
            $('.upld-file').append(errorHtml);
        }

        function appendSuccessUpload(fileName,fileSize) {
            var errorHtml = `
                    <div class="stocklist-drag uploadCsvSuccessdiv">
                        <h2>Step 3: Drag and drop complete stocklist</h2>
                        <p>Once you've filled in the template, upload the file here to add your materials to create a stocklist.</p>
                        <div class="upld-file">
                            <div class="dropzone dropzone-single dz-clickable">

                            <div class="upload-sucessbar">
                                <div class="xl-file">
                                <img src="{{ asset('img/frontend/csv-icon.svg')}}" class="img-fluid" alt="csv">
                                </div>
                                <div>
                                <div class="xl-filecontent">
                                <h5>${fileName}</h5>
                                <h6>${fileSize}</h6>
                                </div>
                                <div class="sucess-progressbar">
                                <div class="sucess-progressbar-draw">

                                </div>
                                <div class="sucess-check">
                                <i class="fa-solid fa-check"></i>
                                </div>
                                </div>
                                </div>
                            </div>
                            </div>
                        </div>

                        </div>
            `;
            $('.stocklistDataDiv').append(errorHtml);
        }
});
</script>



<script>
    $(document).ready(function () {
        let isRequestInProgress = false;

        const urlParams = new URLSearchParams(window.location.search);
        let tabId = urlParams.get('tab') || $('.nav-link').first().attr('id');
        const page = urlParams.get('page') || 1;
        let view = urlParams.get('view') || 'list';
        let sortBy = urlParams.get('sortBy') || '';
        let perPage =30;
        let sku = urlParams.get('sku') || '';


        // Helper function to get filter values
        function getFilterValues(tabId) {
            if (tabId === 'manage-stocklist') {
                return {
                    fabricType: $('#fabricType').val(),
                    fabricColor: $('#fabricColor').val(),
                    status: $('#statusSelect').val(),
                    pcId: $('#pcId').val(),
                    sku: $('#skuId').val(),
                };
            } else if (tabId === 'published-stocklist') {
                return {
                    fabricType: $('#fabricTypePublished').val(),
                    fabricColor: $('#fabricColorPublished').val(),
                    status: $('#statusSelectPublished').val(),
                    pcId: $('#pcIdPublished').val(),
                    sku: $('#skuIdPublished').val(),
                };
            }
            return {};
        }

        $('#media-library-tab').click(function (e) {
            e.preventDefault();
            updateUrl('media-library-tab', page, getFilterValues('media-library-tab'), view);
            $('.nav-link').removeClass('active');
            $(this).addClass('active');
        });
        $('#stocklist-guidelines').click(function (e) {
            e.preventDefault();
            updateUrl('stocklist-guidelines', page, getFilterValues('stocklist-guidelines'), view);
            $('.nav-link').removeClass('active');
            $(this).addClass('active');
        });


        // Toggle filter menu visibility on sortbyTopmenu button click
        $("#sortbyTopmenu").on("click", function (e) {
            e.stopPropagation();
            let sortedDiv = $(".sortedby-lowtohigh");

            if (sortedDiv.hasClass("sort-close")) {
            sortedDiv.removeClass("sort-close").addClass("sort-open");
            } else {
            sortedDiv.removeClass("sort-open").addClass("sort-close");
            }
        });

        // Close the filter menu if clicked outside of the menu
        $(document).on("click", function (e) {
            let sortedDiv = $(".sortedby-lowtohigh");
            if (!sortedDiv.is(e.target) && sortedDiv.has(e.target).length === 0 && !$(e.target).is("#sortbyTopmenu")) {
            sortedDiv.removeClass("sort-open").addClass("sort-close");
            }
        });

        // Close the filter menu when an option is selected
        $(".sortedby-lowtohigh ul li a").on("click", function () {
            let sortedDiv = $(".sortedby-lowtohigh");
            sortedDiv.removeClass("sort-open").addClass("sort-close");
        });


        $('.locationsortBy').on('click', function () {
            $('.locationsortBy').parent().removeClass('active');
            $(this).parent().addClass('active');
            sortBy = $(this).text().trim().toLowerCase().replace(/\s+/g, '-');
            tabId = $('.nav-link.active').attr('id') || $('.nav-link').first().attr('id');
            loadContent(tabId, page, view, sortBy);
        });



        $('#gridViewButton').click(function() {
            view = 'grid';
            const filters = {
                fabricType: '',  // You can dynamically get values here if needed
                fabricColor: '',
                status: '',
                pcId: '',
                sku: ''
            };
            $('#gridViewdiv').css('display', 'flex');
            $('#locationviewdiv').css('display', 'none');
            $('#listviewdiv').css('display', 'none');
            $('#locationViewButton').css('filter', '');
            $('#gridViewButton').css('filter', 'invert(40%) sepia(100%) saturate(300%) hue-rotate(-20deg) brightness(90%)');
            $('#listViewButton').css('filter', 'invert(84%) sepia(8%) saturate(5%) hue-rotate(5deg) brightness(90%) contrast(90%)');
            updateUrl(tabId, page, filters, view, sortBy);
        });

        $('#listViewButton').click(function() {
            view = 'list';
            const filters = {
                fabricType: '',  // You can dynamically get values here if needed
                fabricColor: '',
                status: '',
                pcId: '',
                sku: ''
            };
            $('#listviewdiv').css('display', 'flex');
            $('#locationviewdiv').css('display', 'none');
            $('#gridViewdiv').css('display', 'none');
            $('#locationViewButton').css('filter', '');
            $('#listViewButton').css('filter', 'invert(40%) sepia(100%) saturate(300%) hue-rotate(-20deg) brightness(90%)');
            $('#gridViewButton').css('filter', '');
            updateUrl(tabId, page, filters, view, sortBy);
        });

        $('#locationViewButton').click(function() {
            const filters = {
                fabricType: '',  // You can dynamically get values here if needed
                fabricColor: '',
                status: '',
                pcId: '',
                sku: ''
            };
            view = 'location';
                $('#locationviewdiv').css('display', 'flex');
                $('#gridViewdiv').css('display', 'none');
                $('#listviewdiv').css('display', 'none');
                $('#locationViewButton').css('filter', 'invert(40%) sepia(100%) saturate(300%) hue-rotate(-20deg) brightness(90%)');
                $('#listViewButton').css('filter', 'invert(84%) sepia(8%) saturate(5%) hue-rotate(5deg) brightness(90%) contrast(90%)');
                $('#gridViewButton').css('filter', '');
                updateUrl(tabId, page, filters, view, sortBy);
        });



        // Default to 'list' if no view is specified
        // Set the appropriate view based on the URL

        const getviewvalue = new URLSearchParams(window.location.search).get('view');
        if(getviewvalue === 'list'){
            $('#listviewdiv').css('display', 'flex');
            $('#locationviewdiv').css('display', 'none');
            $('#gridViewdiv').css('display', 'none');
            $('#locationViewButton').css('filter', '');
            $('#listViewButton').css('filter', 'invert(40%) sepia(100%) saturate(300%) hue-rotate(-20deg) brightness(90%)');
            $('#gridViewButton').css('filter', '');
        }else if(getviewvalue === 'grid'){
            $('#gridViewdiv').css('display', 'flex');
            $('#locationviewdiv').css('display', 'none');
            $('#listviewdiv').css('display', 'none');
            $('#locationViewButton').css('filter', '');
            $('#gridViewButton').css('filter', 'invert(40%) sepia(100%) saturate(300%) hue-rotate(-20deg) brightness(90%)');
            $('#listViewButton').css('filter', 'invert(84%) sepia(8%) saturate(5%) hue-rotate(5deg) brightness(90%) contrast(90%)');
        }else if(getviewvalue === 'location'){
            $('#locationviewdiv').css('display', 'flex');
            $('#gridViewdiv').css('display', 'none');
            $('#listviewdiv').css('display', 'none');
            $('#locationViewButton').css('filter', 'invert(40%) sepia(100%) saturate(300%) hue-rotate(-20deg) brightness(90%)');
            $('#listViewButton').css('filter', 'invert(84%) sepia(8%) saturate(5%) hue-rotate(5deg) brightness(90%) contrast(90%)');
            $('#gridViewButton').css('filter', '');
        }

        $('.form-select').on('change', function () {
            const activeTabId = $('.nav-link.active').attr('id');
            loadContent(activeTabId, 1);  // This will trigger URL update and AJAX request
        });

        $('.idInput').on('input', debounce(function () {
            const activeTabId = $('.nav-link.active').attr('id');
            loadContent(activeTabId, 1);  // This will trigger URL update and AJAX request
        }, 1000));

        // Helper function to update the URL
        // Helper function to update the URL
        function updateUrl(tabId, page, filters, view, sortBy) {
            const newUrl = `?tab=${tabId}&page=${page}&fabricType=${filters.fabricType || ''}&fabricColor=${filters.fabricColor || ''}&status=${filters.status || ''}&pcId=${filters.pcId || ''}&sku=${filters.sku || ''}&view=${view}&sortBy=${sortBy || ''}`;
            window.history.replaceState(null, null, newUrl);
        }

        // Helper function to load content
        // Helper function to load content
        function loadContent(tabId, page, view, sortBy) {
            const filters = getFilterValues(tabId);
            updateUrl(tabId, page, filters, view, sortBy);  // Pass the sortBy value to update the URL

            if (!$('#' + tabId).hasClass('ignore-request')) {
                loadOrders(tabId, page, filters.fabricType, filters.fabricColor, filters.status, filters.pcId, filters.sku, view, sortBy,perPage);
            }
        }

        $(document).on('click', '#marketplace-preview', function () {
            // Get the current active tab ID
            const newTabId = $('.nav-link.active').attr('id') || 'default-tab'; // Replace 'default-tab' with the actual default tab ID


            const view = 'list';

            // Update the URL with the current tab, page, filters, and view
            updateUrl(newTabId, 1, getFilterValues(newTabId), view);

            // Optionally, you can load content after updating the URL
            loadContent(newTabId, 1, view, sortBy);  // This will load content with the selected view
        });


        // Initial Setup
        loadContent(tabId, page, view, sortBy);
        $('#' + tabId).tab('show');

        // Event: Tab click
        $(document).on('click', '.nav-link', function () {
            const newTabId = $(this).attr('id');
            if ($(this).hasClass('ignore-request') || isRequestInProgress) return;

            loadContent(newTabId, 1);
        });

        // Event: Filter change
        $('.form-select').on('change', function () {
            const activeTabId = $('.nav-link.active').attr('id');
            loadContent(activeTabId, 1);
        });

        // Debounce helper
        function debounce(func, delay) {
            let timer;
            return function (...args) {
                clearTimeout(timer);
                timer = setTimeout(() => func.apply(this, args), delay);
            };
        }

        // Event: Input debounce for PC ID and SKU
        $('.idInput').on('input', debounce(function () {
            const activeTabId = $('.nav-link.active').attr('id');
            loadContent(activeTabId, 1);
        }, 1000));

        // Handle pagination clicks
        $(document).on('click', '.pagination a', function (event) {
            event.preventDefault();
            if (isRequestInProgress) return;
            const newPage = $(this).attr('href').split('page=')[1];
            const activeTab = $('.nav-link.active').attr('id');

            // Get the current 'sortBy' value from the URL
            const currentUrlParams = new URLSearchParams(window.location.search);
            const sortBy = currentUrlParams.get('sortBy') || ''; // Default to empty if not set
            const view = currentUrlParams.get('view') || 'list';


            const fabricType = currentUrlParams.get('fabricType') || '';
            const fabricColor = currentUrlParams.get('fabricColor') || '';
            const status = currentUrlParams.get('status') || '';
            const pcId = currentUrlParams.get('pcId') || '';
            const sku = currentUrlParams.get('sku') || '';
            updateContent(activeTab, newPage, fabricType, fabricColor, status, pcId, sku ,view, sortBy);
        });

        function updateContent(tabId, page, fabricType, fabricColor, status, pcId, sku ,view, sortBy,perPage) {
            // Update the URL
            window.history.pushState(null, null, `?tab=${tabId}&page=${page}&fabricType=${fabricType || ''}&fabricColor=${fabricColor || ''}&status=${status || ''}&pcId=${pcId || ''}&sku=${sku || ''}&view=${view}&sortBy=${sortBy || ''}`);
            loadOrders(tabId, page, fabricType, fabricColor, status, pcId, sku ,view, sortBy,perPage); // Now, this will load data based on filters
        }

        $("#items").on("change", function () {
            perPage = $(this).val();
            tabId ='marketplace-preview';
            loadOrders('marketplace-preview', page, '','', '', '', '' ,'', '',perPage);
            window.history.replaceState(null, null, `?tab=${tabId}&page=1&fabricType=&fabricColor=&status=&pcId=&sku=`);
        });

        function loadOrders(tabId, page, fabricType, fabricColor, status, pcId, sku ,view = null, sortBy,perPage=30) {
            view = view || new URLSearchParams(window.location.search).get('view');

            // Send the filter values in the AJAX request to fetch filtered data
            $.ajax({
                url: "{{ route('frontend.supplier.stocklistcsvUploadedData') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    view : view,
                    tabId: tabId,
                    page: page,
                    fabricType: fabricType,
                    fabricColor: fabricColor,
                    status: status,
                    pcId: pcId,
                    sku: sku,
                    sortBy: sortBy,
                    perPage: perPage,
                },
                beforeSend: function () {
                    $(".loderClass").show();
                    isRequestInProgress = true;
                },
                complete: function () {
                    $(".loderClass").hide();
                    isRequestInProgress = false;
                },
                success: function (response) {
                    // Update the order list and pagination
                    if(response.tbody !== 'marketplace-preview'){
                    updateOrderTable(response.orders, response.tbody);
                }else if(response.tbody === 'marketplace-preview'){
                    updateMarketplacePreview(response.orders, response.view);
                }
                    createPagination(response.pagination);
                    updateShowingItems(response.pagination);
                },
                error: function (xhr) {
                    console.error("Error:", xhr.responseText);
                    toastr.error("Failed to load orders.");
                }
            });
        }
         // Function to update "showing X–Y of Z items"
        function updateShowingItems(pagination) {
            if (pagination.total_items > 0) {
                let showingText = `${pagination.showing_items}`;
                $("#itemCountText").text(showingText);
            } else {
                $("#showing-items").text("");
            }
        }

        function updateContentWithFilters(fabricType, fabricColor, status, pcId, sku, tabId) {

            $.ajax({
                url: "{{ route('frontend.supplier.stocklistcsvUploadedData') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    fabric_type: fabricType,
                    fabric_color: fabricColor,
                    status: status,
                    pc_id: pcId,
                    sku: sku,
                    tabId: tabId,
                    page: 1 // Use current page if needed
                },
                beforeSend: function () {
                    $(".loderClass").show();
                    isRequestInProgress = true;
                },
                complete: function () {
                    $(".loderClass").hide();
                    isRequestInProgress = false;
                },
                success: function (response) {
                    updateOrderTable(response.orders, response.tbody);
                    createPagination(response.pagination);
                },
                error: function (xhr) {
                    console.error("Error:", xhr.responseText);
                    toastr.error("Failed to load orders.");
                }
            });
        }

        function updateOrderTable(orderItemsData, tbodyData) {
            var baseUrl = "{{ url('/') }}";
            if (tbodyData === 'manageStocklistTab') {
                const orderListContainer = $('#manageStocklistTab');
                const orderListContainerMobile = $('#manageStocklistTabMobile');
                orderListContainer.empty();
                orderListContainerMobile.empty();
                if (orderItemsData && Array.isArray(orderItemsData) && orderItemsData.length > 0) {
                    orderItemsData.forEach(item => {

                    let currencySymbol = item.currency_symbol || '';

                    let price = item.trade_price !== null && item.trade_price !== undefined ? `${currencySymbol}${item.trade_price}` : 'N/A';

                        let statusButtonHtml = '';
                        switch (item.status) {
                            case 'WAITING FOR APPROVAL':
                                statusButtonHtml = `<div class="approval-btn"><button>${item.status}</button></div>`;
                                break;
                            case 'APPROVED':
                                statusButtonHtml = `<div class="adminapproval-btn"><button>${item.status}</button></div>`;
                                break;
                            case 'DECLINED':
                                statusButtonHtml = `<div class="declined-btn"><button>${item.status}</button></div>`;
                                break;
                            case 'VERIFIED':
                                statusButtonHtml = `<div class="Verifed-btn"><button><img src="{{ asset('img/frontend/proc-tag.svg')}}" class="img-fluid" alt="proc-tag"> ${item.status}</button></div>`;
                                break;
                            default:
                                statusButtonHtml = `<div class="unknown-status"><button>${item.status}</button></div>`;
                        }
                        orderListContainer.append(`
                        <tr>
                                <td>
                                    <div class="materialcheck-box"> <input class="form-check-input" type="checkbox" value=""
                                        id="flexCheckDefault"> </div>
                                </td>
                                <td>
                                    <div class="cluine-bru">
                                    <a data-bs-toggle="modal" href="#productImageToggle" role="button"
                                        data-product-id="${item.id}" data-product-sku="${item.sku}"
                                        class="open-modal-btn show-sku-product productImageimg">

                                        ${item.product_image && item.product_image.length > 0
                                            ? (() => {
                                                let imageUrl = item.product_image[0].image_url;
                                                let allowedExtensions = ['jpg', 'jpeg', 'png'];
                                                let extension = imageUrl.split('.').pop().toLowerCase();

                                                return allowedExtensions.includes(extension)
                                                ? `<img src="${baseUrl}/storage/productMediaLibrary/${imageUrl}" class="img-fluid" alt="image">`
                                                : `<img src="/img/frontend/image_photo.svg" class="img-fluid" alt="image">`;
                                            })()
                                            : `<img src="/img/frontend/image_photo.svg" class="img-fluid" alt="image">`
                                        }
                                    </a>
                                    <h6>${item.fabric_name}</h6>
                                    </div>
                                </td>
                                <td>${item.sku}</td>
                                <td>${item.fabric_type}</td>
                                <td>${item.colour}</td>
                                <td>
                                    <div class="fabric-typevalue"> <input type="number"
                                        class="form-control-plaintext stockQuantityInput"
                                        value="${item.stock_quantity}" data-product-id ="${item.id}"> </div>
                                </td>
                                <td>${price}</td>
                                <td>
                                    ${statusButtonHtml}
                                </td>
                                <td>${item.pc_id}</td>
                                <td class="actions-menu">
                                    <span><img src="{{ asset('img/frontend/stock-dot.svg')}}" class="img-fluid"
                                        alt="stock"></span>
                                    <div class="actions-dropdown">
                                    <a href="#" class = "editQty" data-product-id="${item.id}" > <img src="{{ asset('img/frontend/qty-edit.svg')}}" class="" alt="qty"> <span>
                                        Edit QTY </span></a>
                                    <a href="#" class="out-stock-btn" data-product-id = "${item.id}"> <img src="{{ asset('img/frontend/out-stock.svg')}}" class="" alt="qty">
                                        <span> Out of Stock
                                        </span></a>
                                    <a href="#productImageUpload" data-bs-toggle="modal" role="button" class="delete-sku" data-product-id="${item.id}" data-product-name="${item.product_name}" data-sku="${item.sku}" > <img
                                        src="{{ asset('img/frontend/delete.svg')}}" class="" alt="qty"> <span> Delete SKU
                                        </span></a>
                                    </div>
                                </td>
                                </tr>
                        `);

                        orderListContainerMobile.append(`<div class="mltb-div">
                        <div class="mltb-one">
                            <div class="cluine-bru">
                            <a data-bs-toggle="modal" href="#productImageToggle" role="button" data-product-id="${item.id}" class="open-modal-btn">
                                ${item.product_image && item.product_image.length > 0
                                ? `<img src="${baseUrl}/storage/productMediaLibrary/${item.product_image[0].image_url}" class="img-fluid"
                                alt="image">`
                                : `<img src="/img/frontend/image_photo.svg" class="img-fluid" alt="image">`}
                            </a>
                            <div class="mltb-content">
                                <h2>${item.fabric_name}</h2>
                                <p><strong>SKU #</strong><span>${item.sku}</span></p>
                                <p><strong>PC ID #</strong><span>${item.pc_id}</span></p>
                            </div>
                            </div>
                            ${statusButtonHtml}
                        </div>
                        <hr>
                        <div class="mltb-two">
                            <ul>
                            <li>
                                <strong>Fabric type</strong>
                                <span>${item.fabric_type}</span>
                            </li>
                            <li>
                                <strong>Fabric colour</strong>
                                <span>${item.colour}</span>
                            </li>
                            <li>
                                <strong>Unit price</strong>
                                <span>${price}</span>
                            </li>
                            <li>
                                <strong>QTY</strong>
                                <span><div class="fabric-typevalue"> <input type="number" class="form-control-plaintext stockQuantityInput"
                                    value="${item.stock_quantity}" data-product-id="${item.id}"> </div></span>
                            </li>
                            </ul>
                        </div>
                        </div>
                        `);
                    });
                } else {
                    orderListContainer.append('<tr><td colspan="12">No products available</td></tr>');
                    orderListContainerMobile.append('<div class="mltb-div">No products available</div>');
                }
            } else if (tbodyData === 'published-stocklist') {

                const orderListContainer = $('#publishedStocklist');
                const orderListContainerMobile = $('#publishStocklistTabMobile');
                orderListContainer.empty();
                orderListContainerMobile.empty();

                if (orderItemsData && Array.isArray(orderItemsData) && orderItemsData.length > 0) {
                    orderItemsData.forEach(item => {
                    let currencySymbol = item.currency_symbol || '';

                    let price = item.trade_price !== null && item.trade_price !== undefined ? `${currencySymbol}${item.trade_price}` : 'N/A';
                        let statusButtonHtml = '';
                        switch (item.status) {
                            case 'WAITING FOR APPROVAL':
                                statusButtonHtml = `<div class="approval-btn"><button>${item.status}</button></div>`;
                                break;
                            case 'APPROVED':
                                statusButtonHtml = `<div class="adminapproval-btn"><button>${item.status}</button></div>`;
                                break;
                            case 'DECLINED':
                                statusButtonHtml = `<div class="declined-btn"><button>${item.status}</button></div>`;
                                break;
                            case 'VERIFIED':
                                statusButtonHtml = `<div class="Verifed-btn"><button><img src="{{ asset('img/frontend/proc-tag.svg')}}" class="img-fluid" alt="proc-tag"> ${item.status}</button></div>`;
                                break;
                            default:
                                statusButtonHtml = `<div class="unknown-status"><button>${item.status}</button></div>`;
                        }

                        orderListContainer.append(`
                        <tr>
                                <td>
                                    <div class="materialcheck-box"> <input class="form-check-input" type="checkbox" value=""
                                        id="flexCheckDefault"> </div>
                                </td>
                                <td>
                                    <div class="cluine-bru">
                                    <a data-bs-toggle="modal" role="button">
                                        ${item.product_image && item.product_image.length > 0
                                        ? `<img src="${baseUrl}/storage/productMediaLibrary/${item.product_image[0].image_url}" class="img-fluid"
                                        alt="image">`
                                        : `<img src="/img/frontend/image_photo.svg" class="img-fluid" alt="image">`}
                                    </a>
                                    <h6>${item.fabric_name}</h6>
                                    </div>
                                </td>
                                <td>${item.sku}</td>
                                <td>${item.fabric_type}</td>
                                <td>${item.colour}</td>
                                <td>
                                    <div class="fabric-typevalue"> ${item.stock_quantity} </div>
                                </td>
                                <td>${price}</td>
                                <td>
                                    ${statusButtonHtml}
                                </td>
                                <td>${item.pc_id}</td>
                                <td class="actions-menu">
                                    <span><img src="{{ asset('img/frontend/image-scan-eye.svg')}}" class="img-fluid"
                                        alt="stock"></span>
                                </td>
                                </tr>
                        `);

                        orderListContainerMobile.append(`<div class="mltb-div">
                        <div class="mltb-one">
                            <div class="cluine-bru">
                            <a data-bs-toggle="modal" role="button" data-product-id="${item.id}"
                                class="open-modal-btn">
                                ${item.product_image && item.product_image.length > 0
                                ? `<img src="${baseUrl}/storage/productMediaLibrary/${item.product_image[0].image_url}" class="img-fluid"
                                alt="image">`
                                : `<img src="/img/frontend/image_photo.svg" class="img-fluid" alt="image">`}
                            </a>
                            <div class="mltb-content">
                                <h2>${item.product_name}</h2>
                                <p><strong>SKU #</strong><span>${item.sku}</span></p>
                                <p><strong>PC ID #</strong><span>${item.pc_id}</span></p>
                            </div>
                            </div>
                            ${statusButtonHtml}
                        </div>
                        <hr>
                        <div class="mltb-two">
                            <ul>
                            <li>
                                <strong>Fabric type</strong>
                                <span>${item.fabric_type}</span>
                            </li>
                            <li>
                                <strong>Fabric colour</strong>
                                <span>${item.colour}</span>
                            </li>
                            <li>
                                <strong>Unit price</strong>
                                <span>${price}</span>
                            </li>
                            <li>
                                <strong>QTY</strong>
                                <span>
                                <div class="fabric-typevalue"> ${item.stock_quantity} </div>
                                </span>
                            </li>
                            </ul>
                        </div>
                        </div>
                        `);
                    });
                } else {
                    orderListContainer.append('<tr><td colspan="6">No products available</td></tr>');
                    orderListContainerMobile.append('<div class="mltb-div">No products available</div>');
                }
            }
        }

        function updateMarketplacePreview(orders, view) {
    var baseUrl = "{{ url('/') }}";
    
    if (view == 'list') {
        const orderListContainer = $('.lising-product');
        orderListContainer.empty();

        if (orders && Array.isArray(orders) && orders.length > 0) {
            let productMap = [];

            orders.forEach((item) => {
                let currencySymbol = item.currency_symbol || '';
                let productPrice = item.trade_price !== null && item.trade_price !== undefined ? `${currencySymbol}${item.trade_price}` : 'N/A';
                const productName = item.product_name || "N/A";
                const availableQuantity = item.stock_quantity ? `${item.stock_quantity} m` : "Out of stock";

                let cityLocation = JSON.parse(item.location_city_regionlatlang);
                if (cityLocation && Object.keys(cityLocation).length > 0) {
                    productMap.push({
                        lat: cityLocation.lat,
                        lng: cityLocation.lng,
                        title: item.company_name,
                        type: item.material_type,
                        qyt: item.stock_quantity,
                    });
                }

                orderListContainer.append(`
                    <div class="lp-col">
                        <div class="prod-img">
                            <a href="{{ route('frontend.supplier.productDetails') }}?id=${item.id}">
                            ${item.product_image && item.product_image.length > 0
                            ? `<img src="${baseUrl}/storage/productMediaLibrary/${item.product_image[0].image_url}" class="img-fluid"
                                alt="image">`
                            : `<img src="{{ asset('img/frontend/parod-1.png') }}" class="img-fluid" alt="product">`
                            }
                            </a>
                        </div>
                        <div class="product-content">
                            <h2><a href="{{ route('frontend.supplier.productDetails') }}?id=${item.id}">${truncateText(productName, 20)}</a></h2>
                        </div>
                        <div class="product-price">
                            <div class="roduct-price-kg">
                                <span>PRICE</span>
                                <h6>${productPrice}</h6>
                            </div>
                            <div class="roduct-price-kg">
                                <span>Available</span>
                                <h6>${availableQuantity}</h6>
                            </div>
                        </div>
                        <div class="color-picker" style="background-color: ${item.colour};">
                        </div>
                    </div>
                `);
            });

            initMap(productMap);

            if (orders.length < 1) {
                orderListContainer.html('<p>No products available</p>');
            }
        } else {
            orderListContainer.html('<p>No products available</p>');
        }

        const orderListContainergridViewdiv = $('.gridViewdiv');
        orderListContainergridViewdiv.empty();

        if (orders && Array.isArray(orders) && orders.length > 0) {
            orders.forEach((item) => {
                const productName = item.product_name || "N/A";
                const productPrice = item.trade_price ? `£${item.trade_price}` : "Price not available";
                const availableQuantity = item.stock_quantity ? `${item.stock_quantity} m` : "Out of stock";

                orderListContainergridViewdiv.append(`
                    <div class="col-md-12 col-lg-12 col-xl-6 mb-2">
                        <div class="gridview-product">
                            <div class="gridview-product-img">
                                <a href="{{ route('frontend.supplier.productDetails') }}?id=${item.id}">
                                ${item.product_image && item.product_image.length > 0
                                ? `<img src="${baseUrl}/storage/productMediaLibrary/${item.product_image[0].image_url}" class="img-fluid"
                                    alt="image">`
                                : `<img src="{{ asset('img/frontend/parod-1.png') }}" class="img-fluid" alt="product">`
                                }
                                </a>
                            </div>
                            <div class="gvp-text">
                                <div class="gridview-product-content">
                                    <a href="{{ route('frontend.supplier.productDetails') }}?id=${item.id}"><h2>${truncateText(productName, 20)}</h2></a>
                                </div>
                                <div class="color-picker" style="background-color: ${item.colour};">
                                </div>
                                <div class="product-price">
                                    <div class="roduct-price-kg">
                                        <span>PRICE </span>
                                        <h6>${productPrice} /m</h6>
                                    </div>
                                    <div class="roduct-price-kg">
                                        <span>Requested </span>
                                        <h6>${availableQuantity}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `);
            });

            if (orders.length < 1) {
                orderListContainergridViewdiv.html('<p>No products available</p>');
            }
        } else {
            orderListContainergridViewdiv.html('<p>No products available</p>');
        }

        const orderListContainergridlocationView = $('.gridlocationView');
        orderListContainergridlocationView.empty();

        if (orders && Array.isArray(orders) && orders.length > 0) {
            orders.forEach((item) => {
                const productName = item.product_name || "N/A";
                const productPrice = item.trade_price ? `£${item.trade_price} /m` : "Price not available";
                const availableQuantity = item.stock_quantity ? `${item.stock_quantity} m` : "Out of stock";

                orderListContainergridlocationView.append(`
                    <div class="col-lg-6 col-xl-6 col-xxl-4 col-sm-6 col-md-4 col-6 fty-lp">
                        <div class="lp-col mb-0">
                            <div class="prod-img">
                                <a href="{{ route('frontend.supplier.productDetails') }}?id=${item.id}">
                                ${item.product_image && item.product_image.length > 0
                                ? `<img src="${baseUrl}/storage/productMediaLibrary/${item.product_image[0].image_url}" class="img-fluid"
                                alt="image">`
                                : `<img src="{{ asset('img/frontend/parod-1.png') }}" class="img-fluid" alt="product">`
                                }
                                </a>
                            </div>
                            <div class="product-content">
                                <a href="{{ route('frontend.supplier.productDetails') }}?id=${item.id}">
                                <h2>${truncateText(productName, 20)}</h2>
                                </a>
                            </div>
                            <div class="product-price">
                                <div class="roduct-price-kg">
                                    <span>PRICE </span>
                                    <h6>${productPrice}</h6>
                                </div>
                                <div class="roduct-price-kg">
                                    <span>Available </span>
                                    <h6>${availableQuantity}</h6>
                                </div>
                            </div>
                            <div class="color-picker" style="background-color: ${item.colour};">
                            </div>
                        </div>
                    </div>
                `);
            });
        } else {
            orderListContainergridlocationView.html('<p>No products available</p>');
        }
    } else if (view == 'grid') {
        // Similar cleanup for grid view
        const orderListContainer = $('.lising-product');
        orderListContainer.empty();

        if (orders && Array.isArray(orders) && orders.length > 0) {
            orders.forEach((item) => {
                const productName = item.product_name || "N/A";
                const productPrice = item.trade_price ? `£${item.trade_price} /m` : "Price not available";
                const availableQuantity = item.stock_quantity ? `${item.stock_quantity} m` : "Out of stock";

                orderListContainer.append(`
                    <div class="lp-col">
                        <div class="prod-img">
                            <a href="{{ route('frontend.supplier.productDetails') }}?id=${item.id}">
                            ${item.product_image && item.product_image.length > 0
                            ? `<img src="${baseUrl}/storage/productMediaLibrary/${item.product_image[0].image_url}" class="img-fluid"
                                alt="image">`
                            : `<img src="{{ asset('img/frontend/parod-1.png') }}" class="img-fluid" alt="product">`
                            }
                            </a>
                        </div>
                        <div class="product-content">
                            <h2><a href="{{ route('frontend.supplier.productDetails') }}?id=${item.id}">${truncateText(productName, 20)}</a></h2>
                        </div>
                        <div class="product-price">
                            <div class="roduct-price-kg">
                                <span>PRICE</span>
                                <h6>${productPrice}</h6>
                            </div>
                            <div class="roduct-price-kg">
                                <span>Available</span>
                                <h6>${availableQuantity}</h6>
                            </div>
                        </div>
                        <div class="color-picker" style="background-color: ${item.colour};">
                        </div>
                    </div>
                `);
            });

            if (orders.length < 1) {
                orderListContainer.html('<p>No products available</p>');
            }
        } else {
            orderListContainer.html('<p>No products available</p>');
        }

        // Similar cleanup for other containers in grid view
        const orderListContainergridViewdiv = $('.gridViewdiv');
        orderListContainergridViewdiv.empty();

        if (orders && Array.isArray(orders) && orders.length > 0) {
            orders.forEach((item) => {
                const productName = item.product_name || "N/A";
                const productPrice = item.trade_price ? `£${item.trade_price}` : "Price not available";
                const availableQuantity = item.stock_quantity ? `${item.stock_quantity} m` : "Out of stock";

                orderListContainergridViewdiv.append(`
                    <div class="col-md-12 col-lg-12 col-xl-6 mb-2">
                        <div class="gridview-product">
                            <div class="gridview-product-img">
                                <a href="{{ route('frontend.supplier.productDetails') }}?id=${item.id}">
                                ${item.product_image && item.product_image.length > 0
                                ? `<img src="${baseUrl}/storage/productMediaLibrary/${item.product_image[0].image_url}" class="img-fluid"
                                    alt="image">`
                                : `<img src="{{ asset('img/frontend/parod-1.png') }}" class="img-fluid" alt="product">`
                                }
                                </a>
                            </div>
                            <div class="gvp-text">
                                <div class="gridview-product-content">
                                    <a href="{{ route('frontend.supplier.productDetails') }}?id=${item.id}"><h2>${truncateText(productName, 20)}</h2></a>
                                </div>
                                <div class="color-picker" style="background-color: ${item.colour};">
                                </div>
                                <div class="product-price">
                                    <div class="roduct-price-kg">
                                        <span>PRICE </span>
                                        <h6>${productPrice} /m</h6>
                                    </div>
                                    <div class="roduct-price-kg">
                                        <span>Requested </span>
                                        <h6>${availableQuantity}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `);
            });

            if (orders.length < 1) {
                orderListContainergridViewdiv.html('<p>No products available</p>');
            }
        } else {
            orderListContainergridViewdiv.html('<p>No products available</p>');
        }

        const orderListContainergridlocationView = $('.gridlocationView');
        orderListContainergridlocationView.empty();

        if (orders && Array.isArray(orders) && orders.length > 0) {
            orders.forEach((item) => {
                const productName = item.product_name || "N/A";
                const productPrice = item.trade_price ? `£${item.trade_price} /m` : "Price not available";
                const availableQuantity = item.stock_quantity ? `${item.stock_quantity} m` : "Out of stock";

                orderListContainergridlocationView.append(`
                    <div class="col-lg-6 col-xl-6 col-xxl-4 col-sm-6 col-md-4 col-6 fty-lp">
                        <div class="lp-col mb-0">
                            <div class="prod-img">
                                <a href="{{ route('frontend.supplier.productDetails') }}?id=${item.id}">
                                ${item.product_image && item.product_image.length > 0
                                ? `<img src="${baseUrl}/storage/productMediaLibrary/${item.product_image[0].image_url}" class="img-fluid"
                                alt="image">`
                                : `<img src="{{ asset('img/frontend/parod-1.png') }}" class="img-fluid" alt="product">`
                                }
                                </a>
                            </div>
                            <div class="product-content">
                                <a href="{{ route('frontend.supplier.productDetails') }}?id=${item.id}">
                                <h2>${truncateText(productName, 20)}</h2>
                                </a>
                            </div>
                            <div class="product-price">
                                <div class="roduct-price-kg">
                                    <span>PRICE </span>
                                    <h6>${productPrice}</h6>
                                </div>
                                <div class="roduct-price-kg">
                                    <span>Available </span>
                                    <h6>${availableQuantity}</h6>
                                </div>
                            </div>
                            <div class="color-picker" style="background-color: ${item.colour};">
                            </div>
                        </div>
                    </div>
                `);
            });
        } else {
            orderListContainergridlocationView.html('<p>No products available</p>');
        }
    } else if (view == 'location') {
        // Similar cleanup for location view
        const orderListContainer = $('.lising-product');
        orderListContainer.empty();

        if (orders && Array.isArray(orders) && orders.length > 0) {
            let productMap = [];
            orders.forEach((item) => {
                const productName = item.product_name || "N/A";
                const productPrice = item.trade_price ? `£${item.trade_price} /m` : "Price not available";
                const availableQuantity = item.stock_quantity ? `${item.stock_quantity} m` : "Out of stock";

                let cityLocation = JSON.parse(item.location_city_regionlatlang);
                if (cityLocation && Object.keys(cityLocation).length > 0) {
                    productMap.push({
                        lat: cityLocation.lat,
                        lng: cityLocation.lng,
                        title: item.company_name,
                        type: item.material_type,
                        qyt: item.stock_quantity,
                    });
                }

                orderListContainer.append(`
                    <div class="lp-col">
                        <div class="prod-img">
                            <a href="{{ route('frontend.supplier.productDetails') }}?id=${item.id}">
                            ${item.product_image && item.product_image.length > 0
                            ? `<img src="${baseUrl}/storage/productMediaLibrary/${item.product_image[0].image_url}" class="img-fluid"
                                alt="image">`
                            : `<img src="{{ asset('img/frontend/parod-1.png') }}" class="img-fluid" alt="product">`
                            }
                            </a>
                        </div>
                        <div class="product-content">
                            <h2><a href="{{ route('frontend.supplier.productDetails') }}?id=${item.id}">${truncateText(productName, 20)}</a></h2>
                        </div>
                        <div class="product-price">
                            <div class="roduct-price-kg">
                                <span>PRICE</span>
                                <h6>${productPrice}</h6>
                            </div>
                            <div class="roduct-price-kg">
                                <span>Available</span>
                                <h6>${availableQuantity}</h6>
                            </div>
                        </div>
                        <div class="color-picker" style="background-color: ${item.colour};">
                        </div>
                    </div>
                `);
            });

            initMap(productMap);

            if (orders.length < 1) {
                orderListContainer.html('<p>No products available</p>');
            }
        } else {
            orderListContainer.html('<p>No products available</p>');
        }

        // Similar cleanup for other containers in location view
        const orderListContainergridViewdiv = $('.gridViewdiv');
        orderListContainergridViewdiv.empty();

        if (orders && Array.isArray(orders) && orders.length > 0) {
            orders.forEach((item) => {
                const productName = item.product_name || "N/A";
                const productPrice = item.trade_price ? `£${item.trade_price}` : "Price not available";
                const availableQuantity = item.stock_quantity ? `${item.stock_quantity} m` : "Out of stock";

                orderListContainergridViewdiv.append(`
                    <div class="col-md-12 col-lg-12 col-xl-6 mb-2">
                        <div class="gridview-product">
                            <div class="gridview-product-img">
                                <a href="{{ route('frontend.supplier.productDetails') }}?id=${item.id}">
                                ${item.product_image && item.product_image.length > 0
                                ? `<img src="${baseUrl}/storage/productMediaLibrary/${item.product_image[0].image_url}" class="img-fluid"
                                    alt="image">`
                                : `<img src="{{ asset('img/frontend/parod-1.png') }}" class="img-fluid" alt="product">`
                                }
                                </a>
                            </div>
                            <div class="gvp-text">
                                <div class="gridview-product-content">
                                    <a href="{{ route('frontend.supplier.productDetails') }}?id=${item.id}"><h2>${truncateText(productName, 20)}</h2></a>
                                </div>
                                <div class="color-picker" style="background-color: ${item.colour};">
                                </div>
                                <div class="product-price">
                                    <div class="roduct-price-kg">
                                        <span>PRICE </span>
                                        <h6>${productPrice} /m</h6>
                                    </div>
                                    <div class="roduct-price-kg">
                                        <span>Requested </span>
                                        <h6>${availableQuantity}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `);
            });

            if (orders.length < 1) {
                orderListContainergridViewdiv.html('<p>No products available</p>');
            }
        } else {
            orderListContainergridViewdiv.html('<p>No products available</p>');
        }

        const orderListContainergridlocationView = $('.gridlocationView');
        orderListContainergridlocationView.empty();

        if (orders && Array.isArray(orders) && orders.length > 0) {
            orders.forEach((item) => {
                const productName = item.product_name || "N/A";
                const productPrice = item.trade_price ? `£${item.trade_price} /m` : "Price not available";
                const availableQuantity = item.stock_quantity ? `${item.stock_quantity} m` : "Out of stock";

                orderListContainergridlocationView.append(`
                    <div class="col-lg-6 col-xl-6 col-xxl-4 col-sm-6 col-md-4 col-6 fty-lp">
                        <div class="lp-col mb-0">
                            <div class="prod-img">
                                <a href="{{ route('frontend.supplier.productDetails') }}?id=${item.id}">
                                ${item.product_image && item.product_image.length > 0
                                ? `<img src="${baseUrl}/storage/productMediaLibrary/${item.product_image[0].image_url}" class="img-fluid"
                                alt="image">`
                                : `<img src="{{ asset('img/frontend/parod-1.png') }}" class="img-fluid" alt="product">`
                                }
                                </a>
                            </div>
                            <div class="product-content">
                                <a href="{{ route('frontend.supplier.productDetails') }}?id=${item.id}">
                                <h2>${truncateText(productName, 20)}</h2>
                                </a>
                            </div>
                            <div class="product-price">
                                <div class="roduct-price-kg">
                                    <span>PRICE </span>
                                    <h6>${productPrice}</h6>
                                </div>
                                <div class="roduct-price-kg">
                                    <span>Available </span>
                                    <h6>${availableQuantity}</h6>
                                </div>
                            </div>
                            <div class="color-picker" style="background-color: ${item.colour};">
                            </div>
                        </div>
                    </div>
                `);
            });
        } else {
            orderListContainergridlocationView.html('<p>No products available</p>');
        }
    }
}

        function createPagination(paginationData) {

                // Get all pagination container elements
                const paginationContainers = document.querySelectorAll(".pabenation-nexting");

                if (!paginationContainers.length) {
                    return; // Exit if no containers are found
                }

                paginationContainers.forEach(container => {
                    const paginationLinks = container.querySelector(".paginationLinks");
                    const previousButton = container.querySelector(".previousButton");
                    const nextButton = container.querySelector(".nextButton");

                    if (!paginationLinks || !previousButton || !nextButton) {
                        console.error("Required DOM elements are missing in one of the containers.");
                        return; // Skip this container if elements are not found
                    }

                    if (!paginationData || paginationData.total_pages <= 1) {
                        container.style.display = 'none'; // Hide the pagination container
                    return;
                    }else{
                    container.style.display = 'flex';
                    }
                    // Clear any existing content
                    paginationLinks.innerHTML = '';
                    previousButton.innerHTML = '';
                    nextButton.innerHTML = '';

                    const { current_page, total_pages } = paginationData;

                    // Number of page links to display at once
                    const maxPagesToShow = 5;
                    const pageRange = [];

                    // Handle the case where there are too many pages
                    if (total_pages <= maxPagesToShow) {
                        for (let i = 1; i <= total_pages; i++) {
                            pageRange.push(i);
                        }
                    } else {
                        pageRange.push(1);

                        if (current_page > 3) {
                            pageRange.push('...');
                        }

                        let start = Math.max(current_page - 2, 2);
                        let end = Math.min(current_page + 2, total_pages - 1);

                        for (let i = start; i <= end; i++) {
                            pageRange.push(i);
                        }

                        if (current_page < total_pages - 2) {
                            pageRange.push('...');
                        }

                        if (total_pages > 1) {
                            pageRange.push(total_pages);
                        }
                    }

                    // Previous page link
                    previousButton.innerHTML = current_page > 1
                        ? `<li><a href="?page=${current_page - 1}"><img src="{{ asset('img/frontend/pagenation-arrow.svg')}}" alt="arrow" class="img-fluid"> <span> Previous </span></a></li>`
                        : `<li style="pointer-events: none;opacity: 0.5;"><a href="javascript:void(0);"><img src="{{ asset('img/frontend/pagenation-arrow.svg')}}" alt="arrow" class="img-fluid"> <span> Previous </span></a></li>`;

                    // Add Pagination Links
                    pageRange.forEach(page => {
                        if (page === '...') {
                            paginationLinks.innerHTML += '<li class="disabled"><span>...</span></li>';
                        } else {
                            paginationLinks.innerHTML += page === current_page
                                ? `<li class="active"><a>${page}</a></li>`
                                : `<li><a href="?page=${page}">${page}</a></li>`;
                        }
                    });

                    // Next page link
                    nextButton.innerHTML = current_page < total_pages
                        ? `<li><a href="?page=${current_page + 1}">Next<img src="{{ asset('img/frontend/pagenation-arrow.svg')}}" alt="arrow" class="img-fluid img-next"></a></li>`
                        : `<li class="disabled"><a href="javascript:void(0);" style="pointer-events: none;opacity: 0.5;"><span>Next</span><img src="{{ asset('img/frontend/pagenation-arrow.svg')}}" alt="arrow" class="img-fluid img-next"></a></li>`;
                });
        }

        function initMap(locations) {
            const mapOptions = {
                center: { lat: 51.5074, lng: -0.1278 },
                zoom: 6,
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

            let MarkerIcon = "{{ asset('img/frontend/map-marker.svg') }}";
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
                    map.setCenter({ lat: 51.5074, lng: -0.1278 });
                    map.setZoom(6);
                });

            locations.forEach((location) => {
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
                            <p class="info-window-label">Material Type</p>
                            <p class="info-window-value">${location.type}</p>
                        </div>

                        <div class="info-window-section">
                            <p class="info-window-label">QTY</p>
                            <p class="info-window-value">${location.qyt} m</p>
                        </div>
                    </div>
                    `;

                const infoWindow = new google.maps.InfoWindow({
                    content: infoWindowContent,
                });

                marker.addListener("click", () => {
                    infoWindow.open(map, marker);
                });
            });
        }

        if ($("#map").length > 0) {
            initMap([]);
        }

    });



    $(document).on('click', '.show-sku-product', function () {
        const sku = $(this).data('product-sku');
        $('#skuIDProduct').text('');
        $('#skuIDProduct').text(sku);

    });
    //delete the product

    $(document).on('click', '.delete-sku', function () {
        const productId = $(this).data('product-id');
        const productName = $(this).data('product-name');
        const sku = $(this).data('sku');

        $('#productNameShow').text(productName || "Product Name");
        $('#skuIDShow').text(sku || "SKU Code");

        // Attach the product ID to the Confirm button for deletion
        $('.log').data('product-id', productId);

        // Store the reference of the clicked button for later use
        $('.log').data('trigger-button', $(this));
    });

    $(document).on('click', '.log', function (e) {
            e.preventDefault();
            const productId = $(this).data('product-id');
            const triggerButton = $(this).data('trigger-button'); // Get the stored button reference

            if (!productId) {
            toastr.error("Product ID is missing!");
            return;
            }

        // Send the AJAX request to delete the product
        $.ajax({
            url: "{{ route('frontend.supplier.deleteProduct') }}",
            type: "POST",
            data: {
            _token: "{{ csrf_token() }}",
            product_id: productId
            },
            beforeSend: function () {
                $(".loderClass").show();
            },
            complete: function () {
                $(".loderClass").hide();
            },
            success: function (response) {
                if (response.success) {
                toastr.success("Product deleted successfully.");
                if (triggerButton) {
                triggerButton.closest('tr').remove(); // Remove the corresponding table row
                }
            // Close the modal
                $('#productImageUpload').modal('hide');
                } else {
                toastr.error(response.message || "Failed to delete the product.");
                }
            },
            error: function (xhr) {
                console.error("Error:", xhr.responseText);
                toastr.error("Failed to delete the product.");
            }
        });
    });

    $(document).ready(function() {
        $('#media-library-btn').on('click', function() {
        $('#media-library-tab').tab('show'); // Trigger the click event of the "Media Library" tab
        $('#fabricType').val(''); // Default for fabricType (empty or reset to initial value)
        $('#fabricColor').val(''); // Default for fabricColor
        $('#statusSelect').val('');
        $('#skuId').val('');
        $('#pcId').val('');
        const tabId = 'media-library-tab';
        const page = 1;
        window.history.replaceState(null, null, `?tab=${tabId}&page=${page}&fabricType=&fabricColor=&status=&pcId=&sku=`);
        });

        $('#manage-stocklist-btn').on('click', function() {
        $('#manage-stocklist').click();  // Trigger the click event of the "Media Library" tab
        });
        $('#publishStockListBtn').on('click', function() {
        $('#published-stocklist').click();  // Trigger the click event of the "Media Library" tab
        });
        $('.publishStockListBtnn').on('click', function() {
        $('#published-stocklist').click();  // Trigger the click event of the "Media Library" tab
        });
        $('#previewMarketplaceBtn').on('click', function() {
        $('#marketplace-preview').click();  // Trigger the click event of the "Media Library" tab
        });
    });

    // for stock quantity
    $(document).ready(function () {
        let debounceTimeout;

        // Use event delegation for dynamically added rows (if applicable)
        $(document).on('blur', '.stockQuantityInput', function () {
            let newQuantity = $(this).val();
            const productId = $(this).data('product-id');

            // Remove leading zeros and check for negative numbers
            if (newQuantity !== "" && !isNaN(newQuantity)) {
                newQuantity = newQuantity.replace(/^0+/, '');

                // Prevent negative values
                if (newQuantity < 0) {
                    newQuantity = 0;
                }
            }

            // If the input is empty, set it to 0
            if (newQuantity === '') {
                newQuantity = 0;
                $(this).val(newQuantity);
            } else {
                $(this).val(newQuantity);
            }
            clearTimeout(debounceTimeout);

            // Set a debounce timeout to limit the number of requests
            debounceTimeout = setTimeout(function () {
                $.ajax({
                    url: "{{route('frontend.supplier.updateStockQuantity')}}",
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        stock_quantity: newQuantity,
                        product_id: productId
                    },
                    beforeSend: function () {
                        $(".loderClass").show();
                    },
                    complete: function () {
                        $(".loderClass").hide();
                    },
                    success: function (response) {
                        toastr.success('Stock quantity updated successfully!');
                    },
                    error: function (xhr) {
                        toastr.error('Failed to update stock quantity. Please try again.');
                    }
                });
            }, 500);
        });
    });

    $(document).ready(function () {
        // Use event delegation for dynamically added rows (if applicable)
        $(document).on('click', '.out-stock-btn', function () {
            let newQuantity = 0;
            const productId = $(this).data('product-id');
            const stockInput = $(`.stockQuantityInput[data-product-id="${productId}"]`);
            const currentQuantity = parseInt(stockInput.val());

            // Check if the current stock quantity is already 0
            if (currentQuantity === 0) {
                toastr.info('The product is already marked as Out of Stock.');
                return; // Exit the function without making the AJAX request
            }

            // Send AJAX request
            $.ajax({
                url: "{{route('frontend.supplier.updateStockQuantity')}}",
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    stock_quantity: newQuantity,
                    product_id: productId
                },
                beforeSend: function () {
                    $(".loderClass").show();
                },
                complete: function () {
                    $(".loderClass").hide();
                },
                success: function (response) {
                    toastr.success('The product has been marked as Out of Stock.');
                    $(`.stockQuantityInput[data-product-id="${productId}"]`).val(newQuantity);
                },
                error: function (xhr) {
                    toastr.error('Failed to update stock quantity. Please try again.');
                }
            });
        });
    });
    // for qty
    $(document).ready(function () {
        let debounceTimeout;
        // Handle the edit quantity button click event
        $(document).on('click', '.editQty', function () {
            const productId = $(this).data('product-id');
            const inputField = $(`.stockQuantityInput[data-product-id="${productId}"]`);
            inputField.focus();
            let newQuantity = inputField.val().replace(/^0+/, '');
            if (newQuantity === '') {
                newQuantity = 0;
            }

            inputField.val(newQuantity);
            const len = inputField.val().length;
            inputField[0].setSelectionRange(len, len);
        });
    });

    $(document).ready(function() {

        const maxAdditionalImages = 2;
        let selectedMainImage = null;
        let selectedAdditionalImages = [];
        let selectedVideo = null;
        let currentProductId = null;

        $(document).on('click', '.open-modal-btn', function () {
            currentProductId = this.getAttribute('data-product-id');
        });

        $('#productImageToggle').on('hidden.bs.modal', function () {
            // Reset focus to a safe element outside the modal
            document.activeElement.blur();
            // Optionally, use 'inert' attribute instead of 'aria-hidden'
            this.setAttribute('inert', 'true');
            this.removeAttribute('aria-hidden');

            $('.main-image').removeClass('main-image-exiest');
            $('.additional-image').removeClass('addition-image-exiest');
        });

        $('#productImageToggle').on('shown.bs.modal', function () {
            // Remove 'inert' attribute when modal is displayed
            this.removeAttribute('inert');
            this.setAttribute('aria-hidden', 'false');
        });

        const modal = document.getElementById("productImageToggle");

        modal.addEventListener("hidden.bs.modal", function () {

            // Reset the main image
            if (selectedMainImage) {
                selectedMainImage = null;
                    document.querySelector(".main-image").src = "{{ asset('img/frontend/image_photo.svg') }}";
                    // Remove the 'active-main' class from any selected image
                    const activeMainBox = document.querySelector(".gallery-box.active-main");
                    if (activeMainBox) {
                        activeMainBox.classList.remove("active-main");
                        const icon = activeMainBox.querySelector('.selectimageIcon');
                        if (icon) {
                            icon.style.display = 'none';
                        }
                    }
            }

            // Reset the additional images
            if (selectedAdditionalImages.length > 0) {
                selectedAdditionalImages = [];
                const additionalImages = document.querySelectorAll(".additional-image");
                additionalImages.forEach((img) => {
                    img.src = "{{ asset('img/frontend/image_photo.svg') }}";
                });

                const activeAdditionalBoxes = document.querySelectorAll(".gallery-box.active-additional");
                    activeAdditionalBoxes.forEach((box) => {
                        box.classList.remove("active-additional");
                        const icon = box.querySelector('.selectimageIcon');
                        if (icon) {
                            icon.style.display = 'none';
                        }
                    });
            }

            // Reset the video
            if (selectedVideo) {
                selectedVideo = null;
                document.querySelector(".video-thumbnail").src = "{{ asset('img/frontend/image_video.svg') }}";
                const activeVideoBox = document.querySelector(".gallery-box.active-video");
                if (activeVideoBox) {
                activeVideoBox.classList.remove("active-video");
                }
            }
        });

        $(document).on('click','.cancel-media',function(){

            $('.main-image').removeClass('main-image-exiest');
            $('.additional-image').removeClass('addition-image-exiest');
        });

        $(document).on('click','.media-modal-close',function(){
            $('.main-image').removeClass('main-image-exiest');
            $('.additional-image').removeClass('addition-image-exiest');
        });

        $(document).on('click', '.productImageimg', function (e) {
            e.preventDefault();

            const productId = $(this).data('product-id');
            var baseUrl = "{{ url('/') }}";

            $.ajax({
                url: "{{ route('frontend.supplier.getProductImage') }}",
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    productId: productId
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function () {
                    $(".loderClass").show();
                },
                complete: function () {
                    $(".loderClass").hide();
                },
                success: function (data) {
                    if (data.images.length > 0) {
                        let firstImageUrl = `${baseUrl}/storage/productMediaLibrary/${data.images[0].image_url}`;

                        const imagefirstExtension = firstImageUrl.split('.').pop().toLowerCase();

                        if(imagefirstExtension =='jpg' || imagefirstExtension =='jpeg' || imagefirstExtension =='png'){
                            $('.main-image').attr('src', firstImageUrl);
                            $('.main-image').attr('data-image-id', data.images[0].id).addClass('main-image-exiest');
                            $('.main-image').closest('.select-imgbox').find('.delete-image').attr('data-image-id', data.images[0].id);
                            $('.main-image').closest('.select-imgbox').find('.delete-image').attr('data-product-id', data.images[0].product_id);

                            $(".selectimageIcon").hide();
                            $(".gallery-box").removeClass("active-main");
                            selectedMainImage = firstImageUrl;

                            $(".selectable-media").each(function () {
                                let mediaSrc = $(this).attr("src").trim(); // Trim to avoid minor mismatches
                                if (firstImageUrl === mediaSrc) {
                                    let icon = $(this).closest('.gallery-box').find('.selectimageIcon');

                                    if (icon.length) {
                                        icon.css('display', 'flex');
                                        $(this).closest('.gallery-box').addClass('active-main');
                                    }
                                }
                            });
                        }else{
                            $('.video-thumbnail').attr('src', firstImageUrl).prop('controls', true);

                                $(".selectable-media").each(function () {
                                    let mediaSrc = $(this).attr("src").trim();
                                    if (firstImageUrl === mediaSrc) {
                                        let icon = $(this).closest('.gallery-box').find('.selectimageIcon');
                                        selectedVideo = firstImageUrl;
                                        $(this).closest('.gallery-box').addClass('active-additional');
                                    }
                                });
                        }

                        let additionalImages = $('.additional-image');

                        let imageIndex = 0;

                        for (let i = 1; i < data.images.length; i++) {
                            if (!data.images[i] || !data.images[i].image_url) continue;

                            const imageUrl = data.images[i].image_url;
                            const fullImageUrl = `${baseUrl}/storage/productMediaLibrary/${imageUrl}`;
                            const imageExtension = imageUrl.split('.').pop().toLowerCase();

                            if (imageExtension === 'mp4') {
                                $('.video-thumbnail').attr('src', fullImageUrl).prop('controls', true);
                                $('.video-delete').attr('data-product-id', data.images[i].product_id);
                                $('.video-delete').attr('data-image-id', data.images[i].id);

                                $(".selectable-media").each(function () {
                                    let mediaSrc = $(this).attr("src").trim();
                                    if (fullImageUrl === mediaSrc) {
                                        let icon = $(this).closest('.gallery-box').find('.selectimageIcon');
                                        selectedVideo = fullImageUrl;
                                        //$(this).closest('.gallery-box').addClass('active-additional');
                                        if (icon.length) {
                                            icon.css('display', 'flex');
                                            $(this).closest('.gallery-box').addClass('active-additional');
                                            $('.video-hide').hide();
                                            $('.video-show').show();
                                        }
                                    }
                                });
                            } else if (imageIndex < additionalImages.length) { // Ensuring this only updates available images
                                let additionalImage = additionalImages.eq(imageIndex); // Pick the correct image element

                                if (additionalImage.length > 0) {
                                    additionalImage.attr('src', fullImageUrl);
                                    additionalImage.attr('data-image-id', data.images[i].id).addClass('addition-image-exiest');
                                    additionalImage.closest('.select-imgbox').find('.delete-image').attr('data-image-id', data.images[i].id);
                                    additionalImage.closest('.select-imgbox').find('.delete-image').attr('data-product-id', data.images[i].product_id);

                                    $(".selectable-media").each(function () {
                                        let mediaSrc = $(this).attr("src").trim();
                                        if (fullImageUrl === mediaSrc) {
                                            let icon = $(this).closest('.gallery-box').find('.selectimageIcon');
                                            selectedAdditionalImages.push(fullImageUrl);
                                            if (icon.length) {
                                                icon.css('display', 'flex');
                                                $(this).closest('.gallery-box').addClass('active-additional');
                                            }
                                        }
                                    });
                                } else {
                                    console.warn(`No .additional-image element found for index ${imageIndex}`);
                                }

                                imageIndex++; // Move to the next available image slot
                            }
                        }
                        if(selectedMainImage){
                            mainCount ='1';
                        }else{
                            mainCount ='0';
                        }
                        let coutMainText =`(${mainCount}/1)`;
                        let countText = `(${selectedAdditionalImages.length}/${maxAdditionalImages})`;
                        $('.main-image-count').text(coutMainText);
                        $('#addtional-count').text(countText);
                    } else {
                        $('.main-image').attr('src', '{{ asset('img/frontend/image_photo.svg') }}');
                        $('.additional-image').attr('src', '{{ asset('img/frontend/image_photo.svg') }}');
                    }
                },

                error: function (error) {
                    console.error('Error fetching product images:', error);
                }
            });
        });



        $(document).on('click', '.delete-image', function(e) {
            e.preventDefault();
            const deleteButton = $(this);
            const imageId = deleteButton.attr('data-image-id');
            const productID =deleteButton.attr('data-product-id');


            var baseUrl = "{{ url('/') }}";

            if($(this).hasClass('video-delete')){
                let imgSrc =deleteButton.closest('.select-exstingimg').find('.select-exstingimg-data video').attr('src');
                if (imageId) {
                            $.ajax({
                                url: "{{ route('frontend.supplier.deleteProductImage') }}",
                                method: 'DELETE',
                                data: {
                                    _token: '{{ csrf_token() }}',
                                    imageId: imageId
                                },
                                beforeSend: function () {
                                    $(".loderClass").show();
                                },
                                complete: function () {
                                    $(".loderClass").hide();
                                },
                                success: function(response) {

                                    if (response.success) {
                                        if (response.first_image) {
                                            let imageUrl = `${baseUrl}/storage/productMediaLibrary/${response.first_image.image_url}`;
                                            let allowedExtensions = /(\.jpg|\.jpeg|\.png)$/i;

                                                if (allowedExtensions.test(imageUrl)) {
                                                    let row = $('#manageStocklistTab tr').filter(function () {
                                                            return $(this).find('.open-modal-btn').attr('data-product-id') == response.first_image.product_id;
                                                        });
                                                        row.find('.open-modal-btn img').attr("src",imageUrl);
                                                } else {
                                                    let row = $('#manageStocklistTab tr').filter(function () {
                                                            return $(this).find('.open-modal-btn').attr('data-product-id') == response.first_image.product_id;
                                                        });
                                                        row.find('.open-modal-btn img').attr("src",'{{ asset('img/frontend/image_photo.svg') }}');
                                                }
                                        }else{
                                            let row = $('#manageStocklistTab tr').filter(function () {
                                                return $(this).find('.open-modal-btn').attr('data-product-id') == productID;
                                            });
                                            row.find('.open-modal-btn img').attr("src",'{{ asset('img/frontend/image_photo.svg') }}' );
                                        }

                                        deleteButton.closest('.select-imgbox').find('.video-hide').show();
                                        deleteButton.closest('.select-imgbox').find('.video-show').hide();
                                        deleteButton.closest('.select-imgbox').find('.video-show').attr('src','');
                                        deleteButton.attr('data-image-id', '');
                                        deleteButton.attr('data-product-id', '');
                                        $(".selectable-media").each(function () {
                                            let mediaSrc = $(this).attr("src").trim(); // Use trim to prevent minor mismatches
                                            if (imgSrc === mediaSrc) {
                                                let icon = $(this).closest('.gallery-box').find('.selectimageIcon');
                                                if (icon.length) {
                                                    icon.css('display', 'none');
                                                    if(deleteButton.closest('.select-exstingimg').find('.select-exstingimg-data img').hasClass('main-image')){
                                                        $(this).closest('.gallery-box').removeClass('active-main');
                                                        deleteButton.closest('.select-exstingimg').find('.select-exstingimg-data img').removeClass('main-image-exiest');
                                                        deleteButton.closest('.select-imgbox').find('.main-image').attr('src', '{{ asset('img/frontend/image_photo.svg') }}');
                                                        selectedMainImage = null;

                                                        if(selectedMainImage){
                                                            mainCount ='1';
                                                        }else{
                                                            mainCount ='0';
                                                        }
                                                        let coutMainText =`(${mainCount}/1)`;
                                                        $('.main-image-count').text(coutMainText);
                                                    }else{
                                                        $(this).closest('.gallery-box').removeClass('active-additional');
                                                            deleteButton.closest('.select-exstingimg').find('.select-exstingimg-data img').removeClass('addition-image-exiest');
                                                            // if (selectedAdditionalImages && selectedAdditionalImages.length > 0) {
                                                            //     selectedAdditionalImages = selectedAdditionalImages.filter(function(item) {
                                                            //         return item !== imgSrc; // Keep everything except the value to remove
                                                            //     });
                                                            //     let countText = `(${selectedAdditionalImages.length}/${maxAdditionalImages})`;
                                                            //     $('#addtional-count').text(countText);
                                                            // }
                                                            selectedVideo = null;
                                                    }

                                                }
                                            }
                                        });
                                    }
                                },
                                error: function(error) {
                                    console.error('Error deleting the image:', error);
                                }
                            });

                    } else {
                        $(this).closest('.select-exstingimg').find('.select-exstingimg-data img').attr('src', '{{ asset('img/frontend/image_photo.svg') }}');
                            $(".selectable-media").each(function () {
                                    let mediaSrc = $(this).attr("src").trim(); // Use trim to prevent minor mismatches
                                    if (imgSrc === mediaSrc) {
                                        let icon = $(this).closest('.gallery-box').find('.selectimageIcon');
                                        if (icon.length) {
                                            icon.css('display', 'none');
                                            selectedMainImage = null;
                                            if(deleteButton.closest('.select-exstingimg').find('.select-exstingimg-data img').hasClass('main-image')){
                                                $(this).closest('.gallery-box').removeClass('active-main');
                                                deleteButton.closest('.select-exstingimg').find('.select-exstingimg-data img').removeClass('main-image-exiest');
                                            }else{
                                                $(this).closest('.gallery-box').removeClass('active-additional');
                                                deleteButton.closest('.select-exstingimg').find('.select-exstingimg-data img').removeClass('addition-image-exiest');
                                                if (selectedAdditionalImages && selectedAdditionalImages.length > 0) {
                                                    selectedAdditionalImages = selectedAdditionalImages.filter(function(item) {
                                                        return item !== imgSrc; // Keep everything except the value to remove
                                                    });
                                                }
                                                let countText = `(${selectedAdditionalImages.length}/${maxAdditionalImages})`;
                                                $('#addtional-count').text(countText);
                                            }
                                        }
                                    }
                            });
                    }
            }else{
                let imgSrc =deleteButton.closest('.select-exstingimg').find('.select-exstingimg-data img').attr('src');
                    if (imageId) {
                            $.ajax({
                                url: "{{ route('frontend.supplier.deleteProductImage') }}",
                                method: 'DELETE',
                                data: {
                                    _token: '{{ csrf_token() }}',
                                    imageId: imageId
                                },
                                beforeSend: function () {
                                    $(".loderClass").show();
                                },
                                complete: function () {
                                    $(".loderClass").hide();
                                },
                                success: function(response) {

                                    if (response.success) {
                                        if (response.first_image) {
                                            let imageUrl = `${baseUrl}/storage/productMediaLibrary/${response.first_image.image_url}`;
                                            let allowedExtensions = /(\.jpg|\.jpeg|\.png)$/i;

                                                if (allowedExtensions.test(imageUrl)) {
                                                    let row = $('#manageStocklistTab tr').filter(function () {
                                                            return $(this).find('.open-modal-btn').attr('data-product-id') == response.first_image.product_id;
                                                        });
                                                        row.find('.open-modal-btn img').attr("src",imageUrl);
                                                } else {
                                                    let row = $('#manageStocklistTab tr').filter(function () {
                                                            return $(this).find('.open-modal-btn').attr('data-product-id') == response.first_image.product_id;
                                                        });
                                                        row.find('.open-modal-btn img').attr("src",'{{ asset('img/frontend/image_photo.svg') }}');
                                                }
                                        }else{
                                            let row = $('#manageStocklistTab tr').filter(function () {
                                                return $(this).find('.open-modal-btn').attr('data-product-id') == productID;
                                            });
                                            row.find('.open-modal-btn img').attr("src",'{{ asset('img/frontend/image_photo.svg') }}' );
                                        }

                                        deleteButton.closest('.select-imgbox').find('.additional-image').attr('src', '{{ asset('img/frontend/image_photo.svg') }}');
                                        deleteButton.attr('data-image-id', '');
                                        deleteButton.attr('data-product-id', '');
                                        $(".selectable-media").each(function () {
                                            let mediaSrc = $(this).attr("src").trim(); // Use trim to prevent minor mismatches
                                            if (imgSrc === mediaSrc) {
                                                let icon = $(this).closest('.gallery-box').find('.selectimageIcon');
                                                if (icon.length) {
                                                    icon.css('display', 'none');
                                                    if(deleteButton.closest('.select-exstingimg').find('.select-exstingimg-data img').hasClass('main-image')){
                                                        $(this).closest('.gallery-box').removeClass('active-main');
                                                        deleteButton.closest('.select-exstingimg').find('.select-exstingimg-data img').removeClass('main-image-exiest');
                                                        deleteButton.closest('.select-imgbox').find('.main-image').attr('src', '{{ asset('img/frontend/image_photo.svg') }}');
                                                        selectedMainImage = null;

                                                        if(selectedMainImage){
                                                            mainCount ='1';
                                                        }else{
                                                            mainCount ='0';
                                                        }
                                                        let coutMainText =`(${mainCount}/1)`;
                                                        $('.main-image-count').text(coutMainText);
                                                    }else{
                                                        $(this).closest('.gallery-box').removeClass('active-additional');
                                                        deleteButton.closest('.select-exstingimg').find('.select-exstingimg-data img').removeClass('addition-image-exiest');
                                                        if (selectedAdditionalImages && selectedAdditionalImages.length > 0) {
                                                        selectedAdditionalImages = selectedAdditionalImages.filter(function(item) {
                                                            return item !== imgSrc; // Keep everything except the value to remove
                                                        });
                                                        let countText = `(${selectedAdditionalImages.length}/${maxAdditionalImages})`;
                                                        $('#addtional-count').text(countText);
                                                    }
                                                    }

                                                }
                                            }
                                        });
                                    }
                                },
                                error: function(error) {
                                    console.error('Error deleting the image:', error);
                                }
                            });

                    } else {
                        $(this).closest('.select-exstingimg').find('.select-exstingimg-data img').attr('src', '{{ asset('img/frontend/image_photo.svg') }}');
                            $(".selectable-media").each(function () {
                                    let mediaSrc = $(this).attr("src").trim(); // Use trim to prevent minor mismatches
                                    if (imgSrc === mediaSrc) {
                                        let icon = $(this).closest('.gallery-box').find('.selectimageIcon');
                                        if (icon.length) {
                                            icon.css('display', 'none');
                                            if(deleteButton.closest('.select-exstingimg').find('.select-exstingimg-data img').hasClass('main-image')){
                                                selectedMainImage = null;
                                                $(this).closest('.gallery-box').removeClass('active-main');
                                                deleteButton.closest('.select-exstingimg').find('.select-exstingimg-data img').removeClass('main-image-exiest');
                                            }else{
                                                $(this).closest('.gallery-box').removeClass('active-additional');
                                                deleteButton.closest('.select-exstingimg').find('.select-exstingimg-data img').removeClass('addition-image-exiest');
                                                if (selectedAdditionalImages && selectedAdditionalImages.length > 0) {
                                                    selectedAdditionalImages = selectedAdditionalImages.filter(function(item) {
                                                        return item !== imgSrc; // Keep everything except the value to remove
                                                    });
                                                }
                                                let countText = `(${selectedAdditionalImages.length}/${maxAdditionalImages})`;
                                                $('#addtional-count').text(countText);
                                            }
                                        }
                                    }
                            });
                    }
            }


        });

        $(document).on('click', '.selectable-media', function(e) {
            e.preventDefault();

            if (!$(this).closest('.active-main').length && !$(this).closest('.active-additional').length) {
                let selectImgs =$(this).attr('src');
                const parentBox = $(this).closest(".gallery-box");
                const type = parentBox.data("type");
                // Handle selection of images or video
                if (type === "image") {
                    if(!$('.main-image').hasClass('main-image-exiest')){
                        $('.main-image').addClass('main-image-exiest');
                        $('.main-image').attr('src',selectImgs);
                        $(this).siblings('.selectimageIcon').css('display', 'flex');
                        $(this).parent().addClass('active-main');
                        selectedMainImage =selectImgs;
                    }else{
                        if(selectedAdditionalImages && selectedAdditionalImages.length < maxAdditionalImages){
                            $(this).siblings('.selectimageIcon').css('display', 'flex');
                            $(this).parent().addClass('active-additional');
                            $('.additional-image').each(function() {
                                if (!$(this).hasClass('addition-image-exiest')) {
                                    $(this).addClass('addition-image-exiest');
                                    $(this).attr('src',selectImgs);
                                    return false;
                                }
                            });
                            selectedAdditionalImages.push(selectImgs);
                            selectedMainImage =$('.main-image-exiest').attr('src');
                            let countText = `(${selectedAdditionalImages.length}/${maxAdditionalImages})`;
                            $('#addtional-count').text(countText);
                        }else{
                            toastr.error('You can only add up to 2 additional images and 1 video.');

                        }
                    }
                } else if (type === "video") {
                    $('.video-thumbnail').attr('src',selectImgs);
                    $('.video-hide').hide();
                    $('.video-show').show();
                    selectedVideo=selectImgs;
                    $(this).parent().addClass('active-additional');
                    $(this).siblings('.selectimageIcon').css('display', 'flex');
                }
            }

        });

        // Handle the 'Add stocklist' button click
        document.querySelector(".stck-ftr").addEventListener("click", function (e) {
            e.preventDefault();
            // Create FormData to send images, video, and product ID
            const formData = new FormData();

            // Add the selected product ID
            if (currentProductId) {
                formData.append('product_id', currentProductId);
            }

            if (selectedMainImage !== "" && selectedMainImage !== null && selectedMainImage !== undefined) {
                formData.append('main_image', selectedMainImage);
            }else{
              toastr.error('Please select at least one image to upload as the main product image.');
                return false;
            }

            // Always add selected additional images (even if it's just one)
            if (selectedAdditionalImages && selectedAdditionalImages.length > 0) {
                selectedAdditionalImages.forEach((image) => {
                    formData.append('additional_images[]', image);
                });
            }

            // Add selected video
            if (selectedVideo) {
                formData.append('video', selectedVideo);
            }

            formData.forEach((value, key) => {
                console.log(key, value);
            });

            $.ajax({
                url: "{{ route('frontend.supplier.uploadProductMedia') }}",
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                beforeSend: function () {
                    $(".loderClass").show();
                },
                complete: function () {
                    $(".loderClass").hide();
                },
                success: function(data) {
                    $('#productImageToggle').modal('hide');

                    // Reset main image display
                    const modalButton = document.querySelector(`[data-product-id="${currentProductId}"]`);
                    if (modalButton) {
                        const imgElement = modalButton.querySelector('img');
                        if (imgElement) {
                            imgElement.src = selectedMainImage;
                        }
                    }

                    // Reset the form or display a success message
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);  // Handle error
                }
            });
        });

        $(document).on('click', '.filtring-dategallery .delete-media', function () {
            let mediaId = $(this).data('id');
            $.ajax({
                url: "{{ route('frontend.supplier.mediaDestroy') }}",
                type: 'DELETE',
                data: {
                    mediaId: mediaId,
                    _token: '{{ csrf_token() }}' // Include CSRF token
                },
                success: function (response) {
                    if (response.success) {
                        toastr.success(response.message);
                        $('div[data-id="' + mediaId + '"]').remove();
                    } else {
                        toastr.success(response.message);
                    }
                },
                error: function (xhr) {
                    toastr.error('An error occurred while deleting the media item.');
                }
            });
        });

    });
    function truncateText(text, maxLength) {
    return text.length > maxLength ? text.substring(0, maxLength) + "..." : text;
}
</script>
@endsection
