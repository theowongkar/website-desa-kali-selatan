<?php

namespace App\Http\Controllers\Profile;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        // Judul Halaman
        $title = 'Profil Saya';

        return view('pages.profile.edit', compact('title'));
    }


    public function update(Request $request)
    {
        // Ambil User
        $user = $request->user();

        // Validasi Input
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'string',
                'email:rfc,dns',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'current_password' => [
                'required',
                'current_password',
            ],

            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        // Perbarui Data User
        $user->name = $validated['name'];
        $user->email = $validated['email'];

        // Periksa Apakah Password Baru Diisi
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
            $user->save();

            // Logout Setelah Password Berhasil Diubah
            Auth::logout();

            // Hapus Session
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('success', 'Password berhasil diubah. Silakan login kembali dengan password baru.');
        }

        // Perbarui Data User
        $user->save();

        return redirect()->route('profile.edit')->with('success', 'Profil berhasil diperbarui.');
    }
}
