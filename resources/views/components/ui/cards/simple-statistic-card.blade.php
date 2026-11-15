@props(['title', 'value' => 0, 'description' => null, 'color' => 'red'])

@php
    $colors = [
        'red' => [
            'background' => 'bg-red-50',
            'hover' => 'group-hover:bg-red-100',
            'text' => 'text-red-600',
        ],
        'amber' => [
            'background' => 'bg-amber-50',
            'hover' => 'group-hover:bg-amber-100',
            'text' => 'text-amber-600',
        ],
        'blue' => [
            'background' => 'bg-blue-50',
            'hover' => 'group-hover:bg-blue-100',
            'text' => 'text-blue-600',
        ],
        'pink' => [
            'background' => 'bg-pink-50',
            'hover' => 'group-hover:bg-pink-100',
            'text' => 'text-pink-600',
        ],
        'green' => [
            'background' => 'bg-green-50',
            'hover' => 'group-hover:bg-green-100',
            'text' => 'text-green-600',
        ],
        'emerald' => [
            'background' => 'bg-emerald-50',
            'hover' => 'group-hover:bg-emerald-100',
            'text' => 'text-emerald-600',
        ],
        'teal' => [
            'background' => 'bg-teal-50',
            'hover' => 'group-hover:bg-teal-100',
            'text' => 'text-teal-600',
        ],
        'cyan' => [
            'background' => 'bg-cyan-50',
            'hover' => 'group-hover:bg-cyan-100',
            'text' => 'text-cyan-600',
        ],
        'sky' => [
            'background' => 'bg-sky-50',
            'hover' => 'group-hover:bg-sky-100',
            'text' => 'text-sky-600',
        ],
        'indigo' => [
            'background' => 'bg-indigo-50',
            'hover' => 'group-hover:bg-indigo-100',
            'text' => 'text-indigo-600',
        ],
        'violet' => [
            'background' => 'bg-violet-50',
            'hover' => 'group-hover:bg-violet-100',
            'text' => 'text-violet-600',
        ],
        'purple' => [
            'background' => 'bg-purple-50',
            'hover' => 'group-hover:bg-purple-100',
            'text' => 'text-purple-600',
        ],
        'fuchsia' => [
            'background' => 'bg-fuchsia-50',
            'hover' => 'group-hover:bg-fuchsia-100',
            'text' => 'text-fuchsia-600',
        ],
        'rose' => [
            'background' => 'bg-rose-50',
            'hover' => 'group-hover:bg-rose-100',
            'text' => 'text-rose-600',
        ],
        'orange' => [
            'background' => 'bg-orange-50',
            'hover' => 'group-hover:bg-orange-100',
            'text' => 'text-orange-600',
        ],
        'lime' => [
            'background' => 'bg-lime-50',
            'hover' => 'group-hover:bg-lime-100',
            'text' => 'text-lime-600',
        ],
        'yellow' => [
            'background' => 'bg-yellow-50',
            'hover' => 'group-hover:bg-yellow-100',
            'text' => 'text-yellow-600',
        ],
        'slate' => [
            'background' => 'bg-slate-50',
            'hover' => 'group-hover:bg-slate-100',
            'text' => 'text-slate-600',
        ],
        'gray' => [
            'background' => 'bg-gray-50',
            'hover' => 'group-hover:bg-gray-100',
            'text' => 'text-gray-600',
        ],
        'stone' => [
            'background' => 'bg-stone-50',
            'hover' => 'group-hover:bg-stone-100',
            'text' => 'text-stone-600',
        ],
    ];

    $theme = $colors[$color] ?? $colors['red'];
@endphp

<x-ui.cards.card
    {{ $attributes->class(['group p-5 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-md']) }}>
    {{-- Header --}}
    <div class="flex items-center justify-between gap-3">
        <x-ui.texts.article-title :content="$title" />

        {{-- Icon --}}
        <div
            class="flex size-10 shrink-0 items-center justify-center rounded-lg
                {{ $theme['background'] }}
                {{ $theme['text'] }}
                {{ $theme['hover'] }}
                transition-colors duration-300">
            {{ $slot }}
        </div>
    </div>

    {{-- Value --}}
    <p class="mt-4 text-3xl font-bold tracking-tight text-gray-900">
        {{ number_format($value, 0, ',', '.') }}
    </p>

    {{-- Description --}}
    @if ($description)
        <x-ui.texts.description :content="$description" />
    @endif
</x-ui.cards.card>
