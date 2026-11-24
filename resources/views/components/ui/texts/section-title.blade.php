@props(['content', 'variant' => 'default'])

@php
    $variants = [
        'default' => 'text-gray-800',
        'muted' => 'text-gray-100',
    ];
@endphp

<h4
    {{ $attributes->class([
        'text-sm font-semibold leading-snug tracking-tight',
        $variants[$variant] ?? $variants['default'],
    ]) }}>
    {{ $content }}
</h4>
