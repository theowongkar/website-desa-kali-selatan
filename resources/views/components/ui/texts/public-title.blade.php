@props(['title'])

<h2 {{ $attributes->merge([
    'class' => 'text-xl font-bold tracking-tight sm:text-2xl',
]) }}>
    {{ $title }}
</h2>
