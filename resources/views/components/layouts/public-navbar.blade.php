<nav class="sticky top-0 z-30 bg-primary/95 shadow-xl" x-data="{ open: false }" x-cloak>
    <div aria-label="Navigasi utama" class="container mx-auto py-2 px-8 sm:px-12 lg:px-14">
        <div class="flex items-center justify-between">
            {{-- Logo dan Identitas Desa --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2" aria-label="Beranda Desa Kali Selatan">
                <img src="{{ asset('assets/images/minahasa-logo.png') }}" alt="Logo Desa Kali Selatan"
                    class="size-10 object-contain">
                <div class="flex flex-col">
                    <span class="truncate text-sm font-bold tracking-tight leading-tight text-white sm:text-md">
                        Desa Kali Selatan
                    </span>
                    <span class="text-xs text-gray-200">
                        Kabupaten Minahasa
                    </span>
                </div>
            </a>

            {{-- Tombol Hamburger: Mobile --}}
            <button type="button" @click="open = !open" :aria-expanded="open.toString()" aria-controls="main-menu"
                :aria-label="open ? 'Tutup menu navigasi' : 'Buka menu navigasi'"
                class="inline-flex size-10 shrink-0 items-center justify-center
                           rounded-lg text-white transition focus:outline-none focus:ring-2 focus:ring-red-600 lg:hidden">
                <svg x-show="!open" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke-width="1.5" stroke="currentColor" class="size-6" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
                <svg x-cloak x-show="open" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke-width="1.5" stroke="currentColor" class="size-6" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>

            {{-- Menu Navigasi --}}
            <div id="main-menu" :class="open ? 'block' : 'hidden'"
                class="absolute left-0 right-0 top-full px-4 py-4 bg-white shadow-lg
                        lg:static lg:block lg:border-0 lg:bg-transparent
                        lg:p-0 lg:shadow-none">
                <ul class="flex flex-col gap-4 lg:flex-row lg:items-center">
                    <li @click="open = false">
                        <a href="{{ route('home') }}"
                            class="block
                                  font-medium text-black text-sm lg:text-gray-50
                                  lg:bg-transparent lg:hover:opacity-80 transition duration-200 {{ Route::is('home') ? 'animate-pulse' : 'border-transparent lg:text-gray-50' }}">
                            Beranda
                        </a>
                    </li>
                    <li @click="open = false">
                        <a href="{{ route('about') }}"
                            class="block
                                  font-medium text-black text-sm lg:text-gray-50
                                  lg:bg-transparent lg:hover:opacity-80 transition duration-200 {{ Route::is('about') ? 'animate-pulse' : 'border-transparent lg:text-gray-50' }}">
                            Profil Desa
                        </a>
                    </li>
                    <li @click="open = false">
                        <a href="{{ route('infographic.resident') }}"
                            class="block
                                  font-medium text-black text-sm lg:text-gray-50
                                  lg:bg-transparent lg:hover:opacity-80 transition duration-200 {{ Route::is('infographic.*') ? 'animate-pulse' : 'border-transparent lg:text-gray-50' }}">
                            Infografis
                        </a>
                    </li>
                    <li @click="open = false">
                        <a href="{{ route('post.index') }}"
                            class="block
                                  font-medium text-black text-sm lg:text-gray-50
                                  lg:bg-transparent lg:hover:opacity-80 transition duration-200 {{ Route::is('post.*') ? 'animate-pulse' : 'border-transparent lg:text-gray-50' }}">
                            Postingan
                        </a>
                    </li>
                    <li @click="open = false">
                        <a href="{{ route('login') }}"
                            class="flex items-center justify-center rounded-full
                                  bg-accent px-4 py-1 font-bold text-sm
                                  text-secondary transition hover:bg-secondary hover:text-accent">
                            Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>
