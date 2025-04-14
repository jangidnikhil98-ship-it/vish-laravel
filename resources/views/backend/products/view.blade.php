@extends('backend.layouts.app')

@section('content')
        <div class="container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-xl-4 col-sm-7 box-col-3">
                      <h3>Products Details</h3>
                    </div>
                    <div class="col-5 d-none d-xl-block">
                    </div>
                    <div class="col-xl-3 col-sm-5 box-col-4">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">
                                    <svg class="stroke-icon">
                                        <use href="{{ asset('backend/svg/icon-sprite.svg#stroke-home')}}"></use>
                                    </svg></a>
                            </li>
                            <li class="breadcrumb-item"><a href="{{route('admin.news.index')}}">Products</a></li>
                            <li class="breadcrumb-item active">View</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!-- Container-fluid starts-->
        <div class="container-fluid">
            <div class="row">
              <div class="col-sm-12">
                <div class="card">
                  <div class="card-body">
                    <div class="table-responsive custom-scrollbar">
                        <table class="table">
                          <tbody>
                              <tr class="border-bottom-secondary">
                                <td><strong>Id</strong></td>
                                <td>{{$product->id}}</td>
                              </tr>
                              <tr class="border-bottom-secondary">
                                <td><strong>Supplier Name</strong></td>
                                <td>{{$product->user->first_name }} {{$product->user->last_name }}</td>
                              </tr>
                              <tr class="border-bottom-secondary">
                                <td><strong>Product Name</strong></td>
                                <td>{{$product->product_name}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Description</strong></td>
                                <td>{!! $product->description !!}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Product Type</strong></td>
                                <td>{{$product->product_type}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Company</strong></td>
                                <td>{{$product->company_name}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>PC ID</strong></td>
                                <td>{{$product->pc_id}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>SKU</strong></td>
                                <td>{{$product->sku}}</td>
                              </tr>
                              <tr class="border-bottom-secondary">
                                <td><strong>LCA Carbon</strong></td>
                                <td>{{$product->lca_carbon}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>LCA Water</strong></td>
                                <td>{{$product->lca_water}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>LCA Chemical</strong></td>
                                <td>{{$product->lca_chemical}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Fabric Name</strong></td>
                                <td>{{$product->fabric_name}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Fabric Type</strong></td>
                                <td>{{$product->fabric_type}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Material Type</strong></td>
                                <td>{{$product->material_type}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Fabric Formation</strong></td>
                                <td>{{$product->fabric_formation}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Fabric Pattern</strong></td>
                                <td>{{$product->fabric_pattern}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Yarn Name</strong></td>
                                <td>{{$product->yarn_name}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Fibre Type</strong></td>
                                <td>{{$product->fibre_type}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Fibre Name One</strong></td>
                                <td>{{$product->fibre_name_1}}  {{$product->fibre_1_percentage}}%</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Fibre Name Two</strong></td>
                                <td>{{$product->fibre_name_2}}  {{$product->fibre_2_percentage}}%</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Fibre Name Three</strong></td>
                                <td>{{$product->fibre_name_3}}  {{$product->fibre_3_percentage}}%</td>
                              </tr>
                              <tr class="border-bottom-secondary">
                                <td><strong>Fibre Name Four</strong></td>
                                <td>{{$product->fibre_name_4}}  {{$product->fibre_4_percentage}}%</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Fibre Name Five</strong></td>
                                <td>{{$product->fibre_name_5}}  {{$product->fibre_5_percentage}}%</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Price</strong></td>
                                <td>{{$product->price}} {{$product->currency}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Weight (g/cm2)</strong></td>
                                <td>{{$product->weight}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Discount</strong></td>
                                <td>{{$product->discount}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Width (cm)</strong></td>
                                <td>{{$product->width}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Stretch</strong></td>
                                <td>{{$product->stretch}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Colour</strong></td>
                                <td>{{$product->colour}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Dyed</strong></td>
                                <td>{{$product->dyed}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Depth of Shade</strong></td>
                                <td>{{$product->depth_of_shade}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Country of Origin</strong></td>
                                <td>{{$product->location_country}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Material Certification One</strong></td>
                                <td>{{$product->material_certification_1}}</td>
                              </tr>


                              <tr class="border-bottom-secondary">
                                <td><strong>Material Certification Two</strong></td>
                                <td>{{$product->material_certification_2}}</td>
                              </tr>


                              <tr class="border-bottom-secondary">
                                <td><strong>Material Certification Three</strong></td>
                                <td>{{$product->material_certification_3}}</td>
                              </tr>


                              <tr class="border-bottom-secondary">
                                <td><strong>Minimum Order QYT</strong></td>
                                <td>{{$product->minimum_order_quantity}}</td>
                              </tr>
                              <tr class="border-bottom-secondary">
                                <td><strong>Stock QYT</strong></td>
                                <td>{{$product->stock_quantity}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Sample Offering</strong></td>
                                <td>{{$product->sample_offering}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Sample Order QYT</strong></td>
                                <td>{{$product->sample_order_quantity}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Sample Price</strong></td>
                                <td>{{$product->sample_price}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Wash Dry Clean</strong></td>
                                <td>{{$product->wash_dry_clean}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Tumble Dry</strong></td>
                                <td>{{$product->tumble_dry =='1' ? 'Yes' : 'No'}}</td>
                              </tr>
                              <tr class="border-bottom-secondary">
                                <td><strong>Iron Temperature</strong></td>
                                <td>{{$product->iron_temperature}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Bleaching</strong></td>
                                <td>{{$product->bleaching}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Additional Cleaning Instructions</strong></td>
                                <td>{{$product->additional_cleaning_instructions}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Country</strong></td>
                                <td>{{$product->location_country}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>City</strong></td>
                                <td>{{$product->location_city_region}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Comment For Approval</strong></td>
                                <td>{{$product->comment_for_approval}}</td>
                              </tr>



                              <tr class="border-bottom-secondary">
                                <td><strong>Image</strong></td>
                                <td>
                                    @forelse ($product->productImage as $image)
                                    <div class='viewImg'>

                                        <img src="{{ $image->url }}" alt="{{$product->product_name}}" style="width: 120; height: auto;">
                                    </div>
                                  @empty
                                    <p>No images available for this product.</p>
                                  @endforelse
                                </td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Status</strong></td>
                                <td>
                                    @if( $product->status == 'APPROVED')
                                    <a class="badge rounded-pill badge-success p-2 " data-status="{{$product->status}}" >
                                        APPROVED
                                    </a>
                                    @elseif($product->status == 'VERIFIED')
                                        <a class="badge rounded-pill badge-primary p-2" data-status="{{$product->status}}" >
                                            VERIFIED
                                        </a>
                                    @elseif($product->status == 'WAITING FOR APPROVAL')
                                        <a class="badge rounded-pill badge-info p-2" data-status="{{$product->status}}">
                                            WAITING FOR APPROVAL
                                        </a>
                                    @else
                                        <a class="badge rounded-pill badge-danger p-2 " data-status="{{$product->status}}" >
                                            Inactive
                                        </a>
                                    @endif
                                </td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Created At</strong></td>
                                <td>{{\Carbon\Carbon::parse($product->created_at)->format('Y-m-d')}}</td>
                              </tr>
                          </tbody>
                        </table>
                      </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
@endsection










