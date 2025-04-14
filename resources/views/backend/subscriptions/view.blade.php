@extends('backend.layouts.app')

@section('content')
        <div class="container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-xl-4 col-sm-7 box-col-3">
                      <h3>Subscriptions Details</h3>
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
                            <li class="breadcrumb-item"><a href="{{route('admin.subscriptions.index')}}">Subscriptions</a></li>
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
                                <td><strong>Subscriptions Id</strong></td>
                                <td>{{$subscriptions->subscription_ID}}</td>
                              </tr>
                              <tr class="border-bottom-secondary">
                                <td><strong>Buyer Name</strong></td>
                                <td>{{ $subscriptions->user?->first_name }} {{ $subscriptions->user?->last_name }}</td>
                              </tr>
                            <tr class="border-bottom-secondary">
                                <td><strong>Amount</strong></td>
                                <td>
                                    {{ number_format($subscriptions->amount, 1) }}
                                </td>
                            </tr>

                            <tr class="border-bottom-secondary">
                              <td><strong>Plan Name</strong></td>
                              <td>
                                {{ $subscriptions->plan_name }}
                              </td>
                            </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Payment Method</strong></td>
                                <td>
                                  {{ucwords($subscriptions->payment_method)}}
                                </td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Payment status</strong></td>
                                <td>
                                  {{ucwords($subscriptions->payment_status)}}
                                </td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Expire Date</strong></td>
                                <td>
                                  {{\Carbon\Carbon::parse($subscriptions->expire_date)->format('d-m-Y')}}
                                </td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Created At</strong></td>
                                <td>{{\Carbon\Carbon::parse($subscriptions->created_at)->format('Y-m-d')}}</td>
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










