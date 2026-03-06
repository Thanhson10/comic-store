@extends('admin.layouts.admin')

@section('title', 'Quản lý tác giả')
@section('subtitle', 'Danh sách tất cả tác giả')

@section('breadcrumb')
<li>/</li>
<li>
    <a href="{{ route('admin.authors.index') }}" class="text-gray-800 font-medium">Tác giả</a>
</li>
@endsection

@section('header-actions')
<button onclick="toggleAuthorModal()" 
        class="bg-blue-600 text-white px-4 py-2 rounded-lg transition flex items-center space-x-2">
    <i class="fas fa-plus"></i>
    <span>Thêm tác giả</span>
</button>
@endsection

@section('content')
<!-- Authors Table -->
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">STT</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tên tác giả</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Slug</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Số truyện</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Thao tác</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($authors as $author)
                <tr class="hover:bg-gray-50">
                    <!-- Hiển thị STT thay vì ID -->
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ ($authors->currentPage() - 1) * $authors->perPage() + $loop->iteration }}
                    </td>
                    
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900">{{ $author->name }}</div>
                        @if($author->bio)
                        <div class="text-sm text-gray-500 mt-1 truncate max-w-xs">{{ Str::limit($author->bio, 50) }}</div>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $author->slug }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                            {{ $author->comics_count }} truyện
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex items-center space-x-3">
                            <button onclick="editAuthor({{ $author->id }}, '{{ $author->name }}', '{{ $author->slug }}', `{{ $author->bio }}`)"
                                    class="text-blue-600 hover:text-blue-900">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('admin.authors.destroy', $author) }}" method="POST"
                                  onsubmit="return confirm('Xóa tác giả này? Lưu ý: Các truyện của tác giả sẽ bị ảnh hưởng.')">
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
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                        <i class="fas fa-user-edit text-4xl mb-3 text-gray-300"></i>
                        <p class="text-lg">Chưa có tác giả nào</p>
                        <button onclick="toggleAuthorModal()" class="mt-3 text-blue-600 hover:text-blue-800">
                            Thêm tác giả đầu tiên
                        </button>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($authors->hasPages())
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $authors->links() }}
    </div>
    @endif
</div>

<!-- Author Modal -->
<div id="authorModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 id="modalTitle" class="text-lg font-medium text-gray-900 mb-4">Thêm tác giả mới</h3>
            
            <form id="authorForm" method="POST">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">
                <input type="hidden" name="id" id="authorId">
                
                <div class="space-y-4">
                    <!-- Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tên tác giả *</label>
                        <input type="text" name="name" id="authorName" required
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <!-- Slug -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Slug *</label>
                        <input type="text" name="slug" id="authorSlug" required
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <!-- Bio -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tiểu sử</label>
                        <textarea name="bio" id="authorBio" rows="3"
                                  class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeAuthorModal()" 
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

function toggleAuthorModal() {
    currentAction = 'create';
    document.getElementById('modalTitle').textContent = 'Thêm tác giả mới';
    document.getElementById('authorForm').action = "{{ route('admin.authors.store') }}";
    document.getElementById('formMethod').value = 'POST';
    
    // Clear form
    document.getElementById('authorId').value = '';
    document.getElementById('authorName').value = '';
    document.getElementById('authorSlug').value = '';
    document.getElementById('authorBio').value = '';
    
    document.getElementById('authorModal').classList.remove('hidden');
}

function editAuthor(id, name, slug, bio) {
    currentAction = 'edit';
    document.getElementById('modalTitle').textContent = 'Sửa tác giả';
    
    // FIX: Sử dụng đúng cách tạo URL
    const baseUrl = "{{ route('admin.authors.update', ['author' => 'PLACEHOLDER']) }}";
    document.getElementById('authorForm').action = baseUrl.replace('PLACEHOLDER', id);
    document.getElementById('formMethod').value = 'PUT';
    
    // Fill form
    document.getElementById('authorId').value = id;
    document.getElementById('authorName').value = name;
    document.getElementById('authorSlug').value = slug;
    document.getElementById('authorBio').value = bio;
    
    document.getElementById('authorModal').classList.remove('hidden');
}

function closeAuthorModal() {
    document.getElementById('authorModal').classList.add('hidden');
}

// Auto generate slug
document.getElementById('authorName').addEventListener('input', function(e) {
    const slugField = document.getElementById('authorSlug');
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
    const modal = document.getElementById('authorModal');
    if (event.target == modal) {
        closeAuthorModal();
    }
}
</script>
@endsection