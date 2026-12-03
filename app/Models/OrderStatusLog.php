<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderStatusLog extends Model
{
    const UPDATED_AT = null; // tabel hanya punya created_at

    protected $guarded = [];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}