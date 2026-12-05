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

    public function store(Request $request)
    {
        // 1. Validasi Input (Termasuk metode dan data penyewa)
        $validatedData = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'no_whatsapp' => 'required|string|max:20',
            'no_identitas' => 'required|string|max:50',
            'email' => 'nullable|email',
            'metode_peminjaman' => 'required|in:online,offline',
            'catatan_tambahan' => 'nullable|string',
            // Validasi item keranjang (jika dikirim dari form)
            'items' => 'nullable|array', 
        ]);

        // 2. Generate Nomor Pesanan Otomatis
        // Format: HM-YYYYMMDD-RANDOM (Contoh: HM-20231201-1234)
        $noPesanan = 'HM-' . date('Ymd') . '-' . rand(1000, 9999);

        // 3. Proses Simpan Data (Contoh: Simpan ke Database)
        // CATATAN: Di sini Anda bisa menambahkan kode untuk menyimpan data ke Model/Database
        // Contoh:
        // Peminjaman::create([
        //     'no_pesanan' => $noPesanan,
        //     'nama_lengkap' => $validatedData['nama_lengkap'],
        //     'no_whatsapp' => $validatedData['no_whatsapp'],
        //     'no_identitas' => $validatedData['no_identitas'],
        //     'metode' => $validatedData['metode_peminjaman'],
        //     ...
        // ]);

        // 4. Redirect Kembali dengan Session Flash (Memicu Popup di Blade)
        return redirect()->route('katalogalat.peminjaman')->with('sukses_peminjaman', [
            'metode' => $validatedData['metode_peminjaman'],
            'no_pesanan' => $noPesanan
        ]);
    }
}