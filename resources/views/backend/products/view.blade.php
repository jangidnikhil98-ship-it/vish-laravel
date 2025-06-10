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
                            <li class="breadcrumb-item"><a href="{{route('admin.products.index')}}">Products</a></li>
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
                                <td><strong>Product Name</strong></td>
                                <td>{{$product->product_name}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Description</strong></td>
                                <td>{!! $product->description !!}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>SKU</strong></td>
                                <td>{{$product->sku}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Price</strong></td>
                                <td>{{$product->price}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Discount</strong></td>
                                <td>{{$product->discount}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Stock Quantity</strong></td>
                                <td>{{$product->stock_quantity}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Width (cm)</strong></td>
                                <td>{{$product->width}}</td>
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
                                    @if( $product->status == 'active')
                                    <a class="badge rounded-pill badge-success p-2 " data-status="{{$product->status}}" >
                                        Active
                                    </a>
                                    @elseif($product->status == 'inactive')
                                        <a class="badge rounded-pill badge-primary p-2" data-status="{{$product->status}}" >
                                            Inactive
                                        </a>
                                    @endif
                                </td>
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










