@extends('backend.layouts.app')

@section('content')
        <div class="container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-xl-4 col-sm-7 box-col-3">
                        <h3>Supplier Profile</h3>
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
                            <li class="breadcrumb-item"> <a href="{{route('admin.suppliers-list')}}">Users</a></li>
                            <li class="breadcrumb-item active">Suppliers</li>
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
                  <div class="card-header pb-0">
                    <h4>{{$user->first_name}} {{$user->last_name}}</h4>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive custom-scrollbar">
                        <table class="table">
                          <tbody>
                            <tr class="border-bottom-secondary">
                              <td><strong>Email</strong></td>
                              <td>{{$user->email}}</td>
                            </tr>
                            <tr class="border-bottom-secondary">
                                <td><strong>Phone</strong></td>
                                <td>{{$user->country_code}} {{$user->phone}}</strong></td>
                              </tr>
                            <tr class="border-bottom-secondary">
                                <td><strong>Job</strong></td>
                                <td>{{$user->job_title}}</td>
                              </tr>
                              <tr class="border-bottom-secondary">
                                <td><strong>Company Name</strong></td>
                                <td>{{$user->company_name}}</td>
                              </tr>
                              <tr class="border-bottom-secondary">
                                <td><strong>Country</strong></td>
                                <td>{{$countryName}}</td>
                              </tr>
                              <tr class="border-bottom-secondary">
                                <td><strong>City</strong></td>
                                <td>{{$cityName}}</td>
                              </tr>
                              <tr class="border-bottom-secondary">
                                <td><strong>Email Verify</strong></td>
                                <td>
                                  @if($user->is_email_verify == '1')
                                  <span class="badge rounded-pill badge-success p-2" data-status="{{$user->is_email_verify}}">Verified</span>
                                  @else
                                  <span class="badge rounded-pill badge-danger p-2" data-status="{{$user->is_email_verify}}">Unverified</span>
                                  @endif
                                </td>
                              </tr>
                              <tr class="border-bottom-secondary">
                                <td><strong>Status</strong></td>
                                <td>
                                  @if($user->is_active == '1')
                                  <span class="badge rounded-pill badge-success p-2"
                                    data-status="{{$user->is_active}}">Active</span>
                                  @else
                                  <span class="badge rounded-pill badge-danger p-2"
                                    data-status="{{$user->is_active}}">Inactive</span>
                                  @endif                                
                                </td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Last Login</strong></td>
                                <td>{{$user->last_login_at}}</td>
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


