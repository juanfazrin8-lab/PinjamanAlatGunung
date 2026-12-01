<?php

namespace App\Http\Controllers\KatalogAlat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OnlineController extends Controller
{
    public function index(Request $request)
    {
    $isLight = $isLight ?? true;
    $kodePemesanan = $kodePemesanan ?? session('kode_pemesanan', 'HM-20261012-0001');
    $waToko = $waToko ?? '6281234567890';
    $pesanWa = urlencode("Halo Admin, saya ingin konfirmasi pengajuan sewa alat dengan No. Pemesanan: {$kodePemesanan}");
    

    return view('katalogalat.online.index', compact('isLight', 'kodePemesanan', 'waToko', 'pesanWa'));
    }

}
