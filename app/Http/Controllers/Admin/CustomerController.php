<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'user')
                    ->withCount(['orders'])
                    ->withSum('orders as total_spent', 'total_price');
        
        // Filter: Tìm kiếm
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%");
            });
        }
        
        // Filter: Khoảng thời gian đăng ký
        if ($request->filled('registered_from')) {
            $query->where('created_at', '>=', $request->input('registered_from'));
        }
        
        if ($request->filled('registered_to')) {
            $query->where('created_at', '<=', $request->input('registered_to') . ' 23:59:59');
        }
        
        // Sắp xếp
        $sort = $request->input('sort', 'newest');
        switch ($sort) {
            case 'oldest':
                $query->oldest();
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            case 'spent_high':
                $query->orderByDesc('total_spent');
                break;
            case 'spent_low':
                $query->orderBy('total_spent', 'asc');
                break;
            case 'orders_high':
                $query->orderByDesc('orders_count');
                break;
            case 'orders_low':
                $query->orderBy('orders_count', 'asc');
                break;
            default: // newest
                $query->latest();
                break;
        }
        
        $customers = $query->paginate(20)->appends($request->except('page'));
          
        // Truyền $request đến view
        return view('admin.customers.index', compact('customers', 'request'));
    }

    public function show(User $customer)
    {
        // Kiểm tra user có phải là khách hàng không
        if ($customer->role !== 'user') {
            abort(403, 'Chỉ có thể xem thông tin khách hàng');
        }
        
        // Load thông tin chi tiết
        $orders = $customer->orders()
                           ->with(['items.comic'])
                           ->latest()
                           ->paginate(10);
        
        $wishlists = $customer->wishlists()
                              ->with('comic')
                              ->latest()
                              ->paginate(10);
        
        // Thống kê 
        $stats = [
            'total_orders' => $customer->orders()->count(),
            'total_spent' => $customer->orders()->sum('total_price') ?? 0,  
            'avg_order_value' => $customer->orders()->avg('total_price') ?? 0,  
            'wishlist_count' => $customer->wishlists()->count(),
            'last_order' => $customer->orders()->latest()->first(),
        ];
        
        return view('admin.customers.show', compact('customer', 'orders', 'wishlists', 'stats'));
    }
}