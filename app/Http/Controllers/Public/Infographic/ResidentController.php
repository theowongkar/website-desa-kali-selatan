<?php

namespace App\Http\Controllers\Public\Infographic;

use App\Http\Controllers\Controller;
use App\Models\FamilyCard;
use App\Models\Resident;
use App\Models\VillageProfile;
use Carbon\Carbon;

class ResidentController extends Controller
{
    public function index()
    {
        // Judul Halaman
        $title = 'Infografis Penduduk';

        // Ambil seluruh penduduk aktif
        $activeResidents = Resident::query()
            ->where('status', 'Aktif')
            ->get([
                'gender',
                'date_of_birth',
                'occupation',
                'marital_status',
                'religion',
                'blood_type',
            ]);

        // Total Penduduk
        $totalResidents = $activeResidents->count();

        // Total Penduduk Laki-laki
        $totalMaleResidents = $activeResidents
            ->where('gender', 'Laki-laki')
            ->count();

        // Total Penduduk Perempuan
        $totalFemaleResidents = $activeResidents
            ->where('gender', 'Perempuan')
            ->count();

        // Total Kepala Keluarga
        $totalHeadOfFamily = FamilyCard::query()
            ->where('status', 'Aktif')
            ->whereNotNull('head_of_family_id')
            ->count();

        // Kelompok Umur
        $ageRanges = [
            '0–5 Tahun' => [0, 5],
            '6–12 Tahun' => [6, 12],
            '13–17 Tahun' => [13, 17],
            '18–25 Tahun' => [18, 25],
            '26–35 Tahun' => [26, 35],
            '36–45 Tahun' => [36, 45],
            '46–55 Tahun' => [46, 55],
            '56–65 Tahun' => [56, 65],
            'Di atas 65 Tahun' => [66, PHP_INT_MAX],
        ];

        $ageGroups = collect($ageRanges)->map(
            function ($range) use ($activeResidents) {

                $residents = $activeResidents->filter(
                    function ($resident) use ($range) {
                        $age = Carbon::parse(
                            $resident->date_of_birth
                        )->age;

                        return $age >= $range[0]
                            && $age <= $range[1];
                    }
                );

                return [
                    'male' => $residents
                        ->where('gender', 'Laki-laki')
                        ->count(),

                    'female' => $residents
                        ->where('gender', 'Perempuan')
                        ->count(),
                ];
            }
        );

        // Berdasarkan Pekerjaan
        $occupations = $activeResidents
            ->groupBy(fn($resident) => filled($resident->occupation)
                ? trim($resident->occupation)
                : 'Tidak Diketahui')
            ->map(fn($group) => $group->count())
            ->sortDesc();

        // Berdasarkan Perkawinan
        $maritalStatuses = $activeResidents
            ->groupBy(fn($resident) => $resident->marital_status
                ?: 'Tidak Diketahui')
            ->map(fn($group) => $group->count())
            ->sortDesc();

        // Berdasarkan Agama
        $religions = $activeResidents
            ->groupBy(fn($resident) => filled($resident->religion)
                ? trim($resident->religion)
                : 'Tidak Diketahui')
            ->map(fn($group) => $group->count())
            ->sortDesc();

        // Berdasarkan Golongan Darah
        $bloodTypes = $activeResidents
            ->groupBy(fn($resident) => $resident->blood_type
                ?: 'Tidak Diketahui')
            ->map(fn($group) => $group->count())
            ->sortDesc();

        // Data Grafik
        $charts = [
            'age' => [
                'labels' => $ageGroups->keys()->values(),
                'male' => $ageGroups->pluck('male')->values(),
                'female' => $ageGroups->pluck('female')->values(),
            ],

            'occupation' => [
                'labels' => $occupations->keys()->values(),
                'data' => $occupations->values(),
            ],

            'marital' => [
                'labels' => $maritalStatuses->keys()->values(),
                'data' => $maritalStatuses->values(),
            ],

            'religion' => [
                'labels' => $religions->keys()->values(),
                'data' => $religions->values(),
            ],

            'blood' => [
                'labels' => $bloodTypes->keys()->values(),
                'data' => $bloodTypes->values(),
            ],
        ];

        // Profil Desa
        $villageProfile = VillageProfile::first() ?? VillageProfile::defaultProfile();

        return view(
            'pages.public.infographics.resident',
            compact(
                'title',
                'totalResidents',
                'totalMaleResidents',
                'totalFemaleResidents',
                'totalHeadOfFamily',
                'charts',
                'villageProfile',
            )
        );
    }
}
