<footer class="relative z-50 mt-auto border-t border-gray-200 bg-white/90">
    <div class="flex flex-col gap-1 px-4 py-2 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
        {{-- Copyright --}}
        <div class="flex flex-wrap items-center gap-2 text-xs text-gray-500">
            <span class="font-medium text-gray-700">
                &copy; {{ date('Y') }} Desa Kali Selatan
            </span>

            <span class="hidden text-gray-300 sm:inline">|</span>

            <span>Seluruh hak cipta dilindungi.</span>
        </div>

        {{-- Informasi Sistem --}}
        <div class="flex flex-wrap items-center gap-2 text-xs text-gray-500">
            <x-ui.texts.current-time format="d/m/Y, H:i:s" class="text-xs text-gray-800" />
            <span class="hidden text-gray-300 sm:inline">|</span>
            <div class="flex items-center gap-1.5">
                <span class="relative flex h-2 w-2">
                    <span
                        class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-50"></span>
                    <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-500"></span>
                </span>
                <span>Sistem Aktif</span>
            </div>
        </div>

    </div>
</footer>
