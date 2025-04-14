@extends('backend.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-xl-4 col-sm-7 box-col-3">
                <h3>Buyers Supplier</h3>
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
                    <li class="breadcrumb-item active">Buyers Supplier</li>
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
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-6">
                            {{ html()->form('GET', route('admin.buyer-supplier-list'))->class('form-horizontal')->open()
                            }}
                            <div class="input-group serch-data">
                                {{
                                html()->text('keyword',app('request')->query('keyword'))->class('form-control
                                mr-2 btn-pill search-input')->placeholder('Search by name, email, company Name')
                                }}
                                <span class="input-group-btn">
                                    <button class="btn btn-info btn-pill" type="submit" title="Search User">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <a href="{{ route('admin.buyer-supplier-list') }}" class="ml-1">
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
                            </div>
                        </div>
                    </div>


                </div>
                <div class="table-responsive custom-scrollbar">
                    <table class="table userTable">
                        <thead>
                            <tr class="border-bottom-primary">
                                <th scope="col">S.No</th>
                                <th scope="col">Full Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Job Title</th>
                                <th scope="col">Company</th>
                                <th scope="col">Mobile</th>
                                <th scope="col">Status</th>
                                <th scope="col">Email verify</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($userList->count() > 0)
                            @foreach($userList as $key => $data)
                            <tr class="border-bottom-secondary jsgrid ">
                                <th scope="row">{{$key+1}}</th>
                                <td class="userID" data-userID="{{$data->id}}">{{$data->first_name.'
                                    '.$data->last_name}}</td>
                                <td>{{$data->email}}</td>
                                <td>{{$data->job_title}}</td>
                                <td>{{$data->company_name}}</td>
                                <td>{{$data->country_code.''.$data->phone}}</td>
                                <td class="project-state" style="width: 10%">
                                    @if( $data->is_active == 1)
                                    <a class="badge rounded-pill badge-success p-2 statusChange changeStatus"
                                        data-id="{{ $data->id}}" data-table="users" data-status="0"
                                        href="{{ route('admin.common.changeStatus', ['id' => $data->id]) }}">
                                        Active
                                    </a>
                                    @else
                                    <a class="badge rounded-pill badge-danger p-2 statusChange cursorPointer changeStatus"
                                        data-id="{{ $data->id}}" data-table="users" data-status="1"
                                        href="{{ route('admin.common.changeStatus', ['id' => $data->id]) }}">
                                        Inactive
                                    </a>
                                    @endif
                                </td>
                                <td style="width:10%">
                                    @if($data->is_email_verify == '1')
                                    <span class="badge rounded-pill badge-success p-2 cursorPointer verifyChange"
                                        data-status="{{$data->is_email_verify}}">Verified</span>
                                    @else
                                    <span class="badge rounded-pill badge-danger p-2 cursorPointer verifyChange"
                                        data-status="{{$data->is_email_verify}}">Unverified</span>
                                    @endif
                                </td>
                                <td class="jsgrid-cell jsgrid-control-field jsgrid-align-center">
                                    <a class="btn btn-pill btn-info btn-air-info btn-air-info btn-sm"
                                        href="{{ route('admin.user.buyerSupplierView', $data->id) }}">View</a>
                                    <a class="btn btn-pill btn-secondary btn-air-secondary btn-air-secondary btn-sm"
                                        href="{{route('admin.user.buyerSupplierEdit',$data->id)}}">Edit</a>
                                    <a class="btn btn-pill btn-danger btn-air-danger btn-sm delete-btn deleteRecord"
                                        data-id="{{ $data->id }}"
                                        href="{{route('admin.user.buyerSupplierdeleteUser',$data->id)}}">Delete</a>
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
                        {!! $userList->appends($_GET)->links('backend.includes.partials.pagination') !!}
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

    });
</script>


@endsection