<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id', 'size_label', 'price', 'sale_price', 'stock', 'low_stock_threshold', 'sku',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function inventoryLogs()
    {
        return $this->hasMany(InventoryLog::class, 'variant_id');
    }

    public function effectivePrice(): float
    {
        if ($this->sale_price !== null && (float)$this->sale_price > 0 && (float)$this->sale_price < (float)$this->price) {
            return (float)$this->sale_price;
        }
        return (float)$this->price;
    }
}
