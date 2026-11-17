@props(['title' => 'Dashboard'])

<header
    class="sticky top-0 z-30 flex h-16 items-center justify-between px-4 sm:px-6 lg:px-8 border-b border-gray-200 bg-white/85 backdrop-blur">
    {{-- Header Kiri --}}
    <div class="flex min-w-0 items-center gap-2">
        <button type="button" @click="sidebarOpen = true"
            class="rounded-lg p-2 text-gray-600 transition hover:bg-gray-100 lg:hidden" aria-label="Buka navigasi"
            aria-controls="admin-sidebar">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
        </button>
        <div class="min-w-0">
            <h1 class="truncate text-sm font-semibold text-gray-950">
                {{ $title }}
            </h1>
            <p class="hidden text-xs text-gray-600 sm:block">
                Sistem Informasi Desa Kali Selatan
            </p>
        </div>
    </div>

    {{-- Header Kanan --}}
    <div class="flex items-center gap-1 sm:gap-2">
        {{-- Notifikasi --}}
        <button type="button" class="relative rounded-lg p-2 text-gray-600 transition hover:bg-gray-100"
            aria-label="Notifikasi">
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
                <path d="M10 21h4" />
            </svg>
            <span class="absolute right-2 top-2 size-2 rounded-full bg-red-500 ring-2 ring-white"></span>
        </button>

        {{-- Border --}}
        <div class="h-7 w-px bg-gray-200"></div>

        {{-- User Profile --}}
        <div class="relative">
            <button type="button" @click="userMenuOpen = !userMenuOpen" :aria-expanded="userMenuOpen"
                class="flex items-center gap-2 rounded-lg p-1.5 transition hover:bg-gray-100 sm:gap-3">
                <div
                    class="flex size-9 shrink-0 items-center justify-center rounded-full bg-red-100 text-sm font-semibold text-primary">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="hidden text-left sm:block">
                    <p class="text-xs font-semibold text-gray-900">
                        {{ Str::limit(auth()->user()->name, 12) }}
                    </p>
                    <p class="text-[11px] text-gray-600">
                        {{ auth()->user()->role }}
                    </p>
                </div>
                <svg class="hidden size-4 text-gray-500 sm:block" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2">
                    <path d="m6 9 6 6 6-6" />
                </svg>
            </button>

            {{-- Profile Dropdown --}}
            <div x-cloak x-show="userMenuOpen" x-transition.origin.top.right @click.outside="userMenuOpen = false"
                class="absolute right-0 mt-3 w-56 overflow-hidden rounded-xl border border-gray-200 bg-white py-2 shadow-lg">
                <div class="border-b border-gray-100 px-4 py-3">
                    <p class="truncate text-md font-semibold text-gray-900">
                        {{ auth()->user()->name ?? 'Administrator' }}
                    </p>
                    <p class="truncate text-xs text-gray-600">
                        {{ auth()->user()->email ?? '' }}
                    </p>
                </div>
                <a href="{{ route('home') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                    Beranda
                </a>
                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                    Profil Saya
                </a>
                <div class="my-1 border-t border-gray-100"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                        class="w-full px-4 py-2.5 text-left text-sm font-medium text-red-600 hover:bg-red-50">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
