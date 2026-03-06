@extends('admin.layouts.admin')

@section('title', 'Gán Discount cho Truyện')
@section('subtitle', 'Gán discount "' . $discount->name . '" cho truyện')

@section('breadcrumb')
<li>/</li>
<li>
    <a href="{{ route('admin.discounts.index') }}" class="text-gray-800 font-medium">Mã giảm giá</a>
</li>
<li>/</li>
<li class="text-gray-800 font-medium">
    Gán discount: {{ $discount->name }}
</li>
@endsection

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6">
            <!-- Discount Info -->
            <div class="mb-8 p-4 bg-blue-50 rounded-lg">
                <h3 class="text-lg font-semibold text-gray-800 mb-3">Thông tin Discount</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Tên discount</p>
                        <p class="font-medium text-gray-900">{{ $discount->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Giá trị</p>
                        <p class="font-medium text-red-600">
                            {{ $discount->type == 'percentage' ? '-' . $discount->value . '%' : '-' . number_format($discount->value) . 'đ' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Thời gian hiệu lực</p>
                        <p class="font-medium text-gray-900">
                            {{ $discount->start_date->format('d/m/Y') }} - {{ $discount->end_date->format('d/m/Y') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Search & Filter -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <form action="{{ route('admin.discounts.assign', $discount) }}" method="GET" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <!-- Search -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tìm kiếm</label>
                            <input type="text" 
                                   name="search" 
                                   value="{{ request('search') }}"
                                   placeholder="Tên truyện..."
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
                        
                        <!-- Publisher Filter -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nhà xuất bản</label>
                            <select name="publisher_id" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Tất cả NXB</option>
                                @foreach($publishers as $publisher)
                                <option value="{{ $publisher->id }}" {{ request('publisher_id') == $publisher->id ? 'selected' : '' }}>
                                    {{ $publisher->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-4">
                            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                                <i class="fas fa-search mr-2"></i>Tìm kiếm
                            </button>
                            @if(request()->anyFilled(['search', 'category_id', 'author_id', 'publisher_id']))
                            <a href="{{ route('admin.discounts.assign', $discount) }}" class="text-gray-600 hover:text-gray-800">
                                <i class="fas fa-times mr-1"></i>Xóa bộ lọc
                            </a>
                            @endif
                        </div>
                        <div class="text-sm text-gray-500">
                            Tổng: {{ $comics->count() }} truyện
                        </div>
                    </div>
                </form>
            </div>

            <!-- Assign Form -->
            <form action="{{ route('admin.discounts.assign-to-comics', $discount) }}" method="POST">
                @csrf
                <input type="hidden" name="page" value="{{ $comics->currentPage() }}">
                @if(request('search'))
                <input type="hidden" name="search" value="{{ request('search') }}">
                @endif
                @if(request('category_id'))
                <input type="hidden" name="category_id" value="{{ request('category_id') }}">
                @endif
                @if(request('author_id'))
                <input type="hidden" name="author_id" value="{{ request('author_id') }}">
                @endif
                @if(request('publisher_id'))
                <input type="hidden" name="publisher_id" value="{{ request('publisher_id') }}">
                @endif
                <!-- Comics List -->
                <div class="mb-6">
                    <div class="flex justify-between items-center mb-4">
                        <h4 class="text-lg font-medium text-gray-800">Danh sách truyện</h4>
                        <div class="flex items-center space-x-4">
                            <span class="text-sm text-gray-600">
                                Đã chọn: <span id="selectedCount">0</span>/{{ $comics->count() }} truyện
                            </span>
                            <div>
                                <button type="button" 
                                        id="selectAllBtn" 
                                        class="px-3 py-1 text-sm bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                                    Chọn tất cả
                                </button>
                                <button type="button" 
                                        id="deselectAllBtn" 
                                        class="ml-2 px-3 py-1 text-sm bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                                    Bỏ chọn tất cả
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    @if($comics->isEmpty())
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-book text-4xl mb-3"></i>
                        <p>Không tìm thấy truyện phù hợp</p>
                        @if(request()->anyFilled(['search', 'category_id', 'author_id', 'publisher_id']))
                        <a href="{{ route('admin.discounts.assign', $discount) }}" class="mt-3 inline-block text-blue-600 hover:text-blue-800">
                            Xóa bộ lọc
                        </a>
                        @endif
                    </div>
                    @else
                    <div class="border border-gray-200 rounded-lg overflow-hidden">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-12">
                                        <input type="checkbox" id="checkAll" class="rounded">
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Truyện</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Giá</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tác giả</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NXB</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200" id="comicsTableBody">
                                @foreach($comics as $comic)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3">
                                        <input type="checkbox" 
                                               name="comic_ids[]" 
                                               value="{{ $comic->id }}" 
                                               class="comic-checkbox rounded">
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center">
                                            @if($comic->cover_image)
                                            <img src="{{ asset($comic->cover_image) }}" 
                                                 alt="{{ $comic->title }}" 
                                                 class="h-10 w-10 rounded object-cover mr-3">
                                            @else
                                            <div class="h-10 w-10 bg-gray-200 rounded flex items-center justify-center mr-3">
                                                <i class="fas fa-book text-gray-400"></i>
                                            </div>
                                            @endif
                                            <div>
                                                <div class="font-medium text-gray-900">{{ $comic->title }}</div>
                                                <div class="text-sm text-gray-500">
                                                    {{ $comic->categories->pluck('name')->implode(', ') }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="text-gray-900 font-medium">{{ number_format($comic->price) }}đ</div>
                                        @if($comic->discounts->isNotEmpty())
                                        <div class="text-xs text-green-600">
                                            Đang có discount
                                        </div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="text-sm text-gray-900">
                                            {{ $comic->author->name ?? 'N/A' }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="text-sm text-gray-900">
                                            {{ $comic->publisher->name ?? 'N/A' }}
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($comics->hasPages())
                    <div class="mt-4 px-4 py-3 border-t border-gray-200">
                        <div class="flex flex-col sm:flex-row items-center justify-between">
                            <div class="text-sm text-gray-700 mb-2 sm:mb-0">
                                Hiển thị từ {{ $comics->firstItem() }} đến {{ $comics->lastItem() }} của {{ $comics->total() }} truyện
                            </div>
                            <div>
                                {{ $comics->links() }}
                            </div>
                        </div>
                    </div>
                    @endif
                    <div class="text-sm text-gray-500">
                        Tổng: {{ $comics->total() }} truyện
                        @if($comics->hasPages())
                        (Trang {{ $comics->currentPage() }}/{{ $comics->lastPage() }})
                        @endif
                    </div>
                    @endif
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.discounts.index') }}" 
                       class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition">
                        Quay lại
                    </a>
                    @if(!$comics->isEmpty())
                    <button type="submit" 
                            id="assignButton"
                            class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition flex items-center disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class="fas fa-tag mr-2"></i>
                        Gán discount cho <span id="selectedCountButton">0</span> truyện đã chọn
                    </button>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Select/Deselect All
    const checkAll = document.getElementById('checkAll');
    const comicCheckboxes = document.querySelectorAll('.comic-checkbox');
    const selectAllBtn = document.getElementById('selectAllBtn');
    const deselectAllBtn = document.getElementById('deselectAllBtn');
    const selectedCountSpan = document.getElementById('selectedCount');
    const selectedCountButton = document.getElementById('selectedCountButton');
    const assignButton = document.getElementById('assignButton');
    
    // Update selected count
    function updateSelectedCount() {
        const visibleCheckboxes = document.querySelectorAll('.comic-checkbox');
        const checkedCount = Array.from(visibleCheckboxes).filter(cb => cb.checked).length;
        const totalInPage = visibleCheckboxes.length;
        
        selectedCountSpan.textContent = checkedCount;
        selectedCountButton.textContent = checkedCount;
        
        // Enable/disable assign button
        assignButton.disabled = checkedCount === 0;
        if (checkedCount === 0) {
            assignButton.innerHTML = '<i class="fas fa-tag mr-2"></i>Gán discount cho 0 truyện đã chọn';
        } else {
            assignButton.innerHTML = `<i class="fas fa-tag mr-2"></i>Gán discount cho ${checkedCount} truyện đã chọn`;
        }
    }
    
    // Check All functionality
    checkAll?.addEventListener('change', function() {
        const isChecked = this.checked;
        comicCheckboxes.forEach(checkbox => {
            checkbox.checked = isChecked;
        });
        updateSelectedCount();
    });
    
    // Individual checkbox change
    comicCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const allChecked = Array.from(comicCheckboxes).every(cb => cb.checked);
            const someChecked = Array.from(comicCheckboxes).some(cb => cb.checked);
            
            if (checkAll) {
                checkAll.checked = allChecked;
                checkAll.indeterminate = someChecked && !allChecked;
            }
            updateSelectedCount();
        });
    });
    
    // Select All button
    selectAllBtn?.addEventListener('click', function() {
        comicCheckboxes.forEach(checkbox => {
            checkbox.checked = true;
        });
        if (checkAll) {
            checkAll.checked = true;
            checkAll.indeterminate = false;
        }
        updateSelectedCount();
    });
    
    // Deselect All button
    deselectAllBtn?.addEventListener('click', function() {
        comicCheckboxes.forEach(checkbox => {
            checkbox.checked = false;
        });
        if (checkAll) {
            checkAll.checked = false;
            checkAll.indeterminate = false;
        }
        updateSelectedCount();
    });
    
    // Form submission validation
    const form = document.querySelector('form[action*="assign-to-comics"]');
    form?.addEventListener('submit', function(e) {
        const checkedCount = Array.from(comicCheckboxes).filter(cb => cb.checked).length;
        
        if (checkedCount === 0) {
            e.preventDefault();
            alert('Vui lòng chọn ít nhất một truyện để gán discount!');
            return false;
        }
        
        if (!confirm(`Bạn có chắc muốn gán discount "${'{{ $discount->name }}'}" cho ${checkedCount} truyện?\n\nLưu ý: Các discount cũ của truyện sẽ bị thay thế.`)) {
            e.preventDefault();
            return false;
        }
    });
    
    // Initialize count
    updateSelectedCount();
});
</script>
@endsection