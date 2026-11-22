
@extends('layouts.admin')

@section('title', 'Record Stock Movement')
@section('page-heading', 'Record Stock Movement')

@section('content')

<div style="margin-bottom: 25px;">
    <h2 style="font-size: 24px; font-weight: bold; color: #1e293b;">
        Record Stock Movement
    </h2>

    <p style="color: #64748b; margin-top: 5px;">
        Record an inventory stock transaction.
    </p>
</div>

@if($errors->any())
    <div style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 7px; margin-bottom: 20px;">
        <strong>Please check the following errors:</strong>

        <ul style="margin: 8px 0 0 20px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); max-width: 750px;">

    <form action="{{ route('stock-movements.store') }}" method="POST">
        @csrf

        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: 600; margin-bottom: 8px;">
                Product
            </label>

            <select
                name="product_id"
                required
                style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px;"
            >
                <option value="">Select Product</option>

                @foreach($products as $product)
                    <option value="{{ $product->id }}"
                        {{ old('product_id') == $product->id ? 'selected' : '' }}>
                        {{ $product->product_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: 600; margin-bottom: 8px;">
                Movement Type
            </label>

            <select
                name="movement_type"
                required
                style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px;"
            >
                <option value="">Select Movement Type</option>

                <option value="stock_in" {{ old('movement_type') == 'stock_in' ? 'selected' : '' }}>
                    Stock In
                </option>

                <option value="adjustment" {{ old('movement_type') == 'adjustment' ? 'selected' : '' }}>
                    Stock Adjustment
                </option>
            </select>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: 600; margin-bottom: 8px;">
                Quantity
            </label>

            <input
                type="number"
                name="quantity"
                min="0"
                value="{{ old('quantity') }}"
                required
                style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px;"
            >
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: 600; margin-bottom: 8px;">
                Remarks
            </label>

            <textarea
                name="remarks"
                rows="4"
                placeholder="Enter remarks (optional)"
                style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px;"
            >{{ old('remarks') }}</textarea>
        </div>

        <div style="display: flex; gap: 10px;">

            <button
                type="submit"
                style="background: #1d4ed8; color: white; border: none; padding: 12px 22px; border-radius: 6px; cursor: pointer; font-weight: bold;"
            >
                Save Movement
            </button>

            <a
                href="{{ route('stock-movements.index') }}"
                style="background: #e2e8f0; color: #334155; padding: 12px 22px; border-radius: 6px; text-decoration: none;"
            >
                Cancel
            </a>

        </div>

    </form>

</div>

@endsection
