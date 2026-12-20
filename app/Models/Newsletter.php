<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Newsletter extends Model
{
    public $timestamps = false;
    protected $table = 'newsletter';
    protected $fillable = ['email', 'created_at'];
    protected $casts = ['created_at' => 'datetime'];
}
