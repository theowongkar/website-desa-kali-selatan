<x-layouts.admin>

    {{-- Judul Halaman --}}
    <x-slot name="title">{{ $title }}</x-slot>

    {{-- Halaman Edit Pengguna --}}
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

        {{-- Form Edit Pengguna --}}
        <x-ui.cards.card class="p-5">
            <form action="{{ route('admin.user.update', $user) }}" method="POST">
                @csrf
                @method('PUT')

                <section class="space-y-5">
                    {{-- Header --}}
                    <div class="flex items-start gap-3">
                        <div
                            class="flex shrink-0 items-center justify-center rounded-lg bg-yellow-100 p-2 text-yellow-600">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.7" stroke="currentColor" class="size-5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.1a7.5 7.5 0 0 1 15 0A17.9 17.9 0 0 1 12 21.75c-2.7 0-5.25-.6-7.5-1.65Z" />
                            </svg>
                        </div>
                        <div>
                            <x-ui.texts.article-title content="Edit Pengguna" />
                            <x-ui.texts.description
                                content="Perbarui informasi, hak akses, dan keamanan akun pengguna." />
                        </div>
                    </div>

                    {{-- Form Input --}}
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        {{-- Informasi Pengguna --}}
                        <x-ui.forms.input name="name" label="Nama Pengguna" :value="old('name', $user->name)"
                            placeholder="Masukkan nama..." required />
                        <x-ui.forms.input name="email" label="Alamat Email" type="email" :value="old('email', $user->email)"
                            placeholder="Masukkan alamat email..." required />

                        {{-- Hak Akses --}}
                        <x-ui.forms.select name="role" label="Role Pengguna" required>
                            <option value="Super Admin" @selected(old('role', $user->role) === 'Super Admin')>
                                Super Admin
                            </option>
                            <option value="Admin" @selected(old('role', $user->role) === 'Admin')>
                                Admin
                            </option>
                            <option value="Operator" @selected(old('role', $user->role) === 'Operator')>
                                Operator
                            </option>
                        </x-ui.forms.select>
                        <x-ui.forms.select name="status" label="Status Akun" required>
                            <option value="1" @selected((string) old('status', (int) $user->status) === '1')>
                                Aktif
                            </option>
                            <option value="0" @selected((string) old('status', (int) $user->status) === '0')>
                                Tidak Aktif
                            </option>
                        </x-ui.forms.select>

                        {{-- Keamanan Akun --}}
                        <x-ui.forms.input name="password" label="Password Baru" type="password"
                            autocomplete="new-password" class="bg-white" />
                        <x-ui.forms.input name="password_confirmation" label="Konfirmasi Password Baru" type="password"
                            autocomplete="new-password" class="bg-white" />
                    </div>

                    {{-- Informasi Password --}}
                    <p class="text-xs text-gray-500">
                        Kosongkan password jika tidak ingin mengubah password pengguna.
                    </p>
                </section>

                {{-- Footer --}}
                <div class="flex flex-col-reverse gap-3 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs text-gray-500">
                        Pastikan informasi pengguna yang dimasukkan sudah benar.
                    </p>
                    <div class="flex flex-col-reverse gap-2 sm:flex-row">
                        <x-ui.buttons.button type="button" variant="info"
                            onclick="window.location.href='{{ route('admin.user.index') }}'">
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
