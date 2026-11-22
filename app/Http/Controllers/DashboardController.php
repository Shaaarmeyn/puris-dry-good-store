<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $availableStock = Product::sum('quantity');

        $lowStock = Product::where('quantity', '>', 0)
            ->whereColumn('quantity', '<=', 'minimum_stock')
            ->count();

        $outOfStock = Product::where('quantity', 0)->count();

        $lowStockProducts = Product::where('quantity', '>', 0)
            ->whereColumn('quantity', '<=', 'minimum_stock')
            ->with('category')
            ->get();

        return view('dashboard', compact(
            'totalProducts',
            'totalCategories',
            'availableStock',
            'lowStock',
            'outOfStock',
            'lowStockProducts'
        ));
    }
}