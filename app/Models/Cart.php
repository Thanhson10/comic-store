<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = ['user_id'];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

   public function subtotal(): float
    {
        return $this->items->sum(function ($item) {
            return $item->comic->final_price * $item->quantity;
        });
    }

    public function total(): float
    {
        return $this->subtotal(); // hiện tại chưa làm phí ship
    }
}