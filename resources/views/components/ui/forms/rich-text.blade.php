@props(['name', 'label' => null, 'value' => null, 'required' => false, 'disabled' => false])

@php
    $hasError = $errors->has($name);
    $editorId = $attributes->get('id', $name);
@endphp

<style>
    trix-editor {
        min-height: 300px;
    }
</style>

<div class="space-y-1.5">
    {{-- Label --}}
    @if ($label)
        <label for="{{ $editorId }}" class="block text-sm font-medium text-gray-800">
            {{ $label }}

            @if ($required)
                <span class="text-red-600">*</span>
            @endif
        </label>
    @endif

    {{-- Input Tersembunyi --}}
    <input id="{{ $editorId }}" type="hidden" name="{{ $name }}" value="{{ old($name, $value) }}"
        @disabled($disabled)>

    {{-- Trix Editor --}}
    <trix-editor input="{{ $editorId }}" @required($required) @disabled($disabled)
        {{ $attributes->except('id')->class([
                'block w-full border text-sm transition',
                'border-red-500 focus-within:border-black' => $hasError,
                'border-gray-300 focus-within:border-black' => !$hasError,
                'cursor-not-allowed bg-gray-100' => $disabled,
            ]) }}></trix-editor>

    {{-- Pesan Error --}}
    <x-ui.forms.error :name="$name" />
</div>
