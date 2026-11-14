@if ($attributes->has('href'))
    <a
        {{ $attributes->merge([
            'class' =>
                'group block overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200 transition duration-300 hover:-translate-y-1 hover:shadow-md',
        ]) }}>
        {{ $slot }}
    </a>
@else
    <div
        {{ $attributes->merge([
            'class' =>
                'group overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200 transition duration-300 hover:-translate-y-1 hover:shadow-md',
        ]) }}>
        {{ $slot }}
    </div>
@endif
