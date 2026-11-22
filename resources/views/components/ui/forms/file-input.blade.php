@props([
    'name',
    'label' => null,
    'placeholder' => 'Klik untuk memilih file',
    'hint' => 'PNG, JPG, PDF (Maks. 2 MB)',
    'required' => false,
    'disabled' => false,
    'multiple' => false,
    'accept' => null,
])

@php
    $hasError = $errors->has($name);
    $inputId = $attributes->get('id', $name);
@endphp

<div class="space-y-1.5" x-data="{ fileName: '' }">

    {{-- Label --}}
    @if ($label)
        <label for="{{ $inputId }}" class="block text-sm font-medium text-gray-800">
            {{ $label }}

            @if ($required)
                <span class="text-red-600">*</span>
            @endif
        </label>
    @endif

    {{-- Upload Area --}}
    <label for="{{ $inputId }}"
        class="group relative flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed px-6 py-8 text-center transition
            {{ $hasError
                ? 'border-red-400 bg-red-50/50'
                : 'border-gray-300 bg-gray-50/70 hover:border-primary hover:bg-gray-50' }}
            {{ $disabled ? 'pointer-events-none cursor-not-allowed opacity-60' : '' }}">
        {{-- Upload Icon --}}
        <div
            class="mb-3 flex size-12 items-center justify-center rounded-xl bg-white text-gray-500 shadow-sm ring-1 ring-gray-200 transition hover:text-primary">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
            </svg>
        </div>

        {{-- Upload Text --}}
        <p class="text-sm font-semibold text-gray-800">
            {{ $placeholder }}
        </p>

        <p class="mt-1 text-xs text-gray-500">
            atau drag and drop file di sini
        </p>

        <p class="mt-2 text-xs text-gray-400">
            {{ $hint }}
        </p>

        {{-- Selected File --}}
        <div x-cloak x-show="fileName"
            class="mt-4 flex max-w-full items-center gap-2 rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs text-gray-700 shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="size-4 shrink-0 text-primary" fill="none"
                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>

            <span class="truncate" x-text="fileName"></span>
        </div>

        {{-- File Input --}}
        <input id="{{ $inputId }}" type="file" name="{{ $name }}{{ $multiple ? '[]' : '' }}"
            class="sr-only" @change="fileName = Array.from($event.target.files).map(file => file.name).join(', ')"
            @required($required) @disabled($disabled) @if ($multiple)
        multiple
        @endif
        @if ($accept)
            accept="{{ $accept }}"
        @endif
        {{ $attributes->except('id')->class([]) }}
        >
    </label>

    {{-- Error Message --}}
    <x-ui.forms.error :name="$name" />

</div>
