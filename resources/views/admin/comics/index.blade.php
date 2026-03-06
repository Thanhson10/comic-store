@extends('admin.layouts.admin')

@section('title', 'Quản lý truyện tranh')
@section('subtitle', 'Danh sách tất cả truyện')

@section('breadcrumb')
<li>/</li>
<li>
    <a href="{{ route('admin.comics.index') }}" class="text-gray-800 font-medium">Truyện tranh</a>
</li>
@endsection

@section('header-actions')
<a href="{{ route('admin.comics.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center space-x-2">
    <i class="fas fa-plus"></i>
    <span>Thêm truyện mới</span>
</a>
@endsection

@section('content')
<!-- Search & Filter -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <form action="{{ route('admin.comics.index') }}" method="GET" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Search -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tìm kiếm</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Tên truyện, tác giả..."
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <!-- Category Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Thể loại</label>
                <select name="category_id" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Tất cả thể loại</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            
            <!-- Author Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tác giả</label>
                <select name="author_id" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Tất cả tác giả</option>
                    @foreach($authors as $author)
                    <option value="{{ $author->id }}" {{ request('author_id') == $author->id ? 'selected' : '' }}>
                        {{ $author->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            
            <!-- Status Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Trạng thái</label>
                <select name="status" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Tất cả trạng thái</option>
                    <option value="in_stock" {{ request('status') == 'in_stock' ? 'selected' : '' }}>Còn hàng</option>
                    <option value="out_of_stock" {{ request('status') == 'out_of_stock' ? 'selected' : '' }}>Hết hàng</option>
                    <option value="pre_order" {{ request('status') == 'pre_order' ? 'selected' : '' }}>Đặt trước</option>
                </select>
            </div>
        </div>
        
        <div class="flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-search mr-2"></i>Tìm kiếm
                </button>
                @if(request()->anyFilled(['search', 'category_id', 'author_id', 'status', 'publisher_id']))
                <a href="{{ route('admin.comics.index') }}" class="text-gray-600 hover:text-gray-800">
                    <i class="fas fa-times mr-1"></i>Xóa bộ lọc
                </a>
                @endif
            </div>
            <div class="text-sm text-gray-500">
                Tổng: {{ $comics->total() }} truyện
            </div>
        </div>
    </form>
</div>

<!-- Comics Table -->
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">STT</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ảnh</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tên truyện</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tác giả/NXB</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Giá</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tồn kho</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Trạng thái</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Thao tác</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($comics as $index => $comic)
                <tr class="hover:bg-gray-50">
                    <!-- STT -->
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ ($comics->currentPage() - 1) * $comics->perPage() + $loop->iteration }}
                    </td>
                    
                    <!-- Image -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="w-16 h-20 bg-gray-200 rounded-lg overflow-hidden">
                            @if($comic->cover_image)
                            <img src="{{ asset($comic->cover_image) }}" alt="{{ $comic->title }}"
                                 class="w-full h-full object-cover">
                            @else
                            <div class="w-full h-full flex items-center justify-center bg-gray-100">
                                <i class="fas fa-book text-gray-400"></i>
                            </div>
                            @endif
                        </div>
                    </td>
                    
                    <!-- Title & Categories -->
                    <td class="px-6 py-4">
                        <div>
                            <a href="{{ route('admin.comics.edit', $comic) }}" 
                               class="font-medium text-gray-900 hover:text-blue-600">
                                {{ $comic->title }}
                            </a>
                            <div class="mt-1">
                                @foreach($comic->categories->take(2) as $category)
                                <span class="inline-block bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded mr-1">
                                    {{ $category->name }}
                                </span>
                                @endforeach
                                @if($comic->categories->count() > 2)
                                <span class="text-gray-400 text-xs">+{{ $comic->categories->count() - 2 }}</span>
                                @endif
                            </div>
                        </div>
                    </td>
                    
                    <!-- Author & Publisher -->
                    <td class="px-6 py-4">
                        <div class="text-sm text-gray-900">{{ $comic->author->name }}</div>
                        <div class="text-sm text-gray-500">{{ $comic->publisher->name }}</div>
                    </td>
                    
                    <!-- Price -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        @php
                            $finalPrice = $comic->price;
                            $hasDiscount = false;
                            $discountText = '';
                            
                            if($comic->discounts->isNotEmpty()) {
                                $discount = $comic->discounts->first();
                                $hasDiscount = true;
                                
                                if($discount->type == 'percentage') {
                                    $finalPrice = $comic->price * (1 - $discount->value / 100);
                                } else {
                                    $finalPrice = max(0, $comic->price - $discount->value);
                                }
                                
                                $discountText = $discount->name . ' (' . $discount->value . ($discount->type == 'percentage' ? '%' : 'đ') . ')';
                            }
                        @endphp
                        
                        <div class="text-lg font-semibold @if($hasDiscount) text-red-400 line-through @else text-red-600 @endif">
                            {{ number_format($comic->price) }}đ
                        </div>
                        
                        @if($hasDiscount)
                        <div class="text-lg font-bold text-green-600">
                            {{ number_format($finalPrice) }}đ
                        </div>
                        <div class="text-xs text-green-600 mt-1">
                            <i class="fas fa-tag mr-1"></i>
                            {{ $discountText }}
                            <form action="{{ route('admin.comics.remove-discount', $comic) }}" method="POST" class="inline ml-2">
                                @csrf @method('DELETE')
                                <button type="submit" onclick="return confirm('Hủy discount này?')" 
                                        class="text-red-500 hover:text-red-700 text-xs">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                        </div>
                        @endif
                    </td>
                    
                    <!-- Stock -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $comic->stock_quantity }}</div>
                    </td>
                    
                    <!-- Status -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($comic->status == 'in_stock')
                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                            <i class="fas fa-check-circle mr-1"></i>Còn hàng
                        </span>
                        @elseif($comic->status == 'out_of_stock')
                        <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">
                            <i class="fas fa-times-circle mr-1"></i>Hết hàng
                        </span>
                        @else
                        <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">
                            <i class="fas fa-clock mr-1"></i>Đặt trước
                        </span>
                        @endif
                        
                        @if(!$comic->is_active)
                        <span class="ml-1 px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">
                            Ẩn
                        </span>
                        @endif
                    </td>
                    
                    <!-- Actions -->
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex items-center space-x-3">
                            <a href="{{ route('admin.comics.edit', $comic) }}"
                               class="text-blue-600 hover:text-blue-900" title="Sửa">
                                <i class="fas fa-edit"></i>
                            </a>
                            
                            <button onclick="toggleDiscountModal({{ $comic->id }})"
                                    class="text-purple-600 hover:text-purple-900" title="Gán discount">
                                <i class="fas fa-percent"></i>
                            </button>
                            
                            <form action="{{ route('admin.comics.destroy', $comic) }}" method="POST"
                                  class="inline" onsubmit="return confirm('Xóa truyện này?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900" title="Xóa">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                        <i class="fas fa-book-open text-4xl mb-3 text-gray-300"></i>
                        <p class="text-lg">Không tìm thấy truyện nào</p>
                        <a href="{{ route('admin.comics.create') }}" class="mt-3 inline-block text-blue-600 hover:text-blue-800">
                            Thêm truyện đầu tiên
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    @if($comics->hasPages())
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $comics->links() }}
    </div>
    @endif
</div>

<!-- Discount Assignment Modal -->
<div id="discountModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Gán discount cho truyện</h3>
            <form id="assignDiscountForm" method="POST">
                @csrf
                <input type="hidden" name="comic_id" id="modalComicId">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Chọn discount</label>
                    <select name="discount_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Chọn mã giảm giá --</option>
                        <!-- Cần truyền $discounts từ controller -->
                        @foreach($discounts ?? [] as $discount)
                        <option value="{{ $discount->id }}">
                            {{ $discount->name }} ({{ $discount->value }}{{ $discount->type == 'percentage' ? '%' : 'đ' }})
                            @if($discount->code) - {{ $discount->code }} @endif
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeDiscountModal()"
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">
                        Hủy
                    </button>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                        Gán discount
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function toggleDiscountModal(comicId) {
    document.getElementById('modalComicId').value = comicId;
    document.getElementById('discountModal').classList.remove('hidden');
    
    // Set form action
    const form = document.getElementById('assignDiscountForm');
    const baseUrl = "{{ route('admin.comics.assign-discount', ['comic' => 'PLACEHOLDER']) }}";
    form.action = baseUrl.replace('PLACEHOLDER', comicId);
}

function closeDiscountModal() {
    document.getElementById('discountModal').classList.add('hidden');
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('discountModal');
    if (event.target == modal) {
        closeDiscountModal();
    }
}
</script>
@endsection