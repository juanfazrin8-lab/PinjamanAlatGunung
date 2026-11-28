
@extends('layouts.app')

@section('content')



<div class="{{ $pageBg }} min-h-screen transition-colors duration-300">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-5">

        <!-- ===================================== -->
        <!-- HERO PRODUK -->
        <!-- ===================================== -->

        <section class="relative overflow-hidden rounded-2xl min-h-[230px]
            flex items-center border
            {{ $isLight ? 'border-emerald-100' : 'border-emerald-900/50' }}">

            <!-- Background -->
            <img
                src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1920&q=85"
                class="absolute inset-0 w-full h-full object-cover"
                alt="Background pegunungan">

            <!-- Overlay -->
            <div class="absolute inset-0
                {{ $isLight
                    ? 'bg-gradient-to-r from-[#064b3c]/95 via-[#064b3c]/80 to-[#064b3c]/40'
                    : 'bg-gradient-to-r from-[#06251d]/95 via-[#06251d]/85 to-[#06251d]/55' }}">
            </div>

            <div class="relative z-10 w-full grid grid-cols-1 md:grid-cols-2
                items-center gap-6 px-6 sm:px-10 py-8">

                <!-- Judul -->
                <div>
                    <span class="inline-flex items-center gap-2
                        bg-amber-500 text-gray-950
                        px-4 py-1 rounded-full text-[10px]
                        font-bold uppercase tracking-wide mb-4">

                        <i data-lucide="tent" class="w-3.5 h-3.5"></i>
                        Rental Alat Pendakian
                    </span>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl
                        font-extrabold text-white tracking-tight leading-tight">

                        TENDA DOME 4 ORANG
                    </h1>

                    <p class="mt-3 text-white text-sm sm:text-base
                        leading-relaxed max-w-xl">

                        TENDA KAPASITAS 4 ORANG, COCOK UNTUK
                        PENDAKIAN GUNUNG DENGAN CUACA BERAGAM.
                    </p>
                </div>

                <!-- Foto produk -->
                <div class="flex justify-center md:justify-end">

                    <div class="relative w-full max-w-[280px]">

                        <img
                            src="https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=900&q=85"
                            alt="Tenda Dome 4 Orang"
                            class="w-full h-40 sm:h-44 object-cover rounded-2xl
                            shadow-2xl border border-white/20">

                        <span class="absolute top-3 right-3
                            bg-emerald-100 text-emerald-900
                            px-3 py-1 rounded-full text-[10px]
                            font-bold flex items-center gap-1">

                            <i data-lucide="check-circle" class="w-3 h-3"></i>
                            Ready ({{ $stok }})
                        </span>

                    </div>
                </div>

            </div>
        </section>


        <!-- ===================================== -->
        <!-- KONTEN UTAMA -->
        <!-- ===================================== -->

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <!-- KOLOM KIRI -->
            <div class="space-y-6">

                <!-- INFORMASI ALAT -->
                <section class="{{ $cardBg }} border rounded-2xl p-5 shadow-sm">

                    <div class="flex items-center justify-between mb-4">

                        <h2 class="font-bold text-base flex items-center gap-2">
                            <span class="w-8 h-8 rounded-lg
                                bg-emerald-100 text-emerald-800
                                flex items-center justify-center">
                                <i data-lucide="info" class="w-4 h-4"></i>
                            </span>
                            INFORMASI ALAT
                        </h2>

                        <span class="text-[9px] font-semibold rounded-full
                            px-2 py-1
                            {{ $rowBg }} {{ $mutedText }}">
                            Unit Resmi HikeMate
                        </span>

                    </div>

                    <div class="space-y-2">

                        <!-- Kapasitas -->
                        <div class="{{ $rowBg }} rounded-xl px-3 py-2.5
                            flex items-center justify-between gap-3">

                            <span class="text-xs font-semibold flex items-center gap-2">
                                <i data-lucide="users" class="w-4 h-4 text-emerald-600"></i>
                                KAPASITAS
                            </span>

                            <span class="text-xs font-bold text-right">
                                4 Orang Dewasa
                                <span class="{{ $mutedText }} font-normal">
                                    (+ Ruang Logistik)
                                </span>
                            </span>

                        </div>

                        <!-- Harga -->
                        <div class="{{ $rowBg }} rounded-xl px-3 py-2.5
                            flex items-center justify-between gap-3">

                            <span class="text-xs font-semibold flex items-center gap-2">
                                <i data-lucide="tag" class="w-4 h-4 text-amber-600"></i>
                                HARGA SEWA
                            </span>

                            <div class="text-right">
                                <p class="text-sm font-extrabold text-emerald-600">
                                    Rp {{ number_format($hargaSewa, 0, ',', '.') }}
                                    <span class="text-[10px] font-normal {{ $mutedText }}">/hari</span>
                                </p>

                                <p class="text-[9px] text-green-600 font-semibold">
                                    Tersedia Diskon 3 Hari (10%)
                                </p>
                            </div>

                        </div>

                        <!-- Jadwal -->
                        <div class="{{ $rowBg }} rounded-xl px-3 py-2.5
                            flex flex-col sm:flex-row sm:items-center
                            justify-between gap-2">

                            <span class="text-xs font-semibold flex items-center gap-2">
                                <i data-lucide="calendar-days" class="w-4 h-4 text-emerald-600"></i>
                                JADWAL SEWA
                            </span>

                            <div class="flex items-center gap-2">

                                <input type="date"
                                    id="tanggal_mulai"
                                    class="text-[10px] rounded-lg px-2 py-1.5
                                    border {{ $isLight ? 'bg-white border-gray-200' : 'bg-[#172720] border-emerald-900' }}
                                    {{ $isLight ? 'text-gray-700' : 'text-white' }}">

                                <span class="{{ $mutedText }} text-xs">s/d</span>

                                <input type="date"
                                    id="tanggal_selesai"
                                    class="text-[10px] rounded-lg px-2 py-1.5
                                    border {{ $isLight ? 'bg-white border-gray-200' : 'bg-[#172720] border-emerald-900' }}
                                    {{ $isLight ? 'text-gray-700' : 'text-white' }}">

                            </div>
                        </div>

                        <!-- Status -->
                        <div class="{{ $rowBg }} rounded-xl px-3 py-2.5
                            flex items-center justify-between">

                            <span class="text-xs font-semibold flex items-center gap-2">
                                <i data-lucide="refresh-cw" class="w-4 h-4 text-emerald-600"></i>
                                STATUS
                            </span>

                            <span class="bg-green-100 text-green-800
                                px-3 py-1 rounded-full text-[10px] font-bold
                                flex items-center gap-1">

                                <i data-lucide="check-circle" class="w-3 h-3"></i>
                                TERSEDIA
                            </span>

                        </div>

                    </div>
                </section>


                <!-- PERATURAN SEWA -->
                <section class="{{ $cardBg }} border rounded-2xl p-5 shadow-sm">

                    <div class="mb-4">

                        <h2 class="font-bold text-base flex items-center gap-2">

                            <span class="w-8 h-8 rounded-lg bg-red-100
                                text-red-600 flex items-center justify-center">

                                <i data-lucide="alert-triangle" class="w-4 h-4"></i>

                            </span>

                            PERATURAN SEWA
                        </h2>

                        <p class="{{ $mutedText }} text-xs mt-1">
                            Pahami ketentuan bersama agar pendakian tetap nyaman dan aman.
                        </p>

                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">

                        @foreach ($peraturan as $aturan)

                            <div class="{{ $rowBg }} rounded-xl p-3
                                flex items-start gap-2">

                                <i data-lucide="check-circle"
                                    class="w-4 h-4 text-green-600 shrink-0 mt-0.5">
                                </i>

                                <p class="text-[11px] leading-relaxed">
                                    {{ $aturan }}
                                </p>

                            </div>

                        @endforeach

                    </div>

                    <div class="{{ $rowBg }} rounded-lg mt-3 px-3 py-2
                        flex flex-col sm:flex-row justify-between gap-2
                        text-[10px]">

                        <span class="flex items-center gap-1 {{ $mutedText }}">
                            <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                            Jaminan: E-KTP Asli / SIM saat pengambilan unit
                        </span>

                        <a href="#faq"
                            class="text-emerald-600 font-bold hover:underline">
                            Baca FAQ Lengkap →
                        </a>

                    </div>

                </section>

            </div>


            <!-- KOLOM KANAN -->
            <div class="space-y-6">

                <!-- SPESIFIKASI TEKNIS -->
                <section class="{{ $cardBg }} border rounded-2xl p-5 shadow-sm">

                    <h2 class="font-bold text-base flex items-center gap-2 mb-4">

                        <span class="w-8 h-8 rounded-lg bg-amber-100
                            text-amber-700 flex items-center justify-center">

                            <i data-lucide="file-text" class="w-4 h-4"></i>

                        </span>

                        SPESIFIKASI TEKNIS

                    </h2>

                    <div class="space-y-0">

                        @foreach ($spesifikasi as $index => $item)

                            <div class="flex flex-col sm:flex-row
                                justify-between gap-2 px-2 py-3
                                {{ $index % 2 === 0 ? $rowBg : '' }}
                                rounded-lg">

                                <span class="text-[10px] font-semibold
                                    {{ $mutedText }} sm:w-2/5">

                                    {{ $item['label'] }}

                                </span>

                                <span class="text-[11px] font-medium
                                    sm:text-right sm:w-3/5">

                                    {{ $item['value'] }}

                                </span>

                            </div>

                        @endforeach

                    </div>

                </section>


                <!-- PANEL PEMESANAN -->
                <section class="{{ $cardBg }} border rounded-2xl
                    p-5 shadow-lg">

                    <!-- JUMLAH UNIT -->
                    <div class="{{ $rowBg }} rounded-xl p-3
                        flex items-center justify-between gap-3">

                        <div>
                            <p class="text-xs font-semibold">
                                Jumlah Unit
                            </p>

                            <p class="text-[10px] {{ $mutedText }}">
                                Sisa {{ $stok }} unit siap bawa
                            </p>
                        </div>

                        <div class="flex items-center gap-4
                            bg-white dark:bg-[#172720]
                            rounded-full px-3 py-1.5">

                            <button type="button"
                                id="kurangUnit"
                                class="text-emerald-700 font-bold hover:scale-110 transition">
                                −
                            </button>

                            <span id="jumlahUnit"
                                class="text-sm font-bold min-w-3 text-center">
                                1
                            </span>

                            <button type="button"
                                id="tambahUnit"
                                class="text-emerald-700 font-bold hover:scale-110 transition">
                                +
                            </button>

                        </div>

                    </div>


                    <!-- ESTIMASI HARGA -->
                    <div class="flex items-center justify-between mt-4 mb-3">

                        <span class="text-xs {{ $mutedText }}">
                            Estimasi Sewa (1 Hari x 1 Unit):
                        </span>

                        <span id="totalHarga"
                            class="font-extrabold text-sm text-emerald-600">
                            Rp 75.000
                        </span>

                    </div>


                    <!-- TOMBOL AJUKAN SEWA -->
                    <button type="button"
                        id="ajukanSewa"
                        class="w-full bg-emerald-800 hover:bg-emerald-700
                        text-white rounded-xl py-3.5 px-4
                        flex items-center justify-center gap-2
                        text-xs font-bold transition-all duration-300
                        shadow-md">

                        <i data-lucide="mail-check" class="w-4 h-4"></i>
                        AJUKAN SEWA ALAT

                    </button>


                    <!-- CEK KELAYAKAN -->
                    <details class="group mt-3">

                        <summary class="{{ $rowBg }} rounded-xl
                            px-3 py-3 cursor-pointer list-none
                            flex items-center justify-between
                            text-xs font-semibold">

                            <span class="flex items-center gap-2">
                                <i data-lucide="check-circle"
                                    class="w-4 h-4 text-amber-600"></i>
                                Cek Kelayakan untuk Gunung Tujuan
                            </span>

                            <i data-lucide="chevron-down"
                                class="w-4 h-4 transition-transform group-open:rotate-180">
                            </i>

                        </summary>

                        <div class="{{ $rowBg }} rounded-xl p-3 mt-1 text-xs">
                            Pastikan kapasitas, material, dan ketahanan tenda
                            sesuai dengan kondisi cuaca serta medan gunung
                            yang akan kamu kunjungi.
                        </div>

                    </details>


                    <!-- REKOMENDASI -->
                    <div class="{{ $rowBg }} rounded-xl p-3 mt-3">

                        <div class="flex items-center justify-between gap-2">

                            <h3 class="text-[10px] font-bold flex items-center gap-1">

                                <i data-lucide="mountain"
                                    class="w-3.5 h-3.5 text-emerald-600"></i>

                                REKOMENDASI MEDAN & BASECAMP

                            </h3>

                            <span class="bg-green-200 text-green-800
                                rounded-full px-2 py-1 text-[9px] font-bold">
                                100% Tested
                            </span>

                        </div>

                        <p class="text-[10px] leading-relaxed mt-2 {{ $mutedText }}">

                            Sangat ideal untuk berkemah di
                            <strong class="text-emerald-600">
                                Pelawangan Sembalun (Rinjani),
                                Alun-Alun Surya Kencana (Gede),
                                dan Pos 5 Merbabu via Suwanting.
                            </strong>

                        </p>

                    </div>

                </section>

            </div>

        </div>

        <!-- FAQ -->
        <section id="faq" class="{{ $cardBg }} border rounded-2xl p-5">

            <h2 class="font-bold text-base mb-3">
                Pertanyaan Seputar Penyewaan
            </h2>

            <details class="border-b {{ $isLight ? 'border-gray-200' : 'border-gray-700' }} py-3">
                <summary class="cursor-pointer text-sm font-semibold">
                    Apakah tenda bisa digunakan saat hujan?
                </summary>

                <p class="{{ $mutedText }} text-xs mt-2">
                    Tenda memiliki lapisan pelindung hujan. Namun,
                    penggunaan tetap harus disesuaikan dengan kondisi cuaca.
                </p>
            </details>

            <details class="py-3">
                <summary class="cursor-pointer text-sm font-semibold">
                    Apa saja yang didapatkan saat menyewa?
                </summary>

                <p class="{{ $mutedText }} text-xs mt-2">
                    Unit tenda, frame, pasak, dan perlengkapan standar
                    sesuai paket penyewaan.
                </p>
            </details>

        </section>

    </div>
</div>


<!-- ===================================== -->
<!-- JAVASCRIPT JUMLAH UNIT DAN HARGA -->
<!-- ===================================== -->

<script>
document.addEventListener('DOMContentLoaded', function () {

    const hargaSewa = {{ $hargaSewa }};
    const stok = {{ $stok }};

    let jumlah = 1;

    const jumlahUnit = document.getElementById('jumlahUnit');
    const totalHarga = document.getElementById('totalHarga');

    const tombolKurang = document.getElementById('kurangUnit');
    const tombolTambah = document.getElementById('tambahUnit');

    function hitungTotal() {
        const total = hargaSewa * jumlah;

        jumlahUnit.textContent = jumlah;

        totalHarga.textContent = 'Rp ' +
            total.toLocaleString('id-ID');

        tombolKurang.disabled = jumlah <= 1;
        tombolTambah.disabled = jumlah >= stok;

        tombolKurang.classList.toggle('opacity-30', jumlah <= 1);
        tombolTambah.classList.toggle('opacity-30', jumlah >= stok);
    }

    tombolKurang.addEventListener('click', function () {
        if (jumlah > 1) {
            jumlah--;
            hitungTotal();
        }
    });

    tombolTambah.addEventListener('click', function () {
        if (jumlah < stok) {
            jumlah++;
            hitungTotal();
        }
    });

    // Validasi tanggal
    const tanggalMulai = document.getElementById('tanggal_mulai');
    const tanggalSelesai = document.getElementById('tanggal_selesai');

    tanggalMulai.addEventListener('change', function () {
        tanggalSelesai.min = tanggalMulai.value;

        if (tanggalSelesai.value && tanggalSelesai.value < tanggalMulai.value) {
            tanggalSelesai.value = '';
        }
    });

    // Tombol pengajuan (sementara berupa validasi)
    document.getElementById('ajukanSewa').addEventListener('click', function () {

        if (!tanggalMulai.value || !tanggalSelesai.value) {
            alert('Silakan pilih tanggal mulai dan tanggal selesai penyewaan.');
            return;
        }

        if (tanggalSelesai.value < tanggalMulai.value) {
            alert('Tanggal selesai tidak boleh sebelum tanggal mulai.');
            return;
        }

        const mulai = new Date(tanggalMulai.value + 'T00:00:00');
        const selesai = new Date(tanggalSelesai.value + 'T00:00:00');

        const selisih = Math.round((selesai - mulai) / 86400000) + 1;
        const total = hargaSewa * jumlah * selisih;

        alert(
            'Ringkasan Pengajuan Sewa\n\n' +
            'Jumlah unit: ' + jumlah + '\n' +
            'Durasi: ' + selisih + ' hari\n' +
            'Total: Rp ' + total.toLocaleString('id-ID') +
            '\n\nSilakan lanjutkan proses booking.'
        );
    });

    hitungTotal();

    if (window.lucide) {
        lucide.createIcons();
    }

});
</script>

@endsection
