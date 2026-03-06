@include('partials.header')
@include('partials.header1')
<div class="container py-5">
    <a href="{{ route('account.show') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Quay lại
     </a>
    <h3 class="mb-4">📍 Địa chỉ của tôi</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Form thêm địa chỉ -->
    <div class="card mb-4">
        <div class="card-header fw-bold">➕ Thêm địa chỉ mới</div>
        <div class="card-body">
            <form method="POST" action="{{ route('account.addresses.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <input class="form-control" name="full_name" placeholder="Họ tên" required>
                    </div>
                    <div class="col-md-6">
                        <input class="form-control" name="phone" placeholder="Số điện thoại" required>
                    </div>
                    <div class="col-md-12">
                        <input class="form-control" name="address" placeholder="Địa chỉ chi tiết" required>
                    </div>
                    <div class="col-md-4">
                        <input class="form-control" name="city" placeholder="Tỉnh/Thành" required>
                    </div>
                    <div class="col-md-4">
                        <input class="form-control" name="district" placeholder="Quận/Huyện" required>
                    </div>
                    <div class="col-md-4">
                        <input class="form-control" name="ward" placeholder="Phường/Xã" required>
                    </div>
                    <div class="col-md-12 form-check ms-2">
                        <input type="checkbox" class="form-check-input" name="is_default" value="1">
                        <label class="form-check-label">Đặt làm địa chỉ mặc định</label>
                    </div>
                    <div class="col-md-12">
                        <button class="btn btn-primary">Lưu địa chỉ</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Danh sách địa chỉ -->
    @foreach($addresses as $address)
        <div class="card mb-3 {{ $address->is_default ? 'border-success' : '' }}">
            <div class="card-body">
                <h6>
                    {{ $address->full_name }} - {{ $address->phone }}
                    @if($address->is_default)
                        <span class="badge bg-success ms-2">Mặc định</span>
                    @endif
                </h6>
                <p class="mb-2">
                    {{ $address->address }},
                    {{ $address->ward }},
                    {{ $address->district }},
                    {{ $address->city }}
                </p>

                <div class="d-flex gap-2">
                    <!-- Update -->
                    <form method="POST" action="{{ route('account.addresses.update', $address) }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="full_name" value="{{ $address->full_name }}">
                        <input type="hidden" name="phone" value="{{ $address->phone }}">
                        <input type="hidden" name="address" value="{{ $address->address }}">
                        <input type="hidden" name="city" value="{{ $address->city }}">
                        <input type="hidden" name="district" value="{{ $address->district }}">
                        <input type="hidden" name="ward" value="{{ $address->ward }}">
                        <input type="hidden" name="is_default" value="1">
                        <button class="btn btn-primary">
                            Đặt mặc định
                        </button>
                    </form>

                    <!-- Delete -->
                    <form method="POST" action="{{ route('account.addresses.destroy', $address) }}"
                          onsubmit="return confirm('Xóa địa chỉ này?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger">Xóa</button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>

@include('partials.footer')
