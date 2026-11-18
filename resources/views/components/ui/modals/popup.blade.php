@props([
    'title' => null,
    'width' => 'max-w-md',
])

<div x-data="{ open: false }" @open-profile-confirmation.window="open = true" {{ $attributes }}>
    {{-- Trigger --}}
    <div @click="open = true">
        {{ $trigger }}
    </div>

    {{-- Modal Overlay --}}
    <template x-teleport="#main-content">
        <div x-cloak x-show="open" @keydown.escape.window="open = false"
            class="fixed inset-0 z-30 flex items-center justify-center overflow-y-auto bg-gray-900/40 p-4 backdrop-blur-xs lg:left-64">
            {{-- Modal Content --}}
            <div @click.outside="open = false" @class(['relative w-full rounded-xl bg-white p-5 shadow-xl', $width])
                x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95">
                {{-- Header --}}
                @if ($title)
                    <div class="mb-5 flex items-center justify-between border-b border-gray-200 pb-3">
                        <x-ui.texts.article-title content="{{ $title }}" />
                    </div>
                @endif

                {{-- Isi Konten --}}
                {{ $slot }}
            </div>
        </div>
    </template>
</div>
