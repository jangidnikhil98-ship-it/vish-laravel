@extends('backend.layouts.app')

@section('content')

<div class="container-fluid">
  <div class="page-title">
    <div class="row">
      <div class="col-xl-4 col-sm-7 box-col-3">
        <h3>Product Details</h3>
      </div>
      <div class="col-xl-3 col-sm-5 box-col-4">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <a href="{{ route('admin.dashboard') }}">Home</a>
          </li>
          <li class="breadcrumb-item">
            <a href="{{ route('admin.products.index') }}">Products</a>
          </li>
          <li class="breadcrumb-item active">View</li>
        </ol>
      </div>
    </div>
  </div>
</div>

<div class="container-fluid">
  <div class="row">
    <div class="col-sm-12">
      <div class="card">
        <div class="card-body">

          <table class="table table-bordered">
            <tbody>

              <tr>
                <td width="25%"><strong>ID</strong></td>
                <td>{{ $product->id }}</td>
              </tr>

              <tr>
                <td><strong>Product Name</strong></td>
                <td>{{ $product->product_name }}</td>
              </tr>

              <tr>
                <td><strong>Description</strong></td>
                <td>{!! $product->description !!}</td>
              </tr>

              <tr>
                <td><strong>SKU</strong></td>
                <td>{{ $product->sku }}</td>
              </tr>

              <tr>
                <td><strong>Price</strong></td>
                <td>{{ $product->price }}</td>
              </tr>

              <tr>
                <td><strong>Discount</strong></td>
                <td>{{ $product->discount }}</td>
              </tr>

              <tr>
                <td><strong>Stock Quantity</strong></td>
                <td>{{ $product->stock_quantity }}</td>
              </tr>

              <tr>
                <td><strong>Width (cm)</strong></td>
                <td>{{ $product->width }}</td>
              </tr>

              <tr>
                <td><strong>Product Type</strong></td>
                <td>{{ $product->product_type ?? '-' }}</td>
              </tr>

              <!-- MAIN IMAGE -->
              <tr>
                <td><strong>Main Image</strong></td>
                <td>
                  @php
                  $mainImage = $product->productImage->where('image_type', 1)->first();
                  @endphp

                  @if($mainImage)
                  <img src="{{ asset('storage/'.$mainImage->image_url) }}"
                    class="img-thumbnail"
                    style="width:120px;height:120px;object-fit:cover;">
                  @else
                  <span class="text-muted">No Main Image</span>
                  @endif
                </td>
              </tr>

              <!-- ADDITIONAL IMAGES -->
              <tr>
                <td><strong>Additional Images</strong></td>
                <td>
                  <div class="d-flex flex-wrap gap-2">
                    @forelse($product->productImage->where('image_type', 2) as $image)
                    <img src="{{ asset('storage/'.$image->image_url) }}"
                      class="img-thumbnail me-2 mb-2"
                      style="width:120px;height:120px;object-fit:cover;">
                    @empty
                    <span class="text-muted">No Additional Images</span>
                    @endforelse
                  </div>
                </td>
              </tr>

              <tr>
                <td><strong>Status</strong></td>
                <td>
                  @if($product->status === 'active')
                  <span class="badge rounded-pill badge-success px-3 py-2">Active</span>
                  @else
                  <span class="badge rounded-pill badge-danger px-3 py-2">Inactive</span>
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

@endsection