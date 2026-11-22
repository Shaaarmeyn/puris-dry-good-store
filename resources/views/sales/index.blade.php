
@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.portal')

@section('title', 'Sales Management')
@section('page-heading', 'Sales Management')

@section('content')

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">
    <div>
        <h2 style="color:#172554; margin:0;">Sales History</h2>
        <p style="color:#64748b; margin-top:5px;">
            View and manage recorded sales transactions.
        </p>
    </div>

    <a href="{{ route('sales.create') }}"
       style="background:#172554; color:white; padding:11px 18px; border-radius:7px; text-decoration:none;">
        + New Sale
    </a>
</div>

@if(session('success'))
    <div style="background:#dcfce7; color:#166534; padding:12px; border-radius:7px; margin-bottom:18px;">
        {{ session('success') }}
    </div>
@endif

<div style="background:white; padding:20px; border-radius:10px; overflow-x:auto;">

    <table style="width:100%; border-collapse:collapse; text-align:left;">

        <thead>
            <tr style="background:#172554; color:white;">
                <th style="padding:13px;">Receipt No.</th>
                <th style="padding:13px;">Date</th>
                <th style="padding:13px;">Processed By</th>
                <th style="padding:13px;">Total Amount</th>
                <th style="padding:13px;">Status</th>
                <th style="padding:13px;">Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse($sales as $sale)
                <tr style="border-bottom:1px solid #e2e8f0;">
                    <td style="padding:13px;">
                        {{ $sale->receipt_number }}
                    </td>

                    <td style="padding:13px;">
                        {{ $sale->created_at->format('M d, Y h:i A') }}
                    </td>

                    <td style="padding:13px;">
                        {{ $sale->user->name ?? 'N/A' }}
                    </td>

                    <td style="padding:13px; font-weight:bold;">
                        ₱{{ number_format($sale->total_amount, 2) }}
                    </td>

                    <td style="padding:13px;">
                        <span style="background:#dcfce7; color:#166534; padding:5px 10px; border-radius:20px; font-size:12px;">
                            {{ ucfirst($sale->status) }}
                        </span>
                    </td>

                    <td style="padding:13px;">
                        <a href="{{ route('sales.show', $sale->id) }}"
                           style="color:#1d4ed8; text-decoration:none; font-weight:bold;">
                            View Details
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding:25px; text-align:center; color:#64748b;">
                        No sales transactions recorded yet.
                    </td>
                </tr>
            @endforelse
        </tbody>

    </table>

</div>

@endsection
