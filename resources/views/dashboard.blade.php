
@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-heading', 'Admin Dashboard')

@section('content')

<style>
    .dashboard {
        color: #172554;
    }

    .welcome-section {
        margin-bottom: 28px;
    }

    .welcome-section h2 {
        font-size: 27px;
        font-weight: 800;
        color: #172554;
        margin-bottom: 7px;
    }

    .welcome-section p {
        color: #64748b;
        font-size: 14px;
    }

    .dashboard-label {
        color: #b58a3b;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.5px;
        margin-bottom: 9px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 18px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        padding: 22px;
        border-radius: 13px;
        box-shadow: 0 4px 15px rgba(23,37,84,0.05);
        border: 1px solid #edf0f5;
        transition: 0.2s ease;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(23,37,84,0.09);
    }

    .stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .stat-icon {
        width: 43px;
        height: 43px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
    }

    .stat-card h3 {
        font-size: 29px;
        font-weight: 800;
        color: #172554;
        margin-top: 7px;
    }

    .stat-card p {
        font-size: 13px;
        color: #64748b;
        font-weight: 600;
    }

    .products-panel {
        background: white;
        padding: 25px;
        border-radius: 13px;
        border: 1px solid #edf0f5;
        box-shadow: 0 4px 15px rgba(23,37,84,0.05);
    }

    .panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
    }

    .panel-header h3 {
        font-size: 19px;
        font-weight: 800;
        color: #172554;
    }

    .panel-header p {
        color: #94a3b8;
        font-size: 13px;
        margin-top: 5px;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .dashboard-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    .dashboard-table thead {
        background: #f5f6fa;
    }

    .dashboard-table th {
        padding: 15px 13px;
        text-align: left;
        font-size: 12px;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .dashboard-table td {
        padding: 16px 13px;
        border-bottom: 1px solid #edf0f5;
        font-size: 13px;
        color: #475569;
    }

    .dashboard-table tbody tr:hover {
        background: #fafbff;
    }

    .product-name {
        color: #172554 !important;
        font-weight: 700;
    }

    .quantity-warning {
        color: #d97706 !important;
        font-weight: 800;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        background: #fff4d6;
        color: #b7791f;
        font-size: 11px;
        font-weight: 800;
    }

    .empty-message {
        padding: 35px !important;
        text-align: center;
        color: #94a3b8 !important;
    }

    @media (max-width: 600px) {
        .welcome-section h2 {
            font-size: 22px;
        }

        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .stat-card {
            padding: 16px;
        }

        .stat-card h3 {
            font-size: 24px;
        }

        .products-panel {
            padding: 17px;
        }

        .panel-header {
            align-items: flex-start;
        }
    }
</style>

<div class="dashboard">

    <!-- WELCOME SECTION -->
    <div class="welcome-section">
        <div class="dashboard-label">STORE MANAGEMENT OVERVIEW</div>

        <h2>
            Welcome, {{ auth()->user()->name }}!
        </h2>

        <p>
            Here's an overview of your Puri' Dry Good Store inventory.
        </p>
    </div>

    <!-- SUMMARY CARDS -->
    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon" style="background:#eaf1ff; color:#2563eb;">
                    📦
                </div>
            </div>

            <p>Total Products</p>
            <h3>{{ $totalProducts }}</h3>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon" style="background:#f1eaff; color:#7c3aed;">
                    🗂️
                </div>
            </div>

            <p>Total Categories</p>
            <h3>{{ $totalCategories }}</h3>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon" style="background:#e0f7fa; color:#0891b2;">
                    📊
                </div>
            </div>

            <p>Available Stock</p>
            <h3>{{ number_format($availableStock) }}</h3>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon" style="background:#fff4df; color:#d97706;">
                    ⚠️
                </div>
            </div>

            <p>Low Stock Items</p>
            <h3 style="color:#d97706;">
                {{ $lowStock }}
            </h3>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon" style="background:#feecec; color:#dc2626;">
                    🚫
                </div>
            </div>

            <p>Out of Stock Items</p>
            <h3 style="color:#dc2626;">
                {{ $outOfStock }}
            </h3>
        </div>

    </div>

    <!-- LOW STOCK PRODUCTS -->
    <div class="products-panel">

        <div class="panel-header">
            <div>
                <h3>Low Stock Products</h3>

                <p>
                    Products that have reached their minimum stock level.
                </p>
            </div>

            <span class="status-badge">
                {{ $lowStock }} Items
            </span>
        </div>

        <div class="table-wrapper">

            <table class="dashboard-table">

                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Available Quantity</th>
                        <th>Minimum Stock</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($lowStockProducts as $product)

                        <tr>

                            <td class="product-name">
                                {{ $product->product_name }}
                            </td>

                            <td>
                                {{ $product->category->category_name ?? 'Uncategorized' }}
                            </td>

                            <td class="quantity-warning">
                                {{ $product->quantity }}
                            </td>

                            <td>
                                {{ $product->minimum_stock }}
                            </td>

                            <td>
                                <span class="status-badge">
                                    Low Stock
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="empty-message">
                                No low stock products found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
