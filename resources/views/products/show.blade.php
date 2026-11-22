
@extends(auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.portal')

@section('title', 'Product Details')
@section('page-heading', 'Product Details')

@section('content')

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 10px;">
    <div>
        <h2 style="font-size: 24px; font-weight: bold; color: #1e293b;">
            Product Details
        </h2>
        <p style="color: #64748b; margin-top: 5px;">
            View complete inventory information.
        </p>
    </div>

    <div style="display: flex; gap: 10px;">
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('products.edit', $product->id) }}"
               style="background: #1d4ed8; color: white; padding: 10px 18px; border-radius: 6px; text-decoration: none;">
                Edit Product
            </a>
        @endif

        <a href="{{ route('products.index') }}"
           style="background: #e2e8f0; color: #334155; padding: 10px 18px; border-radius: 6px; text-decoration: none;">
            Back to Products
        </a>
    </div>
</div>

@php
    if ($product->quantity == 0) {
        $stockStatus = 'Out of Stock';
        $stockColor = '#dc2626';
        $stockBackground = '#fee2e2';
    } elseif ($product->quantity <= $product->minimum_stock) {
        $stockStatus = 'Low Stock';
        $stockColor = '#b45309';
        $stockBackground = '#fef3c7';
    } else {
        $stockStatus = 'In Stock';
        $stockColor = '#15803d';
        $stockBackground = '#dcfce7';
    }
@endphp

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 18px; margin-bottom: 25px;">

    <div style="background: white; padding: 22px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
        <p style="color: #64748b; font-size: 14px;">Product Code</p>
        <h3 style="font-size: 20px; margin-top: 8px;">{{ $product->product_code }}</h3>
    </div>

    <div style="background: white; padding: 22px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
        <p style="color: #64748b; font-size: 14px;">Available Quantity</p>
        <h3 style="font-size: 24px; margin-top: 8px;">{{ $product->quantity }}</h3>
    </div>

    <div style="background: white; padding: 22px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
        <p style="color: #64748b; font-size: 14px;">Stock Status</p>
        <span style="display: inline-block; margin-top: 10px; padding: 7px 12px; border-radius: 20px; background: {{ $stockBackground }}; color: {{ $stockColor }}; font-weight: bold;">
            {{ $stockStatus }}
        </span>
    </div>

</div>

<div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); margin-bottom: 25px;">

    <h3 style="font-size: 19px; font-weight: bold; margin-bottom: 20px; color: #1e293b;">
        General Information
    </h3>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 22px;">

        <div>
            <p style="color: #64748b; font-size: 13px;">Product Name</p>
            <strong>{{ $product->product_name }}</strong>
        </div>

        <div>
            <p style="color: #64748b; font-size: 13px;">Category</p>
            <strong>{{ $product->category->category_name ?? 'Uncategorized' }}</strong>
        </div>

        <div>
            <p style="color: #64748b; font-size: 13px;">Branch</p>
            <strong>{{ $product->branch_name ?? 'Not Assigned' }}</strong>
        </div>

        <div>
            <p style="color: #64748b; font-size: 13px;">Price</p>
            <strong>₱{{ number_format($product->price, 2) }}</strong>
        </div>

        <div>
            <p style="color: #64748b; font-size: 13px;">Minimum Stock</p>
            <strong>{{ $product->minimum_stock }}</strong>
        </div>

        <div>
            <p style="color: #64748b; font-size: 13px;">Date Created</p>
            <strong>{{ $product->created_at->format('M d, Y') }}</strong>
        </div>

    </div>

    <div style="margin-top: 22px;">
        <p style="color: #64748b; font-size: 13px; margin-bottom: 7px;">Description</p>
        <p style="color: #334155;">
            {{ $product->description ?? 'No description available.' }}
        </p>
    </div>

</div>

<div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">

    <h3 style="font-size: 19px; font-weight: bold; margin-bottom: 20px; color: #1e293b;">
        Stock Movement History
    </h3>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">

            <thead>
                <tr style="background: #f1f5f9;">
                    <th style="padding: 13px;">ID</th>
                    <th style="padding: 13px;">Movement Type</th>
                    <th style="padding: 13px;">Quantity</th>
                    <th style="padding: 13px;">Remarks</th>
                    <th style="padding: 13px;">Date</th>
                </tr>
            </thead>

            <tbody>
                @forelse($product->stockMovements as $movement)
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 13px;">{{ $movement->id }}</td>

                        <td style="padding: 13px;">
                            {{ ucfirst(str_replace('_', ' ', $movement->movement_type)) }}
                        </td>

                        <td style="padding: 13px;">{{ $movement->quantity }}</td>

                        <td style="padding: 13px;">
                            {{ $movement->remarks ?? 'No remarks' }}
                        </td>

                        <td style="padding: 13px;">
                            {{ $movement->created_at->format('M d, Y h:i A') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding: 20px; text-align: center; color: #64748b;">
                            No stock movement records found.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection
