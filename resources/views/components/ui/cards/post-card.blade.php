@props(['post'])

<x-ui.cards.card class="flex h-full flex-col">
    {{-- Thumbnail --}}
    <div class="relative aspect-video w-full shrink-0 overflow-hidden bg-gray-100">
        <img src="{{ $post->thumbnail_path
            ? asset('storage/' . $post->thumbnail_path)
            : asset('assets/images/image-placeholder.jpg') }}"
            alt="Thumbnail {{ $post->title }}" loading="lazy"
            class="h-full w-full object-cover object-center transition-transform duration-500 group-hover:scale-105">
        <div class="absolute left-4 top-4">
            <x-ui.badges.badge class="gap-2" variant="primary">
                <span class="size-2 rounded-full bg-accent"></span>
                {{ $post->category->name }}
            </x-ui.badges.badge>
        </div>
    </div>

    {{-- Informasi Post --}}
    <div class="flex flex-1 flex-col gap-3 p-5">
        {{-- Metadata --}}
        <div class="flex flex-wrap items-center gap-5">
            {{-- Tanggal --}}
            <time datetime="{{ $post->created_at->toDateString() }}"
                class="inline-flex items-center gap-1.5 text-xs text-gray-500">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-4 shrink-0">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M6.75 3v2.25m10.5-2.25v2.25M3.75 9h16.5M5.25 4.5h13.5a1.5 1.5 0 0 1 1.5 1.5v13.5a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5V6a1.5 1.5 0 0 1 1.5-1.5Z" />
                </svg>
                {{ $post->created_at->translatedFormat('d F Y') }}
            </time>

            {{-- Jumlah Views --}}
            <span class="inline-flex items-center gap-1.5 text-xs text-gray-500">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-4 shrink-0">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                </svg>
                {{ number_format($post->views_count, 0, ',', '.') }}
            </span>
        </div>

        {{-- Konten --}}
        <article class="space-y-2">
            <x-ui.texts.article-title class="line-clamp-2" :content="$post->title" />
            <x-ui.texts.paragraph class="line-clamp-3 leading-snug" :content="$post->excerpt ?: strip_tags($post->content)" />
        </article>

        {{-- Footer --}}
        <div class="mt-auto border-t border-gray-200 pt-3">
            <div class="flex justify-end">
                <a href="{{ route('post.show', $post->slug) }}"
                    class="rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white transition duration-200 hover:bg-primary/90">
                    Lihat
                </a>
            </div>
        </div>
    </div>
</x-ui.cards.card>
