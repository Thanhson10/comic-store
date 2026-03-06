@include('partials.header')
    <style>
        body {
            background-color: #f8f9fa;
        }
        .account-container {
            max-width: 800px;
            margin: 0 auto;
        }
        .info-card {
            border-radius: 10px;
            border: 1px solid #dee2e6;
        }
        .info-label {
            font-weight: 600;
            color: #495057;
            min-width: 120px;
        }
        .info-value {
            color: #212529;
        }
        .role-badge {
            font-size: 0.8rem;
            padding: 0.25rem 0.75rem;
        }
    </style>

<body>
    @php
        $showSearch = false; // Ẩn search bar
    @endphp
    @include('partials.header1')
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        <strong>✅ Thành công!</strong> {{ session('success') }}
    </div>
    @endif

    @if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
        <strong>⚠️ Lỗi!</strong> {{ session('error') }}
    </div>
    @endif

    <!-- Main Content -->
    <div class="container py-5">
        <div class="account-container">
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Thông tin tài khoản</h1>
            </div>

            <!-- Account Information Card -->
            <div class="card info-card shadow-sm mb-4">
                <div class="card-header bg-white border-bottom-0 pt-4">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user-circle text-primary me-2"></i>
                        Thông tin cá nhân
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Tên -->
                    <div class="row mb-3 align-items-center">
                        <div class="col-md-3">
                            <span class="info-label">Họ và tên:</span>
                        </div>
                        <div class="col-md-9">
                            <span class="info-value">{{ $user->name }}</span>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="row mb-3 align-items-center">
                        <div class="col-md-3">
                            <span class="info-label">Email:</span>
                        </div>
                        <div class="col-md-9">
                            <span class="info-value">{{ $user->email }}</span>
                        </div>
                    </div>

                    <!-- Số điện thoại -->
                    <div class="row mb-3 align-items-center">
                        <div class="col-md-3">
                            <span class="info-label">Số điện thoại:</span>
                        </div>
                        <div class="col-md-9">
                            <span class="info-value">
                                @if($user->phone)
                                    {{ $user->phone }}
                                @else
                                    <i class="text-muted">Chưa cập nhật</i>
                                @endif
                            </span>
                        </div>
                    </div>

                    <!-- Địa chỉ -->
                    <div class="row mb-3 align-items-center">
                        <div class="col-md-3">
                            <span class="info-label">Địa chỉ:</span>
                        </div>
                        <div class="col-md-9">
                            <span class="info-value">
                                @if($user->address)
                                    {{ $user->address }}
                                @else
                                    <i class="text-muted">Chưa cập nhật</i>
                                @endif
                            </span>
                        </div>
                    </div>

                    <!-- Ngày tạo tài khoản -->
                    <div class="row align-items-center">
                        <div class="col-md-3">
                            <span class="info-label">Ngày tham gia:</span>
                        </div>
                        <div class="col-md-9">
                            <span class="info-value">
                                {{ $user->created_at->format('d/m/Y H:i') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="row g-3">
                <!-- Nút Chỉnh sửa -->
                <div class="col-md-6">
                    <a href="{{ route('account.edit') }}" class="btn btn-outline-primary w-100">
                        <i class="fas fa-edit me-2"></i>Chỉnh sửa thông tin
                    </a>
                </div>

                <!-- Nút Địa chỉ của tôi -->
                <div class="col-md-6">
                    <a href="{{ route('account.addresses') }}" class="btn btn-outline-success w-100">
                        <i class="fas fa-map-marker-alt me-2"></i>Địa chỉ của tôi
                    </a>
                </div>

                <!-- Nút Đổi mật khẩu -->
                <div class="col-md-6">
                    <a href="{{ route('account.change-password') }}" class="btn btn-outline-warning w-100">
                        <i class="fas fa-key me-2"></i>Đổi mật khẩu
                    </a>
                </div>

                <!-- Nút Đơn hàng của tôi -->
                <div class="col-md-6">
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-info w-100">
                        <i class="fas fa-shopping-bag me-2"></i>Đơn hàng của tôi
                    </a>
                </div>
            </div>
        </div>
    </div>

     @include('partials.footer')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>