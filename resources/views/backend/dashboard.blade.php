@extends('backend.layouts.app')

@section('content')


    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-xl-4 col-sm-7 box-col-3">
                    <h3>Dashboard</h3>
                </div>
                <div class="col-5 d-none d-xl-block">
                  
                </div>
                <div class="col-xl-3 col-sm-5 box-col-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">
                                <svg class="stroke-icon">
                                    <use href="{{ asset('backend/svg/icon-sprite.svg#stroke-home')}}"></use>
                                </svg></a></li>
                        <li class="breadcrumb-item">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid starts-->
    <div class="container-fluid default-dashboard">
        <div class="row">
          
      
            <div class="col-xl-3 col-md-6 proorder-md-3 box-col-6">
                <div class="card">
                    <div class="card-header custom-border-bottom">
                        <div class="header-top">
                            <h4>Sales Stats</h4>
                            <div class="dropdown icon-dropdown setting-menu">
                                <button class="btn dropdown-toggle" id="userdropdown2" type="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <svg>
                                        <use href="{{ asset('backend/svg/icon-sprite.svg#setting')}}"> </use>
                                    </svg>
                                </button>
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="userdropdown2"><a
                                        class="dropdown-item" href="#">Weekly</a><a class="dropdown-item"
                                        href="#">Monthly </a><a class="dropdown-item" href="#">Yearly </a></div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div id="salesStatsRadialChart"> </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-md-6 proorder-md-5">
                <div class="card latest-sales">
                    <div class="card-header d-flex justify-content-between align-items-center custom-border-bottom">
                        <h4>Latest Sales</h4>
                        <div class="d-flex align-items-center justify-content-center latest-sales-btn">
                            <button class="btn btn-square btn-outline-primary btn-sm" type="button"
                                title="btn btn-square btn-outline-primary btn-sm">Yearly</button>
                            <button class="btn btn-square btn-outline-primary btn-sm" type="button"
                                title="btn btn-square btn-outline-primary btn-sm">Monthly</button>
                            <button class="btn btn-square btn-outline-primary btn-sm active" type="button"
                                title="btn btn-square btn-outline-primary btn-sm">Weekly</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="lastOrdersChart"></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-md-12 box-col-12 proorder-md-4">
                <div class="card">
                    <div class="card-header card-no-border">
                        <div class="header-top">
                            <h4>Last Orders </h4>
                            <div class="dropdown icon-dropdown setting-menu">
                                <button class="btn dropdown-toggle" id="userdropdown3" type="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <svg>
                                        <use href="{{ asset('backend/svg/icon-sprite.svg#setting')}}"></use>
                                    </svg>
                                </button>
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="userdropdown3"><a
                                        class="dropdown-item" href="#">Weekly</a><a class="dropdown-item"
                                        href="#">Monthly </a><a class="dropdown-item" href="#">Yearly</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="table-responsive custom-scrollbar">
                            <table class="last-orders-table table" id="last-orders">
                                <thead>
                                    <tr>
                                        <th>Name </th>
                                        <th>Order No. </th>
                                        <th>Amount</th>
                                        <th>Payment Type </th>
                                        <th>Date</th>
                                        <th>Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="user-data">
                                                <div><img src="{{ asset('backend/images/dashboard/avtar/2.jpg')}}" alt="avatar">
                                                </div>
                                                <div> <a href="user-profile.html">
                                                        <h4>Dmitriy Groshev</h4>
                                                    </a><span>Switzerland</span></div>
                                            </div>
                                        </td>
                                        <td>#790841</td>
                                        <td>$2.499</td>
                                        <td>Credit Card</td>
                                        <td>1 Oct, 14:43</td>
                                        <td>
                                            <div class="dropdown icon-dropdown">
                                                <button class="btn dropdown-toggle" id="userdropdownes4" type="button"
                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                    <div class="drop-menu"><i class="icon-more-alt"></i></div>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-end"
                                                    aria-labelledby="userdropdownes4"><a class="dropdown-item"
                                                        href="#">Weekly</a><a class="dropdown-item"
                                                        href="#">Monthly</a><a class="dropdown-item" href="#">Yearly</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="user-data">
                                                <div><img src="{{ asset('backend/images/dashboard/avtar/17.jpg')}}" alt="avatar">
                                                </div>
                                                <div><a href="user-profile.html">
                                                        <h4>Patrick Beverley</h4>
                                                    </a><span> Germany</span></div>
                                            </div>
                                        </td>
                                        <td>#454489</td>
                                        <td>$2.499</td>
                                        <td>Paypal</td>
                                        <td>30 Sep, 23:01</td>
                                        <td>
                                            <div class="dropdown icon-dropdown">
                                                <button class="btn dropdown-toggle" id="userdropdownes1" type="button"
                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                    <div class="drop-menu"><i class="icon-more-alt"></i></div>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-end"
                                                    aria-labelledby="userdropdownes1"><a class="dropdown-item"
                                                        href="#">Weekly</a><a class="dropdown-item"
                                                        href="#">Monthly</a><a class="dropdown-item" href="#">Yearly</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="user-data">
                                                <div><img src="{{ asset('backend/images/avtar/18.jpg')}}" alt="avatar"></div>
                                                <div><a href="user-profile.html">
                                                        <h4>Kevin Greem</h4>
                                                    </a><span> Canada</span></div>
                                            </div>
                                        </td>
                                        <td>#594579</td>
                                        <td>$2.499</td>
                                        <td>Credit Card</td>
                                        <td>29 Sep,09:31</td>
                                        <td>
                                            <div class="dropdown icon-dropdown">
                                                <button class="btn dropdown-toggle" id="userdropdownes2" type="button"
                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                    <div class="drop-menu"><i class="icon-more-alt"></i></div>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-end"
                                                    aria-labelledby="userdropdownes2"><a class="dropdown-item"
                                                        href="#">Weekly</a><a class="dropdown-item"
                                                        href="#">Monthly</a><a class="dropdown-item" href="#">Yearly</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="user-data">
                                                <div><img src="{{ asset('backend/images/dashboard/avtar/19.jpg')}}" alt="avatar">
                                                </div>
                                                <div><a href="user-profile.html">
                                                        <h4>William Barton</h4>
                                                    </a><span>United States</span></div>
                                            </div>
                                        </td>
                                        <td>#478495</td>
                                        <td>$2.499</td>
                                        <td>Credit Card</td>
                                        <td>28 Sep, 04:34</td>
                                        <td>
                                            <div class="dropdown icon-dropdown">
                                                <button class="btn dropdown-toggle" id="userdropdownes3" type="button"
                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                    <div class="drop-menu"><i class="icon-more-alt"></i></div>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-end"
                                                    aria-labelledby="userdropdownes3"><a class="dropdown-item"
                                                        href="#">Weekly</a><a class="dropdown-item"
                                                        href="#">Monthly</a><a class="dropdown-item" href="#">Yearly
                                                    </a></div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-6 proorder-md-6 box-col-6">
                <div class="card">
                    <div class="card-header">
                        <div class="header-top">
                            <h4>Monthly Invoices</h4>
                            <div class="dropdown icon-dropdown setting-menu">
                                <button class="btn dropdown-toggle" id="userdropdown4" type="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <svg>
                                        <use href="{{ asset('backend/svg/icon-sprite.svg#setting')}}"> </use>
                                    </svg>
                                </button>
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="userdropdown4"><a
                                        class="dropdown-item" href="#">Weekly</a><a class="dropdown-item"
                                        href="#">Monthly</a><a class="dropdown-item" href="#">Yearly</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="monthly-invoices">
                            <ul>
                                <li>
                                    <div class="monthly-data">
                                        <div class="invoice-data-icon"><span>
                                                <svg>
                                                    <use href="{{ asset('backend/svg/icon-sprite.svg#bookmark')}}"></use>
                                                </svg></span>
                                            <div><a href="invoice-1.html">
                                                    <h4>Camelun ios Development</h4>
                                                </a>
                                                <h5>20 paid month out of 24</h5>
                                            </div>
                                        </div>
                                        <div class="invoice-price"><span>$12,453.00</span><span>Per Month</span></div>
                                    </div>
                                </li>
                                <li>
                                    <div class="monthly-data">
                                        <div class="invoice-data-icon"><span>
                                                <svg>
                                                    <use href="{{ asset('backend/svg/icon-sprite.svg#Ticket-Star')}}"></use>
                                                </svg></span>
                                            <div><a href="">
                                                    <h4>ReactDT Motions</h4>
                                                </a>
                                                <h5>Late payment 12 week - pay invoice</h5>
                                            </div>
                                        </div>
                                        <div class="invoice-price"><span>$54,459.00</span><span>Per month</span></div>
                                    </div>
                                </li>
                                <li>
                                    <div class="monthly-data">
                                        <div class="invoice-data-icon"><span>
                                                <svg>
                                                    <use href="{{ asset('backend/svg/icon-sprite.svg#Discovery')}}"></use>
                                                </svg></span>
                                            <div><a href="invoice-2.html">
                                                    <h4>Arocca Store</h4>
                                                </a>
                                                <h5>Error sending payment - Detail information</h5>
                                            </div>
                                        </div>
                                        <div class="invoice-price"><span>$87,884.00</span><span>Per month</span></div>
                                    </div>
                                </li>
                                <li>
                                    <div class="monthly-data">
                                        <div class="invoice-data-icon"><span>
                                                <svg>
                                                    <use href="{{ asset('backend/svg/icon-sprite.svg#Shield-Done')}}"></use>
                                                </svg></span>
                                            <div><a href="invoice-3.html">
                                                    <h4>EnterPress Project</h4>
                                                </a>
                                                <h5>25 paid days out of 113</h5>
                                            </div>
                                        </div>
                                        <div class="invoice-price"><span>$79,955.00 </span><span>Per month</span></div>
                                    </div>
                                </li>
                                <li>
                                    <button class="btn btn-outline-light txt-dark active w-100" type="button"><a
                                            class="d-flex gap-2 align-items-center" href="projects.html">
                                            <svg>
                                                <use href="{{ asset('backend/svg/icon-sprite.svg#Plus-Circle')}}"></use>
                                            </svg>Add Project</a></button>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>     
                
            <div class="col-xl-6 proorder-md-10 box-col-12">
                <div class="card">
                    <div class="card-header custom-border-bottom">
                        <div class="header-top">
                            <h4>Sales Statistic</h4>
                            <div class="dropdown icon-dropdown setting-menu">
                                <button class="btn dropdown-toggle" id="userdropdown9" type="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <svg>
                                        <use href="{{ asset('backend/svg/icon-sprite.svg#setting')}}"> </use>
                                    </svg>
                                </button>
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="userdropdown9"><a
                                        class="dropdown-item" href="#">Weekly</a><a class="dropdown-item"
                                        href="#">Monthly</a><a class="dropdown-item" href="#">Yearly </a></div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="groupBarChart"></div>
                        <div class="sales-data">
                            <ul>
                                <li>
                                    <div class="total-sales">
                                        <div>
                                            <h5>$4,875 </h5><span>Total Sales </span>
                                        </div>
                                        <div class="total-reached"><span>1,00,00</span><span>85% goal reached</span>
                                        </div>
                                    </div>
                                    <div class="progress-data">
                                        <div class="progress sm-progress-bar progress-border-primary">
                                            <div class="progress-bar bg-primary" role="progressbar" style="width: 85%"
                                                aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"> </div>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="total-sales">
                                        <div>
                                            <h5>$7,560</h5><span>Total Income</span>
                                        </div>
                                        <div class="total-reached"> <span>1,00,00</span><span>45% goal reached </span>
                                        </div>
                                    </div>
                                    <div class="progress-data">
                                        <div class="progress sm-progress-bar progress-border-secondary">
                                            <div class="progress-bar bg-secondary" role="progressbar" style="width: 45%"
                                                aria-valuenow="45" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid Ends -->
<script src="{{ asset('backend/js/chart/apex-chart/apex-chart.js')}}"></script>
<script src="{{ asset('backend/js/dashboard/default.js')}}"></script>

@endsection