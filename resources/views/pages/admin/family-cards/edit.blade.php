<x-layouts.admin>

    {{-- Judul Halaman --}}
    <x-slot name="title">{{ $title }}</x-slot>

    {{-- Halaman Edit Kartu Keluarga --}}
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

        {{-- Form Edit Kartu Keluarga --}}
        <x-ui.cards.card class="p-5">
            <form action="{{ route('admin.family-card.update', $familyCard->id) }}" method="POST"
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
                                    d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                            </svg>
                        </div>
                        <div>
                            <x-ui.texts.article-title content="Edit Kartu Keluarga" />
                            <x-ui.texts.description
                                content="Perbarui data kartu keluarga beserta informasi alamat dan kepala keluarga." />
                        </div>
                    </div>

                    {{-- Form Input --}}
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        {{-- Nomor KK --}}
                        <x-ui.forms.input name="no_kk" label="Nomor Kartu Keluarga"
                            placeholder="Masukkan nomor KK (16 digit)" :value="old('no_kk', $familyCard->no_kk)" maxlength="16"
                            inputmode="numeric" required />

                        {{-- Kepala Keluarga --}}
                        <x-ui.forms.select name="head_of_family_id" label="Kepala Keluarga">
                            <option value="">Pilih Kepala Keluarga</option>

                            @foreach ($residents as $resident)
                                <option value="{{ $resident->id }}" @selected((string) old('head_of_family_id', $familyCard->head_of_family_id) === (string) $resident->id)>
                                    {{ $resident->name }} - {{ $resident->nik }}
                                </option>
                            @endforeach
                        </x-ui.forms.select>

                        @if ($residents->isEmpty())
                            <x-ui.alerts.alert type="warning" duration="0" title="Keterangan"
                                class="sm:col-span-2">
                                KK ini belum memiliki anggota. Tambahkan anggota pada bagian bawah halaman ini agar
                                dapat dipilih sebagai kepala keluarga.
                            </x-ui.alerts.alert>
                        @endif

                        {{-- Dusun --}}
                        <x-ui.forms.input name="hamlet" label="Dusun" placeholder="Masukkan nama dusun"
                            :value="old('hamlet', $familyCard->hamlet)" required />

                        {{-- RT --}}
                        <x-ui.forms.input name="rt" label="RT" placeholder="Contoh: 001" :value="old('rt', $familyCard->rt)"
                            minlength="3" maxlength="3" inputmode="numeric" required />

                        {{-- RW --}}
                        <x-ui.forms.input name="rw" label="RW" placeholder="Contoh: 001" :value="old('rw', $familyCard->rw)"
                            minlength="3" maxlength="3" inputmode="numeric" required />

                        {{-- Desa --}}
                        <x-ui.forms.input name="village" label="Desa" placeholder="Masukkan nama desa"
                            :value="old('village', $familyCard->village)" required />

                        {{-- Kecamatan --}}
                        <x-ui.forms.input name="district" label="Kecamatan" placeholder="Masukkan nama kecamatan"
                            :value="old('district', $familyCard->district)" required />

                        {{-- Kabupaten --}}
                        <x-ui.forms.input name="regency" label="Kabupaten" placeholder="Masukkan nama kabupaten"
                            :value="old('regency', $familyCard->regency)" required />

                        {{-- Provinsi --}}
                        <x-ui.forms.input name="province" label="Provinsi" placeholder="Masukkan nama provinsi"
                            :value="old('province', $familyCard->province)" required />

                        {{-- Alamat --}}
                        <x-ui.forms.input name="address" label="Alamat" placeholder="Masukkan alamat lengkap"
                            :value="old('address', $familyCard->address)" required />

                        {{-- Status --}}
                        <x-ui.forms.select name="status" label="Status Kartu Keluarga" required>
                            <option value="Aktif" @selected(old('status', $familyCard->status) === 'Aktif')>
                                Aktif
                            </option>
                            <option value="Tidak Aktif" @selected(old('status', $familyCard->status) === 'Tidak Aktif')>
                                Tidak Aktif
                            </option>
                        </x-ui.forms.select>

                        {{-- File Kartu Keluarga --}}
                        <div>
                            <x-ui.forms.file-input name="kk" label="File Kartu Keluarga"
                                placeholder="Pilih file kartu keluarga"
                                hint="JPG, JPEG, PNG, WEBP atau PDF (Maks. 2 MB)" accept=".jpg,.jpeg,.png,.webp,.pdf" />

                            @if ($familyCard->kk_path)
                                <div class="mt-3">
                                    <p class="mb-2 text-xs font-medium text-gray-600">
                                        File Kartu Keluarga Saat Ini
                                    </p>

                                    <a href="{{ asset('storage/' . $familyCard->kk_path) }}" target="_blank"
                                        rel="noopener noreferrer"
                                        class="text-sm font-medium text-blue-600 hover:text-blue-800">
                                        Lihat File Kartu Keluarga
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </section>

                {{-- Footer --}}
                <div class="flex flex-col-reverse gap-3 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs text-gray-500">
                        Pastikan nomor KK dan informasi alamat yang diperbarui sudah benar.
                    </p>
                    <div class="flex flex-col-reverse gap-2 sm:flex-row">
                        <x-ui.buttons.button type="button" variant="info"
                            onclick="window.location.href='{{ route('admin.family-card.index') }}'">
                            Batal
                        </x-ui.buttons.button>
                        <x-ui.buttons.button type="submit" variant="success">
                            Simpan
                        </x-ui.buttons.button>
                    </div>
                </div>
            </form>
        </x-ui.cards.card>

        @include('pages.admin.family-cards.partials.residents')

        @if ($showResidentCreateForm || $editingResident)
            <x-ui.cards.card id="resident-form" class="space-y-4 p-5">
                <div>
                    <x-ui.texts.article-title
                        :content="$editingResident ? 'Edit Data Penduduk' : 'Tambah Penduduk'" />
                    <x-ui.texts.description
                        :content="$editingResident
                            ? 'Perbarui data anggota keluarga ini.'
                            : 'Data penduduk akan langsung ditambahkan ke KK ini.'" />
                </div>

                <form
                    action="{{ $editingResident
                        ? route('admin.resident.update', $editingResident)
                        : route('admin.resident.store') }}"
                    method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @if ($editingResident)
                        @method('PUT')
                    @endif

                    <input type="hidden" name="family_card_id" value="{{ $familyCard->id }}">
                    <input type="hidden" name="return_to_family_card_id" value="{{ $familyCard->id }}">

                    @include('pages.admin.family-cards.partials.resident-fields', [
                        'resident' => $editingResident,
                    ])

                    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                        <a href="{{ route('admin.family-card.edit', $familyCard) }}#residents"
                            class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                            Batal
                        </a>
                        <button type="submit"
                            class="inline-flex items-center justify-center rounded-lg border border-green-600 bg-green-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-green-700">
                            Simpan Penduduk
                        </button>
                    </div>
                </form>
            </x-ui.cards.card>
        @endif
    </x-layouts.container>

</x-layouts.admin>
