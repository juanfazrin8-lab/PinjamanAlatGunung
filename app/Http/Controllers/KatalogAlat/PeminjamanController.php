<?php

namespace App\Http\Controllers\KatalogAlat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $isLight = session('theme', 'dark') === 'light';
        
        $grandTotal = 0;
        $tanggalSewa = $tanggalSewa ?? '10 NOV 2026';
        $tanggalKembali = $tanggalKembali ?? '12 NOV 2026';
        $lamaSewa = $lamaSewa ?? 2;

        $items = $items ?? [
            [
                'nama' => 'TENDA DOME',
                'qty' => 1,
                'hari' => $lamaSewa,
                'subtotal' => 150000,
                'foto' => 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=300&q=80',
            ],
            [
                'nama' => 'CARRIER 60 LITER',
                'qty' => 1,
                'hari' => $lamaSewa,
                'subtotal' => 100000,
                'foto' => 'https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=300&q=80',
            ],
        ];

        $grandTotal = collect($items)->sum(fn($item) => (int) data_get($item, 'subtotal', 0));

        return view('katalogalat.peminjaman.index', compact(
            'isLight',
            'grandTotal',
            'tanggalSewa',
            'tanggalKembali',
            'lamaSewa',
            'items'
        ));
    }
}
