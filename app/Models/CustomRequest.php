<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomRequest extends Model
{
    protected $guarded = [];

    protected $casts = ['extras' => 'array'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}