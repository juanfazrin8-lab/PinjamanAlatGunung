<?php

namespace App\Http\Controllers\KatalogAlat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
   public function index(Request $request)
    {
        $isLight = session('theme', 'dark') === 'light';

    $isLight = $isLight ?? true;
    $lamaSewa = $lamaSewa ?? 2;
    $tanggalSewa = $tanggalSewa ?? '10 NOV 2026';
    $tanggalKembali = $tanggalKembali ?? '12 NOV 2026';

    $items = $items ?? [
        [
            'id' => 1,
            'nama' => 'TENDA DOME 4 ORANG',
            'harga_sewa' => 75000,
            'jumlah' => 1,
            'foto' => 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=400&q=80',
        ],
    ];

        return view('katalogalat.keranjang.index', compact(
            'isLight',
            'lamaSewa',
            'tanggalSewa',
            'tanggalKembali',
            'items'
        ));
    }
}
