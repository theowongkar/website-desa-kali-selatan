<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VillageProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class VillageProfileController extends Controller
{
    public function edit()
    {
        // Judul Halaman
        $title = 'Edit Profil Desa';

        // Data Profil Desa
        $profile = VillageProfile::firstOrFail();
        Gate::authorize('view', $profile);

        return view('pages.admin.village-profiles.edit', compact('title', 'profile'));
    }

    public function update(Request $request)
    {
        // Data Profil Desa
        $profile = VillageProfile::firstOrFail();
        Gate::authorize('update', $profile);

        // Validasi Input
        $validated = $request->validate([
            'code' => ['nullable', 'string', 'max:30'],
            'village' => ['required', 'string', 'max:100'],
            'district' => ['required', 'string', 'max:100'],
            'regency' => ['required', 'string', 'max:100'],
            'province' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string'],
            'postal_code' => ['required', 'digits:5'],
            'maps' => ['required', 'string'],
            'phone' => ['nullable', 'string', 'max:15'],
            'email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'youtube' => ['nullable', 'url', 'max:255'],
            'tiktok' => ['nullable', 'url', 'max:255'],
            'instagram' => ['nullable', 'url', 'max:255'],
            'facebook' => ['nullable', 'url', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'description' => ['required', 'string'],
            'history' => ['required', 'string'],
            'vision' => ['required', 'string'],
            'mission' => ['required', 'string'],
        ]);

        // Simpan Path Gambar Lama
        $oldLogoPath = $profile->logo_path;
        $oldPhotoPath = $profile->photo_path;

        // Upload Logo
        if ($request->hasFile('logo')) {
            // Simpan Logo Baru
            $validated['logo_path'] = $request->file('logo')->store('village-profiles/logos', 'public');
        }

        // Upload Foto Desa
        if ($request->hasFile('photo')) {
            // Simpan Foto Baru
            $validated['photo_path'] = $request->file('photo')->store('village-profiles/photos', 'public');
        }

        // Update Profil Desa
        $profile->update(collect($validated)->except(['logo', 'photo'])->toArray());

        // Hapus Logo Lama
        if (isset($validated['logo_path']) && $oldLogoPath) {
            Storage::disk('public')->delete($oldLogoPath);
        }

        // Hapus Foto Lama
        if (isset($validated['photo_path']) && $oldPhotoPath) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        return redirect()->route('admin.village-profile.edit')->with('success', 'Profil desa berhasil diperbarui.');
    }
}
