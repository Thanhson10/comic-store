@extends('admin.layouts.admin')

@section('title', 'Chỉnh sửa mã giảm giá')
@section('subtitle', 'Cập nhật discount')

@section('breadcrumb')
<li>/</li>
<li>
    <a href="{{ route('admin.discounts.index') }}" class="text-gray-800 font-medium">Mã giảm giá</a>
</li>
<li>/</li>
<li class="text-gray-600">Chỉnh sửa</li>
@endsection

@section('header-actions')
<a href="{{ route('admin.discounts.index') }}" 
   class="bg-gray-200 text-gray-800 px-4 py-2 rounded-lg flex items-center space-x-2">
    <i class="fas fa-arrow-left"></i>
    <span>Quay lại</span>
</a>
@endsection

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-semibold text-gray-800">Chỉnh sửa mã giảm giá</h2>
            </div>
            @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
                <div class="flex">
                    <div class="shrink-0">
                        <i class="fas fa-exclamation-circle text-red-400"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-red-700">
                            Vui lòng kiểm tra lại thông tin nhập vào.
                        </p>
                    </div>
                </div>
            </div>
            @endif
            
            <form action="{{ route('admin.discounts.update', $discount) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="space-y-6">
                    <!-- Thông tin cơ bản -->
                    <div class="border-b pb-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Thông tin cơ bản</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Name -->
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                    Tên discount <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="name" id="name" required
                                       value="{{ old('name', $discount->name) }}"
                                       class="w-full border {{ $errors->has('name') ? 'border-red-500' : 'border-gray-300' }} rounded-lg px-3 py-2 ">
                                @error('name')
                                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Code -->
                            <div>
                                <label for="code" class="block text-sm font-medium text-gray-700 mb-1">
                                    Mã discount
                                </label>
                                <input type="text" name="code" id="code"
                                    value="{{ old('code', $discount->code) }}"
                                    class="w-full border {{ $errors->has('code') ? 'border-red-500' : 'border-gray-300' }} rounded-lg px-3 py-2">
                                
                                @error('code')
                                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <!-- Cấu hình giảm giá -->
                    <div class="border-b pb-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Cấu hình giảm giá</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Type -->
                            <div>
                                <label for="type" class="block text-sm font-medium text-gray-700 mb-1">
                                    Loại giảm giá <span class="text-red-500">*</span>
                                </label>
                                <select name="type" id="type" required
                                        class="w-full border {{ $errors->has('type') ? 'border-red-500' : 'border-gray-300' }} rounded-lg px-3 py-2">
                                    <option value="">-- Chọn loại --</option>
                                    <option value="percentage" {{ old('type', $discount->type) == 'percentage' ? 'selected' : '' }}>Phần trăm (%)</option>
                                    <option value="fixed" {{ old('type', $discount->type) == 'fixed' ? 'selected' : '' }}>Số tiền cố định (đ)</option>
                                </select>
                                @error('type')
                                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Value -->
                            <div>
                                <label for="value" class="block text-sm font-medium text-gray-700 mb-1">
                                    Giá trị giảm <span class="text-red-500">*</span>
                                </label>
                                <div class="flex">
                                    <input type="number" name="value" id="value" step="0.01" min="0" required
                                           value="{{ old('value', $discount->value) }}"
                                           class="flex-1 border {{ $errors->has('value') ? 'border-red-500' : 'border-gray-300' }} rounded-l-lg px-3 py-2">
                                    <div class=" border border-l-0 rounded-r-lg px-3 py-2">
                                        (%, đ)
                                    </div>
                                </div>
                                @error('value')
                                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Min Order Value -->
                            <div>
                                <label for="min_order_value" class="block text-sm font-medium text-gray-700 mb-1">
                                    Giá trị đơn hàng tối thiểu (đ)
                                </label>
                                <input type="number" name="min_order_value" id="min_order_value" step="1000" min="0"
                                       value="{{ old('min_order_value', $discount->min_order_value) }}"
                                       class="w-full border {{ $errors->has('min_order_value') ? 'border-red-500' : 'border-gray-300' }} rounded-lg px-3 py-2">
                                <p class="mt-1 text-sm text-gray-500">Để 0 hoặc trống nếu không yêu cầu đơn tối thiểu</p>
                                @error('min_order_value')
                                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Usage Limit -->
                            <div>
                                <label for="usage_limit" class="block text-sm font-medium text-gray-700 mb-1">
                                    Giới hạn số lượt sử dụng
                                </label>
                                <input type="number" name="usage_limit" id="usage_limit" min="{{ $discount->used_count }}"
                                       value="{{ old('usage_limit', $discount->usage_limit) }}"
                                       class="w-full border {{ $errors->has('usage_limit') ? 'border-red-500' : 'border-gray-300' }} rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <p class="mt-1 text-sm text-gray-500">
                                    Tối thiểu: {{ $discount->used_count }} lượt (đã sử dụng)
                                </p>
                                @error('usage_limit')
                                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <!-- Thời gian áp dụng -->
                    <div class="border-b pb-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Thời gian áp dụng</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Start Date -->
                            <div>
                                <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1">
                                    Ngày bắt đầu <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="start_date" id="start_date" required
                                       value="{{ old('start_date', $discount->start_date->format('Y-m-d')) }}"
                                       class="w-full border {{ $errors->has('start_date') ? 'border-red-500' : 'border-gray-300' }} rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                @error('start_date')
                                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- End Date -->
                            <div>
                                <label for="end_date" class="block text-sm font-medium text-gray-700 mb-1">
                                    Ngày kết thúc <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="end_date" id="end_date" required
                                       value="{{ old('end_date', $discount->end_date->format('Y-m-d')) }}"
                                       class="w-full border {{ $errors->has('end_date') ? 'border-red-500' : 'border-gray-300' }} rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                @error('end_date')
                                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <!-- Trạng thái -->
                    <div class="pb-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Trạng thái</h3>
                        
                        <div class="flex items-center space-x-4">
                            <div class="flex items-center">
                                <input type="checkbox" name="is_active" id="is_active" value="1" 
                                       {{ old('is_active', $discount->is_active) ? 'checked' : '' }}
                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label for="is_active" class="ml-2 block text-sm text-gray-900">
                                    Kích hoạt discount
                                </label>
                            </div>
                        </div>
                        @error('is_active')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <!-- Buttons -->
                    <div class="flex justify-between pt-6 border-t">
                        <div>
                            <button type="button" 
                                    onclick="if(confirm('Bạn có chắc muốn xóa discount này?')) { document.getElementById('deleteForm').submit(); }"
                                    class="px-4 py-2 border border-red-300 text-red-600 rounded-lg">
                                <i class="fas fa-trash mr-2"></i>
                                Xóa discount
                            </button>
                        </div>
                        
                        <div class="flex space-x-3">
                            <a href="{{ route('admin.discounts.index') }}" 
                               class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg">
                                Hủy bỏ
                            </a>
                            <button type="submit" 
                                    class="px-6 py-2 bg-blue-600 text-white rounded-lg">
                                <i class="fas fa-save"></i>
                                <span>Cập nhật</span>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
            
            <!-- Delete Form (Hidden) -->
            <form id="deleteForm" action="{{ route('admin.discounts.destroy', $discount) }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        </div>
    </div>
</div>
@endsection