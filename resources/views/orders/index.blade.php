@include('partials.header')
@include('partials.header1')

<main class="container mx-auto px-4 py-8">

    <h1 class="text-3xl font-bold mb-6">
        <i class="fas fa-shopping-bag text-blue-600 mr-2"></i>
        Đơn hàng của tôi
    </h1>

    @if($orders->isEmpty())
        <p class="text-gray-600">Bạn chưa có đơn hàng nào.</p>
    @else
        <div class="grid gap-4">
            @foreach($orders as $order)
                <div class="bg-white p-4 rounded-xl shadow flex justify-between items-center">
                    <div>
                        <p><strong>Đơn hàng:</strong> #{{ $order->order_code }}</p>
                        <p><strong>Ngày đặt:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                        <p>
                            <strong>Trạng thái:</strong>
                            <span class="@if($order->status === 'pending')
                                         @elseif($order->status === 'confirmed')
                                         @elseif($order->status === 'shipping') 
                                         @elseif($order->status === 'delivered')
                                         @elseif($order->status === 'canceled')
                                         @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('orders.show', $order) }}" 
                           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            Xem chi tiết
                        </a>

                        @if($order->status === 'pending')
                            <form action="{{ route('orders.cancel', $order) }}" method="POST">
                                @csrf
                                <button type="submit" 
                                        class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700"
                                        onclick="return confirm('Bạn có chắc muốn hủy đơn này?')">
                                    Hủy đơn
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</main>

@include('partials.footer')
