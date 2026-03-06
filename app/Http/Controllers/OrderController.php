<?php
namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\CartService;
class OrderController extends Controller
{   
    public function show(Order $order)
    {
        abort_if($order->user_id !== auth()->id(), 403);

        $order->load(['items.comic', 'address']);

        return view('orders.show', compact('order'));
    }
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('orders.index', compact('orders'));
    }

    // Hủy đơn hàng
    public function cancel(Order $order)
    {
        // Chỉ cho phép hủy đơn của chính user và còn trạng thái 'pending'
        if ($order->user_id !== auth()->id() || $order->status !== 'pending') {
            return redirect()->back()->with('error', 'Không thể hủy đơn này!');
        }

        $order->status = 'cancelled';
        $order->save();

        return redirect()->back()->with('success', 'Đơn hàng đã được hủy.');
    }
    public function reorder(Order $order)
    {
        // Chỉ cho phép đặt lại đơn hàng của chính user và đang hủy
        if ($order->user_id !== auth()->id() || $order->status !== 'cancelled') {
            return redirect()->back()->with('error', 'Không thể đặt lại đơn này!');
        }

        $cartService = app(CartService::class);
        $cart = $cartService->getCart();

        // Xóa giỏ hàng hiện tại
        $cartService->clear();

        // Thêm lại các item từ order vào giỏ hàng
        foreach ($order->items as $item) {
            $cartService->addToCart($item->comic_id, $item->quantity);
        }

        return redirect()->route('checkout.index')->with('success', 'Đơn hàng đã được thêm vào giỏ hàng. Bạn có thể đặt lại.');
    }
}