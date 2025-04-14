@extends('backend.layouts.app')

@section('content')
        <div class="container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-xl-4 col-sm-7 box-col-3">
                      <h3>Enquiry Detail</h3>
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
                            <li class="breadcrumb-item"><a href="{{route('admin.enquiry.index')}}">Enquiry</a></li>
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
                              <td>{{$enquiry->id}}</td>
                            </tr>
                            <tr class="border-bottom-secondary">
                                <td><strong>Name</strong></td>
                                <td>{{$enquiry->first_name.' '.$enquiry->last_name}}</strong></td>
                              </tr>
                            
                              <tr class="border-bottom-secondary">
                                <td><strong>Email</strong></td>
                                <td>{{$enquiry->email}}</td>
                              </tr>
                              
                              <tr class="border-bottom-secondary">
                                <td><strong>Mobile No.</strong></td>
                                <td>{{$enquiry->phone}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Image</strong></td>                               
                                <td>
                                  <img src="{{ $enquiry->image_url ? asset($enquiry->image_url) : asset('backend/images/no-image.jpg') }}" alt="Enquiry Image" width="120">
                                </td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Reason Of Contact</strong></td>
                                <td>{{$enquiry->reason_for_contact}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Message</strong></td>
                                <td>{{$enquiry->message}}</td>
                              </tr>
                             
                              {{-- <tr class="border-bottom-secondary">
                                <td><strong>Status</strong></td>
                                <td><span class="badge rounded-pill badge-success p-2">{{ucfirst($enquiry->status)}}</span></td>
                              </tr> --}}

                              <tr class="border-bottom-secondary">
                                <td><strong>Created At</strong></td>
                                <td>{{$enquiry->created_at}}</td>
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


