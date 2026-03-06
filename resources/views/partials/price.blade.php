@props(['comic'])

@php
    $hasDiscount = $comic->is_valid_discount;
    $currentDiscount = $comic->current_discount;
    $price = $comic->price;
    $finalPrice = $comic->final_price;
@endphp

<div class="flex flex-col">
    <!-- Giá hiện tại -->
    <span class="text-2xl font-bold text-red-600">
        {{ number_format($finalPrice) }}đ
    </span>
    
    <!-- Giá gốc và thông tin giảm giá -->
    @if($hasDiscount && $currentDiscount && $finalPrice < $price)
    <div class="flex items-center mt-1">
        <span class="text-gray-500 line-through text-sm mr-2">
            {{ number_format($price) }}đ
        </span>
    </div>
    @endif
</div>