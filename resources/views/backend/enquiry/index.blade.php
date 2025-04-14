@extends('backend.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-xl-4 col-sm-7 box-col-3">
                <h3>Enquiry</h3>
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
                    <li class="breadcrumb-item active">Enquiry</li>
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
                            {{ html()->form('GET', route('admin.enquiry.index'))->class('form-horizontal')->open() }}
                            <div class="input-group serch-data">
                                {{
                                html()->text('keyword',app('request')->query('keyword'))->class('form-control
                                mr-2 btn-pill search-input')->placeholder('Search by user name, title')
                                }}
                                <span class="input-group-btn">
                                    <button class="btn btn-info btn-pill" type="submit" title="Search User">
                                       <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <a href="{{ route('admin.enquiry.index') }}" class="ml-1">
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

                    {{-- <a class="btn btn-pill btn-success btn-air-success btn-air-success create-btn"
                        href="{{ route('admin.enquiry.create') }}">Create</a> --}}
                </div>
                <div class="table-responsive custom-scrollbar">
                    <table class="table enquiryTable">
                        <thead>
                            <tr class="border-bottom-primary">
                                <th scope="col">S.No</th>
                                <th scope="col">First Name</th>
                                <th scope="col">Last name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Phone</th>
                                <th scope="col">Image</th>
                                <th scope="col">Reason For Contact</th>
                                <th scope="col">Message</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($enquiryList->count() > 0)
                            @foreach($enquiryList as $key => $data)
                            {{-- {{dd($data);}} --}}
                            <tr class="border-bottom-secondary jsgrid ">
                                <th scope="row">{{$key+1}}</th>
                                <th scope="row">{{$data->first_name}}</th>
                                <td>{{ $data->last_name }}</td>
                                <td>{{$data->email}}</td>
                                <td>{{$data->phone}}</td>
                                <td>
                                    <img src="{{ $data->image_url ? asset($data->image_url) : asset('backend/images/no-image.jpg') }}" alt="Enquiry Image"
                                        width="120">
                                </td>
                                <td>{{$data->reason_for_contact}}</td>
                                <td>{!! Str::limit( $data->message, 100, '...') !!}</td>

                                {{-- <td class="project-state">
                                    @if( $data->is_active == 1)
                                    <a class="badge rounded-pill badge-success p-2 statusChange changeStatus"
                                        data-id="{{ $data->id}}" data-table="enquiry" data-status="0"
                                        href="{{ route('admin.common.changeStatus', ['id' => $data->id]) }}">
                                        Active
                                    </a>
                                    @else
                                    <a class="badge rounded-pill badge-danger p-2 statusChange cursorPointer changeStatus"
                                        data-id="{{ $data->id}}" data-table="enquiry" data-status="1"
                                        href="{{ route('admin.common.changeStatus', ['id' => $data->id]) }}">
                                        Inactive
                                    </a>
                                    @endif
                                </td> --}}
                                <td class="jsgrid-cell jsgrid-control-field jsgrid-align-center">
                                    <a class="btn btn-pill btn-info btn-air-info btn-air-info btn-sm"
                                        href="{{ route('admin.enquiry.view', $data->id) }}">View</a>
                                    <a class="btn btn-pill btn-danger btn-air-danger btn-sm delete-btn deleteRecord"
                                        data-id="{{ $data->id }}"
                                        href="{{route('admin.enquiry.delete',$data->id)}}">Delete</a>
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
                        {!! $enquiryList->appends($_GET)->links('backend.includes.partials.pagination') !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection