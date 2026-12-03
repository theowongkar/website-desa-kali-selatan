<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FamilyCard;
use App\Models\Post;
use App\Models\Resident;
use App\Models\User;
use App\Models\VillageOfficial;
use App\Models\VillageProfile;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function dashboard()
    {
        // Judul Halaman
        $title = 'Dashboard';

        // Data Informasi
        $informations = $this->getInformationData();

        // Data Pengguna
        $users = $this->getUserData();

        // Data Kependudukan
        $residents = $this->getResidentData();

        // Data Postingan
        $posts = $this->getPostData();

        // Profil Desa
        $villageProfile = VillageProfile::first() ?? VillageProfile::defaultProfile();

        return view(
            'pages.admin.dashboard',
            array_merge(
                ['title' => $title],
                ['villageProfile' => $villageProfile],
                $informations,
                $users,
                $residents,
                $posts,
            )
        );
    }

    private function getInformationData(): array
    {
        return [
            'villageName' => VillageProfile::value('village') ?? 'Desa',
            'villageHead' => VillageOfficial::where('position', 'Kepala Desa')->value('name'),
        ];
    }

    private function getUserData(): array
    {
        return [
            'totalUsers' => User::count(),
            'totalActiveUsers' => User::where('status', true)->count(),
            'totalInactiveUsers' => User::where('status', false)->count(),
        ];
    }

    private function getResidentData(): array
    {
        // Penduduk Aktif
        $residents = Resident::query()
            ->where('status', 'Aktif')
            ->get([
                'date_of_birth',
                'gender',
                'blood_type',
                'religion',
                'marital_status',
                'occupation',
            ]);

        // Statistik Penduduk
        $statistics = [
            'totalResidents' => $residents->count(),

            'totalMaleResidents' => $residents
                ->where('gender', 'Laki-laki')
                ->count(),

            'totalFemaleResidents' => $residents
                ->where('gender', 'Perempuan')
                ->count(),

            'totalHeadOfFamily' => FamilyCard::query()
                ->where('status', 'Aktif')
                ->whereNotNull('head_of_family_id')
                ->count(),
        ];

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
            function ($range) use ($residents) {
                $ageGroup = $residents->filter(
                    function ($resident) use ($range) {
                        if (! $resident->date_of_birth) {
                            return false;
                        }

                        $age = Carbon::parse(
                            $resident->date_of_birth
                        )->age;

                        return $age >= $range[0]
                            && $age <= $range[1];
                    }
                );

                return [
                    'male' => $ageGroup
                        ->where('gender', 'Laki-laki')
                        ->count(),

                    'female' => $ageGroup
                        ->where('gender', 'Perempuan')
                        ->count(),
                ];
            }
        );

        // Distribusi Penduduk
        $distributions = [];

        foreach (
            [
                'occupation' => 'occupations',
                'marital_status' => 'maritalStatuses',
                'religion' => 'religions',
                'blood_type' => 'bloodTypes',
            ] as $attribute => $key
        ) {
            $distributions[$key] = $residents
                ->groupBy(function ($resident) use ($attribute) {
                    $value = $resident->{$attribute};

                    return filled($value)
                        ? trim($value)
                        : 'Tidak Diketahui';
                })
                ->map(fn($group) => $group->count())
                ->sortDesc();
        }

        // Data Grafik
        $charts = [
            'age' => [
                'labels' => $ageGroups->keys()->values(),
                'male' => $ageGroups->pluck('male')->values(),
                'female' => $ageGroups->pluck('female')->values(),
            ],

            'occupation' => [
                'labels' => $distributions['occupations']->keys()->values(),
                'data' => $distributions['occupations']->values(),
            ],

            'marital' => [
                'labels' => $distributions['maritalStatuses']->keys()->values(),
                'data' => $distributions['maritalStatuses']->values(),
            ],

            'religion' => [
                'labels' => $distributions['religions']->keys()->values(),
                'data' => $distributions['religions']->values(),
            ],

            'blood' => [
                'labels' => $distributions['bloodTypes']->keys()->values(),
                'data' => $distributions['bloodTypes']->values(),
            ],
        ];

        return array_merge(
            $statistics,
            ['charts' => $charts]
        );
    }

    private function getPostData(): array
    {
        return [
            'totalPosts' => Post::count(),
            'totalDraftPosts' => Post::where('status', 'Draf')->count(),
            'totalPublishedPosts' => Post::where('status', 'Terbit')->count(),
            'totalArchivedPosts' => Post::where('status', 'Arsip')->count(),
        ];
    }
}
