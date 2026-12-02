<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DistribusiController;
use App\Http\Controllers\JenisBarangController;
use App\Http\Controllers\KonfirmasiController;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\PengurusController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\UjiQrController;
use Illuminate\Support\Facades\Route;

// ---------- Autentikasi ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---------- Halaman publik penerima (dibuka dari QR Code) ----------
Route::prefix('konfirmasi/{token}')->name('konfirmasi.')->middleware('throttle:30,1')->group(function () {
    Route::get('/', [KonfirmasiController::class, 'show'])->name('show');
    Route::post('/terima', [KonfirmasiController::class, 'terima'])->name('terima');
    Route::post('/laporkan', [KonfirmasiController::class, 'laporkan'])->name('laporkan');
});

// ---------- Area login ----------
Route::middleware('auth')->group(function () {
    Route::get('/', [AuthController::class, 'home'])->name('home');
    Route::get('/scan', [PengurusController::class, 'scan'])->name('scan');

    // Modul 2-5 milik anggota tim lain: sementara halaman kosong (admin & pengurus).
    Route::get('/modul/{nomor}', function (int $nomor) {
        $modul = config("modul.$nomor");
        abort_if(! $modul || $modul['aktif'], 404);

        return view('modul.kosong', ['nomor' => $nomor, 'modul' => $modul]);
    })->whereNumber('nomor')->name('modul.show');

    // Pengurus masjid/musala
    Route::get('/masjid-saya', [PengurusController::class, 'index'])->middleware('role:pengurus')->name('pengurus.index');

    // Admin pengelola Lumyna
    Route::middleware('role:admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('barang-masuk', BarangMasukController::class)->except('show')
            ->parameters(['barang-masuk' => 'barangMasuk']);

        Route::get('/jenis-barang', [JenisBarangController::class, 'index'])->name('jenis-barang.index');
        Route::post('/jenis-barang', [JenisBarangController::class, 'store'])->name('jenis-barang.store');
        Route::put('/jenis-barang/{jenisBarang}', [JenisBarangController::class, 'update'])->name('jenis-barang.update');
        Route::delete('/jenis-barang/{jenisBarang}', [JenisBarangController::class, 'destroy'])->name('jenis-barang.destroy');

        Route::get('/mitra', [MitraController::class, 'index'])->name('mitra.index');
        Route::post('/mitra', [MitraController::class, 'store'])->name('mitra.store');
        Route::put('/mitra/{mitra}', [MitraController::class, 'update'])->name('mitra.update');

        Route::resource('distribusi', DistribusiController::class);
        Route::post('/distribusi/{distribusi}/kirim', [DistribusiController::class, 'kirim'])->name('distribusi.kirim');
        Route::get('/distribusi/{distribusi}/qr.png', [DistribusiController::class, 'qrPng'])->name('distribusi.qr');
        Route::get('/distribusi/{distribusi}/label', [DistribusiController::class, 'label'])->name('distribusi.label');

        Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');

        Route::get('/uji-qr', [UjiQrController::class, 'index'])->name('uji-qr.index');
        Route::get('/uji-qr/cetak', [UjiQrController::class, 'cetak'])->name('uji-qr.cetak');
        Route::post('/uji-qr', [UjiQrController::class, 'store'])->name('uji-qr.store');
        Route::delete('/uji-qr/{ujiQr}', [UjiQrController::class, 'destroy'])->name('uji-qr.destroy');
    });
});
