@props(['content'])

<h1
    {{ $attributes->merge([
        'class' => 'text-white text-3xl font-bold leading-tight tracking-tight sm:text-4xl lg:text-5xl',
    ]) }}>
    {{ $content }}
</h1>
