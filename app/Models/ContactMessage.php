<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    public $timestamps = false;
    protected $fillable = ['name', 'email', 'phone', 'message', 'is_read', 'created_at'];
    protected $casts = ['is_read' => 'boolean', 'created_at' => 'datetime'];
}
