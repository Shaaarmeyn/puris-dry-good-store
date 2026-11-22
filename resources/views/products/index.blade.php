
@extends(auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.portal')

@section('title', 'Products')
@section('page-heading', 'Product Management')

@section('content')

<style>
    .products-page {
        color: #172554;
    }

    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .page-heading h2 {
        font-size: 27px;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .page-heading p {
        color: #64748b;
        font-size: 14px;
    }

    .add-product-btn {
        display: inline-block;
        background: #172554;
        color: white;
        padding: 12px 19px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        transition: 0.2s;
    }

    .add-product-btn:hover {
        background: #263c76;
        transform: translateY(-2px);
    }

    .success-message {
        background: #dcfce7;
        color: #166534;
        padding: 14px 17px;
        border-radius: 9px;
        margin-bottom: 20px;
        border: 1px solid #bbf7d0;
        font-size: 13px;
    }

    .filter-panel,
    .product-panel {
        background: white;
        padding: 23px;
        border-radius: 13px;
        border: 1px solid #edf0f5;
        box-shadow: 0 4px 15px rgba(23,37,84,0.05);
    }

    .filter-panel {
        margin-bottom: 22px;
    }

    .filter-form {
        display: flex;
        flex-wrap: wrap;
        gap: 11px;
    }

    .filter-form input,
    .filter-form select {
        flex: 1;
        min-width: 150px;
        padding: 12px 13px;
        border: 1px solid #dbe2ed;
        border-radius: 7px;
        background: white;
        color: #334155;
        font-size: 13px;
        outline: none;
    }

    .filter-form input {
        flex: 2;
        min-width: 220px;
    }

    .filter-form input:focus,
    .filter-form select:focus {
        border-color: #b58a3b;
        box-shadow: 0 0 0 3px rgba(229,189,112,0.15);
    }

    .search-btn,
    .clear-btn {
        padding: 12px 17px;
        border: none;
        border-radius: 7px;
        cursor: pointer;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        text-align: center;
    }

    .search-btn {
        background: #172554;
        color: white;
    }

    .search-btn:hover {
        background: #263c76;
    }

    .clear-btn {
        background: #f1f5f9;
        color: #475569;
    }

    .clear-btn:hover {
        background: #e2e8f0;
    }

    .product-panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .product-panel-header h3 {
        font-size: 18px;
        font-weight: 800;
    }

    .product-count {
        background: #fff4df;
        color: #a36c18;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 800;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .product-table {
        width: 100%;
        min-width: 1050px;
        border-collapse: collapse;
        text-align: left;
    }

    .product-table thead {
        background: #f3f5f9;
    }

    .product-table th {
        padding: 15px 12px;
        color: #64748b;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .product-table td {
        padding: 15px 12px;
        border-bottom: 1px solid #edf0f5;
        color: #475569;
        font-size: 13px;
    }

    .product-table tbody tr:hover {
        background: #fafbff;
    }

    .product-code {
        color: #64748b;
        font-weight: 600;
    }

    .product-name {
        color: #172554 !important;
        font-weight: 800;
    }

    .product-price {
        font-weight: 700;
        color: #172554 !important;
    }

    .stock-number {
        font-weight: 800;
        color: #172554 !important;
    }

    .stock-badge {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .stock-low {
        background: #fff2d2;
        color: #a36c18;
    }

    .stock-good {
        background: #dcfce7;
        color: #15803d;
    }

    .stock-empty {
        background: #fee2e2;
        color: #dc2626;
    }

    .action-group {
        display: flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
    }

    .action-btn {
        display: inline-block;
        padding: 8px 11px;
        border-radius: 6px;
        text-decoration: none;
        border: none;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.2s;
    }

    .view-btn {
        background: #e0f2fe;
        color: #0369a1;
    }

    .edit-btn {
        background: #e8edff;
        color: #354da1;
    }

    .delete-btn {
        background: #fee2e2;
        color: #dc2626;
    }

    .action-btn:hover {
        filter: brightness(0.95);
        transform: translateY(-1px);
    }

    .empty-message {
        text-align: center;
        padding: 35px !important;
        color: #94a3b8 !important;
    }

    @media (max-width: 650px) {
        .page-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .filter-form {
            flex-direction: column;
        }

        .filter-form input,
        .filter-form select {
            width: 100%;
        }

        .search-btn,
        .clear-btn {
            width: 100%;
        }

        .filter-panel,
        .product-panel {
            padding: 16px;
        }
    }
</style>

<div class="products-page">

    <!-- PAGE HEADER -->
    <div class="page-heading">

        <div>
            <h2>Products</h2>
            <p>Manage and monitor your store inventory.</p>
        </div>

        @if(auth()->user()->role === 'admin')
            <a href="{{ route('products.create') }}" class="add-product-btn">
                + Add Product
            </a>
        @endif

    </div>

    <!-- SUCCESS MESSAGE -->
    @if(session('success'))
        <div class="success-message">
            ✓ {{ session('success') }}
        </div>
    @endif

    <!-- SEARCH AND FILTER -->
    <div class="filter-panel">

        <form action="{{ route('products.index') }}"
              method="GET"
              class="filter-form">

            <input
                type="text"
                name="search"
                placeholder="Search product name or code..."
                value="{{ $search ?? '' }}"
            >

            <select name="category_id">

                <option value="">All Categories</option>

                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ ($categoryId ?? '') == $category->id ? 'selected' : '' }}>
                        {{ $category->category_name }}
                    </option>
                @endforeach

            </select>

            <select name="sort">

                <option value="latest" {{ ($sort ?? 'latest') == 'latest' ? 'selected' : '' }}>
                    Latest First
                </option>

                <option value="name" {{ ($sort ?? '') == 'name' ? 'selected' : '' }}>
                    Product Name
                </option>

                <option value="price_low" {{ ($sort ?? '') == 'price_low' ? 'selected' : '' }}>
                    Lowest Price
                </option>

                <option value="price_high" {{ ($sort ?? '') == 'price_high' ? 'selected' : '' }}>
                    Highest Price
                </option>

                <option value="quantity" {{ ($sort ?? '') == 'quantity' ? 'selected' : '' }}>
                    Lowest Stock
                </option>

            </select>

            <button type="submit" class="search-btn">
                Search / Filter
            </button>

            <a href="{{ route('products.index') }}" class="clear-btn">
                Clear
            </a>

        </form>

    </div>

    <!-- PRODUCT TABLE -->
    <div class="product-panel">

        <div class="product-panel-header">
            <h3>Product List</h3>

            <span class="product-count">
                {{ $products->count() }} Products
            </span>
        </div>

        <div class="table-wrapper">

            <table class="product-table">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product Code</th>
                        <th>Product Name</th>
                        <th>Branch</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Minimum Stock</th>
                        <th>Stock Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($products as $product)

                        <tr>

                            <td>{{ $product->id }}</td>

                            <td class="product-code">
                                {{ $product->product_code }}
                            </td>

                            <td class="product-name">
                                {{ $product->product_name }}
                            </td>

                            <td>
                                {{ $product->branch_name ?? 'Not Assigned' }}
                            </td>

                            <td>
                                {{ $product->category->category_name ?? 'No Category' }}
                            </td>

                            <td class="product-price">
                                ₱{{ number_format($product->price, 2) }}
                            </td>

                            <td class="stock-number">
                                {{ $product->quantity }}
                            </td>

                            <td>
                                {{ $product->minimum_stock }}
                            </td>

                            <td>

                                @if($product->quantity == 0)

                                    <span class="stock-badge stock-empty">
                                        Out of Stock
                                    </span>

                                @elseif($product->quantity <= $product->minimum_stock)

                                    <span class="stock-badge stock-low">
                                        Low Stock
                                    </span>

                                @else

                                    <span class="stock-badge stock-good">
                                        In Stock
                                    </span>

                                @endif

                            </td>

                            <td>

                                <div class="action-group">

                                    <a href="{{ route('products.show', $product->id) }}"
                                       class="action-btn view-btn">
                                        View
                                    </a>

                                    @if(auth()->user()->role === 'admin')

                                        <a href="{{ route('products.edit', $product->id) }}"
                                           class="action-btn edit-btn">
                                            Edit
                                        </a>

                                        <form action="{{ route('products.destroy', $product->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this product?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="action-btn delete-btn">
                                                Delete
                                            </button>

                                        </form>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="10" class="empty-message">
                                No products found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
