@props(['value', 'title'])

<x-ui.cards.card>
    <h3 class="text-lg font-bold">
        {{ $title }}
    </h3>
    <span>{{ $value }}</span>
</x-ui.cards.card>
