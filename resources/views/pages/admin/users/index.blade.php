<x-layouts.admin>

    {{-- Judul Halaman --}}
    <x-slot name="title">{{ $title }}</x-slot>

    {{-- Halaman Pengguna --}}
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
                {{-- Search & Filter --}}
                <form action="{{ route('admin.user.index') }}" method="GET" x-data="ajaxFilter('user-results')" x-ref="searchForm"
                    @submit.prevent="fetchResults()" @input="search()" @change="search()"
                    class="flex w-full gap-2 sm:max-w-2xl">
                    {{-- Filter Dropdown --}}
                    <x-ui.modals.dropdown title="Filter Pengguna" align="left" overflow="visible">
                        <x-slot:trigger>
                            <x-ui.buttons.button type="button" variant="outline" class="bg-white">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75" />
                                </svg>
                                <span class="hidden sm:block">Filter</span>
                            </x-ui.buttons.button>
                        </x-slot:trigger>
                        <div class="space-y-4 p-4">
                            {{-- Filter Role --}}
                            <x-ui.forms.select name="role">
                                <option value="">Semua Role</option>
                                <option value="Super Admin" @selected(request('role') === 'Super Admin')>
                                    Super Admin
                                </option>
                                <option value="Admin" @selected(request('role') === 'Admin')>
                                    Admin
                                </option>
                                <option value="Operator" @selected(request('role') === 'Operator')>
                                    Operator
                                </option>
                            </x-ui.forms.select>

                            {{-- Filter Status --}}
                            <x-ui.forms.select name="status">
                                <option value="">Semua Status</option>
                                <option value="1" @selected(request('status') === '1')>
                                    Aktif
                                </option>
                                <option value="0" @selected(request('status') === '0')>
                                    Tidak Aktif
                                </option>
                            </x-ui.forms.select>

                            {{-- Filter Tanggal --}}
                            <div class="grid grid-cols-2 gap-2">
                                <x-ui.forms.input name="start_date" label="Tanggal Mulai" type="date"
                                    :value="request('start_date')" />
                                <x-ui.forms.input name="end_date" label="Tanggal Akhir" type="date"
                                    :value="request('end_date')" />
                            </div>
                        </div>
                    </x-ui.modals.dropdown>

                    {{-- Input Pencarian --}}
                    <div class="min-w-0 flex-1">
                        <x-ui.forms.input name="search" placeholder="Cari nama atau email..." :value="request('search')"
                            autocomplete="off" class="w-full bg-white" />
                    </div>
                </form>

                {{-- Tambah Pengguna --}}
                @can('create', \App\Models\User::class)
                    <a href="{{ route('admin.user.create') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-lg border border-green-600 bg-green-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-green-700">
                        Tambah
                    </a>
                @endcan
            </header>

            {{-- Table & Pagination --}}
            <div id="user-results">
                @include('pages.admin.users.partials.list')
            </div>
        </x-ui.cards.card>
    </x-layouts.container>

</x-layouts.admin>
