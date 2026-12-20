<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'gender', 'short_desc', 'description',
        'notes_top', 'notes_heart', 'notes_base', 'image', 'color',
        'is_featured', 'is_new', 'is_active',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_new' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class)->orderBy('price');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function scopeWithPriceStats($query)
    {
        return $query->select('products.*')
            ->selectSub(
                'SELECT MIN(IF(v.sale_price IS NOT NULL AND v.sale_price > 0 AND v.sale_price < v.price, v.sale_price, v.price)) FROM product_variants v WHERE v.product_id = products.id',
                'min_price'
            )
            ->selectSub(
                'SELECT MIN(v.price) FROM product_variants v WHERE v.product_id = products.id',
                'min_regular'
            )
            ->selectSub(
                'SELECT COALESCE(SUM(v.stock), 0) FROM product_variants v WHERE v.product_id = products.id',
                'total_stock'
            );
    }
}
