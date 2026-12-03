<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VillageBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class VillageBannerController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', VillageBanner::class);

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
        Gate::authorize('create', VillageBanner::class);

        // Judul Halaman
        $title = 'Tambah Banner Hero';

        return view('pages.admin.village-banners.create', compact('title'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', VillageBanner::class);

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
        Gate::authorize('update', $villageBanner);

        // Judul Halaman
        $title = 'Edit Banner Hero';

        return view('pages.admin.village-banners.edit', compact('title', 'villageBanner'));
    }

    public function update(Request $request, VillageBanner $villageBanner)
    {
        Gate::authorize('update', $villageBanner);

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

        $oldImagePath = $villageBanner->image_path;
        $newImagePath = null;

        try {
            if ($request->hasFile('image')) {
                $newImagePath = $request->file('image')
                    ->store('village-banners', 'public');
                $validated['image_path'] = $newImagePath;
            }

            DB::transaction(function () use ($villageBanner, $validated) {
                $villageBanner->update(
                    collect($validated)->except('image')->toArray()
                );
            });

            if ($newImagePath && $oldImagePath && $newImagePath !== $oldImagePath) {
                Storage::disk('public')->delete($oldImagePath);
            }
        } catch (\Throwable $exception) {
            if ($newImagePath) {
                Storage::disk('public')->delete($newImagePath);
            }

            throw $exception;
        }

        return redirect()->route('admin.village-banner.index')->with('success', 'Banner hero berhasil diperbarui.');
    }

    public function destroy(VillageBanner $villageBanner)
    {
        Gate::authorize('delete', $villageBanner);

        $imagePath = $villageBanner->image_path;

        DB::transaction(function () use ($villageBanner) {
            $villageBanner->delete();
        });

        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        return redirect()->route('admin.village-banner.index')->with('success', 'Banner hero berhasil dihapus.');
    }
}
