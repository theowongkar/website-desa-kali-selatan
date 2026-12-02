{{-- Table --}}
<x-ui.tables.table :striped="true">
    {{-- Table Head --}}
    <x-slot:head>
        <tr>
            <th class="px-2 py-3 text-center">No.</th>
            <th class="px-2 py-3">Banner Hero</th>
            <th class="px-2 py-3 text-center">Aksi</th>
        </tr>
    </x-slot:head>

    {{-- Table Body --}}
    @forelse ($villageBanners as $banner)
        <tr class="transition-colors hover:bg-gray-50">
            <td class="px-2 py-1 text-center">{{ $loop->iteration }}</td>
            <td class="px-2 py-1">
                <div class="flex items-center gap-3">
                    <img src="{{ $banner->image_path ? asset('storage/' . $banner->image_path) : asset('assets/images/image-placeholder.jpg') }}"
                        alt="Banner {{ $banner->title }}" class="h-14 w-24 shrink-0 rounded-lg object-cover">
                    <div class="min-w-0">
                        <p class="line-clamp-1 font-medium text-gray-800">
                            {{ $banner->title }}
                        </p>
                        <p class="text-xs text-gray-400">
                            {{ $banner->created_at->format('d M Y') }}
                        </p>
                    </div>
                </div>
            </td>

            {{-- Aksi --}}
            <td class="px-4 py-1">
                <div class="flex items-center justify-center gap-1">
                    {{-- Edit --}}
                    @can('update', $banner)
                        <a href="{{ route('admin.village-banner.edit', $banner) }}" title="Edit Banner"
                            aria-label="Edit banner {{ $banner->title }}"
                            class="rounded-lg p-1 text-gray-400 transition hover:bg-yellow-50 hover:text-yellow-600">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="size-5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </a>
                    @endcan

                    {{-- Hapus --}}
                    @can('delete', $banner)
                        <form action="{{ route('admin.village-banner.destroy', $banner) }}" method="POST"
                            onsubmit="return confirm('Apakah kamu yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" title="Hapus Banner" aria-label="Hapus banner {{ $banner->title }}"
                                class="cursor-pointer rounded-lg p-1 text-gray-400 transition hover:bg-red-50 hover:text-red-600">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                            </button>
                        </form>
                    @endcan
                </div>
            </td>
        </tr>
    @empty
        {{-- Empty State --}}
        <tr>
            <td colspan="3" class="px-4 py-8 text-center">
                <x-ui.alerts.empty-state title="Belum ada banner hero"
                    message="Banner untuk halaman beranda belum tersedia." />
            </td>
        </tr>
    @endforelse
</x-ui.tables.table>
