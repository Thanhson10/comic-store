<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingMethod extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'cost', 'estimated_days', 'is_active'];

    protected $casts = [
        'cost' => 'decimal:2',
        'is_active' => 'boolean'
    ];

    // Relationships
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}