@extends('backend.layouts.app')

@section('content')
        <div class="container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-xl-4 col-sm-7 box-col-3">
                      <h3>Blogs Detail</h3>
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
                            <li class="breadcrumb-item"><a href="{{route('admin.blogs.index')}}">Blog</a></li>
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
                                <td>{{$blogs->id}}</td>
                              </tr>
                              <tr class="border-bottom-secondary">
                                <td><strong>Title</strong></td>
                                <td>{{$blogs->title}}</td>
                              </tr>
                            
                              <tr class="border-bottom-secondary">
                                <td><strong>Description</strong></td>
                                <td>{!! $blogs->description !!}</td>
                              </tr>  

                              <tr class="border-bottom-secondary">
                                <td><strong>Image</strong></td>
                                <td>                                 
                                  <img src="{{ $blogs->image ? asset($blogs->image) : asset('backend/images/no-image.jpg') }}"
                                    alt="blogs Image" width="120">
                                </td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Published Date</strong></td>
                                <td>{{\Carbon\Carbon::parse($blogs->published_date)->format('Y-m-d')}}</td>
                              </tr>
                             
                              <tr class="border-bottom-secondary">
                                <td><strong>Status</strong></td>
                                <td>
                                  @if($blogs->is_active == '1')
                                  <span class="badge rounded-pill badge-success p-2" data-status="{{$blogs->is_active}}">Active</span>
                                  @else
                                  <span class="badge rounded-pill badge-danger p-2" data-status="{{$blogs->is_active}}">Inactive</span>
                                  @endif
                                </td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Created At</strong></td>
                                <td>{{$blogs->created_at}}</td>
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


