<x-layouts.admin>

    {{-- Judul Halaman --}}
    <x-slot name="title">{{ $title }}</x-slot>

    {{-- Halaman Banner Hero --}}
    <x-layouts.container layout="admin" class="space-y-4">
        {{-- Pesan Sukses --}}
        @if (session('success'))
            <x-ui.alerts.alert type="success" title="Berhasil">
                {{ session('success') }}
            </x-ui.alerts.alert>
        @endif

        {{-- Pesan Error --}}
        @if (session('error'))
            <x-ui.alerts.alert type="error" title="Gagal">
                {{ session('error') }}
            </x-ui.alerts.alert>
        @endif

        {{-- Pesan Validasi --}}
        @if ($errors->any())
            <x-ui.alerts.alert type="error" title="Terdapat Kesalahan Validasi">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </x-ui.alerts.alert>
        @endif

        <x-ui.cards.card class="hover:translate-y-0" overflow="visible">
            {{-- Toolbar --}}
            <header class="flex flex-col gap-2 p-4 sm:flex-row sm:items-center sm:justify-between">
                {{-- Informasi Banner --}}
                <div>
                    <x-ui.texts.article-title content="Daftar Banner Hero" />
                    <x-ui.texts.description content="{{ $villageBanners->count() }} banner terdaftar" />
                </div>

                {{-- Tambah Banner --}}
                @can('create', \App\Models\VillageBanner::class)
                    <a href="{{ route('admin.village-banner.create') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-lg border border-green-600 bg-green-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-green-700">
                        Tambah
                    </a>
                @endcan
            </header>

            {{-- Table --}}
            <div id="village-banner-results">
                @include('pages.admin.village-banners.partials.list')
            </div>
        </x-ui.cards.card>
    </x-layouts.container>

</x-layouts.admin>
