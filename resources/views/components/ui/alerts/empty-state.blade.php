@props([
    'title' => 'Data tidak ditemukan',
    'message' => 'Belum ada data yang tersedia.',
])

<x-ui.cards.card
    {{ $attributes->class([
        'flex flex-col items-center justify-center',
        'border-dashed',
        'px-6 py-12 text-center sm:py-16',
    ]) }}>

    {{-- Ikon --}}
    <div class="mb-3 flex p-3 items-center justify-center rounded-full bg-gray-100 text-gray-400">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
            class="size-7">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
        </svg>
    </div>

    {{-- Konten --}}
    <div class="max-w-md space-y-1">
        <x-ui.texts.article-title content="{{ $title }}" />
        <x-ui.texts.description content="{{ $message }}" />
    </div>

    {{-- Tombol Opsional --}}
    @if ($slot->isNotEmpty())
        <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
            {{ $slot }}
        </div>
    @endif

</x-ui.cards.card>
