<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\OperatingHourController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\PetugasP5Controller;
use App\Http\Controllers\Admin\StokController;
use App\Http\Controllers\Admin\TemporaryPetugasController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\MenuDetailController;
use App\Http\Controllers\MenuReviewController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MenuController::class, 'index'])
    ->name('home');

Route::get('/menu/semua', [MenuController::class, 'semua'])
    ->name('menu.semua')
    ->middleware('auth');

Route::get('/menu/{menu}', [MenuDetailController::class, 'show'])
    ->name('menu.detail');

Route::get('/tentang', function () {
    return view('home.tentang');
})->name('tentang');

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'show'])
        ->name('profile.show');

    Route::put('/profil', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password');

    Route::post('/menu/{menu}/favorit', [FavoriteController::class, 'store'])
        ->name('favorites.store');

    Route::delete('/menu/{menu}/favorit', [FavoriteController::class, 'destroy'])
        ->name('favorites.destroy');

    Route::post('/menu/{menu}/ulasan', [MenuReviewController::class, 'store'])
        ->name('menu.reviews.store');

    Route::put('/ulasan/{review}', [MenuReviewController::class, 'update'])
        ->name('menu.reviews.update');

    Route::delete('/ulasan/{review}', [MenuReviewController::class, 'destroy'])
        ->name('menu.reviews.destroy');
});

// KHUSUS YANG BELUM LOGIN
Route::middleware('guest')->group(function () {

    Route::get('/login', function () {
        return view('login');
    })->name('login');

    Route::get('/register', function () {
        return view('register');
    })->name('register');

    Route::post('/login', [AuthController::class, 'loginProcess'])
        ->name('login.process');

    Route::post('/register', [AuthController::class, 'registerProcess'])
        ->name('register.process');
});

// KHUSUS YANG SUDAH LOGIN
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// KHUSUS ADMIN
Route::middleware(['auth', 'checkrole:admin'])->group(function () {

    Route::get('/admin/dashboard', [AdminController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/admin/menu', [AdminMenuController::class, 'index'])
        ->name('admin.menu');

    Route::get('/admin/menu/tambah', [AdminMenuController::class, 'create'])
        ->name('admin.menu.create');

    Route::post('/admin/menu', [AdminMenuController::class, 'store'])
        ->name('admin.menu.store');

    Route::get('/admin/menu/{id}/edit', [AdminMenuController::class, 'edit'])
        ->name('admin.menu.edit');

    Route::put('/admin/menu/{id}', [AdminMenuController::class, 'update'])
        ->name('admin.menu.update');

    Route::delete('/admin/menu/{id}', [AdminMenuController::class, 'destroy'])
        ->name('admin.menu.destroy');

    // PENGGUNA
    Route::get('/admin/pengguna', [PenggunaController::class, 'index'])
        ->name('admin.pengguna');

    Route::delete('/admin/pengguna/{id}', [PenggunaController::class, 'destroy'])
        ->name('admin.pengguna.destroy');

    Route::get('/admin/petugas-kantin', [TemporaryPetugasController::class, 'index'])
        ->name('admin.petugas-kantin.index');

    Route::get('/admin/petugas-kantin/create', [TemporaryPetugasController::class, 'create'])
        ->name('admin.petugas-kantin.create');

    Route::post('/admin/petugas-kantin', [TemporaryPetugasController::class, 'store'])
        ->name('admin.petugas-kantin.store');

    Route::delete('/admin/petugas-kantin/{access}', [TemporaryPetugasController::class, 'destroy'])
        ->name('admin.petugas-kantin.destroy');

    Route::resource('/admin/petugas-p5', PetugasP5Controller::class)
        ->except(['show'])
        ->parameters(['petugas-p5' => 'petugasP5'])
        ->names([
            'index' => 'admin.petugas-p5.index',
            'create' => 'admin.petugas-p5.create',
            'store' => 'admin.petugas-p5.store',
            'edit' => 'admin.petugas-p5.edit',
            'update' => 'admin.petugas-p5.update',
            'destroy' => 'admin.petugas-p5.destroy',
        ]);

    Route::get('/admin/jam-operasional', [OperatingHourController::class, 'index'])
        ->name('admin.operating-hours');

    Route::put('/admin/jam-operasional', [OperatingHourController::class, 'update'])
        ->name('admin.operating-hours.update');

    Route::get('/admin/pengumuman', [AnnouncementController::class, 'index'])
        ->name('admin.announcements');

    Route::post('/admin/pengumuman', [AnnouncementController::class, 'store'])
        ->name('admin.announcements.store');

    Route::put('/admin/pengumuman/{announcement}', [AnnouncementController::class, 'update'])
        ->name('admin.announcements.update');

    Route::delete('/admin/pengumuman/{announcement}', [AnnouncementController::class, 'destroy'])
        ->name('admin.announcements.destroy');

});

Route::middleware(['auth', 'checkrole:admin,petugas'])->prefix('admin')->group(function () {
    Route::get('/stok', [StokController::class, 'index'])
        ->name('admin.stok');

    Route::post('/stok/tambah', [StokController::class, 'tambah'])
        ->name('admin.stok.tambah');

    Route::get('/stok/{id}/edit', [StokController::class, 'edit'])
        ->name('admin.stok.edit');

    Route::put('/stok/{id}', [StokController::class, 'update'])
        ->name('admin.stok.update');
});
