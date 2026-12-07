<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\RuanganController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/ruangan', [RuanganController::class, 'index'])->name('ruangan.index');
Route::get('/ruangan/{ruangan:kode}', [RuanganController::class, 'show'])->name('ruangan.show');

Route::get('/bahasa/{locale}', [LocaleController::class, 'switch'])
    ->whereIn('locale', ['id', 'en'])
    ->name('locale.switch');

Auth::routes(['reset' => false, 'confirm' => false, 'verify' => false]);

Route::middleware('auth')->group(function() {
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

    Route::get('/booking-saya', [BookingController::class, 'index'])->name('booking.index');
    Route::patch('/booking/{booking}/batal', [BookingController::class, 'cancel'])->name('booking.cancel');

    Route::middleware('profil.lengkap')->group(function() {
        Route::get('/ruangan/{ruangan:kode}/pinjam', [BookingController::class, 'create'])->name('booking.create');
        Route::post('/ruangan/{ruangan:kode}/pinjam', [BookingController::class, 'store'])->name('booking.store');
    });
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function() {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/peminjaman', [Admin\PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::patch('/peminjaman/{booking}/setujui', [Admin\PeminjamanController::class, 'approve'])->name('peminjaman.approve');
    Route::patch('/peminjaman/{booking}/tolak', [Admin\PeminjamanController::class, 'reject'])->name('peminjaman.reject');

    Route::get('/ruangan/arsip', [Admin\RuanganController::class, 'arsip'])->name('ruangan.arsip');
    Route::patch('/ruangan/{id}/pulihkan', [Admin\RuanganController::class, 'restore'])->name('ruangan.restore');
    Route::resource('ruangan', Admin\RuanganController::class)->except('show');

    Route::resource('gedung', Admin\GedungController::class)->except('show');
    Route::resource('fasilitas', Admin\FasilitasController::class)
        ->except('show')
        ->parameters(['fasilitas' => 'fasilitas']);
});
