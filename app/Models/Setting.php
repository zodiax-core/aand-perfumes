<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    public $timestamps = false;
    public $incrementing = false;
    protected $primaryKey = 'k';
    protected $keyType = 'string';
    protected $fillable = ['k', 'v'];
}
