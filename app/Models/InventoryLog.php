<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryLog extends Model
{
    public $timestamps = false;

    protected $fillable = ['variant_id', 'change_qty', 'balance_after', 'reason', 'ref', 'admin_id', 'created_at'];

    protected $casts = ['created_at' => 'datetime'];

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
