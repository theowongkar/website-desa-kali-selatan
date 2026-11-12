<x-layouts.public>

    {{-- Judul Halaman --}}
    <x-slot name="title">{{ $title }}</x-slot>

    <div class="min-h-screen bg-slate-50">

        {{-- ==========================================
             HEADER
        =========================================== --}}
        <header class="relative isolate overflow-hidden bg-gradient-to-br from-[#7f1717] via-[#B22222] to-[#941f1f]">

            {{-- Background Decoration --}}
            <div class="pointer-events-none absolute inset-0 -z-10 overflow-hidden opacity-10">
                <div class="absolute -right-20 -top-32 size-96 rounded-full border-[30px] border-white">
                </div>

                <div class="absolute -bottom-48 -left-20 size-96 rounded-full border-[30px] border-white">
                </div>

                <div class="absolute right-1/3 top-1/2 size-48 -translate-y-1/2 rounded-full bg-white/10 blur-3xl">
                </div>
            </div>

            <x-layouts.container>
                <div class="py-12 sm:py-16 lg:py-20">

                    <div class="max-w-3xl space-y-3">

                        <x-ui.badges.badge class="gap-2" variant="invisible">

                            <span class="size-2 rounded-full bg-emerald-300"></span>

                            Data Kependudukan Desa

                        </x-ui.badges.badge>

                        <h1 class="text-3xl font-bold tracking-tight text-white sm:text-4xl lg:text-5xl">
                            Infografis Penduduk
                        </h1>

                        <x-ui.texts.public-paragraph
                            content="Informasi statistik kependudukan desa yang disajikan secara visual, informatif, dan mudah dipahami."
                            class="max-w-2xl text-red-100" />

                    </div>
                </div>
            </x-layouts.container>
        </header>


        {{-- ==========================================
             RINGKASAN STATISTIK
        =========================================== --}}
        <section class="py-10 sm:py-12">

            <x-layouts.container>

                {{-- Section Heading --}}
                <div class="mb-6 space-y-1">
                    <x-ui.texts.public-subtitle title="Ringkasan Data" />

                    <x-ui.texts.public-title title="Statistik Kependudukan" />

                    <x-ui.texts.public-paragraph
                        content="Gambaran umum jumlah penduduk dan kepala keluarga di Desa Kali Selatan." />
                </div>


                {{-- Statistic Cards --}}
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                    {{-- Total Penduduk --}}
                    <x-ui.cards.card class="group relative overflow-hidden p-5">

                        <div
                            class="absolute right-0 top-0 size-24 rounded-bl-full bg-red-50 transition-colors duration-300 group-hover:bg-red-100">
                        </div>

                        <div class="relative flex items-start justify-between gap-3">

                            <div class="min-w-0">
                                <h3 class="text-sm font-medium text-slate-600">
                                    Total Penduduk
                                </h3>

                                <p class="mt-3 text-3xl font-bold tracking-tight text-slate-800 sm:text-4xl">
                                    {{ number_format($totalResidents, 0, ',', '.') }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Jiwa
                                </p>
                            </div>

                            <div
                                class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-red-50 text-primary">

                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-7">

                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />

                                </svg>
                            </div>
                        </div>

                        <div class="relative mt-5 h-1 overflow-hidden rounded-full bg-red-50">
                            <div class="h-full w-full rounded-full bg-red-500"></div>
                        </div>

                    </x-ui.cards.card>


                    {{-- Laki-laki --}}
                    <x-ui.cards.card class="group relative overflow-hidden p-5">

                        <div
                            class="absolute right-0 top-0 size-24 rounded-bl-full bg-blue-50 transition-colors duration-300 group-hover:bg-blue-100">
                        </div>

                        <div class="relative flex items-start justify-between gap-3">

                            <div class="min-w-0">
                                <h3 class="text-sm font-medium text-slate-600">
                                    Laki-laki
                                </h3>

                                <p class="mt-3 text-3xl font-bold tracking-tight text-slate-800 sm:text-4xl">
                                    {{ number_format($totalMaleResidents, 0, ',', '.') }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Jiwa
                                </p>
                            </div>

                            <div
                                class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">

                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-7">

                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M20 4h-6m6 0v6m0-6l-8 8m-2-2a6 6 0 110 12 6 6 0 010-12z" />

                                </svg>
                            </div>
                        </div>

                        <div class="relative mt-5 h-1 overflow-hidden rounded-full bg-blue-50">
                            <div class="h-full w-full rounded-full bg-blue-500"></div>
                        </div>

                    </x-ui.cards.card>


                    {{-- Kepala Keluarga --}}
                    <x-ui.cards.card class="group relative overflow-hidden p-5">

                        <div
                            class="absolute right-0 top-0 size-24 rounded-bl-full bg-amber-50 transition-colors duration-300 group-hover:bg-amber-100">
                        </div>

                        <div class="relative flex items-start justify-between gap-3">

                            <div class="min-w-0">
                                <h3 class="text-sm font-medium text-slate-600">
                                    Kepala Keluarga
                                </h3>

                                <p class="mt-3 text-3xl font-bold tracking-tight text-slate-800 sm:text-4xl">
                                    {{ number_format($totalHeadOfFamily, 0, ',', '.') }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Kartu Keluarga
                                </p>
                            </div>

                            <div
                                class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600">

                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-7">

                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 10l9-7 9 7v10a1 1 0 01-1 1H4a1 1 0 01-1-1V10zM9 21v-6h6v6" />

                                </svg>
                            </div>
                        </div>

                        <div class="relative mt-5 h-1 overflow-hidden rounded-full bg-amber-50">
                            <div class="h-full w-full rounded-full bg-amber-500"></div>
                        </div>

                    </x-ui.cards.card>


                    {{-- Perempuan --}}
                    <x-ui.cards.card class="group relative overflow-hidden p-5">

                        <div
                            class="absolute right-0 top-0 size-24 rounded-bl-full bg-pink-50 transition-colors duration-300 group-hover:bg-pink-100">
                        </div>

                        <div class="relative flex items-start justify-between gap-3">

                            <div class="min-w-0">
                                <h3 class="text-sm font-medium text-slate-600">
                                    Perempuan
                                </h3>

                                <p class="mt-3 text-3xl font-bold tracking-tight text-slate-800 sm:text-4xl">
                                    {{ number_format($totalFemaleResidents, 0, ',', '.') }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Jiwa
                                </p>
                            </div>

                            <div
                                class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-pink-50 text-pink-600">

                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-7">

                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 15a6 6 0 100-12 6 6 0 000 12zm0 0v6m-3-3h6" />

                                </svg>
                            </div>
                        </div>

                        <div class="relative mt-5 h-1 overflow-hidden rounded-full bg-pink-50">
                            <div class="h-full w-full rounded-full bg-pink-500"></div>
                        </div>

                    </x-ui.cards.card>

                </div>
            </x-layouts.container>
        </section>


        {{-- ==========================================
             KELOMPOK UMUR
        =========================================== --}}
        <section class="pb-10 sm:pb-12">

            <x-layouts.container>

                {{-- Section Heading --}}
                <div class="mb-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-primary">
                        Demografi
                    </p>

                    <h2 class="mt-1 text-xl font-bold tracking-tight text-slate-800 sm:text-2xl">
                        Kelompok Umur
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Komposisi penduduk berdasarkan kelompok umur dan jenis kelamin.
                    </p>
                </div>


                {{-- Chart Card --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6 lg:p-7">

                    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                        <div>
                            <h3 class="font-semibold text-slate-800">
                                Piramida Penduduk
                            </h3>

                            <p class="mt-1 text-xs text-slate-400">
                                Perbandingan jumlah penduduk laki-laki dan perempuan.
                            </p>
                        </div>

                        {{-- Legend --}}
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

                    <div class="relative h-[380px] w-full sm:h-[440px] lg:h-[480px]">
                        <canvas id="ageChart"></canvas>
                    </div>

                </div>
            </x-layouts.container>
        </section>


        {{-- ==========================================
             PEKERJAAN PENDUDUK
        =========================================== --}}
        <section class="pb-10 sm:pb-12">

            <x-layouts.container>

                {{-- Section Heading --}}
                <div class="mb-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-primary">
                        Sosial Ekonomi
                    </p>

                    <h2 class="mt-1 text-xl font-bold tracking-tight text-slate-800 sm:text-2xl">
                        Pekerjaan Penduduk
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Distribusi penduduk berdasarkan jenis pekerjaan.
                    </p>
                </div>


                {{-- Chart Card --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6 lg:p-7">

                    <div class="mb-6">
                        <h3 class="font-semibold text-slate-800">
                            Distribusi Pekerjaan
                        </h3>

                        <p class="mt-1 text-xs text-slate-400">
                            Jumlah penduduk aktif pada setiap jenis pekerjaan.
                        </p>
                    </div>

                    <div id="occupationChartWrapper" class="relative min-h-[350px] w-full">

                        <canvas id="occupationChart"></canvas>

                    </div>

                </div>

            </x-layouts.container>
        </section>


        {{-- ==========================================
             KARAKTERISTIK PENDUDUK
        =========================================== --}}
        <section class="pb-12 sm:pb-16">

            <x-layouts.container>

                {{-- Section Heading --}}
                <div class="mb-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-primary">
                        Data Sosial
                    </p>

                    <h2 class="mt-1 text-xl font-bold tracking-tight text-slate-800 sm:text-2xl">
                        Karakteristik Penduduk
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Informasi penduduk berdasarkan kategori sosial dan kesehatan.
                    </p>
                </div>


                {{-- Doughnut Charts --}}
                <div class="grid grid-cols-1 gap-5 lg:grid-cols-3">

                    {{-- Status Perkawinan --}}
                    <div
                        class="min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">

                        <div class="mb-5">
                            <h3 class="font-semibold text-slate-800">
                                Status Perkawinan
                            </h3>

                            <p class="mt-1 text-xs text-slate-400">
                                Distribusi berdasarkan status perkawinan.
                            </p>
                        </div>

                        <div class="relative mx-auto h-[280px] w-full max-w-md sm:h-[320px]">
                            <canvas id="maritalChart"></canvas>
                        </div>

                    </div>


                    {{-- Agama --}}
                    <div
                        class="min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">

                        <div class="mb-5">
                            <h3 class="font-semibold text-slate-800">
                                Agama
                            </h3>

                            <p class="mt-1 text-xs text-slate-400">
                                Distribusi penduduk berdasarkan agama.
                            </p>
                        </div>

                        <div class="relative mx-auto h-[280px] w-full max-w-md sm:h-[320px]">
                            <canvas id="religionChart"></canvas>
                        </div>

                    </div>


                    {{-- Golongan Darah --}}
                    <div
                        class="min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">

                        <div class="mb-5">
                            <h3 class="font-semibold text-slate-800">
                                Golongan Darah
                            </h3>

                            <p class="mt-1 text-xs text-slate-400">
                                Distribusi penduduk berdasarkan golongan darah.
                            </p>
                        </div>

                        <div class="relative mx-auto h-[280px] w-full max-w-md sm:h-[320px]">
                            <canvas id="bloodChart"></canvas>
                        </div>

                    </div>

                </div>

            </x-layouts.container>
        </section>

    </div>


    {{-- ==========================================
         CHART.JS
    =========================================== --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // ==========================================
            // DATA DARI CONTROLLER
            // ==========================================

            const chartData = {{ Illuminate\Support\Js::from($charts) }};


            // ==========================================
            // PALET WARNA
            // ==========================================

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


            // ==========================================
            // DEFAULT CHART
            // ==========================================

            Chart.defaults.font.family = 'Inter, sans-serif';
            Chart.defaults.font.size = 12;
            Chart.defaults.color = '#64748B';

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


            // ==========================================
            // FORMAT ANGKA
            // ==========================================

            function formatNumber(value) {
                return Number(value).toLocaleString('id-ID');
            }


            // ==========================================
            // 1. PIRAMIDA PENDUDUK
            // ==========================================

            const ageCanvas = document.getElementById('ageChart');

            if (ageCanvas) {

                const maleData = chartData.age.male.map(value => -Number(value));
                const femaleData = chartData.age.female.map(value => Number(value));

                // Skala kiri dan kanan dibuat simetris.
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


            // ==========================================
            // 2. PEKERJAAN PENDUDUK
            // ==========================================

            const occupationCanvas = document.getElementById('occupationChart');

            if (occupationCanvas) {

                const occupationCount = chartData.occupation.labels.length;

                // Tinggi mengikuti jumlah kategori pekerjaan.
                const occupationHeight = Math.max(
                    350,
                    occupationCount * 38 + 40
                );

                document.getElementById('occupationChartWrapper').style.height =
                    `${occupationHeight}px`;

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


            // ==========================================
            // FUNGSI DOUGHNUT CHART
            // ==========================================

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


            // ==========================================
            // 3. STATUS PERKAWINAN
            // ==========================================

            createDoughnutChart(
                'maritalChart',
                chartData.marital
            );


            // ==========================================
            // 4. AGAMA
            // ==========================================

            createDoughnutChart(
                'religionChart',
                chartData.religion
            );


            // ==========================================
            // 5. GOLONGAN DARAH
            // ==========================================

            createDoughnutChart(
                'bloodChart',
                chartData.blood
            );

        });
    </script>

</x-layouts.public>
