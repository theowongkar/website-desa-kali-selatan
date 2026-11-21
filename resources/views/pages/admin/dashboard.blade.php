<x-layouts.admin>

    {{-- Judul Halaman --}}
    <x-slot name="title">{{ $title }}</x-slot>

    {{-- Halaman Profil Desa --}}
    <x-layouts.container layout="admin" class="space-y-5">
        {{-- Header --}}
        <section>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
                {{-- Welcome Card --}}
                <x-ui.cards.card class="relative isolate p-5 bg-primary hover:translate-y-0 xl:col-span-2">
                    <div class="pointer-events-none absolute inset-0 -z-10 overflow-hidden opacity-10">
                        <div
                            class="absolute -right-20 -top-32 size-64 rounded-full border-28 border-white transition-transform duration-200 group-hover:scale-110">
                        </div>
                        <div
                            class="absolute -bottom-48 -left-20 size-64 rounded-full border-28 border-white transition-transform duration-200 group-hover:scale-110">
                        </div>
                        <div
                            class="absolute right-1/3 top-1/2 size-48 -translate-y-1/2 rounded-full bg-white/10 blur-3xl">
                        </div>
                    </div>
                    <div>
                        <x-ui.texts.eyebrow variant="inverse" content="Sistem Informasi Desa" />
                        <x-ui.texts.subtitle variant="muted" content="Desa Kali Selatan" class="mt-5 mb-2" />
                        <x-ui.texts.description variant="muted"
                            content="Kelola informasi, administrasi kependudukan,
                            pelayanan masyarakat, dan transparansi
                            informasi desa melalui satu sistem terintegrasi."
                            class="max-w-xl" />
                    </div>
                </x-ui.cards.card>

                {{-- Informasi Sistem --}}
                <x-ui.cards.card class="p-5 hover:translate-y-0">
                    <x-ui.texts.article-title content="Informasi Sistem" />
                    <div class="mt-4 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Status Sistem</span>
                            <span class="flex items-center gap-2 text-sm font-medium text-green-700">
                                <span class="size-2 rounded-full bg-green-600"></span>
                                Aktif
                            </span>
                        </div>
                        <div class="flex items-center justify-between gap-7">
                            <span class="text-sm text-gray-500 shrink-0">Tanggal</span>
                            <span class="truncate text-sm font-medium text-gray-800">
                                <x-ui.texts.current-time format="d/m/Y, H:i:s" />
                            </span>
                        </div>
                        <div class="flex items-center justify-between gap-7">
                            <span class="text-sm text-gray-600 shrink-0">Nama Desa</span>
                            <span class="truncate text-sm font-medium text-gray-800">{{ $villageName }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-7">
                            <span class="text-sm text-gray-600 shrink-0">Kepala Desa</span>
                            <span class="truncate text-sm font-medium text-gray-800">{{ $villageHead }}</span>
                        </div>
                    </div>
                </x-ui.cards.card>
            </div>
        </section>

        {{-- Statistik --}}
        <section class="space-y-4">
            {{-- Pengguna --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                {{-- Total User --}}
                <x-ui.cards.simple-statistic-card title="Total User" :value="$totalUsers" description="Jumlah seluruh user"
                    color="blue">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-7">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                </x-ui.cards.simple-statistic-card>

                {{-- Total User Aktif --}}
                <x-ui.cards.simple-statistic-card title="Total User Aktif" :value="$totalActiveUsers"
                    description="Jumlah seluruh user aktif" color="green">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-7">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                </x-ui.cards.simple-statistic-card>

                {{-- Total User Tidak Aktif --}}
                <x-ui.cards.simple-statistic-card title="Total User Tidak Aktif" :value="$totalInactiveUsers"
                    description="Jumlah seluruh user tidak aktif" color="red">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-7">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                </x-ui.cards.simple-statistic-card>
            </div>

            {{-- Kependudukan --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-6">
                {{-- Total Penduduk --}}
                <div class="min-w-0 col-span-1 xl:col-span-2">
                    <x-ui.cards.statistic-card title="Total Penduduk" :value="$totalResidents" description="Jiwa"
                        color="red">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-7">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 1-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                        </svg>
                    </x-ui.cards.statistic-card>
                </div>

                {{-- Kepala Keluarga --}}
                <div class="min-w-0 col-span-1 xl:col-span-2">
                    <x-ui.cards.statistic-card title="Kepala Keluarga" :value="$totalHeadOfFamily" description="Jiwa"
                        color="amber">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-7">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                        </svg>
                    </x-ui.cards.statistic-card>
                </div>

                {{-- Laki-laki --}}
                <div class="min-w-0">
                    <x-ui.cards.statistic-card title="Laki-laki" :value="$totalMaleResidents" description="Jiwa" color="blue">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-7">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M20 4h-6m6 0v6m0-6l-8 8m-2-2a6 6 0 110 12 6 6 0 010-12z" />
                        </svg>
                    </x-ui.cards.statistic-card>
                </div>

                {{-- Perempuan --}}
                <div class="min-w-0">
                    <x-ui.cards.statistic-card title="Perempuan" :value="$totalFemaleResidents" description="Jiwa" color="pink">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="size-7">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 15a6 6 0 100-12 6 6 0 000 12zm0 0v6m-3-3h6" />
                        </svg>
                    </x-ui.cards.statistic-card>
                </div>
            </div>

            {{-- Chart Penduduk --}}
            <div class="grid grid-cols-1 gap-4 xl:grid-cols-5">
                {{-- Piramida Penduduk --}}
                <div class="min-w-0 xl:col-span-3">
                    <x-ui.cards.card class="h-full min-w-0 p-5">
                        <div class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <x-ui.texts.article-title content="Piramida Penduduk" />
                                <x-ui.texts.description
                                    content="Perbandingan jumlah penduduk laki-laki dan perempuan berdasarkan kelompok umur." />
                            </div>
                            <div class="flex flex-wrap items-center gap-4 text-xs font-medium text-slate-600">
                                <span class="inline-flex items-center gap-2">
                                    <span class="size-2.5 rounded-full bg-blue-500"></span>
                                    Laki-laki
                                </span>
                                <span class="inline-flex items-center gap-2">
                                    <span class="size-2.5 rounded-full bg-pink-500"></span>
                                    Perempuan
                                </span>
                            </div>
                        </div>
                        <div class="relative h-80 w-full sm:h-96">
                            <canvas id="ageChart"></canvas>
                        </div>
                    </x-ui.cards.card>
                </div>

                {{-- Distribusi Pekerjaan --}}
                <div class="min-w-0 xl:col-span-2">
                    <x-ui.cards.card class="h-full min-w-0 p-5">
                        <div class="mb-5">
                            <x-ui.texts.article-title content="Distribusi Pekerjaan" />
                            <x-ui.texts.description content="Jumlah penduduk berdasarkan jenis pekerjaan." />
                        </div>
                        <div id="occupationChartWrapper" class="relative min-h-80 w-full">
                            <canvas id="occupationChart"></canvas>
                        </div>
                    </x-ui.cards.card>
                </div>
            </div>

            {{-- Demografi Penduduk --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                {{-- Status Perkawinan --}}
                <x-ui.cards.card class="min-w-0 sm:col-span-2 xl:col-span-1 overflow-hidden p-5">
                    <div class="mb-5">
                        <x-ui.texts.article-title content="Status Perkawinan" />
                        <x-ui.texts.description content="Distribusi penduduk berdasarkan status perkawinan." />
                    </div>
                    <div class="relative mx-auto h-64 w-full max-w-sm">
                        <canvas id="maritalChart"></canvas>
                    </div>
                </x-ui.cards.card>

                {{-- Agama --}}
                <x-ui.cards.card class="min-w-0 overflow-hidden p-5">
                    <div class="mb-5">
                        <x-ui.texts.article-title content="Agama" />
                        <x-ui.texts.description content="Distribusi penduduk berdasarkan agama." />
                    </div>
                    <div class="relative mx-auto h-64 w-full max-w-sm">
                        <canvas id="religionChart"></canvas>
                    </div>
                </x-ui.cards.card>

                {{-- Golongan Darah --}}
                <x-ui.cards.card class="min-w-0 overflow-hidden p-5">
                    <div class="mb-5">
                        <x-ui.texts.article-title content="Golongan Darah" />
                        <x-ui.texts.description content="Distribusi penduduk berdasarkan golongan darah." />
                    </div>
                    <div class="relative mx-auto h-64 w-full max-w-sm">
                        <canvas id="bloodChart"></canvas>
                    </div>
                </x-ui.cards.card>
            </div>

            {{-- Postingan --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                {{-- Total Postingan --}}
                <x-ui.cards.simple-statistic-card title="Total Postingan" :value="$totalPosts"
                    description="Jumlah seluruh postingan" color="blue">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-7">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                </x-ui.cards.simple-statistic-card>

                {{-- Total Draf --}}
                <x-ui.cards.simple-statistic-card title="Total Draf" :value="$totalDraftPosts"
                    description="Jumlah seluruh postingan draf" color="orange">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-7">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                </x-ui.cards.simple-statistic-card>

                {{-- Total Terbit --}}
                <x-ui.cards.simple-statistic-card title="Total Terbit" :value="$totalPublishedPosts"
                    description="Jumlah seluruh postingan terbit" color="green">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-7">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                </x-ui.cards.simple-statistic-card>

                {{-- Total Arsip --}}
                <x-ui.cards.simple-statistic-card title="Total Arsip" :value="$totalArchivedPosts"
                    description="Jumlah seluruh postingan arsip" color="yellow">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-7">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                </x-ui.cards.simple-statistic-card>
            </div>
        </section>

        {{-- Aktivitas Terbaru --}}
        <section>
            <x-ui.cards.card class="min-w-0 p-5 hover:translate-y-0">
                <div class="mb-5 pb-3 border-b border-gray-200">
                    <x-ui.texts.article-title content="Aktivitas Terbaru" />
                    <x-ui.texts.description content="Ringkasan aktivitas pengelolaan sistem." />
                </div>
                <x-ui.alerts.empty-state title="Belum ada aktivitas"
                    message="Aktivitas terbaru akan ditampilkan di sini." class="hover:translate-y-0" />
            </x-ui.cards.card>
        </section>
    </x-layouts.container>

    {{-- Script --}}
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const chartData = {{ Illuminate\Support\Js::from($charts) }};

                // Pallet Warna
                const palette = [
                    '#B22222',
                    '#3B82F6',
                    '#D4AF37',
                    '#16A34A',
                    '#9333EA',
                    '#EA580C',
                    '#0891B2',
                    '#DB2777',
                    '#64748B',
                ];
                const maleColor = '#3B82F6';
                const femaleColor = '#EC4899';
                const primaryColor = '#B22222';

                // Default Chart
                Chart.defaults.font.family = 'Plus Jakarta Sans, sans-serif';
                Chart.defaults.font.size = 12;
                Chart.defaults.color = '#4B5563';
                const commonOptions = {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: {
                        duration: 800,
                        easing: 'easeOutQuart',
                    },
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                pointStyle: 'circle',
                                boxWidth: 8,
                                boxHeight: 8,
                                padding: 20,
                                color: '#475569',
                                font: {
                                    size: 11,
                                    weight: '500',
                                },
                            },
                        },
                        tooltip: {
                            backgroundColor: '#1E293B',
                            titleColor: '#FFFFFF',
                            bodyColor: '#E2E8F0',
                            padding: 12,
                            cornerRadius: 8,
                            displayColors: true,
                            boxPadding: 4,
                        },
                    },
                };

                // Format Angka
                function formatNumber(value) {
                    return Number(value).toLocaleString('id-ID');
                }

                // Piramida Penduduk
                const ageCanvas = document.getElementById('ageChart');
                if (ageCanvas) {
                    const maleData = chartData.age.male.map(value => -Number(value));
                    const femaleData = chartData.age.female.map(value => Number(value));
                    const maxAgeCount = Math.max(
                        1,
                        ...chartData.age.male.map(Number),
                        ...chartData.age.female.map(Number)
                    );
                    const ageAxisLimit = Math.ceil(maxAgeCount * 1.15);
                    new Chart(ageCanvas, {
                        type: 'bar',
                        data: {
                            labels: chartData.age.labels,
                            datasets: [{
                                    label: 'Laki-laki',
                                    data: maleData,
                                    backgroundColor: maleColor,
                                    hoverBackgroundColor: '#2563EB',
                                    borderRadius: 4,
                                    borderSkipped: false,
                                    barThickness: 20,
                                    grouped: false,
                                },
                                {
                                    label: 'Perempuan',
                                    data: femaleData,
                                    backgroundColor: femaleColor,
                                    hoverBackgroundColor: '#DB2777',
                                    borderRadius: 4,
                                    borderSkipped: false,
                                    barThickness: 20,
                                    grouped: false,
                                },
                            ],
                        },
                        options: {
                            ...commonOptions,
                            indexAxis: 'y',
                            layout: {
                                padding: {
                                    top: 8,
                                    bottom: 8,
                                    left: 4,
                                    right: 4,
                                },
                            },
                            plugins: {
                                ...commonOptions.plugins,
                                legend: {
                                    display: false,
                                },
                                tooltip: {
                                    ...commonOptions.plugins.tooltip,
                                    callbacks: {
                                        label: function(context) {
                                            return `${context.dataset.label}: ${formatNumber(Math.abs(context.raw))} jiwa`;
                                        },
                                    },
                                },
                            },
                            scales: {
                                x: {
                                    min: -ageAxisLimit,
                                    max: ageAxisLimit,
                                    grid: {
                                        color: function(context) {
                                            return context.tick.value === 0 ?
                                                '#94A3B8' :
                                                '#F1F5F9';
                                        },
                                        lineWidth: function(context) {
                                            return context.tick.value === 0 ? 1.5 : 1;
                                        },
                                    },
                                    border: {
                                        display: false,
                                    },
                                    ticks: {
                                        color: '#64748B',
                                        precision: 0,
                                        padding: 8,

                                        callback: function(value) {
                                            return formatNumber(Math.abs(value));
                                        },
                                    },
                                },
                                y: {
                                    offset: true,
                                    grid: {
                                        display: false,
                                    },
                                    border: {
                                        display: false,
                                    },
                                    ticks: {
                                        color: '#475569',
                                        padding: 8,
                                        font: {
                                            size: 11,
                                            weight: '500',
                                        },
                                    },
                                },
                            },
                        },
                    });
                }

                // Pekerjaan Penduduk
                const occupationCanvas = document.getElementById('occupationChart');
                if (occupationCanvas) {
                    const occupationCount = chartData.occupation.labels.length;
                    const occupationHeight = Math.max(
                        22,
                        occupationCount * 2.375 + 2.5
                    );
                    document.getElementById('occupationChartWrapper').style.height =
                        `${occupationHeight}rem`;
                    new Chart(occupationCanvas, {
                        type: 'bar',
                        data: {
                            labels: chartData.occupation.labels,
                            datasets: [{
                                label: 'Jumlah Penduduk',
                                data: chartData.occupation.data,
                                backgroundColor: primaryColor,
                                hoverBackgroundColor: '#941F1F',
                                borderRadius: 5,
                                borderSkipped: false,
                                maxBarThickness: 26,
                            }, ],
                        },
                        options: {
                            ...commonOptions,
                            indexAxis: 'y',
                            plugins: {
                                ...commonOptions.plugins,
                                legend: {
                                    display: false,
                                },
                                tooltip: {
                                    ...commonOptions.plugins.tooltip,
                                    callbacks: {
                                        label: function(context) {
                                            return ` ${formatNumber(context.raw)} jiwa`;
                                        },
                                    },
                                },
                            },
                            scales: {
                                x: {
                                    beginAtZero: true,
                                    grid: {
                                        color: '#F1F5F9',
                                    },
                                    border: {
                                        display: false,
                                    },
                                    ticks: {
                                        precision: 0,
                                        padding: 8,
                                    },
                                },
                                y: {
                                    offset: true,
                                    grid: {
                                        display: false,
                                    },
                                    border: {
                                        display: false,
                                    },
                                    ticks: {
                                        color: '#475569',
                                        padding: 8,
                                        font: {
                                            size: 11,
                                            weight: '500',
                                        },
                                    },
                                },
                            },
                        },
                    });
                }

                // Fungsi DoughnutChart
                function createDoughnutChart(canvasId, dataset) {
                    const canvas = document.getElementById(canvasId);
                    if (!canvas) return;
                    new Chart(canvas, {
                        type: 'doughnut',
                        data: {
                            labels: dataset.labels,
                            datasets: [{
                                data: dataset.data,
                                backgroundColor: palette,
                                hoverOffset: 7,
                                borderWidth: 3,
                                borderColor: '#FFFFFF',
                                borderRadius: 3,
                                spacing: 2,
                            }, ],
                        },
                        options: {
                            ...commonOptions,
                            cutout: '68%',
                            layout: {
                                padding: 8,
                            },
                            plugins: {
                                ...commonOptions.plugins,
                                legend: {
                                    ...commonOptions.plugins.legend,
                                    position: 'bottom',
                                },
                            },
                        },
                    });
                }

                // Status Perkawinan
                createDoughnutChart(
                    'maritalChart',
                    chartData.marital
                );

                // Agama
                createDoughnutChart(
                    'religionChart',
                    chartData.religion
                );

                // Golongan Darah
                createDoughnutChart(
                    'bloodChart',
                    chartData.blood
                );

            });
        </script>
    @endpush

</x-layouts.admin>
