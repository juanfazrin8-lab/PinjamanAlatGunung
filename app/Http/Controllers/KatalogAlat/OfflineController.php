<?php

namespace App\Http\Controllers\KatalogAlat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OfflineController extends Controller
{
    public function index(Request $request)
    {
        $isLight = session('theme', 'dark') === 'light';

    $isLight = $isLight ?? true;
    $kodePemesanan = $kodePemesanan ?? session('kode_pemesanan', 'HM-20261012-0001');

        return view('katalogalat.offline.index', compact('isLight','kodePemesanan' ));
       
    }
}
