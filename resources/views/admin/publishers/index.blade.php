{{-- resources/views/admin/publishers/index.blade.php --}}
@extends('admin.layouts.admin')

@section('title', 'Quản lý nhà xuất bản')
@section('subtitle', 'Danh sách tất cả NXB')

@section('breadcrumb')
<li>/</li>
<li>
    <a href="{{ route('admin.publishers.index') }}" class="text-gray-800 font-medium">Nhà xuất bản</a>
</li>
@endsection

@section('header-actions')
<button onclick="togglePublisherModal()"
    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center space-x-2">
    <i class="fas fa-plus"></i>
    <span>Thêm NXB</span>
</button>
@endsection

@section('content')
<!-- Publishers Table -->
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">STT</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tên NXB</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Slug</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Số truyện</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Thao tác</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($publishers as $index => $publisher)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ ($publishers->currentPage() - 1) * $publishers->perPage() + $loop->iteration }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-900">{{ $publisher->name }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $publisher->slug }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                            {{ $publisher->comics_count }} truyện
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex items-center space-x-3">
                            <button onclick="editPublisher({{ $publisher->id }}, '{{ $publisher->name }}', '{{ $publisher->slug }}')"
                                class="text-blue-600 hover:text-blue-900">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('admin.publishers.destroy', $publisher) }}" method="POST"
                                onsubmit="return confirm('Xóa NXB này? Lưu ý: Các truyện của NXB sẽ bị ảnh hưởng.')">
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
                        <i class="fas fa-building text-4xl mb-3 text-gray-300"></i>
                        <p class="text-lg">Chưa có nhà xuất bản nào</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    @if($publishers->hasPages())
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $publishers->links() }}
    </div>
    @endif
</div>
<!-- Publisher Modal -->
<div id="publisherModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 id="modalTitle" class="text-lg font-medium text-gray-900 mb-4">Thêm nhà xuất bản mới</h3>
            <form id="publisherForm" method="POST">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">
                <input type="hidden" name="id" id="publisherId">
                <div class="space-y-4">
                    <!-- Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tên NXB *</label>
                        <input type="text" name="name" id="publisherName" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <!-- Slug -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Slug *</label>
                        <input type="text" name="slug" id="publisherSlug" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closePublisherModal()"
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
    
    function togglePublisherModal() {
        currentAction = 'create';
        document.getElementById('modalTitle').textContent = 'Thêm nhà xuất bản mới';
        document.getElementById('publisherForm').action = "{{ route('admin.publishers.store') }}";
        document.getElementById('formMethod').value = 'POST';
        
        // Clear form
        document.getElementById('publisherId').value = '';
        document.getElementById('publisherName').value = '';
        document.getElementById('publisherSlug').value = '';
        
        document.getElementById('publisherModal').classList.remove('hidden');
    }
    
    function editPublisher(id, name, slug) {
        currentAction = 'edit';
        document.getElementById('modalTitle').textContent = 'Sửa nhà xuất bản';
        const baseUrl = "{{ route('admin.publishers.update', ['publisher' => 'PLACEHOLDER']) }}";
        document.getElementById('publisherForm').action = baseUrl.replace('PLACEHOLDER', id);
        document.getElementById('formMethod').value = 'PUT';
        
        // Fill form
        document.getElementById('publisherId').value = id;
        document.getElementById('publisherName').value = name;
        document.getElementById('publisherSlug').value = slug;
        
        document.getElementById('publisherModal').classList.remove('hidden');
    }
    
    function closePublisherModal() {
        document.getElementById('publisherModal').classList.add('hidden');
    }
    
    // Auto generate slug
    document.getElementById('publisherName').addEventListener('input', function(e) {
        const slugField = document.getElementById('publisherSlug');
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
        const modal = document.getElementById('publisherModal');
        if (event.target == modal) {
            closePublisherModal();
        }
    }
</script>
@endsection