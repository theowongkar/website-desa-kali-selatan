@props(['content'])

<p {{ $attributes->merge([
    'class' => 'text-sm leading-relaxed text-gray-600 sm:text-base',
]) }}>
    {{ $content }}
</p>
