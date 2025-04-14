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
                    </div>


                </div>
                <div class="table-responsive custom-scrollbar">
                    <table class="table userTable">
                        <thead>
                            <tr class="border-bottom-primary">
                                <th scope="col">S.No</th>
                                <th scope="col">Product Name</th>
                                <th scope="col">SKU</th>
                                <th scope="col">Material Type</th>
                                <th scope="col">Stock Quantity</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($productsList->count() > 0)
                            @foreach($productsList as $key => $data)
                            <tr class="border-bottom-secondary jsgrid ">
                                <th scope="row">{{$key+1}}</th>
                                <td class="userID" data-userID="{{$data->id}}" style="width: 20%">{{$data->product_name}}</td>
                                <td>{{$data->sku}}</td>
                                <td style="width: 20%">{{$data->material_type}}</td>
                                <td>{{$data->stock_quantity}}</td>
                                <td class="project-state" style="width: 10%">
                                    <select class="form-select form-select-lg  badge rounded-pill p-2 productStatus" name="productStatus" data-id="{{ $data->id }}"  maxlength="191">
                                        <option value="">Select Status</option>
                                        <option value="APPROVED" @if($data->status == 'APPROVED') selected @endif class="badge-success">APPROVED</option>
                                        <option value="DECLINED" @if($data->status == 'DECLINED') selected @endif class="badge-danger">DECLINED</option>
                                        <option value="VERIFIED" @if($data->status == 'VERIFIED') selected @endif class="badge-primary">VERIFIED</option>
                                        <option value="WAITING FOR APPROVAL" @if($data->status == 'WAITING FOR APPROVAL') selected @endif class="badge-info">WAITING FOR APPROVAL</option>
                                    </select>
                                </td>
                                <td class="jsgrid-cell jsgrid-control-field jsgrid-align-center">
                                    <a class="btn btn-pill btn-info btn-air-info btn-air-info btn-sm"
                                        href="{{ route('admin.products.view', $data->id) }}">View</a>
                                    <a class="btn btn-pill btn-secondary btn-air-secondary btn-air-secondary btn-sm"
                                        href="javascript:void(0)">Edit</a>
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

<script>
    $(document).ready(function() {
        $(document).on('click','.verifyChange',function(){
            let statusValue =$(this).attr('data-status');
            let userID = $(this).closest('tr').find('.userID').data('userid');
            let statuUpdate =0;
            let that = $(this);
            if(statusValue == 1){
                statuUpdate =0;
            }else{
                statuUpdate =1;
            }

            $.ajax({
                url: "{{ route('admin.update-verification-status') }}",
                type: "POST",
                data: {
                    "userID":userID,
                    "statusValue":statuUpdate
                },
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
                    if (response.status ==true) {
                        if (statusValue == 1) {
                            that.removeClass('badge-success').addClass('badge-danger').text('Unverified').attr('data-status', '0');
                        } else {
                            that.removeClass('badge-danger').addClass('badge-success').text('Verified').attr('data-status', '1');
                        }
                    }
                },
                error: function(xhr) {
                    console.error('An error occurred:', xhr);
                }
            });
        });

        $('.productStatus').each(function () {
                updateSelectBoxClass(this);
        });


        $(document).on('change', '.productStatus', function () {
                var productId = $(this).data('id');
                var status = $(this).val();

                if(status !=''){
                    updateSelectBoxClass(this);
                    $.ajax({
                        url: "{{ route('admin.products.changeStatus') }}",
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            id: productId,
                            status: status
                        },
                        success: function (response) {
                            if (response.success) {
                                //alert(response.message);
                            } else {
                                alert('Failed to update status.');
                            }
                        },
                        error: function () {
                            alert('Something went wrong.');
                        }
                    });
                }
            });

        function updateSelectBoxClass(selectBox) {
            var selectedOption = $(selectBox).find('option:selected');
            var selectedClass = selectedOption.attr('class');
            $(selectBox).removeClass('badge-success badge-danger badge-primary badge-info');
            if (selectedClass) {
                $(selectBox).addClass(selectedClass);
            }
        }
    });
</script>


@endsection
