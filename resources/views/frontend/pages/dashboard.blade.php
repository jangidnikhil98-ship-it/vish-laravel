@extends('frontend.layouts.app')
@section('content')
<style>
    /* Dashboard specific styles */
    .dashboard-hero {
        background: #6f4b2a;
        padding: 60px 0;
        text-align: center;
    }

    .dashboard-hero h1 {
        color: #fff;
        font-size: 40px;
        margin-bottom: 10px;
    }

    .dashboard-container {
        display: flex;
        max-width: 1200px;
        margin: 30px auto;
        gap: 20px;
        padding: 0 20px;
    }

    /* Sidebar */
    .dashboard-sidebar {
        flex: 1;
        background: #fff;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .dashboard-sidebar ul {
        list-style: none;
        padding: 0;
    }

    .dashboard-sidebar ul li {
        margin-bottom: 15px;
    }

    .dashboard-sidebar ul li a {
        text-decoration: none;
        font-size: 18px;
        color: #160e4b;
        display: block;
        padding: 10px;
        border-radius: 5px;
        transition: background 0.3s ease;
    }

    .dashboard-sidebar ul li a:hover,
    .dashboard-sidebar ul li a.active {
        background: #6f4b2a;
        color: #fff;
    }

    /* Content */
    .dashboard-content {
        flex: 3;
        background: #fff;
        border-radius: 10px;
        padding: 30px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .dashboard-section {
        margin-bottom: 30px;
    }

    .dashboard-section h2 {
        font-size: 24px;
        color: #160e4b;
        margin-bottom: 15px;
    }

    .dashboard-section p {
        color: #757f95;
        font-size: 16px;
        line-height: 1.6;
    }

    .logout-button {
        background: #6f4b2a;
        color: #fff;
        font-size: 16px;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    .logout-button:hover {
        background: #6f4b2a;
    }

    /* Responsive styles */
    @media (max-width: 768px) {
        .dashboard-container {
            flex-direction: column;
        }

        .dashboard-sidebar,
        .dashboard-content {
            width: 100%;
        }
    }
</style>

<!-- Dashboard Hero Section -->
<section class="dashboard-hero">
    <div class="container">
        <h1>My Dashboard</h1>
    </div>
</section>

<!-- Dashboard Content -->
<div class="dashboard-container">
    <!-- Sidebar -->
    <div class="dashboard-sidebar">
        <ul>
            <li><a href="#account-details" class="active">Account Details</a></li>
            <li><a href="#order-history">Order History</a></li>
            <li><a href="#address">View Address</a></li>
            <li><a href="{{route('frontend.auth.logout')}}" class="logout-link">Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="dashboard-content">
        <div id="account-details" class="dashboard-section">
            <p>Welcome, <strong>{{ $user->first_name }} {{ $user->last_name }}</strong>!</p>
            <p>Email: {{ $user->email }}</p>
            <!-- Add form or account info here -->
        </div>

        <div id="order-history" class="dashboard-section">
            <h2>Order History</h2>

            @if($orders->count() > 0)
            <table border="1" width="100%" cellpadding="10">
                <thead>
                    <tr>
                        <th>Order Id</th>
                        <th>Status</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td>{{ $order->order_number }}</td>
                        <td>{{ $order->status }}</td>
                        <td>₹{{ $order->grand_total }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <p>No orders found.</p>
            @endif

            <!-- Order Details Container -->
            <div id="order-details-container" style="margin-top:20px;"></div>
        </div>

        <div id="address" class="dashboard-section">
            <h2>Shipping Address</h2>

            @if($orders->count() > 0 && $orders->first()->shipping)
            <p><strong>Name:</strong>
                {{ $orders->first()->shipping->first_name }}
                {{ $orders->first()->shipping->last_name }}
            </p>
            <p><strong>Phone:</strong> {{ $orders->first()->shipping->phone }}</p>
            <p><strong>Address:</strong> {{ $orders->first()->shipping->address }}</p>
            <p><strong>City:</strong> {{ $orders->first()->shipping->city }}</p>
            <p><strong>State:</strong> {{ $orders->first()->shipping->state }}</p>
            <p><strong>Pincode:</strong> {{ $orders->first()->shipping->pincode }}</p>
            @else
            <p>No address found.</p>
            @endif
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {

        $('.dashboard-sidebar a').click(function(e) {
            if ($(this).hasClass('logout-link')) {
                return true; // don't block
            }
            e.preventDefault();

            var target = $(this).attr('href');

            $('.dashboard-sidebar a').removeClass('active');
            $(this).addClass('active');

            $('.dashboard-section').hide();
            $(target).fadeIn();
        });

        $('.dashboard-section').hide();
        $('#account-details').show(); // default show
    });
</script>
@endsection