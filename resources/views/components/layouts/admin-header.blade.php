@props(['title' => 'Dashboard'])

<header
    class="sticky top-0 z-50 flex h-16 items-center justify-between px-5 border-b border-gray-200 bg-white/90 backdrop-blur">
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
                Sistem Informasi Desa {{ $villageProfile->village }}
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
        <x-ui.modals.dropdown title="{{ auth()->user()->name }}" subtitle="{{ auth()->user()->email }}" align="right"
            width="w-60">
            <x-slot:trigger>
                <button type="button"
                    class="flex items-center gap-2 rounded-lg p-1.5 cursor-pointer transition hover:bg-gray-100 sm:gap-3">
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
            </x-slot:trigger>
            <div>
                <a href="{{ route('home') }}"
                    class="block rounded-lg px-4 py-2 text-sm text-gray-700 transition hover:bg-gray-50">
                    Beranda
                </a>
                <a href="{{ route('profile.edit') }}"
                    class="block rounded-lg px-4 py-2 text-sm text-gray-700 transition hover:bg-gray-50">
                    Profil Saya
                </a>
            </div>
            <div class="border-t border-gray-100">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                        class="w-full px-4 py-3 text-left text-sm font-medium text-red-600 cursor-pointer transition hover:bg-red-50">
                        Keluar
                    </button>
                </form>
            </div>
        </x-ui.modals.dropdown>
    </div>
</header>
