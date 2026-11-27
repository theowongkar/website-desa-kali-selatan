<nav class="sticky top-0 z-30 bg-primary/95 shadow-xl" x-data="{ open: false }" x-cloak>
    <div aria-label="Navigasi utama" class="container mx-auto py-2 px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between">
            {{-- Logo dan Identitas Desa --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2"
                aria-label="Beranda Desa {{ $villageProfile->village }}">
                <img src="{{ $villageProfile->logo_path
                    ? asset('storage/' . $villageProfile->logo_path)
                    : asset('assets/images/minahasa-logo.png') }}"
                    alt="Logo Desa {{ $villageProfile->village }}" class="size-10 object-contain">
                <div class="flex flex-col">
                    <span class="truncate text-sm font-bold tracking-tight leading-tight text-white sm:text-md">
                        Desa {{ $villageProfile->village }}
                    </span>
                    <span class="text-xs text-gray-100">
                        Kabupaten {{ $villageProfile->regency }}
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
                    @php
                        $menus = [
                            [
                                'label' => 'Beranda',
                                'route' => 'home',
                                'active' => ['home'],
                            ],
                            [
                                'label' => 'Profil Desa',
                                'route' => 'about',
                                'active' => ['about'],
                            ],
                            [
                                'label' => 'Infografis',
                                'route' => 'infographic.resident',
                                'active' => ['infographic.*'],
                            ],
                            [
                                'label' => 'Postingan',
                                'route' => 'post.index',
                                'active' => ['post.*'],
                            ],
                        ];
                    @endphp

                    @foreach ($menus as $menu)
                        @php
                            $active = Route::is(...$menu['active']);
                        @endphp

                        <li @click="open = false">
                            <a href="{{ route($menu['route']) }}" @class([
                                'group relative block py-1 text-sm font-medium transition-colors duration-200',
                                'text-primary lg:text-white' => $active,
                                'text-black hover:text-primary lg:text-white lg:hover:text-white' => !$active,
                            ])
                                @if ($active) aria-current="page" @endif>
                                {{ $menu['label'] }}
                                <span @class([
                                    'hidden lg:block absolute inset-x-0 -bottom-0.5 h-0.5 rounded-full bg-accent transition-transform duration-300',
                                    'scale-x-100' => $active,
                                    'scale-x-0 group-hover:scale-x-80' => !$active,
                                ])></span>
                            </a>
                        </li>
                    @endforeach

                    <li @click="open = false">
                        @auth
                            <a href="{{ route('dashboard') }}"
                                class="flex items-center justify-center rounded-full bg-accent px-4 py-1 text-sm font-bold text-secondary transition hover:bg-secondary hover:text-accent">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                                class="flex items-center justify-center rounded-full bg-accent px-4 py-1 text-sm font-bold text-secondary transition hover:bg-secondary hover:text-accent">
                                Login
                            </a>
                        @endauth
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>
