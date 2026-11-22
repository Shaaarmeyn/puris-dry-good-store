<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'branch_name',
        'product_name',
        'product_code',
        'description',
        'price',
        'quantity',
        'minimum_stock',
        'is_active',
    ];
    public function saleItems(): HasMany
{
    return $this->hasMany(SaleItem::class);
}

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }
}
