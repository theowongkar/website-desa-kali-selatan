<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VillageOfficial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class VillageOfficialController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', VillageOfficial::class);

        // Judul Halaman
        $title = 'Data Perangkat Desa';

        // Data Perangkat Desa
        $villageOfficials = VillageOfficial::query()
            ->orderBy('sort_order', 'ASC')
            ->get();

        return view('pages.admin.village-officials.index', compact('title', 'villageOfficials'));
    }

    public function create()
    {
        Gate::authorize('create', VillageOfficial::class);

        // Judul Halaman
        $title = 'Tambah Perangkat Desa';

        return view('pages.admin.village-officials.create', compact('title'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', VillageOfficial::class);

        // Validasi Input
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:200',
            ],
            'position' => [
                'required',
                'string',
                'max:100',
            ],
            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'sort_order' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        // Upload Foto
        if ($request->hasFile('photo')) {
            $validated['photo_path'] = $request->file('photo')->store('village-officials', 'public');
        }

        // Simpan Perangkat Desa
        VillageOfficial::create(collect($validated)->except('photo')->toArray());

        return redirect()->route('admin.village-official.index')->with('success', 'Perangkat desa berhasil ditambahkan.');
    }

    public function edit(VillageOfficial $villageOfficial)
    {
        Gate::authorize('update', $villageOfficial);

        // Judul Halaman
        $title = 'Edit Perangkat Desa';

        return view('pages.admin.village-officials.edit', compact('title', 'villageOfficial'));
    }

    public function update(Request $request, VillageOfficial $villageOfficial)
    {
        Gate::authorize('update', $villageOfficial);

        // Validasi Input
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:200',
            ],
            'position' => [
                'required',
                'string',
                'max:100',
            ],
            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'sort_order' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        $oldPhotoPath = $villageOfficial->photo_path;
        $newPhotoPath = null;

        try {
            if ($request->hasFile('photo')) {
                $newPhotoPath = $request->file('photo')
                    ->store('village-officials', 'public');
                $validated['photo_path'] = $newPhotoPath;
            }

            DB::transaction(function () use ($villageOfficial, $validated) {
                $villageOfficial->update(collect($validated)->except('photo')->toArray());
            });

            if ($newPhotoPath && $oldPhotoPath && $newPhotoPath !== $oldPhotoPath) {
                Storage::disk('public')->delete($oldPhotoPath);
            }
        } catch (\Throwable $exception) {
            if ($newPhotoPath) {
                Storage::disk('public')->delete($newPhotoPath);
            }

            throw $exception;
        }

        return redirect()->route('admin.village-official.index')->with('success', 'Perangkat desa berhasil diperbarui.');
    }

    public function destroy(VillageOfficial $villageOfficial)
    {
        Gate::authorize('delete', $villageOfficial);

        $photoPath = $villageOfficial->photo_path;

        DB::transaction(function () use ($villageOfficial) {
            $villageOfficial->delete();
        });

        if ($photoPath) {
            Storage::disk('public')->delete($photoPath);
        }

        return redirect()->route('admin.village-official.index')->with('success', 'Perangkat desa berhasil dihapus.');
    }
}
