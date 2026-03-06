<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comic extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'author_id', 'publisher_id', 'format', 'status',
        'stock_quantity', 'pages', 'publish_date', 'isbn', 'description',
        'cover_image', 'price', 'weight', 'dimensions', 'is_active'
    ];

    protected $casts = [
        'publish_date' => 'date',
        'dimensions' => 'array',
        'price' => 'decimal:2',
        'weight' => 'decimal:2',
        'is_active' => 'boolean'
    ];

    // Relationships
    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    public function publisher()
    {
        return $this->belongsTo(Publisher::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'comic_category');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function discounts()
    {
        return $this->belongsToMany(Discount::class, 'comic_discount');
    }

    public function getFinalPriceAttribute()
    {
        $validDiscount = $this->discounts->first(function ($discount) {
            return $discount->is_valid;
        });

        if ($validDiscount) {
            if ($validDiscount->type == 'percentage') {
                return $this->price * (1 - $validDiscount->value / 100);
            } else {
                return max(0, $this->price - $validDiscount->value);
            }
        }

        return $this->price;
    }

    public function getIsValidDiscountAttribute()
    {
        return $this->discounts->contains(function ($discount) {
            return $discount->is_valid;
        });
    }

    public function getCurrentDiscountAttribute()
    {
        return $this->discounts->first(function ($discount) {
            return $discount->is_valid;
        });
    }

    public function getIsInStockAttribute()
    {
        return $this->status == 'in_stock' && $this->stock_quantity > 0;
    }

    public function getFormattedDimensionsAttribute()
    {
        if (!$this->dimensions) return null;
        
        return sprintf('%s × %s × %s cm', 
            $this->dimensions['length'] ?? 'N/A',
            $this->dimensions['width'] ?? 'N/A', 
            $this->dimensions['height'] ?? 'N/A'
        );
    }

    public function getCoverImageUrlAttribute()
    {
        if ($this->cover_image) {
            return asset('storage/' . $this->cover_image);
        }
        
        return null;
    }

    public static function boot()
    {
        parent::boot();
        
        static::saving(function ($comic) {
            // Tự động chuyển status dựa trên stock
            if ($comic->stock_quantity > 0 && $comic->status == 'out_of_stock') {
                $comic->status = 'in_stock';
            } elseif ($comic->stock_quantity == 0 && $comic->status == 'in_stock') {
                $comic->status = 'out_of_stock';
            }
        });
    }

    public function isInWishlist()
    {
        if (!auth()->check()) return false;
        
        return $this->wishlists()
                    ->where('user_id', auth()->id())
                    ->exists();
    }
}