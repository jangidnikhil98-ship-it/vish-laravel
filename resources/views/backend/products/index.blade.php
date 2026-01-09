@extends('backend.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-xl-4 col-sm-7 box-col-3">
                <h3>Products</h3>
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
                    <li class="breadcrumb-item active">Products</li>
                </ol>
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid basic_table">
    <div class="row">
        @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-6">
                            {{ html()->form('GET', route('admin.products.index'))->class('form-horizontal')->open()
                            }}
                            <div class="input-group serch-data">
                                {{
                                html()->text('keyword',app('request')->query('keyword'))->class('form-control
                                mr-2 btn-pill search-input')->placeholder('Search by product name, sku, material type')
                                }}
                                <span class="input-group-btn">
                                    <button class="btn btn-info btn-pill" type="submit" title="Search User">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <a href="{{ route('admin.products.index') }}" class="ml-1">
                                    <span class="input-group-btn">
                                        <button class="btn btn-danger btn-pill" type="button" title="Refresh page">
                                            <i class="fa fa-repeat"></i>
                                        </button>
                                    </span>
                                </a>
                            </div>
                            {{ html()->form()->close() }}
                        </div>
                        <div class="col-md-6">
                            <div class="card-tools">
                                <a class="btn btn-pill btn-success btn-air-success btn-air-success create-btn"
                                    href="{{ route('admin.products.addProduct') }}">Add Product</a>
                            </div>
                        </div>
                    </div>


                </div>
                <div class="table-responsive custom-scrollbar">
                    <table class="table userTable">
                        <thead>
                            <tr class="border-bottom-primary">
                                <th scope="col">S.No</th>
                                <th scope="col">Product Name</th>
                                <th scope="col">SKU</th>
                                <th scope="col">price</th>
                                <th scope="col">discount</th>
                                <th scope="col">Stock Quantity</th>
                                <th scope="col">Product Type</th>
                                <th scope="col">Image</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($productsList->count() > 0)
                            @foreach($productsList as $key => $data)
                            <tr class="border-bottom-secondary jsgrid ">
                                <th scope="row">{{$key+1}}</th>
                                <td class="userID" data-userID="{{$data->id}}" style="width: 10%">
                                    {{$data->product_name}}</td>
                                <td  style="width: 10%" >{{$data->sku}}</td>
                                <td style="width: 10%">{{$data->price}}</td>
                                <td>{{$data->discount}}</td>
                                <td style="width: 10%">{{$data->stock_quantity}}</td>
                                <td style="width: 5%">{{$data->product_type ?? ''}}</td>
                                <td style="width: 10%">
                                    @if($data->mainImage) {{-- Check if main image exists --}}
                                    <img src="{{ asset('storage/' . $data->mainImage->image_url) }}"
                                        alt="{{ $data->product_name }}" width="100" height="100"
                                        style="object-fit: cover;">
                                    @else
                                    <span class="text-muted">No Image</span>
                                    @endif
                                </td>
                                <td class="project-state" style="width: 5%">
                                    @if($data->status === 'active')
                                    <a class="badge rounded-pill badge-success p-2 changeStatuss"
                                        data-id="{{ $data->id}}" data-table="products" data-status="0">
                                        Active
                                    </a>
                                    @else
                                    <a class="badge rounded-pill badge-danger p-2 changeStatuss"
                                        data-id="{{ $data->id}}" data-table="products" data-status="1">
                                        Inactive
                                    </a>
                                    @endif
                                </td>
                                <td class="jsgrid-cell jsgrid-control-field jsgrid-align-center">
                                    <a class="btn btn-pill btn-info btn-air-info btn-air-info btn-sm"
                                        href="{{ route('admin.products.view', $data->id) }}">View</a>
                                    <a class="btn btn-pill btn-secondary btn-air-secondary btn-air-secondary btn-sm"
                                        href="{{ route('admin.products.editProduct', $data->id) }}">Edit</a>
                                    <a class="btn btn-pill btn-danger btn-air-danger btn-sm delete-btn deleteRecord"
                                        data-id="{{ $data->id }}"
                                        href="{{route('admin.products.delete',$data->id)}}">Delete</a>
                                </td>
                            </tr>
                            @endforeach
                            @else
                            <tr class="border-bottom-secondary">
                                <td colspan="8" style="text-align: center;">No Records Found</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                    <div class="pagination">
                        {!! $productsList->appends($_GET)->links('backend.includes.partials.pagination') !!}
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
    $(document).on('click', '.changeStatuss', function(e) {
        e.preventDefault();
        
        var element = $(this);
        var id = element.data('id');
        var table = element.data('table');
        var status = element.data('status');
        var url = "{{ route('admin.products.changeStatus') }}"; // Defined URL here
        
        $.ajax({
            url: url, // Using the defined route
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                id: id,
                table: table,
                status: status
            },
            success: function(response) {
                if (response.success) {
                    // Toggle the status and update the UI
                    if (status == 1) {
                        element.removeClass('badge-danger').addClass('badge-success');
                        element.data('status', 0);
                        element.text('Active');
                    } else {
                        element.removeClass('badge-success').addClass('badge-danger');
                        element.data('status', 1);
                        element.text('Inactive');
                    }
                    
                    // Optional: Reload the page or specific section
                    // location.reload();
                } else {
                    alert(response.message || 'Failed to update status.');
                }
            },
            error: function(xhr) {
                alert('Error: ' + (xhr.responseJSON?.message || 'Something went wrong.'));
            }
        });
    });
});
</script>


@endsection