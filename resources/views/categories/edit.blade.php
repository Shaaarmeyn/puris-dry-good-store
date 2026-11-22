
@extends('layouts.admin')

@section('title', 'Edit Category')
@section('page-heading', 'Edit Category')

@section('content')

<div style="margin-bottom: 25px;">
    <h2 style="font-size: 24px; font-weight: bold; color: #1e293b;">
        Edit Category
    </h2>

    <p style="color: #64748b; margin-top: 5px;">
        Update the category information.
    </p>
</div>

@if ($errors->any())
    <div style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 7px; margin-bottom: 20px;">
        <strong>Please check the following errors:</strong>

        <ul style="margin: 8px 0 0 20px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); max-width: 750px;">

    <form action="{{ route('categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: 600; margin-bottom: 8px;">
                Category Name
            </label>

            <input
                type="text"
                name="category_name"
                value="{{ old('category_name', $category->category_name) }}"
                required
                style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px;"
            >
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: 600; margin-bottom: 8px;">
                Description
            </label>

            <textarea
                name="description"
                rows="5"
                style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px;"
            >{{ old('description', $category->description) }}</textarea>
        </div>

        <div style="display: flex; gap: 10px;">

            <button
                type="submit"
                style="background: #1d4ed8; color: white; border: none; padding: 12px 22px; border-radius: 6px; cursor: pointer; font-weight: bold;"
            >
                Update Category
            </button>

            <a
                href="{{ route('categories.index') }}"
                style="background: #e2e8f0; color: #334155; padding: 12px 22px; border-radius: 6px; text-decoration: none;"
            >
                Cancel
            </a>

        </div>
    </form>

</div>

@endsection
