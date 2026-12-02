<x-layouts.admin>

    {{-- Judul Halaman --}}
    <x-slot name="title">{{ $title }}</x-slot>

    {{-- Trix Editor --}}
    @push('styles')
        <link rel="stylesheet" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
    @endpush

    @push('scripts')
        <script src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>
    @endpush

    {{-- Halaman Edit Profil Desa --}}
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

        {{-- Form Edit Profil Desa --}}
        <x-ui.cards.card class="p-5">
            <form action="{{ route('admin.village-profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <fieldset class="min-w-0" @disabled(!auth()->user()->can('update', $profile))>
                    <section class="space-y-5">
                        {{-- Header --}}
                        <div class="flex items-start gap-3">
                            <div
                                class="flex shrink-0 items-center justify-center rounded-lg bg-yellow-100 p-2 text-yellow-600">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75Z" />
                                </svg>
                            </div>
                            <div>
                                <x-ui.texts.article-title content="Edit Profil Desa" />
                                <x-ui.texts.description
                                    content="Perbarui informasi, identitas, dan gambaran umum desa." />
                            </div>
                        </div>

                        {{-- Form Input --}}
                        <div class="space-y-7">
                            {{-- Informasi Umum --}}
                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                                <div class="pb-2 border-b border-gray-300 sm:col-span-2">
                                    <x-ui.texts.section-title content="Informasi Umum" />
                                    <x-ui.texts.description content="Informasi identitas dan alamat pemerintahan desa."
                                        class="sm:text-xs" />
                                </div>

                                {{-- Kode Desa --}}
                                <x-ui.forms.input name="code" label="Kode Desa" placeholder="Masukkan kode desa..."
                                    :value="old('code', $profile->code)" />

                                {{-- Nama Desa --}}
                                <x-ui.forms.input name="village" label="Nama Desa" placeholder="Masukkan nama desa..."
                                    :value="old('village', $profile->village)" required />

                                {{-- Kecamatan --}}
                                <x-ui.forms.input name="district" label="Kecamatan"
                                    placeholder="Masukkan nama kecamatan..." :value="old('district', $profile->district)" required />

                                {{-- Kabupaten --}}
                                <x-ui.forms.input name="regency" label="Kabupaten"
                                    placeholder="Masukkan nama kabupaten..." :value="old('regency', $profile->regency)" required />

                                {{-- Provinsi --}}
                                <x-ui.forms.input name="province" label="Provinsi"
                                    placeholder="Masukkan nama provinsi..." :value="old('province', $profile->province)" required />

                                {{-- Kode Pos --}}
                                <x-ui.forms.input name="postal_code" label="Kode Pos"
                                    placeholder="Masukkan 5 digit kode pos..." :value="old('postal_code', $profile->postal_code)" required />

                                {{-- Alamat --}}
                                <div>
                                    <x-ui.forms.textarea name="address" label="Alamat Desa"
                                        placeholder="Masukkan alamat lengkap desa..." :value="old('address', $profile->address)" required />
                                </div>

                                {{-- Google Maps --}}
                                <div>
                                    <x-ui.forms.textarea name="maps" label="Google Maps"
                                        placeholder="Masukkan URL atau embed Google Maps..." :value="old('maps', $profile->maps)"
                                        required />
                                </div>
                            </div>

                            {{-- Informasi Kontak --}}
                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                                <div class="pb-2 border-b border-gray-300 sm:col-span-2">
                                    <x-ui.texts.section-title content="Informasi Kontak" />
                                    <x-ui.texts.description content="Informasi komunikasi dan alamat digital desa."
                                        class="sm:text-xs" />
                                </div>

                                {{-- Nomor Telepon --}}
                                <x-ui.forms.input name="phone" label="Nomor Telepon"
                                    placeholder="Masukkan nomor telepon..." :value="old('phone', $profile->phone)" />

                                {{-- Email --}}
                                <x-ui.forms.input name="email" label="Email" placeholder="Masukkan alamat email..."
                                    :value="old('email', $profile->email)" />

                                {{-- Website --}}
                                <x-ui.forms.input name="website" label="Website" placeholder="https://www.example.com"
                                    :value="old('website', $profile->website)" />
                            </div>

                            {{-- Media Sosial --}}
                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                                <div class="pb-2 border-b border-gray-300 sm:col-span-2">
                                    <x-ui.texts.section-title content="Media Sosial" />
                                    <x-ui.texts.description content="Perbarui tautan media sosial resmi desa." />
                                </div>

                                {{-- YouTube --}}
                                <x-ui.forms.input name="youtube" label="YouTube" placeholder="Masukkan URL YouTube..."
                                    :value="old('youtube', $profile->youtube)" />

                                {{-- TikTok --}}
                                <x-ui.forms.input name="tiktok" label="TikTok" placeholder="Masukkan URL TikTok..."
                                    :value="old('tiktok', $profile->tiktok)" />

                                {{-- Instagram --}}
                                <x-ui.forms.input name="instagram" label="Instagram"
                                    placeholder="Masukkan URL Instagram..." :value="old('instagram', $profile->instagram)" />

                                {{-- Facebook --}}
                                <x-ui.forms.input name="facebook" label="Facebook"
                                    placeholder="Masukkan URL Facebook..." :value="old('facebook', $profile->facebook)" />
                            </div>

                            {{-- Identitas Visual --}}
                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                                <div class="pb-2 border-b border-gray-300 sm:col-span-2">
                                    <x-ui.texts.section-title content="Identitas Visual" />
                                    <x-ui.texts.description content="Perbarui logo dan foto utama desa." />
                                </div>

                                {{-- Logo Desa --}}
                                <div>
                                    <x-ui.forms.file-input name="logo" label="Logo Desa"
                                        placeholder="Pilih logo desa" hint="JPG, JPEG, PNG, WEBP (Maks. 2 MB)"
                                        accept=".jpg,.jpeg,.png,.webp" />

                                    @if ($profile->logo_path)
                                        <div class="mt-3">
                                            <p class="mb-2 text-xs font-medium text-gray-600">
                                                Logo Saat Ini
                                            </p>
                                            <div
                                                class="flex h-32 items-center justify-center rounded-lg border border-gray-200 bg-gray-50 p-3">
                                                <img src="{{ asset('storage/' . $profile->logo_path) }}"
                                                    alt="Logo {{ $profile->village }}"
                                                    class="h-full max-w-full object-contain">
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                {{-- Foto Desa --}}
                                <div>
                                    <x-ui.forms.file-input name="photo" label="Foto Desa"
                                        placeholder="Pilih foto desa" hint="JPG, JPEG, PNG, WEBP (Maks. 5 MB)"
                                        accept=".jpg,.jpeg,.png,.webp" />

                                    @if ($profile->photo_path)
                                        <div class="mt-3">
                                            <p class="mb-2 text-xs font-medium text-gray-600">
                                                Foto Saat Ini
                                            </p>
                                            <img src="{{ asset('storage/' . $profile->photo_path) }}"
                                                alt="Foto {{ $profile->village }}"
                                                class="h-32 w-full rounded-lg border border-gray-200 object-cover">
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- Profil, Sejarah Desa, Visi dan Misi  --}}
                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                                <div class="pb-2 border-b border-gray-300 sm:col-span-2">
                                    <x-ui.texts.section-title content="Profil dan Sejarah Desa" />
                                    <x-ui.texts.description
                                        content="Perbarui gambaran umum dan sejarah terbentuknya desa." />
                                </div>

                                {{-- Deskripsi --}}
                                <x-ui.forms.rich-text name="description" label="Deskripsi Desa"
                                    placeholder="Tuliskan gambaran umum desa..." :value="old('description', $profile->description)" required />

                                {{-- Sejarah --}}
                                <x-ui.forms.rich-text name="history" label="Sejarah Desa"
                                    placeholder="Tuliskan sejarah desa..." :value="old('history', $profile->history)" required />

                                {{-- Visi --}}
                                <x-ui.forms.rich-text name="vision" label="Visi Desa"
                                    placeholder="Tuliskan visi desa..." :value="old('vision', $profile->vision)" required />

                                {{-- Misi --}}
                                <x-ui.forms.rich-text name="mission" label="Misi Desa"
                                    placeholder="Tuliskan misi desa..." :value="old('mission', $profile->mission)" required />
                            </div>
                        </div>
                    </section>
                </fieldset>

                {{-- Footer --}}
                <div class="flex flex-col-reverse gap-3 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs text-gray-500">
                        Pastikan seluruh informasi profil desa yang diperbarui sudah benar.
                    </p>
                    <div class="flex flex-col-reverse gap-2 sm:flex-row">
                        <x-ui.buttons.button type="button" variant="info" onclick="window.history.back()">
                            Batal
                        </x-ui.buttons.button>
                        @can('update', $profile)
                            <x-ui.buttons.button type="submit" variant="success">
                                Simpan
                            </x-ui.buttons.button>
                        @endcan
                    </div>
                </div>
            </form>
        </x-ui.cards.card>
    </x-layouts.container>

</x-layouts.admin>
