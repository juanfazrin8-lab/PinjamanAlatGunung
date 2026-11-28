<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\KatalogAlat\DetailController;
use App\Http\Controllers\KatalogAlat\KeranjangController;
use App\Http\Controllers\KatalogAlat\OfflineController;
use App\Http\Controllers\KatalogAlat\PeminjamanController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

// halaman utama 
route::get('/home', [HomeController::class, 'index'])->name('home');


// katalogAlat
route::get('/katalogalat/detail', [DetailController::class, 'index'])->name('katalogalat.detail');
route::get('/katalogalat/keranjang', [KeranjangController::class, 'index'])->name('katalogalat.keranjang');
route::get('/katalogalat/peminjaman', [PeminjamanController::class, 'index'])->name('katalogalat.peminjaman');
route::get('/katalogalat/offline', [OfflineController::class, 'index'])->name('katalogalat.offline');













Route::get('/theme/{theme}', function ($theme) {

    if (in_array($theme, ['light', 'dark'])) {
        session(['theme' => $theme]);
    }

    return back();

})->name('theme.change');
