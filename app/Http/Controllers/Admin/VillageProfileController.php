<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VillageProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class VillageProfileController extends Controller
{
    public function edit()
    {
        // Judul Halaman
        $title = 'Edit Profil Desa';

        // Data Profil Desa
        $profile = VillageProfile::first() ?? VillageProfile::defaultProfile();
        Gate::authorize('view', $profile);

        return view('pages.admin.village-profiles.edit', compact('title', 'profile'));
    }

    public function update(Request $request)
    {
        // Data Profil Desa
        $profile = VillageProfile::first() ?? VillageProfile::defaultProfile();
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

        $newLogoPath = null;
        $newPhotoPath = null;

        try {
            if ($request->hasFile('logo')) {
                $newLogoPath = $request->file('logo')
                    ->store('village-profiles/logos', 'public');
                $validated['logo_path'] = $newLogoPath;
            }

            if ($request->hasFile('photo')) {
                $newPhotoPath = $request->file('photo')
                    ->store('village-profiles/photos', 'public');
                $validated['photo_path'] = $newPhotoPath;
            }

            DB::transaction(function () use ($profile, $validated) {
                $profile->update(collect($validated)->except(['logo', 'photo'])->toArray());
            });

            $disk = Storage::disk('public');

            if ($newLogoPath && $oldLogoPath && $newLogoPath !== $oldLogoPath) {
                $disk->delete($oldLogoPath);
            }

            if ($newPhotoPath && $oldPhotoPath && $newPhotoPath !== $oldPhotoPath) {
                $disk->delete($oldPhotoPath);
            }
        } catch (\Throwable $exception) {
            $disk = Storage::disk('public');

            if ($newLogoPath) {
                $disk->delete($newLogoPath);
            }

            if ($newPhotoPath) {
                $disk->delete($newPhotoPath);
            }

            throw $exception;
        }

        return redirect()->route('admin.village-profile.edit')->with('success', 'Profil desa berhasil diperbarui.');
    }
}
