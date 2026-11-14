@props(['villageOfficial'])

<x-ui.cards.card class="flex h-full flex-col">
    {{-- Foto --}}
    <div class="aspect-square w-full shrink-0 overflow-hidden">
        <img src="{{ $villageOfficial->photo_path
            ? asset('storage/' . $villageOfficial->photo_path)
            : asset('assets/images/profile-placeholder.jpg') }}"
            alt="Foto {{ $villageOfficial->name }}" loading="lazy"
            class="size-full object-cover object-top transition duration-500 group-hover:scale-105">
    </div>

    {{-- Informasi --}}
    <div class="mt-auto w-full bg-primary p-4 text-center">
        <x-ui.texts.article-title class="text-white" content="{{ $villageOfficial->name }}" />
        <x-ui.texts.paragraph class="text-sm leading-tight text-red-200 sm:text-sm"
            content="{{ $villageOfficial->position }}" />
    </div>

</x-ui.cards.card>
