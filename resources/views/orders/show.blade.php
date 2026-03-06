@include('partials.header')
@include('partials.header1')
<main class="container mx-auto px-4 py-8">
   <div class="text-end mb-3">
        <a href="{{ route('orders.index') }}" class="btn btn-primary">
             Quay lại danh sách đơn hàng
        </a>
    </div>  
    <h1 class="text-2xl font-bold mb-6">
        Đơn hàng #{{ $order->order_code }}
    </h1>

    <!-- Thông tin giao hàng -->
    <div class="bg-white p-6 rounded shadow mb-6">
        <h2 class="font-semibold mb-2">Thông tin giao hàng</h2>
        <p><strong>Người nhận:</strong> {{ $order->address->full_name ?? '' }}</p>
        <p><strong>SĐT:</strong> {{ $order->address->phone ?? '' }}</p>
        <p><strong>Địa chỉ:</strong> {{ $order->address->address ?? '' }}</p>
    </div>

    <!-- Sản phẩm -->
    <div class="bg-white p-6 rounded shadow mb-6">
        <h2 class="font-semibold mb-4">Sản phẩm</h2>

        @foreach($order->items as $item)
            <div class="flex justify-between border-b py-2 text-sm">
                <span>{{ $item->comic->title }} × {{ $item->quantity }}</span>
                <span>{{ number_format($item->subtotal) }}đ</span>
            </div>
        @endforeach
    </div>

    <!-- Tổng tiền -->
    <div class="bg-white p-6 rounded shadow">
        <div class="flex justify-between font-bold text-lg">
            <span>Tổng cộng</span>
            <span class="text-red-600">
                {{ number_format($order->total_price) }}đ
            </span>
        </div>

        <p class="mt-2 text-sm text-gray-600">
            Trạng thái: <strong>{{ ucfirst($order->status) }}</strong>
        </p>
    </div>
    <div class="mt-4 flex justify-end gap-2">
        @if($order->status === 'cancelled')
        <form action="{{ route('orders.reorder', $order) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-success">
                Đặt lại đơn hàng
            </button>
        </form>
        @endif
    </div>
</main>

@include('partials.footer')
