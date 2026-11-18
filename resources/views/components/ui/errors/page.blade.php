@props(['code', 'title', 'message', 'actionLabel' => 'Kembali ke Beranda', 'actionUrl' => '/'])

{{-- Error Information --}}
<x-layouts.error>

    <div class="relative mb-8 w-fit">
        <div class="absolute -right-5 -top-5 size-16 rounded-full bg-primary/10"></div>
        <span
            class="relative block border-b-4 border-l-4 border-primary/40 px-5 pb-3 pl-4 text-8xl font-extrabold leading-none tracking-tight text-primary sm:text-9xl">
            {{ $code }}
        </span>
        <span class="absolute -left-2 top-0 h-12 w-1 rounded-full bg-primary"></span>
    </div>

    <h1 class="mb-1 text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">
        {{ $title }}
    </h1>
    <p class="max-w-md text-sm text-gray-500">
        {{ $message }}
    </p>
    <div class="mt-8">
        <a href="{{ $actionUrl }}"
            class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-primary text-white text-sm font-semibold rounded-lg transition hover:bg-accent">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            {{ $actionLabel }}
        </a>
    </div>

</x-layouts.error>
