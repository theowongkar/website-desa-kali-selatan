<x-layouts.admin>

    {{-- Judul Halaman --}}
    <x-slot name="title">{{ $title }}</x-slot>

    {{-- Halaman Edit Perangkat Desa --}}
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

        {{-- Form Edit Perangkat Desa --}}
        <x-ui.cards.card class="p-5">
            <form action="{{ route('admin.village-official.update', $villageOfficial->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <section class="space-y-5">
                    {{-- Header --}}
                    <div class="flex items-start gap-3">
                        <div
                            class="flex shrink-0 items-center justify-center rounded-lg bg-yellow-100 p-2 text-yellow-600">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="size-5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                            </svg>
                        </div>
                        <div>
                            <x-ui.texts.article-title content="Edit Perangkat Desa" />
                            <x-ui.texts.description
                                content="Perbarui informasi perangkat desa untuk ditampilkan pada struktur organisasi." />
                        </div>
                    </div>

                    {{-- Form Input --}}
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        {{-- Nama --}}
                        <div class="sm:col-span-2">
                            <x-ui.forms.input name="name" label="Nama Perangkat Desa"
                                placeholder="Masukkan nama lengkap..." :value="old('name', $villageOfficial->name)" required />
                        </div>

                        {{-- Jabatan --}}
                        <x-ui.forms.input name="position" label="Jabatan" placeholder="Contoh: Sekretaris Desa"
                            :value="old('position', $villageOfficial->position)" required />

                        {{-- Urutan --}}
                        <x-ui.forms.input name="sort_order" label="Urutan Tampilan" type="number"
                            placeholder="Contoh: 1" :value="old('sort_order', $villageOfficial->sort_order)" required />

                        {{-- Foto --}}
                        <div class="sm:col-span-2">
                            <x-ui.forms.file-input name="photo" label="Foto Perangkat Desa"
                                placeholder="Pilih foto perangkat desa" hint="JPG, JPEG, PNG, WEBP (Maks. 2 MB)"
                                accept=".jpg,.jpeg,.png,.webp" />

                            {{-- Foto Saat Ini --}}
                            <div class="mt-3">
                                <p class="mb-2 text-xs font-medium text-gray-600">
                                    Foto Saat Ini
                                </p>

                                <img src="{{ $villageOfficial->photo_path
                                    ? asset('storage/' . $villageOfficial->photo_path)
                                    : asset('assets/images/profile-placeholder.jpg') }}"
                                    alt="Foto {{ $villageOfficial->name }}"
                                    class="size-32 rounded-lg border border-gray-200 object-cover">
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Footer --}}
                <div class="flex flex-col-reverse gap-3 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs text-gray-500">
                        Pastikan informasi perangkat desa yang diperbarui sudah benar.
                    </p>
                    <div class="flex flex-col-reverse gap-2 sm:flex-row">
                        <x-ui.buttons.button type="button" variant="info"
                            onclick="window.location.href='{{ route('admin.village-official.index') }}'">
                            Batal
                        </x-ui.buttons.button>
                        <x-ui.buttons.button type="submit" variant="success">
                            Simpan
                        </x-ui.buttons.button>
                    </div>
                </div>
            </form>
        </x-ui.cards.card>
    </x-layouts.container>

</x-layouts.admin>
