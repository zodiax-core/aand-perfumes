<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_no', 'user_id', 'store_id', 'name', 'email', 'phone',
        'address', 'city', 'province', 'postal_code', 'payment_method',
        'payment_status', 'status', 'subtotal', 'discount', 'shipping',
        'total', 'coupon_code', 'notes', 'courier', 'tracking_no',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function storeManager()
    {
        return $this->belongsTo(User::class, 'store_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusHistory()
    {
        return $this->hasMany(OrderStatusHistory::class)->orderBy('id');
    }
}
