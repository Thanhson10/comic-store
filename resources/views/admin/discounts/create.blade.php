@extends('admin.layouts.admin')

@section('title', 'Thêm mã giảm giá mới')
@section('subtitle', 'Tạo discount mới')

@section('breadcrumb')
<li>/</li>
<li>
    <a href="{{ route('admin.discounts.index') }}" class="text-gray-800 font-medium">Mã giảm giá</a>
</li>
<li>/</li>
<li class="text-gray-600">Thêm mới</li>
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
            <h2 class="text-xl font-semibold text-gray-800 mb-6">Thông tin mã giảm giá</h2>
            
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
            
            <form action="{{ route('admin.discounts.store') }}" method="POST">
                @csrf
                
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
                                       value="{{ old('name') }}"
                                       class="w-full border {{ $errors->has('name') ? 'border-red-500' : 'border-gray-300' }} rounded-lg px-3 py-2">
                                @error('name')
                                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Code - CÓ THỂ ĐỂ TRỐNG (NULL) -->
                            <div>
                                <label for="code" class="block text-sm font-medium text-gray-700 mb-1">
                                    Mã discount
                                </label>
                                <input type="text" name="code" id="code"
                                       value="{{ old('code') }}"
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
                                    <option value="percentage" {{ old('type') == 'percentage' ? 'selected' : '' }}>Phần trăm (%)</option>
                                    <option value="fixed" {{ old('type') == 'fixed' ? 'selected' : '' }}>Số tiền cố định (đ)</option>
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
                                    <input type="number" name="value" id="value" step="1" min="0" required
                                           value="{{ old('value') }}"
                                           class="flex-1 border {{ $errors->has('value') ? 'border-red-500' : 'border-gray-300' }} rounded-l-lg px-3 py-2">
                                    <div class="bg-gray-100 border border-l-0 border-gray-300 rounded-r-lg px-3 py-2 text-gray-700">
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
                                       value="{{ old('min_order_value') }}"
                                       class="w-full border {{ $errors->has('min_order_value') ? 'border-red-500' : 'border-gray-300' }} rounded-lg px-3 py-2">
                                <p class="mt-1 text-sm text-gray-500">Để trống nếu không yêu cầu đơn tối thiểu</p>
                                @error('min_order_value')
                                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Usage Limit -->
                            <div>
                                <label for="usage_limit" class="block text-sm font-medium text-gray-700 mb-1">
                                    Giới hạn số lượt sử dụng
                                </label>
                                <input type="number" name="usage_limit" id="usage_limit" min="1"
                                       value="{{ old('usage_limit') }}"
                                       class="w-full border {{ $errors->has('usage_limit') ? 'border-red-500' : 'border-gray-300' }} rounded-lg px-3 py-2">
                                <p class="mt-1 text-sm text-gray-500">Để trống nếu không giới hạn số lần sử dụng</p>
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
                                       value="{{ old('start_date', date('Y-m-d')) }}"
                                       class="w-full border {{ $errors->has('start_date') ? 'border-red-500' : 'border-gray-300' }} rounded-lg px-3 py-2">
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
                                       value="{{ old('end_date', date('Y-m-d', strtotime('+30 days'))) }}"
                                       class="w-full border {{ $errors->has('end_date') ? 'border-red-500' : 'border-gray-300' }} rounded-lg px-3 py-2">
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
                                       {{ old('is_active', true) ? 'checked' : '' }}
                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label for="is_active" class="ml-2 block text-sm text-gray-900">
                                    Kích hoạt discount ngay
                                </label>
                            </div>
                        </div>
                        @error('is_active')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <!-- Buttons -->
                    <div class="flex justify-end space-x-3 pt-6 border-t">
                        <a href="{{ route('admin.discounts.index') }}" 
                           class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                            Hủy bỏ
                        </a>
                        <button type="submit" 
                                class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center space-x-2">
                            <i class="fas fa-save"></i>
                            <span>Lưu discount</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection