<x-layouts.admin>

    {{-- Judul Halaman --}}
    <x-slot name="title">{{ $title }}</x-slot>

    {{-- Halaman Tambah Penduduk --}}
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

        {{-- Form Tambah Penduduk --}}
        <x-ui.cards.card class="p-5">
            <form action="{{ route('admin.resident.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if ($selectedFamilyCardId)
                    <input type="hidden" name="return_to_family_card_id" value="{{ $selectedFamilyCardId }}">
                @endif

                <section class="space-y-5">
                    {{-- Header --}}
                    <div class="flex items-start gap-3">
                        <div class="flex shrink-0 items-center justify-center rounded-lg bg-blue-100 p-2 text-blue-600">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="size-5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                            </svg>
                        </div>
                        <div>
                            <x-ui.texts.article-title content="Tambah Penduduk" />
                            <x-ui.texts.description
                                content="Tambahkan data penduduk beserta informasi pribadi dan kartu keluarga." />
                        </div>
                    </div>

                    {{-- Form Input --}}
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        {{-- NIK --}}
                        <x-ui.forms.input name="nik" label="Nomor Induk Kependudukan (NIK)"
                            placeholder="Masukkan NIK (16 digit)" :value="old('nik')" maxlength="16" inputmode="numeric"
                            required />

                        {{-- Kartu Keluarga --}}
                        <x-ui.forms.select name="family_card_id" label="Kartu Keluarga" required>
                            <option value="">Pilih Kartu Keluarga</option>

                            @foreach ($familyCards as $familyCard)
                                <option value="{{ $familyCard->id }}" @selected((string) old('family_card_id', $selectedFamilyCardId) === (string) $familyCard->id)>
                                    {{ $familyCard->no_kk }}
                                    - {{ $familyCard->address }}
                                </option>
                            @endforeach
                        </x-ui.forms.select>

                        {{-- Nama --}}
                        <x-ui.forms.input name="name" label="Nama Penduduk" placeholder="Masukkan nama lengkap"
                            :value="old('name')" required />

                        {{-- Tempat Lahir --}}
                        <x-ui.forms.input name="place_of_birth" label="Tempat Lahir" placeholder="Masukkan tempat lahir"
                            :value="old('place_of_birth')" required />

                        {{-- Tanggal Lahir --}}
                        <x-ui.forms.input name="date_of_birth" label="Tanggal Lahir" type="date" :value="old('date_of_birth')"
                            required />

                        {{-- Jenis Kelamin --}}
                        <x-ui.forms.select name="gender" label="Jenis Kelamin" required>
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="Laki-laki" @selected(old('gender') === 'Laki-laki')>
                                Laki-laki
                            </option>
                            <option value="Perempuan" @selected(old('gender') === 'Perempuan')>
                                Perempuan
                            </option>
                        </x-ui.forms.select>

                        {{-- Golongan Darah --}}
                        <x-ui.forms.select name="blood_type" label="Golongan Darah">
                            <option value="">Tidak Diketahui</option>

                            @foreach (['A', 'B', 'AB', 'O'] as $bloodType)
                                <option value="{{ $bloodType }}" @selected(old('blood_type') === $bloodType)>
                                    {{ $bloodType }}
                                </option>
                            @endforeach
                        </x-ui.forms.select>

                        {{-- Agama --}}
                        <x-ui.forms.input name="religion" label="Agama" placeholder="Masukkan agama" :value="old('religion')"
                            required />

                        {{-- Status Perkawinan --}}
                        <x-ui.forms.select name="marital_status" label="Status Perkawinan" required>
                            <option value="">Pilih Status Perkawinan</option>
                            <option value="Belum Kawin" @selected(old('marital_status') === 'Belum Kawin')>
                                Belum Kawin
                            </option>
                            <option value="Kawin" @selected(old('marital_status') === 'Kawin')>
                                Kawin
                            </option>
                            <option value="Cerai Hidup" @selected(old('marital_status') === 'Cerai Hidup')>
                                Cerai Hidup
                            </option>
                            <option value="Cerai Mati" @selected(old('marital_status') === 'Cerai Mati')>
                                Cerai Mati
                            </option>
                        </x-ui.forms.select>

                        {{-- Pekerjaan --}}
                        <x-ui.forms.input name="occupation" label="Pekerjaan" placeholder="Masukkan pekerjaan"
                            :value="old('occupation')" required />

                        {{-- Status Penduduk --}}
                        <x-ui.forms.select name="status" label="Status Penduduk" required>
                            <option value="Aktif" @selected(old('status', 'Aktif') === 'Aktif')>
                                Aktif
                            </option>
                            <option value="Pindah" @selected(old('status') === 'Pindah')>
                                Pindah
                            </option>
                            <option value="Meninggal" @selected(old('status') === 'Meninggal')>
                                Meninggal
                            </option>
                        </x-ui.forms.select>

                        {{-- File KTP --}}
                        <x-ui.forms.file-input name="ktp" label="File KTP" placeholder="Pilih file KTP"
                            hint="JPG, JPEG, PNG, WEBP atau PDF (Maks. 2 MB)" accept=".jpg,.jpeg,.png,.webp,.pdf" />
                    </div>
                </section>

                {{-- Footer --}}
                <div class="flex flex-col-reverse gap-3 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs text-gray-500">
                        Pastikan NIK dan informasi penduduk yang dimasukkan sudah benar.
                    </p>
                    <div class="flex flex-col-reverse gap-2 sm:flex-row">
                        <x-ui.buttons.button type="button" variant="info"
                            onclick="window.location.href='{{ route('admin.resident.index') }}'">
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
