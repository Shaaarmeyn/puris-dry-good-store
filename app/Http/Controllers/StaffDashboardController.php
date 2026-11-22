<?php

namespace App\Http\Controllers;

use App\Models\Product;

class StaffDashboardController extends Controller
{
    public function index()
    {
        $branch = auth()->user()->branch_name;

        $products = Product::where('branch_name', $branch);

        $totalProducts = (clone $products)->count();

        $totalCategories = (clone $products)
            ->distinct('category_id')
            ->count('category_id');

        $availableStock = (clone $products)->sum('quantity');

        $lowStock = (clone $products)
            ->where('quantity', '>', 0)
            ->whereColumn('quantity', '<=', 'minimum_stock')
            ->count();

        $outOfStock = (clone $products)
            ->where('quantity', 0)
            ->count();

        return view('staff.dashboard', compact(
            'totalProducts',
            'totalCategories',
            'availableStock',
            'lowStock',
            'outOfStock'
        ));
    }
}
