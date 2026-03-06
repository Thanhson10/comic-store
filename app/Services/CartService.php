<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Comic;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class CartService
{
    public function addToCart(int $comicId, int $addQty = 1): void
    {
        $user = Auth::user();
        $cart = $user->cart;

        $comic = Comic::findOrFail($comicId);

        // Lấy item hiện có trong cart
        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('comic_id', $comic->id)
            ->first();

        $currentQty = $cartItem?->quantity ?? 0;

        // CHECK TỒN KHO 
        if ($currentQty + $addQty > $comic->stock_quantity) {
            throw ValidationException::withMessages([
                'stock' => 'Số lượng trong giỏ hàng vượt quá tồn kho (còn ' . $comic->stock_quantity . ')'
            ]);
        }

        // Cập nhật / tạo mới
        CartItem::updateOrCreate(
            [
                'cart_id' => $cart->id,
                'comic_id' => $comic->id,
            ],
            [
                'price' => $comic->price, // lưu giá tại thời điểm thêm
                'quantity' => $currentQty + $addQty,
            ]
        );
    }
    public function getCart()
    {
        return Cart::with('items.comic')
            ->where('user_id', auth()->id())
            ->first();
    }
    public function clear(): void
    {
        $cart = Cart::where('user_id', auth()->id())->first();
        if ($cart) {
            $cart->items()->delete(); // xóa tất cả CartItem
        }
    }
    
}
