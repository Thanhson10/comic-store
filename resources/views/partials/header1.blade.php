<!-- Header -->
    <header class="bg-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <!-- Top Header -->
            <div class="flex items-center justify-between py-4">
                <!-- Logo -->
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center">
                        <span class="text-white font-bold text-lg">Hi</span>
                    </div>
                    <span class="text-2xl font-bold text-gray-800">BanTruyen</span>
                </div>
                
                <!-- Search Bar -->
                @if($showSearch ?? true)
                <div class="flex-1 max-w-2xl mx-8">
                    <form action="{{ route('home.search') }}" method="GET" class="relative">
                        <input 
                            type="text" 
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Tìm kiếm truyện, tác giả, nhà xuất bản..." 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                        <button type="submit" class="absolute right-3 top-1/2 transform -translate-y-1/2">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>
                @endif
                <!-- User Actions -->
                <div class="flex items-center space-x-6">
                    <a href="{{ route('wishlist.index') }}" class="wishlist-link">
                        <i class="fas fa-heart text-lg"></i>
                        <span class="text-sm">Yêu thích</span>
                    </a>
                    <a href="{{ route('cart.index') }}" class="cart-link">
                        <i class="fas fa-shopping-cart text-lg"></i>
                        <span class="text-sm">Giỏ hàng</span>
                    </a>
                    
                    @auth
                    <!-- Khi đã đăng nhập -->
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                        <button 
                            @click="open = !open"
                            class="flex items-center space-x-2"
                        >
                            <i class="fas fa-user-circle text-lg"></i>
                            <span class="text-sm">{{ Auth::user()->name }}</span>
                            <i class="fas fa-chevron-down text-xs" :class="{ 'transform rotate-180': open }"></i>
                        </button>
                        
                        <div 
                            x-show="open"
                            class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50"
                        >
                            <a href="{{ route('account.show') }}" class="block px-4 py-2 text-sm">Tài khoản của tôi</a>
                            <a href="orders.index" class="block px-4 py-2 text-sm">Đơn hàng</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm">
                                    Đăng xuất
                                </button>
                            </form>
                        </div>
                    </div>
                    @else
                    <!-- Khi chưa đăng nhập -->
                    <a href="{{ route('login') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg">
                        <i class="fas fa-user mr-2"></i>
                        Đăng nhập
                    </a>
                    @endauth
                </div>
            </div>

            <!-- Navigation -->
            <nav class="border-t border-gray-200 py-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-8">
                        <a href="{{ route('home') }}">
                            <i class="fas fa-home mr-1"></i>Trang chủ
                        </a>
                        <a href="#">Truyện mới</a>
                        <a href="#">Bán chạy</a>
                        <a href="#">Khuyến mãi</a>
                        <a href="#">Liên hệ</a>
                    </div>
                    <div class="text-sm">
                        Hotline: <span class="font-semibold text-blue-600">012.345.6789</span>
                    </div>
                </div>
            </nav>
        </div>
    </header>