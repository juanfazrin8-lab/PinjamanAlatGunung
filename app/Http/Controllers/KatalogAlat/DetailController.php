<?php

namespace App\Http\Controllers\KatalogAlat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DetailController extends Controller
{
    public function index(Request $request)
    {

        $isLight = session('theme', 'dark') === 'light';

        // Data produk
        $namaProduk = 'TENDA DOME 4 ORANG';
        $hargaSewa = 75000;
        $stok = 8;

        $spesifikasi = [
            ['label' => 'JENIS KONSTRUKSI', 'value' => 'Tenda Dome Geodesic'],
            ['label' => 'DIMENSI TERPASANG', 'value' => '210 x 240 x 130 cm'],
            ['label' => 'BERAT TOTAL UNIT', 'value' => '3,2 kg (Ultra-packable)'],
            ['label' => 'MATERIAL FLYSHEET', 'value' => 'Polyester PU 3000mm WR'],
            ['label' => 'FITUR KETAHANAN CUACA', 'value' => 'Double Layer full seam-taped, dual cross ventilation mesh anti-kondensasi, 8 titik guyline penahan badai gunung.'],
        ];

        $peraturan = [
            'Minimal durasi peminjaman adalah 1 hari (24 jam operasional).',
            'Pengembalian wajib tepat waktu sesuai tanggal konfirmasi booking.',
            'Jaga keutuhan pasak, frame fiber, guyline, serta kebersihan inner tenda.',
            'Denda penggantian suku cadang berlaku proporsional jika sobek atau patah.',
        ];

        $pageBg = $isLight ? 'bg-[#f5f8f7] text-gray-800' : 'bg-[#121c18] text-white';
        $cardBg = $isLight ? 'bg-white border-gray-100' : 'bg-[#1b2b25] border-emerald-900/50';
        $mutedText = $isLight ? 'text-gray-500' : 'text-gray-400';
        $rowBg = $isLight ? 'bg-[#f0f5f2]' : 'bg-[#243a31]';

        return view('katalogalat.detail.index', compact(
            'isLight',
            'namaProduk',
            'hargaSewa',
            'stok',
            'spesifikasi',
            'peraturan',
            'pageBg',
            'cardBg',
            'mutedText',
            'rowBg'
        ));
    }
}
