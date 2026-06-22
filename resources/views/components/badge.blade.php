@props(['status'])

@php
    $color = match($status) {
        'Mới 100%' => 'success',
        'Đã qua sử dụng' => 'warning text-dark',
        default => 'secondary'
    };
@endphp

<span class="badge bg-{{ $color }}">{{ $status }}</span>
