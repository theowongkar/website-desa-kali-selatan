@props(['content'])

<h2
    {{ $attributes->merge([
        'class' => 'text-black text-lg font-semibold leading-snug tracking-tight sm:text-2xl',
    ]) }}>
    {{ $content }}
</h2>
