@extends('admin.layouts.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Tổng quan hệ thống')

@section('breadcrumb')
<li>/</li>
<li class="text-gray-800 font-medium">Dashboard</li>
@endsection

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Stat Card 1 -->
    <div class="stat-card bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Tổng truyện</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">{{ \App\Models\Comic::count() }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                <i class="fas fa-book text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Stat Card 2 -->
    <div class="stat-card bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Đơn hàng hôm nay</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">{{ \App\Models\Order::whereDate('created_at', today())->count() }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                <i class="fas fa-shopping-cart text-green-600 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Stat Card 3 -->
    <div class="stat-card bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Doanh thu hôm nay</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">{{ number_format(\App\Models\Order::whereDate('created_at', today())->sum('total_price')) }}đ</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                <i class="fas fa-money-bill-wave text-purple-600 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Stat Card 4 -->
    <div class="stat-card bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Khách hàng mới</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">{{ \App\Models\User::whereDate('created_at', today())->count() }}</p>
            </div>
            <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                <i class="fas fa-user-plus text-yellow-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Recent Orders -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-800">Đơn hàng gần đây</h3>
            <a href="{{ route('admin.orders.index') }}" class="text-sm text-blue-600 hover:text-blue-800">Xem tất cả</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="py-3 text-left text-xs font-medium text-gray-500 uppercase">Mã đơn</th>
                        <th class="py-3 text-left text-xs font-medium text-gray-500 uppercase">Khách hàng</th>
                        <th class="py-3 text-left text-xs font-medium text-gray-500 uppercase">Tổng tiền</th>
                        <th class="py-3 text-left text-xs font-medium text-gray-500 uppercase">Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach(\App\Models\Order::latest()->take(5)->get() as $order)
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="py-3">
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                                #{{ $order->order_code }}
                            </a>
                        </td>
                        <td class="py-3">{{ $order->user->name }}</td>
                        <td class="py-3">{{ number_format($order->total_price) }}đ</td>
                        <td class="py-3">
                            @if($order->status == 'pending')
                                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Chờ xử lý</span>
                            @elseif($order->status == 'confirmed')
                                <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">Đã xác nhận</span>
                            @elseif($order->status == 'shipping')
                                <span class="px-2 py-1 text-xs rounded-full bg-purple-100 text-purple-800">Đang giao</span>
                            @elseif($order->status == 'delivered')
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Đã giao</span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Đã hủy</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Comics -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-800">Truyện mới thêm</h3>
            <a href="{{ route('admin.comics.create') }}" class="text-sm text-blue-600">Thêm mới</a>
        </div>
        <div class="space-y-4">
            @foreach(\App\Models\Comic::latest()->take(5)->get() as $comic)
            <div class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-50">
                <div class="w-16 h-16 bg-gray-200 rounded-lg overflow-hidden shrink-0">
                    @if($comic->cover_image)
                    <img src="{{ asset($comic->cover_image) }}" alt="{{ $comic->title }}" class="w-full h-full object-cover">
                    @else
                    <div class="w-full h-full flex items-center justify-center bg-gray-100">
                        <i class="fas fa-book text-gray-400"></i>
                    </div>
                    @endif
                </div>
                <div class="flex-1">
                    <h4 class="font-medium text-gray-800">{{ $comic->title }}</h4>
                    <p class="text-sm text-gray-500">{{ $comic->author->name }} • {{ number_format($comic->price) }}đ</p>
                    <div class="flex items-center space-x-2 mt-1">
                        <span class="text-xs px-2 py-1 rounded-full {{ $comic->status == 'in_stock' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ $comic->status == 'in_stock' ? 'Còn hàng' : 'Hết hàng' }}
                        </span>
                        @if($comic->is_valid_discount)
                        <span class="text-xs px-2 py-1 rounded-full bg-red-100 text-red-800">
                            -{{ $comic->current_discount->value }}{{ $comic->current_discount->type == 'percentage' ? '%' : 'đ' }}
                        </span>
                        @endif
                    </div>
                </div>
                <div>
                    <a href="{{ route('admin.comics.edit', $comic) }}" class="text-blue-600 hover:text-blue-800">
                        <i class="fas fa-edit"></i>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection