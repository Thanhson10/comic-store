@props(['comic', 'position' => 'top-left'])

@php
    $hasDiscount = $comic->is_valid_discount;
    $currentDiscount = $comic->current_discount;
    $positions = [
        'top-left' => 'top-3 left-3',
        'top-right' => 'top-3 right-3',
    ];
    $positionClass = $positions[$position] ?? 'top-3 left-3';
@endphp

@if($hasDiscount && $currentDiscount)
<div class="absolute {{ $positionClass }} bg-red-500 text-white px-3 py-1 rounded-full text-sm font-semibold z-10">
    @if($currentDiscount->type == 'percentage')
        -{{ $currentDiscount->value }}%
    @else
        -{{ number_format($currentDiscount->value) }}đ
    @endif
</div>
@endif