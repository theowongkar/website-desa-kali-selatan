@props([
    'overflow' => 'hidden',
])

@php
    $classes = $attributes->get('class', '');

    $background = str_contains($classes, 'bg-') ? '' : 'bg-white';
    $ring = str_contains($classes, 'ring-') ? '' : 'ring-gray-200';
@endphp

@if ($attributes->has('href'))
    <a
        {{ $attributes->merge([
            'class' => "group block overflow-{$overflow} rounded-xl shadow-sm ring-1 transition duration-300 hover:-translate-y-1 hover:shadow-md {$background} {$ring}",
        ]) }}>
        {{ $slot }}
    </a>
@else
    <div
        {{ $attributes->merge([
            'class' => "group overflow-{$overflow} rounded-xl shadow-sm ring-1 transition duration-300 hover:-translate-y-1 hover:shadow-md {$background} {$ring}",
        ]) }}>
        {{ $slot }}
    </div>
@endif
