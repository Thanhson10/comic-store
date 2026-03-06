@extends('admin.layouts.admin')

@section('title', 'Chi tiết đơn hàng')

@section('breadcrumb')
<li>/</li>
<li>
    <a href="{{ route('admin.orders.index') }}" class="text-gray-800 font-medium">Đơn hàng</a>
</li>
<li>/</li>
<li class="text-gray-800 font-medium">#{{ $order->order_code }}</li>
@endsection

@section('content')
<a href="{{ route('admin.orders.index') }}" class="text-blue-600  mb-4 inline-block">
    Quay lại danh sách
</a>

<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <h2 class="text-lg font-semibold mb-2">Thông tin khách hàng</h2>
    <p><strong>Tên:</strong> {{ $order->user->name }}</p>
    <p><strong>Email:</strong> {{ $order->user->email }}</p>
    <p><strong>Địa chỉ:</strong> {{ $order->address->address ?? 'Chưa có' }}</p>
</div>

<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <h2 class="text-lg font-semibold mb-2">Sản phẩm</h2>
    <table class="min-w-full table-auto text-left">
        <thead>
            <tr class="border-b bg-gray-50">
                <th class="px-4 py-2">Tên sản phẩm</th>
                <th class="px-4 py-2">Số lượng</th>
                <th class="px-4 py-2">Giá</th>
                <th class="px-4 py-2">Tạm tính</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr class="border-b hover:bg-gray-50">
                <td class="px-4 py-2">{{ $item->comic->title }}</td>
                <td class="px-4 py-2">{{ $item->quantity }}</td>
                <td class="px-4 py-2">{{ number_format($item->price) }}đ</td>
                <td class="px-4 py-2">{{ number_format($item->subtotal) }}đ</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="bg-white rounded-lg shadow-md p-6 flex justify-between items-center">
    <div>
        <p class="text-lg font-semibold">Tổng tiền: <span class="text-red-600">{{ number_format($order->total_price) }}đ</span></p>
        <p>Trạng thái: <strong>{{ ucfirst($order->status) }}</strong></p>
    </div>

    @if($order->status == 'pending')
    <div class="flex gap-3"> <form action="{{ route('admin.orders.confirm', $order) }}" method="POST">
            @csrf
            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                Xác nhận đơn
            </button>
        </form>

        <form action="{{ route('admin.orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này?')">
            @csrf
            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                Hủy đơn
            </button>
        </form>

    </div>
    @endif
</div>
@endsection
