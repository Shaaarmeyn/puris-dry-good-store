<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class SalesController extends Controller
{
    public function index()
    {
        $sales = Sale::with(['user', 'saleItems.product'])
            ->when(auth()->user()->isStaff(), function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->latest()
            ->get();

        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $products = Product::whereRaw(
            'LOWER(TRIM(branch_name)) = ?',
            ['bansud']
        )
            ->where('is_active', 1)
            ->where('quantity', '>', 0)
            ->orderBy('product_name')
            ->get();

        return view('sales.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|distinct|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $sale = DB::transaction(function () use ($validated) {

            $totalAmount = 0;
            $saleItemsData = [];

            // Combine quantities by product ID.
            $requestedItems = collect($validated['items'])
                ->groupBy('product_id')
                ->map(function ($items, $productId) {
                    return [
                        'product_id' => (int) $productId,
                        'quantity' => $items->sum('quantity'),
                    ];
                })
                ->values();

            foreach ($requestedItems as $item) {

                $product = Product::whereKey($item['product_id'])
                    ->whereRaw(
                        'LOWER(TRIM(branch_name)) = ?',
                        ['bansud']
                    )
                    ->where('is_active', 1)
                    ->lockForUpdate()
                    ->first();

                if (!$product) {
                    throw ValidationException::withMessages([
                        'items' => 'One of the selected products is unavailable.',
                    ]);
                }

                $quantity = (int) $item['quantity'];

                if ($product->quantity < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => "Insufficient stock for {$product->product_name}. Available stock: {$product->quantity}.",
                    ]);
                }

                $unitPrice = (float) $product->price;
                $subtotal = $unitPrice * $quantity;

                $totalAmount += $subtotal;

                $saleItemsData[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                ];
            }

            $sale = Sale::create([
                'user_id' => auth()->id(),
                'receipt_number' => 'PUR-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(5)),
                'total_amount' => $totalAmount,
                'status' => 'completed',
            ]);

            foreach ($saleItemsData as $itemData) {

                $product = $itemData['product'];
                $quantity = $itemData['quantity'];

                $product->decrement('quantity', $quantity);

                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $itemData['unit_price'],
                    'subtotal' => $itemData['subtotal'],
                ]);

                StockMovement::create([
                    'product_id' => $product->id,
                    'movement_type' => 'stock_out',
                    'quantity' => $quantity,
                    'remarks' => 'Sale receipt: ' . $sale->receipt_number,
                ]);
            }

            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => 'Sale Completed',
                'description' => 'Completed sale ' . $sale->receipt_number .
                    ' with total amount of ₱' . number_format($totalAmount, 2) . '.',
            ]);

            return $sale;
        });

        return redirect()
            ->route('sales.show', $sale->id)
            ->with('success', 'Sale completed successfully! Stock has been updated.');
    }

    public function show(Sale $sale)
    {
        if (auth()->user()->isStaff() && $sale->user_id !== auth()->id()) {
            abort(403);
        }

        $sale->load(['user', 'saleItems.product']);

        return view('sales.show', compact('sale'));
    }
}
