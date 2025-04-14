@extends('backend.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-xl-4 col-sm-7 box-col-3">
                <h3>Orders</h3>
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
                    <li class="breadcrumb-item active">Orders</li>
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
                            {{ html()->form('GET', route('admin.orders.index'))->class('form-horizontal')->open()
                            }}
                            <div class="input-group serch-data">
                                {{
                                html()->text('keyword',app('request')->query('keyword'))->class('form-control
                                mr-2 btn-pill search-input')->placeholder('Search by orders id, buyer name')
                                }}
                                <span class="input-group-btn">
                                    <button class="btn btn-info btn-pill" type="submit" title="Search User">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <a href="{{ route('admin.orders.index') }}" class="ml-1">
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
                                <th scope="col">Order Id</th>
                                <th scope="col">Buyer Name</th>
                                <th scope="col">Amount</th>
                                <th scope="col">Status</th>
                                <th scope="col">Payment Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                       
                        <tbody>
                            @if($ordersList->count() > 0)
                            @foreach($ordersList as $key => $data)
                            <tr class="border-bottom-secondary jsgrid ">
                                <th scope="row">{{$key+1}}</th>
                                <td class="userID" data-userID="{{$data->id}}" style="width: 20%">{{$data->order_id}}</td>
                               

                                <td>{{ $data->user_id ? $data->user->first_name.' '.$data->user->last_name : 'N/A' }}</td> 
                                <td>£{{ $data->price}}</td> 
                           
                                <td class="project-state" style="width: 10%">
                                    <select class="form-select form-select-lg  badge rounded-pill p-2 orderStatus" name="orderStatus"
                                        data-id="{{ $data->id }}" maxlength="191">
                                        <option value="">Select Status</option>

                                        <option value="Confirmed" @if($data->order_status == 'Confirmed') selected @endif class="badge-confirmed">Confirmed
                                        </option>

                                        <option value="Unconfirmed" @if($data->order_status == 'Unconfirmed') selected @endif class="badge-unconfirmed">Unconfirmed
                                        </option>

                                        <option value="badge-in-shipment" @if($data->order_status == 'In Shipment') selected @endif class="badge-success">In Shipment
                                        </option>

                                        <option value="Delivered" @if($data->order_status == 'Delivered') selected @endif class="badge-delivered">Delivered
                                        </option>

                                        <option value="Rejected" @if($data->order_status == 'Rejected') selected @endif class="badge-rejected">Rejected
                                        </option>

                                        <option value="Cancelled" @if($data->order_status == 'Cancelled') selected @endif class="badge-canceled">Cancelled
                                        </option>
                                    </select>
                                </td>
                                <td>{{$data->payment_status}}</td>
                                <td class="jsgrid-cell jsgrid-control-field jsgrid-align-center">
                                    <a class="btn btn-pill btn-info btn-air-info btn-air-info btn-sm"
                                        href="{{ route('admin.orders.view', $data->id) }}">View</a>
                                    <a class="btn btn-pill btn-secondary btn-air-secondary btn-air-secondary btn-sm"
                                        href="javascript:void(0)">Edit</a>
                                    {{-- <a class="btn btn-pill btn-danger btn-air-danger btn-sm delete-btn deleteRecord"
                                        data-id="{{ $data->id }}"
                                        href="{{route('admin.products.delete',$data->id)}}">Delete</a> --}}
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
                        {!! $ordersList->appends($_GET)->links('backend.includes.partials.pagination') !!}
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

        $('.orderStatus').each(function () {
                updateSelectBoxClass(this);
        });


        $(document).on('change', '.orderStatus', function () {
                var orderId = $(this).data('id');
                var status = $(this).val();

                if(status !=''){
                    updateSelectBoxClass(this);
                    $.ajax({
                        url: "{{ route('admin.orders.changeStatus') }}",
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            id: orderId,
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
            $(selectBox).removeClass('badge-confirmed badge-unconfirmed badge-primary badge-delivered badge-rejected badge-canceled');
            if (selectedClass) {
                $(selectBox).addClass(selectedClass);
            }
        }
    });
</script>


@endsection
