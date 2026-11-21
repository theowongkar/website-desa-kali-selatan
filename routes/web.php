<?php

use App\Http\Controllers\Public\HomeController as PublicHomeController;
use App\Http\Controllers\Profile\ProfileController;
use App\Http\Controllers\Public\Infographic\ResidentController as PublicResidentController;
use App\Http\Controllers\Public\PostController as PublicPostController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use Illuminate\Support\Facades\Route;

// Beranda
Route::get('/', [PublicHomeController::class, 'home'])->name('home');

// Profil Desa
Route::get('/profil-desa', [PublicHomeController::class, 'about'])->name('about');

// Postingan
Route::get('/postingan', [PublicPostController::class, 'index'])->name('post.index');
Route::get('/postingan/{slug}', [PublicPostController::class, 'show'])->name('post.show');

// Infografis
Route::get('/infografis/penduduk', [PublicResidentController::class, 'index'])->name('infographic.resident');

Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [LoginController::class, 'login'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])->middleware(['throttle:5,5'])->name('authenticate');
});

Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->middleware('throttle:5,5')->name('logout');

    // Profil Saya
    Route::get('/profil-saya', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil-saya/ubah', [ProfileController::class, 'update'])->name('profile.update');

    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'dashboard'])->name('dashboard');

    // Pengguna
    Route::get('/admin/pengguna', [AdminUserController::class, 'index'])->name('admin.user.index');
    Route::get('/admin/pengguna/tambah', [AdminUserController::class, 'create'])->name('admin.user.create');
    Route::post('/admin/pengguna/tambah', [AdminUserController::class, 'store'])->name('admin.user.store');
    Route::get('/admin/pengguna/{user}/ubah', [AdminUserController::class, 'edit'])->name('admin.user.edit');
    Route::put('/admin/pengguna/{user}/ubah', [AdminUserController::class, 'update'])->name('admin.user.update');
    Route::delete('/admin/pengguna/{user}/hapus', [AdminUserController::class, 'destroy'])->name('admin.user.destroy');
});
