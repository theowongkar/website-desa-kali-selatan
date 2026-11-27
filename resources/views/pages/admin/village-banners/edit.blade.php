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
                                    d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                            </svg>
                        </div>
                        <div>
                            <x-ui.texts.article-title content="Edit Banner Hero" />
                            <x-ui.texts.description
                                content="Perbarui banner untuk ditampilkan pada bagian hero halaman beranda." />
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
                        <x-ui.buttons.button type="button" variant="info"
                            onclick="window.location.href='{{ route('admin.village-banner.index') }}'">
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
