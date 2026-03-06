<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Address;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $addresses = $user->addresses()->get();

        $defaultAddress = $addresses->where('is_default', true)->first();

        $cart = app(CartService::class)->getCart();

        return view('checkout.index', compact(
            'cart',
            'addresses',
            'defaultAddress'
        ));
    }
    public function placeOrder(Request $request, CartService $cartService)
    {
        // Validate dữ liệu form
        $request->validate([
            'address_id' => 'nullable|exists:addresses,id',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'district' => 'required|string|max:100',
            'ward' => 'required|string|max:100',
            'zip_code' => 'nullable|string|max:20',
        ]);

        DB::beginTransaction();

        try {
            // 🟢 Nếu chọn địa chỉ có sẵn
            if ($request->address_id) {
                $address = Address::where('id', $request->address_id)
                    ->where('user_id', auth()->id())
                    ->firstOrFail();
            } 
            // 🟢 Nếu nhập địa chỉ mới → tạo Address mới
            else {
                $address = auth()->user()->addresses()->create([
                    'full_name' => $request->name,
                    'phone' => $request->phone,
                    'address' => $request->address,
                    'city' => $request->city,
                    'district' => $request->district,
                    'ward' => $request->ward,
                    'zip_code' => $request->zip_code ?? null,
                    'is_default' => false,
                ]);
            }

            // Lấy giỏ hàng
            $cart = $cartService->getCart();

            if (!$cart || $cart->items->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Giỏ hàng trống'
                ]);
            }
            // Tạo Order
            $order = Order::create([
                'order_code' => 'OD' . now()->format('Ymd') . Str::random(6),
                'user_id' => auth()->id(),
                'address_id' => $address->id, // không NULL
                'subtotal' => $cart->subtotal(),
                'shipping_cost' => 0,
                'total_price' =>  $cart->total(),
                'payment_method' => 'cod',
                'status' => 'pending',
                'notes' => $request->notes ?? null,
            ]);

            // Tạo OrderItem từ cart
            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'comic_id' => $item->comic_id,
                    'quantity' => $item->quantity,
                    'price' => $item->discounted_price,
                ]);
            }

            // Xóa giỏ hàng
            $cartService->clear();

            DB::commit();

            return redirect()->route('orders.show', $order)
                ->with('success', 'Đặt hàng thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e; 
        }
    }
}

