<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inventory extends Model
{
    use HasFactory;

    protected $table = 'inventory';

    protected $fillable = [
        'product_id', 'stock_in', 'stock_out',
        'stock_current', 'purchase_price', 'selling_price',
    ];

    protected $casts = [
        'stock_in' => 'integer',
        'stock_out' => 'integer',
        'stock_current' => 'integer',
        'purchase_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getTotalValueAttribute(): float
    {
        return $this->stock_current * $this->purchase_price;
    }

    public function getIsLowStockAttribute(): bool
    {
        return $this->stock_current <= $this->product->min_stock;
    }
}