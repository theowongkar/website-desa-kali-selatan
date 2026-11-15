@props(['content', 'variant' => 'default'])

@php
    $variants = [
        'default' => 'text-gray-800',
        'muted' => 'text-gray-100',
    ];
@endphp

<h3
    {{ $attributes->class([
        'text-md font-semibold leading-snug tracking-tight sm:text-lg',
        $variants[$variant] ?? $variants['default'],
    ]) }}>
    {{ $content }}
</h3>
