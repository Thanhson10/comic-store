@include('partials.header')
<body class="bg-gray-50 min-h-screen">
    <style>
        .wishlist-link {
            color: #dc2626 !important; /* text-red-600 */
        }
    </style>
    @php
        $showSearch = false; // Ẩn search bar
    @endphp
    @include('partials.header1')
    

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        <!-- Page Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">
                        <i class="fas fa-heart text-red-500 mr-3"></i>
                        Danh sách yêu thích
                    </h1>
                    <p class="text-gray-600 mt-2">
                        Các truyện bạn đã thêm vào danh sách yêu thích
                        @if($wishlists->count() > 0)
                        <span class="ml-2 bg-red-100 text-red-800 text-sm font-semibold px-3 py-1 rounded-full">
                            {{ $wishlists->total() }} truyện
                        </span>
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <!-- Wishlist Content -->
        @if($wishlists->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($wishlists as $wishlist)
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover-card border border-gray-100">
                <!-- Comic Image -->
                <div class="relative">
                    <a href="{{ route('comics.show', $wishlist->comic) }}">
                        @if($wishlist->comic->cover_image)
                        <img src="{{ asset($wishlist->comic->cover_image) }}" 
                             alt="{{ $wishlist->comic->title }}"
                             class="w-full h-64 object-cover">
                        @else
                        <div class="w-full h-64 bg-linear-to-br from-blue-50 to-purple-50 flex items-center justify-center">
                            <div class="text-center">
                                <i class="fas fa-book-open text-5xl text-gray-400 mb-3"></i>
                                <p class="text-gray-500 text-sm">{{ $wishlist->comic->title }}</p>
                            </div>
                        </div>
                        @endif
                    </a>
                    
                    <!-- Remove Button (floating) -->
                    <button 
                        class="absolute top-3 right-3 w-10 h-10 bg-white rounded-full shadow-lg flex items-center justify-center text-red-500 hover:bg-red-50 hover:text-red-700 transition remove-wishlist"
                        data-id="{{ $wishlist->id }}"
                        title="Xóa khỏi yêu thích">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <!-- Comic Info -->
                <div class="p-4">
                    <a href="{{ route('comics.show', $wishlist->comic) }}">
                        <h3 class="font-bold text-lg text-gray-900">
                            {{ $wishlist->comic->title }}
                        </h3>
                    </a>
                    
                    <div class="mb-3">
                        <p class="text-gray-600 text-sm">
                            <i class="fas fa-user-pen mr-2"></i>
                            {{ $wishlist->comic->author->name }}
                        </p>
                        <p class="text-gray-600 text-sm mt-1">
                            <i class="fas fa-building mr-2"></i>
                            {{ $wishlist->comic->publisher->name }}
                        </p>
                    </div>
                    
                    <!-- Categories -->
                    <div class="mb-4">
                        @foreach($wishlist->comic->categories->take(2) as $category)
                        <span class="inline-block bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded mr-1 mb-1">
                            {{ $category->name }}
                        </span>
                        @endforeach
                    </div>
                    
                    <!-- Price -->
                    <div class="flex items-center justify-between">
                        @include('partials.price', ['comic' => $wishlist->comic])
                        
                        <!-- Add to Cart Button -->
                        <button class="add-to-cart-btn bg-blue-600 text-white px-4 py-2 rounded-lg text-sm"
                                data-comic-id="{{ $wishlist->comic->id }}"
                                data-wishlist-id="{{ $wishlist->id }}"
                                {{ $wishlist->comic->stock_quantity == 0 ? 'disabled' : '' }}>
                            {{ $wishlist->comic->stock_quantity > 0 ? 'Thêm giỏ hàng' : 'Hết hàng' }}
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        @if($wishlists->hasPages())
        <div class="mt-10 bg-white rounded-lg shadow p-4">
            {{ $wishlists->links() }}
        </div>
        @endif
        
        @else
        <!-- Empty State -->
        <div class="max-w-2xl mx-auto text-center py-16">
            <div class="empty-heart mb-6">
                <i class="fas fa-heart text-6xl text-gray-300"></i>
            </div>
            <h2 class="text-2xl font-bold mb-4">Danh sách yêu thích trống</h2>
            <p class="mb-8">Bạn chưa thêm truyện nào vào danh sách yêu thích. Hãy khám phá và thêm những truyện bạn yêu thích!</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('home') }}" 
                   class="inline-flex items-center justify-center px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold">
                    <i class="fas fa-compass mr-2"></i>
                    Khám phá truyện
                </a>
            </div>
        </div>
        @endif
    </main>

    @include('partials.footer')

    <!-- JavaScript -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        
        // Xử lý xóa wishlist
        document.querySelectorAll('.remove-wishlist').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                
                const wishlistId = this.getAttribute('data-id');
                const card = this.closest('.bg-white.rounded-xl');
                
                if (confirm('Bạn có chắc muốn xóa truyện này khỏi danh sách yêu thích?')) {
                    // Thêm hiệu ứng loading
                    this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                    this.disabled = true;
                    
                    fetch(`/wishlist/${wishlistId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Hiệu ứng xóa
                            card.style.opacity = '0.5';
                            card.style.transform = 'scale(0.95)';
                            
                            setTimeout(() => {
                                card.remove();
                                
                                // Kiểm tra nếu không còn item nào
                                if (document.querySelectorAll('.bg-white.rounded-xl').length === 0) {
                                    location.reload();
                                }
                            }, 300);
                            
                            // Hiển thị thông báo
                            showToast('success', data.message);
                        } else {
                            showToast('error', data.message);
                            this.innerHTML = '<i class="fas fa-times"></i>';
                            this.disabled = false;
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showToast('error', 'Có lỗi xảy ra');
                        this.innerHTML = '<i class="fas fa-times"></i>';
                        this.disabled = false;
                    });
                }
            });
        });
        
        document.querySelectorAll('.add-to-cart-btn').forEach(button => {
            button.addEventListener('click', function () {

                fetch('/wishlist/move-to-cart', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        wishlist_id: this.dataset.wishlistId
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        location.reload();
                    } else {
                        alert(data.message);
                    }
                })
                .catch(() => {
                    alert('Có lỗi xảy ra');
                });
            });
        });

  
        // Hàm hiển thị thông báo
        function showToast(type, message) {
            // Tạo toast element
            const toast = document.createElement('div');
            toast.className = `fixed top-4 right-4 z-50 px-6 py-3 rounded-lg shadow-lg text-white font-semibold transition transform translate-x-full ${type === 'success' ? 'bg-green-500' : 'bg-red-500'}`;
            toast.textContent = message;
            toast.id = 'toast-message';
            
            document.body.appendChild(toast);
            
            // Hiển thị
            setTimeout(() => {
                toast.classList.remove('translate-x-full');
                toast.classList.add('translate-x-0');
            }, 10);
            
            // Tự động ẩn sau 3s
            setTimeout(() => {
                toast.classList.remove('translate-x-0');
                toast.classList.add('translate-x-full');
                setTimeout(() => {
                    if (toast.parentNode) {
                        toast.parentNode.removeChild(toast);
                    }
                }, 300);
            }, 3000);
        }
    });
    </script>
    
    <!-- Thêm CSRF Token -->
    @if(!str_contains(View::yieldContent('scripts', ''), 'csrf-token'))
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @endif
</body>
</html>