@extends('admin.layouts.admin')

@section('title', 'Quản lý thể loại')
@section('subtitle', 'Danh sách tất cả thể loại')

@section('breadcrumb')
<li>/</li>
<li>
    <a href="{{ route('admin.categories.index') }}" class="text-gray-800 font-medium">Thể loại</a>
</li>
@endsection

@section('header-actions')
<button onclick="toggleCategoryModal()"
    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center space-x-2">
    <i class="fas fa-plus"></i>
    <span>Thêm thể loại</span>
</button>
@endsection

@section('content')
<!-- Categories Table -->
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">STT</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tên thể loại</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Slug</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Số truyện</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mô tả</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Thao tác</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($categories as $index => $category)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ ($categories->currentPage() - 1) * $categories->perPage() + $loop->iteration }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-900">{{ $category->name }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $category->slug }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                            {{ $category->comics_count }} truyện
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        @if($category->description)
                        <div class="text-sm text-gray-500 truncate max-w-xs">
                            {{ Str::limit($category->description, 50) }}
                        </div>
                        @else
                        <span class="text-sm text-gray-400">Không có mô tả</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex items-center space-x-3">
                            <button onclick="editCategory({{ $category->id }}, '{{ addslashes($category->name) }}', '{{ addslashes($category->slug) }}', '{{ addslashes($category->description ?? '') }}')"
                                class="text-blue-600 hover:text-blue-900">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                onsubmit="return confirm('Xóa thể loại này? Lưu ý: Các truyện thuộc thể loại này sẽ bị ảnh hưởng.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                        <i class="fas fa-tags text-4xl mb-3 text-gray-300"></i>
                        <p class="text-lg">Chưa có thể loại nào</p>
                        <button onclick="toggleCategoryModal()" class="mt-3 text-blue-600 hover:text-blue-800">
                            Thêm thể loại đầu tiên
                        </button>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    @if($categories->hasPages())
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $categories->links() }}
    </div>
    @endif
</div>
<!-- Category Modal -->
<div id="categoryModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 id="modalTitle" class="text-lg font-medium text-gray-900 mb-4">Thêm thể loại mới</h3>
            <form id="categoryForm" method="POST">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">
                <input type="hidden" name="id" id="categoryId">
                <div class="space-y-4">
                    <!-- Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tên thể loại *</label>
                        <input type="text" name="name" id="categoryName" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Ví dụ: Hành động, Hài hước, Lãng mạn...">
                    </div>
                    
                    <!-- Slug -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Slug *</label>
                        <input type="text" name="slug" id="categorySlug" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Ví dụ: hanh-dong, hai-huoc...">
                    </div>
                    
                    <!-- Description -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Mô tả (tùy chọn)</label>
                        <textarea name="description" id="categoryDescription" rows="3"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Mô tả ngắn về thể loại này..."></textarea>
                    </div>
                </div>
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeCategoryModal()"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">
                        Hủy
                    </button>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                        Lưu
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let currentAction = 'create';
    
    function toggleCategoryModal() {
        currentAction = 'create';
        document.getElementById('modalTitle').textContent = 'Thêm thể loại mới';
        document.getElementById('categoryForm').action = "{{ route('admin.categories.store') }}";
        document.getElementById('formMethod').value = 'POST';
        
        // Clear form
        document.getElementById('categoryId').value = '';
        document.getElementById('categoryName').value = '';
        document.getElementById('categorySlug').value = '';
        document.getElementById('categoryDescription').value = '';
        
        document.getElementById('categoryModal').classList.remove('hidden');
    }
    
    function editCategory(id, name, slug, description) {
        currentAction = 'edit';
        document.getElementById('modalTitle').textContent = 'Sửa thể loại';
        const baseUrl = "{{ route('admin.categories.update', ['category' => 'PLACEHOLDER']) }}";
        document.getElementById('categoryForm').action = baseUrl.replace('PLACEHOLDER', id);
        document.getElementById('formMethod').value = 'PUT';
        
        // Fill form
        document.getElementById('categoryId').value = id;
        document.getElementById('categoryName').value = name;
        document.getElementById('categorySlug').value = slug;
        document.getElementById('categoryDescription').value = description;
        
        document.getElementById('categoryModal').classList.remove('hidden');
    }
    
    function closeCategoryModal() {
        document.getElementById('categoryModal').classList.add('hidden');
    }
    
    // Auto generate slug
    document.getElementById('categoryName').addEventListener('input', function(e) {
        const slugField = document.getElementById('categorySlug');
        if (currentAction === 'create' || !slugField.value) {
            const slug = e.target.value
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/đ/g, 'd')               
                .replace(/Đ/g, 'd')              
                .replace(/[^\w\s]/gi, '')
                .replace(/\s+/g, '-')
                .replace(/--+/g, '-')
                .trim();
            slugField.value = slug;
        }
    });
    
    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById('categoryModal');
        if (event.target == modal) {
            closeCategoryModal();
        }
    }
</script>
@endsection