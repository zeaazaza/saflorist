<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'order_code','type', 'method', 'amount', 'status', 'transaction_id', 'paid_at',
    ];
}