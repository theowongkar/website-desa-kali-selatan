@props([
    'variant' => 'default',
    'size' => 'md',
])

@php
    $variants = [
        'primary' => 'bg-primary text-white border border-accent',
        'secondary' => 'bg-secondary text-gray-200 border border-gray-800',
        'accent' => 'bg-accent text-black border border-yellow-800',
        'default' => 'bg-gray-100 text-gray-700 border border-gray-200',
        'success' => 'bg-green-100 text-green-700 border border-green-200',
        'warning' => 'bg-yellow-100 text-yellow-700 border border-yellow-200',
        'danger' => 'bg-red-100 text-red-700 border border-red-200',
        'info' => 'bg-blue-100 text-blue-700 border border-blue-200',
        'transparent' => 'bg-white/10 text-white border border-white/20 backdrop-blur-sm',
    ];

    $sizes = [
        'sm' => 'px-3 py-0.5 text-[11px]',
        'md' => 'px-3 py-1.5 text-xs',
        'lg' => 'px-4 py-2 text-sm',
    ];
@endphp

<span
    {{ $attributes->class([
        'inline-flex items-center rounded-full font-semibold whitespace-nowrap',
        $variants[$variant] ?? $variants['default'],
        $sizes[$size] ?? $sizes['md'],
    ]) }}>
    {{ $slot }}
</span>
