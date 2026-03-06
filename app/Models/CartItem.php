<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = ['cart_id', 'comic_id', 'quantity', 'price'];

    protected $casts = [
        'price' => 'decimal:2'
    ];

    // Relationships
    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function comic()
    {
        return $this->belongsTo(Comic::class);
    }

    public function getDiscountedPriceAttribute()
    {
        return $this->comic->final_price;
    }

    public function getSubtotalAttribute()
    {
        return $this->discounted_price * $this->quantity;
    }

}