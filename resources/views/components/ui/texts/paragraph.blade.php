@props(['content', 'variant' => 'default'])

@php
    $variants = [
        'default' => 'text-gray-600',
        'muted' => 'text-gray-300',
    ];
@endphp

<p {{ $attributes->class(['text-sm leading-relaxed sm:text-base', $variants[$variant] ?? $variants['default']]) }}>
    {!! $content !!}
</p>
