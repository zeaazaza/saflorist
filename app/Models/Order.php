<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = [];

    protected $casts = ['schedule_at' => 'datetime'];

    public function customRequest()
    {
        return $this->hasOne(CustomRequest::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class)->latest();
    }

    public function logs()
    {
        return $this->hasMany(OrderStatusLog::class)->latest('id');
    }
}