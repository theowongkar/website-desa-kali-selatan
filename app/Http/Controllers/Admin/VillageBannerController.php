<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VillageBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VillageBannerController extends Controller
{
    public function index()
    {
        // Judul Halaman
        $title = 'Daftar Banner Hero';

        // Data Banner Hero
        $villageBanners = VillageBanner::query()
            ->latest()
            ->get();

        return view('pages.admin.village-banners.index', compact('title', 'villageBanners'));
    }

    public function create()
    {
        // Judul Halaman
        $title = 'Tambah Banner Hero';

        return view('pages.admin.village-banners.create', compact('title'));
    }

    public function store(Request $request)
    {
        // Validasi Input
        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:200',
            ],
            'image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        // Upload Gambar Banner
        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')
                ->store('village-banners', 'public');
        }

        // Simpan Banner Hero
        VillageBanner::create(
            collect($validated)->except('image')->toArray()
        );

        return redirect()->route('admin.village-banner.index')->with('success', 'Banner hero berhasil ditambahkan.');
    }

    public function edit(VillageBanner $villageBanner)
    {
        // Judul Halaman
        $title = 'Edit Banner Hero';

        return view('pages.admin.village-banners.edit', compact('title', 'villageBanner'));
    }

    public function update(Request $request, VillageBanner $villageBanner)
    {
        // Validasi Input
        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:200',
            ],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        // Upload Gambar Banner Baru
        if ($request->hasFile('image')) {
            // Hapus Gambar Lama
            if ($villageBanner->image_path) {
                Storage::disk('public')->delete($villageBanner->image_path);
            }

            // Simpan Gambar Baru
            $validated['image_path'] = $request->file('image')
                ->store('village-banners', 'public');
        }

        // Perbarui Banner Hero
        $villageBanner->update(
            collect($validated)->except('image')->toArray()
        );

        return redirect()->route('admin.village-banner.index')->with('success', 'Banner hero berhasil diperbarui.');
    }

    public function destroy(VillageBanner $villageBanner)
    {
        // Hapus Gambar Banner
        if ($villageBanner->image_path) {
            Storage::disk('public')->delete($villageBanner->image_path);
        }

        // Hapus Banner Hero
        $villageBanner->delete();

        return redirect()->route('admin.village-banner.index')->with('success', 'Banner hero berhasil dihapus.');
    }
}
