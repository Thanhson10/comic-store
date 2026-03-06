@include('partials.header')
<body class="bg-gray-50">
    @php
        $showSearch = false; // Ẩn search bar
    @endphp
    @include('partials.header1')
    
    
    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        <!-- Breadcrumb -->
        <nav class="mb-6">
            <ol class="flex items-center space-x-2 text-sm text-gray-600">
                <li>
                    <a href="{{ route('home') }}" class="hover:text-blue-600">Trang chủ</a>
                </li>
                <li>/</li>
                @if($comic->categories->isNotEmpty())
                <li>
                    <a href="{{ route('home.search', ['categories[]' => $comic->categories->first()->id]) }}" 
                       class="hover:text-blue-600">
                        {{ $comic->categories->first()->name }}
                    </a>
                </li>
                <li>/</li>
                @endif
                <li class="text-gray-800 font-medium truncate">{{ $comic->title }}</li>
            </ol>
        </nav>

        <!-- Chi tiết sản phẩm -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
            <!-- Left Column - Product Images -->
            <div>
                <!-- Main Image -->
                <div class="bg-white rounded-xl shadow-lg p-6 mb-4">
                    <div class="flex justify-center">
                        @if($comic->cover_image)
                        <img 
                            src="{{ asset($comic->cover_image) }}" 
                            alt="{{ $comic->title }}" 
                            id="mainImage"
                            class="max-h-96 object-contain mx-auto"
                        >
                        @else
                        <div class="w-full h-96 bg-linear-to-br from-blue-50 to-purple-50 flex items-center justify-center rounded-lg">
                            <div class="text-center">
                                <i class="fas fa-book-open text-6xl text-gray-300 mb-4"></i>
                                <p class="text-gray-400">{{ $comic->title }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Product Description -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="font-bold text-xl mb-4 text-gray-800">Mô tả sản phẩm</h3>
                    <div class="prose max-w-none">
                        {!! nl2br(e($comic->description ?? 'Chưa có mô tả')) !!}
                    </div>
                </div>
            </div>

            <!-- Right Column - Product Info & Actions -->
            <div>
                <!-- Product Header -->
                <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <!-- Badges -->
                            <div class="flex flex-wrap gap-2 mb-3">
                                @if($comic->is_valid_discount)
                                <span class="px-3 py-1 bg-red-100 text-red-700 text-sm font-semibold rounded-full">
                                    GIẢM {{ $comic->current_discount->value }}{{ $comic->current_discount->type == 'percentage' ? '%' : 'đ' }}
                                </span>
                                @endif
                                
                                @if($comic->status == 'pre_order')
                                <span class="px-3 py-1 bg-yellow-100 text-yellow-700 text-sm font-semibold rounded-full">
                                    ĐẶT TRƯỚC
                                </span>
                                @endif
                                
                                @if($comic->stock_quantity < 10 && $comic->stock_quantity > 0)
                                <span class="px-3 py-1 bg-orange-100 text-orange-700 text-sm font-semibold rounded-full">
                                    SẮP HẾT HÀNG
                                </span>
                                @endif
                            </div>
                            
                            <div class="flex items-center justify-between mb-2">
                                <h1 class="text-3xl font-bold text-gray-900">{{ $comic->title }}</h1>
                                <button id="wishlistBtn" 
                                        class="w-12 h-12 border border-gray-300 rounded-full flex items-center justify-center hover:bg-red-50 hover:border-red-300 transition shrink-0 ml-4"
                                        data-comic-id="{{ $comic->id }}"
                                        title="{{ auth()->check() && $comic->isInWishlist() ? 'Xóa khỏi yêu thích' : 'Thêm vào yêu thích' }}">
                                    <i class="fas fa-heart text-xl {{ auth()->check() && $comic->isInWishlist() ? 'text-red-500' : 'text-gray-400' }}"></i>
                                </button>
                            </div>
                            <!-- Author & Publisher -->
                            <div class="flex items-center space-x-6 text-gray-600 mb-4">
                                <div class="flex items-center">
                                    <i class="fas fa-user-edit mr-2"></i>
                                    <span>{{ $comic->author->name ?? 'N/A' }}</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-building mr-2"></i>
                                    <span>{{ $comic->publisher->name ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Categories -->
                    <div class="mb-6">
                        <div class="flex flex-wrap gap-2">
                            @foreach($comic->categories as $category)
                            <span class="px-3 py-1 bg-gray-100 text-gray-700 text-sm rounded-full">
                                {{ $category->name }}
                            </span>
                            @endforeach
                        </div>
                    </div>

                    <!-- Price Section -->
                    <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                        <div class="flex items-center mb-2">
                            @if($comic->is_valid_discount)
                            <span class="text-4xl font-bold text-red-600 mr-3">
                                {{ number_format($comic->final_price) }}đ
                            </span>
                            <span class="text-2xl text-gray-500 line-through">
                                {{ number_format($comic->price) }}đ
                            </span>
                            @else
                            <span class="text-4xl font-bold text-gray-900">
                                {{ number_format($comic->price) }}đ
                            </span>
                            @endif
                        </div>
                        
                        @if($comic->is_valid_discount)
                        <div class="text-sm text-gray-600">
                            <i class="fas fa-bolt mr-1 text-yellow-500"></i>
                            Tiết kiệm {{ number_format($comic->price - $comic->final_price) }}đ 
                        </div>
                        @endif
                    </div>

                    <!-- Stock Status -->
                    <div class="mb-6">
                        @if($comic->status == 'in_stock' && $comic->stock_quantity > 0)
                        <div class="flex items-center text-green-600">
                            <i class="fas fa-check-circle mr-2"></i>
                            <span class="font-medium">
                                @if($comic->stock_quantity > 10)
                                Còn {{ $comic->stock_quantity }} cuốn
                                @else
                                Chỉ còn {{ $comic->stock_quantity }} cuốn
                                @endif
                            </span>
                        </div>
                        @elseif($comic->status == 'pre_order')
                        <div class="flex items-center text-yellow-600">
                            <i class="fas fa-clock mr-2"></i>
                            <span class="font-medium">Đặt trước</span>
                        </div>
                        @else
                        <div class="flex items-center text-red-600">
                            <i class="fas fa-times-circle mr-2"></i>
                            <span class="font-medium">Tạm hết hàng</span>
                        </div>
                        @endif
                    </div>

                    <!-- Quantity & Add to Cart -->
                    <div class="mb-6">
                        <div class="flex items-center mb-4">
                            <span class="text-gray-700 mr-4">Số lượng:</span>
                            <div class="flex items-center border border-gray-300 rounded-lg">
                                <button id="decreaseQty" 
                                        class="w-10 h-10 flex items-center justify-center text-gray-600 hover:bg-gray-100">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <input type="number" 
                                       id="quantity" 
                                       name="quantity" 
                                       value="1" 
                                       min="1" 
                                       max="{{ $comic->stock_quantity }}"
                                       class="w-16 h-10 text-center border-x border-gray-300 focus:outline-none">
                                <button id="increaseQty" 
                                        class="w-10 h-10 flex items-center justify-center text-gray-600 hover:bg-gray-100">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <button id="addToCartBtn" 
                                    class="bg-blue-600 text-white py-3 rounded-lg font-semibold"
                                    data-comic-id="{{ $comic->id }}"
                                    {{ $comic->status != 'in_stock' || $comic->stock_quantity == 0 ? 'disabled' : '' }}>
                                Thêm vào giỏ hàng
                            </button>
                            
                            <!-- <button id="buyNowBtn" 
                                    class="bg-red-600 text-white py-3 rounded-lg font-semibold"
                                    data-comic-id="{{ $comic->id }}"
                                    {{ $comic->status != 'in_stock' || $comic->stock_quantity == 0 ? 'disabled' : '' }}>
                                Mua ngay
                            </button> -->
                        </div>
                    </div>
                </div>

                <!-- Related Products -->
                @if($relatedComics->isNotEmpty())
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="font-bold text-xl mb-4 text-gray-800">Sản phẩm liên quan</h3>
                    <div class="grid grid-cols-2 gap-4">
                        @foreach($relatedComics as $related)
                        <a href="{{ route('comics.show', [$related->id, Str::slug($related->title)]) }}" 
                           class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                            @if($related->cover_image)
                            <img src="{{ asset($related->cover_image) }}" 
                                 alt="{{ $related->title }}"
                                 class="w-16 h-24 object-cover rounded mr-3">
                            @else
                            <div class="w-16 h-24 bg-gray-100 rounded flex items-center justify-center mr-3">
                                <i class="fas fa-book text-gray-400"></i>
                            </div>
                            @endif
                            <div>
                                <p class="font-medium text-gray-900 text-sm">{{ Str::limit($related->title, 30) }}</p>
                                <p class="text-red-600 font-bold">{{ number_format($related->final_price) }}đ</p>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
    
            </div>    
        </div>    
    </div>
    @include('partials.footer')

    <!-- JavaScript -->
    <script>
        function showNotification(message, type = 'success') {
    
    // Tạo notification element
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 px-6 py-4 rounded-lg shadow-lg transform transition-all duration-300 ${
        type === 'success' ? 'bg-green-500 text-white' : 
        type === 'error' ? 'bg-red-500 text-white' :
        type === 'info' ? 'bg-blue-500 text-white' :
        'bg-gray-500 text-white'
    }`;
    notification.innerHTML = `
        <div class="flex items-center">
            <i class="fas ${type === 'success' ? 'fa-check-circle' : 
                          type === 'error' ? 'fa-exclamation-circle' :
                          type === 'info' ? 'fa-info-circle' :
                          'fa-bell'} mr-3"></i>
            <span class="font-medium">${message}</span>
            <button class="ml-4 text-white hover:text-gray-200 focus:outline-none" 
                    onclick="this.parentElement.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        </div>
    `;
    
    // Thêm vào body
    document.body.appendChild(notification);
    
    // Animation hiện ra
    setTimeout(() => {
        notification.classList.remove('opacity-0', 'translate-x-full');
        notification.classList.add('opacity-100', 'translate-x-0');
    }, 10);
    
    // Tự động ẩn sau 3 giây
    setTimeout(() => {
        notification.classList.remove('opacity-100', 'translate-x-0');
        notification.classList.add('opacity-0', 'translate-x-full');
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 300);
    }, 3000);
    
    // Cho phép click để đóng sớm
    notification.addEventListener('click', function() {
        this.classList.add('opacity-0', 'translate-x-full');
        setTimeout(() => {
            if (this.parentNode) {
                this.parentNode.removeChild(this);
            }
        }, 300);
    });
    
    return notification;
}
    document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded - SINGLE event listener');
    
    // ========== PHẦN 1: QUANTITY & CART ==========
    const quantityInput = document.getElementById('quantity');
    const decreaseBtn = document.getElementById('decreaseQty');
    const increaseBtn = document.getElementById('increaseQty');
    
    if (decreaseBtn && increaseBtn) {
        decreaseBtn.addEventListener('click', function() {
            let value = parseInt(quantityInput.value);
            if (value > 1) {
                quantityInput.value = value - 1;
            }
        });
        
        increaseBtn.addEventListener('click', function() {
            let value = parseInt(quantityInput.value);
            let max = parseInt(quantityInput.max);
            if (value < max) {
                quantityInput.value = value + 1;
            }
        });
    }
    
    // ========== PHẦN 2: WISHLIST ==========
    const wishlistBtn = document.getElementById('wishlistBtn');
    if (wishlistBtn) {
        wishlistBtn.addEventListener('click', function() {
            @if(auth()->check())
            const comicId = this.dataset.comicId;
            const heartIcon = this.querySelector('i');
            
            fetch('{{ route("wishlist.toggle") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    comic_id: comicId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (data.in_wishlist) {
                        heartIcon.classList.remove('text-gray-400', 'far');
                        heartIcon.classList.add('text-red-500', 'fas');
                        this.title = 'Xóa khỏi yêu thích';
                        showNotification('Đã thêm vào yêu thích!', 'success');
                    } else {
                        heartIcon.classList.remove('text-red-500', 'fas');
                        heartIcon.classList.add('text-gray-400', 'far');
                        this.title = 'Thêm vào yêu thích';
                        showNotification('Đã xóa khỏi yêu thích!', 'info');
                    }
                }
            })
            .catch(error => {
                showNotification('Có lỗi xảy ra!', 'error');
            });
            @else
            window.location.href = '{{ route("login") }}';
            @endif
        });
    }

    const addToCartBtn = document.getElementById('addToCartBtn');

    if (addToCartBtn) {
        addToCartBtn.addEventListener('click', function () {
            const comicId = this.dataset.comicId;
            const quantity = document.getElementById('quantity').value;

            fetch('{{ route("comic.add") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    comic_id: comicId,
                    quantity: quantity
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);  
                } else {
                    alert(data.message);
                }
            })
            .catch(() => {
                alert('Có lỗi xảy ra');
            });
        });
    }

});
</script>
</body>
</html>