@extends('frontend.layouts.app')
@section('content')
<style>
    /* Dashboard specific styles */
    .dashboard-hero {
        background: #feedf7;
        padding: 60px 0;
        text-align: center;
    }

    .dashboard-hero h1 {
        color: #160e4b;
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
        background: #f82ba9;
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
        background: #f82ba9;
        color: #fff;
        font-size: 16px;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    .logout-button:hover {
        background: #e22594;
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
            <li><a href="{{route('frontend.auth.logout')}}" class="logout-button">Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="dashboard-content">
        <div id="account-details" class="dashboard-section">
            <h2>Account Details</h2>
            <p>Welcome, [User Name]! Here you can view and update your account details.</p>
            <!-- Add form or account info here -->
        </div>

        <div id="order-history" class="dashboard-section">
            <h2>Order History</h2>
            <p>You haven’t placed any orders yet.</p>
            <!-- Add order history table here -->
        </div>

        <div id="address" class="dashboard-section">
            <h2>View Address</h2>
            <p>Your address details are displayed here.</p>
            <!-- Add address details here -->
        </div>
    </div>
</div>
@endsection