<x-layouts.admin>

    {{-- Judul Halaman --}}
    <x-slot name="title">{{ $title }}</x-slot>

    {{-- Halaman Ubah Profil --}}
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

        {{-- Ubah Pengguna --}}
        <x-ui.cards.card class="overflow-hidden p-5">
            <form id="profile-update-form" action="{{ route('profile.update') }}" method="POST"
                @keydown.enter.prevent="$dispatch('open-profile-confirmation')">
                @csrf
                @method('PUT')

                {{-- Informasi Akun --}}
                <section class="space-y-5">
                    <div class="flex items-start gap-3">
                        <div class="flex items-center justify-center shrink-0 p-2 rounded-lg bg-red-100 text-red-600">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.7" stroke="currentColor" class="size-5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.1a7.5 7.5 0 0 1 15 0A17.9 17.9 0 0 1 12 21.75c-2.7 0-5.25-.6-7.5-1.65Z" />
                            </svg>
                        </div>
                        <div>
                            <x-ui.texts.article-title content="Informasi Akun" />
                            <x-ui.texts.description
                                content="Informasi dasar yang digunakan untuk identitas akun Anda." />
                        </div>
                    </div>
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <x-ui.forms.input name="name" label="Nama Pengguna" :value="old('name', auth()->user()->name)" />
                        <x-ui.forms.input name="email" label="Alamat Email" type="email" :value="old('email', auth()->user()->email)" />
                        <x-ui.forms.input name="role" label="Role Pengguna" :value="auth()->user()->role" disabled />
                        <x-ui.forms.input name="status" label="Status Akun" :value="auth()->user()->status ? 'Aktif' : 'Tidak Aktif'" disabled />
                    </div>
                </section>

                {{-- Border --}}
                <div class="mt-6 pb-6 border-t border-dashed border-gray-400"></div>

                {{-- Keamanan Akun --}}
                <section class="space-y-5">
                    <div class="flex items-start gap-3">
                        <div
                            class="flex items-center justify-center shrink-0 p-2 rounded-lg bg-amber-100 text-amber-600">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.7" stroke="currentColor" class="size-5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16.5 10.5V6.75a4.5 4.5 0 0 0-9 0v3.75m-.75 0h10.5c.83 0 1.5.67 1.5 1.5v7.5c0 .83-.67 1.5-1.5 1.5H6.75c-.83 0-1.5-.67-1.5-1.5V12c0-.83.67-1.5 1.5-1.5Z" />
                            </svg>
                        </div>
                        <div>
                            <x-ui.texts.article-title content="Keamanan Akun" />
                            <x-ui.texts.description
                                content="Perbarui password secara berkala untuk menjaga keamanan akun." />
                        </div>
                    </div>
                    <div class="rounded-xl border border-gray-200 bg-gray-50/70 p-4 sm:p-5">
                        <div class="mb-5 flex items-center gap-2">
                            <span class="size-2 rounded-full bg-amber-500"></span>
                            <p class="text-sm font-medium text-gray-700">
                                Ganti Password
                            </p>
                            <span class="ml-auto text-xs text-gray-500">
                                Opsional
                            </span>
                        </div>
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <x-ui.forms.input name="password" label="Password Baru" type="password" class="bg-white" />
                            <x-ui.forms.input name="password_confirmation" label="Konfirmasi Password Baru"
                                type="password" class="bg-white" />
                        </div>
                        <p class="mt-4 text-xs leading-relaxed text-gray-500">
                            Kosongkan ketiga kolom password jika Anda tidak ingin
                            melakukan perubahan password.
                        </p>
                    </div>
                </section>

                {{-- Footer --}}
                <div class="flex flex-col-reverse gap-3 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs text-gray-500">
                        Pastikan informasi yang Anda masukkan sudah benar.
                    </p>
                    <x-ui.modals.popup title="Konfirmasi Password"
                        subtitle="Masukkan password lama untuk menyimpan perubahan.">
                        <x-slot:trigger>
                            <x-ui.buttons.button type="button" variant="success" class="w-full">
                                Simpan Perubahan
                            </x-ui.buttons.button>
                        </x-slot:trigger>
                        <div class="space-y-4">
                            <x-ui.forms.input name="current_password" label="Password Lama" type="password"
                                form="profile-update-form" required />

                            <div class="flex justify-end gap-2">
                                <x-ui.buttons.button @click="open = false" type="button" variant="red">
                                    Batal
                                </x-ui.buttons.button>
                                <x-ui.buttons.button type="submit" form="profile-update-form" variant="success">
                                    Konfirmasi
                                </x-ui.buttons.button>
                            </div>
                        </div>
                    </x-ui.modals.popup>
                </div>
            </form>
        </x-ui.cards.card>
    </x-layouts.container>

</x-layouts.admin>
