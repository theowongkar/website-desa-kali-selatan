<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
    <x-ui.forms.input name="nik" label="NIK" placeholder="Masukkan NIK (16 digit)"
        :value="$resident?->nik" maxlength="16" inputmode="numeric" required />

    <x-ui.forms.input name="name" label="Nama Penduduk" placeholder="Masukkan nama lengkap"
        :value="$resident?->name" required />

    <x-ui.forms.input name="place_of_birth" label="Tempat Lahir" placeholder="Masukkan tempat lahir"
        :value="$resident?->place_of_birth" required />

    <x-ui.forms.input name="date_of_birth" label="Tanggal Lahir" type="date"
        :value="$resident?->date_of_birth?->format('Y-m-d')" required />

    <x-ui.forms.select name="gender" label="Jenis Kelamin" required>
        <option value="">Pilih Jenis Kelamin</option>
        <option value="Laki-laki" @selected(old('gender', $resident?->gender) === 'Laki-laki')>
            Laki-laki
        </option>
        <option value="Perempuan" @selected(old('gender', $resident?->gender) === 'Perempuan')>
            Perempuan
        </option>
    </x-ui.forms.select>

    <x-ui.forms.select name="blood_type" label="Golongan Darah">
        <option value="">Tidak Diketahui</option>
        @foreach (['A', 'B', 'AB', 'O'] as $bloodType)
            <option value="{{ $bloodType }}" @selected(old('blood_type', $resident?->blood_type) === $bloodType)>
                {{ $bloodType }}
            </option>
        @endforeach
    </x-ui.forms.select>

    <x-ui.forms.input name="religion" label="Agama" placeholder="Masukkan agama"
        :value="$resident?->religion" required />

    <x-ui.forms.select name="marital_status" label="Status Perkawinan" required>
        <option value="">Pilih Status Perkawinan</option>
        @foreach (['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'] as $maritalStatus)
            <option value="{{ $maritalStatus }}" @selected(old('marital_status', $resident?->marital_status) === $maritalStatus)>
                {{ $maritalStatus }}
            </option>
        @endforeach
    </x-ui.forms.select>

    <x-ui.forms.input name="occupation" label="Pekerjaan" placeholder="Masukkan pekerjaan"
        :value="$resident?->occupation" required />

    <x-ui.forms.select name="status" label="Status Penduduk" required>
        <option value="Aktif" @selected(old('status', $resident?->status ?? 'Aktif') === 'Aktif')>
            Aktif
        </option>
        <option value="Pindah" @selected(old('status', $resident?->status) === 'Pindah')>
            Pindah
        </option>
        <option value="Meninggal" @selected(old('status', $resident?->status) === 'Meninggal')>
            Meninggal
        </option>
    </x-ui.forms.select>

    <div>
        <x-ui.forms.file-input name="ktp" label="File KTP" placeholder="Pilih file KTP"
            hint="JPG, JPEG, PNG, WEBP atau PDF (Maks. 2 MB)" accept=".jpg,.jpeg,.png,.webp,.pdf" />

        @if ($resident?->ktp_path)
            <div class="mt-3">
                <p class="mb-2 text-xs font-medium text-gray-600">File KTP Saat Ini</p>
                <a href="{{ asset('storage/' . $resident->ktp_path) }}" target="_blank"
                    rel="noopener noreferrer" class="text-sm font-medium text-blue-600 hover:text-blue-800">
                    Lihat File KTP
                </a>
            </div>
        @endif
    </div>
</div>
