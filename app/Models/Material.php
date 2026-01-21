<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
  protected $fillable = [
        'name', 'supplier', 'stock', 'unit', 
        'price', 'project', 'threshold'
    ];

    protected $casts = [
        'stock' => 'decimal:2',
        'price' => 'decimal:2',
        'threshold' => 'decimal:2',
    ];

    public function transactions()
    {
        return $this->hasMany(InventoryTransaction::class);
    }

    public function isLowStock()
    {
        return $this->stock <= $this->threshold;
    }

    public function scopeLowStock($query)
    {
        return $query->whereRaw('stock <= threshold');
    }

    public function getTotalValueAttribute()
    {
        return $this->stock * $this->price;
    }
}

