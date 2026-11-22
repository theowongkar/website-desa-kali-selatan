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

    {{-- Halaman Edit Postingan --}}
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

        {{-- Form Edit Postingan --}}
        <x-ui.cards.card class="p-5">
            <form action="{{ route('admin.post.update', $post->id) }}" method="POST" enctype="multipart/form-data">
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
                                    d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z" />
                            </svg>
                        </div>
                        <div>
                            <x-ui.texts.article-title content="Edit Postingan" />
                            <x-ui.texts.description
                                content="Perbarui informasi, konten, dan media pendukung postingan." />
                        </div>
                    </div>

                    {{-- Form Input --}}
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        {{-- Judul --}}
                        <div class="sm:col-span-2">
                            <x-ui.forms.input name="title" label="Judul Postingan"
                                placeholder="Masukkan judul postingan..." :value="old('title', $post->title)" required />
                        </div>

                        {{-- Kategori --}}
                        <x-ui.forms.select name="post_category_id" label="Kategori Postingan" required>
                            <option value="">Pilih Kategori</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('post_category_id', $post->post_category_id) === (string) $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </x-ui.forms.select>

                        {{-- Status --}}
                        <x-ui.forms.select name="status" label="Status Postingan" required>
                            <option value="Draf" @selected(old('status', $post->status) === 'Draf')>
                                Draf
                            </option>
                            <option value="Terbit" @selected(old('status', $post->status) === 'Terbit')>
                                Terbit
                            </option>
                            <option value="Arsip" @selected(old('status', $post->status) === 'Arsip')>
                                Arsip
                            </option>
                        </x-ui.forms.select>

                        {{-- Thumbnail --}}
                        <div>
                            <x-ui.forms.file-input name="thumbnail" label="Thumbnail Postingan"
                                placeholder="Pilih gambar thumbnail" hint="JPG, JPEG, PNG, WEBP (Maks. 2 MB)"
                                accept=".jpg,.jpeg,.png,.webp" />

                            @if ($post->thumbnail_path)
                                <div class="mt-3">
                                    <p class="mb-2 text-xs font-medium text-gray-600">
                                        Thumbnail Saat Ini
                                    </p>
                                    <img src="{{ asset('storage/' . $post->thumbnail_path) }}"
                                        alt="Thumbnail {{ $post->title }}"
                                        class="h-32 w-full rounded-lg border border-gray-200 object-cover">
                                </div>
                            @endif
                        </div>

                        {{-- Gambar Tambahan --}}
                        <div>
                            <x-ui.forms.file-input name="images" label="Gambar Tambahan"
                                placeholder="Pilih beberapa gambar" hint="JPG, JPEG, PNG, WEBP (Maks. 2 MB per gambar)"
                                accept=".jpg,.jpeg,.png,.webp" multiple />

                            @if ($post->images->isNotEmpty())
                                <div class="mt-3">
                                    <p class="mb-2 text-xs font-medium text-gray-600">
                                        Gambar Saat Ini
                                    </p>
                                    <div class="grid grid-cols-3 gap-2">
                                        @foreach ($post->images as $image)
                                            <img src="{{ asset('storage/' . $image->image_path) }}"
                                                alt="Gambar tambahan"
                                                class="h-20 w-full rounded-lg border border-gray-200 object-cover">
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>

                        {{-- Konten --}}
                        <div class="sm:col-span-2">
                            <x-ui.forms.rich-text name="content" label="Konten Postingan"
                                placeholder="Tulis konten postingan..." :value="old('content', $post->content)" required />
                        </div>
                    </div>
                </section>

                {{-- Footer --}}
                <div class="flex flex-col-reverse gap-3 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs text-gray-500">
                        Pastikan informasi dan konten postingan yang diperbarui sudah benar.
                    </p>
                    <div class="flex flex-col-reverse gap-2 sm:flex-row">
                        <x-ui.buttons.button type="button" variant="info"
                            onclick="window.location.href='{{ route('admin.post.index') }}'">
                            Batal
                        </x-ui.buttons.button>
                        <x-ui.buttons.button type="submit" variant="success">
                            Simpan Perubahan
                        </x-ui.buttons.button>
                    </div>
                </div>
            </form>
        </x-ui.cards.card>
    </x-layouts.container>

</x-layouts.admin>
