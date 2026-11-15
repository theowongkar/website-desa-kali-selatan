@props(['content', 'variant' => 'default'])

@php
    $variants = [
        'default' => 'text-gray-600',
        'muted' => 'text-gray-300',
    ];
@endphp

<p {{ $attributes->class(['text-xs leading-tight sm:text-sm', $variants[$variant] ?? $variants['default']]) }}>
    {{ $content }}
</p>
