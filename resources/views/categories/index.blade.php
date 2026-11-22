
@extends('layouts.admin')

@section('title', 'Categories')
@section('page-heading', 'Category Management')

@section('content')

<style>
    .categories-page {
        color: #172554;
    }

    .category-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .category-heading h2 {
        font-size: 27px;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .category-heading p {
        color: #64748b;
        font-size: 14px;
    }

    .add-category-btn {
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

    .add-category-btn:hover {
        background: #263c76;
        transform: translateY(-2px);
    }

    .alert-message {
        padding: 14px 17px;
        border-radius: 9px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .alert-success {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    .category-panel {
        background: white;
        border: 1px solid #edf0f5;
        border-radius: 13px;
        padding: 23px;
        box-shadow: 0 4px 15px rgba(23,37,84,0.05);
    }

    .category-panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .category-panel-header h3 {
        font-size: 18px;
        font-weight: 800;
    }

    .category-count {
        background: #fff4df;
        color: #a36c18;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 800;
    }

    .category-table-wrapper {
        overflow-x: auto;
    }

    .category-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .category-table thead {
        background: #f3f5f9;
    }

    .category-table th {
        padding: 15px;
        color: #64748b;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .category-table td {
        padding: 16px 15px;
        border-bottom: 1px solid #edf0f5;
        color: #475569;
        font-size: 13px;
    }

    .category-table tbody tr:hover {
        background: #fafbff;
    }

    .category-id {
        color: #94a3b8 !important;
        font-weight: 700;
    }

    .category-name {
        color: #172554 !important;
        font-weight: 800;
    }

    .category-actions {
        text-align: center;
        white-space: nowrap;
    }

    .category-action-btn {
        display: inline-block;
        padding: 8px 13px;
        border-radius: 6px;
        text-decoration: none;
        border: none;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.2s;
    }

    .category-edit-btn {
        background: #e8edff;
        color: #354da1;
    }

    .category-delete-btn {
        background: #fee2e2;
        color: #dc2626;
    }

    .category-action-btn:hover {
        filter: brightness(0.95);
        transform: translateY(-1px);
    }

    .category-empty {
        text-align: center;
        padding: 35px !important;
        color: #94a3b8 !important;
    }

    @media (max-width: 600px) {
        .category-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .category-panel {
            padding: 16px;
        }
    }
</style>

<div class="categories-page">

    <!-- PAGE HEADER -->
    <div class="category-heading">

        <div>
            <h2>Categories</h2>
            <p>Organize and manage your store inventory categories.</p>
        </div>

        <a href="{{ route('categories.create') }}" class="add-category-btn">
            + Add Category
        </a>

    </div>

    <!-- SUCCESS MESSAGE -->
    @if (session('success'))
        <div class="alert-message alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    <!-- ERROR MESSAGE -->
    @if (session('error'))
        <div class="alert-message alert-error">
            ⚠ {{ session('error') }}
        </div>
    @endif

    <!-- CATEGORY LIST -->
    <div class="category-panel">

        <div class="category-panel-header">

            <h3>Category List</h3>

            <span class="category-count">
                {{ $categories->count() }} Categories
            </span>

        </div>

        <div class="category-table-wrapper">

            <table class="category-table">

                <thead>
                    <tr>
                        <th style="width: 12%;">ID</th>
                        <th>Category Name</th>
                        <th style="width: 25%; text-align: center;">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($categories as $category)

                        <tr>

                            <td class="category-id">
                                #{{ $category->id }}
                            </td>

                            <td class="category-name">
                                {{ $category->category_name }}
                            </td>

                            <td class="category-actions">

                                <a href="{{ route('categories.edit', $category->id) }}"
                                   class="category-action-btn category-edit-btn">
                                    Edit
                                </a>

                                <form action="{{ route('categories.destroy', $category->id) }}"
                                      method="POST"
                                      style="display: inline-block; margin-left: 5px;">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            onclick="return confirm('Are you sure you want to delete this category?')"
                                            class="category-action-btn category-delete-btn">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="3" class="category-empty">
                                No categories found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
