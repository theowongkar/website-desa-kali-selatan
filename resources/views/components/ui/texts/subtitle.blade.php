@props(['content', 'variant' => 'default'])

@php
    $variants = [
        'default' => 'text-gray-900',
        'muted' => 'text-gray-50',
    ];
@endphp

<h2
    {{ $attributes->class([
        'text-lg font-semibold leading-snug tracking-tight sm:text-2xl',
        $variants[$variant] ?? $variants['default'],
    ]) }}>
    {{ $content }}
</h2>
