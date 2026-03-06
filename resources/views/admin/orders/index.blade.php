@extends('admin.layouts.admin')

@section('title', 'Quản lý đơn hàng')

@section('breadcrumb')
<li>/</li>
<a href="{{ route('admin.orders.index') }}" class="text-gray-800 font-medium">Đơn hàng</a>
@endsection

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h2 class="text-lg font-semibold mb-4">Danh sách đơn hàng</h2>
    <div class="flex flex-wrap gap-2 mb-6 border-b pb-4">
        <a href="{{ route('admin.orders.index') }}" 
        class="px-4 py-2 rounded-full text-sm font-medium {{ !request('status') ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
            Tất cả
        </a>
        
        @foreach(['pending' => 'Chờ xử lý', 'confirmed' => 'Đã xác nhận', 'shipping' => 'Đang giao', 'delivered' => 'Đã giao', 'cancelled' => 'Đã hủy'] as $key => $label)
            <a href="{{ route('admin.orders.index', ['status' => $key]) }}" 
            class="px-4 py-2 rounded-full text-sm font-medium {{ request('status') === $key ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>
    <table class="min-w-full divide-y divide-gray-200 text-left">
        <thead>
            <tr>
                <th class="px-4 py-2">Mã đơn</th>
                <th class="px-4 py-2">Khách hàng</th>
                <th class="px-4 py-2">Tổng tiền</th>
                <th class="px-4 py-2">Trạng thái</th>
                <th class="px-4 py-2">Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td class="px-4 py-2"><a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600">#{{ $order->order_code }}</a></td>
                <td class="px-4 py-2">{{ $order->user->name }}</td>
                <td class="px-4 py-2">{{ number_format($order->total_price) }}đ</td>
                <td class="px-4 py-2">
                    <span class="{{ $order->status == 'pending' ? ' text-yellow-800' : '' }}
                        {{ $order->status == 'confirmed' ? ' text-blue-800' : '' }}
                        {{ $order->status == 'shipping' ? ' text-purple-800' : '' }}
                        {{ $order->status == 'delivered' ? ' text-green-800' : '' }}
                        {{ $order->status == 'cancelled' ? ' text-red-800' : '' }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </td>
                <td class="px-4 py-2">
                    <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600">Xem</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $orders->links() }}
    </div>
</div>
@endsection
