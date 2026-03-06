<!-- resources/views/admin/customers/index.blade.php -->
@extends('admin.layouts.admin')

@section('title', 'Quản lý Khách hàng')
@section('subtitle', 'Danh sách khách hàng hệ thống')

@section('breadcrumb')
<li>/</li>
<li class="text-gray-800 font-medium">Khách hàng</li>
@endsection


@section('content')
<div class="bg-white rounded-lg shadow-md">
    <!-- Filters -->
    <div class="p-6 border-b border-gray-200">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Tìm kiếm -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tìm kiếm</label>
                <input type="text" name="search" value="{{ request('search') }}" 
                    placeholder="Tên, email, điện thoại..."
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <!-- Ngày đăng ký -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Ngày đăng ký từ</label>
                <input type="date" name="registered_from" value="{{ request('registered_from') }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Đến</label>
                <input type="date" name="registered_to" value="{{ request('registered_to') }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2">
            </div>
            
            <!-- Sắp xếp -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Sắp xếp</label>
                <select name="sort" class="w-full border border-gray-300 rounded-lg px-4 py-2">
                    <option value="newest" {{ request('sort', 'newest') == 'newest' ? 'selected' : '' }}>Mới nhất</option>
                    <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Cũ nhất</option>
                    <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Tên A-Z</option>
                    <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Tên Z-A</option>
                    <option value="spent_high" {{ request('sort') == 'spent_high' ? 'selected' : '' }}>Chi tiêu cao</option>
                    <option value="spent_low" {{ request('sort') == 'spent_low' ? 'selected' : '' }}>Chi tiêu thấp</option>
                    <option value="orders_high" {{ request('sort') == 'orders_high' ? 'selected' : '' }}>Nhiều đơn nhất</option>
                    <option value="orders_low" {{ request('sort') == 'orders_low' ? 'selected' : '' }}>Ít đơn nhất</option>
                </select>
            </div>
            
            <!-- Buttons -->
            <div class="md:col-span-2 flex items-end space-x-2">
                <button type="submit" class="flex-1 bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 flex items-center justify-center">
                    <i class="fas fa-search mr-2"></i>Lọc
                </button>
                <a href="{{ route('admin.customers.index') }}" 
                class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 flex items-center justify-center"
                title="Xóa bộ lọc">
                <i class="fas fa-redo"></i>
                </a>
            </div>
        </form>
        
        <!-- Active filters badges -->
        @if(request()->hasAny(['search', 'has_orders', 'registered_from', 'registered_to', 'sort']) && request('sort') != 'newest')
        <div class="mt-4 flex flex-wrap gap-2">
            <span class="text-sm text-gray-600">Bộ lọc đang áp dụng:</span>
            
            @if(request('search'))
            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm rounded-full flex items-center">
                Tìm: "{{ request('search') }}"
                <a href="{{ request()->fullUrlWithQuery(['search' => null]) }}" class="ml-2 text-blue-600 hover:text-blue-800">
                    <i class="fas fa-times"></i>
                </a>
            </span>
            @endif
        
            
            @if(request('sort') && request('sort') != 'newest')
            <span class="px-3 py-1 bg-purple-100 text-purple-800 text-sm rounded-full flex items-center">
                Sắp xếp: 
                @php
                    $sortNames = [
                        'oldest' => 'Cũ nhất',
                        'name_asc' => 'Tên A-Z',
                        'name_desc' => 'Tên Z-A',
                        'spent_high' => 'Chi tiêu cao',
                        'spent_low' => 'Chi tiêu thấp',
                        'orders_high' => 'Nhiều đơn nhất',
                        'orders_low' => 'Ít đơn nhất',
                    ];
                @endphp
                {{ $sortNames[request('sort')] ?? request('sort') }}
                <a href="{{ request()->fullUrlWithQuery(['sort' => 'newest']) }}" class="ml-2 text-purple-600 hover:text-purple-800">
                    <i class="fas fa-times"></i>
                </a>
            </span>
            @endif
        </div>
        @endif
    </div>

    <!-- Customers Table -->
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Khách hàng</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Liên hệ</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Thống kê</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hành động</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($customers as $customer)
                <tr class="hover:bg-gray-50">
                    <!-- Customer Info -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="h-10 w-10 shrink-0 bg-blue-100 rounded-full flex items-center justify-center">
                                <span class="text-blue-600 font-semibold">{{ substr($customer->name, 0, 1) }}</span>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900">
                                    <a href="{{ route('admin.customers.show', $customer) }}" class="hover:text-blue-600">
                                        {{ $customer->name }}
                                    </a>
                                </div>
                                <div class="text-sm text-gray-500">
                                    ID: {{ $customer->id }}
                                </div>
                            </div>
                        </div>
                    </td>
                    
                    <!-- Contact Info -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm">
                            <div class="flex items-center text-gray-900">
                                <i class="fas fa-envelope mr-2 text-gray-400"></i>
                                {{ $customer->email }}
                            </div>
                            @if($customer->phone)
                            <div class="flex items-center text-gray-500 mt-1">
                                <i class="fas fa-phone mr-2 text-gray-400"></i>
                                {{ $customer->phone }}
                            </div>
                            @endif
                            @if($customer->address)
                            <div class="text-gray-500 text-xs mt-1 truncate max-w-xs">
                                <i class="fas fa-map-marker-alt mr-1"></i>
                                {{ Str::limit($customer->address, 40) }}
                            </div>
                            @endif
                        </div>
                    </td>
                    
                    <!-- Statistics -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm">
                            <div class="flex items-center">
                                <span class="text-gray-900 font-medium">{{ $customer->orders_count }}</span>
                                <span class="text-gray-500 ml-1">đơn hàng</span>
                            </div>
                            <div class="text-gray-900 font-medium mt-1">
                                {{ number_format($customer->orders_sum_total_price ?? 0) }}đ
                            </div>
                            <div class="text-xs text-gray-500 mt-1">
                                Tham gia: {{ $customer->created_at->format('d/m/Y') }}
                            </div>
                        </div>
                    </td>
                    
                    
                    <!-- Actions -->
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('admin.customers.show', $customer) }}" 
                               class="text-blue-600 hover:text-blue-900" title="Xem chi tiết">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                        <i class="fas fa-users text-4xl text-gray-300 mb-4"></i>
                        <p class="text-lg">Không có khách hàng nào</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $customers->links() }}
    </div>
</div>
@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Set max date for "to" field to today
    const today = new Date().toISOString().split('T')[0];
    document.querySelector('input[name="registered_to"]').max = today;
    
    // Validate date range
    const fromInput = document.querySelector('input[name="registered_from"]');
    const toInput = document.querySelector('input[name="registered_to"]');
    
    fromInput.addEventListener('change', function() {
        toInput.min = this.value;
    });
    
    toInput.addEventListener('change', function() {
        if (fromInput.value && this.value < fromInput.value) {
            alert('Ngày "đến" phải sau ngày "từ"');
            this.value = '';
        }
    });
    
    // Quick filter buttons
    const quickFilters = document.querySelectorAll('.quick-filter');
    quickFilters.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const filterType = this.dataset.filter;
            const filterValue = this.dataset.value;
            
            // Update form inputs
            if (filterType === 'has_orders') {
                document.querySelector('select[name="has_orders"]').value = filterValue;
            } else if (filterType === 'sort') {
                document.querySelector('select[name="sort"]').value = filterValue;
            }
            
            // Submit form
            this.closest('form').submit();
        });
    });
});
</script>
@endsection
@endsection