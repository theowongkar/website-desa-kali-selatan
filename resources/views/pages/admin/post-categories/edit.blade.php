<x-layouts.admin>

    {{-- Judul Halaman --}}
    <x-slot name="title">{{ $title }}</x-slot>

    {{-- Halaman Edit Kategori Postingan --}}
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

        {{-- Form Edit Kategori Postingan --}}
        <x-ui.cards.card class="p-5">
            <form action="{{ route('admin.post-category.update', $postCategory) }}" method="POST">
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
                                    d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
                            </svg>
                        </div>
                        <div>
                            <x-ui.texts.article-title content="Edit Kategori Postingan" />
                            <x-ui.texts.description
                                content="Perbarui kategori untuk mengelompokkan postingan berdasarkan topik atau jenis informasi." />
                        </div>
                    </div>

                    {{-- Form Input --}}
                    <div class="grid grid-cols-1 gap-5">
                        {{-- Nama Kategori --}}
                        <x-ui.forms.input name="name" label="Nama Kategori" placeholder="Masukkan nama kategori..."
                            :value="old('name', $postCategory->name)" required />

                        {{-- Deskripsi --}}
                        <x-ui.forms.textarea name="description" label="Deskripsi Kategori"
                            placeholder="Masukkan deskripsi kategori..." :value="old('description', $postCategory->description)" />
                    </div>
                </section>

                {{-- Footer --}}
                <div class="flex flex-col-reverse gap-3 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs text-gray-500">
                        Pastikan perubahan informasi kategori yang dimasukkan sudah benar.
                    </p>
                    <div class="flex flex-col-reverse gap-2 sm:flex-row">
                        <x-ui.buttons.button type="button" variant="info"
                            onclick="window.location.href='{{ route('admin.post-category.index') }}'">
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
