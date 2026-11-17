@props([
    'badge' => null,
    'title',
    'description' => null,
])

<header class="group relative isolate overflow-hidden bg-gradient-to-br from-[#7f1717] via-[#B22222] to-[#941f1f]">
    {{-- Dekorasi Background --}}
    <div class="pointer-events-none absolute inset-0 -z-10 overflow-hidden opacity-10">
        <div
            class="absolute -right-20 -top-32 size-96 rounded-full border-30 border-white transition-transform duration-200 group-hover:scale-110">
        </div>
        <div
            class="absolute -bottom-48 -left-20 size-96 rounded-full border-30 border-white transition-transform duration-200 group-hover:scale-110">
        </div>
        <div class="absolute right-1/3 top-1/2 size-48 -translate-y-1/2 rounded-full bg-white/10 blur-3xl"></div>
    </div>

    {{-- Konten Header --}}
    <x-layouts.container>
        <div class="space-y-2">
            @if ($badge)
                <x-ui.badges.badge class="gap-2" variant="transparent">
                    <span class="size-2 rounded-full bg-emerald-300"></span>
                    {{ $badge }}
                </x-ui.badges.badge>
            @endif
            <x-ui.texts.title variant="inverse" :content="$title" />
            @if ($description)
                <x-ui.texts.paragraph class="text-red-50" :content="$description" />
            @endif
        </div>
    </x-layouts.container>
</header>
