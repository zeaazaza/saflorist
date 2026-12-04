<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomOption extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Kompatibilitas dengan CustomOrderController yang memanggil groupBy('type')
    public function getTypeAttribute(): string
    {
        return (string) $this->group;
    }
}