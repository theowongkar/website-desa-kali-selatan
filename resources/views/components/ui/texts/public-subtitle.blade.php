@props(['title'])

<p {{ $attributes->merge([
    'class' => 'text-xs font-semibold uppercase tracking-wider text-primary',
]) }}>
    {{ $title }}
</p>
