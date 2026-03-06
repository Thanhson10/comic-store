<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>BanTruyen - Cửa hàng truyện tranh trực tuyến</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="//unpkg.com/alpinejs" defer></script>
</head>
<body class="bg-gray-50">
    <!-- Flash Messages -->
    @if(session('success'))
    <div class="bg-green-500 text-white py-3 px-4 mb-4">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <i class="fas fa-check-circle"></i>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.parentElement.remove()" class="text-white hover:text-gray-200">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
    @endif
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
                <!-- User Actions -->
                <div class="flex items-center space-x-6">
                    <a href="{{ route('wishlist.index') }}">
                        <i class="fas fa-heart text-lg"></i>
                        <span class="text-sm">Yêu thích</span>
                    </a>
                    <a href="{{ route('cart.index') }}">
                        <i class="fas fa-shopping-cart"></i>
                        <span>Giỏ hàng</span>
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
                            <a href="{{ route('orders.index') }}" class="block px-4 py-2 text-sm">Đơn hàng</a>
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
                        <a href="#">Trang chủ</a>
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

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">

        <!-- Filters and Products -->
        <div class="flex gap-8">
            <!-- Sidebar Filters -->
            <aside class="w-80 shrink-0">
                <form action="{{ route('home.search') }}" method="GET" id="filter-form">
                    <!-- <input type="hidden" name="sort" value="{{ request('sort', 'newest') }}">  -->
                    <div class="bg-white rounded-lg shadow-md p-6 sticky top-32">
                        <h3 class="font-bold text-lg mb-4 text-gray-800">Bộ lọc tìm kiếm</h3>
                        
                        <!-- Category Filter -->
                        <div class="mb-6">
                            <h4 class="font-semibold mb-3 text-gray-700">Thể loại</h4>
                            
                            <!-- Search box -->
                            <input type="text" id="categorySearch" placeholder="Tìm kiếm thể loại..." 
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 mb-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            
                            <div class="max-h-60 overflow-y-auto border border-gray-200 rounded-lg p-3">
                                @foreach($categories->chunk(2) as $chunk)
                                <div class="flex space-x-4 mb-2">
                                    @foreach($chunk as $category)
                                    <label class="flex items-center flex-1">
                                        <input type="checkbox" name="categories[]" value="{{ $category->id }}" 
                                            {{ in_array($category->id, (array)request('categories', [])) ? 'checked' : '' }}
                                            class="mr-2 rounded border-gray-300 text-blue-600 focus:ring-blue-500 category-checkbox">
                                        <span class="text-sm">{{ $category->name }}</span>
                                    </label>
                                    @endforeach
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <script>
                        // Search filter cho category
                        document.getElementById('categorySearch').addEventListener('input', function(e) {
                            const searchTerm = e.target.value.toLowerCase();
                            const items = document.querySelectorAll('.flex.space-x-4.mb-2');
                            
                            items.forEach(row => {
                                let found = false;
                                const categoryLabels = row.querySelectorAll('label');
                                
                                categoryLabels.forEach(label => {
                                    const text = label.querySelector('span').textContent.toLowerCase();
                                    if (text.includes(searchTerm)) {
                                        found = true;
                                        label.style.display = 'flex';
                                    } else {
                                        label.style.display = 'none';
                                    }
                                });
                                
                                // Hiển thị/ẩn cả dòng tùy theo kết quả tìm kiếm
                                row.style.display = found ? 'flex' : 'none';
                            });
                        });
                        </script>

                        <!-- Author Filter -->
                        <div class="mb-6">
                            <h4 class="font-semibold mb-3 text-gray-700">Tác giả</h4>
                            <select name="author_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 author-filter">
                                <option value="">Tất cả tác giả</option>
                                @foreach($authors as $author)
                                <option value="{{ $author->id }}" {{ request('author_id') == $author->id ? 'selected' : '' }}>
                                    {{ $author->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Publisher Filter -->
                        <div class="mb-6">
                            <h4 class="font-semibold mb-3 text-gray-700">Nhà xuất bản</h4>
                            <select name="publisher_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 publisher-filter">
                                <option value="">Tất cả NXB</option>
                                @foreach($publishers as $publisher)
                                <option value="{{ $publisher->id }}" {{ request('publisher_id') == $publisher->id ? 'selected' : '' }}>
                                    {{ $publisher->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Price Range -->
                        <div class="mb-6">
                            <h4 class="font-semibold mb-3 text-gray-700">Mức giá</h4>
                            <div class="space-y-2">
                                @foreach([
                                    'under_50k' => 'Dưới 50.000đ',
                                    '50k_100k' => '50.000đ - 100.000đ', 
                                    'over_100k' => 'Trên 100.000đ'
                                ] as $value => $label)
                                <label class="flex items-center">
                                    <input 
                                        type="radio" 
                                        name="price_range" 
                                        value="{{ $value }}"
                                        {{ request('price_range') == $value ? 'checked' : '' }}
                                        class="text-blue-600 price-filter"
                                    >
                                    <span class="ml-2 text-gray-600">{{ $label }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                            Áp dụng bộ lọc
                        </button>
                        
                        @if(request()->anyFilled(['search', 'categories', 'author_id', 'publisher_id', 'price_range']))
                        <a href="{{ route('home') }}" class="w-full mt-2 bg-gray-500 text-white py-2 rounded-lg font-semibold hover:bg-gray-600 transition text-center block">
                            Xóa bộ lọc
                        </a>
                        @endif
                    </div>
                </form>
            </aside>

            <!-- Products Grid -->
            <section class="flex-1">
                <!-- Products Header -->
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800">TRUYỆN TRANH</h2>
                            <p class="text-gray-600 mt-1">Có <span class="font-semibold">{{ $comics->total() }}</span> sản phẩm</p>
                        </div>
                        <div class="flex items-center space-x-4">
                            <span class="text-gray-600">Sắp xếp:</span>
                            <select name="sort" class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 sort-filter">
                                <option value="newest" {{ request('sort', 'newest') == 'newest' ? 'selected' : '' }}>Mới nhất</option>
                                <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Giá tăng dần</option>
                                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Giá giảm dần</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($comics as $comic)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover-scale">
                        
                        <a href="{{ route('comics.show', [$comic->id, Str::slug($comic->title)]) }}">
                            <div class="relative">
                                @if($comic->cover_image)
                                <img 
                                    src="{{ asset($comic->cover_image) }}" 
                                    alt="{{ $comic->title }}" 
                                    class="w-full h-64 object-cover"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                >
                                @endif
                                
                                <!-- Placeholder khi không có ảnh -->
                                <div class="w-full h-64 bg-linear-to-br from-blue-100 to-purple-100 flex items-center justify-center {{ $comic->cover_image ? 'hidden' : '' }}">
                                    <div class="text-center text-gray-500">
                                        <i class="fas fa-book-open text-4xl mb-2"></i>
                                        <p class="text-sm">{{ Str::limit($comic->title, 20) }}</p>
                                    </div>
                                </div>
                                
                                <!-- Badge trạng thái -->
                                @if($comic->status == 'out_of_stock')
                                <div class="absolute top-2 right-2 bg-gray-500 text-white px-2 py-1 rounded text-sm">
                                    Hết hàng
                                </div>
                                @elseif($comic->status == 'pre_order')
                                <div class="absolute top-2 right-2 bg-yellow-500 text-white px-2 py-1 rounded text-sm">
                                    Đặt trước
                                </div>
                                @endif
                                
                                
                            </div>
                            
                            <div class="p-4">
        
                                <h3>
                                    {{ $comic->title }}
                                </h3>
                                
                                <div class="flex items-center mb-2 text-sm text-gray-600">
                                    <span class="mr-3"><i class="fas fa-user mr-1"></i>{{ $comic->author->name }}</span>
                                    <span><i class="fas fa-building mr-1"></i>{{ $comic->publisher->name }}</span>
                                </div>

                                <!-- Thể loại -->
                                <div class="mb-2">
                                    @foreach($comic->categories->take(2) as $category)
                                    <span class="inline-block bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded mr-1">
                                        {{ $category->name }}
                                    </span>
                                    @endforeach
                                    @if($comic->categories->count() > 2)
                                    <span class="text-gray-400 text-xs">+{{ $comic->categories->count() - 2 }}</span>
                                    @endif
                                </div>

                                <!-- Phần giá -->
                                <div class="flex items-center justify-between">
                                    <div>
                                        @php
                                            $finalPrice = $comic->final_price;
                                        @endphp
                                        <span class="text-2xl font-bold text-red-600">{{ number_format($finalPrice) }}đ</span>
                                        @if($comic->is_valid_discount)
                                        <span class="text-gray-500 line-through text-sm ml-2">{{ number_format($comic->price) }}đ</span>
                                        @endif
                                    </div>
                                    <span class="text-green-600 text-sm font-semibold">
                                        @if($comic->stock_quantity > 10)
                                        Còn {{ $comic->stock_quantity }} cuốn
                                        @elseif($comic->stock_quantity > 0)
                                        Sắp hết hàng
                                        @else
                                        Liên hệ
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </a>
                        
                        <div class="px-4 pb-4">
                            <button 
                                class="w-full bg-blue-600 text-white py-2 rounded-lg add-to-cart"
                                data-comic-id="{{ $comic->id }}"
                                {{ $comic->status != 'in_stock' || $comic->stock_quantity == 0 ? 'disabled' : '' }}
                            >
                                <i class="fas fa-cart-plus mr-2"></i>
                                {{ $comic->status == 'in_stock' && $comic->stock_quantity > 0 ? 'Thêm vào giỏ' : 'Tạm hết hàng' }}
                            </button>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-3 text-center py-12">
                        <i class="fas fa-search text-4xl text-gray-400 mb-4"></i>
                        <h3 class="text-xl font-semibold text-gray-600">Không tìm thấy truyện phù hợp</h3>
                        <p class="text-gray-500 mt-2">Hãy thử điều chỉnh bộ lọc hoặc từ khóa tìm kiếm</p>
                    </div>
                    @endforelse
                </div>

                <!-- Phân trang -->
                <div class="flex justify-center mt-8">
                    {{ $comics->links() }}
                </div>
            </section>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-12">
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">CÔNG TY CỔ PHẦN BANTRUYEN</h3>
                    <p class="text-gray-300 mb-4">Cửa hàng truyện tranh trực tuyến - Chất lượng hàng đầu</p>
                    <p class="text-gray-300">
                        <i class="fas fa-map-marker-alt mr-2"></i>
                        Trụ sở chính: 180 Cao Lỗ, Phường 4, Quận 8
                    </p>
                </div>

                <div>
                    <h4 class="font-semibold text-lg mb-4">Hỗ trợ khách hàng</h4>
                    <div class="space-y-2">
                        <p class="text-gray-300">
                            <i class="fas fa-phone mr-2"></i>
                            Hotline: <span class="font-semibold">012.345.6789</span>
                        </p>
                        <p class="text-gray-300">
                            <i class="fas fa-envelope mr-2"></i>
                            Email: contact@bantruyen.vn
                        </p>
                        <a href="#" class="block text-gray-300 hover:text-white transition">Các câu hỏi thường gặp</a>
                        <a href="#" class="block text-gray-300 hover:text-white transition">Chính sách bán hàng</a>
                        <a href="#" class="block text-gray-300 hover:text-white transition">Chính sách bảo mật</a>
                    </div>
                </div>

                <div>
                    <h4 class="font-semibold text-lg mb-4">Hợp tác và liên kết</h4>
                    <div class="space-y-2">
                        <a href="#" class="block text-gray-300 hover:text-white transition">Bán hàng cùng BanTruyen</a>
                        <a href="#" class="block text-gray-300 hover:text-white transition">Giới thiệu về BanTruyen</a>
                        <a href="#" class="block text-gray-300 hover:text-white transition">Tin tức</a>
                        <a href="#" class="block text-gray-300 hover:text-white transition">Kinh doanh tác bản hàng</a>
                    </div>
                </div>

                <div>
                    <h4 class="font-semibold text-lg mb-4">Kết nối với chúng tôi</h4>
                    <div class="flex space-x-4 mb-4">
                        <a href="#" class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center hover:bg-blue-700 transition">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-pink-600 rounded-full flex items-center justify-center hover:bg-pink-700 transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-blue-400 rounded-full flex items-center justify-center hover:bg-blue-500 transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center hover:bg-red-700 transition">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                    <p class="text-gray-300 text-sm">
                        © 2024 BanTruyen. Tất cả các quyền được bảo lưu.
                    </p>
                </div>
            </div>
        </div>
    </footer>
</body>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterForm = document.getElementById('filter-form');
    const sortFilter = document.querySelector('.sort-filter');
    
    if (sortFilter) {
        sortFilter.addEventListener('change', function() {
            const url = new URL(window.location.href);
            url.searchParams.set('sort', this.value);
            window.location.href = url.toString();
        });
    }
    
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function () {
            const comicId = this.dataset.comicId;

            fetch("{{ route('cart.add') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    comic_id: comicId,
                    quantity: 1
                })
            })
            .then(res => {
                if (res.status === 401) {
                    alert('Bạn cần đăng nhập để thêm vào giỏ hàng!');
                    window.location.href = "{{ route('login') }}"; 
                    return null; 
                }
                
                return res.json();
            })
            .then(data => {
                if (data) {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        });
    });

});
</script>
</html>
     
