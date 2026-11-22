
@extends('layouts.admin')

@section('title', 'Reports')
@section('page-heading', 'Inventory Reports')

@section('content')

<style>
    .report-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .report-header h2 {
        font-size: 25px;
        color: #172554;
        font-weight: bold;
    }

    .report-header p {
        color: #64748b;
        margin-top: 6px;
        font-size: 14px;
    }

    .report-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .report-btn {
        display: inline-block;
        padding: 11px 17px;
        border-radius: 7px;
        text-decoration: none;
        border: none;
        font-size: 13px;
        font-weight: bold;
        cursor: pointer;
    }

    .export-btn {
        background: #172554;
        color: white;
    }

    .print-btn {
        background: #eabf65;
        color: #172554;
    }

    .summary {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
        gap: 16px;
        margin-bottom: 25px;
    }

    .summary-card {
        background: white;
        padding: 22px;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        border: 1px solid #e2e8f0;
    }

    .summary-card p {
        color: #64748b;
        font-size: 13px;
        margin-bottom: 12px;
    }

    .summary-card h3 {
        color: #172554;
        font-size: 29px;
    }

    .report-section {
        background: white;
        padding: 23px;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        margin-bottom: 25px;
    }

    .section-heading {
        margin-bottom: 18px;
    }

    .section-heading h3 {
        color: #172554;
        font-size: 18px;
        font-weight: bold;
    }

    .section-heading p {
        color: #94a3b8;
        font-size: 13px;
        margin-top: 5px;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .report-table {
        width: 100%;
        min-width: 650px;
        border-collapse: collapse;
        text-align: left;
    }

    .report-table th {
        background: #f1f5f9;
        color: #475569;
        padding: 14px;
        font-size: 12px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .report-table td {
        padding: 14px;
        border-bottom: 1px solid #e2e8f0;
        color: #334155;
        font-size: 13px;
    }

    .report-table tbody tr:hover {
        background: #f8fafc;
    }

    .status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
    }

    .status-low {
        background: #fef3c7;
        color: #b45309;
    }

    .status-out {
        background: #fee2e2;
        color: #dc2626;
    }

    .status-available {
        background: #dcfce7;
        color: #15803d;
    }

    .stock-in {
        background: #dcfce7;
        color: #15803d;
    }

    .adjustment {
        background: #fef3c7;
        color: #b45309;
    }

    @media print {
        body {
            background: white !important;
        }

        .sidebar,
        .report-actions {
            display: none !important;
        }

        .main-content {
            margin-left: 0 !important;
        }

        .page-content {
            padding: 0 !important;
        }

        .report-section,
        .summary-card {
            box-shadow: none !important;
            border: 1px solid #ccc !important;
            break-inside: avoid;
        }

        .report-table {
            min-width: 100%;
        }

        .report-table th,
        .report-table td {
            color: black !important;
            border: 1px solid #ccc !important;
        }
    }
</style>

<div class="report-header">
    <div>
        <h2>Inventory Reports</h2>
        <p>View inventory summaries, stock levels, and movement records.</p>
    </div>

    <div class="report-actions">
        <a href="{{ route('reports.export.csv') }}" class="report-btn export-btn">
            Export CSV
        </a>

        <button onclick="window.print()" class="report-btn print-btn">
            Print Report
        </button>
    </div>
</div>

{{-- INVENTORY SUMMARY --}}
<div class="summary">

    <div class="summary-card">
        <p>Total Products</p>
        <h3>{{ $totalProducts }}</h3>
    </div>

    <div class="summary-card">
        <p>Total Categories</p>
        <h3>{{ $totalCategories }}</h3>
    </div>

    <div class="summary-card">
        <p>Total Stock</p>
        <h3>{{ number_format($totalStock) }}</h3>
    </div>

    <div class="summary-card">
        <p>Low Stock</p>
        <h3 style="color: #d97706;">{{ $lowStock }}</h3>
    </div>

    <div class="summary-card">
        <p>Out of Stock</p>
        <h3 style="color: #dc2626;">{{ $outOfStock }}</h3>
    </div>

</div>

{{-- PRODUCT INVENTORY --}}
<div class="report-section">

    <div class="section-heading">
        <h3>Product Inventory List</h3>
        <p>Complete list of registered products and their current stock levels.</p>
    </div>

    <div class="table-wrapper">
        <table class="report-table">
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>Product Code</th>
                    <th>Category</th>
                    <th>Current Quantity</th>
                    <th>Minimum Stock</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td><strong>{{ $product->product_name }}</strong></td>
                        <td>{{ $product->product_code }}</td>
                        <td>{{ $product->category->category_name ?? 'No Category' }}</td>
                        <td>{{ $product->quantity }}</td>
                        <td>{{ $product->minimum_stock }}</td>
                        <td>
                            @if($product->quantity == 0)
                                <span class="status status-out">Out of Stock</span>
                            @elseif($product->quantity <= $product->minimum_stock)
                                <span class="status status-low">Low Stock</span>
                            @else
                                <span class="status status-available">Available</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center; padding:25px;">
                            No inventory records found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

{{-- LOW STOCK PRODUCTS --}}
<div class="report-section">

    <div class="section-heading">
        <h3>Low Stock Products</h3>
        <p>Products that have reached or fallen below their minimum stock level.</p>
    </div>

    <div class="table-wrapper">
        <table class="report-table">
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>Product Code</th>
                    <th>Category</th>
                    <th>Current Quantity</th>
                    <th>Minimum Stock</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($lowStockProducts as $product)
                    <tr>
                        <td><strong>{{ $product->product_name }}</strong></td>
                        <td>{{ $product->product_code }}</td>
                        <td>{{ $product->category->category_name ?? 'No Category' }}</td>
                        <td style="color:#d97706; font-weight:bold;">
                            {{ $product->quantity }}
                        </td>
                        <td>{{ $product->minimum_stock }}</td>
                        <td>
                            <span class="status status-low">Low Stock</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center; padding:25px;">
                            No low-stock products found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

{{-- RECENT STOCK MOVEMENTS --}}
<div class="report-section">

    <div class="section-heading">
        <h3>Recent Stock Movements</h3>
        <p>Latest recorded changes in product inventory.</p>
    </div>

    <div class="table-wrapper">
        <table class="report-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Product</th>
                    <th>Movement Type</th>
                    <th>Quantity</th>
                    <th>Remarks</th>
                </tr>
            </thead>

            <tbody>
                @forelse($recentMovements as $movement)
                    <tr>
                        <td>{{ $movement->created_at->format('M d, Y h:i A') }}</td>
                        <td><strong>{{ $movement->product->product_name ?? 'Deleted Product' }}</strong></td>
                        <td>
                            @if($movement->movement_type === 'stock_in')
                                <span class="status stock-in">Stock In</span>
                            @else
                                <span class="status adjustment">Adjustment</span>
                            @endif
                        </td>
                        <td>{{ $movement->quantity }}</td>
                        <td>{{ $movement->remarks ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; padding:25px;">
                            No stock movements found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
