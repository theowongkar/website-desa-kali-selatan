<x-layouts.public>

    {{-- Judul Halaman --}}
    <x-slot name="title">{{ $title }}</x-slot>

    {{-- Halaman Beranda --}}
    <div
        class="min-h-screen bg-[radial-gradient(ellipse_at_top_left,rgba(178,34,34,0.1),transparent_50%),radial-gradient(ellipse_at_bottom_right,rgba(212,175,55,0.3),transparent_50%),radial-gradient(rgba(156,163,175,0.3)_1px,transparent_1px)]">
        {{-- Hero Image --}}
        <header x-data="{
            active: 0,
            total: {{ $villageBanners->count() }},
            timer: null,
        
            next() {
                if (this.total > 1) {
                    this.active = (this.active + 1) % this.total;
                }
            },
        
            prev() {
                if (this.total > 1) {
                    this.active = (this.active - 1 + this.total) % this.total;
                }
            },
        
            goTo(index) {
                this.active = index;
                this.resetTimer();
            },
        
            startTimer() {
                if (this.total > 1) {
                    this.timer = setInterval(() => this.next(), 7000);
                }
            },
        
            stopTimer() {
                clearInterval(this.timer);
                this.timer = null;
            },
        
            resetTimer() {
                this.stopTimer();
                this.startTimer();
            },
        
            destroy() {
                this.stopTimer();
            }
        }" x-init="startTimer()" @mouseenter="stopTimer()" @mouseleave="startTimer()"
            @focusin="stopTimer()" @focusout="if (!$el.contains($event.relatedTarget)) startTimer()"
            class="relative h-[calc(100svh-50px)] min-h-96 w-full overflow-hidden bg-gray-900">
            {{-- Gambar Banner --}}
            @forelse ($villageBanners as $villageBanner)
                <div x-cloak class="absolute inset-0 transition-opacity duration-1000 ease-in-out"
                    :class="active === {{ $loop->index }} ?
                        'z-10 opacity-100' :
                        'z-0 opacity-0'">
                    <img src="{{ $villageBanner->image_path
                        ? asset('storage/' . $villageBanner->image_path)
                        : asset('assets/images/image-placeholder.jpg') }}"
                        alt="{{ $villageBanner->title ?? 'Banner Desa ' . $villageProfile->village }}"
                        class="h-full w-full object-cover object-center">
                    <div class="absolute inset-0 bg-black/60"></div>
                </div>
            @empty
                <div class="absolute inset-0">
                    <img src="{{ asset('assets/images/image-placeholder.jpg') }}"
                        alt="Banner Desa {{ $villageProfile->village }}"
                        class="h-full w-full object-cover object-center">
                    <div class="absolute inset-0 bg-black/60"></div>
                </div>
            @endforelse

            {{-- Judul --}}
            <div class="absolute inset-0 z-10 flex flex-col items-center justify-center text-center">
                <div class="w-full max-w-5xl">
                    {{-- Brand --}}
                    <span
                        class="block text-white text-xl font-light uppercase italic tracking-widest sm:text-3xl lg:text-4xl">
                        Sitemandesa
                    </span>

                    {{-- Nama Desa --}}
                    <x-ui.texts.title class="uppercase" :content="'Desa ' . $villageProfile->village" />

                    {{-- Tagline --}}
                    <p class="mt-5 text-gray-200 text-sm font-light sm:text-lg">
                        Perluas Jangkauan, Lakukan Percepatan Pelayanan Dengan
                        <span class="inline-block ml-1 px-3 py-0.5 bg-primary/80 rounded-md">
                            smart system terintegrasi
                        </span>
                    </p>
                </div>
            </div>

            {{-- Tombol Navigasi --}}
            @if ($villageBanners->count() > 1)
                {{-- Previous --}}
                <button @click="prev()" type="button"
                    class="absolute left-3 top-1/2 z-20 flex size-10 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full border border-white/20 bg-black/30 text-white backdrop-blur-sm transition duration-300 hover:bg-primary sm:left-6 sm:size-12"
                    aria-label="Banner Sebelumnya">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-5 sm:size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                </button>

                {{-- Next --}}
                <button @click="next()" type="button"
                    class="absolute right-3 top-1/2 z-20 flex size-10 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full border border-white/20 bg-black/30 text-white backdrop-blur-sm transition duration-300 hover:bg-primary sm:right-6 sm:size-12"
                    aria-label="Banner Selanjutnya">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-5 sm:size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </button>

                {{-- Dot Indicator --}}
                <div class="absolute bottom-5 left-1/2 z-20 flex -translate-x-1/2 items-center gap-3">
                    @foreach ($villageBanners as $banner)
                        <button @click="goTo({{ $loop->index }})" type="button"
                            class="h-2 cursor-pointer rounded-full transition-all duration-300"
                            :class="active === {{ $loop->index }} ?
                                'w-8 bg-primary' :
                                'w-2 bg-white/60 hover:bg-white'"
                            aria-label="Banner {{ $loop->iteration }}"
                            :aria-current="active === {{ $loop->index }} ? 'true' : 'false'"></button>
                    @endforeach
                </div>
            @endif
        </header>

        {{-- Bagian Jelajahi Desa --}}
        <x-layouts.container>
            <section class="grid gap-8 md:grid-cols-5 md:gap-10">
                {{-- Header --}}
                <div class="flex flex-col justify-center gap-2 md:col-span-2">
                    <x-ui.texts.subtitle class="uppercase" content="Jelajahi Desa" />
                    <x-ui.texts.paragraph
                        content="Melalui website ini, Anda dapat menjelajahi berbagai informasi mengenai desa, mulai dari profil pemerintahan, data kependudukan, demografi, potensi desa, hingga berita dan informasi terkini." />
                </div>

                {{-- Menu Navigasi --}}
                <div class="md:col-span-3">
                    <div class="grid gap-4 grid-cols-1 sm:grid-cols-2">
                        {{-- Profil Desa --}}
                        <x-ui.cards.card href="{{ route('about') }}" class="group flex items-center gap-4 p-4">
                            <div
                                class="flex size-14 shrink-0 items-center justify-center rounded-xl bg-primary/5 text-primary transition-colors duration-300 group-hover:bg-primary group-hover:text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-7">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75Z" />
                                </svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <x-ui.texts.section-title content="Profil Desa" />
                                <x-ui.texts.paragraph class="text-xs leading-tight sm:text-sm"
                                    content="Mengenal lebih dekat desa kami" />
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor"
                                class="size-5 shrink-0 text-gray-400 transition-all duration-300 group-hover:translate-x-1 group-hover:text-primary">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m4.5 19.5 15-15m0 0H8.25m11.25 0v11.25" />
                            </svg>
                        </x-ui.cards.card>

                        {{-- Infografis --}}
                        <x-ui.cards.card href="{{ route('infographic.resident') }}"
                            class="group flex items-center gap-4 p-4">
                            <div
                                class="flex size-14 shrink-0 items-center justify-center rounded-xl bg-primary/5 text-primary transition-colors duration-300 group-hover:bg-primary group-hover:text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-7">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0 1 18 16.5h-2.25m-7.5 0h7.5m-7.5 0-1 3m8.5-3 1 3m0 0 .5 1.5m-.5-1.5h-9.5m0 0-.5 1.5m.75-9 3-3 2.148 2.148A12.061 12.061 0 0 1 16.5 7.605" />
                                </svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <x-ui.texts.section-title content="Infografis" />
                                <x-ui.texts.paragraph class="text-xs leading-tight sm:text-sm"
                                    content="Data dan statistik kependudukan desa" />
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor"
                                class="size-5 shrink-0 text-gray-400 transition-all duration-300 group-hover:translate-x-1 group-hover:text-primary">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m4.5 19.5 15-15m0 0H8.25m11.25 0v11.25" />
                            </svg>
                        </x-ui.cards.card>

                        {{-- Formulir Online --}}
                        <x-ui.cards.card href="#" class="group flex items-center gap-4 p-4">
                            <div
                                class="flex size-14 shrink-0 items-center justify-center rounded-xl bg-primary/5 text-primary transition-colors duration-300 group-hover:bg-primary group-hover:text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-7">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" />
                                </svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <x-ui.texts.section-title content="Formulir Online" />
                                <x-ui.texts.paragraph class="text-xs leading-tight sm:text-sm"
                                    content="Akses layanan administrasi secara online" />
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor"
                                class="size-5 shrink-0 text-gray-400 transition-all duration-300 group-hover:translate-x-1 group-hover:text-primary">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m4.5 19.5 15-15m0 0H8.25m11.25 0v11.25" />
                            </svg>
                        </x-ui.cards.card>

                        {{-- PPID --}}
                        <x-ui.cards.card href="#" class="group flex items-center gap-4 p-4">
                            <div
                                class="flex size-14 shrink-0 items-center justify-center rounded-xl bg-primary/5 text-primary transition-colors duration-300 group-hover:bg-primary group-hover:text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-7">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                </svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <x-ui.texts.section-title content="PPID" />
                                <x-ui.texts.paragraph class="text-xs leading-tight sm:text-sm"
                                    content="Informasi dan dokumentasi publik desa" />
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor"
                                class="size-5 shrink-0 text-gray-400 transition-all duration-300 group-hover:translate-x-1 group-hover:text-primary">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m4.5 19.5 15-15m0 0H8.25m11.25 0v11.25" />
                            </svg>
                        </x-ui.cards.card>
                    </div>
                </div>
            </section>
        </x-layouts.container>

        {{-- Bagian Sambutan --}}
        <x-layouts.container>
            <section class="relative overflow-hidden">
                <div class="grid items-center gap-8 md:grid-cols-5 md:gap-12">
                    {{-- Foto Kepala Desa --}}
                    <div class="md:col-span-2">
                        <x-ui.cards.card class="group relative overflow-hidden">
                            <img src="{{ $villageHead->photo_path
                                ? asset('storage/' . $villageHead->photo_path)
                                : asset('assets/images/profile-placeholder.jpg') }}"
                                alt="Foto {{ $villageHead->name }}" loading="lazy"
                                class="aspect-square w-full object-cover object-top transition-transform duration-700 group-hover:scale-105">
                            <div class="absolute inset-x-0 bottom-0 bg-black/60 p-5">
                                <p class="text-lg font-bold text-white">
                                    {{ $villageHead->name }}
                                </p>
                                <p class="text-sm text-gray-200">
                                    {{ $villageHead->position }}
                                </p>
                            </div>
                            <span
                                class="absolute left-0 top-6 rounded-r-lg bg-primary px-4 py-2 text-xs font-semibold uppercase text-white shadow-lg">
                                Pemerintah Desa
                            </span>
                        </x-ui.cards.card>
                    </div>

                    {{-- Konten Sambutan --}}
                    <div class="md:col-span-3">
                        {{-- Header --}}
                        <div class="mb-5">
                            <x-ui.texts.section-title content="Sambutan" />
                            <h2 class="text-lg font-extrabold sm:text-2xl">
                                Sambutan Kepala Desa
                                <span class="text-primary">
                                    {{ $villageProfile->village }}
                                </span>
                            </h2>
                        </div>

                        {{-- Isi Sambutan --}}
                        <div class="space-y-4 text-justify">
                            <p class="text-gray-700 text-sm leading-relaxed sm:text-base">
                                <span class="float-left mr-2 mt-1 text-5xl font-extrabold leading-none text-primary">
                                    W
                                </span>
                                ebsite ini hadir sebagai wujud transformasi Desa
                                {{ $villageProfile->village }} menjadi desa yang mampu
                                memanfaatkan teknologi informasi dan komunikasi melalui
                                sistem digital yang terintegrasi.
                            </p>
                            <x-ui.texts.paragraph
                                content="Keterbukaan informasi publik, peningkatan kualitas
                                pelayanan publik, serta pengembangan kegiatan
                                perekonomian desa menjadi bagian penting dalam
                                mewujudkan desa yang maju, mandiri, dan berdaya saing." />
                            <x-ui.texts.paragraph
                                content="Kami berharap pemanfaatan teknologi ini dapat mendukung
                                terwujudnya desa wisata yang berkelanjutan, adaptif
                                terhadap perubahan iklim, serta mampu memberikan
                                pelayanan terbaik bagi seluruh masyarakat." />
                        </div>
                    </div>
                </div>
            </section>
        </x-layouts.container>

        {{-- Bagian Peta Desa --}}
        <x-layouts.container>
            <section class="space-y-5">
                {{-- Header --}}
                <div class="flex flex-col items-center gap-2 text-center">
                    <x-ui.texts.subtitle class="uppercase" content="Peta Desa" />
                    <x-ui.texts.paragraph
                        content="Menampilkan peta dan titik lokasi penting Desa {{ $villageProfile->village }}." />
                </div>

                {{-- Peta --}}
                <x-ui.cards.card class="p-2 hover:translate-y-0">
                    <div class="h-80 overflow-hidden rounded-xl sm:h-96">
                        <iframe src="{{ $villageProfile->maps }}" title="Peta Desa {{ $villageProfile->village }}"
                            class="size-full border-0" loading="lazy" allowfullscreen
                            referrerpolicy="strict-origin-when-cross-origin"></iframe>
                    </div>
                </x-ui.cards.card>
            </section>
        </x-layouts.container>

        {{-- Bagian Struktur Organisasi dan Tata Kerja --}}
        <x-layouts.container>
            <section class="space-y-5">
                {{-- Header --}}
                <div class="flex flex-col items-center gap-2 text-center">
                    <x-ui.texts.subtitle class="uppercase" content="SOTK" />
                    <x-ui.texts.paragraph
                        content="Struktur Organisasi dan Tata Kerja Desa {{ $villageProfile->village }}." />
                </div>

                {{-- Daftar Perangkat Desa --}}
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($villageOfficials as $villageOfficial)
                        <x-ui.cards.village-official-card :village-official="$villageOfficial" />
                    @endforeach
                </div>

                {{-- Selengkapnya --}}
                <div class="flex justify-center pt-2">
                    <a href="{{ route('about') }}#sotk"
                        class="group inline-flex items-center gap-2 text-sm font-semibold uppercase text-primary transition-colors hover:text-primary/70 sm:text-base">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="size-5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                        Lihat struktur lebih lengkap
                        <span class="transition-transform group-hover:translate-x-1">→</span>
                    </a>
                </div>
            </section>
        </x-layouts.container>

        {{-- Bagian Infografis Penduduk --}}
        <x-layouts.container>
            <section class="space-y-5">
                {{-- Header --}}
                <div class="flex flex-col gap-2">
                    <x-ui.texts.subtitle class="uppercase" content="Infografis Penduduk" />
                    <x-ui.texts.paragraph
                        content="Sistem digital yang berfungsi mempermudah pengelolaan data dan informasi terkait kependudukan serta pendayagunaannya untuk pelayanan publik yang efektif dan efisien." />
                </div>

                {{-- Statistik Penduduk --}}
                <div class="grid gap-3 sm:grid-cols-2 sm:gap-4">
                    @php
                        $residentStatistics = [
                            [
                                'label' => 'Total Penduduk',
                                'value' => $totalResidents,
                            ],
                            [
                                'label' => 'Laki-Laki',
                                'value' => $totalMaleResidents,
                            ],
                            [
                                'label' => 'Kepala Keluarga',
                                'value' => $totalHeadOfFamily,
                            ],
                            [
                                'label' => 'Perempuan',
                                'value' => $totalFemaleResidents,
                            ],
                        ];
                    @endphp
                    @foreach ($residentStatistics as $statistic)
                        <x-ui.cards.card class="grid grid-cols-[40%_60%] min-h-14">
                            <span
                                class="flex items-center justify-center bg-primary text-2xl font-bold tabular-nums text-white sm:text-3xl">
                                {{ number_format($statistic['value'], 0, ',', '.') }}
                            </span>
                            <h3
                                class="flex items-center justify-center text-center text-sm font-semibold text-gray-700 sm:text-base">
                                {{ $statistic['label'] }}
                            </h3>
                        </x-ui.cards.card>
                    @endforeach
                </div>

                {{-- Selengkapnya --}}
                <div class="flex justify-center pt-2">
                    <a href="{{ route('infographic.resident') }}"
                        class="group inline-flex items-center gap-2 text-sm font-semibold uppercase text-primary transition-colors hover:text-primary/70 sm:text-base">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="size-5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                        Lihat infografis lebih lengkap
                        <span class="transition-transform group-hover:translate-x-1">→</span>
                    </a>
                </div>
            </section>
        </x-layouts.container>

        {{-- Bagian Postingan --}}
        <x-layouts.container>
            <section class="space-y-5">
                {{-- Header --}}
                <div class="flex flex-col items-center gap-2 text-center">
                    <x-ui.texts.subtitle class="uppercase" content="Postingan" />
                    <x-ui.texts.paragraph
                        content="Menyajikan informasi terbaru tentang peristiwa, berita terkini, dan artikel jurnalistik dari Desa {{ $villageProfile->village }}." />
                </div>

                {{-- Daftar Postingan --}}
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @forelse ($posts as $post)
                        <x-ui.cards.post-card :post="$post" class="h-full" />
                    @empty
                        <x-ui.alerts.empty-state title="Belum ada postingan" message="Postingan desa belum tersedia."
                            class="col-span-full" />
                    @endforelse
                </div>

                {{-- Selengkapnya --}}
                <div class="flex justify-center pt-2">
                    <a href="{{ route('post.index') }}"
                        class="group inline-flex items-center gap-2 text-sm font-semibold uppercase text-primary transition-colors hover:text-primary/70 sm:text-base">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="size-5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                        Lihat postingan lebih lengkap
                        <span class="transition-transform group-hover:translate-x-1">→</span>
                    </a>
                </div>
            </section>
        </x-layouts.container>
    </div>

</x-layouts.public>
