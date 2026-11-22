
@extends('layouts.admin')

@section('title', 'Stock Movements')
@section('page-heading', 'Stock Movement History')

@section('content')

<style>
    .movement-page {
        color: #172554;
    }

    .movement-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .movement-heading h2 {
        font-size: 27px;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .movement-heading p {
        color: #64748b;
        font-size: 14px;
    }

    .movement-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .movement-btn {
        display: inline-block;
        padding: 12px 18px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        transition: 0.2s;
    }

    .record-btn {
        background: #172554;
        color: white;
    }

    .record-btn:hover {
        background: #263c76;
        transform: translateY(-2px);
    }

    .back-btn {
        background: #e8edf5;
        color: #334155;
    }

    .back-btn:hover {
        background: #dbe2ed;
    }

    .movement-success {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
        padding: 14px 17px;
        border-radius: 9px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .movement-panel {
        background: white;
        padding: 23px;
        border: 1px solid #edf0f5;
        border-radius: 13px;
        box-shadow: 0 4px 15px rgba(23,37,84,0.05);
    }

    .movement-panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
    }

    .movement-panel-header h3 {
        font-size: 18px;
        font-weight: 800;
    }

    .movement-panel-header p {
        color: #94a3b8;
        font-size: 12px;
        margin-top: 5px;
    }

    .movement-count {
        background: #fff4df;
        color: #a36c18;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .movement-table-wrapper {
        overflow-x: auto;
    }

    .movement-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
        text-align: left;
    }

    .movement-table thead {
        background: #f3f5f9;
    }

    .movement-table th {
        padding: 15px 13px;
        color: #64748b;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .movement-table td {
        padding: 16px 13px;
        border-bottom: 1px solid #edf0f5;
        color: #475569;
        font-size: 13px;
    }

    .movement-table tbody tr:hover {
        background: #fafbff;
    }

    .movement-id {
        color: #94a3b8 !important;
        font-weight: 700;
    }

    .movement-product {
        color: #172554 !important;
        font-weight: 800;
    }

    .movement-quantity {
        color: #172554 !important;
        font-weight: 800;
    }

    .movement-badge {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .stock-in-badge {
        background: #dcfce7;
        color: #15803d;
    }

    .adjustment-badge {
        background: #fff2d2;
        color: #a36c18;
    }
    .stock-out-badge {
    background: #fee2e2;
    color: #dc2626;
}

    .movement-remarks {
        color: #64748b !important;
        max-width: 250px;
    }

    .movement-date {
        color: #64748b !important;
        white-space: nowrap;
    }

    .movement-empty {
        text-align: center;
        padding: 35px !important;
        color: #94a3b8 !important;
    }

    @media (max-width: 650px) {
        .movement-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .movement-actions {
            width: 100%;
        }

        .movement-btn {
            text-align: center;
        }

        .movement-panel {
            padding: 16px;
        }
    }
</style>

<div class="movement-page">

    <!-- PAGE HEADER -->
    <div class="movement-heading">

        <div>
            <h2>Stock Movement History</h2>
            <p>Monitor and review your recorded inventory movements.</p>
        </div>

        <div class="movement-actions">

            <a href="{{ route('stock-movements.create') }}"
               class="movement-btn record-btn">
                + Record Stock Movement
            </a>

            <a href="{{ route('products.index') }}"
               class="movement-btn back-btn">
                Back to Products
            </a>

        </div>

    </div>

    <!-- SUCCESS MESSAGE -->
    @if(session('success'))
        <div class="movement-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    <!-- MOVEMENT RECORDS -->
    <div class="movement-panel">

        <div class="movement-panel-header">

            <div>
                <h3>Movement Records</h3>
                <p>Complete history of recorded stock movements.</p>
            </div>

            <span class="movement-count">
                {{ $movements->count() }} Records
            </span>

        </div>

        <div class="movement-table-wrapper">

            <table class="movement-table">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product</th>
                        <th>Movement Type</th>
                        <th>Quantity</th>
                        <th>Remarks</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($movements as $movement)

                        <tr>

                            <td class="movement-id">
                                #{{ $movement->id }}
                            </td>

                            <td class="movement-product">
                                {{ $movement->product->product_name ?? 'Product unavailable' }}
                            </td>

                            <td>

    @if($movement->movement_type === 'stock_in')

        <span class="movement-badge stock-in-badge">
            Stock In
        </span>

    @elseif($movement->movement_type === 'stock_out')

        <span class="movement-badge stock-out-badge">
            Stock Out
        </span>

    @else

        <span class="movement-badge adjustment-badge">
            Adjustment
        </span>

    @endif

</td>
                            </td>

                            <td class="movement-quantity">
                                {{ $movement->quantity }}
                            </td>

                            <td class="movement-remarks">
                                {{ $movement->remarks ?? 'No remarks' }}
                            </td>

                            <td class="movement-date">
                                {{ $movement->created_at->format('M d, Y h:i A') }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="movement-empty">
                                No stock movements recorded yet.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
