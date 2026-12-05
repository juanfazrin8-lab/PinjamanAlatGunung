@extends('layouts.app')

@section('content')
    <div
        class="min-h-screen transition-colors font-sans {{ $isLight ? 'bg-[#f4f7f5] text-gray-800' : 'bg-[#0b1310] text-emerald-50' }}">
        <form action="{{ route('katalogalat.peminjaman') }}" method="POST" id="form-pengajuan-peminjaman"
            class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
            @csrf

            <!-- 1. HERO BANNER PENGAJUAN PEMINJAMAN -->
            <div
                class="relative rounded-3xl overflow-hidden shadow-md border min-h-[190px] sm:min-h-[220px] flex items-center justify-center text-center px-6 py-10 {{ $isLight ? 'border-emerald-900/15 bg-[#153e27]' : 'border-emerald-800/60 bg-[#0f261c]' }}">
                <img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1600&q=80"
                    alt="Mountain Background" class="absolute inset-0 w-full h-full object-cover opacity-45">
                <div
                    class="absolute inset-0 {{ $isLight ? 'bg-gradient-to-b from-[#164229]/80 via-[#123822]/75 to-[#0e2d1b]/90' : 'bg-gradient-to-b from-[#0c1f17]/85 via-[#091812]/80 to-[#06110d]/95' }}">
                </div>

                <div class="relative z-10 max-w-3xl mx-auto space-y-2">
                    <div class="flex items-center justify-center gap-3">
                        <span
                            class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-[#F5B027] text-[#173a25] flex items-center justify-center shadow-sm shrink-0">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 20h9" />
                                <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z" />
                            </svg>
                        </span>
                        <h1 class="text-3xl sm:text-5xl font-black tracking-tight text-white uppercase">
                            PENGAJUAN PEMINJAMAN
                        </h1>
                    </div>
                    <p class="text-[11px] sm:text-xs font-bold tracking-wider uppercase text-emerald-100/90">
                        LENGKAPI DATA PENGAJUAN PEMINJAMAN UNTUK MELANJUTKAN PROSES SEWA
                    </p>
                </div>
            </div>

            <!-- 2. GRID UTAMA: KIRI (DATA PENYEWA & METODE PEMINJAMAN) | KANAN (RINGKASAN & CATATAN) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                <!-- KOLOM KIRI -->
                <div class="lg:col-span-7 space-y-6">

                    <!-- DATA PENYEWA -->
                    <div
                        class="rounded-2xl border p-5 sm:p-6 shadow-sm space-y-5 transition-colors {{ $isLight ? 'bg-white border-emerald-200/80' : 'bg-[#12221b] border-emerald-800/50' }}">
                        <div
                            class="flex items-center gap-2 pb-3 border-b {{ $isLight ? 'border-emerald-100' : 'border-emerald-900/70' }}">
                            <span class="text-lg {{ $isLight ? 'text-[#1b5e3a]' : 'text-emerald-400' }}">👤</span>
                            <h2
                                class="text-xs sm:text-sm font-extrabold uppercase tracking-wider {{ $isLight ? 'text-[#164a2e]' : 'text-white' }}">
                                DATA PENYEWA
                            </h2>
                        </div>

                        <!-- Nama Lengkap -->
                        <div class="space-y-1.5">
                            <label for="nama_lengkap"
                                class="block text-[11px] font-extrabold uppercase tracking-wider {{ $isLight ? 'text-gray-800' : 'text-emerald-100' }}">
                                NAMA LENGKAP <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative flex items-center">
                                <span
                                    class="absolute left-3.5 text-sm pointer-events-none {{ $isLight ? 'text-[#1b5e3a]' : 'text-emerald-400' }}">👤</span>
                                <input type="text" id="nama_lengkap" name="nama_lengkap"
                                    value="{{ old('nama_lengkap') }}" required placeholder="MASUKKAN NAMA LENGKAP...."
                                    class="w-full pl-10 pr-4 py-3 rounded-xl border text-xs font-semibold uppercase tracking-wide focus:outline-none focus:ring-2 transition {{ $isLight ? 'bg-white border-emerald-200 text-gray-800 placeholder:text-gray-400 focus:ring-emerald-500/30 focus:border-[#1b5e3a]' : 'bg-[#0e1b15] border-emerald-800 text-white placeholder:text-emerald-300/40 focus:ring-emerald-500/30 focus:border-emerald-500' }}">
                            </div>
                        </div>

                        <!-- No WhatsApp -->
                        <div class="space-y-1.5">
                            <label for="no_whatsapp"
                                class="block text-[11px] font-extrabold uppercase tracking-wider {{ $isLight ? 'text-gray-800' : 'text-emerald-100' }}">
                                NO WHATSAPP <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative flex items-center">
                                <span
                                    class="absolute left-3.5 text-sm pointer-events-none {{ $isLight ? 'text-emerald-600' : 'text-emerald-400' }}">💬</span>
                                <input type="tel" id="no_whatsapp" name="no_whatsapp" value="{{ old('no_whatsapp') }}"
                                    required placeholder="MASUKKAN NOMOR WHATSAPP...."
                                    class="w-full pl-10 pr-4 py-3 rounded-xl border text-xs font-semibold uppercase tracking-wide focus:outline-none focus:ring-2 transition {{ $isLight ? 'bg-white border-emerald-200 text-gray-800 placeholder:text-gray-400 focus:ring-emerald-500/30 focus:border-[#1b5e3a]' : 'bg-[#0e1b15] border-emerald-800 text-white placeholder:text-emerald-300/40 focus:ring-emerald-500/30 focus:border-emerald-500' }}">
                            </div>
                        </div>

                        <!-- Email (Opsional) -->
                        <div class="space-y-1.5">
                            <label for="email"
                                class="block text-[11px] font-extrabold uppercase tracking-wider {{ $isLight ? 'text-gray-800' : 'text-emerald-100' }}">
                                EMAIL (OPSIONAL)
                            </label>
                            <div class="relative flex items-center">
                                <span
                                    class="absolute left-3.5 text-sm pointer-events-none {{ $isLight ? 'text-[#1b5e3a]' : 'text-emerald-400' }}">✉</span>
                                <input type="email" id="email" name="email" value="{{ old('email') }}"
                                    placeholder="MASUKKAN ALAMAT EMAIL...."
                                    class="w-full pl-10 pr-4 py-3 rounded-xl border text-xs font-semibold uppercase tracking-wide focus:outline-none focus:ring-2 transition {{ $isLight ? 'bg-white border-emerald-200 text-gray-800 placeholder:text-gray-400 focus:ring-emerald-500/30 focus:border-[#1b5e3a]' : 'bg-[#0e1b15] border-emerald-800 text-white placeholder:text-emerald-300/40 focus:ring-emerald-500/30 focus:border-emerald-500' }}">
                            </div>
                        </div>

                        <!-- No. KTP (Identitas) -->
                        <div class="space-y-1.5">
                            <label for="no_identitas"
                                class="block text-[11px] font-extrabold uppercase tracking-wider {{ $isLight ? 'text-gray-800' : 'text-emerald-100' }}">
                                NO. KTP (IDENTITAS) <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative flex items-center">
                                <span
                                    class="absolute left-3.5 text-sm pointer-events-none {{ $isLight ? 'text-[#1b5e3a]' : 'text-emerald-400' }}">🪪</span>
                                <input type="text" id="no_identitas" name="no_identitas"
                                    value="{{ old('no_identitas') }}" required placeholder="MASUKKAN NO IDENTITAS...."
                                    class="w-full pl-10 pr-4 py-3 rounded-xl border text-xs font-semibold uppercase tracking-wide focus:outline-none focus:ring-2 transition {{ $isLight ? 'bg-white border-emerald-200 text-gray-800 placeholder:text-gray-400 focus:ring-emerald-500/30 focus:border-[#1b5e3a]' : 'bg-[#0e1b15] border-emerald-800 text-white placeholder:text-emerald-300/40 focus:ring-emerald-500/30 focus:border-emerald-500' }}">
                            </div>
                        </div>
                    </div>

                    <!-- METODE PEMINJAMAN -->
                    <div
                        class="rounded-2xl border p-5 sm:p-6 shadow-sm space-y-4 transition-colors {{ $isLight ? 'bg-white border-emerald-200/80' : 'bg-[#12221b] border-emerald-800/50' }}">
                        <div
                            class="flex items-center gap-2 pb-3 border-b {{ $isLight ? 'border-emerald-100' : 'border-emerald-900/70' }}">
                            <span class="text-base {{ $isLight ? 'text-[#1b5e3a]' : 'text-emerald-400' }}">🏪</span>
                            <h2
                                class="text-xs sm:text-sm font-extrabold uppercase tracking-wider {{ $isLight ? 'text-[#164a2e]' : 'text-white' }}">
                                METODE PEMINJAMAN
                            </h2>
                        </div>

                        <!-- Radio button hidden untuk form submission (Default: Online) -->
                        <input type="hidden" id="metode_peminjaman" name="metode_peminjaman" value="online">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Pilihan Online (Via WhatsApp) -->
                            <button type="button" id="btn-metode-online" onclick="pilihMetode('online')"
                                class="metode-card text-left rounded-2xl border-2 p-4 transition cursor-pointer {{ $isLight ? 'bg-[#e6f8ee] border-[#26a662] text-gray-900' : 'bg-emerald-950/80 border-emerald-400 text-white' }}">
                                <div class="flex items-start gap-3">
                                    <span class="text-xl leading-none mt-0.5 text-emerald-600">💬</span>
                                    <div>
                                        <div
                                            class="text-xs sm:text-sm font-black uppercase {{ $isLight ? 'text-[#145332]' : 'text-emerald-300' }}">
                                            ONLINE
                                        </div>
                                        <div
                                            class="text-[10px] font-bold uppercase tracking-wide {{ $isLight ? 'text-gray-600' : 'text-emerald-200/75' }}">
                                            (VIA WHATSAPP)
                                        </div>
                                    </div>
                                </div>
                                <p
                                    class="mt-3 text-[11px] font-semibold uppercase leading-relaxed {{ $isLight ? 'text-gray-700' : 'text-emerald-100/80' }}">
                                    LANJUT KE WHATSAPP TOKO UNTUK PROSES PEMESANAN.
                                </p>
                            </button>

                            <!-- Pilihan Offline (Langsung di Toko) -->
                            <button type="button" id="btn-metode-offline" onclick="pilihMetode('offline')"
                                class="metode-card text-left rounded-2xl border p-4 transition cursor-pointer {{ $isLight ? 'bg-white border-emerald-200/90 text-gray-800 hover:bg-emerald-50/40' : 'bg-[#0e1b15] border-emerald-800/70 text-emerald-100 hover:bg-emerald-950/40' }}">
                                <div class="flex items-start gap-3">
                                    <span
                                        class="text-xl leading-none mt-0.5 {{ $isLight ? 'text-[#1b5e3a]' : 'text-emerald-400' }}">🏪</span>
                                    <div>
                                        <div
                                            class="text-xs sm:text-sm font-black uppercase {{ $isLight ? 'text-gray-900' : 'text-white' }}">
                                            OFFLINE
                                        </div>
                                        <div
                                            class="text-[10px] font-bold uppercase tracking-wide {{ $isLight ? 'text-gray-500' : 'text-emerald-300/70' }}">
                                            (LANGSUNG DI TOKO)
                                        </div>
                                    </div>
                                </div>
                                <p
                                    class="mt-3 text-[11px] font-semibold uppercase leading-relaxed {{ $isLight ? 'text-gray-600' : 'text-emerald-200/75' }}">
                                    PENGAJUAN DICATAT OLEH ADMIN TOKO.
                                </p>
                            </button>
                        </div>
                    </div>

                    <!-- Tombol Kembali ke Keranjang -->
                    <div class="pt-1">
                        <a href="{{ url()->previous() }}"
                            class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl border text-xs font-extrabold uppercase tracking-wider transition {{ $isLight ? 'bg-white border-[#1b5e3a] text-[#1b5e3a] hover:bg-emerald-50' : 'bg-[#12221b] border-emerald-500 text-emerald-300 hover:bg-emerald-950' }}">
                            <span>←</span>
                            <span>KEMBALI KE KERANJANG</span>
                        </a>
                    </div>

                </div>

                <!-- KOLOM KANAN -->
                <div class="lg:col-span-5 space-y-6">

                    <!-- RINCIAN PESANAN & TOTAL -->
                    <div
                        class="rounded-2xl border p-5 sm:p-6 shadow-sm space-y-4 transition-colors {{ $isLight ? 'bg-white border-emerald-200/80' : 'bg-[#12221b] border-emerald-800/50' }}">
                        <div
                            class="flex items-center gap-2 pb-3 border-b {{ $isLight ? 'border-emerald-100' : 'border-emerald-900/70' }}">
                            <span class="text-base {{ $isLight ? 'text-[#1b5e3a]' : 'text-emerald-400' }}">🛒</span>
                            <h2
                                class="text-xs sm:text-sm font-extrabold uppercase tracking-wider {{ $isLight ? 'text-[#164a2e]' : 'text-white' }}">
                                RINCIAN PESANAN
                            </h2>
                        </div>

                        <div class="divide-y {{ $isLight ? 'divide-gray-100' : 'divide-emerald-900/60' }}">
                            @foreach ($items as $item)
                                <div class="py-3 flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <img src="{{ data_get($item, 'foto') }}" alt="{{ data_get($item, 'nama') }}"
                                            class="w-16 h-12 rounded-xl object-cover border shrink-0 {{ $isLight ? 'border-gray-200' : 'border-emerald-800' }}">
                                        <div class="min-w-0">
                                            <div
                                                class="text-xs font-extrabold uppercase truncate {{ $isLight ? 'text-gray-900' : 'text-white' }}">
                                                {{ data_get($item, 'nama') }}
                                            </div>
                                            <div
                                                class="text-[10px] font-bold uppercase mt-0.5 {{ $isLight ? 'text-gray-500' : 'text-emerald-300/70' }}">
                                                {{ data_get($item, 'qty', 1) }} X {{ data_get($item, 'hari', $lamaSewa) }}
                                                HARI
                                            </div>
                                        </div>
                                    </div>
                                    <div
                                        class="text-xs font-extrabold uppercase whitespace-nowrap {{ $isLight ? 'text-gray-900' : 'text-emerald-300' }}">
                                        RP {{ number_format((int) data_get($item, 'subtotal', 0), 0, ',', '.') }}
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div
                            class="pt-4 border-t flex items-center justify-between gap-2 {{ $isLight ? 'border-gray-200' : 'border-emerald-800/70' }}">
                            <span
                                class="text-xs sm:text-sm font-black uppercase {{ $isLight ? 'text-gray-900' : 'text-white' }}">
                                TOTAL
                            </span>
                            <span
                                class="text-sm sm:text-base font-black uppercase {{ $isLight ? 'text-gray-900' : 'text-emerald-400' }}">
                                : RP {{ number_format($grandTotal, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <!-- DETAIL SEWA -->
                    <div
                        class="rounded-2xl border p-5 sm:p-6 shadow-sm space-y-3 transition-colors {{ $isLight ? 'bg-white border-emerald-200/80' : 'bg-[#12221b] border-emerald-800/50' }}">
                        <div
                            class="flex items-center gap-2 pb-3 border-b {{ $isLight ? 'border-emerald-100' : 'border-emerald-900/70' }}">
                            <span
                                class="w-6 h-6 rounded-md flex items-center justify-center text-xs font-bold {{ $isLight ? 'bg-emerald-100 text-[#1b5e3a]' : 'bg-emerald-900/80 text-emerald-300' }}">📅</span>
                            <h2
                                class="text-xs sm:text-sm font-extrabold uppercase tracking-wider {{ $isLight ? 'text-[#164a2e]' : 'text-white' }}">
                                DETAIL SEWA
                            </h2>
                        </div>

                        <div class="space-y-2.5 text-[11px] font-bold uppercase tracking-wide pt-1">
                            <div class="flex items-center justify-between gap-2">
                                <span
                                    class="inline-flex items-center gap-1.5 {{ $isLight ? 'text-gray-600' : 'text-emerald-200/80' }}">
                                    <span>🗓</span> TANGGAL SEWA
                                </span>
                                <span class="{{ $isLight ? 'text-gray-900' : 'text-white' }}">:
                                    {{ $tanggalSewa }}</span>
                            </div>

                            <div class="flex items-center justify-between gap-2">
                                <span
                                    class="inline-flex items-center gap-1.5 {{ $isLight ? 'text-gray-600' : 'text-emerald-200/80' }}">
                                    <span>🗓</span> TANGGAL KEMBALI
                                </span>
                                <span class="{{ $isLight ? 'text-gray-900' : 'text-white' }}">:
                                    {{ $tanggalKembali }}</span>
                            </div>

                            <div class="flex items-center justify-between gap-2">
                                <span
                                    class="inline-flex items-center gap-1.5 {{ $isLight ? 'text-gray-600' : 'text-emerald-200/80' }}">
                                    <span>🗓</span> LAMA SEWA
                                </span>
                                <span class="{{ $isLight ? 'text-gray-900' : 'text-white' }}">: {{ $lamaSewa }}
                                    HARI</span>
                            </div>
                        </div>
                    </div>

                    <!-- CATATAN TAMBAHAN (OPSIONAL) -->
                    <div
                        class="rounded-2xl border p-5 sm:p-6 shadow-sm space-y-3 transition-colors {{ $isLight ? 'bg-white border-emerald-200/80' : 'bg-[#12221b] border-emerald-800/50' }}">
                        <div class="flex items-center gap-1.5">
                            <span class="text-sm {{ $isLight ? 'text-[#1b5e3a]' : 'text-emerald-400' }}">✎</span>
                            <label for="catatan_tambahan"
                                class="text-[11px] font-extrabold uppercase tracking-wider {{ $isLight ? 'text-gray-900' : 'text-white' }}">
                                CATATAN TAMBAHAN <span
                                    class="font-semibold {{ $isLight ? 'text-gray-500' : 'text-emerald-300/70' }}">(OPSIONAL)</span>
                            </label>
                        </div>

                        <textarea id="catatan_tambahan" name="catatan_tambahan" rows="3"
                            placeholder="CONTOH: BUTUH MATRAS TAMBAHAN, PENGAMBILAN SORE HARI, DLL."
                            class="w-full rounded-xl border p-3.5 text-xs font-semibold uppercase tracking-wide focus:outline-none focus:ring-2 transition {{ $isLight ? 'bg-white border-emerald-200 text-gray-800 placeholder:text-gray-400 focus:ring-emerald-500/30 focus:border-[#1b5e3a]' : 'bg-[#0e1b15] border-emerald-800 text-white placeholder:text-emerald-300/40 focus:ring-emerald-500/30 focus:border-emerald-500' }}">{{ old('catatan_tambahan') }}</textarea>
                    </div>

                    <!-- TOMBOL KONFIRMASI PESANAN -->
                    <button type="submit"
                        class="w-full py-4 px-6 rounded-2xl font-black text-xs sm:text-sm uppercase tracking-wider flex items-center justify-center gap-2.5 transition shadow-md cursor-pointer {{ $isLight ? 'bg-[#175936] hover:bg-[#11462a] text-white' : 'bg-[#F5A623] hover:bg-[#e09515] text-[#0B251C]' }}">
                        <span class="text-base">✈</span>
                        <span>KONFIRMASI PESANAN</span>
                    </button>

                </div>
            </div>

            <!-- 3. FOOTER JAMINAN -->
            <div
                class="pt-2 pb-4 border-t flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs {{ $isLight ? 'border-gray-200 text-gray-600' : 'border-emerald-900/60 text-emerald-300/75' }}">
                <div class="flex items-start sm:items-center gap-2.5">
                    <span
                        class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 {{ $isLight ? 'bg-emerald-100 text-[#1b5e3a]' : 'bg-emerald-950 text-emerald-400' }}">🛡</span>
                    <div>
                        <div class="font-bold {{ $isLight ? 'text-gray-800' : 'text-emerald-100' }}">
                            Jaminan Alat Bersih &amp; Steril
                        </div>
                        <div class="text-[11px] {{ $isLight ? 'text-gray-500' : 'text-emerald-300/65' }}">
                            Setiap tenda, matras, dan sleeping bag dicuci serta diuji kelayakannya sebelum disewakan.
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-4 text-[11px] font-semibold">
                    <span>✓ 100% Siap Pakai</span>
                    <span>✦ Bisa Ambil di Basecamp</span>
                </div>
            </div>

        </form>
    </div>

    <!-- ========================================== -->
    <!-- POPUP SUKSES (MURNI PHP BLADE & TAILWIND)  -->
    <!-- ========================================== -->
    @if(session('sukses_peminjaman'))
        @php
            $metode = session('sukses_peminjaman')['metode'];
            $noPesanan = session('sukses_peminjaman')['no_pesanan'];
        @endphp

        <!-- Overlay Gelap -->
        <div class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/60 backdrop-blur-sm p-4 transition-opacity">
            
            <!-- Kotak Popup -->
            <div class="bg-white rounded-3xl p-8 max-w-sm w-full border-2 border-[#1b5e3a] shadow-2xl flex flex-col items-center text-center animate-[fadeIn_0.3s_ease-out]">
                
                <!-- Ikon (SVG) -->
                <div class="mb-5">
                    @if($metode === 'online')
                        <!-- Ikon WhatsApp -->
                        <svg class="w-20 h-20 text-[#1b5e3a]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                            <path d="M9 12l2 2 4-4"></path>
                        </svg>
                    @else
                        <!-- Ikon Clipboard -->
                        <svg class="w-20 h-20 text-[#1b5e3a]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
                            <rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect>
                            <path d="M9 14l2 2 4-4"></path>
                        </svg>
                    @endif
                </div>

                <!-- Judul -->
                <h2 class="text-xl font-black text-gray-900 uppercase tracking-wide mb-2">
                    {{ $metode === 'online' ? 'LANJUT KE WHATSAPP TOKO' : 'PENGAJUAN BERHASIL DIKIRIM!' }}
                </h2>

                <!-- Deskripsi -->
                <p class="text-[13px] text-gray-600 leading-relaxed mb-5 max-w-[280px]">
                    {{ $metode === 'online' 
                        ? 'KAMU AKAN DIARAHKAN KE WHATSAPP TOKO UNTUK MELANJUTKAN PROSES PEMESANAN. PASTIKAN DATA PESANAN KAMU SESUAI.' 
                        : 'PESANAN KAMU TELAH DIKIRIM KE ADMIN TOKO. SILAHKAN DATANG KE TOKO DAN TEMUI ADMIN UNTUK MELANJUTKAN PROSES PEMINJAMAN.' }}
                </p>

                <!-- No Pesanan -->
                <p class="text-xs font-extrabold text-gray-800 uppercase tracking-wider mb-2">NO. PEMESANAN</p>
                <div class="bg-[#e6f8ee] text-[#1b5e3a] font-black py-3 px-8 rounded-xl text-xl tracking-widest w-full mb-6">
                    {{ $noPesanan }}
                </div>

                <!-- Tombol Aksi -->
                <div class="w-full flex flex-col gap-3">
                    @if($metode === 'online')
                        <a href="https://wa.me/6281234567890?text=Halo%20Admin,%20saya%20ingin%20konfirmasi%20pesanan%20dengan%20No:%20{{ $noPesanan }}" target="_blank" 
                           class="w-full py-3.5 rounded-xl font-extrabold text-xs uppercase tracking-wider bg-[#175936] hover:bg-[#11462a] text-white transition shadow-md flex items-center justify-center gap-2">
                           💬 BUKA WHATSAPP
                        </a>
                    @else
                        <a href="{{ route('home') }}" 
                           class="w-full py-3.5 rounded-xl font-extrabold text-xs uppercase tracking-wider bg-[#175936] hover:bg-[#11462a] text-white transition shadow-md flex items-center justify-center gap-2">
                           🏠 KEMBALI KE BERANDA
                        </a>
                    @endif
                    
                    <!-- Tombol Batal (Hanya untuk menutup popup) -->
                    <button type="button" onclick="document.querySelector('.fixed').style.display='none'" 
                            class="w-full py-3.5 rounded-xl font-extrabold text-xs uppercase tracking-wider border border-gray-300 text-gray-700 bg-white hover:bg-gray-50 transition">
                        BATAL
                    </button>
                </div>
            </div>
        </div>
    @endif
    <!-- ========================================== -->

    <!-- Script KECIL HANYA UNTUK TOGGLE WARNA TOMBOL METODE -->
    <script>
        function pilihMetode(mode) {
            const inputMetode = document.getElementById('metode_peminjaman');
            const btnOnline = document.getElementById('btn-metode-online');
            const btnOffline = document.getElementById('btn-metode-offline');
            const isLight = @json((bool) $isLight);

            if (inputMetode) inputMetode.value = mode;
            if (!btnOnline || !btnOffline) return;

            const activeClasses = isLight
                ? ['bg-[#e6f8ee]', 'border-2', 'border-[#26a662]']
                : ['bg-emerald-950/80', 'border-2', 'border-emerald-400'];

            const inactiveClasses = isLight
                ? ['bg-white', 'border', 'border-emerald-200/90']
                : ['bg-[#0e1b15]', 'border', 'border-emerald-800/70'];

            const allToggleClasses = [
                'bg-[#e6f8ee]', 'bg-white', 'bg-emerald-950/80', 'bg-[#0e1b15]',
                'border', 'border-2', 'border-[#26a662]', 'border-emerald-200/90',
                'border-emerald-400', 'border-emerald-800/70'
            ];

            [btnOnline, btnOffline].forEach((el) => {
                el.classList.remove(...allToggleClasses);
                el.classList.add(...inactiveClasses);
            });

            const selectedBtn = mode === 'offline' ? btnOffline : btnOnline;
            selectedBtn.classList.remove(...inactiveClasses);
            selectedBtn.classList.add(...activeClasses);
        }
    </script>

@endsection