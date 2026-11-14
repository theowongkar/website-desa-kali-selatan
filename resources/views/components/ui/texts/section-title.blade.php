@props(['content'])

<h3
    {{ $attributes->merge([
        'class' => 'text-primary text-xs font-semibold uppercase tracking-tight sm:text-sm',
    ]) }}>
    {{ $content }}
</h3>
