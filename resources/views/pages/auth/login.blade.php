<x-layouts.public>

    {{-- Judul Halaman --}}
    <x-slot name="title">{{ $title }}</x-slot>

    {{-- Halaman Login --}}
    <section
        class="relative flex min-h-screen items-center justify-center overflow-hidden bg-slate-50 px-8 py-8 sm:px-12 lg:px-14">
        {{-- Login Container --}}
        <x-ui.cards.card class="relative grid w-full max-w-5xl grid-cols-1 lg:grid-cols-2">
            {{-- Bagian Branding --}}
            <div class="relative hidden flex-col justify-between overflow-hidden bg-secondary p-10 text-white lg:flex">
                {{-- Background Decoration --}}
                <div class="pointer-events-none absolute -right-20 -top-20 size-72 rounded-full border border-white/10">
                </div>
                <div class="pointer-events-none absolute -right-10 -top-10 size-52 rounded-full border border-white/10">
                </div>
                <div
                    class="pointer-events-none absolute -bottom-24 -left-20 size-80 rounded-full bg-primary/20 blur-2xl">
                </div>

                {{-- Logo dan Identitas --}}
                <div class="relative">
                    <div
                        class="mb-8 flex size-14 items-center justify-center rounded-2xl bg-white/10 ring-1 ring-white/20">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-8">
                            <path
                                d="M11.47 3.841a.75.75 0 0 1 1.06 0l8.69 8.69a.75.75 0 1 0 1.06-1.061l-8.689-8.69a2.25 2.25 0 0 0-3.182 0l-8.69 8.69a.75.75 0 1 0 1.061 1.06l8.69-8.689Z" />
                            <path
                                d="m12 5.432 8.159 8.159c.03.03.06.058.091.086v6.198c0 1.035-.84 1.875-1.875 1.875H15a.75.75 0 0 1-.75-.75v-4.5a.75.75 0 0 0-.75-.75h-3a.75.75 0 0 0-.75.75V21a.75.75 0 0 1-.75.75H5.625a1.875 1.875 0 0 1-1.875-1.875v-6.198a2.29 2.29 0 0 0 .091-.086L12 5.432Z" />
                        </svg>
                    </div>
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-gray-200">
                        Sistem Informasi Desa
                    </p>
                    <h1 class="mt-4 text-4xl font-bold tracking-tight">
                        Desa {{ $villageProfile->village }}
                    </h1>
                    <p class="mt-5 max-w-sm text-sm leading-relaxed text-gray-300">
                        Perluas Jangkauan, Lakukan Percepatan Pelayanan Dengan smart system terintegrasi.
                    </p>
                </div>

                {{-- Informasi Footer --}}
                <div class="relative">
                    <div class="mb-5 h-px w-16 bg-accent"></div>
                    <p class="text-sm font-medium text-gray-50">
                        Pelayanan Publik Digital
                    </p>
                    <p class="mt-1 text-xs text-gray-300">
                        Mewujudkan tata kelola pemerintahan desa yang transparan dan terpercaya.
                    </p>
                </div>
            </div>

            {{-- Bagian Form Login --}}
            <div class="flex flex-col justify-center p-5 sm:p-10 lg:p-12">
                {{-- Header Form --}}
                <div class="mb-7">
                    {{-- Logo Mobile --}}
                    <div class="mb-8 flex items-center gap-3 lg:hidden">
                        <div class="flex size-11 items-center justify-center rounded-xl bg-primary/10 text-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="size-6">
                                <path
                                    d="M11.47 3.841a.75.75 0 0 1 1.06 0l8.69 8.69a.75.75 0 1 0 1.06-1.061l-8.689-8.69a2.25 2.25 0 0 0-3.182 0l-8.69 8.69a.75.75 0 1 0 1.061 1.06l8.69-8.689Z" />
                                <path
                                    d="m12 5.432 8.159 8.159c.03.03.06.058.091.086v6.198c0 1.035-.84 1.875-1.875 1.875H15a.75.75 0 0 1-.75-.75v-4.5a.75.75 0 0 0-.75-.75h-3a.75.75 0 0 0-.75.75V21a.75.75 0 0 1-.75.75H5.625a1.875 1.875 0 0 1-1.875-1.875v-6.198a2.29 2.29 0 0 0 .091-.086L12 5.432Z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-gray-900">
                                Desa {{ $villageProfile->village }}
                            </p>
                            <p class="text-xs text-gray-500">
                                Sistem Informasi Desa
                            </p>
                        </div>
                    </div>
                    <x-ui.texts.eyebrow content="Selamat Datang" />
                    <x-ui.texts.subtitle content="Masuk ke Akun Anda" />
                    <x-ui.texts.paragraph
                        content="Silakan masukkan email dan kata sandi untuk mengakses halaman administrasi desa." />
                </div>

                {{-- Form Login --}}
                <form action="{{ route('authenticate') }}" method="POST" class="space-y-4">
                    @csrf

                    {{-- Email --}}
                    <div class="relative">
                        <div class="pointer-events-none absolute left-0 top-9 flex items-center pl-3.5 text-gray-400">
                            {{-- Icon Email --}}
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="size-5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                            </svg>
                        </div>
                        <x-ui.forms.input name="email" label="Email" type="email" placeholder="nama@email.com"
                            autocomplete="email" required autofocus class="pl-11 focus:border-primary" />
                    </div>

                    {{-- Password --}}
                    <div class="relative">
                        <div class="pointer-events-none absolute left-0 top-9 flex items-center pl-3.5 text-gray-400">
                            {{-- Icon Password --}}
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="size-5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                            </svg>
                        </div>
                        <x-ui.forms.input name="password" label="Kata Sandi" type="password"
                            placeholder="Masukkan kata sandi" autocomplete="current-password" required
                            class="pl-11 focus:border-primary" />
                    </div>

                    {{-- Remember Me --}}
                    <div class="flex items-center justify-between gap-3">
                        <x-ui.forms.checkbox name="remember" label="Ingat saya" :checked="false" />

                        {{-- Lupa Password --}}
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                                class="text-sm font-semibold text-primary transition hover:text-primary/70">
                                Lupa kata sandi?
                            </a>
                        @endif
                    </div>

                    {{-- Tombol Login --}}
                    <x-ui.buttons.button type="submit" class="w-full">
                        Masuk ke Dashboard
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                            <path fill-rule="evenodd"
                                d="M12.97 3.97a.75.75 0 0 1 1.06 0l7.5 7.5a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 1 1-1.06-1.06l6.22-6.22H3a.75.75 0 0 1 0-1.5h16.19l-6.22-6.22a.75.75 0 0 1 0-1.06Z"
                                clip-rule="evenodd" />
                        </svg>
                    </x-ui.buttons.button>
                </form>

                {{-- Footer Form --}}
                <div class="mt-5 border-t border-gray-100 pt-4 text-center">
                    <a href="{{ route('home') }}"
                        class="inline-flex items-center gap-2 text-sm font-medium text-gray-500 transition hover:text-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-4">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                        </svg>
                        Kembali ke Halaman Utama
                    </a>
                    <p class="mt-4 text-xs text-gray-400">
                        &copy; {{ date('Y') }} Pemerintah Desa {{ $villageProfile->village }}.
                        Hak Cipta Dilindungi.
                    </p>
                </div>
            </div>
        </x-ui.cards.card>
    </section>

</x-layouts.public>
