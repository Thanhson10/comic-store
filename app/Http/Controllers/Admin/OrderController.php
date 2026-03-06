<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::query()
            ->when($request->status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString(); 

        return view('admin.orders.index', compact('orders'));
    }

    // 2. Xem chi tiết đơn hàng
    public function show(Order $order)
    {
        $order->load('items.comic', 'user', 'address'); 
        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,shipping,delivered,cancelled'
        ]);

        $order->update([
            'status' => $request->status
        ]);

        return redirect()->back()->with('success', 'Cập nhật trạng thái thành công!');
    }

    // 4. Hủy đơn
    public function cancel(Order $order)
    {
        if ($order->status != 'pending') {
            return redirect()->back()->with('error', 'Chỉ có đơn đang chờ xử lý mới hủy được.');
        }

        $order->update([
            'status' => 'cancelled'
        ]);

        return redirect()->back()->with('success', 'Đơn hàng đã được hủy.');
    }
    public function confirm(Order $order)
    {
        if ($order->status != 'pending') {
            return redirect()->back()->with('error', 'Chỉ có thể xác nhận đơn hàng đang ở trạng thái chờ xử lý.');
        }

        $order->update([
            'status' => 'confirmed'
        ]);

        return redirect()->back()->with('success', 'Đơn hàng đã được xác nhận thành công.');
    }
}
