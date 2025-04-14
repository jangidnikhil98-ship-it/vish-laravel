@extends('backend.layouts.app')

@section('content')
        <div class="container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-xl-4 col-sm-7 box-col-3">
                      <h3>Transactions Details</h3>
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
                            <li class="breadcrumb-item"><a href="{{route('admin.transactions.index')}}">Transactions</a></li>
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
                                <td><strong>Order Id</strong></td>
                                <td>{{$transactions->order_id}}</td>
                              </tr>
                              <tr class="border-bottom-secondary">
                                <td><strong>Buyer Name</strong></td>
                                <td>{{$transactions->user->first_name }} {{$transactions->user->last_name }}</td>
                              </tr>

                            <tr class="border-bottom-secondary">
                              <td><strong>Card ID</strong></td>
                              <td>
                                {{$transactions->card_id}}
                              </td>
                            </tr>

                            <tr class="border-bottom-secondary">
                                <td><strong>Amount</strong></td>
                                <td>
                                  {{$transactions->amount}} {{$transactions->currency}}
                                </td>
                            </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Payment Method</strong></td>
                                <td>
                                  {{ucwords($transactions->payment_method)}}
                                </td>
                              </tr>

                              <tr class="border-bottom-secondary">
                                <td><strong>Payment Step</strong></td>
                                <td>
                                  {{$transactions->payment_for =='initial_cost' ? 'Initial' : 'Final'}}
                                </td>
                              </tr>
                              <tr class="border-bottom-secondary">
                                <td><strong>Payment status</strong></td>
                                <td>
                                  {{ucwords($transactions->payment_status)}}
                                </td>
                              </tr>
                              <tr class="border-bottom-secondary">
                                <td><strong>Created At</strong></td>
                                <td>{{\Carbon\Carbon::parse($transactions->created_at)->format('Y-m-d')}}</td>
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










