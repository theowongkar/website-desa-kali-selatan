<x-layouts.public>

    {{-- Judul Halaman --}}
    <x-slot name="title">{{ $title }}</x-slot>

    {{-- Halaman Profil Desa --}}
    <div class="min-h-screen bg-slate-50">
        {{-- Hero --}}
        <x-layouts.hero badge="Profil Desa" title="Profil Desa" :description="'Mengenal lebih dekat sejarah, visi, misi, serta struktur pemerintahan Desa ' .
            $villageProfile->village .
            '.'" />

        {{-- Bagian Visi dan Misi --}}
        <x-layouts.container>
            <section>
                <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
                    <x-ui.cards.card class="p-5">
                        <x-ui.texts.subtitle class="mb-3 text-center uppercase" content="Visi" />
                        <x-ui.texts.paragraph class="text-center" content="{!! $villageProfile->vision !!}" />
                    </x-ui.cards.card>
                    <x-ui.cards.card class="p-5">
                        <x-ui.texts.subtitle class="mb-3 text-center uppercase" content="Misi" />
                        <x-ui.texts.paragraph content="{!! $villageProfile->mission !!}" />
                    </x-ui.cards.card>
                </div>
            </section>
        </x-layouts.container>

        {{-- Bagian Sejarah Desa --}}
        <x-layouts.container>
            <section>
                {{-- Section Heading --}}
                <div class="mb-5">
                    <x-ui.texts.eyebrow content="Profil Wilayah" />
                    <x-ui.texts.subtitle content="Deskripsi & Sejarah Desa" />
                    <x-ui.texts.paragraph
                        content="Mengenal sejarah dan perkembangan Desa {{ $villageProfile->village }}." />
                </div>

                {{-- Isi Konten --}}
                <div class="grid grid-cols-1 gap-6 md:grid-cols-5 md:gap-8">
                    {{-- Foto Desa --}}
                    <div class="md:col-span-3">
                        <div class="h-72 w-full overflow-hidden rounded-xl shadow-sm sm:h-96">
                            <img src="{{ $villageProfile->photo_path
                                ? asset('storage/' . $villageProfile->photo_path)
                                : asset('assets/images/profile-placeholder.jpg') }}"
                                alt="Foto {{ $villageProfile->village }}"
                                class="size-full object-cover object-center transition duration-500 hover:scale-105">
                        </div>
                    </div>

                    {{-- Deskripsi dan Sejarah Desa --}}
                    <div class="md:col-span-2">
                        <div
                            class="h-full max-h-96 overflow-y-auto rounded-xl border-l-4 border-primary bg-primary/4 p-5">
                            <x-ui.texts.article-title content="Deksripsi:" />
                            <x-ui.texts.paragraph content="{!! $villageProfile->description !!}" />
                            <x-ui.texts.article-title class="mt-8" content="Sejarah:" />
                            <x-ui.texts.paragraph content="{!! $villageProfile->history !!}" />
                        </div>
                    </div>
                </div>
            </section>
        </x-layouts.container>

        {{-- Bagian Struktur Organisasi --}}
        <x-layouts.container id="sotk">
            <section>
                {{-- Section Heading --}}
                <div class="mb-5 text-center">
                    <x-ui.texts.eyebrow content="Pemerintahan Desa" />
                    <x-ui.texts.subtitle content="Struktur Organisasi dan Tata Kerja" />
                    <x-ui.texts.paragraph
                        content="Susunan perangkat pemerintahan Desa {{ $villageProfile->village }}." />
                </div>

                {{-- Struktur Organisasi --}}
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($villageOfficials as $villageOfficial)
                        <x-ui.cards.village-official-card :village-official="$villageOfficial" />
                    @endforeach
                </div>
            </section>
        </x-layouts.container>

        {{-- Bagian Informasi Lainnya --}}
        <x-layouts.container>
            <section>
                {{-- Section Heading --}}
                <div class="mb-5">
                    <x-ui.texts.eyebrow content="Informasi" />
                    <x-ui.texts.subtitle content="Informasi Lainnya" />
                    <x-ui.texts.paragraph
                        content="Informasi alamat, kontak, lokasi, dan media sosial resmi pemerintah desa." />
                </div>

                {{-- Informasi Kantor Desa --}}
                <div class="grid grid-cols-1 gap-5 lg:grid-cols-3">
                    <x-ui.cards.card class="relative p-5 sm:p-7 lg:col-span-2">
                        <div class="absolute right-0 top-0 h-1 w-full bg-gradient bg-primary">
                        </div>
                        <div
                            class="pointer-events-none absolute -bottom-10 -right-10 size-36 rounded-full bg-secondary/5">
                        </div>
                        <div
                            class="pointer-events-none absolute -bottom-4 -right-4 size-24 rounded-full border border-secondary/10">
                        </div>
                        <div class="flex items-start gap-4">
                            <div
                                class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                                </svg>
                            </div>
                            <div>
                                <x-ui.texts.article-title content="Kantor Pemerintah Desa" />
                                <x-ui.texts.description
                                    content="Informasi alamat dan kontak resmi pemerintahan desa." />
                            </div>
                        </div>

                        @php
                            $officeInformations = [
                                [
                                    'label' => 'Kode Desa',
                                    'value' => $villageProfile->code,
                                    'icon' => 'code',
                                ],
                                [
                                    'label' => 'Alamat',
                                    'value' => implode(
                                        ', ',
                                        array_filter([
                                            $villageProfile->address,
                                            $villageProfile->village,
                                            $villageProfile->district,
                                            $villageProfile->regency,
                                            $villageProfile->province,
                                            $villageProfile->postal_code,
                                        ]),
                                    ),
                                    'icon' => 'map-pin',
                                ],
                                [
                                    'label' => 'Telepon',
                                    'value' => $villageProfile->phone,
                                    'icon' => 'phone',
                                    'href' => $villageProfile->phone ? 'tel:' . $villageProfile->phone : null,
                                ],
                                [
                                    'label' => 'Email',
                                    'value' => $villageProfile->email,
                                    'icon' => 'mail',
                                    'href' => $villageProfile->email ? 'mailto:' . $villageProfile->email : null,
                                ],
                            ];
                        @endphp

                        {{-- Informasi Kantor --}}
                        <div class="relative mt-6 space-y-5">
                            @foreach ($officeInformations as $information)
                                <div class="flex items-start gap-3">
                                    {{-- Icon --}}
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="size-5 shrink-0 text-primary">

                                        @switch($information['icon'])
                                            @case('code')
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M14.25 9.75 16.5 12l-2.25 2.25m-4.5 0L7.5 12l2.25-2.25M6 20.25h12A2.25 2.25 0 0 0 20.25 18V6A2.25 2.25 0 0 0 18 3.75H6A2.25 2.25 0 0 0 3.75 6v12A2.25 2.25 0 0 0 6 20.25Z" />
                                            @break

                                            @case('map-pin')
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                            @break

                                            @case('phone')
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                            @break

                                            @case('mail')
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                            @break
                                        @endswitch
                                    </svg>

                                    {{-- Information --}}
                                    <div class="min-w-0">
                                        <p class="text-xs font-semibold uppercase tracking-wider">
                                            {{ $information['label'] }}
                                        </p>

                                        @if (!empty($information['href']))
                                            <a href="{{ $information['href'] }}"
                                                class="inline-block text-gray-600 text-xs leading-tight break-all transition sm:text-sm hover:text-primary">
                                                {{ $information['value'] }}
                                            </a>
                                        @else
                                            <x-ui.texts.description :content="$information['value'] ?: '-'" class="mt-1" />
                                        @endif
                                    </div>
                                </div>
                            @endforeach

                            {{-- Website --}}
                            <div>
                                <a href="{{ $villageProfile->website }}" target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center gap-2 rounded-lg bg-accent px-4 py-2 text-sm font-semibold transition duration-200 hover:bg-primary hover:text-white">
                                    Kunjungi Website

                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="size-4">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M13.5 6H19.5V12M19.5 6 10.5 15M19.5 13.5V18A1.5 1.5 0 0 1 18 19.5H6A1.5 1.5 0 0 1 4.5 18V6A1.5 1.5 0 0 1 6 4.5H10.5" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </x-ui.cards.card>

                    {{-- Lokasi Kantor Desa --}}
                    <x-ui.cards.card class="relative">
                        <div class="relative h-80 w-full overflow-hidden sm:h-96 lg:h-full">
                            <iframe src="{{ $villageProfile->maps }}"
                                title="Lokasi Kantor Desa {{ $villageProfile->village }}"
                                class="absolute inset-0 size-full border-0" loading="lazy" allowfullscreen
                                referrerpolicy="strict-origin-when-cross-origin">
                            </iframe>
                        </div>
                    </x-ui.cards.card>
                </div>

                {{-- Media Sosial --}}
                <x-ui.cards.card class="mt-5 p-5 sm:p-7">
                    {{-- Header Media Sosial --}}
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <x-ui.texts.article-title content="Media Sosial Desa" />
                            <x-ui.texts.description
                                content="Ikuti media sosial resmi desa untuk mendapatkan informasi terbaru." />
                        </div>
                        <x-ui.badges.badge variant="danger">
                            Official Social Media
                        </x-ui.badges.badge>
                    </div>

                    {{-- Daftar Media Sosial --}}
                    @php
                        $socialMedia = [
                            [
                                'name' => 'YouTube',
                                'url' => $villageProfile->youtube,
                                'description' => 'Video & informasi',
                                'icon' => 'youtube',
                                'iconBg' => 'bg-red-50',
                                'iconColor' => 'text-red-600',
                            ],
                            [
                                'name' => 'TikTok',
                                'url' => $villageProfile->tiktok,
                                'description' => 'Video terbaru',
                                'icon' => 'tiktok',
                                'iconBg' => 'bg-slate-100',
                                'iconColor' => 'text-slate-800',
                            ],
                            [
                                'name' => 'Instagram',
                                'url' => $villageProfile->instagram,
                                'description' => 'Foto & kegiatan',
                                'icon' => 'instagram',
                                'iconBg' => 'bg-pink-50',
                                'iconColor' => 'text-pink-600',
                            ],
                            [
                                'name' => 'Facebook',
                                'url' => $villageProfile->facebook,
                                'description' => 'Berita & informasi',
                                'icon' => 'facebook',
                                'iconBg' => 'bg-blue-50',
                                'iconColor' => 'text-blue-600',
                            ],
                        ];

                        $socialMedia = array_filter($socialMedia, fn($social) => !empty($social['url']));
                    @endphp

                    {{-- Social Media --}}
                    <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4">
                        @foreach ($socialMedia as $social)
                            <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer"
                                class="group flex items-center gap-3 rounded-xl border border-gray-200 p-3 transition hover:border-primary/30 hover:bg-primary/5 sm:p-4">

                                {{-- Icon --}}
                                <div
                                    class="flex size-10 shrink-0 items-center justify-center rounded-lg {{ $social['iconBg'] }} {{ $social['iconColor'] }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="size-4 lg:size-5">

                                        @switch($social['icon'])
                                            @case('youtube')
                                                <path fill="currentColor" stroke="none"
                                                    d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2C0 8.1 0 12 0 12s0 3.9.5 5.8a3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1C24 15.9 24 12 24 12s0-3.9-.5-5.8ZM9.6 15.6V8.4l6.2 3.6-6.2 3.6Z" />
                                            @break

                                            @case('tiktok')
                                                <path fill="currentColor" stroke="none"
                                                    d="M19.6 6.3a6.2 6.2 0 0 1-3.8-1.3v8.2a6.1 6.1 0 1 1-6.1-6.1c.4 0 .8 0 1.2.1v3.4a2.7 2.7 0 1 0 1.9 2.6V0h3.3c.3 2.4 1.8 4.3 4.2 4.8v1.5Z" />
                                            @break

                                            @case('instagram')
                                                <rect width="18" height="18" x="3" y="3" rx="5" />
                                                <circle cx="12" cy="12" r="4" />
                                                <path stroke-linecap="round" d="M17.5 6.5h.01" />
                                            @break

                                            @case('facebook')
                                                <path fill="currentColor" stroke="none"
                                                    d="M13.5 21v-8.2h2.8l.4-3.2h-3.2v-2c0-.9.3-1.5 1.6-1.5h1.7V3.2c-.3 0-1.3-.2-2.5-.2-2.5 0-4.2 1.5-4.2 4.4v2.2H7.3v3.2h2.8V21h3.4Z" />
                                            @break
                                        @endswitch
                                    </svg>
                                </div>

                                {{-- Information --}}
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold text-gray-800 lg:text-sm">
                                        {{ $social['name'] }}
                                    </p>
                                    <x-ui.texts.description :content="$social['description']" />
                                </div>
                            </a>
                        @endforeach
                    </div>
                </x-ui.cards.card>
            </section>
        </x-layouts.container>
    </div>

</x-layouts.public>
