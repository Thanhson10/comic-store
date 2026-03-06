<!-- resources/views/admin/customers/show.blade.php -->
@extends('admin.layouts.admin')

@section('title', 'Chi tiết khách hàng')
@section('subtitle', 'Thông tin, lịch sử mua hàng và yêu thích')

@section('breadcrumb')
<li>/</li>
<li>
    <a href="{{ route('admin.customers.index') }}" class="text-gray-600">Khách hàng</a>
</li>
<li>/</li>
<li class="text-gray-800 font-medium">{{ $customer->name }}</li>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left Column: Customer Info -->
    <div class="lg:col-span-1 space-y-6">
        <!-- Customer Card -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="text-center mb-6">
                <div class="h-24 w-24 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-blue-600 text-4xl font-bold">{{ substr($customer->name, 0, 1) }}</span>
                </div>
                <h3 class="text-xl font-bold text-gray-800">{{ $customer->name }}</h3>
                <p class="text-gray-500">ID: {{ $customer->id }}</p>
            </div>
            
            <div class="space-y-4">
                <div class="flex items-center">
                    <i class="fas fa-envelope text-gray-400 w-5"></i>
                    <span class="ml-3">{{ $customer->email }}</span>
                </div>
                
                @if($customer->phone)
                <div class="flex items-center">
                    <i class="fas fa-phone text-gray-400 w-5"></i>
                    <span class="ml-3">{{ $customer->phone }}</span>
                </div>
                @endif
                
                @if($customer->address)
                <div class="flex items-start">
                    <i class="fas fa-map-marker-alt text-gray-400 w-5 mt-1"></i>
                    <span class="ml-3">{{ $customer->address }}</span>
                </div>
                @endif
                
                <div class="flex items-center">
                    <i class="fas fa-calendar-alt text-gray-400 w-5"></i>
                    <span class="ml-3">Tham gia: {{ $customer->created_at->format('d/m/Y') }}</span>
                </div>
            </div>
        </div>
        
        <!-- Stats Card -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h4 class="font-semibold text-lg mb-4">Thống kê</h4>
            <div class="space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Tổng đơn hàng</span>
                    <span class="font-bold">{{ $stats['total_orders'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Tổng chi tiêu</span>
                    <span class="font-bold text-green-600">{{ number_format($stats['total_spent']) }}đ</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Giá trị đơn trung bình</span>
                    <span class="font-bold">{{ number_format($stats['avg_order_value']) }}đ</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Số truyện yêu thích</span>
                    <span class="font-bold text-purple-600">{{ $stats['wishlist_count'] }}</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Right Column: Tabs -->
    <div class="lg:col-span-2">
        <!-- Tabs -->
        <div class="bg-white rounded-lg shadow-md mb-6">
            <div class="border-b border-gray-200">
                <nav class="flex">
                    <button id="orders-tab" class="tab-button active px-6 py-4 font-medium text-blue-600 border-b-2 border-blue-600">
                        <i class="fas fa-shopping-cart mr-2"></i>
                        Đơn hàng ({{ $stats['total_orders'] }})
                    </button>
                    <button id="wishlist-tab" class="tab-button px-6 py-4 font-medium text-gray-500 hover:text-gray-700">
                        <i class="fas fa-heart mr-2"></i>
                        Yêu thích ({{ $stats['wishlist_count'] }})
                    </button>
                </nav>
            </div>
        </div>
        
        <!-- Orders Tab Content -->
        <div id="orders-content" class="tab-content">
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="font-semibold text-lg">Lịch sử mua hàng</h3>
                </div>
                
                @forelse($orders as $order)
                <div class="border-b border-gray-100 last:border-0 hover:bg-gray-50">
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <div class="flex items-center">
                                    <span class="font-medium text-gray-900">Đơn hàng #{{ $order->id }}</span>
                                    <span class="ml-3 px-2 py-1 text-xs rounded-full 
                                              {{ $order->status == 'completed' ? 'bg-green-100 text-green-800' : 
                                                 ($order->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                        {{ $order->status == 'completed' ? 'Hoàn thành' : 
                                           ($order->status == 'pending' ? 'Chờ xử lý' : 'Đã hủy') }}
                                    </span>
                                </div>
                                <p class="text-sm text-gray-500 mt-1">
                                    {{ $order->created_at->format('H:i d/m/Y') }}
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-lg font-bold text-gray-900">
                                    {{ number_format($order->total) }}đ
                                </p>
                                <p class="text-sm text-gray-500">
                                    {{ $order->items->count() }} sản phẩm
                                </p>
                            </div>
                        </div>
                        
                        <!-- Order Items -->
                        <div class="bg-gray-50 rounded-lg p-4">
                            @foreach($order->items->take(3) as $item)
                            <div class="flex items-center mb-3 last:mb-0">
                                @if($item->comic->cover_image)
                                <img src="{{ asset($item->comic->cover_image) }}" 
                                     alt="{{ $item->comic->title }}"
                                     class="w-12 h-16 object-cover rounded">
                                @else
                                <div class="w-12 h-16 bg-gray-200 rounded flex items-center justify-center">
                                    <i class="fas fa-book text-gray-400"></i>
                                </div>
                                @endif
                                <div class="ml-3 flex-1">
                                    <p class="font-medium text-gray-900">{{ $item->comic->title }}</p>
                                    <p class="text-sm text-gray-500">
                                        {{ $item->quantity }} × {{ number_format($item->price) }}đ
                                    </p>
                                </div>
                                <div class="font-medium">
                                    {{ number_format($item->quantity * $item->price) }}đ
                                </div>
                            </div>
                            @endforeach
                            
                            @if($order->items->count() > 3)
                            <p class="text-center text-sm text-gray-500 mt-2">
                                + {{ $order->items->count() - 3 }} sản phẩm khác
                            </p>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="p-12 text-center text-gray-500">
                    <i class="fas fa-shopping-cart text-4xl text-gray-300 mb-4"></i>
                    <p class="text-lg">Không có đơn hàng nào</p>
                </div>
                @endforelse
                
                @if($orders->count() > 0)
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $orders->links() }}
                </div>
                @endif
            </div>
        </div>
        
        <!-- Wishlist Tab Content -->
        <div id="wishlist-content" class="tab-content hidden">
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="font-semibold text-lg">Danh sách yêu thích</h3>
                </div>
                
                @forelse($wishlists as $wishlist)
                <div class="p-6 border-b border-gray-100 last:border-0 hover:bg-gray-50">
                    <div class="flex items-center">
                        @if($wishlist->comic->cover_image)
                        <img src="{{ asset($wishlist->comic->cover_image) }}" 
                             alt="{{ $wishlist->comic->title }}"
                             class="w-16 h-24 object-cover rounded-lg">
                        @else
                        <div class="w-16 h-24 bg-gray-200 rounded-lg flex items-center justify-center">
                            <i class="fas fa-book text-gray-400 text-2xl"></i>
                        </div>
                        @endif
                        
                        <div class="ml-4 flex-1">
                            <div class="flex justify-between">
                                <div>
                                    <a href="{{ route('admin.comics.show', $wishlist->comic) }}" 
                                       class="font-medium text-gray-900 hover:text-blue-600">
                                        {{ $wishlist->comic->title }}
                                    </a>
                                    <p class="text-sm text-gray-500 mt-1">
                                        {{ $wishlist->comic->author->name ?? 'N/A' }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-bold text-gray-900">
                                        {{ number_format($wishlist->comic->final_price) }}đ
                                    </p>
                                    @if($wishlist->comic->is_valid_discount)
                                    <p class="text-sm text-gray-500 line-through">
                                        {{ number_format($wishlist->comic->price) }}đ
                                    </p>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="flex items-center mt-3">
                                <span class="px-2 py-1 text-xs bg-gray-100 text-gray-600 rounded mr-2">
                                    {{ $wishlist->comic->publisher->name ?? 'N/A' }}
                                </span>
                                @if($wishlist->comic->status == 'out_of_stock')
                                <span class="px-2 py-1 text-xs bg-red-100 text-red-600 rounded">
                                    Hết hàng
                                </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4 text-sm text-gray-500 flex items-center">
                        <i class="fas fa-heart text-red-400 mr-2"></i>
                        Thêm vào: {{ $wishlist->created_at->format('d/m/Y H:i') }}
                    </div>
                </div>
                @empty
                <div class="p-12 text-center text-gray-500">
                    <i class="fas fa-heart text-4xl text-gray-300 mb-4"></i>
                    <p class="text-lg">Không có truyện yêu thích nào</p>
                </div>
                @endforelse
                
                @if($wishlists->count() > 0)
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $wishlists->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tab switching
    const tabs = document.querySelectorAll('.tab-button');
    const contents = document.querySelectorAll('.tab-content');
    
    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            // Remove active from all tabs
            tabs.forEach(t => {
                t.classList.remove('active', 'text-blue-600', 'border-blue-600');
                t.classList.add('text-gray-500');
            });
            
            // Hide all contents
            contents.forEach(c => c.classList.add('hidden'));
            
            // Activate current tab
            this.classList.add('active', 'text-blue-600', 'border-blue-600');
            this.classList.remove('text-gray-500');
            
            // Show corresponding content
            const tabId = this.id.replace('-tab', '-content');
            document.getElementById(tabId).classList.remove('hidden');
        });
    });
});
</script>
@endsection