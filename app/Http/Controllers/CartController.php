<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Comic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\CartService;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    // Trang giỏ hàng
    public function index()
    {
        $cart = Cart::with('items.comic')
            ->where('user_id', Auth::id())
            ->first();

        return view('cart.index', compact('cart'));
    }

    // Thêm vào giỏ (AJAX)
   public function add(Request $request, CartService $cartService)
    {
        $validated = $request->validate([
            'comic_id' => 'required|exists:comics,id',
            'quantity' => 'nullable|integer|min:1'
        ]);

        try {
            $cartService->addToCart(
                $validated['comic_id'],
                $validated['quantity'] ?? 1
            );

            // ✅ Nếu là AJAX / fetch
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Đã thêm vào giỏ hàng'
                ]);
            }
            return back()->with('success', 'Đã thêm vào giỏ hàng');

        } catch (\Throwable $e) {

            // ❗ Nếu là AJAX
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 400);
            }

            return back()->withErrors([
                'error' => $e->getMessage()
            ]);
        }
    }
    // Cập nhật số lượng
    public function update(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:cart_items,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $item = CartItem::with('comic')
            ->where('id', $request->item_id)
            ->whereHas('cart', function ($q) {
                $q->where('user_id', auth()->id());
            })
            ->firstOrFail();

        $comic = $item->comic;

        // CHECK TỒN KHO
        if ($request->quantity > $comic->stock_quantity) {
            return back()->withErrors([
                'quantity' => 'Số lượng vượt quá tồn kho hiện có (còn ' . $comic->stock_quantity . ')'
            ]);
        }

        $item->update([
            'quantity' => $request->quantity
        ]);

        return back()->with('success', 'Đã cập nhật số lượng');
    }

    // Xóa item
    public function remove(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:cart_items,id',
        ]);

        CartItem::findOrFail($request->item_id)->delete();

        return back()->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng');
    }
}
