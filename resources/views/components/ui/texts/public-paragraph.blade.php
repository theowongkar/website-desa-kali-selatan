@props(['content'])

<p {{ $attributes->merge([
    'class' => 'text-sm text-gray-500 leading-6',
]) }}>
    {{ $content }}
</p>
