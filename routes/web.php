<?php

use App\Http\Controllers\Public\HomeController as PublicHomeController;
use App\Http\Controllers\Public\Infographic\ResidentController as PublicResidentController;
use App\Http\Controllers\Public\PostController as PublicPostController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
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

    // Login
    Route::get('/dashboard', [AdminDashboardController::class, 'dashboard'])->name('dashboard');
});
