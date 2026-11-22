<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockMovementController extends Controller
{
    public function index()
    {
        $movements = StockMovement::with('product')
            ->latest()
            ->get();

        return view('stock_movements.index', compact('movements'));
    }

    public function create()
    {
        $products = Product::orderBy('product_name')->get();

        return view('stock_movements.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'movement_type' => 'required|in:stock_in,adjustment',
            'quantity' => 'required|integer|min:0',
            'remarks' => 'nullable|string|max:1000',
        ]);

        if (
            $validated['movement_type'] === 'stock_in'
            && $validated['quantity'] < 1
        ) {
            return back()
                ->withErrors(['quantity' => 'Stock In quantity must be at least 1.'])
                ->withInput();
        }

        DB::transaction(function () use ($validated) {

            $product = Product::whereKey($validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($validated['movement_type'] === 'stock_in') {
                $product->increment('quantity', $validated['quantity']);

                $action = 'Stock In';
                $description = "Added {$validated['quantity']} units to {$product->product_name}.";
            } else {
                $product->update([
                    'quantity' => $validated['quantity'],
                ]);

                $action = 'Stock Adjustment';
                $description = "Adjusted {$product->product_name} quantity to {$validated['quantity']} units.";
            }

            StockMovement::create($validated);

            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => $action,
                'description' => $description,
            ]);
        });

        return redirect()
            ->route('stock-movements.index')
            ->with('success', 'Stock movement recorded successfully!');
    }
}
