<?php

use App\Http\Controllers\Public\HomeController as PublicHomeController;
use App\Http\Controllers\Profile\ProfileController;
use App\Http\Controllers\Public\Infographic\ResidentController as PublicResidentController;
use App\Http\Controllers\Public\PostController as PublicPostController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\PostCategoryController as AdminPostCategoryController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\VillageProfileController as AdminVillageProfileController;
use App\Http\Controllers\Admin\VillageOfficialController as AdminVillageOfficialController;
use App\Http\Controllers\Admin\VillageBannerController as AdminVillageBannerController;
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

    // Postingan
    Route::get('/admin/postingan', [AdminPostController::class, 'index'])->name('admin.post.index');
    Route::get('/admin/postingan/tambah', [AdminPostController::class, 'create'])->name('admin.post.create');
    Route::post('/admin/postingan/tambah', [AdminPostController::class, 'store'])->name('admin.post.store');
    Route::get('/admin/postingan/{post}/ubah', [AdminPostController::class, 'edit'])->name('admin.post.edit');
    Route::put('/admin/postingan/{post}/ubah', [AdminPostController::class, 'update'])->name('admin.post.update');
    Route::delete('/admin/postingan/{post}/hapus', [AdminPostController::class, 'destroy'])->name('admin.post.destroy');

    // Kategori Postingan
    Route::get('/admin/kategori-postingan', [AdminPostCategoryController::class, 'index'])->name('admin.post-category.index');
    Route::get('/admin/kategori-postingan/tambah', [AdminPostCategoryController::class, 'create'])->name('admin.post-category.create');
    Route::post('/admin/kategori-postingan/tambah', [AdminPostCategoryController::class, 'store'])->name('admin.post-category.store');
    Route::get('/admin/kategori-postingan/{post_category}/ubah', [AdminPostCategoryController::class, 'edit'])->name('admin.post-category.edit');
    Route::put('/admin/kategori-postingan/{post_category}/ubah', [AdminPostCategoryController::class, 'update'])->name('admin.post-category.update');
    Route::delete('/admin/kategori-postingan/{post_category}/hapus', [AdminPostCategoryController::class, 'destroy'])->name('admin.post-category.destroy');

    // Profil Desa
    Route::get('/admin/profil-desa/ubah', [AdminVillageProfileController::class, 'edit'])->name('admin.village-profile.edit');
    Route::put('/admin/profil-desa/ubah', [AdminVillageProfileController::class, 'update'])->name('admin.village-profile.update');

    // Struktur Organisasi
    Route::get('/admin/struktur-organisasi', [AdminVillageOfficialController::class, 'index'])->name('admin.village-official.index');
    Route::get('/admin/struktur-organisasi/tambah', [AdminVillageOfficialController::class, 'create'])->name('admin.village-official.create');
    Route::post('/admin/struktur-organisasi/tambah', [AdminVillageOfficialController::class, 'store'])->name('admin.village-official.store');
    Route::get('/admin/struktur-organisasi/{village_official}/ubah', [AdminVillageOfficialController::class, 'edit'])->name('admin.village-official.edit');
    Route::put('/admin/struktur-organisasi/{village_official}/ubah', [AdminVillageOfficialController::class, 'update'])->name('admin.village-official.update');
    Route::delete('/admin/struktur-organisasi/{village_official}/hapus', [AdminVillageOfficialController::class, 'destroy'])->name('admin.village-official.destroy');

    // Banner Hero
    Route::get('/admin/banner-hero', [AdminVillageBannerController::class, 'index'])->name('admin.village-banner.index');
    Route::get('/admin/banner-hero/tambah', [AdminVillageBannerController::class, 'create'])->name('admin.village-banner.create');
    Route::post('/admin/banner-hero/tambah', [AdminVillageBannerController::class, 'store'])->name('admin.village-banner.store');
    Route::get('/admin/banner-hero/{village_banner}/ubah', [AdminVillageBannerController::class, 'edit'])->name('admin.village-banner.edit');
    Route::put('/admin/banner-hero/{village_banner}/ubah', [AdminVillageBannerController::class, 'update'])->name('admin.village-banner.update');
    Route::delete('/admin/banner-hero/{village_banner}/hapus', [AdminVillageBannerController::class, 'destroy'])->name('admin.village-banner.destroy');
});
