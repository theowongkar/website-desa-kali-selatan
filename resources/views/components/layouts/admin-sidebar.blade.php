{{-- Mobile Overlay --}}
<div x-cloak x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false"
    class="fixed inset-0 z-40 bg-black/70 lg:hidden"></div>

{{-- Sidebar --}}
<aside
    class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-gray-200 bg-gray-50 transition-transform duration-300 lg:translate-x-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" aria-label="Navigasi utama">
    {{-- Brand --}}
    <div class="flex h-16 shrink-0 items-center justify-between border-b border-gray-200 px-5">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <div class="bg-primary/90 p-2 rounded-lg">
                <img src="{{ $villageProfile->logo_path
                    ? asset('storage/' . $villageProfile->logo_path)
                    : asset('assets/images/minahasa-logo.png') }}"
                    alt="Logo Desa {{ $villageProfile->village }}" class="size-6 object-contain">
            </div>
            <div>
                <p class="text-sm font-bold text-gray-900">Sitemandesa</p>
                <p class="text-xs text-gray-500">Desa {{ $villageProfile->village }}</p>
            </div>
        </a>
        <button type="button" @click="sidebarOpen = false"
            class="rounded-lg p-2 text-gray-500 hover:bg-gray-100 lg:hidden" aria-label="Tutup sidebar">
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="m18 6-12 12M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- Navigation --}}
    @php
        $menus = [
            [
                'title' => 'Menu Utama',
                'items' => [
                    [
                        'label' => 'Dashboard',
                        'route' => 'dashboard',
                        'active' => ['dashboard'],
                    ],
                    [
                        'label' => 'Pengguna',
                        'ability' => 'viewAny',
                        'model' => \App\Models\User::class,
                        'route' => 'admin.user.index',
                        'active' => ['admin.user.*'],
                    ],
                ],
            ],
            [
                'title' => 'Manajemen Desa',
                'items' => [
                    [
                        'label' => 'Profil Desa',
                        'ability' => 'viewAny',
                        'model' => \App\Models\VillageProfile::class,
                        'route' => 'admin.village-profile.edit',
                        'active' => ['admin.village-profile.edit'],
                    ],
                    [
                        'label' => 'Struktur Organisasi',
                        'ability' => 'viewAny',
                        'model' => \App\Models\VillageOfficial::class,
                        'route' => 'admin.village-official.index',
                        'active' => ['admin.village-official.*'],
                    ],
                    [
                        'label' => 'Banner',
                        'ability' => 'viewAny',
                        'model' => \App\Models\VillageBanner::class,
                        'route' => 'admin.village-banner.index',
                        'active' => ['admin.village-banner.*'],
                    ],
                ],
            ],
            [
                'title' => 'Manajemen SDM',
                'items' => [
                    [
                        'label' => 'Kartu Keluarga',
                        'ability' => 'viewAny',
                        'model' => \App\Models\FamilyCard::class,
                        'route' => 'admin.family-card.index',
                        'active' => ['admin.family-card.*'],
                    ],
                    [
                        'label' => 'Penduduk',
                        'ability' => 'viewAny',
                        'model' => \App\Models\Resident::class,
                        'route' => 'admin.resident.index',
                        'active' => ['admin.resident.*'],
                    ],
                ],
            ],
            [
                'title' => 'Manajemen Konten',
                'items' => [
                    [
                        'label' => 'Postingan',
                        'ability' => 'viewAny',
                        'model' => \App\Models\Post::class,
                        'route' => 'admin.post.index',
                        'active' => ['admin.post.*'],
                    ],
                    [
                        'label' => 'Kategori Postingan',
                        'ability' => 'viewAny',
                        'model' => \App\Models\PostCategory::class,
                        'route' => 'admin.post-category.index',
                        'active' => ['admin.post-category.*'],
                    ],
                ],
            ],
            [
                'title' => 'Sistem',
                'items' => [
                    [
                        'label' => 'Profil Saya',
                        'route' => 'profile.edit',
                        'active' => ['profile.*'],
                    ],
                    [
                        'label' => 'Pengaturan',
                        'route' => 'home',
                        'active' => ['#'],
                    ],
                ],
            ],
        ];
    @endphp

    <nav class="flex-1 space-y-3 overflow-y-auto px-3 py-5">
        @foreach ($menus as $group)
            @php
                $visibleItems = collect($group['items'])->filter(function ($menu) {
                    if (!isset($menu['ability'], $menu['model'])) {
                        return true;
                    }

                    return auth()->user()?->can($menu['ability'], $menu['model']) ?? false;
                });
            @endphp

            {{-- Grup hanya tampil jika ada menu yang diizinkan --}}
            @if ($visibleItems->isNotEmpty())
                <div class="bg-white py-4 rounded-xl shadow-sm ring-1 ring-gray-200">
                    {{-- Judul Grup --}}
                    <p class="mb-2 px-4 text-xs font-semibold uppercase tracking-wider text-gray-500">
                        {{ $group['title'] }}
                    </p>

                    {{-- Menu Navigasi --}}
                    <div>
                        @foreach ($visibleItems as $menu)
                            @php
                                $active = Route::is(...$menu['active']);
                            @endphp

                            <a href="{{ route($menu['route']) }}" @click="sidebarOpen = false"
                                @class([
                                    'group flex items-center gap-2 px-4 py-1.5 text-sm font-medium transition-colors duration-200',
                                    'bg-primary/15 text-primary' => $active,
                                    'text-gray-900' => !$active,
                                ])
                                @if ($active) aria-current="page" @endif>

                                @if ($menu['label'] === 'Dashboard')
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="size-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                                    </svg>
                                @elseif ($menu['label'] === 'Pengguna')
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="size-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                    </svg>
                                @elseif ($menu['label'] === 'Profil Saya')
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="size-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                @elseif ($menu['label'] === 'Pengaturan')
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="size-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                @else
                                    <span
                                        class="size-1.5 shrink-0 rounded-full bg-current opacity-60 group-hover:bg-primary"></span>
                                @endif

                                <span>{{ $menu['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach
    </nav>

    {{-- Sidebar Footer --}}
    <div class="shrink-0 border-t border-gray-200 p-4">
        <div class="p-3 bg-white rounded-sm shadow-sm ring-1 ring-gray-200">
            <p class="text-xs font-semibold text-gray-800">Sitemandesa</p>
            <p class="mt-1 text-xs text-gray-600">Sistem Informasi Desa</p>
        </div>
    </div>
</aside>
