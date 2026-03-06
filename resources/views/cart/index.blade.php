@include('partials.header')
<style>
        .cart-link {
            color: #2563eb  !important; /* text-blue-600 */
        }
    </style>
<body class="bg-gray-50 min-h-screen">

@php
    $showSearch = false;
@endphp

@include('partials.header1')

<main class="container mx-auto px-4 py-8">

    <!-- Page Header -->
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                <i class="fas fa-shopping-cart text-blue-600 mr-3"></i>
                Giỏ hàng của bạn
            </h1>
            @if($cart && $cart->items->count() > 0)
            <p class="text-gray-600 mt-2">
                Bạn đang có 
                <span class="font-semibold text-blue-600">
                    {{ $cart->items->sum('quantity') }}
                </span>
                sản phẩm trong giỏ
            </p>
            @endif
        </div>
    </div>

    {{-- GIỎ HÀNG RỖNG --}}
    @if(!$cart || $cart->items->isEmpty())
        <div class="max-w-2xl mx-auto text-center py-16 bg-white rounded-xl shadow">
            <i class="fas fa-shopping-cart text-6xl text-gray-300 mb-6"></i>
            <h2 class="text-2xl font-bold mb-4">Giỏ hàng trống</h2>
            <p class="text-gray-500 mb-8">
                Bạn chưa thêm sản phẩm nào vào giỏ hàng
            </p>
            <a href="{{ route('home') }}"
               class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold">
                <i class="fas fa-compass mr-2"></i>
                Tiếp tục mua sắm
            </a>
        </div>

    {{-- CÓ SẢN PHẨM --}}
    @else
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Danh sách sản phẩm -->
        <div class="lg:col-span-2 space-y-4">
            @foreach($cart->items as $item)
            <div class="bg-white rounded-xl shadow p-4 flex gap-4">

                <!-- Ảnh -->
                <div class="w-24 h-32 shrink-0">
                    @if($item->comic->cover_image)
                        <img src="{{ asset($item->comic->cover_image) }}"
                             class="w-full h-full object-cover rounded">
                    @else
                        <div class="w-full h-full bg-gray-100 flex items-center justify-center rounded">
                            <i class="fas fa-book text-gray-400"></i>
                        </div>
                    @endif
                </div>

                <!-- Thông tin -->
                <div class="flex-1">
                    <h3 class="font-bold text-lg">
                        {{ $item->comic->title }}
                    </h3>

                    <p class="text-sm text-gray-600 mt-1">
                        <i class="fas fa-user-pen mr-1"></i>
                        {{ $item->comic->author->name }}
                    </p>

                    <p class="text-sm text-gray-600">
                        <i class="fas fa-building mr-1"></i>
                        {{ $item->comic->publisher->name }}
                    </p>

                    <div class="flex items-center justify-between mt-4">

                        <!-- Số lượng -->
                        <form action="{{ route('cart.update') }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            <input type="hidden" name="item_id" value="{{ $item->id }}">
                            <input type="number"
                                   name="quantity"
                                   min="1"
                                   max="{{ $item->comic->stock_quantity }}"
                                   value="{{ $item->quantity }}"
                                   class="w-16 border rounded px-2 py-1"
                                   onchange="this.form.submit()">
                        </form>

                        <!-- Giá -->
                        <div class="text-right">
                            <p class="font-semibold text-red-600">
                                {{ number_format($item->discounted_price) }}đ
                            </p>
                            <p class="text-sm text-gray-500">
                                Tạm tính: {{ number_format($item->subtotal) }}đ
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Xóa -->
                <form action="{{ route('cart.remove') }}" method="POST">
                    @csrf
                    <input type="hidden" name="item_id" value="{{ $item->id }}">
                    <button class="text-red-500 hover:text-red-700">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </div>
            @endforeach
        </div>

        <!-- Tổng tiền -->
        <div class="bg-white rounded-xl shadow p-6 h-fit">
            <h3 class="text-xl font-bold mb-4">Tóm tắt đơn hàng</h3>

            <div class="flex justify-between mb-3">
                <span>Tạm tính</span>
                <span class="font-semibold">
                    {{ number_format($cart->total()) }}đ
                </span>
            </div>

            <div class="flex justify-between mb-4">
                <span>Phí vận chuyển</span>
                <span class="text-green-600">Miễn phí</span>
            </div>

            <hr class="mb-4">

            <div class="flex justify-between text-lg font-bold mb-6">
                <span>Tổng cộng</span>
                <span class="text-red-600">
                    {{ number_format($cart->total()) }}đ
                </span>
            </div>

            <a href="{{ route('checkout.index') }}"
               class="block w-full text-center bg-blue-600 text-white py-3 rounded-lg font-semibold">
                Tiến hành thanh toán
            </a>
        </div>
    </div>
    @endif

</main>

@include('partials.footer')

<meta name="csrf-token" content="{{ csrf_token() }}">
</body>
</html>
