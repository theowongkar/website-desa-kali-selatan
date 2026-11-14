@props(['title', 'value' => 0, 'description' => null, 'color' => 'red'])


@php
    $colors = [
        'red' => [
            'background' => 'bg-red-50',
            'hover' => 'group-hover:bg-red-100',
            'text' => 'text-red-600',
            'bar' => 'bg-red-500',
        ],
        'amber' => [
            'background' => 'bg-amber-50',
            'hover' => 'group-hover:bg-amber-100',
            'text' => 'text-amber-600',
            'bar' => 'bg-amber-500',
        ],
        'blue' => [
            'background' => 'bg-blue-50',
            'hover' => 'group-hover:bg-blue-100',
            'text' => 'text-blue-600',
            'bar' => 'bg-blue-500',
        ],
        'pink' => [
            'background' => 'bg-pink-50',
            'hover' => 'group-hover:bg-pink-100',
            'text' => 'text-pink-600',
            'bar' => 'bg-pink-500',
        ],
        'green' => [
            'background' => 'bg-green-50',
            'hover' => 'group-hover:bg-green-100',
            'text' => 'text-green-600',
            'bar' => 'bg-green-500',
        ],
        'emerald' => [
            'background' => 'bg-emerald-50',
            'hover' => 'group-hover:bg-emerald-100',
            'text' => 'text-emerald-600',
            'bar' => 'bg-emerald-500',
        ],
        'teal' => [
            'background' => 'bg-teal-50',
            'hover' => 'group-hover:bg-teal-100',
            'text' => 'text-teal-600',
            'bar' => 'bg-teal-500',
        ],
        'cyan' => [
            'background' => 'bg-cyan-50',
            'hover' => 'group-hover:bg-cyan-100',
            'text' => 'text-cyan-600',
            'bar' => 'bg-cyan-500',
        ],
        'sky' => [
            'background' => 'bg-sky-50',
            'hover' => 'group-hover:bg-sky-100',
            'text' => 'text-sky-600',
            'bar' => 'bg-sky-500',
        ],
        'indigo' => [
            'background' => 'bg-indigo-50',
            'hover' => 'group-hover:bg-indigo-100',
            'text' => 'text-indigo-600',
            'bar' => 'bg-indigo-500',
        ],
        'violet' => [
            'background' => 'bg-violet-50',
            'hover' => 'group-hover:bg-violet-100',
            'text' => 'text-violet-600',
            'bar' => 'bg-violet-500',
        ],
        'purple' => [
            'background' => 'bg-purple-50',
            'hover' => 'group-hover:bg-purple-100',
            'text' => 'text-purple-600',
            'bar' => 'bg-purple-500',
        ],
        'fuchsia' => [
            'background' => 'bg-fuchsia-50',
            'hover' => 'group-hover:bg-fuchsia-100',
            'text' => 'text-fuchsia-600',
            'bar' => 'bg-fuchsia-500',
        ],
        'rose' => [
            'background' => 'bg-rose-50',
            'hover' => 'group-hover:bg-rose-100',
            'text' => 'text-rose-600',
            'bar' => 'bg-rose-500',
        ],
        'orange' => [
            'background' => 'bg-orange-50',
            'hover' => 'group-hover:bg-orange-100',
            'text' => 'text-orange-600',
            'bar' => 'bg-orange-500',
        ],
        'lime' => [
            'background' => 'bg-lime-50',
            'hover' => 'group-hover:bg-lime-100',
            'text' => 'text-lime-600',
            'bar' => 'bg-lime-500',
        ],
        'yellow' => [
            'background' => 'bg-yellow-50',
            'hover' => 'group-hover:bg-yellow-100',
            'text' => 'text-yellow-600',
            'bar' => 'bg-yellow-500',
        ],
        'slate' => [
            'background' => 'bg-slate-50',
            'hover' => 'group-hover:bg-slate-100',
            'text' => 'text-slate-600',
            'bar' => 'bg-slate-500',
        ],
        'gray' => [
            'background' => 'bg-gray-50',
            'hover' => 'group-hover:bg-gray-100',
            'text' => 'text-gray-600',
            'bar' => 'bg-gray-500',
        ],
        'stone' => [
            'background' => 'bg-stone-50',
            'hover' => 'group-hover:bg-stone-100',
            'text' => 'text-stone-600',
            'bar' => 'bg-stone-500',
        ],
    ];

    $theme = $colors[$color] ?? $colors['red'];
@endphp

<x-ui.cards.card {{ $attributes->class(['relative p-5']) }}>
    {{-- Dekorasi --}}
    <div
        class="absolute right-0 top-0 size-24 rounded-bl-full {{ $theme['background'] }} {{ $theme['hover'] }} transition-colors duration-300">
    </div>

    {{-- Utama --}}
    <div class="relative flex items-start justify-between gap-3">
        <div class="min-w-0">
            <x-ui.texts.article-title :content="$title" />
            <p class="mt-3 text-3xl font-bold tracking-tight text-black sm:text-4xl">
                {{ number_format($value, 0, ',', '.') }}
            </p>
            @if ($description)
                <x-ui.texts.paragraph class="mt-1 text-sm sm:text-sm" content="{{ $description }}" />
            @endif
        </div>
        <div
            class="flex size-11 shrink-0 items-center justify-center rounded-xl {{ $theme['background'] }} {{ $theme['text'] }}">
            {{ $slot }}
        </div>
    </div>

    {{-- Aksen --}}
    <div class="relative mt-5 h-1 overflow-hidden rounded-full {{ $theme['background'] }}">
        <div class="h-full w-full rounded-full {{ $theme['bar'] }}"></div>
    </div>
</x-ui.cards.card>
