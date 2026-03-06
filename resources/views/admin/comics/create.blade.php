@extends('admin.layouts.admin')

@section('title', 'Thêm truyện mới')
@section('subtitle', 'Thêm truyện tranh vào hệ thống')

@section('breadcrumb')
<li>/</li>
<li>
    <a href="{{ route('admin.comics.index') }}" class="text-gray-600">Truyện tranh</a>
</li>
<li>/</li>
<li class="text-gray-800 font-medium">Thêm mới</li>
@endsection

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <form action="{{ route('admin.comics.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Basic Info -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Thông tin cơ bản</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Title -->
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Tên truyện *</label>
                            <input type="text" name="title" id="title" value="{{ old('title') }}"
                                   required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @error('title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <!-- Slug -->
                        <div>
                            <label for="slug" class="block text-sm font-medium text-gray-700 mb-1">Slug URL *</label>
                            <input type="text" name="slug" id="slug" value="{{ old('slug') }}"
                                   required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @error('slug')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <!-- Author -->
                        <div>
                            <label for="author_id" class="block text-sm font-medium text-gray-700 mb-1">Tác giả *</label>
                            <select name="author_id" id="author_id" required
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Chọn tác giả</option>
                                @foreach($authors as $author)
                                <option value="{{ $author->id }}" {{ old('author_id') == $author->id ? 'selected' : '' }}>
                                    {{ $author->name }}
                                </option>
                                @endforeach
                            </select>
                            @error('author_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <!-- Publisher -->
                        <div>
                            <label for="publisher_id" class="block text-sm font-medium text-gray-700 mb-1">Nhà xuất bản *</label>
                            <select name="publisher_id" id="publisher_id" required
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Chọn NXB</option>
                                @foreach($publishers as $publisher)
                                <option value="{{ $publisher->id }}" {{ old('publisher_id') == $publisher->id ? 'selected' : '' }}>
                                    {{ $publisher->name }}
                                </option>
                                @endforeach
                            </select>
                            @error('publisher_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <!-- Description -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Mô tả</h3>
                    <textarea name="description" id="description" rows="4"
                              class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description') }}</textarea>
                    @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Categories -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Thể loại *</h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        @foreach($categories as $category)
                        <label class="flex items-center">
                            <input type="checkbox" name="categories[]" value="{{ $category->id }}"
                                   {{ in_array($category->id, old('categories', [])) ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2 text-sm text-gray-700">{{ $category->name }}</span>
                        </label>
                        @endforeach
                    </div>
                    @error('categories')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <!-- Right Column -->
            <div class="space-y-6">
                <!-- Cover Image -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Ảnh bìa</h3>
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center">
                        <div id="coverPreview" class="w-full h-64 bg-gray-100 rounded-lg flex items-center justify-center mb-3">
                            <i class="fas fa-book text-gray-400 text-4xl"></i>
                        </div>
                        <input type="file" name="cover_image" id="cover_image" accept="image/*"
                               class="hidden" onchange="previewImage(this)">
                        <label for="cover_image" class="cursor-pointer inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                            <i class="fas fa-upload mr-2"></i>Chọn ảnh
                        </label>
                        <p class="text-xs text-gray-500 mt-2">PNG, JPG, JPEG (tối đa 2MB)</p>
                        @error('cover_image')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <!-- Pricing -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Giá & Tồn kho</h3>
                    <div class="space-y-4">
                        <!-- Price -->
                        <div>
                            <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Giá bán (VND) *</label>
                            <input type="number" name="price" id="price" min="0" step="1000"
                                   value="{{ old('price', 0) }}" required
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @error('price')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <!-- Stock Quantity -->
                        <div>
                            <label for="stock_quantity" class="block text-sm font-medium text-gray-700 mb-1">Số lượng tồn kho *</label>
                            <input type="number" name="stock_quantity" id="stock_quantity" min="0"
                                   value="{{ old('stock_quantity', 0) }}" required
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @error('stock_quantity')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <!-- Status -->
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Trạng thái *</label>
                            <select name="status" id="status" required
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="in_stock" {{ old('status', 'in_stock') == 'in_stock' ? 'selected' : '' }}>Còn hàng</option>
                                <option value="out_of_stock" {{ old('status') == 'out_of_stock' ? 'selected' : '' }}>Hết hàng</option>
                            </select>
                            @error('status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <!-- Additional Info -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Thông tin bổ sung</h3>
                    <div class="space-y-4">
                        <!-- Pages -->
                        <div>
                            <label for="pages" class="block text-sm font-medium text-gray-700 mb-1">Số trang</label>
                            <input type="number" name="pages" id="pages" min="1"
                                   value="{{ old('pages') }}"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        
                        <!-- ISBN -->
                        <div>
                            <label for="isbn" class="block text-sm font-medium text-gray-700 mb-1">ISBN</label>
                            <input type="text" name="isbn" id="isbn"
                                   value="{{ old('isbn') }}"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        
                        <!-- Publish Date -->
                        <div>
                            <label for="publish_date" class="block text-sm font-medium text-gray-700 mb-1">Ngày xuất bản</label>
                            <input type="date" name="publish_date" id="publish_date"
                                   value="{{ old('publish_date') }}"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        
                        <!-- Active Status -->
                        <div class="flex items-center">
                            <input type="checkbox" name="is_active" id="is_active" value="1"
                                   {{ old('is_active', true) ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <label for="is_active" class="ml-2 text-sm text-gray-700">Hiển thị trên website</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Form Actions -->
        <div class="mt-8 pt-6 border-t border-gray-200 flex justify-end space-x-3">
            <a href="{{ route('admin.comics.index') }}"
               class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                Hủy
            </a>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Thêm truyện
            </button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
function previewImage(input) {
    const preview = document.getElementById('coverPreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" class="w-full h-64 object-cover rounded-lg">`;
        }
        reader.readAsDataURL(input.files[0]);
    }
}

// Auto generate slug from title
document.getElementById('title').addEventListener('input', function(e) {
    const slugField = document.getElementById('slug');
    
    // Chỉ generate slug nếu slug field chưa được sửa thủ công
    if (!slugField.dataset.manual) {
        const title = e.target.value;
        const slug = title
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/đ/g, 'd')
            .replace(/Đ/g, 'd')              
            .replace(/[^\w\s-]/gi, '') 
            .replace(/\s+/g, '-')
            .replace(/--+/g, '-')
            .trim();
        slugField.value = slug;
    }
});

// Đánh dấu slug field đã được sửa thủ công
document.getElementById('slug').addEventListener('input', function(e) {
    if (e.target.value) {
        e.target.dataset.manual = 'true';
    } else {
        delete e.target.dataset.manual;
    }
});
</script>
@endsection