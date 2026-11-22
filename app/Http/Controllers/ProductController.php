<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    private function getBranches()
    {
        return User::where('role', 'staff')
            ->whereNotNull('branch_name')
            ->distinct()
            ->orderBy('branch_name')
            ->pluck('branch_name')
            ->toArray();
    }

    public function index(Request $request)
    {
        $search = $request->input('search');
        $categoryId = $request->input('category_id');
        $sort = $request->input('sort', 'latest');

        $categories = Category::orderBy('category_name')->get();

        $query = Product::with('category');

        if (auth()->user()->role === 'staff') {
            $query->where(
                'branch_name',
                auth()->user()->branch_name
            );
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('product_name', 'like', "%{$search}%")
                    ->orWhere('product_code', 'like', "%{$search}%");
            });
        }

        if (!empty($categoryId)) {
            $query->where('category_id', $categoryId);
        }

        switch ($sort) {
            case 'name':
                $query->orderBy('product_name', 'asc');
                break;

            case 'price_low':
                $query->orderBy('price', 'asc');
                break;

            case 'price_high':
                $query->orderBy('price', 'desc');
                break;

            case 'quantity':
                $query->orderBy('quantity', 'asc');
                break;

            default:
                $query->latest();
                break;
        }

        $products = $query->get();

        return view('products.index', compact(
            'products',
            'search',
            'categories',
            'categoryId',
            'sort'
        ));
    }

    public function create()
    {
        $categories = Category::orderBy('category_name')->get();
        $branches = $this->getBranches();

        return view('products.create', compact(
            'categories',
            'branches'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'branch_name' => ['required', Rule::in($this->getBranches())],
            'category_id' => 'required|exists:categories,id',
            'product_name' => 'required|string|max:150',
            'product_code' => 'required|string|max:50|unique:products,product_code',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
        ]);

        $product = Product::create($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Product Created',
            'description' => "Added inventory item: {$product->product_name} (Code: {$product->product_code})",
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product added successfully!');
    }

    public function show(Product $product)
    {
        if (
            auth()->user()->role === 'staff' &&
            $product->branch_name !== auth()->user()->branch_name
        ) {
            abort(403);
        }

        $product->load(['category', 'stockMovements']);

        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('category_name')->get();
        $branches = $this->getBranches();

        return view('products.edit', compact(
            'product',
            'categories',
            'branches'
        ));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'branch_name' => ['required', Rule::in($this->getBranches())],
            'category_id' => 'required|exists:categories,id',
            'product_name' => 'required|string|max:150',
            'product_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('products', 'product_code')->ignore($product->id),
            ],
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
        ]);

        $product->update($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Product Updated',
            'description' => "Updated inventory item: {$product->product_name} (Code: {$product->product_code})",
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product)
    {
        if ($product->stockMovements()->exists()) {
            return redirect()
                ->route('products.index')
                ->with('error', 'Cannot delete this product because it has stock movement records.');
        }

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Product Deleted',
            'description' => "Deleted inventory item: {$product->product_name} (Code: {$product->product_code})",
        ]);

        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Product deleted successfully!');
    }
}
