
@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.portal')

@section('title', 'Sale Details')
@section('page-heading', 'Sale Details')

@section('content')

<div style="background:white; padding:25px; border-radius:10px;">

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">
        <div>
            <h2 style="color:#172554; margin:0;">Sales Receipt</h2>
            <p style="color:#64748b; margin-top:5px;">Transaction details and purchased products.</p>
        </div>

        <a href="{{ route('sales.index') }}"
           style="background:#172554; color:white; padding:10px 16px; border-radius:6px; text-decoration:none;">
            Back to Sales
        </a>
    </div>

    <div style="background:#f8fafc; padding:20px; border-radius:8px; margin-bottom:25px;">
        <p><strong>Receipt Number:</strong> {{ $sale->receipt_number }}</p>
        <p><strong>Date:</strong> {{ $sale->created_at->format('F d, Y h:i A') }}</p>
        <p><strong>Processed By:</strong> {{ $sale->user->name ?? 'N/A' }}</p>
        <p><strong>Status:</strong> {{ ucfirst($sale->status) }}</p>
        <p><strong>Branch:</strong> Bansud Branch</p>
    </div>

    <h3 style="color:#172554; margin-bottom:15px;">Purchased Products</h3>

    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; text-align:left;">

            <thead>
                <tr style="background:#172554; color:white;">
                    <th style="padding:13px;">Product</th>
                    <th style="padding:13px;">Unit Price</th>
                    <th style="padding:13px;">Quantity</th>
                    <th style="padding:13px;">Subtotal</th>
                </tr>
            </thead>

            <tbody>
                @foreach($sale->saleItems as $item)
                    <tr style="border-bottom:1px solid #e2e8f0;">
                        <td style="padding:13px;">
                            {{ $item->product->product_name ?? 'Product Unavailable' }}
                        </td>

                        <td style="padding:13px;">
                            ₱{{ number_format($item->unit_price, 2) }}
                        </td>

                        <td style="padding:13px;">
                            {{ $item->quantity }}
                        </td>

                        <td style="padding:13px;">
                            ₱{{ number_format($item->subtotal, 2) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>
    </div>

    <div style="display:flex; justify-content:flex-end; margin-top:25px;">
        <div style="background:#f8fafc; padding:20px; border-radius:8px; min-width:230px;">
            <h3 style="color:#172554; margin:0;">
                Total Amount:
            </h3>

            <h2 style="color:#b8860b; margin:10px 0 0;">
                ₱{{ number_format($sale->total_amount, 2) }}
            </h2>
        </div>
    </div>

    <div style="text-align:center; margin-top:30px; color:#64748b;">
        <p>Thank you for shopping at Puri' Dry Good Store!</p>
    </div>

</div>

@endsection
