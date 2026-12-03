<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\VillageProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login()
    {
        // Judul Halaman
        $title = 'Masuk';

        // Profil Desa
        $villageProfile = VillageProfile::first() ?? VillageProfile::defaultProfile();

        return view('pages.auth.login', compact('title', 'villageProfile'));
    }

    public function authenticate(Request $request): RedirectResponse
    {
        // Validasi Input
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Check ingat saya
        $remember = $request->has('remember');

        // Attempt kredensial
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            return redirect()->intended('dashboard');
        }

        // Fallback Error
        return back()->withErrors([
            'email' => 'Kredensial yang diberikan tidak cocok dengan catatan kami.',
        ])->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        // Logout
        Auth::logout();

        // Reset Session
        $request->session()->invalidate();

        // Regenerate Token
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
