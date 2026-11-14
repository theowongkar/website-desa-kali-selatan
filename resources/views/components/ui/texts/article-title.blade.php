@props(['content'])

<h3
    {{ $attributes->merge([
        'class' => 'text-gray-800 text-lg font-semibold leading-snug tracking-tight sm:text-xl',
    ]) }}>
    {{ $content }}
</h3>
