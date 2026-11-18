<x-layouts.public>

    {{-- Judul Halaman --}}
    <x-slot name="title">{{ $title }}</x-slot>

    {{-- Halaman Postingan --}}
    <div class="min-h-screen bg-slate-50">
        {{-- Hero Image --}}
        <header class="group relative isolate z-10 bg-primary">
            {{-- Dekorasi Background --}}
            <div class="pointer-events-none absolute inset-0 -z-10 overflow-hidden opacity-10">
                <div
                    class="absolute -right-20 -top-32 size-96 rounded-full border-30 border-white transition-transform duration-200 group-hover:scale-110">
                </div>
                <div
                    class="absolute -bottom-48 -left-20 size-96 rounded-full border-30 border-white transition-transform duration-200 group-hover:scale-110">
                </div>
                <div class="absolute right-1/3 top-1/2 size-48 -translate-y-1/2 rounded-full bg-white/10 blur-3xl"></div>
            </div>

            {{-- Konten Header --}}
            <x-layouts.container>
                <div class="flex flex-col justify-center items-center space-y-2">
                    <x-ui.texts.title variant="inverse" content="Postingan" />
                    <x-ui.texts.paragraph class="text-red-50 text-center"
                        content="Temukan informasi, berita, dan kegiatan terbaru Desa Kali Selatan." />
                    <form action="{{ route('post.index') }}" method="GET" x-data="{
                        timer: null,

                        search() {
                            clearTimeout(this.timer);

                            this.timer = setTimeout(() => {
                                this.$refs.searchForm.requestSubmit();
                            }, 150);
                        }
                    }" x-ref="searchForm"
                        @submit.prevent="
        fetch($el.action + '?' + new URLSearchParams(new FormData($el)), {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('post-results').innerHTML = data.html;

            const url = new URL($el.action);
            url.search = new URLSearchParams(new FormData($el));
            window.history.pushState({}, '', url);
        })
        .catch(error => console.error(error));
    "
                        @input="search()" @change="search()" class="mt-2 flex w-full max-w-xl items-center gap-2">
                        <x-ui.modals.dropdown title="Filter Postingan" align="left">
                            <x-slot:trigger>
                                <x-ui.buttons.button type="button" variant="outline" class="bg-white">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="size-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75" />
                                    </svg>
                                    <span class="hidden sm:block">Filter</span>
                                </x-ui.buttons.button>
                            </x-slot:trigger>
                            <div class="p-4 space-y-4">
                                <x-ui.forms.select name="category">
                                    <option value="">Semua Kategori</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </x-ui.forms.select>
                                <div>
                                    <x-ui.forms.radio name="sort" label="Terbaru" value="latest" :checked="request('sort', 'latest') === 'latest'" />
                                    <x-ui.forms.radio name="sort" label="Populer" value="popular"
                                        :checked="request('sort') === 'popular'" />
                                </div>
                            </div>
                        </x-ui.modals.dropdown>
                        <div class="flex-1">
                            <x-ui.forms.input name="search" placeholder="Cari postingan..." :value="request('search')"
                                autocomplete="off" class="bg-white" />
                        </div>
                    </form>
                </div>
            </x-layouts.container>
        </header>

        {{-- Bagian Postingan --}}
        <x-layouts.container>
            <section id="post-results">
                @include('pages.public.posts.partials.list')
            </section>
        </x-layouts.container>
    </div>

</x-layouts.public>
