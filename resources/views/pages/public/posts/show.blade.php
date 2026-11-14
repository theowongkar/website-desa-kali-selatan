<x-layouts.public>

    {{-- Judul Halaman --}}
    <x-slot name="title">{{ $title }}</x-slot>

    {{-- Halaman Lihat Postingan --}}
    <div class="min-h-screen bg-slate-50">
        {{-- Hero Artikel --}}
        <header class="relative isolate overflow-hidden">
            <x-layouts.container>
                {{-- Navigasi --}}
                <a href="{{ url()->previous() }}"
                    class="mb-8 inline-flex items-center gap-2 text-sm font-medium text-gray-800 transition hover:text-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" />
                    </svg>
                    Kembali
                </a>

                {{-- Informasi Artikel --}}
                <div class="grid items-center gap-10 lg:grid-cols-12 lg:gap-12">
                    <div class="lg:col-span-7">
                        <div class="space-y-2">
                            <x-ui.badges.badge class="gap-2" variant="primary">
                                <span class="size-2 rounded-full bg-accent"></span>
                                {{ $post->category->name }}
                            </x-ui.badges.badge>
                            <h1
                                class="text-black text-3xl font-bold leading-tight tracking-tight sm:text-4xl lg:text-5xl">
                                {{ $post->title }}
                            </h1>
                            <x-ui.texts.paragraph
                                content="Informasi dan kabar terbaru seputar kegiatan serta perkembangan Desa Kali Selatan." />
                        </div>

                        {{-- Metadata --}}
                        <div class="flex flex-wrap items-center gap-10 mt-5 pt-5 border-t border-gray-200">
                            <div class="flex items-center gap-2">
                                <div
                                    class="flex size-10 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-800">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24"
                                        class="size-5">
                                        <path fill-rule="evenodd"
                                            d="M7.5 6a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM3.751 20.105a8.25 8.25 0 0 1 16.498 0 .75.75 0 0 1-.437.695A18.683 18.683 0 0 1 12 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 0 1-.437-.695Z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div>
                                    <span class="block text-xs text-gray-600">Penulis</span>
                                    <span class="block text-sm font-semibold text-gray-800">
                                        {{ $post->author->name }}
                                    </span>
                                </div>
                            </div>
                            {{-- Tanggal Terbit --}}
                            <div class="flex items-center gap-2">
                                <div
                                    class="flex size-10 shrink-0 items-center justify-center rounded-full bg-blue-100 text-blue-800">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                        class="size-5">
                                        <path
                                            d="M12.75 12.75a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM7.5 15.75a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5ZM8.25 17.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM9.75 15.75a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5ZM10.5 17.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM12 15.75a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5ZM12.75 17.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM14.25 15.75a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5ZM15 17.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM16.5 15.75a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5ZM15 12.75a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM16.5 13.5a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Z" />
                                        <path fill-rule="evenodd"
                                            d="M6.75 2.25A.75.75 0 0 1 7.5 3v1.5h9V3A.75.75 0 0 1 18 3v1.5h.75a3 3 0 0 1 3 3v11.25a3 3 0 0 1-3 3H5.25a3 3 0 0 1-3-3V7.5a3 3 0 0 1 3-3H6V3a.75.75 0 0 1 .75-.75Zm13.5 9a1.5 1.5 0 0 0-1.5-1.5H5.25a1.5 1.5 0 0 0-1.5 1.5v7.5a1.5 1.5 0 0 0 1.5 1.5h13.5a1.5 1.5 0 0 0 1.5-1.5v-7.5Z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div>
                                    <span class="block text-xs text-gray-600">Tanggal Terbit</span>
                                    <span class="block text-sm font-semibold text-gray-800">
                                        {{ $post->created_at->translatedFormat('d F Y') }}
                                    </span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <div
                                    class="flex size-10 shrink-0 items-center justify-center rounded-full bg-amber-100 text-amber-800">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                        class="size-5">
                                        <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                                        <path fill-rule="evenodd"
                                            d="M1.323 11.447C2.811 6.976 7.028 3.75 12.001 3.75c4.97 0 9.185 3.223 10.675 7.69.12.362.12.752 0 1.113-1.487 4.471-5.705 7.697-10.677 7.697-4.97 0-9.186-3.223-10.675-7.69a1.762 1.762 0 0 1 0-1.113ZM17.25 12a5.25 5.25 0 1 1-10.5 0 5.25 5.25 0 0 1 10.5 0Z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div>
                                    <span class="block text-xs text-gray-600">Pembaca</span>
                                    <span class="block text-sm font-semibold text-gray-800">
                                        {{ number_format($post->views_count, 0, ',', '.') }} kali dibaca
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Thumbnail Artikel --}}
                    <div class="lg:col-span-5">
                        <figure class="group relative">
                            {{-- Dekorasi Border --}}
                            <div
                                class="absolute -bottom-3 -right-3 h-full w-full rounded-2xl border-2 border-primary/15 transition duration-300 group-hover:-bottom-2 group-hover:-right-2">
                            </div>

                            {{-- Gambar --}}
                            <img src="{{ $post->thumbnail_path
                                ? asset('storage/' . $post->thumbnail_path)
                                : asset('assets/images/image-placeholder.jpg') }}"
                                alt="Foto {{ $post->title }}"
                                class="relative aspect-video w-full rounded-2xl object-cover shadow-lg">
                        </figure>
                    </div>
                </div>
            </x-layouts.container>
        </header>

        {{-- Isi Artikel --}}
        <section class="bg-white">
            <x-layouts.container>
                <article class="mx-auto max-w-3xl">
                    {{-- Header Artikel --}}
                    <div class="mb-8 flex items-center gap-3">
                        <span class="h-10 w-1 rounded-full bg-primary"></span>
                        <div>
                            <x-ui.texts.article-title content="Isi Konten" />
                        </div>
                    </div>

                    {{-- Konten Artikel --}}
                    <div
                        class="prose prose-base max-w-none text-sm leading-relaxed text-gray-600 sm:text-base
                        prose-headings:font-bold
                        prose-headings:tracking-tight
                        prose-headings:text-gray-900
                        prose-h2:mt-10
                        prose-h3:mt-8
                        prose-a:font-medium
                        prose-a:text-primary
                        prose-img:rounded-xl
                        prose-blockquote:border-primary
                        prose-blockquote:text-gray-700
                        prose-strong:text-gray-900">
                        {!! $post->content !!}
                    </div>
                </article>
            </x-layouts.container>
        </section>

        {{-- Bagian Galeri Artikel --}}
        <x-layouts.container>
            <section>
                {{-- Header Galeri --}}
                <div class="mb-5">
                    <x-ui.texts.section-title content="Dokumentasi" />
                    <x-ui.texts.subtitle content="Galeri Kegiatan" />
                    <x-ui.texts.paragraph
                        content="Dokumentasi foto yang berkaitan dengan informasi dan kegiatan ini." />
                </div>

                {{-- Grid Galeri --}}
                <div class="grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-4">
                    @forelse ($post->images as $postImage)
                        <figure class="group relative overflow-hidden rounded-xl bg-gray-200 shadow-sm">
                            <img src="{{ $postImage->image_path
                                ? asset('storage/' . $postImage->image_path)
                                : asset('assets/images/image-placeholder.jpg') }}"
                                alt="Galeri {{ $post->title }}" loading="lazy"
                                class="aspect-square w-full object-cover transition duration-500 group-hover:scale-110">
                        </figure>
                    @empty
                        <x-ui.alerts.empty-state title="Belum ada dokumentasi"
                            message="Foto kegiatan untuk postingan ini belum tersedia." class="col-span-full" />
                    @endforelse
                </div>
            </section>
        </x-layouts.container>
    </div>

</x-layouts.public>
