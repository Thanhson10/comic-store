@include('partials.header')

<body class="bg-gray-50 min-h-screen">

@php
    $showSearch = false;
@endphp

@include('partials.header1')

<main class="container mx-auto px-4 py-8">

    <h1 class="text-3xl font-bold mb-8">
        <i class="fas fa-credit-card text-green-600 mr-3"></i>
        Thanh toán
    </h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Thông tin khách hàng -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow p-6">
            <h2 class="text-xl font-bold mb-4">Thông tin giao hàng</h2>
            <form action="{{ route('checkout.placeOrder') }}" method="POST">
                @csrf
                @if($addresses->count())
                <div class="mb-4">
                    <label class="block mb-1 font-semibold">
                        Chọn địa chỉ đã lưu
                    </label>
                    <select id="addressSelect" name="address_id"
                        class="border rounded px-4 py-2 w-full">
                        <option value="">-- Nhập địa chỉ mới --</option>

                        @foreach($addresses as $addr)
                            <option value="{{ $addr->id }}"
                                data-name="{{ $addr->full_name }}"
                                data-phone="{{ $addr->phone }}"
                                data-address="{{ $addr->address }}"
                                data-city="{{ $addr->city }}"
                                data-district="{{ $addr->district }}"
                                data-ward="{{ $addr->ward }}"
                                {{ $defaultAddress && $defaultAddress->id === $addr->id ? 'selected' : '' }}
                            >
                                {{ $addr->full_name }} - {{ $addr->address }}
                                @if($addr->is_default) (Mặc định) @endif
                            </option>
                        @endforeach
                    </select>
                </div>
                @endif
                
                <input required name="name" id="name"
                    value="{{ $defaultAddress->full_name ?? '' }}"
                    placeholder="Họ tên"
                    class="border rounded px-4 py-2">

                <input required name="phone" id="phone"
                    value="{{ $defaultAddress->phone ?? '' }}"
                    placeholder="Số điện thoại"
                    class="border rounded px-4 py-2">

                <input required name="address" id="address"
                    value="{{ $defaultAddress->address ?? '' }}"
                    placeholder="Địa chỉ"
                    class="border rounded px-4 py-2 md:col-span-2">

                <input required name="city" id="city"
                    value="{{ $defaultAddress->city ?? '' }}"
                    placeholder="Thành phố"
                    class="border rounded px-4 py-2">
                
                <input required name="district" id="district"
                    value="{{ $defaultAddress->district ?? '' }}"
                    placeholder="Quận/Huyện"
                    class="border rounded px-4 py-2">

                <input required name="ward" id="ward"
                    value="{{ $defaultAddress->ward ?? '' }}"
                    placeholder="Phường/Xã"
                    class="border rounded px-4 py-2">

                <button class="mt-6 btn btn-primary">
                    Đặt hàng
                </button>
            </form>
        </div>

        <!-- Tóm tắt đơn hàng -->
        <div class="bg-white rounded-xl shadow p-6 h-fit">
            <h3 class="text-xl font-bold mb-4">Đơn hàng</h3>

            @foreach($cart->items as $item)
            <div class="flex justify-between mb-2 text-sm">
                <span>{{ $item->comic->title }} × {{ $item->quantity }}</span>
                <span>{{ number_format($item->subtotal) }}đ</span>
            </div>
            @endforeach

            <hr class="my-4">

            <div class="flex justify-between font-bold text-lg">
                <span>Tổng cộng</span>
                <span class="text-red-600">
                    {{ number_format($cart->total()) }}đ
                </span>
            </div>
        </div>
    </div>

</main>
<script>
document.getElementById('addressSelect')?.addEventListener('change', function () {
    const option = this.options[this.selectedIndex];

    if (!option.value) {
        // Nếu chọn "-- Nhập địa chỉ mới --" thì xóa hết input
        document.getElementById('name').value = '';
        document.getElementById('phone').value = '';
        document.getElementById('address').value = '';
        document.getElementById('city').value = '';
        document.getElementById('district').value = '';
        document.getElementById('ward').value = '';
        return;
    }

    // Điền thông tin từ data attributes
    document.getElementById('name').value = option.dataset.name;
    document.getElementById('phone').value = option.dataset.phone;
    document.getElementById('address').value = option.dataset.address;
    document.getElementById('city').value = option.dataset.city;
    document.getElementById('district').value = option.dataset.district;
    document.getElementById('ward').value = option.dataset.ward;
});
</script>

<script>
window.addEventListener('DOMContentLoaded', () => {
    const select = document.getElementById('addressSelect');
    if (select && select.value) {
        select.dispatchEvent(new Event('change'));
    }
});
</script>


@include('partials.footer')
</body>
</html>
