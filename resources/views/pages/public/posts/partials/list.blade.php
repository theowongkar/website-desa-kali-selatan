{{-- Isi Konten --}}
<div class="grid grid-cols-1 gap-6 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4">
    @forelse ($posts as $post)
        <x-ui.cards.post-card :post="$post" class="h-full" />
    @empty
        <x-ui.alerts.empty-state title="Belum ada postingan" message="Postingan desa belum tersedia."
            class="col-span-full" />
    @endforelse
</div>

{{-- Paginasi --}}
@if ($posts->hasPages())
    <div class="mt-8">
        {{ $posts->links() }}
    </div>
@endif
