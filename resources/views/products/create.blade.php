
@extends('layouts.admin')

@section('title', 'Add Product')
@section('page-heading', 'Add New Product')

@section('content')

<div style="margin-bottom: 25px;">
    <h2 style="font-size: 24px; font-weight: bold; color: #1e293b;">
        Add New Product
    </h2>
    <p style="color: #64748b; margin-top: 5px;">
        Enter the product information below.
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

<div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); max-width: 850px;">

    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 8px;">Product Name</label>
                <input type="text" name="product_name"
                       value="{{ old('product_name') }}" required
                       style="width: 100%; padding: 11px; border: 1px solid #cbd5e1; border-radius: 6px;">
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 8px;">Product Code</label>
                <input type="text" name="product_code"
                       value="{{ old('product_code') }}" required
                       style="width: 100%; padding: 11px; border: 1px solid #cbd5e1; border-radius: 6px;">
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 8px;">Branch</label>
                <select name="branch_name" required
                        style="width: 100%; padding: 11px; border: 1px solid #cbd5e1; border-radius: 6px;">
                    <option value="">Select Branch</option>

                    @foreach($branches as $branch)
                        <option value="{{ $branch }}"
                            {{ old('branch_name') == $branch ? 'selected' : '' }}>
                            {{ $branch }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 8px;">Category</label>
                <select name="category_id" required
                        style="width: 100%; padding: 11px; border: 1px solid #cbd5e1; border-radius: 6px;">
                    <option value="">Select Category</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->category_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="grid-column: 1 / -1;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px;">Description</label>
                <textarea name="description" rows="4"
                          style="width: 100%; padding: 11px; border: 1px solid #cbd5e1; border-radius: 6px;">{{ old('description') }}</textarea>
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 8px;">Price</label>
                <input type="number" name="price" step="0.01" min="0"
                       value="{{ old('price') }}" required
                       style="width: 100%; padding: 11px; border: 1px solid #cbd5e1; border-radius: 6px;">
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 8px;">Quantity</label>
                <input type="number" name="quantity" min="0"
                       value="{{ old('quantity', 0) }}" required
                       style="width: 100%; padding: 11px; border: 1px solid #cbd5e1; border-radius: 6px;">
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 8px;">Minimum Stock</label>
                <input type="number" name="minimum_stock" min="0"
                       value="{{ old('minimum_stock', 5) }}" required
                       style="width: 100%; padding: 11px; border: 1px solid #cbd5e1; border-radius: 6px;">
            </div>

        </div>

        <div style="display: flex; gap: 10px; margin-top: 25px;">

            <button type="submit"
                    style="background: #1d4ed8; color: white; border: none; padding: 12px 22px; border-radius: 6px; cursor: pointer; font-weight: bold;">
                Save Product
            </button>

            <a href="{{ route('products.index') }}"
               style="background: #e2e8f0; color: #334155; padding: 12px 22px; border-radius: 6px; text-decoration: none;">
                Cancel
            </a>

        </div>

    </form>

</div>

@endsection
