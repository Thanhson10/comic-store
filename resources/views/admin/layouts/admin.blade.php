<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - @yield('title', 'BanTruyen')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="//unpkg.com/alpinejs" defer></script>
    
</head>
<body class="bg-gray-100">
    <!-- Top Navbar -->
    <nav class="bg-gray-800 text-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between h-16">
                <!-- Logo & Brand -->
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center">
                        <i class="fas fa-crown text-lg"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold">BanTruyen Admin</h1>
                        <p class="text-xs text-gray-300">Quản trị hệ thống</p>
                    </div>
                </div>

                <!-- User Menu -->
                <div class="flex items-center space-x-4">
                  
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open"
                                class="flex items-center space-x-2">
                            <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center">
                                <i class="fas fa-user"></i>
                            </div>
                            <span>{{ Auth::user()->name }}</span>
                            <i class="fas fa-chevron-down text-xs" :class="{ 'transform rotate-180': open }"></i>
                        </button>
                        
                        <div x-show="open"
                            class="absolute right-0 mt-2 w-48 bg-white text-gray-800 rounded-md shadow-lg py-1 z-50"
                            @click.outside="open = false">
                            
                            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 hover:bg-gray-100">
                                <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                            </a>
                            
                            <div class="border-t border-gray-200 my-1"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 hover:bg-gray-100 text-red-600">
                                    <i class="fas fa-sign-out-alt mr-2"></i>Đăng xuất
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-md sidebar">
            <nav class="p-4">
                <ul class="space-y-2">
                    <!-- Dashboard -->
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition {{ request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-600' : 'text-gray-700' }}">
                            <i class="fas fa-tachometer-alt w-5"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <!-- Comics Management -->
                    <li class="mt-6">
                        <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Quản lý truyện</p>
                    </li>
                    <li>
                        <a href="{{ route('admin.comics.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition {{ request()->routeIs('admin.comics.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700' }}">
                            <i class="fas fa-book w-5"></i>
                            <span>Truyện tranh</span>
                            <!-- <span class="ml-auto bg-blue-100 text-blue-600 text-xs px-2 py-1 rounded-full">{{ App\Models\Comic::count() }}</span> -->
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.authors.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition {{ request()->routeIs('admin.authors.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700' }}">
                            <i class="fas fa-user-edit w-5"></i>
                            <span>Tác giả</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.publishers.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition {{ request()->routeIs('admin.publishers.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700' }}">
                            <i class="fas fa-building w-5"></i>
                            <span>Nhà xuất bản</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.categories.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition {{ request()->routeIs('admin.categories.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700' }}">
                            <i class="fas fa-tags w-5"></i>
                            <span>Thể loại</span>
                        </a>
                    </li>

                    <!-- Discounts -->
                    <li class="mt-6">
                        <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Khuyến mãi</p>
                    </li>
                    <li>
                        <a href="{{ route('admin.discounts.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition {{ request()->routeIs('admin.discounts.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700' }}">
                            <i class="fas fa-percent w-5"></i>
                            <span>Mã giảm giá</span>
                        </a>
                    </li>

                    <!-- Orders -->
                    <li class="mt-6">
                        <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Bán hàng</p>
                    </li>
                    <li>
                        <a href="{{ route('admin.orders.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition {{ request()->routeIs('admin.orders.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700' }}">
                            <i class="fas fa-shopping-cart w-5"></i>
                            <span>Đơn hàng</span>
                            <!-- <span class="ml-auto bg-yellow-100 text-yellow-600 text-xs px-2 py-1 rounded-full">{{ App\Models\Order::where('status', 'pending')->count() }} mới</span> -->
                        </a>
                    </li>

                    <!-- Users -->
                    <li class="mt-6">
                        <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Người dùng</p>
                    </li>
                    <li>
                        <a href="{{ route('admin.customers.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition {{ request()->routeIs('admin.customers.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700' }}">
                            <i class="fas fa-users w-5"></i>
                            <span>Khách hàng</span>
                            <!-- <span class="ml-auto bg-green-100 text-green-600 text-xs px-2 py-1 rounded-full">{{ App\Models\User::count() -1 }}</span> -->
                        </a>
                    </li>

                    <!-- Settings -->
                    <li class="mt-6">
                        <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Cài đặt</p>
                    </li>
                    <li>
                        <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition text-gray-700">
                            <i class="fas fa-cog w-5"></i>
                            <span>Cài đặt hệ thống</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 content-area p-6">
            <!-- Page Header -->
            <div class="mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">@yield('title')</h2>
                        <p class="text-gray-600">@yield('subtitle', 'Quản lý hệ thống BanTruyen')</p>
                    </div>
                    <div class="flex items-center space-x-3">
                        @yield('header-actions')
                    </div>
                </div>
                <!-- Breadcrumb -->
                <nav class="mt-2" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-2 text-sm text-gray-500">
                        <li>
                            <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-600">Dashboard</a>
                        </li>
                        @yield('breadcrumb')
                    </ol>
                </nav>
            </div>

            <!-- Flash Messages -->
            @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
                <div class="flex items-center">
                    <div class="shrink-0">
                        <i class="fas fa-check-circle text-green-400 text-lg"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                    </div>
                    <div class="ml-auto pl-3">
                        <button type="button" onclick="this.parentElement.parentElement.parentElement.remove()" class="text-green-500 hover:text-green-600">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>
            @endif

            @if(session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="flex items-center">
                    <div class="shrink-0">
                        <i class="fas fa-exclamation-circle text-red-400 text-lg"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Main Content -->
            @yield('content')
        </main>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        // Initialize Select2
        $(document).ready(function() {
            $('.select2').select2({
                theme: 'classic',
                width: '100%'
            });

            // Confirm delete
            $('.confirm-delete').on('click', function(e) {
                if (!confirm('Bạn có chắc chắn muốn xóa?')) {
                    e.preventDefault();
                }
            });

            // Toggle sidebar on mobile
            $('#sidebar-toggle').on('click', function() {
                $('aside').toggleClass('hidden');
            });
        });
    </script>
    @yield('scripts')
</body>
</html>