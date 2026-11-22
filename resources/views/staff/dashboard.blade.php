
@extends('layouts.portal')

@section('title', 'Staff Dashboard')
@section('page-heading', 'Staff Dashboard')

@section('content')

<style>
    .staff-welcome {
        background: linear-gradient(135deg, #172554, #1e3a8a);
        color: white;
        padding: 30px;
        border-radius: 12px;
        margin-bottom: 25px;
    }

    .staff-welcome h2 {
        font-size: 25px;
        margin-bottom: 8px;
    }

    .staff-welcome p {
        color: #cbd5e1;
        font-size: 14px;
    }

    .staff-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 18px;
        margin-bottom: 25px;
    }

    .staff-card {
        background: white;
        padding: 22px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 5px rgba(0,0,0,0.04);
    }

    .staff-card p {
        color: #64748b;
        font-size: 14px;
    }

    .staff-card h2 {
        color: #172554;
        font-size: 29px;
        margin-top: 12px;
    }

    .staff-card .card-icon {
        font-size: 22px;
        margin-bottom: 12px;
    }

    .staff-section {
        background: white;
        padding: 25px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 5px rgba(0,0,0,0.04);
        margin-bottom: 20px;
    }

    .staff-section h3 {
        color: #172554;
        font-size: 18px;
        margin-bottom: 18px;
    }

    .staff-info {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 18px;
    }

    .staff-info p {
        color: #64748b;
        font-size: 13px;
        margin-bottom: 6px;
    }

    .staff-info strong {
        color: #1e293b;
        font-size: 15px;
    }

    .staff-reminder {
        background: #fffbeb;
        border-left: 5px solid #d4a017;
        padding: 20px;
        border-radius: 8px;
    }

    .staff-reminder h3 {
        color: #92400e;
        margin-bottom: 8px;
    }

    .staff-reminder p {
        color: #78350f;
        font-size: 14px;
        line-height: 1.6;
    }

    @media (max-width: 600px) {
        .staff-welcome {
            padding: 22px;
        }

        .staff-section {
            padding: 18px;
        }
    }
</style>

<div class="staff-welcome">
    <h2>Welcome, {{ auth()->user()->name }}!</h2>

    <p>
        Welcome to your Staff Inventory Dashboard.
        Here's your branch inventory overview.
    </p>

    <p style="margin-top: 15px;">
        <strong style="color: #facc15;">Branch:</strong>
        {{ auth()->user()->branch_name ?? 'Not Assigned' }}
    </p>
</div>

<div class="staff-stats">

    <div class="staff-card">
        <div class="card-icon">📦</div>
        <p>Total Products</p>
        <h2>{{ $totalProducts }}</h2>
    </div>

    <div class="staff-card">
        <div class="card-icon">📁</div>
        <p>Total Categories</p>
        <h2>{{ $totalCategories }}</h2>
    </div>

    <div class="staff-card">
        <div class="card-icon">📊</div>
        <p>Available Stock</p>
        <h2>{{ number_format($availableStock) }}</h2>
    </div>

    <div class="staff-card">
        <div class="card-icon">⚠️</div>
        <p>Low Stock Items</p>
        <h2 style="color: #d97706;">{{ $lowStock }}</h2>
    </div>

    <div class="staff-card">
        <div class="card-icon">🚫</div>
        <p>Out of Stock</p>
        <h2 style="color: #dc2626;">{{ $outOfStock }}</h2>
    </div>

</div>

<div class="staff-section">
    <h3>Branch Information</h3>

    <div class="staff-info">
        <div>
            <p>Branch Name</p>
            <strong>{{ auth()->user()->branch_name ?? 'Not Assigned' }}</strong>
        </div>

        <div>
            <p>Account Type</p>
            <strong>Staff</strong>
        </div>

        <div>
            <p>Account Name</p>
            <strong>{{ auth()->user()->name }}</strong>
        </div>
    </div>
</div>

<div class="staff-section">
    <h3>Quick Actions</h3>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 15px;">

        <a href="{{ route('sales.create') }}"
           style="background: #172554; color: white; padding: 18px; border-radius: 8px; text-decoration: none; font-weight: bold;">
            🛒 New Sale
            <p style="color: #cbd5e1; font-size: 12px; font-weight: normal; margin-top: 8px;">
                Create a new sales transaction
            </p>
        </a>

        <a href="{{ route('sales.index') }}"
           style="background: #1e3a8a; color: white; padding: 18px; border-radius: 8px; text-decoration: none; font-weight: bold;">
            🧾 Sales History
            <p style="color: #cbd5e1; font-size: 12px; font-weight: normal; margin-top: 8px;">
                View your previous transactions
            </p>
        </a>

        <a href="{{ route('products.index') }}"
           style="background: #d4a017; color: #172554; padding: 18px; border-radius: 8px; text-decoration: none; font-weight: bold;">
            📦 View Products
            <p style="color: #172554; font-size: 12px; font-weight: normal; margin-top: 8px;">
                Check available inventory
            </p>
        </a>

    </div>
</div>


<div class="staff-reminder">
    <h3>Inventory Reminder</h3>

    <p>
        Monitor your available inventory regularly.
        Check low stock and out-of-stock products, and coordinate
        inventory concerns with the system administrator.
    </p>
</div>

@endsection
