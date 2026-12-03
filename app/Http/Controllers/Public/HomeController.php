<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\FamilyCard;
use App\Models\Post;
use App\Models\Resident;
use App\Models\VillageBanner;
use App\Models\VillageOfficial;
use App\Models\VillageProfile;

class HomeController extends Controller
{
    public function home()
    {
        // Judul Halaman
        $title = 'Beranda';

        // Banner Desa
        $villageBanners = VillageBanner::latest()->take(7)->get();

        // Kepala Desa
        $villageHead = VillageOfficial::where('position', 'Kepala Desa')->first()
            ?? VillageOfficial::defaultOfficial();

        // Profil Desa
        $villageProfile = VillageProfile::first() ?? VillageProfile::defaultProfile();

        // Struktur Organisasi
        $villageOfficials = VillageOfficial::orderBy('sort_order', 'ASC')->limit(4)->get();

        // Total Seluruh Penduduk
        $totalResidents = Resident::where('status', 'Aktif')->count();

        // Total Penduduk Laki-Laki
        $totalMaleResidents = Resident::where('status', 'Aktif')
            ->where('gender', 'Laki-laki')
            ->count();

        // Total Penduduk Perempuan
        $totalFemaleResidents = Resident::where('status', 'Aktif')
            ->where('gender', 'Perempuan')
            ->count();

        // Total Kepala Keluarga
        $totalHeadOfFamily = FamilyCard::where('status', 'Aktif')
            ->whereNotNull('head_of_family_id')
            ->count();

        // Postingan
        $posts = Post::with('category')->where('status', 'Terbit')->latest()->take(4)->get();

        return view('pages.public.home', compact('title', 'villageBanners', 'villageHead', 'villageProfile', 'villageOfficials', 'totalResidents', 'totalMaleResidents', 'totalFemaleResidents', 'totalHeadOfFamily', 'posts'));
    }

    public function about()
    {
        // Judul Halaman
        $title = 'Profil Desa';

        // Profil Desa
        $villageProfile = VillageProfile::first() ?? VillageProfile::defaultProfile();

        // Struktur Organisasi
        $villageOfficials = VillageOfficial::orderBy('sort_order', 'ASC')->get();

        return view('pages.public.about', compact('title', 'villageProfile', 'villageOfficials'));
    }
}
