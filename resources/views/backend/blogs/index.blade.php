@extends('backend.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-xl-4 col-sm-7 box-col-3">
                <h3>Blogs</h3>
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
                    <li class="breadcrumb-item active">Blogs</li>
                </ol>
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid basic_table">
    <div class="row">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" id="successMessage">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-6">
                            {{ html()->form('GET', route('admin.blogs.index'))->class('form-horizontal')->open() }}
                            <div class="input-group serch-data">
                                {{
                                html()->text('keyword',app('request')->query('keyword'))->class('form-control
                                mr-2 btn-pill search-input')->placeholder('Search by title, description, author')
                                }}
                                <span class="input-group-btn">
                                    <button class="btn btn-info btn-pill" type="submit" title="Search User">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <a href="{{ route('admin.blogs.index') }}" class="ml-1">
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
                                    href="{{ route('admin.blogs.create') }}">Create</a>
                            </div>
                        </div>
                    </div>

                    
                </div>
                <div class="table-responsive custom-scrollbar">
                    <table class="table newsTable">
                        <thead>
                            <tr class="border-bottom-primary">
                                <th scope="col">S.No</th>
                                <th scope="col">Title</th>
                                <th scope="col">Description</th>
                                <th scope="col">Image</th>
                                <th scope="col">Published Date</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($blogsList->count() > 0)
                            @foreach($blogsList as $key => $data)
                            <tr class="border-bottom-secondary jsgrid ">
                                <th scope="row">{{$key+1}}</th>
                                <th scope="row">{{$data->title}}</th>
                                <td style="width: 20%">{!! Str::limit($data->description, 200, '...') !!}</td>
                                <td>
                                    <img src="{{ asset($data->image) }}" alt="Blogs Image" width="80" height="80">
                                </td>
                                <td>{{$data->published_date}}</td>
                                <td class="project-state" style="width: 10%">
                                    @if( $data->is_active == 1)
                                    <a class="badge rounded-pill badge-success p-2 statusChange changeStatus"
                                        data-id="{{ $data->id}}" data-table="Blogs" data-status="0"
                                        href="{{ route('admin.common.changeStatus', ['id' => $data->id]) }}">
                                        Active
                                    </a>
                                    @else
                                    <a class="badge rounded-pill badge-danger p-2 statusChange cursorPointer changeStatus"
                                        data-id="{{ $data->id}}" data-table="Blogs" data-status="1"
                                        href="{{ route('admin.common.changeStatus', ['id' => $data->id]) }}">
                                        Inactive
                                    </a>
                                    @endif
                                </td>
                                <td class="jsgrid-cell jsgrid-control-field jsgrid-align-center">
                                    <a class="btn btn-pill btn-info btn-air-info btn-air-info btn-sm"
                                        href="{{ route('admin.blogs.view', $data->id) }}">View</a>
                                    <a class="btn btn-pill btn-secondary btn-air-secondary btn-air-secondary btn-sm"
                                        href="{{route('admin.blogs.edit',$data->id)}}">Edit</a>
                                    <a class="btn btn-pill btn-danger btn-air-danger btn-sm delete-btn deleteRecord"
                                        data-id="{{ $data->id }}"
                                        href="{{route('admin.blogs.delete',$data->id)}}">Delete</a>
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
                        {!! $blogsList->appends($_GET)->links('backend.includes.partials.pagination') !!}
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
@endsection