<x-layouts.admin>

    {{-- Judul Halaman --}}
    <x-slot name="title">{{ $title }}</x-slot>

    {{-- Halaman Edit Banner Hero --}}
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

        {{-- Form Edit Banner Hero --}}
        <x-ui.cards.card class="p-5">

            <form action="{{ route('admin.village-banner.update', $villageBanner->id) }}" method="POST"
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
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </div>

                        <div>
                            <x-ui.texts.article-title content="Edit Banner Hero" />

                            <x-ui.texts.description
                                content="Perbarui judul dan gambar banner yang ditampilkan pada bagian hero halaman beranda." />
                        </div>
                    </div>

                    {{-- Form Input --}}
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                        {{-- Judul Banner --}}
                        <div class="sm:col-span-2">
                            <x-ui.forms.input name="title" label="Judul Banner" placeholder="Masukkan judul banner..."
                                :value="old('title', $villageBanner->title)" required />
                        </div>

                        {{-- Gambar Banner --}}
                        <div class="sm:col-span-2">

                            <x-ui.forms.file-input name="image" label="Gambar Banner"
                                placeholder="Pilih gambar banner baru" hint="JPG, JPEG, PNG, WEBP (Maks. 2 MB)"
                                accept=".jpg,.jpeg,.png,.webp" />

                            {{-- Gambar Saat Ini --}}
                            <div class="mt-3">

                                <p class="mb-2 text-xs font-medium text-gray-600">
                                    Gambar Saat Ini
                                </p>

                                <img src="{{ $villageBanner->image_path
                                    ? asset('storage/' . $villageBanner->image_path)
                                    : asset('assets/images/image-placeholder.jpg') }}"
                                    alt="Banner {{ $villageBanner->title }}"
                                    class="h-32 w-full max-w-md rounded-lg border border-gray-200 object-cover">

                            </div>
                        </div>

                    </div>

                </section>

                {{-- Footer --}}
                <div class="flex flex-col-reverse gap-3 py-4 sm:flex-row sm:items-center sm:justify-between">

                    <p class="text-xs text-gray-500">
                        Pastikan judul dan gambar banner yang diperbarui sudah benar.
                    </p>

                    <div class="flex flex-col-reverse gap-2 sm:flex-row">

                        {{-- Batal --}}
                        <x-ui.buttons.button type="button" variant="info"
                            onclick="window.location.href='{{ route('admin.village-banner.index') }}'">
                            Batal
                        </x-ui.buttons.button>

                        {{-- Simpan --}}
                        <x-ui.buttons.button type="submit" variant="success">
                            Simpan
                        </x-ui.buttons.button>

                    </div>
                </div>

            </form>

        </x-ui.cards.card>

    </x-layouts.container>

</x-layouts.admin>
