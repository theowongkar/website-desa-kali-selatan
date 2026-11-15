@props(['content', 'variant' => 'default'])

@php
    $variants = [
        'default' => 'text-primary',
        'muted' => 'text-gray-600',
        'inverse' => 'text-gray-100',
    ];
@endphp

<h3
    {{ $attributes->class([
        'text-xs font-semibold uppercase tracking-tight sm:text-sm',
        $variants[$variant] ?? $variants['default'],
    ]) }}>
    {{ $content }}
</h3>
