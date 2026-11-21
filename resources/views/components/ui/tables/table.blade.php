@props([
    'striped' => false,
])

{{-- Tabel --}}
<div {{ $attributes->merge(['class' => 'overflow-x-auto']) }}>
    <table class="w-full text-left text-sm">
        {{-- Tabel Head --}}
        <thead
            class="border-y border-gray-300 bg-gray-100 text-xs whitespace-nowrap uppercase tracking-wider text-gray-500">
            {{ $head ?? '' }}
        </thead>

        {{-- Tabel Body --}}
        <tbody @class([
            'divide-y divide-gray-200',
            '[&>tr:nth-child(even)]:bg-gray-50' => $striped,
        ])>
            {{ $slot }}
        </tbody>

        {{-- Tabel Footer (Optional) --}}
        @isset($footer)
            <tfoot>
                {{ $footer }}
            </tfoot>
        @endisset
    </table>
</div>
