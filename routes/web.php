<?php

// vendor
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DataPenggunaController;
use App\Http\Controllers\Admin\DataPorterController;
use App\Http\Controllers\Admin\DataRombonganController;
use App\Http\Controllers\Admin\DataVendorController;
use App\Http\Controllers\Admin\DestinasiGunungController;
use App\Http\Controllers\Admin\KatalogAlatVendorController;
use App\Http\Controllers\Admin\KatalogInventarisController;
use App\Http\Controllers\Admin\LaporanHikeMateController;
use App\Http\Controllers\Admin\LaporanVendorDestinasiController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\OpenTripController;
use App\Http\Controllers\Admin\PengajuanPesananController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\PengembalianController;
use App\Http\Controllers\Admin\PenyewaanAktifController;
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
Route::post('/katalogalat/peminjaman', [PeminjamanController::class, 'store'])
    ->name('katalogalat.peminjaman.store');
    
route::get('/katalogalat/offline', [OfflineController::class, 'index'])->name('katalogalat.offline');
route::get('/katalogalat/online', [OnlineController::class, 'index'])->name('katalogalat.online');


#vendor
route::get('/vendor/home', [VendorHomeController::class, 'index'])->name('vendor.home');
route::get('/vendor/detail', [VendorDetailController::class, 'index'])->name('vendor.detail');


// admin
route::get('/admin/login', [LoginController::class, 'index'])->name('admin.login');
route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
route::get('/admin/pengajuanpesanan', [PengajuanPesananController::class, 'index'])->name('admin.pengajuanpesanan');
route::get('/admin/datapengguna', [DataPenggunaController::class, 'index'])->name('admin.datapengguna');
route::get('/admin/penyewaanaktif', [PenyewaanAktifController::class, 'index'])->name('admin.penyewaanaktif');
route::get('/admin/pengembalian', [PengembalianController::class, 'index'])->name('admin.pengembalian');
route::get('/admin/katalog/inventaris', [KatalogInventarisController::class, 'index'])->name('admin.katalog.inventaris');
route::get('/admin/DestinasiGunung', [DestinasiGunungController::class, 'index'])->name('admin.destinasigunung.index');
route::get('/admin/DataVendor', [DataVendorController::class, 'index'])->name('admin.datavendor.index');
route::get('/admin/DataPorter', [DataPorterController::class, 'index'])->name('admin.dataporter.index');
route::get('/admin/DataRombongan', [DataRombonganController::class, 'index'])->name('admin.datarombongan.index');
route::get('/admin/KatalogAlatVendor', [KatalogAlatVendorController::class, 'index'])->name('admin.katalogalatvendor.index');
route::get('/admin/OpenTrip', [OpenTripController::class, 'index'])->name('admin.opentrip.index');
route::get('/admin/LaporanHikeMate', [LaporanHikeMateController::class, 'index'])->name('admin.laporan.hikemate');
route::get('/admin/LaporanVendorDestinasi', [LaporanVendorDestinasiController::class, 'index'])->name('admin.laporan.vendor-destinasi');
route::get('/admin/Pengaturan', [PengaturanController::class, 'index'])->name('admin.pengaturan.toko');
    





Route::get('/theme/{theme}', function ($theme) {

    if (in_array($theme, ['light', 'dark'])) {
        session(['theme' => $theme]);
    }

    return back();

})->name('theme.change');
