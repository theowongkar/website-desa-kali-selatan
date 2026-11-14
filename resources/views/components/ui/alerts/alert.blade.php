@props([
    'type' => 'error',
    'title' => null,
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

    $style = $styles[$type] ?? $styles['error'];
@endphp

<div {{ $attributes->class(['rounded-xl border p-4', $style['container']]) }}>
    <div class="flex items-start gap-3">
        {{-- Icon --}}
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
            class="size-6 shrink-0 {{ $style['icon'] }}">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
        </svg>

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
    </div>
</div>
