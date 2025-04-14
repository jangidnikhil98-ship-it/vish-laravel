@extends('backend.layouts.app')

@section('content')
        <div class="container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-xl-4 col-sm-7 box-col-3">
                      <h3>Request Detail</h3>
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
                            <li class="breadcrumb-item"><a href="{{route('admin.demo-request.index')}}">Request</a></li>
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
                              <td>{{$demoRequest->id}}</td>
                            </tr>
                            <tr class="border-bottom-secondary">
                                <td><strong>Name</strong></td>
                                <td>{{$demoRequest->first_name.' '.$demoRequest->last_name}}</strong></td>
                              </tr>
                            
                              <tr class="border-bottom-secondary">
                                <td><strong>Email</strong></td>
                                <td>{{$demoRequest->email}}</td>
                              </tr>
                              
                              <tr class="border-bottom-secondary">
                                <td><strong>Mobile No.</strong></td>
                                <td>{{$demoRequest->country_code.''.$demoRequest->phone}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Company Name</strong></td>
                                <td>{{$demoRequest->company_name}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Job Position</strong></td>
                                <td>{{$demoRequest->job_position}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Reason Of Contact</strong></td>
                                <td>{{$demoRequest->request_reason}}</td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Date & Time</strong></td>
                                <td>{{$demoRequest->demo_date .' '.$demoRequest->demo_time}}</td>
                              </tr>
                             
                              {{-- <tr class="border-bottom-secondary">
                                <td><strong>Status</strong></td>
                                <td><span class="badge rounded-pill badge-success p-2">{{ucfirst($demoRequest->status)}}</span></td>
                              </tr> --}}

                              <tr class="border-bottom-secondary">
                                <td><strong>Created At</strong></td>
                                <td>{{$demoRequest->created_at}}</td>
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


