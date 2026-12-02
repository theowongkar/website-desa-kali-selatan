{{-- Table --}}
<x-ui.tables.table :striped="true">
    {{-- Table Head --}}
    <x-slot:head>
        <tr>
            <th class="px-2 py-3 text-center">No.</th>
            <th class="px-2 py-3">NIK / Nama Penduduk</th>
            <th class="px-2 py-3">KK / Nama Kepala Keluarga</th>
            <th class="px-2 py-3">Dusun / RT / RW</th>
            <th class="px-2 py-3">Alamat</th>
            <th class="px-2 py-3 text-center">Status</th>
            <th class="px-2 py-3 text-center">Dibuat</th>
            <th class="px-2 py-3 text-center">Aksi</th>
        </tr>
    </x-slot:head>

    {{-- Table Body --}}
    @forelse ($residents as $resident)
        <tr class="transition-colors hover:bg-gray-50">
            <td class="px-2 py-1 text-center">{{ $residents->firstItem() + $loop->index }}</td>
            <td class="px-2 py-1">
                <p class="font-medium line-clamp-1">
                    {{ $resident->nik }}
                </p>
                <p class="text-gray-400 text-xs line-clamp-1">
                    {{ $resident->name }}
                </p>
            </td>
            <td class="px-2 py-1">
                @if ($resident->familyCard)
                    <p class="font-medium line-clamp-1">
                        {{ $resident->familyCard->no_kk }}
                    </p>
                    <p class="text-gray-400 text-xs line-clamp-1">
                        {{ $resident->familyCard->headOfFamily?->name ?? 'Belum ditentukan' }}
                    </p>
                @else
                    <p class="text-gray-400 text-xs">
                        Tidak terdaftar
                    </p>
                @endif
            </td>
            <td class="px-2 py-1">
                @if ($resident->familyCard)
                    <p class="font-medium line-clamp-1">
                        {{ $resident->familyCard->hamlet }}
                    </p>
                    <p class="text-gray-400 text-xs">
                        RT {{ $resident->familyCard->rt }}
                        / RW {{ $resident->familyCard->rw }}
                    </p>
                @else
                    <p class="text-gray-400 text-xs">
                        -
                    </p>
                @endif
            </td>
            <td class="px-2 py-1">
                @if ($resident->familyCard)
                    <p class="line-clamp-2">
                        {{ $resident->familyCard->address }}
                    </p>
                @else
                    <p class="text-gray-400 text-xs">
                        -
                    </p>
                @endif
            </td>
            <td class="px-2 py-1">
                <div class="flex items-center justify-center">
                    @if ($resident->status === 'Aktif')
                        <x-ui.badges.badge variant="success" size="sm">
                            Aktif
                        </x-ui.badges.badge>
                    @elseif ($resident->status === 'Pindah')
                        <x-ui.badges.badge variant="warning" size="sm">
                            Pindah
                        </x-ui.badges.badge>
                    @else
                        <x-ui.badges.badge size="sm">
                            Meninggal
                        </x-ui.badges.badge>
                    @endif
                </div>
            </td>
            <td class="px-2 py-1">
                <p class="text-gray-500 text-xs whitespace-nowrap">
                    {{ $resident->created_at->format('d M Y') }}
                </p>
            </td>

            {{-- Aksi --}}
            <td class="px-4 py-1">
                <div class="flex items-center justify-center gap-1">
                    {{-- Edit --}}
                    @can('update', $resident)
                        <a href="{{ route('admin.resident.edit', $resident) }}" title="Edit Data Penduduk"
                            aria-label="Edit penduduk {{ $resident->name }}"
                            class="rounded-lg p-1 text-gray-400 transition hover:bg-yellow-50 hover:text-yellow-600">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="size-5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </a>
                    @endcan

                    {{-- Hapus --}}
                    @can('delete', $resident)
                        <form action="{{ route('admin.resident.destroy', $resident) }}" method="POST"
                            onsubmit="return confirm('Apakah kamu yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" title="Hapus Data Penduduk"
                                aria-label="Hapus penduduk {{ $resident->name }}"
                                class="cursor-pointer rounded-lg p-1 text-gray-400 transition hover:bg-red-50 hover:text-red-600">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m14.74 9-.346 9m-4.788 0L9.26 9m10.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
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
            <td colspan="8" class="px-4 py-8 text-center">
                <x-ui.alerts.empty-state title="Belum ada penduduk" message="Data penduduk belum tersedia." />
            </td>
        </tr>
    @endforelse
</x-ui.tables.table>

{{-- Pagination --}}
@if ($residents->hasPages())
    <div class="p-4">
        {{ $residents->withQueryString()->links() }}
    </div>
@endif
