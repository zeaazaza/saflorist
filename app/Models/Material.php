<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Material extends Model
{
    use SoftDeletes;
        
    public const UNITS = ['tangkai', 'ikat', 'lembar', 'meter', 'batang', 'pcs', 'gulung', 'pack'];

    protected $fillable = ['name', 'unit', 'stock', 'min_stock'];

    public function movements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function isLow(): bool
    {
        return $this->stock <= $this->min_stock;
    }

    public function scopeLow($query)
    {
        return $query->whereColumn('stock', '<=', 'min_stock');
    }
}