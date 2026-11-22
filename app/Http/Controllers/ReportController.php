<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\StockMovement;

class ReportController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();

        $totalCategories = Category::count();

        $totalStock = Product::sum('quantity');

        $lowStock = Product::where('quantity', '>', 0)
            ->whereColumn('quantity', '<=', 'minimum_stock')
            ->count();

        $outOfStock = Product::where('quantity', 0)->count();

        $lowStockProducts = Product::with('category')
            ->where('quantity', '>', 0)
            ->whereColumn('quantity', '<=', 'minimum_stock')
            ->orderBy('quantity')
            ->get();

        $products = Product::with('category')
            ->orderBy('product_name')
            ->get();

        $recentMovements = StockMovement::with('product')
            ->latest()
            ->take(10)
            ->get();

        return view('reports.index', compact(
            'totalProducts',
            'totalCategories',
            'totalStock',
            'lowStock',
            'outOfStock',
            'products',
            'recentMovements',
            'lowStockProducts'
        ));
    }

    public function exportCsv()
    {
        $products = Product::with('category')
            ->orderBy('product_name')
            ->get();

        $fileName = 'inventory-report.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];

        $callback = function () use ($products) {
            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'Product Name',
                'Product Code',
                'Category',
                'Current Quantity',
                'Minimum Stock',
                'Status',
            ]);

            foreach ($products as $product) {
                if ($product->quantity == 0) {
                    $status = 'Out of Stock';
                } elseif ($product->quantity <= $product->minimum_stock) {
                    $status = 'Low Stock';
                } else {
                    $status = 'Available';
                }

                fputcsv($file, [
                    $product->product_name,
                    $product->product_code,
                    $product->category->category_name ?? 'No Category',
                    $product->quantity,
                    $product->minimum_stock,
                    $status,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
