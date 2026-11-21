@props([
    'type' => 'error',
    'title' => null,
    'duration' => null,
])

@php
    $styles = [
        'error' => [
            'container' => 'border-red-200 bg-red-50',
            'icon' => 'text-red-600',
            'title' => 'text-red-800',
            'message' => 'text-red-700',
        ],
        'success' => [
            'container' => 'border-green-200 bg-green-50',
            'icon' => 'text-green-600',
            'title' => 'text-green-800',
            'message' => 'text-green-700',
        ],
        'warning' => [
            'container' => 'border-amber-200 bg-amber-50',
            'icon' => 'text-amber-600',
            'title' => 'text-amber-800',
            'message' => 'text-amber-700',
        ],
        'info' => [
            'container' => 'border-blue-200 bg-blue-50',
            'icon' => 'text-blue-600',
            'title' => 'text-blue-800',
            'message' => 'text-blue-700',
        ],
    ];

    $durations = [
        'success' => 3000,
        'info' => 5000,
        'warning' => 7000,
        'error' => 0,
    ];

    $style = $styles[$type] ?? $styles['error'];

    $duration = $duration ?? ($durations[$type] ?? 0);
    $duration = max(0, (int) $duration);
@endphp

<div x-data="{ show: true }" x-show="show"
    @if ($duration > 0) x-init="setTimeout(() => show = false, {{ $duration }})" @endif
    x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 -translate-y-2"
    {{ $attributes->class(['rounded-xl border p-4', $style['container']]) }}>
    <div class="flex items-start gap-3">
        {{-- Icon --}}
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
            class="size-6 shrink-0 {{ $style['icon'] }}">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
        </svg>

        {{-- Konten --}}
        <div class="min-w-0 flex-1">
            @if ($title)
                <p class="text-sm font-semibold {{ $style['title'] }}">
                    {{ $title }}
                </p>
            @endif
            <div class="mt-1 text-xs {{ $style['message'] }}">
                {{ $slot }}
            </div>
        </div>

        {{-- Tombol Close --}}
        <button type="button" @click="show = false"
            class="shrink-0 {{ $style['icon'] }} transition-opacity hover:opacity-60" aria-label="Tutup notifikasi">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                stroke="currentColor" class="size-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" />
            </svg>
        </button>
    </div>
</div>
