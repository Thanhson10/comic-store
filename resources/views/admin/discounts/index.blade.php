@extends('admin.layouts.admin')

@section('title', 'Quản lý mã giảm giá')
@section('subtitle', 'Danh sách tất cả discount')

@section('breadcrumb')
<li>/</li>
<li>
    <a href="{{ route('admin.discounts.index') }}" class="text-gray-800 font-medium">Mã giảm giá</a>
</li>
@endsection

@section('header-actions')
<a href="{{ route('admin.discounts.create') }}" 
   class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center space-x-2">
    <i class="fas fa-plus"></i>
    <span>Thêm discount</span>
</a>
@endsection

@section('content')
<!-- Discounts Table -->
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">STT</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tên discount</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mã/Mô tả</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Giá trị</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Thời gian</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Trạng thái</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Thao tác</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($discounts as $discount)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ ($discounts->currentPage() - 1) * $discounts->perPage() + $loop->iteration }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-900">{{ $discount->name }}</div>
                    </td>
                    <td class="px-6 py-4">
                        @if($discount->code)
                        <span class="inline-block bg-gray-100 text-gray-800 text-sm px-2 py-1 rounded">
                            {{ $discount->code }}
                        </span>
                        @endif
                        @if($discount->min_order_value)
                        <div class="text-sm text-gray-500 mt-1">
                            Đơn tối thiểu: {{ number_format($discount->min_order_value) }}đ
                        </div>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-lg font-bold {{ $discount->type == 'percentage' ? 'text-red-600' : 'text-green-600' }}">
                            {{ $discount->type == 'percentage' ? '-' . $discount->value . '%' : '-' . number_format($discount->value) . 'đ' }}
                        </span>
                        <div class="text-sm text-gray-500">
                            {{ $discount->used_count }}/{{ $discount->usage_limit ?? '∞' }} lượt
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm">
                            <div class="text-gray-900">Từ: {{ $discount->start_date->format('d/m/Y') }}</div>
                            <div class="text-gray-500">Đến: {{ $discount->end_date->format('d/m/Y') }}</div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($discount->is_valid)
                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                            <i class="fas fa-check-circle mr-1"></i>Đang hoạt động
                        </span>
                        @else
                        <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">
                            <i class="fas fa-times-circle mr-1"></i>Không hoạt động
                        </span>
                        @endif
                        @if(!$discount->is_active)
                        <span class="ml-1 px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">
                            Đã tắt
                        </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex items-center space-x-3">
                            <a href="{{ route('admin.discounts.edit', $discount) }}" 
                               class="text-blue-600 hover:text-blue-900">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="{{ route('admin.discounts.assign', $discount) }}" 
                               class="text-purple-600 hover:text-purple-900">
                                <i class="fas fa-link"></i>
                            </a>
                            <form action="{{ route('admin.discounts.destroy', $discount) }}" method="POST"
                                  onsubmit="return confirm('Xóa discount này?')">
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
                    <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                        <i class="fas fa-percent text-4xl mb-3 text-gray-300"></i>
                        <p class="text-lg">Chưa có mã giảm giá nào</p>
                        <a href="{{ route('admin.discounts.create') }}" 
                           class="mt-3 inline-block text-blue-600 hover:text-blue-800">
                            Thêm discount đầu tiên
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($discounts->hasPages())
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $discounts->links() }}
    </div>
    @endif
</div>
@endsection