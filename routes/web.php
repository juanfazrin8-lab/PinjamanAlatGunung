<?php

// vendor
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\KatalogAlat\DetailController as KatalogAlatDetailController;
use App\Http\Controllers\KatalogAlat\HomeController as KatalogAlatHomeController;
use App\Http\Controllers\KatalogAlat\KeranjangController;
use App\Http\Controllers\KatalogAlat\OfflineController;
use App\Http\Controllers\KatalogAlat\OnlineController;
use App\Http\Controllers\KatalogAlat\PeminjamanController;
use App\Http\Controllers\Vendor\DetailController as VendorDetailController;
use App\Http\Controllers\Vendor\HomeController as VendorHomeController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});


// katalogAlat
route::get('/katalogalat/home', [KatalogAlatHomeController::class, 'index'])->name('home');
route::get('/katalogalat/detail', [KatalogAlatDetailController::class, 'index'])->name('katalogalat.detail');
route::get('/katalogalat/keranjang', [KeranjangController::class, 'index'])->name('katalogalat.keranjang');
route::get('/katalogalat/peminjaman', [PeminjamanController::class, 'index'])->name('katalogalat.peminjaman');
route::get('/katalogalat/offline', [OfflineController::class, 'index'])->name('katalogalat.offline');
route::get('/katalogalat/online', [OnlineController::class, 'index'])->name('katalogalat.online');


#vendor
route::get('/vendor/home', [VendorHomeController::class, 'index'])->name('vendor.home');
route::get('/vendor/detail', [VendorDetailController::class, 'index'])->name('vendor.detail');


// admin
route::get('/admin/login', [LoginController::class, 'index'])->name('admin.login');
route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');







Route::get('/theme/{theme}', function ($theme) {

    if (in_array($theme, ['light', 'dark'])) {
        session(['theme' => $theme]);
    }

    return back();

})->name('theme.change');
