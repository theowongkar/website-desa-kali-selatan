@props(['content', 'variant' => 'default'])

@php
    $variants = [
        'default' => 'text-gray-900',
        'muted' => 'text-gray-600',
        'inverse' => 'text-white',
    ];
@endphp

<h1
    {{ $attributes->class([
        'text-3xl font-bold leading-tight tracking-tight sm:text-4xl lg:text-5xl',
        $variants[$variant] ?? $variants['default'],
    ]) }}>
    {{ $content }}
</h1>
