@props([
    'title' => null,
    'subtitle' => null,
    'width' => 'w-72',
    'align' => 'right',
])

<div x-data="{ open: false }" {{ $attributes->class(['relative']) }}>
    {{-- Trigger --}}
    <div @click="open = !open">
        {{ $trigger }}
    </div>

    {{-- Konten Dropdown --}}
    <div x-cloak x-show="open" @click.outside="open = false" @keydown.escape.window="open = false" x-transition
        @class([
            'absolute z-30 mt-2 rounded-xl bg-white shadow-sm ring-1 ring-gray-200 overflow-hidden',
            $width,
            'right-0' => $align === 'right',
            'left-0' => $align === 'left',
        ])>

        {{-- Header --}}
        @if ($title || $subtitle)
            <div class="flex items-start justify-between gap-3 p-4 border-b border-gray-300">
                <div class="min-w-0">
                    @if ($title)
                        <x-ui.texts.article-title content="{{ $title }}" class="truncate" />
                    @endif

                    @if ($subtitle)
                        <p class="mt-0.5 truncate text-xs text-gray-600">
                            {{ $subtitle }}
                        </p>
                    @endif
                </div>
                <button type="button" @click="open = false"
                    class="shrink-0 cursor-pointer text-gray-400 transition hover:text-gray-700">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endif

        {{-- Isi Konten --}}
        {{ $slot }}
    </div>
</div>
